<?php
/**
 * UNITY PEAK - Single Blog Article View
 * Clean, Fast, Smooth Reading Experience | SEO, AEO & GEO Enhanced
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$slug = trim($_GET['slug'] ?? '');
$id   = (int)($_GET['id'] ?? 0);

if (empty($slug) && $id <= 0) {
    header("Location: /blog");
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
    $stmt_related = $db->prepare("SELECT * FROM blog_posts WHERE id != ? AND is_published = 1 ORDER BY (category_name = ?) DESC, published_at DESC LIMIT 3");
    $stmt_related->execute([$post['id'], $post['category_name']]);
    $related_posts = $stmt_related->fetchAll();

} catch (Exception $e) {
    error_log("Blog post error: " . $e->getMessage());
    header("Location: /blog");
    exit;
}

// Parse H2/H3 headings in content to inject clean anchor IDs & build Table of Contents
$toc_items = [];
$raw_content = (string)($post['content'] ?? '');
$used_ids = [];
$processed_content = preg_replace_callback('/<(h[23])([^>]*)>(.*?)<\/\1>/is', function ($m) use (&$toc_items, &$used_ids) {
    $tag   = strtolower($m[1]);
    $attrs = $m[2];
    $inner = $m[3];
    $plain = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES, 'UTF-8'));
    if ($plain === '') {
        return $m[0];
    }
    if (preg_match('/\bid=["\']([^"\']+)["\']/i', $attrs, $id_m)) {
        $anchor = $id_m[1];
    } else {
        $base = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $plain), '-'));
        if ($base === '') {
            $base = 'section';
        }
        $anchor = $base;
        $n = 2;
        while (isset($used_ids[$anchor])) {
            $anchor = $base . '-' . $n++;
        }
        $attrs .= ' id="' . htmlspecialchars($anchor, ENT_QUOTES, 'UTF-8') . '"';
    }
    $used_ids[$anchor] = true;
    $toc_items[] = [
        'level' => $tag,
        'id'    => $anchor,
        'text'  => $plain,
    ];
    return "<{$tag}{$attrs}>{$inner}</{$tag}>";
}, $raw_content);

// Word count & reading time
$word_count = str_word_count(strip_tags($raw_content));
$reading_time = !empty($post['reading_time']) ? $post['reading_time'] : (max(2, (int)ceil($word_count / 220)) . ' min read');

$page_title = (!empty($post['meta_title'])) ? $post['meta_title'] : $post['title'] . " | Unity Peak UK";
$page_desc  = (!empty($post['meta_desc'])) ? $post['meta_desc'] : $post['excerpt'];
$page_keywords = ($post['category_name'] ? $post['category_name'] . ', ' : '') . $post['title'] . ', UK IT services, Unity Peak UK, software engineering insights';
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

$pub_ts = !empty($post['published_at']) ? strtotime($post['published_at']) : time();
$mod_ts = !empty($post['updated_at']) ? strtotime($post['updated_at']) : $pub_ts;
$date_published = date('c', $pub_ts);
$date_modified  = date('c', $mod_ts);

// Schema.org BlogPosting Structured Data (GSC Rich Results & AEO Speakable Compliant)
$schema_json = json_encode([
    "@context" => "https://schema.org",
    "@type" => "BlogPosting",
    "@id" => $canonical_url . "#article",
    "headline" => $post['title'],
    "description" => $post['excerpt'],
    "articleSection" => $post['category_name'] ?: "IT & Software Engineering",
    "keywords" => $page_keywords,
    "wordCount" => $word_count,
    "image" => $og_image ?? "https://unity-peak.com/images/logo.png",
    "author" => [
        "@type" => "Person",
        "name" => $post['author'] ?: "Unity Peak Editorial Team"
    ],
    "publisher" => ["@id" => "https://unity-peak.com/#organization"],
    "datePublished" => $date_published,
    "dateModified" => $date_modified,
    "inLanguage" => "en-GB",
    "speakable" => [
        "@type" => "SpeakableSpecification",
        "cssSelector" => ["h1", ".article-summary"]
    ],
    "mainEntityOfPage" => [
        "@type" => "WebPage",
        "@id" => $canonical_url . "#webpage"
    ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$share_url   = rawurlencode($canonical_url);
$share_title = rawurlencode($post['title']);

include __DIR__ . '/include/header.php';
?>

<!-- GPU-Accelerated Top Reading Progress Bar -->
<div aria-hidden="true" class="fixed left-0 top-0 z-[60] h-[3px] w-full bg-transparent pointer-events-none">
  <div id="reading-progress" class="h-full w-full origin-left scale-x-0 bg-gradient-to-r from-[#38bdf8] via-[#2563EB] to-[#8B5CF6] transition-transform duration-75 will-change-transform"></div>
</div>

<!-- 1. Article Hero Banner -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-20 lg:pt-40">
  <div class="grid-bg absolute inset-0"></div>
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-80 w-[640px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1100px] px-5 lg:px-8 z-10">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-400">
      <a href="/" class="hover:text-sky-300 transition-colors">Home</a>
      <svg class="h-3 w-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      <a href="/blog" class="hover:text-sky-300 transition-colors">Blog</a>
      <?php if (!empty($post['category_name'])): ?>
        <svg class="h-3 w-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <a href="/blog?category=<?= urlencode($post['category_name']) ?>" class="hover:text-sky-300 transition-colors"><?= e($post['category_name']) ?></a>
      <?php endif; ?>
    </nav>

    <div class="space-y-5 max-w-4xl">
      <div class="flex flex-wrap items-center gap-3 text-xs">
        <a href="/blog?category=<?= urlencode($post['category_name']) ?>" class="rounded-full bg-blue-500/20 px-3.5 py-1 font-semibold text-sky-300 border border-blue-400/30 hover:bg-blue-500/30 transition">
          <?= e($post['category_name']) ?>
        </a>
        <time datetime="<?= date('Y-m-d', $pub_ts) ?>" class="text-slate-400">Published <?= date('F j, Y', $pub_ts) ?></time>
        <span class="text-slate-600">&bull;</span>
        <span class="text-slate-300 font-medium"><?= e($reading_time) ?></span>
      </div>

      <h1 class="font-display text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl leading-[1.15] text-white">
        <?= e($post['title']) ?>
      </h1>

      <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-white/10">
        <div class="flex items-center gap-3">
          <div class="grid h-10 w-10 place-items-center rounded-full bg-blue-500/20 text-xs font-bold text-sky-300 border border-blue-400/30">
            <?= e(strtoupper(substr($post['author'] ?: 'UP', 0, 2))) ?>
          </div>
          <div class="text-xs">
            <p class="font-bold text-white"><?= e($post['author'] ?: 'Unity Peak Editorial') ?></p>
            <p class="text-slate-400">UK IT &amp; Software Engineering Practice &bull; Swindon, UK</p>
          </div>
        </div>

        <!-- Quick Share Controls -->
        <div class="flex items-center gap-2 text-xs">
          <span class="text-slate-500 hidden sm:inline">Share:</span>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $share_url ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-slate-300 hover:border-sky-400/40 hover:text-white transition">LinkedIn</a>
          <a href="https://twitter.com/intent/tweet?url=<?= $share_url ?>&text=<?= $share_title ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on X" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-slate-300 hover:border-sky-400/40 hover:text-white transition">X</a>
          <a href="https://wa.me/?text=<?= $share_title ?>%20<?= $share_url ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-slate-300 hover:border-emerald-400/40 hover:text-emerald-300 transition">WhatsApp</a>
          <button type="button" id="copy-article-link" data-url="<?= e($canonical_url) ?>" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-slate-300 hover:border-sky-400/40 hover:text-sky-300 transition">Copy Link</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Clean Dark-Mode Article Reader Typography Styles -->
<style>
  .article-prose { font-size: 1.0625rem; line-height: 1.85; color: #cbd5e1; }
  .article-prose > * + * { margin-top: 1.35rem; }
  .article-prose h2 {
    font-family: 'Sora', 'Manrope', sans-serif;
    font-size: 1.65rem;
    font-weight: 800;
    color: #ffffff;
    line-height: 1.3;
    margin-top: 2.5rem;
    margin-bottom: 0.75rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(255,255,255,0.07);
    scroll-margin-top: 100px;
  }
  .article-prose h3 {
    font-family: 'Sora', 'Manrope', sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: #e2e8f0;
    line-height: 1.35;
    margin-top: 1.85rem;
    scroll-margin-top: 100px;
  }
  .article-prose p { color: #cbd5e1; }
  .article-prose strong, .article-prose b { color: #f8fafc; font-weight: 600; }
  .article-prose a { color: #38bdf8; text-decoration: underline; text-underline-offset: 3px; }
  .article-prose a:hover { color: #7dd3fc; }
  .article-prose ul { list-style-type: disc; padding-left: 1.5rem; space-y: 0.5rem; }
  .article-prose ol { list-style-type: decimal; padding-left: 1.5rem; }
  .article-prose li { margin-top: 0.45rem; color: #cbd5e1; }
  .article-prose li::marker { color: #38bdf8; }
  .article-prose blockquote {
    border-left: 3px solid #2563EB;
    background: rgba(37, 99, 235, 0.08);
    padding: 1rem 1.25rem;
    border-radius: 0 0.75rem 0.75rem 0;
    color: #e2e8f0;
    font-style: italic;
  }
  .article-prose code {
    background: rgba(148, 163, 184, 0.14);
    color: #7dd3fc;
    padding: 0.15rem 0.4rem;
    border-radius: 0.375rem;
    font-size: 0.9em;
  }
  .article-prose pre {
    background: #0B1120;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 0.85rem;
    padding: 1.15rem;
    overflow-x: auto;
  }
  .article-prose pre code { background: transparent; padding: 0; color: #e2e8f0; }
  .article-prose img { border-radius: 1rem; border: 1px solid rgba(255,255,255,0.1); max-width: 100%; height: auto; }
  .article-prose table { width: 100%; border-collapse: collapse; overflow-x: auto; display: block; }
  .article-prose th, .article-prose td { border: 1px solid rgba(255,255,255,0.1); padding: 0.75rem 1rem; text-align: left; }
  .article-prose th { background: #0B1120; color: #fff; font-weight: 700; }
  .toc-link.active { color: #38bdf8; border-left-color: #38bdf8; font-weight: 600; }
</style>

<!-- 3. Main Article Layout (Content + Sticky TOC & UK Services Sidebar) -->
<article class="relative bg-[#070B14] py-14 lg:py-20 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1180px] px-5 lg:px-8">
    <div class="grid gap-12 lg:grid-cols-12 items-start">

      <!-- Main Reading Column -->
      <div class="lg:col-span-8 min-w-0">

        <?php if (!empty($post['featured_image']) && file_exists(__DIR__ . '/' . $post['featured_image'])): ?>
          <figure class="mb-10 overflow-hidden rounded-3xl border border-white/10 shadow-2xl">
            <img src="/<?= e(ltrim($post['featured_image'], '/')) ?>" alt="<?= e($post['title']) ?>" fetchpriority="high" decoding="async" class="w-full object-cover">
          </figure>
        <?php endif; ?>

        <!-- AEO / GEO Executive Summary Box -->
        <?php if (!empty($post['excerpt'])): ?>
          <div class="article-summary mb-8 rounded-2xl border border-sky-400/25 bg-[#0B1326] p-6">
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-sky-400">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
              <span>Executive Summary</span>
            </div>
            <p class="mt-2.5 text-sm sm:text-base leading-relaxed text-slate-200">
              <?= e($post['excerpt']) ?>
            </p>
          </div>
        <?php endif; ?>

        <!-- Mobile Collapsible Table of Contents -->
        <?php if (count($toc_items) >= 2): ?>
          <details class="mb-8 rounded-2xl border border-white/10 bg-[#0B1120] p-5 lg:hidden">
            <summary class="cursor-pointer font-display text-sm font-bold text-white flex items-center justify-between list-none">
              <span>Table of Contents</span>
              <span class="text-sky-400 text-xs">Toggle</span>
            </summary>
            <nav aria-label="Article sections" class="mt-4 space-y-2 border-t border-white/10 pt-3">
              <?php foreach ($toc_items as $item): ?>
                <a href="#<?= e($item['id']) ?>" class="block text-xs text-slate-300 hover:text-sky-300 transition <?= $item['level'] === 'h3' ? 'pl-4 text-slate-400' : 'font-medium' ?>">
                  <?= e($item['text']) ?>
                </a>
              <?php endforeach; ?>
            </nav>
          </details>
        <?php endif; ?>

        <!-- Article Body -->
        <div id="article-body" class="article-prose">
          <?= $processed_content ?>
        </div>

        <!-- Bottom Conversion CTA -->
        <div class="mt-14 rounded-3xl bg-gradient-to-br from-[#0B1428] via-[#0E1A3D] to-[#121B3B] border border-blue-500/30 p-8 sm:p-10 text-center shadow-2xl">
          <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest text-sky-300">
            Unity Peak &bull; Swindon, UK
          </span>
          <h2 class="mt-4 font-display text-2xl sm:text-3xl font-bold text-white">Need Help Implementing This for Your Business?</h2>
          <p class="mt-2.5 text-sm text-slate-300 max-w-lg mx-auto leading-relaxed">
            Partner with our UK-governed software engineering, cloud DevOps, AI automation, and SEO specialists. Receive a tailored architecture brief within 24 hours.
          </p>
          <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="/start-project" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-7 py-3 text-xs font-semibold shadow-xl shadow-blue-600/30">
              <span>Start a Project</span>
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <a href="/services" class="btn-peak-secondary rounded-full border border-white/20 bg-white/5 px-7 py-3 text-xs font-semibold text-white hover:bg-white/10 transition">
              Explore UK IT Services
            </a>
          </div>
        </div>
      </div>

      <!-- Sticky Desktop Sidebar: TOC + UK Services -->
      <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">
        <?php if (count($toc_items) >= 2): ?>
          <div class="hidden lg:block rounded-2xl border border-white/10 bg-[#0B1120] p-6">
            <h2 class="text-xs font-bold uppercase tracking-widest text-sky-400">On This Page</h2>
            <nav aria-label="Table of contents" class="mt-4 space-y-1.5">
              <?php foreach ($toc_items as $item): ?>
                <a href="#<?= e($item['id']) ?>" data-toc-id="<?= e($item['id']) ?>" class="toc-link block border-l-2 border-white/10 py-1 text-xs text-slate-400 hover:text-white hover:border-sky-400/60 transition <?= $item['level'] === 'h3' ? 'pl-5' : 'pl-3' ?>">
                  <?= e($item['text']) ?>
                </a>
              <?php endforeach; ?>
            </nav>
          </div>
        <?php endif; ?>

        <!-- UK IT Services Quick Links -->
        <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-6">
          <h2 class="text-xs font-bold uppercase tracking-widest text-sky-400">UK IT Services</h2>
          <p class="mt-2 text-xs text-slate-400 leading-relaxed">
            Engineered in Swindon, UK &mdash; 100% IP ownership &amp; 99.95% SLA.
          </p>
          <ul class="mt-4 space-y-2 text-xs">
            <li><a href="/website-development" class="flex items-center justify-between rounded-xl bg-white/5 px-3.5 py-2.5 text-slate-200 hover:bg-blue-500/15 hover:text-sky-300 transition"><span>Website Development</span><span>&rarr;</span></a></li>
            <li><a href="/web-application-development" class="flex items-center justify-between rounded-xl bg-white/5 px-3.5 py-2.5 text-slate-200 hover:bg-blue-500/15 hover:text-sky-300 transition"><span>Web Applications &amp; SaaS</span><span>&rarr;</span></a></li>
            <li><a href="/cloud-infrastructure-devops" class="flex items-center justify-between rounded-xl bg-white/5 px-3.5 py-2.5 text-slate-200 hover:bg-blue-500/15 hover:text-sky-300 transition"><span>Cloud &amp; DevOps</span><span>&rarr;</span></a></li>
            <li><a href="/ai-automation-engines" class="flex items-center justify-between rounded-xl bg-white/5 px-3.5 py-2.5 text-slate-200 hover:bg-blue-500/15 hover:text-sky-300 transition"><span>AI &amp; Automation Engines</span><span>&rarr;</span></a></li>
            <li><a href="/curated-links-guest-posts-seo" class="flex items-center justify-between rounded-xl bg-white/5 px-3.5 py-2.5 text-slate-200 hover:bg-blue-500/15 hover:text-sky-300 transition"><span>Curated Links &amp; SEO</span><span>&rarr;</span></a></li>
          </ul>
          <a href="/start-project" class="btn-peak-primary mt-5 block w-full rounded-xl py-3 text-center text-xs font-semibold shadow-lg shadow-blue-600/25">
            Request 24-Hr Quote
          </a>
        </div>
      </aside>

    </div>

    <!-- Related Articles -->
    <?php if (!empty($related_posts)): ?>
      <section class="mt-20 border-t border-white/10 pt-14">
        <div class="flex items-center justify-between mb-8">
          <h2 class="font-display text-2xl font-bold text-white">Continue Reading</h2>
          <a href="/blog" class="text-xs font-semibold text-sky-400 hover:text-sky-300 transition">All Articles &rarr;</a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <?php foreach ($related_posts as $rp):
            $rp_date = !empty($rp['published_at']) ? strtotime($rp['published_at']) : time();
          ?>
            <a href="/<?= rawurlencode($rp['slug']) ?>" class="group flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0B1120] p-6 transition hover:-translate-y-1 hover:border-blue-500/40 hover:bg-[#0E1528] shadow-xl">
              <div>
                <div class="flex items-center justify-between text-[11px]">
                  <span class="font-bold uppercase text-sky-400 font-mono"><?= e($rp['category_name']) ?></span>
                  <time datetime="<?= date('Y-m-d', $rp_date) ?>" class="text-slate-500"><?= date('M j, Y', $rp_date) ?></time>
                </div>
                <h3 class="mt-3 font-display text-base font-bold text-white group-hover:text-sky-300 transition-colors line-clamp-2"><?= e($rp['title']) ?></h3>
                <p class="mt-2 text-xs text-slate-400 line-clamp-2 leading-relaxed"><?= e($rp['excerpt']) ?></p>
              </div>
              <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-sky-400">Read Article &rarr;</span>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

  </div>
</article>

<!-- Smooth Reading Progress, Active TOC Spy & Copy Link -->
<script>
(function () {
  const bar = document.getElementById('reading-progress');
  const body = document.getElementById('article-body');
  if (bar && body) {
    let ticking = false;
    const updateProgress = () => {
      const rect = body.getBoundingClientRect();
      const total = Math.max(1, body.offsetHeight - window.innerHeight * 0.6);
      const progress = Math.min(1, Math.max(0, (-rect.top + window.innerHeight * 0.2) / total));
      bar.style.transform = 'scaleX(' + progress + ')';
      ticking = false;
    };
    window.addEventListener('scroll', () => {
      if (!ticking) {
        window.requestAnimationFrame(updateProgress);
        ticking = true;
      }
    }, { passive: true });
    updateProgress();
  }

  // Active TOC highlight with IntersectionObserver
  const tocLinks = document.querySelectorAll('.toc-link');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    const map = new Map();
    tocLinks.forEach(a => {
      const el = document.getElementById(a.dataset.tocId);
      if (el) map.set(el, a);
    });
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          tocLinks.forEach(l => l.classList.remove('active'));
          const active = map.get(entry.target);
          if (active) active.classList.add('active');
        }
      });
    }, { rootMargin: '-100px 0px -65% 0px', threshold: 0 });
    map.forEach((_, el) => io.observe(el));
  }

  // Copy link button
  const copyBtn = document.getElementById('copy-article-link');
  if (copyBtn) {
    copyBtn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(copyBtn.dataset.url);
        const orig = copyBtn.textContent;
        copyBtn.textContent = 'Copied!';
        setTimeout(() => { copyBtn.textContent = orig; }, 1800);
      } catch (e) {}
    });
  }
})();
</script>

<?php include __DIR__ . '/include/footer.php'; ?>
