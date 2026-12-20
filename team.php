<?php
/**
 * UNITY PEAK - Team Overview
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Our Leadership & Core Engineering Team | Unity Peak UK";
$page_desc  = "Meet the UK-governed software architects, creative directors, data scientists, and engineers delivering IT services at Unity Peak in Swindon, UK.";
$page_keywords = "Unity Peak team, Khizar Ahmad, software architects UK, senior full stack developers UK, UK IT services team Swindon";
$canonical_url = 'https://unity-peak.com/team';
$webpage_schema_type = 'CollectionPage';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'Team', 'url' => 'https://unity-peak.com/team'],
];
$is_solid_header = false;

try {
    $db = get_db();
    $stmt = $db->query("SELECT * FROM team WHERE is_active = 1 ORDER BY display_order ASC");
    $team = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Team query error: " . $e->getMessage());
    $team = [];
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
      <span>Specialist Talent &bull; UK Governed</span>
    </div>

    <h1 class="mt-6 font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white max-w-4xl mx-auto">
      The Engineers &amp; Designers Behind<br>
      <span class="italic font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#67e8f9] to-[#818cf8] drop-shadow-[0_0_35px_rgba(56,189,248,0.45)]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;">Unity Peak</span>
    </h1>

    <p class="mx-auto mt-5 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Our UK-governed team brings cross-disciplinary depth across web engineering, mobile development, brand systems, predictive data analytics, and high-impact SEO link building.
    </p>
  </div>
</section>

<!-- Team Grid Section (Dark Luxury Theme) -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid gap-8 <?= count($team) === 1 ? 'max-w-md mx-auto' : (count($team) === 2 ? 'max-w-3xl mx-auto sm:grid-cols-2' : 'sm:grid-cols-2 lg:grid-cols-3 max-w-6xl mx-auto') ?> items-stretch">
      <?php if (!empty($team)): ?>
        <?php foreach ($team as $m): ?>
          <div class="group overflow-hidden rounded-2xl bg-[#0B1120] border border-white/10 shadow-2xl transition duration-300 hover:-translate-y-2 hover:border-blue-500/50 hover:bg-[#0E1528] flex flex-col justify-between">
            <div>
              <a href="<?= urlencode($m['slug']) ?>" class="block relative overflow-hidden">
                <?php if (!empty($m['image']) && file_exists(__DIR__ . '/' . $m['image'])): ?>
                  <div class="aspect-square overflow-hidden bg-[#070D1A]">
                    <img src="<?= e($m['image']) ?>" alt="<?= e($m['name']) ?>" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                  </div>
                <?php else: ?>
                  <div class="grid aspect-square place-items-center bg-gradient-to-br from-[#070D1A] via-[#0B1530] to-blue-900 font-display text-5xl font-extrabold text-white/90">
                    <?= e($m['initials'] ?: substr($m['name'], 0, 2)) ?>
                  </div>
                <?php endif; ?>
                <div class="absolute inset-0 bg-gradient-to-t from-[#0B1120] via-transparent to-transparent opacity-60 pointer-events-none"></div>
              </a>

              <div class="p-6">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-500/10 border border-blue-500/25 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-sky-400">
                  <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                  <?= e($m['title']) ?>
                </span>
                
                <h3 class="mt-3 font-display text-xl font-bold text-white transition-colors group-hover:text-sky-300">
                  <a href="<?= urlencode($m['slug']) ?>"><?= e($m['name']) ?></a>
                </h3>
                
                <p class="mt-2 text-xs leading-relaxed text-slate-400 line-clamp-3">
                  <?= e($m['short_intro']) ?>
                </p>

                <?php if (!empty($m['skills'])): 
                  $skills = array_slice(explode(',', $m['skills']), 0, 4);
                ?>
                  <div class="mt-4 flex flex-wrap gap-1.5">
                    <?php foreach ($skills as $sk): ?>
                      <span class="rounded-md bg-white/5 border border-white/10 px-2 py-0.5 text-[10px] font-semibold text-slate-300"><?= e(trim($sk)) ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <div class="border-t border-white/5 px-6 py-4 flex items-center justify-between text-xs mt-auto">
              <a href="<?= urlencode($m['slug']) ?>" class="font-bold text-sky-400 inline-flex items-center gap-1 group-hover:gap-1.5 transition-all">
                <span>View Profile</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </a>
              <div class="flex items-center gap-3">
                <?php if (!empty($m['portfolio_url'])): ?>
                  <a href="<?= e($m['portfolio_url']) ?>" target="_blank" rel="noopener noreferrer" class="font-bold text-slate-300 hover:text-sky-300 flex items-center gap-1 bg-white/5 px-2 py-1 rounded border border-white/10 transition" title="Personal Portfolio">
                    <svg class="h-3 w-3 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Portfolio</span>
                  </a>
                <?php endif; ?>
                <?php if (!empty($m['social_github'])): ?>
                  <a href="<?= e($m['social_github']) ?>" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-white font-bold transition" title="GitHub">GitHub</a>
                <?php endif; ?>
                <?php if (!empty($m['social_linkedin'])): ?>
                  <a href="<?= e($m['social_linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-sky-300 font-bold transition" title="LinkedIn">LinkedIn</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="col-span-4 text-center text-slate-400">No team members currently published.</p>
      <?php endif; ?>
    </div>

    <!-- Join the Team CTA -->
    <div class="mt-20 rounded-3xl bg-gradient-to-br from-[#0B1428] via-[#0E1A3D] to-[#121B3B] border border-blue-500/30 p-10 text-center shadow-2xl">
      <h3 class="font-display text-2xl sm:text-3xl font-bold text-white">Work With Dedicated UK Specialists</h3>
      <p class="mt-2 text-sm text-slate-300 max-w-xl mx-auto">Get a team of experts committed to delivering your software, design, or architectural vision.</p>
      <div class="mt-6">
        <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-8 py-3.5 text-sm font-semibold shadow-xl shadow-blue-600/30">
          <span>Start a Project</span>
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
