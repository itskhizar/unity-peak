<?php
/**
 * UNITY PEAK - Official Homepage
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 * Design System: Dark Midnight Navy Luxury, Centered Typography Hero, RhinoRank SEO Outreach, 14 DB Services
 */
require_once __DIR__ . '/include/functions.php';

$page_title = 'Unity Peak | IT Services UK, Bespoke Software & Cloud Engineering';
$page_desc  = 'Unity Peak is a UK IT services and software engineering company in Swindon, United Kingdom. We deliver bespoke web & mobile applications, cloud DevOps, AI automation, dedicated engineering teams, and authority SEO across the UK and worldwide.';
$page_keywords = 'IT services UK, IT services in UK, UK IT services company, bespoke software development UK, Swindon IT company, London IT services, web development UK, web application development, mobile app development UK, cloud infrastructure DevOps UK, AI automation engines, authority SEO and curated links UK, dedicated engineering teams, Unity Peak';
$canonical_url = 'https://unity-peak.com/';
$is_solid_header = false;

// Homepage AEO FAQPage Schema (strictly matches visible FAQ section below)
$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'What IT services does Unity Peak provide in the UK?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Unity Peak provides 14 specialist IT and digital engineering services across the UK from our Swindon headquarters, including bespoke website development, custom web and SaaS applications, iOS and Android mobile apps, cloud infrastructure and DevOps, AI automation engines, dedicated engineering squads, e-commerce development, data science and Power BI analytics, brand identity design, and white-hat authority SEO.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Where is Unity Peak located and which UK cities do you serve?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Unity Peak is headquartered at 137 Cricklade Road, Swindon, Wiltshire, SN2 1AD, United Kingdom. We serve startups, SMEs, and enterprises across London, Swindon, Manchester, Birmingham, Bristol, Leeds, Reading, Oxford, Edinburgh, Glasgow, and internationally across Europe, North America, and the Middle East.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Do clients receive 100% ownership of source code and intellectual property?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Yes. Every software engineering, web development, mobile application, and cloud architecture engagement includes full 100% client intellectual property and source code ownership upon milestone completion, protected by a mutual NDA.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'How quickly can Unity Peak scope and start an IT or software project?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Our UK technical leads respond to all enquiries within one business day and deliver a formal technical architecture brief, timeline, and transparent milestone quote within 24 hours of discovery.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Does Unity Peak offer dedicated engineering teams and ongoing SLA support?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Yes. We provide UK-governed dedicated full-stack engineering teams, DevOps monitoring, and production support backed by a 99.95% uptime SLA aligned to GMT/BST business hours.'
            ]
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

// Query dynamic content from MySQL
try {
    $db = get_db();
    
    // Fetch all active services ordered by display_order
    $stmt_services = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY display_order ASC");
    $services = $stmt_services->fetchAll();
    
    // Published Portfolio Projects
    $stmt_portfolio = $db->query("SELECT * FROM portfolio WHERE is_published = 1 ORDER BY is_featured DESC, id DESC LIMIT 9");
    $portfolio_items = $stmt_portfolio->fetchAll();
    
    // Active Team Members
    $stmt_team = $db->query("SELECT * FROM team WHERE is_active = 1 ORDER BY display_order ASC LIMIT 4");
    $team_members = $stmt_team->fetchAll();
    
    // Published Blog Posts
    $stmt_blog = $db->query("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY published_at DESC LIMIT 3");
    $blog_posts = $stmt_blog->fetchAll();

} catch (Exception $e) {
    error_log("Homepage query error: " . $e->getMessage());
    $services = [];
    $portfolio_items = [];
    $team_members = [];
    $blog_posts = [];
}

$wa_url = "https://wa.me/447399049848?text=" . urlencode("Hello Unity Peak, I would like to discuss a project. Please let me know how we can get started.");

include __DIR__ . '/include/header.php';
?>

<!-- ============================================================== -->
<!-- 1. HERO SECTION: Centered Typography, Badges & Stats Counter Grid -->
<!-- ============================================================== -->
<section class="hero relative overflow-hidden pb-20 pt-32 text-white lg:pb-28 lg:pt-40">
  <div class="grid-bg absolute inset-0"></div>
  
  <!-- Subtle Ambient Glow Orbs -->
  <div class="absolute left-1/2 top-1/4 -translate-x-1/2 -translate-y-1/2 h-96 w-[700px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-64 w-[450px] rounded-full bg-violet/20 blur-[100px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1280px] px-5 lg:px-8 text-center z-10">
    
    <!-- Location & Status Badge -->
    <div class="inline-flex items-center gap-2.5 rounded-full border border-sky-400/25 bg-[#0B1530]/80 px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300 backdrop-blur-md shadow-lg shadow-blue-900/30">
      <span class="relative flex h-2 w-2">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
      </span>
      <span>UK IT SERVICES &amp; SOFTWARE ENGINEERING &bull; SWINDON, UK HEADQUARTERS</span>
    </div>

    <!-- Centered Main Headline -->
    <h1 class="mt-8 font-display text-4xl sm:text-6xl lg:text-[72px] font-extrabold leading-[1.08] tracking-tight text-white max-w-5xl mx-auto">
      UK IT Services &amp; <span class="italic font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#67e8f9] to-[#818cf8] drop-shadow-[0_0_35px_rgba(56,189,248,0.45)]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;">Engineered Software,</span><br>
      shipped with precision.
    </h1>

    <!-- Centered Subtitle Paragraph -->
    <p class="mt-6 max-w-3xl mx-auto text-base sm:text-lg lg:text-xl leading-relaxed text-slate-300">
      Trusted UK IT services partner in Swindon empowering businesses across London, Manchester, Bristol, and worldwide with bespoke web &amp; mobile software, cloud DevOps, AI automation, and authority SEO &mdash; delivered on time with 100% IP ownership.
    </p>

    <!-- Dual Centered CTAs -->
    <div class="mt-10 flex flex-wrap justify-center items-center gap-4">
      <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2.5 rounded-full px-8 py-4 font-semibold text-sm sm:text-base shadow-xl shadow-blue-600/30 hover:scale-[1.02] transition">
        <span>Start a project</span>
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
      </a>
      <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" class="btn-peak-secondary inline-flex items-center gap-2.5 rounded-full px-8 py-4 font-semibold text-sm sm:text-base border border-white/20 bg-white/5 backdrop-blur-md hover:bg-white/10 hover:border-white/30 transition">
        <span>Discuss on WhatsApp</span>
        <svg class="h-5 w-5 fill-[#25D366]" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
      </a>
    </div>

    <!-- Boxed Stats Counter Grid -->
    <div class="mt-14 max-w-4xl mx-auto rounded-2xl border border-white/10 bg-[#070D1C]/80 backdrop-blur-xl shadow-2xl p-6 sm:p-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-0 md:divide-x md:divide-white/10">
        
        <div class="px-4 text-center">
          <div class="font-display text-3xl sm:text-4xl font-extrabold text-white">40+</div>
          <div class="mt-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Projects Delivered</div>
        </div>

        <div class="px-4 text-center">
          <div class="font-display text-3xl sm:text-4xl font-extrabold text-sky-400">99.95%</div>
          <div class="mt-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Production SLA</div>
        </div>

        <div class="px-4 text-center">
          <div class="font-display text-3xl sm:text-4xl font-extrabold text-purple-300">14</div>
          <div class="mt-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Disciplines Offered</div>
        </div>

        <div class="px-4 text-center">
          <div class="font-display text-3xl sm:text-4xl font-extrabold text-white">8+ Yrs</div>
          <div class="mt-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Engineering Leadership</div>
        </div>

      </div>
    </div>

    <!-- Cross-Sector Specialisation Bar -->
    <div class="mt-8 pt-6 border-t border-white/5 max-w-4xl mx-auto">
      <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-400 mb-3">
        Cross-Sector Specialisation Across Enterprise &amp; Scale-ups
      </p>
      <div class="flex flex-wrap justify-center items-center gap-x-4 gap-y-2 text-xs text-slate-300">
        <span class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span>FinTech &amp; Banking</span>
        <span class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>E-Commerce &amp; Retail</span>
        <span class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-purple-400"></span>Enterprise ERP &amp; Operations</span>
        <span class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>Real Estate Tech</span>
        <span class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>Healthcare &amp; MedTech</span>
        <span class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>Global Logistics</span>
        <span class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>Science &amp; Research</span>
      </div>
    </div>

  </div>
