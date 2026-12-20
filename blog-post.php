<?php
/**
 * UNITY PEAK - Single Blog Article View
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$slug = trim($_GET['slug'] ?? '');
$id   = (int)($_GET['id'] ?? 0);

if (empty($slug) && $id <= 0) {
    header("Location: blog");
    exit;
}

try {
    $db = get_db();
    if (!empty($slug)) {
        $stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug = ? AND is_published = 1 LIMIT 1");
        $stmt->execute([$slug]);
    } else {
        $stmt = $db->prepare("SELECT * FROM blog_posts WHERE id = ? AND is_published = 1 LIMIT 1");
        $stmt->execute([$id]);
    }
    $post = $stmt->fetch();

    if (!$post) {
        http_response_code(404);
        include __DIR__ . '/404.php';
        exit;
    }

    // Canonical 301 Permanent Redirect from legacy query URL to clean root slug
    if (isset($_SERVER['REQUEST_URI']) && (strpos($_SERVER['REQUEST_URI'], 'blog-post') !== false || strpos($_SERVER['REQUEST_URI'], '?slug=') !== false)) {
        header("HTTP/1.1 301 Moved Permanently");
        header("Location: /" . $post['slug']);
        exit;
    }

    // Related posts
    $stmt_related = $db->prepare("SELECT * FROM blog_posts WHERE id != ? AND is_published = 1 ORDER BY (category_name = ?) DESC, id DESC LIMIT 3");
    $stmt_related->execute([$post['id'], $post['category_name']]);
    $related_posts = $stmt_related->fetchAll();

} catch (Exception $e) {
    error_log("Blog post error: " . $e->getMessage());
    header("Location: blog");
    exit;
}

$page_title = (!empty($post['meta_title'])) ? $post['meta_title'] : $post['title'] . " | Unity Peak Insights";
$page_desc  = (!empty($post['meta_desc'])) ? $post['meta_desc'] : $post['excerpt'];
$canonical_url = 'https://unity-peak.com/' . $post['slug'];
$og_type = 'article';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'Blog', 'url' => 'https://unity-peak.com/blog'],
    ['name' => $post['title'], 'url' => $canonical_url],
];
if (!empty($post['featured_image'])) {
    $og_image = 'https://unity-peak.com/' . ltrim($post['featured_image'], '/');
    $og_image_alt = $post['title'];
}
$is_solid_header = false;

$date_published = !empty($post['published_at']) ? date('c', strtotime($post['published_at'])) : date('c');
$date_modified  = !empty($post['updated_at']) ? date('c', strtotime($post['updated_at'])) : $date_published;

// Schema.org BlogPosting Structured Data (GSC Rich Results Compliant)
$schema_json = json_encode([
    "@context" => "https://schema.org",
    "@type" => "BlogPosting",
    "@id" => $canonical_url . "#article",
    "headline" => $post['title'],
    "description" => $post['excerpt'],
    "image" => $og_image ?? "https://unity-peak.com/images/logo.png",
    "author" => [
        "@type" => "Person",
        "name" => $post['author'] ?: "Unity Peak Editorial Team"
    ],
    "publisher" => ["@id" => "https://unity-peak.com/#organization"],
    "datePublished" => $date_published,
    "dateModified" => $date_modified,
    "inLanguage" => "en-GB",
    "mainEntityOfPage" => [
        "@type" => "WebPage",
        "@id" => $canonical_url . "#webpage"
    ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-20 pt-32 text-white lg:pb-24 lg:pt-40">
  <div class="grid-bg absolute inset-0"></div>
  
  <!-- Ambient Glow -->
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-80 w-[600px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1000px] px-5 lg:px-8 z-10">
    <nav class="mb-6 flex items-center gap-2 text-xs font-semibold text-slate-400">
      <a href="./" class="hover:text-sky-300 transition-colors">Home</a>
      <svg class="h-3 w-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      <a href="blog" class="hover:text-sky-300 transition-colors">Blog</a>
      <svg class="h-3 w-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      <span class="text-white"><?= e($post['category_name']) ?></span>
    </nav>

    <div class="space-y-4">
      <div class="flex flex-wrap items-center gap-3 text-xs">
        <span class="rounded-full bg-blue-500/20 px-3.5 py-1 font-semibold text-sky-300 border border-blue-400/30"><?= e($post['category_name']) ?></span>
        <span class="text-slate-400"><?= date('F j, Y', strtotime($post['published_at'])) ?></span>
        <span class="text-slate-400">&bull;</span>
        <span class="text-slate-400"><?= e($post['reading_time']) ?></span>
      </div>

      <h1 class="font-display text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl leading-tight text-white">
        <?= e($post['title']) ?>
      </h1>

      <div class="flex items-center gap-3 pt-3">
        <div class="grid h-10 w-10 place-items-center rounded-full bg-blue-500/20 text-xs font-bold text-sky-300 border border-blue-400/30">
          <?= substr($post['author'] ?: 'UP', 0, 2) ?>
        </div>
        <div class="text-xs">
          <p class="font-bold text-white"><?= e($post['author'] ?: 'Unity Peak Editorial') ?></p>
          <p class="text-slate-400">Technology &amp; Design Practice &bull; UK</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Article Content (Dark Luxury Theme) -->
<article class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[900px] px-5 lg:px-8">
    
    <?php if (!empty($post['featured_image']) && file_exists(__DIR__ . '/' . $post['featured_image'])): ?>
      <div class="mb-12 overflow-hidden rounded-3xl border border-white/10 shadow-2xl">
        <img src="<?= e($post['featured_image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy" decoding="async" class="w-full object-cover">
      </div>
    <?php endif; ?>

    <div class="prose prose-invert prose-lg max-w-none text-slate-300 leading-relaxed space-y-6">
      <?= $post['content'] ?>
    </div>

    <!-- Article Footer / Share & CTA -->
    <div class="mt-16 rounded-3xl bg-gradient-to-br from-[#0B1428] via-[#0E1A3D] to-[#121B3B] border border-blue-500/30 p-8 sm:p-12 text-center shadow-2xl">
      <h3 class="font-display text-2xl sm:text-3xl font-bold text-white">Need Guidance Implementing This in Your Business?</h3>
      <p class="mt-2 text-sm text-slate-300 max-w-md mx-auto">Discuss your technical stack or digital strategy with our solutions team in Swindon, United Kingdom.</p>
      <div class="mt-6 flex flex-wrap justify-center gap-3">
        <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-7 py-3 text-xs font-semibold shadow-xl shadow-blue-600/30">
          <span>Start a Project</span>
          <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <a href="contact" class="btn-peak-secondary rounded-full border border-white/20 bg-white/5 px-7 py-3 text-xs font-semibold text-white hover:bg-white/10 transition">
          Contact Our Office
        </a>
      </div>
    </div>

    <!-- Related Articles -->
    <?php if (!empty($related_posts)): ?>
      <div class="mt-20 border-t border-white/5 pt-16">
        <h3 class="font-display text-2xl font-bold text-white mb-8">Related Articles</h3>
        <div class="grid gap-6 sm:grid-cols-3">
          <?php foreach ($related_posts as $rp): ?>
            <a href="<?= urlencode($rp['slug']) ?>" class="group block rounded-2xl border border-white/10 bg-[#0B1120] p-6 transition hover:border-blue-500/40 hover:bg-[#0E1528] shadow-xl">
              <span class="text-[11px] font-bold uppercase text-sky-400 font-mono"><?= e($rp['category_name']) ?></span>
              <h4 class="mt-2 font-display text-base font-bold text-white group-hover:text-sky-300 transition-colors line-clamp-2"><?= e($rp['title']) ?></h4>
              <p class="mt-2 text-xs text-slate-400 line-clamp-2"><?= e($rp['excerpt']) ?></p>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</article>

<?php include __DIR__ . '/include/footer.php'; ?>
