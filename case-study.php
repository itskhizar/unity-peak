<?php
/**
 * UNITY PEAK - Case Study Detail View
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$slug = trim($_GET['slug'] ?? '');
$id   = (int)($_GET['id'] ?? 0);

if (empty($slug) && $id <= 0) {
    header("Location: portfolio");
    exit;
}

try {
    $db = get_db();
    if (!empty($slug)) {
        $stmt = $db->prepare("SELECT p.*, s.title AS service_title, s.slug AS service_slug FROM portfolio p LEFT JOIN services s ON p.service_id = s.id WHERE p.slug = ? AND p.is_published = 1 LIMIT 1");
        $stmt->execute([$slug]);
    } else {
        $stmt = $db->prepare("SELECT p.*, s.title AS service_title, s.slug AS service_slug FROM portfolio p LEFT JOIN services s ON p.service_id = s.id WHERE p.id = ? AND p.is_published = 1 LIMIT 1");
        $stmt->execute([$id]);
    }
    $project = $stmt->fetch();

    if (!$project) {
        http_response_code(404);
        include __DIR__ . '/404.php';
        exit;
    }

    // Canonical 301 Permanent Redirect from legacy query URL to clean root slug
    if (isset($_SERVER['REQUEST_URI']) && (strpos($_SERVER['REQUEST_URI'], 'case-study') !== false || strpos($_SERVER['REQUEST_URI'], '?slug=') !== false)) {
        header("HTTP/1.1 301 Moved Permanently");
        header("Location: /" . $project['slug']);
        exit;
    }

    // Related projects
    $stmt_related = $db->prepare("SELECT * FROM portfolio WHERE id != ? AND is_published = 1 ORDER BY (category = ?) DESC, id DESC LIMIT 3");
    $stmt_related->execute([$project['id'], $project['category']]);
    $related_projects = $stmt_related->fetchAll();

} catch (Exception $e) {
    error_log("Case study error: " . $e->getMessage());
    header("Location: portfolio");
    exit;
}

$page_title = (!empty($project['meta_title'])) ? $project['meta_title'] : $project['title'] . " | Case Study — Unity Peak UK";
$page_desc  = (!empty($project['meta_desc'])) ? $project['meta_desc'] : $project['short_desc'];
$canonical_url = 'https://unity-peak.com/' . $project['slug'];
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'Portfolio', 'url' => 'https://unity-peak.com/portfolio'],
    ['name' => $project['title'], 'url' => $canonical_url],
];
if (!empty($project['image'])) {
    $og_image = 'https://unity-peak.com/' . ltrim($project['image'], '/');
    $og_image_alt = $project['title'] . ' — Unity Peak Case Study';
}
$is_solid_header = false;

// Schema.org CreativeWork JSON-LD
$schema_json = json_encode([
    "@context" => "https://schema.org",
    "@type" => "CreativeWork",
    "@id" => $canonical_url . "#casestudy",
    "url" => $canonical_url,
    "name" => $project['title'],
    "headline" => $project['title'],
    "description" => $project['short_desc'],
    "image" => $og_image ?? "https://unity-peak.com/images/logo.png",
    "creator" => ["@id" => "https://unity-peak.com/#organization"],
    "provider" => ["@id" => "https://unity-peak.com/#organization"]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-20 pt-32 text-white lg:pb-24 lg:pt-40">
  <div class="grid-bg absolute inset-0"></div>
  
  <!-- Ambient Glow -->
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-80 w-[600px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1280px] px-5 lg:px-8 z-10">
    <nav class="mb-6 flex items-center gap-2 text-xs font-semibold text-slate-400">
      <a href="./" class="hover:text-sky-300 transition-colors">Home</a>
      <svg class="h-3 w-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      <a href="portfolio" class="hover:text-sky-300 transition-colors">Portfolio</a>
      <svg class="h-3 w-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      <span class="text-white"><?= e($project['title']) ?></span>
    </nav>

    <div class="max-w-3xl">
      <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300 backdrop-blur-md">
        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span><?= e(strtoupper($project['category'])) ?> Case Study</span>
      </div>
      <h1 class="mt-4 font-display text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl text-white">
        <?= e($project['title']) ?>
      </h1>
      <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed">
        <?= e($project['short_desc']) ?>
      </p>

      <?php if (!empty($project['project_url'])): ?>
        <div class="mt-6 flex flex-wrap items-center gap-3">
          <a href="<?= e($project['project_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-2.5 text-xs font-bold text-white shadow-lg shadow-emerald-500/25 hover:from-emerald-400 hover:to-teal-500 transition duration-200">
            <span>Visit Live Website</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
          </a>
          <a href="start-project?service=<?= urlencode($project['service_slug'] ?: 'web-design-engineering') ?>" class="inline-flex items-center gap-2 rounded-full border border-sky-400/30 bg-blue-500/10 px-5 py-2.5 text-xs font-semibold text-sky-300 hover:bg-blue-500/20 hover:text-white transition duration-200">
            <span>Request Similar Architecture</span>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Case Study Detail Content (Dark Luxury Theme) -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid gap-12 lg:grid-cols-12">
      
      <!-- Main Story -->
      <div class="lg:col-span-8 space-y-12">
        
        <!-- Main Image / Showcase -->
        <div class="relative aspect-[16/9] overflow-hidden rounded-3xl border border-white/10 shadow-2xl bg-[#070D1A]">
          <?= render_project_cover($project) ?>
        </div>

        <!-- Case Study Sections -->
        <div class="space-y-8">
          <?php if (!empty($project['challenge'])): ?>
            <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 shadow-xl">
              <span class="text-xs font-bold uppercase tracking-wider text-purple-400 font-mono">The Challenge</span>
              <h2 class="mt-2 font-display text-2xl font-bold text-white">What Problem Needed Solving?</h2>
              <p class="mt-3 leading-relaxed text-slate-300 text-sm sm:text-base"><?= nl2br(e($project['challenge'])) ?></p>
            </div>
          <?php endif; ?>

          <?php if (!empty($project['solution'])): ?>
            <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 shadow-xl">
              <span class="text-xs font-bold uppercase tracking-wider text-sky-400 font-mono">The Solution &amp; Architecture</span>
              <h2 class="mt-2 font-display text-2xl font-bold text-white">How Unity Peak Engineered the Outcome</h2>
              <p class="mt-3 leading-relaxed text-slate-300 text-sm sm:text-base"><?= nl2br(e($project['solution'])) ?></p>
            </div>
          <?php endif; ?>

          <?php if (!empty($project['results'])): ?>
            <div class="rounded-2xl border border-blue-500/30 bg-gradient-to-br from-[#0B1428] via-[#0E1A3D] to-[#121B3B] p-8 text-white shadow-2xl">
              <span class="text-xs font-bold uppercase tracking-wider text-emerald-400 font-mono">Impact &amp; Results</span>
              <h2 class="mt-2 font-display text-2xl font-bold">Measurable Commercial Results</h2>
              <p class="mt-3 leading-relaxed text-slate-200 text-sm sm:text-base"><?= nl2br(e($project['results'])) ?></p>
            </div>
          <?php endif; ?>

          <?php if (!empty($project['full_desc'])): ?>
            <div class="prose prose-invert max-w-none text-slate-300 leading-relaxed text-sm sm:text-base">
              <?= $project['full_desc'] ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Project CTA Box -->
        <div class="rounded-3xl bg-gradient-to-br from-[#0B1428] via-[#0E1A3D] to-[#121B3B] border border-blue-500/30 p-8 text-center sm:p-12 shadow-2xl">
          <h3 class="font-display text-2xl sm:text-3xl font-bold text-white">Inspired by this project?</h3>
          <p class="mt-2 text-sm text-slate-300 max-w-lg mx-auto">We can engineer a comparable high-impact digital solution tailored to your operational requirements.</p>
          <div class="mt-6 flex flex-wrap justify-center gap-4">
            <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-8 py-3.5 text-sm font-semibold shadow-xl shadow-blue-600/30">
              <span>Start Your Project</span>
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
          </div>
        </div>

      </div>

      <!-- Project Metadata Sidebar -->
      <aside class="space-y-8 lg:col-span-4">
        <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-7 shadow-xl">
          <h3 class="font-display text-lg font-bold text-white">Project Metadata</h3>
          <ul class="mt-5 space-y-4 text-sm divide-y divide-white/5">
            <li class="flex justify-between pt-3">
              <span class="text-slate-400">Client / Brand</span>
              <span class="font-semibold text-white"><?= e($project['client_name'] ?: 'Verified Commercial Client') ?></span>
            </li>
            <li class="flex justify-between pt-3">
              <span class="text-slate-400">Industry</span>
              <span class="font-semibold text-white"><?= e($project['industry'] ?: 'Enterprise') ?></span>
            </li>
            <li class="flex justify-between pt-3 items-center">
              <span class="text-slate-400">Related Service</span>
              <?php if (!empty($project['service_slug'])): ?>
                <a href="<?= e($project['service_slug']) ?>" class="font-bold text-sky-400 hover:text-sky-300 inline-flex items-center gap-1">
                  <span><?= e($project['service_title']) ?></span>
                  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
              <?php else: ?>
                <span class="font-bold text-sky-400 uppercase"><?= e($project['category']) ?></span>
              <?php endif; ?>
            </li>
            <?php if (!empty($project['technologies'])): ?>
              <li class="pt-3">
                <span class="text-slate-400 block mb-1">Technologies</span>
                <span class="font-semibold text-slate-200"><?= e($project['technologies']) ?></span>
              </li>
            <?php endif; ?>
            <?php if (!empty($project['project_url'])): ?>
              <li class="pt-3">
                <span class="text-slate-400 block mb-2 text-xs uppercase tracking-wider font-semibold">Live Platform URL</span>
                <a href="<?= e($project['project_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-between w-full rounded-xl border border-emerald-400/30 bg-emerald-500/10 px-3.5 py-2.5 text-xs font-bold text-emerald-300 hover:bg-emerald-500/20 hover:text-white transition shadow-sm group">
                  <span class="truncate max-w-[200px]"><?= e(preg_replace('#^https?://(www\.)?#', '', rtrim($project['project_url'], '/'))) ?></span>
                  <span class="inline-flex items-center gap-1 text-[11px] uppercase tracking-wider text-emerald-400 group-hover:text-white transition">
                    <span>Visit</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                  </span>
                </a>
              </li>
            <?php endif; ?>
          </ul>
        </div>

        <!-- Related Case Studies -->
        <?php if (!empty($related_projects)): ?>
          <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-7 shadow-xl">
            <h3 class="font-display text-lg font-bold text-white">Related Studies</h3>
            <div class="mt-4 space-y-3">
              <?php foreach ($related_projects as $rp): ?>
                <a href="<?= urlencode($rp['slug']) ?>" class="group block rounded-xl border border-white/5 bg-white/[0.02] p-4 transition hover:border-sky-400/40 hover:bg-white/[0.05]">
                  <span class="text-[10px] font-bold uppercase text-sky-400"><?= e($rp['category']) ?></span>
                  <h4 class="font-display text-sm font-semibold text-white group-hover:text-sky-300 transition-colors"><?= e($rp['title']) ?></h4>
                  <p class="mt-1 text-xs text-slate-400 line-clamp-1"><?= e($rp['short_desc']) ?></p>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </aside>

    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