</section>

<!-- ============================================================== -->
<!-- 2. DISCIPLINES SECTION: 6 Primary Cards + RhinoRank Outreach Card -->
<!-- ============================================================== -->
<section id="disciplines" class="relative bg-[#070B14] py-24 text-white border-t border-white/5">
  <div class="relative mx-auto max-w-[1280px] px-5 lg:px-8">
    
    <!-- Section Header Row -->
    <div class="grid lg:grid-cols-12 gap-8 items-end mb-14">
      <div class="lg:col-span-7">
        <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
          Our Disciplines
        </span>
        <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight text-white">
          Everything modern businesses &amp; startups need,<br>
          <span class="italic bg-gradient-to-r from-sky-400 to-indigo-300 bg-clip-text text-transparent">engineered under one squad.</span>
        </h2>
      </div>
      <div class="lg:col-span-5 text-slate-400 text-sm sm:text-base leading-relaxed">
        <p>
          Seven specialized engineering practices composed for real commercial growth: bespoke web platforms, custom software, mobile apps, cloud devops, AI automation, and authority link outreach.
        </p>
      </div>
    </div>

    <!-- Category Filter Tabs -->
    <div class="mb-10 flex flex-wrap gap-2 border-b border-white/10 pb-4" role="tablist">
      <button id="tab-all" onclick="filterDisciplines('all')" class="disc-tab active px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-electric text-white shadow-md shadow-blue-500/20 transition">
        All 14 Disciplines
      </button>
      <button id="tab-core" onclick="filterDisciplines('core')" class="disc-tab px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 transition border border-white/10">
        Engineering Squads
      </button>
      <button id="tab-seo" onclick="filterDisciplines('seo')" class="disc-tab px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 transition border border-white/10">
        Authority SEO &amp; Outreach
      </button>
    </div>

    <!-- Core 6 Cards Grid (Hidden initially in favor of dynamic 14 services) -->
    <div id="grid-core" class="hidden grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      
      <!-- Card 1: Web Design & Engineering -->
      <div class="group relative flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0B1120] p-7 transition duration-300 hover:border-blue-500/50 hover:bg-[#0E1528] hover:-translate-y-1">
        <div>
          <div class="flex items-center justify-between">
            <div class="grid h-12 w-12 place-items-center rounded-xl bg-blue-500/10 border border-blue-500/20 text-sky-400 group-hover:scale-105 transition">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <span class="rounded-full bg-white/5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 border border-white/10">Full-Stack</span>
          </div>
          <h3 class="mt-6 font-display text-xl font-bold text-white group-hover:text-sky-300 transition-colors">
            Web Design &amp; Engineering
          </h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            Modern, highly-custom, headless architectures, micro-frontends, JAMstack, and web platforms with performance budgets under 1.2s LCP.
          </p>
          <ul class="mt-5 space-y-2 border-t border-white/5 pt-4 text-xs text-slate-300">
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
              <span>Laravel 11, PHP 8, React &amp; Next.js</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
              <span>PWA / Offline-first capability built-in</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
              <span>Design systems tailored to your code</span>
            </li>
          </ul>
        </div>
        <div class="mt-7 pt-4 border-t border-white/5">
          <a href="website-development" class="inline-flex items-center gap-1.5 text-xs font-semibold text-sky-400 hover:text-sky-300 transition">
            <span>Learn more about Web Engineering</span>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </div>

      <!-- Card 2: Custom Software Development -->
      <div class="group relative flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0B1120] p-7 transition duration-300 hover:border-indigo-500/50 hover:bg-[#0E1528] hover:-translate-y-1">
        <div>
          <div class="flex items-center justify-between">
            <div class="grid h-12 w-12 place-items-center rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 group-hover:scale-105 transition">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <span class="rounded-full bg-white/5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 border border-white/10">Bespoke</span>
          </div>
          <h3 class="mt-6 font-display text-xl font-bold text-white group-hover:text-indigo-300 transition-colors">
            Custom Software Development
          </h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            Scalable bespoke ERPs, database-driven decision systems, and mission-operational architectures delivered without technical compromises.
          </p>
          <ul class="mt-5 space-y-2 border-t border-white/5 pt-4 text-xs text-slate-300">
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
              <span>Node / TypeScript, Go &amp; Rust microservices</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
              <span>PostgreSQL, Redis &amp; Event-Driven pipelines</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
              <span>Zero-trust audit-trail system architectures</span>
            </li>
          </ul>
        </div>
        <div class="mt-7 pt-4 border-t border-white/5">
          <a href="web-application-development" class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition">
            <span>Learn more about Enterprise Software</span>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </div>

      <!-- Card 3: Cloud Infrastructure & DevOps -->
      <div class="group relative flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0B1120] p-7 transition duration-300 hover:border-sky-500/50 hover:bg-[#0E1528] hover:-translate-y-1">
        <div>
          <div class="flex items-center justify-between">
            <div class="grid h-12 w-12 place-items-center rounded-xl bg-sky-500/10 border border-sky-500/20 text-sky-400 group-hover:scale-105 transition">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
            </div>
            <span class="rounded-full bg-white/5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 border border-white/10">Cloud Ops</span>
          </div>
          <h3 class="mt-6 font-display text-xl font-bold text-white group-hover:text-sky-300 transition-colors">
            Cloud Infrastructure &amp; DevOps
          </h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            Zero-downtime containerized setups, automated CI/CD continuous deployment, and deep speed optimization across AWS, GCP, Azure, and DO.
          </p>
          <ul class="mt-5 space-y-2 border-t border-white/5 pt-4 text-xs text-slate-300">
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
              <span>Terraform, Kubernetes &amp; Docker runtimes</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
              <span>CI/CD automation on GitHub &amp; GitLab actions</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
              <span>SOC2 &amp; ISO 27001 security hardening</span>
            </li>
          </ul>
        </div>
        <div class="mt-7 pt-4 border-t border-white/5">
          <a href="cloud-infrastructure-devops" class="inline-flex items-center gap-1.5 text-xs font-semibold text-sky-400 hover:text-sky-300 transition">
            <span>Learn more about Cloud &amp; DevOps</span>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </div>

      <!-- Card 4: UI/UX & Product Design -->
      <div class="group relative flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0B1120] p-7 transition duration-300 hover:border-purple-500/50 hover:bg-[#0E1528] hover:-translate-y-1">
        <div>
          <div class="flex items-center justify-between">
            <div class="grid h-12 w-12 place-items-center rounded-xl bg-purple-500/10 border border-purple-500/20 text-purple-400 group-hover:scale-105 transition">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4 4 4 0 014-4c.73 0 1.4.2 2 .54V6a2 2 0 012-2h4a2 2 0 012 2v2.54A4 4 0 0121 17a4 4 0 01-4 4 4 4 0 01-4-4c0-.73.2-1.4.54-2H11.46c.34.6.54 1.27.54 2a4 4 0 01-4 4z"/></svg>
            </div>
            <span class="rounded-full bg-white/5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 border border-white/10">UI/UX</span>
          </div>
          <h3 class="mt-6 font-display text-xl font-bold text-white group-hover:text-purple-300 transition-colors">
            UI/UX &amp; Product Design
          </h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            User-centred product architecture crafted for utility, intuition, and conversion. Built with Figma design systems and production code-readiness.
          </p>
          <ul class="mt-5 space-y-2 border-t border-white/5 pt-4 text-xs text-slate-300">
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-purple-400"></span>
              <span>Clickable, high-fidelity Figma prototypes</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-purple-400"></span>
              <span>Enterprise-grade Design Tokens &amp; UI libraries</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-purple-400"></span>
              <span>Qualitative customer usability testing cycles</span>
            </li>
          </ul>
        </div>
        <div class="mt-7 pt-4 border-t border-white/5">
          <a href="logo-and-brand-identity-design" class="inline-flex items-center gap-1.5 text-xs font-semibold text-purple-400 hover:text-purple-300 transition">
            <span>Learn more about UI/UX Design</span>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </div>

      <!-- Card 5: Dedicated Engineering Teams -->
      <div class="group relative flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0B1120] p-7 transition duration-300 hover:border-emerald-500/50 hover:bg-[#0E1528] hover:-translate-y-1">
        <div>
          <div class="flex items-center justify-between">
            <div class="grid h-12 w-12 place-items-center rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 group-hover:scale-105 transition">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <span class="rounded-full bg-white/5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 border border-white/10">Staff Aug</span>
          </div>
          <h3 class="mt-6 font-display text-xl font-bold text-white group-hover:text-emerald-300 transition-colors">
            Dedicated Engineering Teams
          </h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            Autonomous squads led by UK senior tech directors. Embedded at lightspeed into your operations, sprints, and internal management cadence.
          </p>
          <ul class="mt-5 space-y-2 border-t border-white/5 pt-4 text-xs text-slate-300">
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
              <span>Immediate onboarding within 3 business days</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
              <span>Direct Slack/Teams updates with daily standups</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
              <span>Fully managed delivery standard, globally</span>
            </li>
          </ul>
        </div>
        <div class="mt-7 pt-4 border-t border-white/5">
          <a href="dedicated-engineering-teams" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-400 hover:text-emerald-300 transition">
            <span>Explore our Squad Model</span>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </div>

      <!-- Card 6: AI & Automation Engines -->
      <div class="group relative flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0B1120] p-7 transition duration-300 hover:border-rose-500/50 hover:bg-[#0E1528] hover:-translate-y-1">
        <div>
          <div class="flex items-center justify-between">
            <div class="grid h-12 w-12 place-items-center rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 group-hover:scale-105 transition">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <span class="rounded-full bg-white/5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 border border-white/10">AI &bull; ML</span>
          </div>
          <h3 class="mt-6 font-display text-xl font-bold text-white group-hover:text-rose-300 transition-colors">
            AI &amp; Automation Engines
          </h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            Practical, secure enterprise artificial intelligence. Custom fine-tuned specialized models for RAG, document processing, and autonomous robotic workflows.
          </p>
          <ul class="mt-5 space-y-2 border-t border-white/5 pt-4 text-xs text-slate-300">
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
              <span>Vector databases (Pinecone / pgvector)</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
              <span>On-client data safety on private &amp; cloud VPCs</span>
            </li>
            <li class="flex items-center gap-2">
              <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
              <span>Intelligent document parsing &amp; OCR tooling</span>
            </li>
          </ul>
        </div>
        <div class="mt-7 pt-4 border-t border-white/5">
          <a href="ai-automation-engines" class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-400 hover:text-rose-300 transition">
            <span>Architect an AI Engine with us</span>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </div>

    </div>

    <!-- 7th Wide Card: RhinoRank Style Specialist Outreach Card -->
    <div class="mt-8 rounded-2xl border border-blue-500/30 bg-gradient-to-r from-[#0C152E] via-[#0E1A3D] to-[#121B3B] p-8 lg:p-10 shadow-2xl relative overflow-hidden">
      <div class="absolute right-0 top-0 h-full w-1/3 bg-radial-gradient from-blue-500/10 to-transparent pointer-events-none"></div>
      
      <div class="grid lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-8">
          <div class="inline-flex items-center gap-2 rounded-full bg-sky-500/20 border border-sky-400/30 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-sky-300">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            <span>Specialist Ranking Practice</span>
          </div>
          <h3 class="mt-4 font-display text-2xl sm:text-3xl font-extrabold text-white">
            Curated Links, Guest Posts &amp; High-Authority Content Strategy
          </h3>
          <p class="mt-3 text-sm text-slate-300 leading-relaxed max-w-2xl">
            Acquire organic product dominance. We combine bespoke outreach, supporting writings, blog structure placements, and foundational authority from real active websites on real domains and 750+ word SEO articles.
          </p>
          <div class="mt-5 flex flex-wrap gap-2 text-xs font-medium">
            <span class="rounded-lg bg-white/10 px-3 py-1.5 text-sky-200 border border-white/10">&bull; Curated In-Content Links</span>
            <span class="rounded-lg bg-white/10 px-3 py-1.5 text-purple-200 border border-white/10">&bull; DA10+ to DA80+ Guest Posts from $25/post</span>
            <span class="rounded-lg bg-white/10 px-3 py-1.5 text-emerald-200 border border-white/10">&bull; Visual Anchor Diversification</span>
          </div>
        </div>
        <div class="lg:col-span-4 lg:text-right">
          <a href="curated-links-guest-posts-seo" class="btn-peak-primary inline-flex items-center gap-2 rounded-xl px-7 py-3.5 font-bold text-sm shadow-lg shadow-blue-500/30">
            <span>Explore Authority Link Systems</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </div>
    </div>

    <!-- RhinoRank SEO Deep Dive Panel (Hidden by default, shown when SEO tab active) -->
    <div id="grid-seo" class="hidden mt-8">
      <div class="grid gap-6 md:grid-cols-3">
        
        <!-- RhinoRank Offering 1: Curated Links -->
        <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 flex flex-col justify-between hover:border-blue-500/50 transition">
          <div>
            <span class="rounded-full bg-blue-500/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-sky-400 border border-blue-500/20">Best for Authority</span>
            <h4 class="mt-4 font-display text-2xl font-bold text-white">Curated Links</h4>
            <p class="mt-2 text-xs text-slate-400">
              Your link added to existing articles that already rank and get read.
            </p>
            <ul class="mt-6 space-y-3 text-xs text-slate-300 border-t border-white/10 pt-4">
              <li class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Natural, in-content placement</span>
              </li>
              <li class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Easy to scale across many pages</span>
              </li>
              <li class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Live aged pages with existing rank</span>
              </li>
            </ul>
          </div>
          <div class="mt-8 pt-5 border-t border-white/10">
            <div class="text-xs text-slate-400 font-bold uppercase">Pricing</div>
            <div class="font-display text-xl font-extrabold text-white mt-1">Custom quote</div>
            <a href="start-project?service=curated-links-guest-posts-seo" class="mt-4 w-full block text-center rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs py-3 border border-white/15 transition">
              Get a quote &rarr;
            </a>
          </div>
        </div>

        <!-- RhinoRank Offering 2: Guest Posts -->
        <div class="rounded-2xl border-2 border-electric bg-[#0E1528] p-8 flex flex-col justify-between relative shadow-xl shadow-blue-900/40">
          <div class="absolute -top-3 right-6 rounded-full bg-electric px-3 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
            Most Popular
          </div>
          <div>
            <span class="rounded-full bg-purple-500/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-purple-300 border border-purple-500/20">Best for Niche Authority</span>
            <h4 class="mt-4 font-display text-2xl font-bold text-white">Guest Posts</h4>
            <p class="mt-2 text-xs text-slate-300">
              A brand-new article written for you and published on a real site in your topic.
            </p>
            <ul class="mt-6 space-y-3 text-xs text-slate-200 border-t border-white/10 pt-4">
              <li class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Original 750+ word bespoke articles</span>
              </li>
              <li class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>DA10+ to DA80+ verified websites</span>
              </li>
              <li class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>100% natural dofollow editorial link</span>
              </li>
            </ul>
          </div>
          <div class="mt-8 pt-5 border-t border-white/10">
            <div class="text-xs text-slate-400 font-bold uppercase">Pricing</div>
            <div class="font-display text-xl font-extrabold text-white mt-1">From <span class="text-sky-400">$25</span> / post</div>
            <a href="start-project?service=curated-links-guest-posts-seo" class="btn-peak-primary mt-4 w-full block text-center rounded-xl font-bold text-xs py-3 transition">
              Order Guest Posts &rarr;
            </a>
          </div>
        </div>

        <!-- RhinoRank Offering 3: Visual Links -->
        <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 flex flex-col justify-between hover:border-purple-500/50 transition">
          <div>
            <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-400 border border-emerald-500/20">Best for Link Variety</span>
            <h4 class="mt-4 font-display text-2xl font-bold text-white">Visual Links</h4>
            <p class="mt-2 text-xs text-slate-400">
              Image-based links placed inside articles on authoritative websites with clear descriptive alt-text.
            </p>
            <ul class="mt-6 space-y-3 text-xs text-slate-300 border-t border-white/10 pt-4">
              <li class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Natural, high-authority anchor diversification</span>
              </li>
              <li class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>High brand-exposure &amp; contextually relevant</span>
              </li>
              <li class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Permanent editorial placement</span>
              </li>
            </ul>
          </div>
          <div class="mt-8 pt-5 border-t border-white/10">
            <div class="text-xs text-slate-400 font-bold uppercase">Pricing</div>
            <div class="font-display text-xl font-extrabold text-white mt-1">From <span class="text-emerald-400">$35</span> / link</div>
            <a href="start-project?service=curated-links-guest-posts-seo" class="mt-4 w-full block text-center rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs py-3 border border-white/15 transition">
              Configure Visual Links &rarr;
            </a>
          </div>
        </div>

      </div>
    </div>

    <!-- All 14 Database Services Grid (Dynamic from MySQL, Shown by default) -->
    <div id="grid-all" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php if (!empty($services)): ?>
        <?php foreach ($services as $s): 
          $icon = !empty($s['icon']) ? $s['icon'] : 'code';
          $feats = !empty($s['features']) ? array_slice(explode(',', $s['features']), 0, 3) : [];
        ?>
          <a href="<?= urlencode($s['slug']) ?>" class="group flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0B1120] p-7 hover:border-blue-500/50 hover:bg-[#0E1528] transition duration-300 hover:-translate-y-1">
            <div>
              <div class="flex items-center justify-between">
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-blue-500/10 border border-blue-500/20 text-sky-400 group-hover:scale-105 transition">
                  <?= render_service_icon($s['slug'] ?? $icon, 'h-6 w-6 text-sky-400') ?>
                </div>
                <span class="rounded-full bg-white/5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 border border-white/10">
                  <?= e($s['category'] ?? 'Discipline') ?>
                </span>
              </div>
              <h3 class="mt-5 font-display text-lg font-bold text-white group-hover:text-sky-300 transition-colors line-clamp-1">
                <?= e($s['title']) ?>
              </h3>
              <p class="mt-2 text-xs text-slate-400 line-clamp-2 leading-relaxed">
                <?= e($s['short_desc'] ?? 'Bespoke technology solutions designed and developed to drive measurable digital growth.') ?>
              </p>
              <?php if (!empty($feats)): ?>
                <ul class="mt-4 space-y-1.5 border-t border-white/5 pt-3 text-xs text-slate-300">
                  <?php foreach ($feats as $f): ?>
                    <li class="flex items-center gap-2">
                      <span class="h-1.5 w-1.5 rounded-full bg-sky-400 shrink-0"></span>
                      <span class="line-clamp-1"><?= e(trim($f)) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
            <div class="mt-6 pt-3 border-t border-white/5 flex items-center justify-between text-xs font-semibold text-sky-400">
              <span>View Service Details</span>
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </div>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- ============================================================== -->
<!-- 3. DELIVERY CADENCE: 5-Stage Predictable Engineering Rhythm -->
<!-- ============================================================== -->
<section id="cadence" class="relative bg-[#060A14] py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    
    <div class="max-w-2xl">
      <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
        The Delivery Cadence
      </span>
      <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight text-white">
        A disciplined rhythm,<br>
        <span class="italic bg-gradient-to-r from-sky-400 to-indigo-300 bg-clip-text text-transparent">because predictable engineering ships.</span>
      </h2>
      <p class="mt-4 text-sm sm:text-base text-slate-400 leading-relaxed">
        Our five-stage sequence has run across dozens of mission-critical projects to deployment. The discipline in writing things down, agreeing early, and running into storage so you win never drops or slows to slip.
      </p>
    </div>

    <!-- 5 Horizontal Step Cards -->
    <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
      
      <!-- Stage 01: Scope -->
      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-6 flex flex-col justify-between hover:border-blue-500/40 transition group">
        <div>
          <div class="font-mono text-2xl font-extrabold text-sky-400">01</div>
          <h3 class="mt-3 font-display text-lg font-bold text-white">Scope</h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            First technical brief, clear specification, deliverables list, milestones, KPI matrix, fixed-scope quote delivered within 24 hours of first discussion.
          </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/5">
          <span class="inline-block text-[10px] font-mono font-semibold uppercase tracking-wider text-slate-400">
            Fixed 24-hr Scoping
          </span>
        </div>
      </div>

      <!-- Stage 02: Design -->
      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-6 flex flex-col justify-between hover:border-purple-500/40 transition group">
        <div>
          <div class="font-mono text-2xl font-extrabold text-purple-400">02</div>
          <h3 class="mt-3 font-display text-lg font-bold text-white">Design</h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            Production wireframes, design system tokens, click-thru prototype, client usability review and approval before line 1 of code is ever drafted.
          </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/5">
          <span class="inline-block text-[10px] font-mono font-semibold uppercase tracking-wider text-slate-400">
            Approved Figma System
          </span>
        </div>
      </div>

      <!-- Stage 03: Build -->
      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-6 flex flex-col justify-between hover:border-indigo-500/40 transition group">
        <div>
          <div class="font-mono text-2xl font-extrabold text-indigo-400">03</div>
          <h3 class="mt-3 font-display text-lg font-bold text-white">Build</h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            Two-week sprint cadences, continuous integration on GitHub, staging environment deployments, automated linting &amp; test suites, transparent daily logs.
          </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/5">
          <span class="inline-block text-[10px] font-mono font-semibold uppercase tracking-wider text-slate-400">
            Bi-Weekly Sprint Demos
          </span>
        </div>
      </div>

      <!-- Stage 04: Launch -->
      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-6 flex flex-col justify-between hover:border-emerald-500/40 transition group">
        <div>
          <div class="font-mono text-2xl font-extrabold text-emerald-400">04</div>
          <h3 class="mt-3 font-display text-lg font-bold text-white">Launch</h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            Comprehensive zero-downtime production deployment, server health checks, SSL, CDN routing, real-time performance audit, complete regression testing.
          </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/5">
          <span class="inline-block text-[10px] font-mono font-semibold uppercase tracking-wider text-slate-400">
            Zero-Downtime Rollout
          </span>
        </div>
      </div>

      <!-- Stage 05: Operate -->
      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-6 flex flex-col justify-between hover:border-rose-500/40 transition group">
        <div>
          <div class="font-mono text-2xl font-extrabold text-rose-400">05</div>
          <h3 class="mt-3 font-display text-lg font-bold text-white">Operate</h3>
          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">
            Dedicated maintenance SLA, 99.95% uptime backing, real-time error logging, quarterly security patching, dedicated support squad on standby.
          </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/5">
          <span class="inline-block text-[10px] font-mono font-semibold uppercase tracking-wider text-slate-400">
            Continuous SLA Protection
          </span>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ============================================================== -->
