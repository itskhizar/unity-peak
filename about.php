<?php
/**
 * UNITY PEAK - About Unity Peak
 * UK-Based Digital Technology & Software Engineering Partner
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "About Unity Peak | UK IT Services & Software Engineering Partner";
$page_desc  = "Learn about Unity Peak, a UK IT services and software engineering company headquartered in Swindon, United Kingdom. Delivering bespoke software, cloud DevOps, AI automation, and authority SEO with 100% client IP ownership.";
$page_keywords = "About Unity Peak, UK IT services company, software engineering studio Swindon, IT services in UK, bespoke software agency UK, Swindon Wiltshire IT company";
$canonical_url = 'https://unity-peak.com/about';
$webpage_schema_type = 'AboutPage';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'About Us', 'url' => 'https://unity-peak.com/about'],
];
$is_solid_header = false;

try {
    $db = get_db();
    $stmt = $db->query("SELECT * FROM team WHERE is_active = 1 ORDER BY display_order ASC LIMIT 4");
    $team = $stmt->fetchAll();
} catch (Exception $e) {
    $team = [];
}

$wa_url = "https://wa.me/447399049848?text=" . urlencode("Hello Unity Peak, I would like to discuss a project. Please let me know how we can get started.");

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
      <span>About Unity Peak</span>
    </div>

    <h1 class="mt-6 font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white max-w-4xl mx-auto">
      Engineering Purposeful<br>
      <span class="italic font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#67e8f9] to-[#818cf8] drop-shadow-[0_0_35px_rgba(56,189,248,0.45)]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;">Digital Experiences</span>
    </h1>

    <p class="mx-auto mt-5 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Headquartered in Swindon, United Kingdom, Unity Peak partners with visionary founders and enterprises worldwide to architect scalable software, compelling brands, and data-driven systems.
    </p>
  </div>
</section>

<!-- Company Introduction & Mission Section (Dark Luxury Theme) -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid items-center gap-14 lg:grid-cols-12">
      <div class="lg:col-span-6">
        <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
          Our Foundation
        </span>
        <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
          A Modern Digital Technology Partner Built for Speed, Reliability and Long-Term Results
        </h2>
        <p class="mt-5 text-sm sm:text-base leading-relaxed text-slate-300">
          Unity Peak was established to resolve the disconnect between strategic business goals and technical execution. Too often, companies are forced to navigate fragmented vendors and disjointed contractors &mdash; one for development, another for design, and another for cloud infrastructure.
        </p>
        <p class="mt-4 text-sm sm:text-base leading-relaxed text-slate-300">
          We bring senior full-stack engineers, UI/UX researchers, brand strategists, and analytics architects together under one roof. Operating from our UK base at 137 Cricklade Road in Swindon, we provide clients across the globe with transparent governance, clear milestones, and complete intellectual property ownership.
        </p>

        <div class="mt-8 grid grid-cols-2 gap-6 border-t border-white/10 pt-6">
          <div>
            <p class="font-display text-3xl font-extrabold text-sky-400">100%</p>
            <p class="mt-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Client IP Ownership</p>
          </div>
          <div>
            <p class="font-display text-3xl font-extrabold text-purple-300">24 Hours</p>
            <p class="mt-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Scoping &amp; Turnaround</p>
          </div>
        </div>
      </div>

      <!-- Right Feature Card -->
      <div class="lg:col-span-6">
        <div class="relative rounded-3xl bg-[#0B1120] p-8 text-white shadow-2xl lg:p-12 border border-white/10">
          <div class="h-1.5 w-16 bg-gradient-to-r from-electric via-sky-400 to-violet rounded-full mb-6"></div>
          
          <span class="text-xs font-mono font-bold uppercase tracking-widest text-sky-400">Official UK Technology Partner</span>
          <h3 class="font-display text-2xl font-bold mt-1 text-white">Our Core Commitments</h3>
          
          <ul class="mt-6 space-y-4 text-sm text-slate-300">
            <li class="flex items-start gap-3">
              <svg class="h-5 w-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span><strong>Transparent UK Governance:</strong> Clear milestones, enforceable confidentiality, direct team access, and zero hidden fees.</span>
            </li>
            <li class="flex items-start gap-3">
              <svg class="h-5 w-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span><strong>Production-Grade Engineering:</strong> Modern PHP, modular architecture, automated test suites, and strict OWASP security standards.</span>
            </li>
            <li class="flex items-start gap-3">
              <svg class="h-5 w-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span><strong>Total Asset Transfer:</strong> All code repositories, database schemas, Figma components, and brand assets transfer fully to you upon milestone sign-off.</span>
            </li>
          </ul>

          <div class="mt-8 pt-6 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
            <span>Registered in the United Kingdom</span>
            <span class="font-mono text-sky-300">Swindon, SN2 1AD</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Mission, Vision & Values (Dark Luxury Cards) -->
<section class="relative bg-[#060A14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid gap-8 md:grid-cols-3">
      
      <!-- Mission -->
      <div class="rounded-2xl bg-[#0B1120] p-8 border border-white/10 shadow-xl hover:border-blue-500/40 transition">
        <div class="grid h-12 w-12 place-items-center rounded-xl bg-blue-500/10 text-sky-400">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
        </div>
        <h3 class="mt-5 font-display text-xl font-bold text-white">Our Mission</h3>
        <p class="mt-3 text-sm leading-relaxed text-slate-300">
          "To empower businesses with thoughtful digital solutions that turn ambitious ideas into meaningful results."
        </p>
      </div>

      <!-- Vision -->
      <div class="rounded-2xl bg-[#0B1120] p-8 border border-white/10 shadow-xl hover:border-purple-500/40 transition">
        <div class="grid h-12 w-12 place-items-center rounded-xl bg-purple-500/10 text-purple-300">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        </div>
        <h3 class="mt-5 font-display text-xl font-bold text-white">Our Vision</h3>
        <p class="mt-3 text-sm leading-relaxed text-slate-300">
          To become the premier UK-based full-spectrum digital partner recognized internationally for architectural integrity, creative distinction, and rapid project delivery.
        </p>
      </div>

      <!-- Values -->
      <div class="rounded-2xl bg-[#0B1120] p-8 border border-white/10 shadow-xl hover:border-emerald-500/40 transition">
        <div class="grid h-12 w-12 place-items-center rounded-xl bg-emerald-500/10 text-emerald-400">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <h3 class="mt-5 font-display text-xl font-bold text-white">Our Values</h3>
        <p class="mt-3 text-sm leading-relaxed text-slate-300">
          Integrity in scoping, precision in code, absolute respect for client intellectual property, and sustained accountability long after deployment.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Working Approach & Global Availability -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid items-center gap-14 lg:grid-cols-12">
      
      <div class="lg:col-span-6">
        <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
          Our Methodology
        </span>
        <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
          The Unity Peak Working Approach
        </h2>
        <div class="mt-6 space-y-4">
          <div class="flex items-start gap-4">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-blue-500/20 text-sky-300 text-xs font-bold">1</span>
            <div>
              <h4 class="font-display text-base font-bold text-white">Rapid Scoping &amp; Architecture Roadmap</h4>
              <p class="mt-1 text-xs sm:text-sm text-slate-400">We map user journeys, technical constraints, and data flows before a single line of production code is written.</p>
            </div>
          </div>
          <div class="flex items-start gap-4">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-blue-500/20 text-sky-300 text-xs font-bold">2</span>
            <div>
              <h4 class="font-display text-base font-bold text-white">Bespoke Design Systems</h4>
              <p class="mt-1 text-xs sm:text-sm text-slate-400">We create comprehensive, interactive prototypes in Figma with full component modularity and responsive states.</p>
            </div>
          </div>
          <div class="flex items-start gap-4">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-blue-500/20 text-sky-300 text-xs font-bold">3</span>
            <div>
              <h4 class="font-display text-base font-bold text-white">Agile Bi-Weekly Sprint Deliverables</h4>
              <p class="mt-1 text-xs sm:text-sm text-slate-400">Regular staging demos ensure you see working functionality continuously, with real-time feedback loops.</p>
            </div>
          </div>
          <div class="flex items-start gap-4">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-blue-500/20 text-sky-300 text-xs font-bold">4</span>
            <div>
              <h4 class="font-display text-base font-bold text-white">Rigorous Quality &amp; Security Auditing</h4>
              <p class="mt-1 text-xs sm:text-sm text-slate-400">Every release undergoes automated code scans, performance benchmarking, cross-browser tests, and security audits.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="lg:col-span-6">
        <div class="rounded-3xl border border-white/10 bg-[#0B1120] p-8 sm:p-10 shadow-2xl">
          <span class="inline-flex items-center gap-2 rounded-full bg-purple-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-purple-300 border border-purple-500/20">
            Global Project Availability
          </span>
          <h3 class="mt-4 font-display text-2xl font-bold text-white">Worldwide Collaboration</h3>
          <p class="mt-3 text-sm leading-6 text-slate-300">
            While based in Swindon, United Kingdom, Unity Peak operates globally. We adapt to your time zones across North America, Europe, the Middle East, and Asia.
          </p>
          
          <div class="mt-6 space-y-3 text-xs text-slate-300 font-medium">
            <div class="flex items-center gap-2">
              <svg class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>Synchronous weekly video calls via Google Meet / Zoom</span>
            </div>
            <div class="flex items-center gap-2">
              <svg class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>Asynchronous real-time channel via Slack or WhatsApp</span>
            </div>
            <div class="flex items-center gap-2">
              <svg class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>Direct GitHub repository access with branch reviews</span>
            </div>
          </div>

          <div class="mt-8 pt-6 border-t border-white/10 flex flex-wrap gap-3">
            <a href="start-project" class="btn-peak-primary rounded-full px-6 py-3 text-xs font-semibold shadow-lg">Start a Project</a>
            <a href="contact" class="btn-peak-secondary rounded-full border border-white/20 bg-white/5 px-6 py-3 text-xs font-semibold text-white hover:bg-white/10 transition">Contact UK Office</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Team Preview on About -->
<?php if (!empty($team)): ?>
<section class="relative bg-[#060A14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="mb-12 flex flex-col justify-between gap-4 md:flex-row md:items-end">
      <div>
        <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
          Leadership
        </span>
        <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white md:text-4xl">Meet the Unity Peak Team</h2>
      </div>
      <a href="team" class="inline-flex items-center gap-1 font-semibold text-sky-400 text-sm hover:underline">Full Team Directory <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg></a>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($team as $m): ?>
        <a href="<?= urlencode($m['slug']) ?>" class="group overflow-hidden rounded-2xl bg-[#0B1120] border border-white/10 shadow-xl transition hover:-translate-y-1 hover:border-blue-500/40 hover:bg-[#0E1528]">
          <div class="grid aspect-square place-items-center bg-gradient-to-br from-[#070D1A] via-[#0B1530] to-blue-900 font-display text-5xl font-extrabold text-white/90">
            <?= e($m['initials'] ?: substr($m['name'], 0, 2)) ?>
          </div>
          <div class="p-6">
            <h3 class="font-display text-base font-bold text-white group-hover:text-sky-300 transition-colors"><?= e($m['name']) ?></h3>
            <p class="text-xs font-medium text-sky-400 mt-1"><?= e($m['title']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA Banner -->
<section class="hero relative overflow-hidden py-24 text-center text-white border-t border-white/5">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-3xl px-5 z-10">
    <h2 class="font-display text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">Partner with Unity Peak Today</h2>
    <p class="mx-auto mt-4 max-w-xl text-base sm:text-lg text-slate-300">Let us discuss your goals and show you how our multi-disciplinary UK team accelerates development and enhances quality.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-4">
      <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-8 py-4 font-semibold text-base shadow-xl shadow-blue-600/30">
        <span>Start Your Project</span>
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
      </a>
      <a href="contact" class="btn-peak-secondary inline-flex items-center gap-2 rounded-full px-8 py-4 font-semibold text-base border border-white/20 bg-white/5 hover:bg-white/10 transition">
        <span>Contact Our Office</span>
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
