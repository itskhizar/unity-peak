<?php
/**
 * UNITY PEAK - Team Member Profile
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$slug = trim($_GET['slug'] ?? '');
$id   = (int)($_GET['id'] ?? 0);

if (empty($slug) && $id <= 0) {
    header("Location: team");
    exit;
}

try {
    $db = get_db();
    if (!empty($slug)) {
        $stmt = $db->prepare("SELECT * FROM team WHERE slug = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$slug]);
    } else {
        $stmt = $db->prepare("SELECT * FROM team WHERE id = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$id]);
    }
    $member = $stmt->fetch();

    if (!$member) {
        http_response_code(404);
        include __DIR__ . '/404.php';
        exit;
    }

    // Canonical 301 Permanent Redirect from legacy query URL to clean root slug
    if (isset($_SERVER['REQUEST_URI']) && (strpos($_SERVER['REQUEST_URI'], 'team-member') !== false || strpos($_SERVER['REQUEST_URI'], '?slug=') !== false)) {
        header("HTTP/1.1 301 Moved Permanently");
        header("Location: /" . $member['slug']);
        exit;
    }

    // Other team members
    $stmt_others = $db->prepare("SELECT * FROM team WHERE id != ? AND is_active = 1 ORDER BY display_order ASC LIMIT 3");
    $stmt_others->execute([$member['id']]);
    $other_members = $stmt_others->fetchAll();

} catch (Exception $e) {
    error_log("Team member error: " . $e->getMessage());
    header("Location: team");
    exit;
}

$page_title = $member['name'] . " — " . $member['title'] . " | Unity Peak UK";
$page_desc  = (!empty($member['short_intro'])) ? $member['short_intro'] : "Meet " . $member['name'] . ", " . $member['title'] . " at Unity Peak UK.";
$canonical_url = 'https://unity-peak.com/' . $member['slug'];
$webpage_schema_type = 'ProfilePage';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'Team', 'url' => 'https://unity-peak.com/team'],
    ['name' => $member['name'], 'url' => $canonical_url],
];
if (!empty($member['image'])) {
    $og_image = 'https://unity-peak.com/' . ltrim($member['image'], '/');
    $og_image_alt = $member['name'] . ' — ' . $member['title'] . ' at Unity Peak';
}
$schema_json = json_encode([
    "@context" => "https://schema.org",
    "@type" => "Person",
    "@id" => $canonical_url . "#person",
    "name" => $member['name'],
    "jobTitle" => $member['title'],
    "description" => $page_desc,
    "url" => $canonical_url,
    "image" => $og_image ?? "https://unity-peak.com/images/logo.png",
    "worksFor" => ["@id" => "https://unity-peak.com/#organization"]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
$is_solid_header = false;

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
      <a href="team" class="hover:text-sky-300 transition-colors">Team</a>
      <svg class="h-3 w-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      <span class="text-white"><?= e($member['name']) ?></span>
    </nav>

    <div class="flex flex-col gap-6 md:flex-row md:items-center">
      <div>
        <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300 backdrop-blur-md">
          <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
          <span>Leadership &amp; Engineering</span>
        </div>
        <h1 class="mt-4 font-display text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl text-white">
          <?= e($member['name']) ?>
        </h1>
        <p class="mt-2 text-xl font-medium text-sky-400">
          <?= e($member['title']) ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Profile Body (Dark Luxury Theme) -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid gap-12 lg:grid-cols-12">
      
      <!-- Left: Photo & Quick Meta -->
      <aside class="space-y-8 lg:col-span-4">
        <div class="overflow-hidden rounded-3xl border border-white/10 shadow-2xl bg-[#0B1120] p-4">
          <?php if (!empty($member['image']) && file_exists(__DIR__ . '/' . $member['image'])): ?>
            <div class="aspect-square overflow-hidden rounded-2xl bg-[#070D1A]">
              <img src="<?= e($member['image']) ?>" alt="<?= e($member['name']) ?>" loading="lazy" decoding="async" class="h-full w-full object-cover">
            </div>
          <?php else: ?>
            <div class="grid aspect-square place-items-center rounded-2xl bg-gradient-to-br from-[#070D1A] via-[#0B1530] to-blue-900 font-display text-8xl font-extrabold text-white/90">
              <?= e($member['initials'] ?: substr($member['name'], 0, 2)) ?>
            </div>
          <?php endif; ?>

          <div class="mt-6 p-4">
            <h3 class="font-display text-xl font-bold text-white"><?= e($member['name']) ?></h3>
            <p class="text-xs font-semibold text-sky-400"><?= e($member['title']) ?></p>

            <hr class="my-4 border-white/5">

            <div class="space-y-3 text-xs text-slate-300">
              <?php if (!empty($member['experience'])): ?>
                <div>
                  <span class="font-bold text-slate-400 block uppercase tracking-wider text-[10px] font-mono">Experience</span>
                  <span class="font-medium text-white"><?= e($member['experience']) ?></span>
                </div>
              <?php endif; ?>

              <?php if (!empty($member['portfolio_url'])): ?>
                <div class="pt-2">
                  <a href="<?= e($member['portfolio_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-bold text-sky-400 hover:text-sky-300">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>View Personal Portfolio</span>
                  </a>
                </div>
              <?php endif; ?>

              <?php if (!empty($member['social_linkedin'])): ?>
                <div class="pt-1">
                  <a href="<?= e($member['social_linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-bold text-slate-300 hover:text-sky-400 transition-colors">
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    <span>LinkedIn Profile</span>
                  </a>
                </div>
              <?php endif; ?>

              <?php if (!empty($member['social_github'])): ?>
                <div class="pt-1">
                  <a href="<?= e($member['social_github']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-bold text-slate-300 hover:text-white transition-colors">
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    <span>GitHub Profile</span>
                  </a>
                </div>
              <?php endif; ?>

              <?php if (!empty($member['social_twitter'])): ?>
                <div class="pt-1">
                  <a href="<?= e($member['social_twitter']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-bold text-slate-300 hover:text-sky-400 transition-colors">
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    <span>Twitter / X</span>
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </aside>

      <!-- Right: Biography & Skills -->
      <div class="lg:col-span-8 space-y-10">
        
        <?php if (!empty($member['bio'])): ?>
          <div>
            <h3 class="font-display text-2xl font-bold text-white">About <?= e($member['name']) ?></h3>
            <div class="max-w-none text-slate-300 leading-relaxed text-sm sm:text-base mt-4 space-y-4">
              <p><?= nl2br(e($member['bio'])) ?></p>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($member['specialties'])): ?>
          <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-7 shadow-xl">
            <h4 class="font-display text-lg font-bold text-white">Areas of Specialisation</h4>
            <div class="mt-4 flex flex-wrap gap-2">
              <?php foreach (explode(',', $member['specialties']) as $sp): ?>
                <span class="rounded-xl border border-blue-500/30 bg-blue-500/10 px-3.5 py-1.5 text-xs font-semibold text-sky-300">
                  <?= e(trim($sp)) ?>
                </span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($member['skills'])): ?>
          <div>
            <h4 class="font-display text-lg font-bold text-white">Technical Skills &amp; Proficiencies</h4>
            <div class="mt-4 flex flex-wrap gap-2">
              <?php foreach (explode(',', $member['skills']) as $sk): ?>
                <span class="rounded-lg bg-white/5 border border-white/10 px-3 py-1 text-xs font-semibold text-slate-300">
                  <?= e(trim($sk)) ?>
                </span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Callout Banner -->
        <div class="rounded-3xl bg-gradient-to-br from-[#0B1428] via-[#0E1A3D] to-[#121B3B] p-8 sm:p-10 text-white relative overflow-hidden border border-blue-500/30 shadow-2xl">
          <h4 class="font-display text-2xl font-bold">Collaborate with <?= e($member['name']) ?> &amp; Team</h4>
          <p class="mt-2 text-sm text-slate-300">Submit your project brief to receive technical architectural recommendations and dedicated scoping.</p>
          <div class="mt-6">
            <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-8 py-3.5 text-sm font-semibold shadow-xl shadow-blue-600/30">
              <span>Start a Project</span>
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