<!-- 4. RADICAL TRANSPARENCY: Real-Time Sprint Telemetry Dashboard -->
<!-- ============================================================== -->
<section id="transparency" class="relative bg-[#070B14] py-24 text-white border-t border-white/5 overflow-hidden">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid items-center gap-14 lg:grid-cols-12">
      
      <!-- Left Column Copy -->
      <div class="lg:col-span-5">
        <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
          Radical Transparency
        </span>
        <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight text-white">
          The dashboard<br>
          <span class="italic bg-gradient-to-r from-sky-400 to-indigo-300 bg-clip-text text-transparent">is the project.</span>
        </h2>
        <p class="mt-5 text-sm sm:text-base text-slate-300 leading-relaxed">
          Every client engagement is recorded in a live, real-time client sprint portal. Tasks, sprints, backlogs, CI/CD pipeline triggers, pull requests, deploy status, and automated SLA logs are visible to you in real-time, 24/7.
        </p>

        <ul class="mt-8 space-y-3.5 text-sm text-slate-200">
          <li class="flex items-center gap-3">
            <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span>Direct Slack channel &amp; GitHub repository access</span>
          </li>
          <li class="flex items-center gap-3">
            <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span>Live system and sprint burndown graphs (Jira / Linear)</span>
          </li>
          <li class="flex items-center gap-3">
            <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span>Dedicated sprint calls &amp; no hidden hourly budgets</span>
          </li>
        </ul>

        <div class="mt-9">
          <a href="start-project" class="inline-flex items-center gap-2 text-sm font-bold text-sky-400 hover:text-sky-300 transition">
            <span>Book a transparent sprint demonstration</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </div>

      <!-- Right Column: Interactive Dark Telemetry Dashboard Mockup -->
      <div class="lg:col-span-7">
        <div class="rounded-2xl border border-white/15 bg-[#0B1120] shadow-2xl overflow-hidden backdrop-blur-xl">
          
          <!-- Mockup Header -->
          <div class="flex items-center justify-between border-b border-white/10 px-5 py-3.5 bg-[#070D1A]">
            <div class="flex items-center gap-2">
              <span class="h-3 w-3 rounded-full bg-rose-500/80"></span>
              <span class="h-3 w-3 rounded-full bg-amber-500/80"></span>
              <span class="h-3 w-3 rounded-full bg-emerald-500/80"></span>
            </div>
            <div class="rounded-lg bg-white/5 px-4 py-1 text-xs font-mono text-slate-300 border border-white/10">
              unity-peak.com/sprint-telemetry
            </div>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-400">
              <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
              Build #8491 Passing
            </span>
          </div>

          <!-- Mockup Body Content -->
          <div class="p-6 space-y-6">
            
            <!-- 4 Metric Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
              <div class="rounded-xl bg-white/[0.04] p-3.5 border border-white/5">
                <div class="text-[10px] font-mono uppercase tracking-wider text-slate-400">Sprint Velocity</div>
                <div class="mt-1 font-display text-lg font-bold text-white">44 Pts / wk</div>
              </div>
              <div class="rounded-xl bg-white/[0.04] p-3.5 border border-white/5">
                <div class="text-[10px] font-mono uppercase tracking-wider text-slate-400">Test Coverage</div>
                <div class="mt-1 font-display text-lg font-bold text-sky-400">96.4%</div>
              </div>
              <div class="rounded-xl bg-white/[0.04] p-3.5 border border-white/5">
                <div class="text-[10px] font-mono uppercase tracking-wider text-slate-400">Uptime SLA</div>
                <div class="mt-1 font-display text-lg font-bold text-emerald-400">99.98%</div>
              </div>
              <div class="rounded-xl bg-white/[0.04] p-3.5 border border-white/5">
                <div class="text-[10px] font-mono uppercase tracking-wider text-slate-400">Open PRs</div>
                <div class="mt-1 font-display text-lg font-bold text-purple-300">0 (Merged)</div>
              </div>
            </div>

            <!-- Pipeline Diagram -->
            <div class="rounded-xl bg-[#070D1A] p-4 border border-white/5">
              <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
                <span class="font-mono">Automated CI/CD Deployment Pipeline</span>
                <span class="text-emerald-400 font-mono">Stage: Production Ready</span>
              </div>
              <div class="grid grid-cols-5 gap-2 text-center text-[11px]">
                <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/30 p-2 text-emerald-300">
                  <div class="font-bold">Lint</div>
                  <div class="text-[9px] opacity-75">100% Pass</div>
                </div>
                <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/30 p-2 text-emerald-300">
                  <div class="font-bold">Unit Test</div>
                  <div class="text-[9px] opacity-75">420 Passed</div>
                </div>
                <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/30 p-2 text-emerald-300">
                  <div class="font-bold">Security</div>
                  <div class="text-[9px] opacity-75">0 Vulns</div>
                </div>
                <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/30 p-2 text-emerald-300">
                  <div class="font-bold">Staging</div>
                  <div class="text-[9px] opacity-75">Deployed</div>
                </div>
                <div class="rounded-lg bg-blue-500/20 border border-blue-400/40 p-2 text-sky-200">
                  <div class="font-bold">Production</div>
                  <div class="text-[9px] opacity-75">Live (v2.4)</div>
                </div>
              </div>
            </div>

            <!-- Waveform Activity -->
            <div class="rounded-xl bg-white/[0.03] p-4 border border-white/5">
              <div class="flex items-center justify-between text-xs text-slate-400 mb-2">
                <span class="font-medium">Active Code Commit Velocity &amp; Latency</span>
                <span class="font-mono text-emerald-400">14ms latency &bull; London Edge</span>
              </div>
              <div class="flex h-12 items-end gap-1.5 px-1">
                <div class="wave-bar flex-1 rounded-t bg-gradient-to-t from-blue-600 to-sky-400 h-[50%]"></div>
                <div class="wave-bar flex-1 rounded-t bg-gradient-to-t from-blue-600 to-sky-400 h-[75%]"></div>
                <div class="wave-bar flex-1 rounded-t bg-gradient-to-t from-blue-600 to-sky-400 h-[60%]"></div>
                <div class="wave-bar flex-1 rounded-t bg-gradient-to-t from-blue-600 to-sky-400 h-[90%]"></div>
                <div class="wave-bar flex-1 rounded-t bg-gradient-to-t from-blue-600 to-violet h-[80%]"></div>
                <div class="wave-bar flex-1 rounded-t bg-gradient-to-t from-blue-600 to-violet h-[98%]"></div>
                <div class="wave-bar flex-1 rounded-t bg-gradient-to-t from-blue-600 to-violet h-[85%]"></div>
                <div class="wave-bar flex-1 rounded-t bg-gradient-to-t from-blue-600 to-sky-400 h-[100%]"></div>
                <div class="wave-bar flex-1 rounded-t bg-gradient-to-t from-blue-600 to-sky-400 h-[92%]"></div>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================================== -->
