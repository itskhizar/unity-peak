<?php
/**
 * UNITY PEAK - Blog & Insights
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "UK IT & Engineering Insights Blog | Unity Peak";
$page_desc  = "Technical articles, SEO guides, and software engineering insights from Unity Peak UK on web development, cloud DevOps, AI automation, branding, and business intelligence.";
$page_keywords = "Unity Peak blog, UK IT insights, web engineering articles, software architecture UK, UI UX branding guides, BI analytics tutorials, SEO guides UK";
$canonical_url = 'https://unity-peak.com/blog';
$webpage_schema_type = 'Blog';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'Blog', 'url' => 'https://unity-peak.com/blog'],
];
$is_solid_header = false;

$db = get_db();
$search = trim($_GET['q'] ?? '');
$cat_filter = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['p'] ?? 1));
$per_page = 6;
$offset = ($page - 1) * $per_page;

try {
    // Categories
    $stmt_cats = $db->query("SELECT * FROM blog_categories ORDER BY name ASC");
    $categories = $stmt_cats->fetchAll();

    // Query builder for posts
    $where = ["is_published = 1"];
    $params = [];

    if (!empty($search)) {
        $where[] = "(title LIKE ? OR excerpt LIKE ? OR content LIKE ?)";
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
    $total_pages = ceil($total_posts / $per_page);

    // Fetch page items
    $sql_posts = "SELECT * FROM blog_posts WHERE {$where_sql} ORDER BY published_at DESC LIMIT {$per_page} OFFSET {$offset}";
    $stmt_posts = $db->prepare($sql_posts);
    $stmt_posts->execute($params);
    $posts = $stmt_posts->fetchAll();

} catch (Exception $e) {
    error_log("Blog query error: " . $e->getMessage());
    $categories = [];
    $posts = [];
    $total_pages = 1;
}

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-20 pt-32 text-white lg:pb-28 lg:pt-40 text-center">
  <div class="grid-bg absolute inset-0"></div>
  
  <!-- Ambient Glow -->
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-80 w-[600px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1280px] px-5 lg:px-8 z-10">
    <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300 backdrop-blur-md">
      <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
      <span>Insights &amp; Engineering Perspectives</span>
    </div>

    <h1 class="mt-6 font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white max-w-4xl mx-auto">
      Thoughtful Thinking for<br>
      <span class="italic font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#67e8f9] to-[#818cf8] drop-shadow-[0_0_35px_rgba(56,189,248,0.45)]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;">Digital Leaders</span>
    </h1>

    <p class="mx-auto mt-5 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Field notes, technical retrospectives, and strategic guides written by the software engineers and designers building systems at Unity Peak.
    </p>

    <!-- Search Box -->
    <form action="blog" method="get" class="mx-auto mt-8 flex max-w-md gap-2 rounded-2xl bg-white/5 p-2 backdrop-blur-md border border-white/10">
      <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search articles, design, tech..." class="min-w-0 flex-1 bg-transparent px-4 py-2 text-sm text-white placeholder-slate-400 focus:outline-none">
      <button type="submit" class="btn-peak-primary rounded-xl px-5 py-2 text-xs font-semibold shadow-md">Search</button>
    </form>
  </div>
</section>

<!-- Main Blog Section (Dark Luxury Theme) -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    
    <!-- Category Filter Bar -->
    <?php if (!empty($categories)): ?>
      <div class="mb-12 flex flex-wrap justify-center gap-2">
        <a href="blog" class="rounded-xl px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition <?= empty($cat_filter) ? 'bg-electric text-white shadow-md shadow-blue-500/20' : 'bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 border border-white/10' ?>">
          All Articles
        </a>
        <?php foreach ($categories as $cat): 
          $isActive = ($cat_filter === $cat['name']);
        ?>
          <a href="blog?category=<?= urlencode($cat['name']) ?>" class="rounded-xl px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition <?= $isActive ? 'bg-electric text-white shadow-md shadow-blue-500/20' : 'bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 border border-white/10' ?>">
            <?= e($cat['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Articles Grid -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $post): ?>
          <article class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-white/10 bg-[#0B1120] shadow-xl transition duration-300 hover:-translate-y-1.5 hover:border-blue-500/40 hover:bg-[#0E1528]">
            <div>
              <a href="<?= urlencode($post['slug']) ?>" class="block relative aspect-[16/10] overflow-hidden bg-[#070D1A]">
                <?php if (!empty($post['featured_image']) && file_exists(__DIR__ . '/' . $post['featured_image'])): ?>
                  <img src="<?= e($post['featured_image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                <?php else: ?>
                  <div class="grid h-full w-full place-items-center text-blue-400/20">
                    <svg class="h-16 w-16 text-blue-400/30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                  </div>
                <?php endif; ?>
              </a>

              <div class="p-6">
                <div class="flex items-center justify-between text-xs">
                  <span class="rounded-md bg-blue-500/10 px-2.5 py-1 font-bold uppercase tracking-wider text-sky-400 border border-blue-500/20">
                    <?= e($post['category_name']) ?>
                  </span>
                  <span class="text-slate-400"><?= date('M j, Y', strtotime($post['published_at'])) ?></span>
                </div>

                <h3 class="mt-3 font-display text-xl font-bold text-white transition-colors group-hover:text-sky-300 line-clamp-2">
                  <a href="<?= urlencode($post['slug']) ?>"><?= e($post['title']) ?></a>
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-400 line-clamp-3">
                  <?= e($post['excerpt']) ?>
                </p>
              </div>
            </div>

            <div class="border-t border-white/5 px-6 py-4 flex items-center justify-between mt-auto">
              <span class="text-xs text-slate-400 font-medium"><?= e($post['author'] ?: 'Unity Peak Editorial') ?></span>
              <a href="<?= urlencode($post['slug']) ?>" class="inline-flex items-center gap-1 text-xs font-bold text-sky-400 group-hover:gap-2 transition-all">
                <span>Read Article</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="col-span-3 text-center text-slate-400 py-12">No articles found matching your criteria.</p>
      <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
      <div class="mt-16 flex justify-center gap-2">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <a href="blog?p=<?= $i ?><?= !empty($cat_filter) ? '&category=' . urlencode($cat_filter) : '' ?><?= !empty($search) ? '&q=' . urlencode($search) : '' ?>" class="grid h-10 w-10 place-items-center rounded-xl text-xs font-bold transition <?= ($page === $i) ? 'bg-electric text-white shadow-md' : 'bg-white/5 border border-white/10 text-slate-300 hover:bg-white/10' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
