<?php
/**
 * UNITY PEAK - RSS 2.0 Feed Generator (Served at /feed.xml)
 * Read-only feed of published blog articles for Google Discover, crawlers, and aggregators.
 */
require_once __DIR__ . '/include/functions.php';

header('Content-Type: application/rss+xml; charset=UTF-8');

$site_url = 'https://unity-peak.com';
$posts = [];

try {
    $db = get_db();
    $stmt = $db->query("SELECT title, slug, excerpt, category_name, author, published_at, updated_at FROM blog_posts WHERE is_published = 1 ORDER BY published_at DESC LIMIT 30");
    $posts = $stmt->fetchAll();
} catch (Throwable $e) {
    error_log("RSS feed query error: " . $e->getMessage());
}

$last_build = !empty($posts[0]['published_at']) ? date(DATE_RSS, strtotime($posts[0]['published_at'])) : date(DATE_RSS);

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
  <channel>
    <title>Unity Peak — UK IT Services &amp; Software Engineering Insights</title>
    <link><?= $site_url ?>/blog</link>
    <description>Technical guides, UK IT strategy, software architecture, cloud DevOps, AI automation, and white-hat SEO insights from Unity Peak (Swindon, UK).</description>
    <language>en-gb</language>
    <lastBuildDate><?= $last_build ?></lastBuildDate>
    <atom:link href="<?= $site_url ?>/feed.xml" rel="self" type="application/rss+xml" />
<?php foreach ($posts as $p):
    $link = $site_url . '/' . rawurlencode($p['slug']);
    $pub  = !empty($p['published_at']) ? date(DATE_RSS, strtotime($p['published_at'])) : $last_build;
?>
    <item>
      <title><?= htmlspecialchars($p['title'], ENT_XML1 | ENT_QUOTES, 'UTF-8') ?></title>
      <link><?= htmlspecialchars($link, ENT_XML1 | ENT_QUOTES, 'UTF-8') ?></link>
      <guid isPermaLink="true"><?= htmlspecialchars($link, ENT_XML1 | ENT_QUOTES, 'UTF-8') ?></guid>
      <pubDate><?= $pub ?></pubDate>
      <category><?= htmlspecialchars($p['category_name'] ?: 'IT Insights', ENT_XML1 | ENT_QUOTES, 'UTF-8') ?></category>
      <description><![CDATA[<?= $p['excerpt'] ?>]]></description>
    </item>
<?php endforeach; ?>
  </channel>
</rss>