<!-- 5. PORTFOLIO & CASE STUDIES: 3 High-Impact Global Scale Projects -->
<!-- ============================================================== -->
<section id="portfolio-section" class="relative bg-[#060A14] py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-12">
      <div>
        <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
          Portfolio &amp; Case Studies
        </span>
        <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight text-white">
          Engineered by Unity Peak,<br>
          <span class="italic bg-gradient-to-r from-sky-400 to-indigo-300 bg-clip-text text-transparent">running at global scale.</span>
        </h2>
      </div>
      <div>
        <a href="portfolio" class="inline-flex items-center gap-1.5 text-sm font-semibold text-sky-400 hover:text-sky-300 transition">
          <span>View all engineering case studies</span>
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>
    </div>

    <!-- 3 High-Impact Real Client Case Study Cards (Dynamic from MySQL) -->
    <div class="grid gap-8 md:grid-cols-3">
      <?php if (!empty($portfolio_items)): ?>
        <?php foreach (array_slice($portfolio_items, 0, 3) as $p): ?>
          <div class="group flex flex-col justify-between rounded-2xl border border-white/10 bg-[#0B1120] overflow-hidden hover:border-blue-500/50 transition duration-300 hover:-translate-y-1">
            <a href="<?= urlencode($p['slug']) ?>" class="aspect-[16/10] bg-[#070D1A] relative overflow-hidden block">
              <?= render_project_cover($p) ?>
            </a>
            <div class="p-6 flex flex-col flex-1 justify-between">
              <div>
                <div class="flex items-center justify-between text-xs">
                  <span class="rounded-full bg-blue-500/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-sky-400 border border-blue-500/20">
                    <?= e($p['category']) ?>
                  </span>
                  <span class="text-slate-400 text-[11px] font-medium"><?= e($p['industry']) ?></span>
                </div>
                <h3 class="mt-3 font-display text-lg font-bold text-white group-hover:text-sky-300 transition-colors line-clamp-1">
                  <a href="<?= urlencode($p['slug']) ?>"><?= e($p['title']) ?></a>
                </h3>
                <p class="mt-2 text-xs text-slate-400 leading-relaxed line-clamp-2">
                  <?= e($p['short_desc']) ?>
                </p>
              </div>
              <div class="mt-6 pt-4 border-t border-white/5 flex items-center justify-between text-xs gap-2">
                <span class="text-slate-300 font-medium truncate max-w-[120px]"><?= e($p['client_name']) ?></span>
                <div class="flex items-center gap-3 shrink-0">
                  <?php if (!empty($p['project_url'])): ?>
                    <a href="<?= e($p['project_url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-lg border border-emerald-400/30 bg-emerald-500/10 px-2.5 py-1 text-[11px] font-bold text-emerald-300 hover:bg-emerald-500/20 hover:text-white transition shadow-sm" title="Visit Live Platform: <?= e($p['project_url']) ?>">
                      <span>Visit Website</span>
                      <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                  <?php endif; ?>
                  <a href="<?= urlencode($p['slug']) ?>" class="font-bold text-sky-400 hover:text-sky-300 inline-flex items-center gap-1 shrink-0">
                    <span>Study &rarr;</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- ============================================================== -->
