<?php
/**
 * UNITY PEAK - Dynamic XML Sitemap Generator (Served at /sitemap.xml)
 * Read-only MySQL query for live services, portfolio, blog posts, and team profiles.
 * Zero duplicate aliases, strictly canonical HTTPS URLs, valid ISO 8601 lastmod dates.
 */
require_once __DIR__ . '/include/functions.php';

header('Content-Type: application/xml; charset=UTF-8');
header('X-Robots-Tag: noindex, follow');

$base_url = 'https://unity-peak.com';
$today = date('Y-m-d');

$urls = [
    // Core Navigation & Conversion Pages
    ['loc' => $base_url . '/',              'lastmod' => $today, 'changefreq' => 'daily',   'priority' => '1.0'],
    ['loc' => $base_url . '/services',      'lastmod' => $today, 'changefreq' => 'weekly',  'priority' => '0.95'],
    ['loc' => $base_url . '/start-project', 'lastmod' => $today, 'changefreq' => 'weekly',  'priority' => '0.90'],
    ['loc' => $base_url . '/portfolio',     'lastmod' => $today, 'changefreq' => 'weekly',  'priority' => '0.90'],
    ['loc' => $base_url . '/about',         'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.85'],
    ['loc' => $base_url . '/contact',       'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.85'],
    ['loc' => $base_url . '/team',          'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.80'],
    ['loc' => $base_url . '/blog',          'lastmod' => $today, 'changefreq' => 'weekly',  'priority' => '0.85'],
];

$seen = [];
foreach ($urls as $u) {
    $seen[$u['loc']] = true;
}

$add_url = function (string $loc, ?string $lastmod, string $changefreq, string $priority) use (&$urls, &$seen, $today) {
    if (isset($seen[$loc])) {
        return;
    }
    $date = $today;
    if (!empty($lastmod)) {
        $ts = strtotime($lastmod);
        if ($ts !== false && $ts <= time()) {
            $date = date('Y-m-d', $ts);
        }
    }
    $urls[] = [
        'loc'        => $loc,
        'lastmod'    => $date,
        'changefreq' => $changefreq,
        'priority'   => $priority,
    ];
    $seen[$loc] = true;
};

try {
    $db = get_db();

    // 1. Active Services (Canonical root slugs)
    $stmt = $db->query("SELECT slug, updated_at, created_at FROM services WHERE is_active = 1 ORDER BY display_order ASC");
    foreach ($stmt->fetchAll() as $row) {
        if (!empty($row['slug'])) {
            $prio = ($row['slug'] === 'curated-links-guest-posts-seo') ? '0.95' : '0.90';
            $add_url($base_url . '/' . rawurlencode($row['slug']), $row['updated_at'] ?? $row['created_at'] ?? $today, 'weekly', $prio);
        }
    }

    // 2. Published Portfolio / Case Studies
    $stmt = $db->query("SELECT slug, updated_at, created_at FROM portfolio WHERE is_published = 1 ORDER BY is_featured DESC, id DESC");
    foreach ($stmt->fetchAll() as $row) {
        if (!empty($row['slug'])) {
            $add_url($base_url . '/' . rawurlencode($row['slug']), $row['updated_at'] ?? $row['created_at'] ?? $today, 'monthly', '0.85');
        }
    }

    // 3. Published Blog Posts
    $stmt = $db->query("SELECT slug, updated_at, published_at, created_at FROM blog_posts WHERE is_published = 1 ORDER BY published_at DESC");
    foreach ($stmt->fetchAll() as $row) {
        if (!empty($row['slug'])) {
            $add_url($base_url . '/' . rawurlencode($row['slug']), $row['updated_at'] ?? $row['published_at'] ?? $row['created_at'] ?? $today, 'monthly', '0.80');
        }
    }

    // 4. Active Team Profiles
    $stmt = $db->query("SELECT slug, updated_at, created_at FROM team WHERE is_active = 1 ORDER BY display_order ASC");
    foreach ($stmt->fetchAll() as $row) {
        if (!empty($row['slug'])) {
            $add_url($base_url . '/' . rawurlencode($row['slug']), $row['updated_at'] ?? $row['created_at'] ?? $today, 'monthly', '0.75');
        }
    }
} catch (Throwable $e) {
    error_log("Dynamic sitemap fallback triggered: " . $e->getMessage());
    $fallback_slugs = [
        'website-development', 'web-application-development', 'mobile-application-development',
        'cloud-infrastructure-devops', 'dedicated-engineering-teams', 'curated-links-guest-posts-seo',
        'ai-automation-engines', 'graphic-design', 'logo-and-brand-identity-design',
        'ecommerce-development', 'ecommerce-account-management', 'data-science-and-analytics',
        'architecture-design', 'interior-design',
    ];
    foreach ($fallback_slugs as $slug) {
        $add_url($base_url . '/' . $slug, $today, 'weekly', '0.88');
    }
}

// 5. Legal & Trust Policies
$legal_pages = [
    'privacy-policy', 'terms-and-conditions', 'refund-policy', 'cookie-policy',
    'project-terms', 'intellectual-property', 'acceptable-use', 'disclaimer', 'accessibility',
];
foreach ($legal_pages as $lp) {
    $add_url($base_url . '/' . $lp, $today, 'yearly', '0.40');
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>" . htmlspecialchars($u['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
    echo "    <changefreq>" . htmlspecialchars($u['changefreq'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</changefreq>\n";
    echo "    <priority>" . htmlspecialchars($u['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
