<?php
/**
 * UNITY PEAK - UK IT Services & Software Engineering Blog Hub
 * Clean, Fast, SEO/AEO/GEO Optimized, UI/UX Friendly
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$db = get_db();
$search = trim($_GET['q'] ?? '');
$cat_filter = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['p'] ?? 1));
$per_page = 6;
$offset = ($page - 1) * $per_page;

// Dynamic SEO Titles & Crawl Budget Protection
if ($search !== '') {
    $page_title = 'Search: "' . $search . '" | UK IT & Engineering Blog — Unity Peak';
    $page_desc  = 'Search Unity Peak UK engineering and IT services articles matching "' . $search . '".';
    $page_robots = 'noindex, follow';
} elseif ($cat_filter !== '') {
    $page_title = $cat_filter . ' Articles & UK IT Guides | Unity Peak Blog';
    $page_desc  = 'Read expert ' . $cat_filter . ' guides, technical playbooks, and UK IT insights from Unity Peak in Swindon, United Kingdom.';
} else {
    $page_title = 'UK IT Services, Software Engineering & SEO Blog | Unity Peak';
    $page_desc  = 'Actionable guides on UK IT services, bespoke web & app development, cloud DevOps, AI automation, business intelligence, branding, and white-hat SEO from Unity Peak UK.';
}

$page_keywords = 'UK IT services blog, software engineering insights UK, web development guides UK, SEO and link building guides, cloud DevOps best practices, AI automation UK, business intelligence dashboards, Unity Peak blog';
$canonical_url = 'https://unity-peak.com/blog';
$webpage_schema_type = 'Blog';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'Blog', 'url' => 'https://unity-peak.com/blog'],
];
if ($cat_filter !== '') {
    $breadcrumb_items[] = ['name' => $cat_filter, 'url' => 'https://unity-peak.com/blog?category=' . rawurlencode($cat_filter)];
}
$is_solid_header = false;

try {
    // Categories
    $stmt_cats = $db->query("SELECT * FROM blog_categories ORDER BY name ASC");
    $categories = $stmt_cats->fetchAll();

    // Query builder for posts
    $where = ["is_published = 1"];
    $params = [];

    if (!empty($search)) {
        $where[] = "(title LIKE ? OR excerpt LIKE ? OR content LIKE ? OR category_name LIKE ?)";
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
    }

    if (!empty($cat_filter)) {
        $where[] = "category_name = ?";
        $params[] = $cat_filter;
    }

    $where_sql = implode(' AND ', $where);

    // Count
    $stmt_count = $db->prepare("SELECT COUNT(*) FROM blog_posts WHERE {$where_sql}");
    $stmt_count->execute($params);
    $total_posts = (int)$stmt_count->fetchColumn();
    $total_pages = max(1, (int)ceil($total_posts / $per_page));

    // Fetch page items
    $sql_posts = "SELECT * FROM blog_posts WHERE {$where_sql} ORDER BY published_at DESC LIMIT {$per_page} OFFSET {$offset}";
    $stmt_posts = $db->prepare($sql_posts);
    $stmt_posts->execute($params);
    $posts = $stmt_posts->fetchAll();

} catch (Exception $e) {
    error_log("Blog query error: " . $e->getMessage());
    $categories = [];
    $posts = [];
    $total_posts = 0;
    $total_pages = 1;
}

// Helper: compute clean reading time if not set in DB
$get_reading_time = function (array $p): string {
    if (!empty($p['reading_time'])) {
        return $p['reading_time'];
    }
    $words = str_word_count(strip_tags((string)($p['content'] ?? $p['excerpt'] ?? '')));
    $mins = max(2, (int)ceil($words / 220));
    return $mins . ' min read';
};

// Featured Spotlight on page 1 when browsing all articles
$featured_post = null;
$grid_posts = $posts;
if ($page === 1 && $search === '' && $cat_filter === '' && count($posts) > 1) {
    $featured_post = array_shift($grid_posts);
}

// Structured Data: Blog ItemList for GSC Rich Results
$blog_list_items = [];
$b_pos = 1;
foreach ($posts as $bp) {
    $blog_list_items[] = [
        '@type' => 'ListItem',
        'position' => $b_pos++,
        'url' => 'https://unity-peak.com/' . $bp['slug'],
        'name' => $bp['title']
    ];
}
$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Unity Peak UK IT Services & Engineering Articles',
    'description' => $page_desc,
    'numberOfItems' => count($blog_list_items),
    'itemListElement' => $blog_list_items
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$quick_topics = ['Website', 'Branding', 'BI', 'SEO', 'Cloud', 'AI'];

include __DIR__ . '/include/header.php';
?>

<!-- 1. Blog Hero Header -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-24 lg:pt-40 text-center">
  <div class="grid-bg absolute inset-0"></div>
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-80 w-[640px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1280px] px-5 lg:px-8 z-10">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="mb-6 inline-flex items-center gap-2 text-xs font-medium text-slate-400">
      <a href="/" class="hover:text-sky-300 transition-colors">Home</a>
      <span aria-hidden="true" class="text-slate-600">/</span>
      <span class="text-sky-300">UK IT &amp; Engineering Blog</span>
    </nav>

    <div>
      <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300 backdrop-blur-md">
        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span>UK IT Insights &amp; Engineering Playbooks</span>
      </span>
    </div>

    <h1 class="mt-6 font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white max-w-4xl mx-auto leading-[1.1]">
      UK IT Services, Software &amp;<br>
      <span class="italic font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#67e8f9] to-[#818cf8] drop-shadow-[0_0_35px_rgba(56,189,248,0.45)]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;">Growth Insights</span>
    </h1>

    <p class="mx-auto mt-5 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Practical engineering guides, SEO strategies, and digital transformation playbooks authored by Unity Peak&rsquo;s UK-governed technology team.
    </p>

    <!-- Search Box -->
    <form action="/blog" method="get" role="search" class="mx-auto mt-8 flex max-w-xl items-center gap-2 rounded-2xl bg-[#0B1120]/90 p-2 backdrop-blur-md border border-white/15 shadow-2xl focus-within:border-sky-400/60 transition">
      <svg class="ml-3 h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z"/></svg>
      <label for="blog-search" class="sr-only">Search UK IT and engineering articles</label>
      <input id="blog-search" type="search" name="q" value="<?= e($search) ?>" placeholder="Search web engineering, SEO, branding, BI dashboards..." class="min-w-0 flex-1 bg-transparent px-2 py-2.5 text-sm text-white placeholder-slate-400 focus:outline-none">
      <?php if ($search !== ''): ?>
        <a href="/blog" class="rounded-lg px-3 py-2 text-xs font-semibold text-slate-400 hover:text-white transition">Clear</a>
      <?php endif; ?>
      <button type="submit" class="btn-peak-primary rounded-xl px-5 py-2.5 text-xs font-semibold shadow-md shrink-0">Search</button>
    </form>

    <!-- Quick Keyword Topic Pills -->
    <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs">
      <span class="text-slate-500 font-medium">Popular topics:</span>
      <?php foreach ($quick_topics as $topic): ?>
        <a href="/blog?q=<?= urlencode($topic) ?>" class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-slate-300 hover:border-sky-400/40 hover:bg-blue-500/10 hover:text-sky-300 transition">
          #<?= e($topic) ?>
        </a>
      <?php endforeach; ?>
      <a href="/feed.xml" target="_blank" rel="noopener" class="inline-flex items-center gap-1 rounded-full border border-amber-400/20 bg-amber-500/10 px-3 py-1 text-amber-300 hover:bg-amber-500/20 transition" title="Subscribe via RSS">
        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6.18" cy="17.82" r="2.18"/><path d="M4 4.44v2.83c7.03 0 12.73 5.7 12.73 12.73h2.83c0-8.59-6.97-15.56-15.56-15.56zm0 5.66v2.83c3.9 0 7.07 3.17 7.07 7.07h2.83c0-5.47-4.43-9.9-9.9-9.9z"/></svg>
        <span>RSS</span>
      </a>
    </div>
  </div>
</section>

<!-- 2. Main Blog Directory -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">

    <!-- Category Filter Bar + Count -->
    <div class="mb-12 flex flex-col items-center justify-between gap-4 border-b border-white/10 pb-6 md:flex-row">
      <div class="flex flex-wrap justify-center gap-2 md:justify-start" role="navigation" aria-label="Blog categories">
        <a href="/blog" class="rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-wider transition <?= (empty($cat_filter) && empty($search)) ? 'bg-electric text-white shadow-md shadow-blue-500/20' : 'bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 border border-white/10' ?>">
          All Articles
        </a>
        <?php foreach ($categories as $cat):
          $isActive = ($cat_filter === $cat['name']);
        ?>
          <a href="/blog?category=<?= urlencode($cat['name']) ?>" class="rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-wider transition <?= $isActive ? 'bg-electric text-white shadow-md shadow-blue-500/20' : 'bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 border border-white/10' ?>">
            <?= e($cat['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="text-xs font-medium text-slate-400">
        Showing <span class="font-bold text-white"><?= count($posts) ?></span> of <span class="font-bold text-white"><?= $total_posts ?></span> article<?= $total_posts === 1 ? '' : 's' ?>
      </div>
    </div>

    <!-- Featured Latest Article Spotlight -->
    <?php if ($featured_post):
      $f_date = !empty($featured_post['published_at']) ? strtotime($featured_post['published_at']) : time();
    ?>
      <article class="group mb-14 overflow-hidden rounded-3xl border border-blue-500/25 bg-gradient-to-br from-[#0B1326] to-[#0B1120] shadow-2xl transition duration-300 hover:border-sky-400/50">
        <div class="grid items-stretch lg:grid-cols-12">
          <a href="/<?= rawurlencode($featured_post['slug']) ?>" class="relative block aspect-[16/10] overflow-hidden bg-[#070D1A] lg:col-span-6 lg:aspect-auto lg:min-h-[340px]">
            <?php if (!empty($featured_post['featured_image']) && file_exists(__DIR__ . '/' . $featured_post['featured_image'])): ?>
              <img src="/<?= e(ltrim($featured_post['featured_image'], '/')) ?>" alt="<?= e($featured_post['title']) ?>" fetchpriority="high" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            <?php else: ?>
              <div class="grid h-full w-full place-items-center bg-gradient-to-br from-blue-600/20 via-[#0B1120] to-violet/20">
                <svg class="h-20 w-20 text-sky-400/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.3"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
              </div>
            <?php endif; ?>
            <span class="absolute left-5 top-5 rounded-full bg-electric/95 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg">
              Featured Insight
            </span>
          </a>

          <div class="flex flex-col justify-between p-7 sm:p-10 lg:col-span-6">
            <div>
              <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="rounded-md bg-blue-500/15 px-2.5 py-1 font-bold uppercase tracking-wider text-sky-400 border border-blue-500/25">
                  <?= e($featured_post['category_name']) ?>
                </span>
                <time datetime="<?= date('Y-m-d', $f_date) ?>" class="text-slate-400"><?= date('F j, Y', $f_date) ?></time>
                <span class="text-slate-600">&bull;</span>
                <span class="text-slate-400"><?= e($get_reading_time($featured_post)) ?></span>
              </div>

              <h2 class="mt-4 font-display text-2xl sm:text-3xl font-extrabold text-white leading-snug transition-colors group-hover:text-sky-300">
                <a href="/<?= rawurlencode($featured_post['slug']) ?>"><?= e($featured_post['title']) ?></a>
              </h2>

              <p class="mt-4 text-sm sm:text-base leading-relaxed text-slate-300 line-clamp-3">
                <?= e($featured_post['excerpt']) ?>
              </p>
            </div>

            <div class="mt-8 flex items-center justify-between border-t border-white/10 pt-5">
              <div class="flex items-center gap-3">
                <div class="grid h-9 w-9 place-items-center rounded-full bg-blue-500/20 text-xs font-bold text-sky-300 border border-blue-400/30">
                  <?= e(strtoupper(substr($featured_post['author'] ?: 'UP', 0, 2))) ?>
                </div>
                <div class="text-xs">
                  <p class="font-bold text-white"><?= e($featured_post['author'] ?: 'Unity Peak Editorial') ?></p>
                  <p class="text-slate-400">Unity Peak UK</p>
                </div>
              </div>
              <a href="/<?= rawurlencode($featured_post['slug']) ?>" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-xs font-semibold shadow-lg shadow-blue-600/25">
                <span>Read Guide</span>
                <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </a>
            </div>
          </div>
        </div>
      </article>
    <?php endif; ?>

    <!-- Articles Grid -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <?php if (!empty($grid_posts)): ?>
        <?php foreach ($grid_posts as $post):
          $p_date = !empty($post['published_at']) ? strtotime($post['published_at']) : time();
        ?>
          <article class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-white/10 bg-[#0B1120] shadow-xl transition duration-300 hover:-translate-y-1.5 hover:border-blue-500/40 hover:bg-[#0E1528]">
            <div>
              <a href="/<?= rawurlencode($post['slug']) ?>" class="block relative aspect-[16/10] overflow-hidden bg-[#070D1A]">
                <?php if (!empty($post['featured_image']) && file_exists(__DIR__ . '/' . $post['featured_image'])): ?>
                  <img src="/<?= e(ltrim($post['featured_image'], '/')) ?>" alt="<?= e($post['title']) ?>" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                <?php else: ?>
                  <div class="grid h-full w-full place-items-center bg-gradient-to-br from-blue-600/10 to-violet/10">
                    <svg class="h-14 w-14 text-blue-400/35" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                  </div>
                <?php endif; ?>
                <span class="absolute bottom-3 right-3 rounded-full bg-[#070B14]/85 px-2.5 py-1 text-[10px] font-semibold text-slate-300 backdrop-blur-md border border-white/10">
                  <?= e($get_reading_time($post)) ?>
                </span>
              </a>

              <div class="p-6">
                <div class="flex items-center justify-between text-xs">
                  <span class="rounded-md bg-blue-500/10 px-2.5 py-1 font-bold uppercase tracking-wider text-sky-400 border border-blue-500/20">
                    <?= e($post['category_name']) ?>
                  </span>
                  <time datetime="<?= date('Y-m-d', $p_date) ?>" class="text-slate-400"><?= date('M j, Y', $p_date) ?></time>
                </div>

                <h2 class="mt-3 font-display text-xl font-bold text-white transition-colors group-hover:text-sky-300 line-clamp-2 leading-snug">
                  <a href="/<?= rawurlencode($post['slug']) ?>"><?= e($post['title']) ?></a>
                </h2>

                <p class="mt-2.5 text-xs leading-relaxed text-slate-400 line-clamp-3">
                  <?= e($post['excerpt']) ?>
                </p>
              </div>
            </div>

            <div class="border-t border-white/5 px-6 py-4 flex items-center justify-between mt-auto">
              <span class="text-xs text-slate-400 font-medium"><?= e($post['author'] ?: 'Unity Peak Editorial') ?></span>
              <a href="/<?= rawurlencode($post['slug']) ?>" class="inline-flex items-center gap-1 text-xs font-bold text-sky-400 group-hover:gap-2 transition-all">
                <span>Read Article</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      <?php elseif (!$featured_post): ?>
        <div class="col-span-full rounded-2xl border border-white/10 bg-[#0B1120] p-12 text-center">
          <p class="font-display text-lg font-bold text-white">No articles matched your filter</p>
          <p class="mt-2 text-sm text-slate-400">Try clearing your search term or browsing all UK IT &amp; software engineering guides.</p>
          <a href="/blog" class="btn-peak-primary mt-6 inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold">View All Articles</a>
        </div>
      <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
      <nav aria-label="Blog pagination" class="mt-16 flex justify-center gap-2">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <a href="/blog?p=<?= $i ?><?= !empty($cat_filter) ? '&category=' . urlencode($cat_filter) : '' ?><?= !empty($search) ? '&q=' . urlencode($search) : '' ?>" aria-current="<?= ($page === $i) ? 'page' : 'false' ?>" class="grid h-10 w-10 place-items-center rounded-xl text-xs font-bold transition <?= ($page === $i) ? 'bg-electric text-white shadow-md' : 'bg-white/5 border border-white/10 text-slate-300 hover:bg-white/10' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>

    <!-- Internal SEO Cross-Link Hub: UK IT Services -->
    <div class="mt-20 rounded-3xl border border-white/10 bg-[#0B1120] p-8 sm:p-10">
      <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-xl">
          <span class="text-xs font-bold uppercase tracking-widest text-sky-400">UK IT Services &amp; Engineering</span>
          <h2 class="mt-2 font-display text-2xl font-bold text-white">Turn Insights Into Production Software</h2>
          <p class="mt-2 text-sm text-slate-400 leading-relaxed">
            Explore our core UK IT services delivered from Swindon across London, Manchester, Bristol, and worldwide.
          </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
          <a href="/services" class="rounded-xl border border-blue-500/30 bg-blue-500/10 px-4 py-2.5 text-xs font-semibold text-sky-300 hover:bg-blue-500/20 transition">All UK IT Services</a>
          <a href="/website-development" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-xs font-semibold text-slate-200 hover:border-sky-400/40 hover:text-white transition">Website Development</a>
          <a href="/web-application-development" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-xs font-semibold text-slate-200 hover:border-sky-400/40 hover:text-white transition">Web Applications</a>
          <a href="/cloud-infrastructure-devops" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-xs font-semibold text-slate-200 hover:border-sky-400/40 hover:text-white transition">Cloud &amp; DevOps</a>
          <a href="/ai-automation-engines" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-xs font-semibold text-slate-200 hover:border-sky-400/40 hover:text-white transition">AI Automation</a>
          <a href="/curated-links-guest-posts-seo" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-xs font-semibold text-slate-200 hover:border-sky-400/40 hover:text-white transition">Authority SEO</a>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