<!-- 6. TESTIMONIALS: Client Voices & Unfiltered Recommendations -->
<!-- ============================================================== -->
<section id="testimonials" class="relative bg-[#070B14] py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8 text-center">
    
    <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
      Testimonials
    </span>
    
    <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight text-white max-w-3xl mx-auto">
      We'd rather be <span class="italic bg-gradient-to-r from-sky-400 to-indigo-300 bg-clip-text text-transparent">quietly recommended</span><br>
      than loudly marketed.
    </h2>
    
    <p class="mt-4 text-sm sm:text-base text-slate-400 max-w-xl mx-auto">
      Active relationships across finance, global logistics, healthcare and enterprise SaaS.
    </p>

    <!-- 3 Testimonial Cards -->
    <div class="mt-14 grid gap-6 md:grid-cols-3 text-left">
      
      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 flex flex-col justify-between hover:border-blue-500/40 transition">
        <p class="text-sm leading-relaxed text-slate-300 italic">
          "Unity Peak rebuilt our core data ingest platform in 8 weeks flat. Zero sprint slips, zero technical debt. They operate like an on-shore team we could rely on with our board watching."
        </p>
        <div class="mt-8 pt-5 border-t border-white/10 flex items-center gap-3">
          <div class="grid h-10 w-10 place-items-center rounded-xl bg-blue-500/20 text-sky-300 font-bold text-xs">
            HP
          </div>
          <div>
            <div class="font-display text-xs font-bold text-white">Head of Product</div>
            <div class="text-[11px] text-slate-400">Financial Infrastructure Group, London</div>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 flex flex-col justify-between hover:border-purple-500/40 transition">
        <p class="text-sm leading-relaxed text-slate-300 italic">
          "We have hired dozens of development agencies over the past 12 years. Unity Peak is the only one who delivered 2 weeks early with 100% test coverage. Their architecture documentation is the most thorough in the industry."
        </p>
        <div class="mt-8 pt-5 border-t border-white/10 flex items-center gap-3">
          <div class="grid h-10 w-10 place-items-center rounded-xl bg-purple-500/20 text-purple-300 font-bold text-xs">
            CTO
          </div>
          <div>
            <div class="font-display text-xs font-bold text-white">Chief Technology Officer</div>
            <div class="text-[11px] text-slate-400">Multi-National Logistics SaaS</div>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 flex flex-col justify-between hover:border-emerald-500/40 transition">
        <p class="text-sm leading-relaxed text-slate-300 italic">
          "Their UK-led core team and dedicated engineers are an unfair advantage. Special praise for their link building and content authority engine &mdash; it doubled our organic search visibility in 90 days."
        </p>
        <div class="mt-8 pt-5 border-t border-white/10 flex items-center gap-3">
          <div class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-500/20 text-emerald-300 font-bold text-xs">
            VP
          </div>
          <div>
            <div class="font-display text-xs font-bold text-white">VP of Engineering</div>
            <div class="text-[11px] text-slate-400">European HealthTech Systems</div>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ============================================================== -->
