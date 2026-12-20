<?php
/**
 * UNITY PEAK - Unified Clean Slug Router & Dispatcher
 * Dispatches root-level clean SEO-friendly URLs:
 * e.g. /curated-links-guest-posts-seo -> service-details.php
 * e.g. /website-development -> service-details.php
 * e.g. /ta-recruit-uk-healthcare-medical-staffing-portal -> case-study.php
 * e.g. /khizar-ahmad -> team-member.php
 *
 * SEO Best Practice: All slug aliases issue a permanent HTTP 301 redirect
 * to the canonical slug so Google Search Console never sees duplicate URLs.
 */
require_once __DIR__ . '/include/functions.php';

$raw_slug = trim($_GET['slug'] ?? '');
$slug = trim($raw_slug, '/');

if (empty($slug)) {
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: /");
    exit;
}

// High-intent IT services & legacy URL aliases -> 301 Redirect to canonical destination
$hub_redirects = [
    'it-services'           => 'services',
    'it-services-uk'        => 'services',
    'it-services-in-uk'     => 'services',
    'uk-it-services'        => 'services',
    'managed-it-services'   => 'services',
    'it-solutions'          => 'services',
    'it-consulting'         => 'services',
    'our-work'              => 'portfolio',
    'case-studies'          => 'portfolio',
];
$lower_slug = strtolower($slug);
if (isset($hub_redirects[$lower_slug])) {
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: /" . $hub_redirects[$lower_slug]);
    exit;
}

// Convenient service slug aliases -> 301 Redirect to canonical service slug
$router_aliases = [
    'web-design-engineering'        => 'website-development',
    'web-development'               => 'website-development',
    'web-design'                    => 'website-development',
    'custom-software-development'   => 'web-application-development',
    'software-development'          => 'web-application-development',
    'mobile-apps'                   => 'mobile-application-development',
    'mobile-app-development'        => 'mobile-application-development',
    'devops'                        => 'cloud-infrastructure-devops',
    'cloud-infrastructure'          => 'cloud-infrastructure-devops',
    'cloud-devops'                  => 'cloud-infrastructure-devops',
    'dedicated-teams'               => 'dedicated-engineering-teams',
    'dedicated-engineers'           => 'dedicated-engineering-teams',
    'guest-posting'                 => 'curated-links-guest-posts-seo',
    'guest-posts'                   => 'curated-links-guest-posts-seo',
    'curated-links'                 => 'curated-links-guest-posts-seo',
    'seo-outreach'                  => 'curated-links-guest-posts-seo',
    'article-publishing'            => 'curated-links-guest-posts-seo',
    'articles-guest-posting'        => 'curated-links-guest-posts-seo',
    'seo-services'                  => 'curated-links-guest-posts-seo',
    'ai-automation'                 => 'ai-automation-engines',
    'ai-agents'                     => 'ai-automation-engines',
    'logo-brand-identity-design'    => 'logo-and-brand-identity-design',
    'brand-identity'                => 'logo-and-brand-identity-design',
    'branding'                      => 'logo-and-brand-identity-design',
    'e-commerce-development'        => 'ecommerce-development',
    'e-commerce-account-management' => 'ecommerce-account-management',
    'amazon-fba'                    => 'ecommerce-account-management',
    'data-science-analytics'        => 'data-science-and-analytics',
    'data-analytics'                => 'data-science-and-analytics',
    'architecture'                  => 'architecture-design',
    'interior'                      => 'interior-design',
];
if (isset($router_aliases[$lower_slug])) {
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: /" . $router_aliases[$lower_slug]);
    exit;
}

// Security: strictly allow alphanumeric, dashes, and underscores
if (!preg_match('/^[a-zA-Z0-9_-]+$/', $slug)) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Enforce lowercase canonical slug via 301 if uppercase letters were requested
if ($slug !== $lower_slug) {
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: /" . $lower_slug);
    exit;
}

try {
    $db = get_db();

    // 1. Check active services
    $stmt_svc = $db->prepare("SELECT id, slug FROM services WHERE slug = ? AND is_active = 1 LIMIT 1");
    $stmt_svc->execute([$slug]);
    if ($svc = $stmt_svc->fetch()) {
        $_GET['slug'] = $slug;
        $_GET['id'] = $svc['id'];
        require __DIR__ . '/service-details.php';
        exit;
    }

    // 2. Check published blog posts
    $stmt_blog = $db->prepare("SELECT id, slug FROM blog_posts WHERE slug = ? AND is_published = 1 LIMIT 1");
    $stmt_blog->execute([$slug]);
    if ($post = $stmt_blog->fetch()) {
        $_GET['slug'] = $slug;
        $_GET['id'] = $post['id'];
        require __DIR__ . '/blog-post.php';
        exit;
    }

    // 3. Check published portfolio projects / case studies
    $stmt_port = $db->prepare("SELECT id, slug FROM portfolio WHERE slug = ? AND is_published = 1 LIMIT 1");
    $stmt_port->execute([$slug]);
    if ($project = $stmt_port->fetch()) {
        $_GET['slug'] = $slug;
        $_GET['id'] = $project['id'];
        require __DIR__ . '/case-study.php';
        exit;
    }

    // 4. Check active team members
    $stmt_team = $db->prepare("SELECT id, slug FROM team WHERE slug = ? AND is_active = 1 LIMIT 1");
    $stmt_team->execute([$slug]);
    if ($member = $stmt_team->fetch()) {
        $_GET['slug'] = $slug;
        $_GET['id'] = $member['id'];
        require __DIR__ . '/team-member.php';
        exit;
    }

    // If no matching service, blog, portfolio, or team member:
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;

} catch (Throwable $e) {
    error_log("Router dispatch error: " . $e->getMessage());
    http_response_code(500);
    require __DIR__ . '/500.php';
    exit;
}
