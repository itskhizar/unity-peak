<?php
/**
 * UNITY PEAK - Portfolio & Case Studies
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Portfolio & UK IT Case Studies | Unity Peak";
$page_desc  = "Explore verified UK IT and software engineering case studies delivered by Unity Peak across bespoke web applications, healthcare portals, ERP systems, mobile apps, and e-commerce.";
$page_keywords = "Unity Peak portfolio, UK IT services case studies, software engineering case studies, TA Recruit UK healthcare portal, Filenod Academy LMS, Fine Art Minerals ERP, Shoppulss marketplace, bespoke software UK";
$canonical_url = 'https://unity-peak.com/portfolio';
$webpage_schema_type = 'CollectionPage';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'Portfolio', 'url' => 'https://unity-peak.com/portfolio'],
];
$is_solid_header = false;

try {
    $db = get_db();
    $stmt = $db->query("SELECT p.*, s.title AS service_title, s.slug AS service_slug FROM portfolio p LEFT JOIN services s ON p.service_id = s.id WHERE p.is_published = 1 ORDER BY p.is_featured DESC, p.id DESC");
    $projects = $stmt->fetchAll();

    // Dynamically retrieve active services linked to published portfolio items
    $filter_services = $db->query("SELECT DISTINCT s.id, s.title, s.slug FROM services s JOIN portfolio p ON p.service_id = s.id WHERE p.is_published = 1 ORDER BY s.display_order ASC")->fetchAll();
} catch (Exception $e) {
    error_log("Portfolio query error: " . $e->getMessage());
    $projects = [];
    $filter_services = [];
}

// Structured Data for SEO: ItemList of Verified Case Studies
$project_list = [];
$p_pos = 1;
foreach ($projects as $pr) {
    $project_list[] = [
        '@type' => 'ListItem',
        'position' => $p_pos++,
        'name' => $pr['title'],
        'url' => 'https://unity-peak.com/' . $pr['slug']
    ];
}
$schema_json = json_encode([
    "@context" => "https://schema.org",
    "@type" => "ItemList",
    "name" => "Unity Peak Portfolio & Verified Case Studies",
    "description" => $page_desc,
    "numberOfItems" => count($project_list),
    "itemListElement" => $project_list
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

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
      <span>Commercial Engineering &amp; Design</span>
    </div>

    <h1 class="mt-6 font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white max-w-4xl mx-auto">
      Selected Work &amp;<br>
      <span class="italic font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#67e8f9] to-[#818cf8] drop-shadow-[0_0_35px_rgba(56,189,248,0.45)]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;">Case Studies</span>
    </h1>

    <p class="mx-auto mt-5 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Each project embodies our standard of architectural engineering, refined user-centred design, and measurable commercial results.
    </p>
  </div>
</section>

<!-- Portfolio Section (Dark Luxury Theme) -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    
    <!-- Dynamic Category Filter Controls Linked to Services -->
    <div class="mb-12 flex flex-wrap justify-center gap-2" role="group" aria-label="Filter case studies">
      <button data-f="all" aria-pressed="true" class="pf-btn rounded-xl px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition bg-electric text-white shadow-md shadow-blue-500/20">
        All Projects
      </button>
      <?php if (!empty($filter_services)): ?>
        <?php foreach ($filter_services as $fs): ?>
          <button data-f="<?= e($fs['slug']) ?>" aria-pressed="false" class="pf-btn rounded-xl px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 border border-white/10">
            <?= e($fs['title']) ?>
          </button>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Portfolio Grid with Pixel-Perfect Cards -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3 items-stretch">
      <?php if (!empty($projects)): ?>
        <?php foreach ($projects as $p): 
          $cat_slug = !empty($p['service_slug']) ? $p['service_slug'] : slugify($p['category']);
          $cat_name = !empty($p['service_title']) ? $p['service_title'] : ucfirst($p['category']);
        ?>
          <div data-cat="<?= e($cat_slug) ?>" class="port-card group overflow-hidden rounded-2xl bg-[#0B1120] border border-white/10 shadow-xl transition-all duration-300 hover:-translate-y-2 hover:border-blue-500/50 hover:bg-[#0E1528] flex flex-col justify-between h-full">
            <div>
              <!-- Image Container with Hover Animation -->
              <div class="relative aspect-[16/10] overflow-hidden bg-[#070D1A]">
                <a href="<?= urlencode($p['slug']) ?>" class="block h-full w-full">
                  <?= render_project_cover($p) ?>
                </a>

                <!-- Overlay with details -->
                <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-[#0B1120]/90 p-6 text-center text-white opacity-0 transition duration-300 group-hover:opacity-100 backdrop-blur-[2px]">
                  <span class="text-xs font-semibold uppercase tracking-wider text-sky-300 font-mono"><?= e($p['technologies']) ?></span>
                  <p class="text-xs text-slate-300 line-clamp-2 mt-1"><?= e($p['short_desc']) ?></p>
                  <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                    <a href="<?= urlencode($p['slug']) ?>" class="inline-flex items-center gap-1 rounded-full bg-electric px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-violet shadow-md">
                      <span>Case Study</span>
                      <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <?php if (!empty($p['project_url'])): ?>
                      <a href="<?= e($p['project_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 border border-emerald-400/40 px-3.5 py-1.5 text-xs font-semibold text-emerald-300 transition hover:bg-emerald-500/30 hover:text-white shadow-md">
                        <span>Visit Website</span>
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                      </a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <!-- Card Content -->
              <div class="p-6">
                <div class="flex items-center justify-between text-xs">
                  <span class="font-bold uppercase tracking-wider text-sky-400 bg-blue-500/10 px-2.5 py-1 rounded-md border border-blue-500/20">
                    <?= e($cat_name) ?>
                  </span>
                  <?php if (!empty($p['industry'])): ?>
                    <span class="text-slate-400 font-medium"><?= e($p['industry']) ?></span>
                  <?php endif; ?>
                </div>

                <h3 class="mt-3 font-display text-lg font-bold text-white transition-colors group-hover:text-sky-300 line-clamp-1">
                  <a href="<?= urlencode($p['slug']) ?>" class="hover:text-sky-300 transition-colors"><?= e($p['title']) ?></a>
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-400 line-clamp-2">
                  <?= e($p['short_desc']) ?>
                </p>
              </div>
            </div>

            <div class="border-t border-white/5 px-6 py-4 flex items-center justify-between mt-auto text-xs gap-3">
              <span class="font-medium text-slate-400 truncate max-w-[130px]"><?= e($p['client_name'] ?: 'Verified Global Client') ?></span>
              <div class="flex items-center gap-3 shrink-0">
                <?php if (!empty($p['project_url'])): ?>
                  <a href="<?= e($p['project_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-lg border border-emerald-400/30 bg-emerald-500/10 px-2.5 py-1 text-[11px] font-bold text-emerald-300 hover:bg-emerald-500/20 hover:text-white transition shadow-sm" title="Visit Live Platform: <?= e($p['project_url']) ?>">
                    <span>Visit Website</span>
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                  </a>
                <?php endif; ?>
                <a href="<?= urlencode($p['slug']) ?>" class="inline-flex items-center gap-1 font-bold text-sky-400 group-hover:gap-1.5 transition-all">
                  <span>Study</span>
                  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="col-span-3 text-center text-slate-400">No published projects found.</p>
      <?php endif; ?>
    </div>

    <!-- Callout Banner -->
    <div class="mt-20 rounded-3xl bg-gradient-to-br from-[#0B1428] via-[#0E1A3D] to-[#121B3B] p-10 text-center border border-blue-500/30 shadow-2xl">
      <h3 class="font-display text-2xl sm:text-3xl font-bold text-white">Have a Project Requiring a Dedicated Engineering Partner?</h3>
      <p class="mt-3 text-slate-300 max-w-xl mx-auto text-sm leading-relaxed">We take full ownership of your deliverables and adhere to enterprise UK standards.</p>
      <div class="mt-6 flex flex-wrap justify-center gap-4">
        <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-8 py-3.5 text-sm font-semibold shadow-xl shadow-blue-600/30">
          <span>Initiate Your Project</span>
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>
    </div>
  </div>
</section>

<script>
  // Filter portfolio cards
  const pfBtns = document.querySelectorAll('.pf-btn');
  const portCards = document.querySelectorAll('.port-card');
  pfBtns.forEach(btn => {
    btn.onclick = () => {
      pfBtns.forEach(b => {
        const on = (b === btn);
        b.setAttribute('aria-pressed', on);
        b.className = 'pf-btn rounded-xl px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition ' + (on ? 'bg-electric text-white shadow-md shadow-blue-500/20' : 'bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 border border-white/10');
      });
      const f = btn.dataset.f;
      portCards.forEach(card => {
        card.style.display = (f === 'all' || card.dataset.cat === f) ? '' : 'none';
      });
    };
  });
</script>

<?php include __DIR__ . '/include/footer.php'; ?>