<!-- 7. WORLDWIDE REACH & REGIONAL HUBS (UK & Pakistan Geo-SEO) -->
<!-- ============================================================== -->
<section id="global-reach" class="relative bg-[#060A14] py-20 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid lg:grid-cols-12 gap-10 items-center">
      
      <div class="lg:col-span-6">
        <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
          Worldwide Operations
        </span>
        <h2 class="mt-4 font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
          British Standards.<br>
          <span class="italic bg-gradient-to-r from-sky-400 to-indigo-300 bg-clip-text text-transparent">Worldwide Execution.</span>
        </h2>
        <p class="mt-4 text-sm text-slate-300 leading-relaxed">
          From our headquarters in Swindon, Wiltshire, we orchestrate digital initiatives for clients across the United Kingdom, Europe, North America, the Middle East, and Asia.
        </p>
        <div class="mt-6 flex flex-wrap gap-3 text-xs">
          <div class="rounded-xl border border-white/10 bg-white/5 p-4 flex-1 min-w-[140px]">
            <div class="font-mono text-xl font-bold text-sky-400">GMT / BST</div>
            <div class="text-[11px] text-slate-400 mt-1">Prime time zone alignment for Europe &amp; Americas</div>
          </div>
          <div class="rounded-xl border border-white/10 bg-white/5 p-4 flex-1 min-w-[140px]">
            <div class="font-mono text-xl font-bold text-purple-300">100%</div>
            <div class="text-[11px] text-slate-400 mt-1">Complete IP and source code ownership</div>
          </div>
        </div>
      </div>

      <div class="lg:col-span-6 rounded-2xl border border-white/10 bg-[#0B1120] p-6 sm:p-8">
        <h3 class="text-xs font-mono font-bold uppercase tracking-widest text-slate-400 mb-4">
          Regional Footprint &amp; High-Impact Geo SEO
        </h3>
        <div class="space-y-4 text-xs text-slate-300">
          <div>
            <strong class="text-white block mb-1">United Kingdom Service Hubs:</strong>
            <p class="text-slate-400 leading-relaxed">
              Swindon (HQ at 137 Cricklade Road) &bull; London &bull; Manchester &bull; Bristol &bull; Birmingham &bull; Leeds &bull; Reading &bull; Oxford
            </p>
          </div>
          <div class="border-t border-white/5 pt-3">
            <strong class="text-white block mb-1">Pakistan Engineering &amp; Delivery Centers:</strong>
            <p class="text-slate-400 leading-relaxed">
              Abbottabad &bull; Mansehra &bull; Haripur &bull; Islamabad &bull; Rawalpindi &bull; Lahore &bull; Karachi &bull; Peshawar &bull; Faisalabad &bull; Multan &bull; Sialkot &bull; Gujranwala
            </p>
          </div>
          <div class="border-t border-white/5 pt-3">
            <strong class="text-white block mb-1">International Enterprise Engagements:</strong>
            <p class="text-slate-400 leading-relaxed">
              United States &bull; Canada &bull; Germany &bull; United Arab Emirates (Dubai) &bull; Saudi Arabia &bull; Australia &bull; Worldwide
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================================== -->
<!-- 7B. AEO & GEO KNOWLEDGE HUB: UK IT Services FAQ -->
<!-- ============================================================== -->
<section id="uk-it-services-faq" class="relative bg-[#070B14] py-20 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1000px] px-5 lg:px-8">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
        UK IT Services &bull; Quick Answers
      </span>
      <h2 class="mt-4 font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
        Frequently Asked Questions About Our UK IT Services
      </h2>
      <p class="mt-3 text-sm sm:text-base text-slate-400">
        Clear, transparent answers on how Unity Peak delivers bespoke software, cloud infrastructure, AI automation, and SEO across the United Kingdom.
      </p>
    </div>

    <div class="space-y-4">
      <details open class="group rounded-2xl border border-white/10 bg-[#0B1120] p-6 transition hover:border-blue-500/40">
        <summary class="flex cursor-pointer items-center justify-between gap-4 font-display text-base sm:text-lg font-bold text-white list-none">
          <span>What IT services does Unity Peak provide in the UK?</span>
          <span class="text-sky-400 text-xl font-bold transition group-open:rotate-45">+</span>
        </summary>
        <p class="mt-4 text-sm leading-relaxed text-slate-300">
          Unity Peak provides 14 specialist IT and digital engineering services across the UK from our Swindon headquarters, including bespoke website development, custom web and SaaS applications, iOS and Android mobile apps, cloud infrastructure and DevOps, AI automation engines, dedicated engineering squads, e-commerce development, data science and Power BI analytics, brand identity design, and white-hat authority SEO.
        </p>
      </details>

      <details class="group rounded-2xl border border-white/10 bg-[#0B1120] p-6 transition hover:border-blue-500/40">
        <summary class="flex cursor-pointer items-center justify-between gap-4 font-display text-base sm:text-lg font-bold text-white list-none">
          <span>Where is Unity Peak located and which UK cities do you serve?</span>
          <span class="text-sky-400 text-xl font-bold transition group-open:rotate-45">+</span>
        </summary>
        <p class="mt-4 text-sm leading-relaxed text-slate-300">
          Unity Peak is headquartered at 137 Cricklade Road, Swindon, Wiltshire, SN2 1AD, United Kingdom. We serve startups, SMEs, and enterprises across London, Swindon, Manchester, Birmingham, Bristol, Leeds, Reading, Oxford, Edinburgh, Glasgow, and internationally across Europe, North America, and the Middle East.
        </p>
      </details>

      <details class="group rounded-2xl border border-white/10 bg-[#0B1120] p-6 transition hover:border-blue-500/40">
        <summary class="flex cursor-pointer items-center justify-between gap-4 font-display text-base sm:text-lg font-bold text-white list-none">
          <span>Do clients receive 100% ownership of source code and intellectual property?</span>
          <span class="text-sky-400 text-xl font-bold transition group-open:rotate-45">+</span>
        </summary>
        <p class="mt-4 text-sm leading-relaxed text-slate-300">
          Yes. Every software engineering, web development, mobile application, and cloud architecture engagement includes full 100% client intellectual property and source code ownership upon milestone completion, protected by a mutual NDA.
        </p>
      </details>

      <details class="group rounded-2xl border border-white/10 bg-[#0B1120] p-6 transition hover:border-blue-500/40">
        <summary class="flex cursor-pointer items-center justify-between gap-4 font-display text-base sm:text-lg font-bold text-white list-none">
          <span>How quickly can Unity Peak scope and start an IT or software project?</span>
          <span class="text-sky-400 text-xl font-bold transition group-open:rotate-45">+</span>
        </summary>
        <p class="mt-4 text-sm leading-relaxed text-slate-300">
          Our UK technical leads respond to all enquiries within one business day and deliver a formal technical architecture brief, timeline, and transparent milestone quote within 24 hours of discovery.
        </p>
      </details>

      <details class="group rounded-2xl border border-white/10 bg-[#0B1120] p-6 transition hover:border-blue-500/40">
        <summary class="flex cursor-pointer items-center justify-between gap-4 font-display text-base sm:text-lg font-bold text-white list-none">
          <span>Does Unity Peak offer dedicated engineering teams and ongoing SLA support?</span>
          <span class="text-sky-400 text-xl font-bold transition group-open:rotate-45">+</span>
        </summary>
        <p class="mt-4 text-sm leading-relaxed text-slate-300">
          Yes. We provide UK-governed dedicated full-stack engineering teams, DevOps monitoring, and production support backed by a 99.95% uptime SLA aligned to GMT/BST business hours.
        </p>
      </details>
    </div>
  </div>
</section>

<!-- ============================================================== -->
<!-- 8. HIGH-IMPACT FINAL CTA: Got a Project in Mind? -->
<!-- ============================================================== -->
<section class="relative bg-[#070B14] py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="rounded-3xl border border-blue-500/30 bg-gradient-to-br from-[#0B142E] via-[#0E1A3D] to-[#121B3B] p-10 sm:p-16 text-center relative overflow-hidden shadow-2xl">
      
      <!-- Background Glow Orbs -->
      <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-blue-600/25 blur-3xl pointer-events-none"></div>
      <div class="absolute -left-20 -bottom-20 h-72 w-72 rounded-full bg-purple-600/25 blur-3xl pointer-events-none"></div>

      <div class="relative z-10 max-w-3xl mx-auto">
        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-sky-300">
          Let's Build Something
        </span>

        <h2 class="mt-6 font-display text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
          Got a project in mind?<br>
          <span class="italic bg-gradient-to-r from-sky-400 to-indigo-300 bg-clip-text text-transparent">We'd love to build it.</span>
        </h2>

        <p class="mt-5 text-sm sm:text-base text-slate-300 leading-relaxed">
          Tell us what you are working on. Most enquiries receive a comprehensive technical reply within one business day, followed by a formal 24-hr scoping call.
        </p>

        <div class="mt-9 flex flex-wrap justify-center items-center gap-4">
          <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2.5 rounded-full px-8 py-4 font-semibold text-sm sm:text-base shadow-xl shadow-blue-600/30">
            <span>Start a project</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
          <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" class="btn-peak-secondary inline-flex items-center gap-2.5 rounded-full px-8 py-4 font-semibold text-sm sm:text-base border border-white/20 bg-white/5 backdrop-blur-md hover:bg-white/10 transition">
            <svg class="h-5 w-5 fill-[#25D366]" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
            <span>+44 7399 049848</span>
          </a>
        </div>

        <p class="mt-8 text-xs text-slate-400">
          UK Registered &bull; 137 Cricklade Road, Swindon, SN2 1AD &bull; Click to verify UK Registrar &bull; Clean NDA on Release
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Disciplines Interactive Switcher Script -->
<script>
function filterDisciplines(tab) {
  const tabCore = document.getElementById('tab-core');
  const tabSeo = document.getElementById('tab-seo');
  const tabAll = document.getElementById('tab-all');
  
  const gridCore = document.getElementById('grid-core');
  const gridSeo = document.getElementById('grid-seo');
  const gridAll = document.getElementById('grid-all');

  [tabCore, tabSeo, tabAll].forEach(btn => {
    btn.className = 'disc-tab px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 transition border border-white/10';
  });

  if (tab === 'core') {
    tabCore.className = 'disc-tab active px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-electric text-white shadow-md shadow-blue-500/20 transition';
    gridCore.classList.remove('hidden');
    gridSeo.classList.add('hidden');
    gridAll.classList.add('hidden');
  } else if (tab === 'seo') {
    tabSeo.className = 'disc-tab active px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-electric text-white shadow-md shadow-blue-500/20 transition';
    gridCore.classList.add('hidden');
    gridSeo.classList.remove('hidden');
    gridAll.classList.add('hidden');
  } else if (tab === 'all') {
    tabAll.className = 'disc-tab active px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-electric text-white shadow-md shadow-blue-500/20 transition';
    gridCore.classList.add('hidden');
    gridSeo.classList.add('hidden');
    gridAll.classList.remove('hidden');
  }
}
</script>

<?php include __DIR__ . '/include/footer.php'; ?>
