<?php
/**
 * UNITY PEAK - Specialist Digital & Technology Services
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "IT Services in the UK | Software, Cloud, AI & SEO — Unity Peak";
$page_desc  = "Explore Unity Peak's 14 specialist IT services in the UK: bespoke website & web app development, mobile apps, cloud infrastructure & DevOps, AI automation, dedicated engineering teams, e-commerce, data analytics, and authority SEO.";
$page_keywords = 'IT services in UK, IT services UK, UK IT services company, software development agency UK, web engineering Swindon, cloud DevOps UK, AI automation engines, dedicated engineering teams UK, curated links and guest posts SEO, mobile app development UK, e-commerce development UK, data analytics Power BI, Unity Peak';
$canonical_url = 'https://unity-peak.com/services';
$webpage_schema_type = 'CollectionPage';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'IT Services UK', 'url' => 'https://unity-peak.com/services'],
];
$is_solid_header = false;
$search_q = trim($_GET['q'] ?? '');

try {
    $db = get_db();
    if ($search_q !== '') {
        $stmt = $db->prepare("SELECT * FROM services WHERE is_active = 1 AND (title LIKE ? OR short_desc LIKE ? OR category LIKE ? OR features LIKE ?) ORDER BY display_order ASC");
        $like = '%' . $search_q . '%';
        $stmt->execute([$like, $like, $like, $like]);
        $services = $stmt->fetchAll();
    } else {
        $stmt = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY display_order ASC");
        $services = $stmt->fetchAll();
    }
    
    // Extract unique categories
    $categories = array_unique(array_filter(array_column($services, 'category')));
} catch (Exception $e) {
    error_log("Services page error: " . $e->getMessage());
    $services = [];
    $categories = [];
}

// Structured Data: ItemList of all UK IT Services + FAQPage for AEO
$service_list_elements = [];
$svc_pos = 1;
foreach ($services as $s) {
    $service_list_elements[] = [
        '@type' => 'ListItem',
        'position' => $svc_pos++,
        'name' => $s['title'],
        'url' => 'https://unity-peak.com/' . $s['slug'],
        'description' => $s['short_desc'] ?? ''
    ];
}
$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'ItemList',
            'name' => 'Unity Peak UK IT Services Directory',
            'description' => $page_desc,
            'numberOfItems' => count($service_list_elements),
            'itemListElement' => $service_list_elements
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Which IT services are most popular for UK businesses at Unity Peak?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'UK businesses most frequently partner with Unity Peak for bespoke website and web application development, cloud infrastructure and DevOps, dedicated full-stack engineering squads, AI workflow automation, and authority SEO link outreach.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Can I combine multiple IT services into a single roadmap?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Yes. Unity Peak operates as a unified UK digital technology partner, allowing you to combine software engineering, UI/UX design, cloud DevOps, data analytics, and SEO under one UK project lead and milestone contract.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'How do I request a technical quote for IT services in the UK?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Use our Start a Project scoping form or message our Swindon UK team on WhatsApp (+44 7399 049848). You will receive a structured technical proposal and transparent fixed-milestone or retainer quote within 24 hours.'
                    ]
                ]
            ]
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$wa_url = "https://wa.me/447399049848?text=" . urlencode("Hello Unity Peak, I would like to inquire about your services. Please let me know how we can get started.");

include __DIR__ . '/include/header.php';
?>

<!-- 1. Services Hero Header -->
<section class="hero relative overflow-hidden pb-20 pt-32 text-white lg:pb-28 lg:pt-40 text-center">
  <div class="grid-bg absolute inset-0"></div>
  
  <!-- Subtle Ambient Glow -->
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-80 w-[600px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1280px] px-5 lg:px-8 z-10">
    <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300 backdrop-blur-md">
      <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
      <span>14 Specialised Digital Disciplines</span>
    </div>

    <h1 class="mt-6 font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white max-w-4xl mx-auto">
      UK IT Services &amp;<br>
      <span class="italic font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#67e8f9] to-[#818cf8] drop-shadow-[0_0_35px_rgba(56,189,248,0.45)]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;">Digital Engineering</span>
    </h1>

    <p class="mx-auto mt-6 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      From bespoke software engineering and high-availability cloud DevOps to AI automation and authority SEO, Unity Peak delivers end-to-end IT services in the UK and worldwide.
    </p>

    <div class="mt-8 flex flex-wrap justify-center gap-4">
      <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-7 py-3.5 text-sm font-semibold shadow-xl shadow-blue-600/30">
        <span>Start a Project</span>
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
      </a>
      <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" class="btn-peak-secondary inline-flex items-center gap-2 rounded-full px-7 py-3.5 text-sm font-semibold border border-white/20 bg-white/5 backdrop-blur-md hover:bg-white/10 transition">
        <svg class="h-4 w-4 fill-[#25D366]" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
        <span>Instant WhatsApp Consultation</span>
      </a>
    </div>
  </div>
</section>

<!-- 2. RHINORANK-STYLE LINK BUILDING & SEO OUTREACH SPOTLIGHT -->
<section id="seo-outreach-spotlight" class="relative bg-[#070B14] py-20 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    
    <div class="mb-12 max-w-3xl">
      <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
        <span>RhinoRank &bull; Authority Link Building Systems</span>
      </div>
      <h2 class="mt-4 font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
        High-Authority In-Content Links &amp; Guest Posts
      </h2>
      <p class="mt-3 text-sm sm:text-base text-slate-400 leading-relaxed">
        Secure permanent editorial backlinks from genuine, authoritative websites. Drive sustainable organic rankings across Google UK and worldwide search landscapes.
      </p>
    </div>

    <!-- 3 RhinoRank Cards -->
    <div class="grid gap-6 md:grid-cols-3">
      
      <!-- Option 1: Curated Links -->
      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 flex flex-col justify-between hover:border-blue-500/50 transition group">
        <div>
          <span class="rounded-full bg-blue-500/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-sky-400 border border-blue-500/20">Best for Niche Relevance</span>
          <h3 class="mt-4 font-display text-2xl font-bold text-white group-hover:text-sky-300 transition-colors">Curated Links</h3>
          <p class="mt-2 text-xs text-slate-300 leading-relaxed">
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
              <span>Ranked on aged indexed URLs</span>
            </li>
          </ul>
        </div>
        <div class="mt-8 pt-5 border-t border-white/10">
          <div class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Pricing</div>
          <div class="font-display text-2xl font-extrabold text-white mt-1">Custom quote</div>
          <a href="start-project?service=curated-links-guest-posts-seo&plan=curated" class="mt-4 w-full block text-center rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs py-3 border border-white/15 transition">
            Get a quote &rarr;
          </a>
        </div>
      </div>

      <!-- Option 2: Guest Posts -->
      <div class="rounded-2xl border-2 border-electric bg-[#0E1528] p-8 flex flex-col justify-between relative shadow-xl shadow-blue-900/40">
        <div class="absolute -top-3 right-6 rounded-full bg-electric px-3 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
          Best for Niche Authority
        </div>
        <div>
          <span class="rounded-full bg-purple-500/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-purple-300 border border-purple-500/20">Highest Impact</span>
          <h3 class="mt-4 font-display text-2xl font-bold text-white">Guest Posts</h3>
          <p class="mt-2 text-xs text-slate-200 leading-relaxed">
            A brand-new article written for you and published on a real site in your topic.
          </p>
          <ul class="mt-6 space-y-3 text-xs text-slate-200 border-t border-white/10 pt-4">
            <li class="flex items-center gap-2">
              <svg class="h-4 w-4 shrink-0 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>Original 750+ word bespoke articles</span>
            </li>
            <li class="flex items-center gap-2">
              <svg class="h-4 w-4 shrink-0 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>DA10+ to DA80+ real websites</span>
            </li>
            <li class="flex items-center gap-2">
              <svg class="h-4 w-4 shrink-0 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>Contextual editorial dofollow links</span>
            </li>
          </ul>
        </div>
        <div class="mt-8 pt-5 border-t border-white/10">
          <div class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Pricing</div>
          <div class="font-display text-2xl font-extrabold text-white mt-1">From <span class="text-sky-400">$25</span> / post</div>
          <a href="start-project?service=curated-links-guest-posts-seo&plan=guest-post" class="btn-peak-primary mt-4 w-full block text-center rounded-xl font-bold text-xs py-3 transition">
            View Guest Posts &rarr;
          </a>
        </div>
      </div>

      <!-- Option 3: Visual Links -->
      <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 flex flex-col justify-between hover:border-emerald-500/50 transition group">
        <div>
          <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-400 border border-emerald-500/20">Best for Link Variety</span>
          <h3 class="mt-4 font-display text-2xl font-bold text-white group-hover:text-emerald-300 transition-colors">Visual Links</h3>
          <p class="mt-2 text-xs text-slate-300 leading-relaxed">
            Image-based links placed inside articles on authoritative websites with clear descriptive alt-text.
          </p>
          <ul class="mt-6 space-y-3 text-xs text-slate-300 border-t border-white/10 pt-4">
            <li class="flex items-center gap-2">
              <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>Natural, high-authority anchor diversification</span>
            </li>
            <li class="flex items-center gap-2">
              <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>High brand-exposure &amp; contextual relevance</span>
            </li>
            <li class="flex items-center gap-2">
              <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
              <span>Permanent visual placements</span>
            </li>
          </ul>
        </div>
        <div class="mt-8 pt-5 border-t border-white/10">
          <div class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Pricing</div>
          <div class="font-display text-2xl font-extrabold text-white mt-1">From <span class="text-emerald-400">$35</span> / placement</div>
          <a href="start-project?service=curated-links-guest-posts-seo&plan=visual" class="mt-4 w-full block text-center rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs py-3 border border-white/15 transition">
            Order Visual Links &rarr;
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 3. Complete Services Directory Grid with Interactive Filter -->
<section class="relative bg-[#060A14] py-20 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    
    <div class="mb-10 text-center">
      <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
        Directory
      </span>
      <h2 class="mt-3 font-display text-3xl font-extrabold text-white">All 14 Technology Disciplines</h2>
    </div>

    <!-- Category Filter Controls -->
    <?php if (!empty($categories)): ?>
      <div class="mb-12 flex flex-wrap justify-center gap-2" role="group" aria-label="Filter Services">
        <button data-cat="all" class="sf-btn rounded-xl px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition bg-electric text-white shadow-md shadow-blue-500/20">All 14 Services</button>
        <?php foreach ($categories as $cat): ?>
          <button data-cat="<?= e(slugify($cat)) ?>" class="sf-btn rounded-xl px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 border border-white/10">
            <?= e($cat) ?>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Services Grid (Dark luxury cards) -->
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 items-stretch">
      <?php if (!empty($services)): ?>
        <?php foreach ($services as $s): 
          $cat_slug = slugify($s['category'] ?? 'general');
          $icon = !empty($s['icon']) ? $s['icon'] : 'code';
        ?>
          <a href="<?= urlencode($s['slug']) ?>" data-cat="<?= e($cat_slug) ?>" class="svc-card group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-white/10 bg-[#0B1120] p-7 transition duration-300 hover:border-blue-500/50 hover:bg-[#0E1528] hover:-translate-y-1">
            <div>
              <!-- Top Row: Icon + Category Badge -->
              <div class="flex items-center justify-between gap-3">
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-blue-500/10 border border-blue-500/20 text-sky-400 group-hover:scale-105 transition">
                  <?= render_service_icon($s['slug'] ?? $icon, 'h-6 w-6 text-sky-400') ?>
                </div>
                <span class="rounded-full bg-white/5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 border border-white/10">
                  <?= e($s['category'] ?? 'Digital') ?>
                </span>
              </div>

              <!-- Title -->
              <h3 class="mt-5 font-display text-lg font-bold text-white group-hover:text-sky-300 transition-colors line-clamp-1">
                <?= e($s['title']) ?>
              </h3>

              <!-- Description -->
              <p class="mt-2 text-xs leading-relaxed text-slate-400 line-clamp-3">
                <?= e($s['short_desc'] ?? 'Bespoke technology solutions designed and developed to drive measurable digital growth.') ?>
              </p>

              <?php if (!empty($s['features'])): 
                $feats = array_slice(explode(',', $s['features']), 0, 3);
              ?>
                <ul class="mt-4 space-y-1.5 border-t border-white/5 pt-3 text-xs text-slate-300">
                  <?php foreach ($feats as $f): ?>
                    <li class="flex items-center gap-2">
                      <svg class="h-3.5 w-3.5 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                      <span class="font-medium text-slate-300 line-clamp-1"><?= e(trim($f)) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>

            <!-- Bottom Action Link -->
            <div class="mt-6 pt-4 border-t border-white/5 flex items-center justify-between text-xs font-semibold text-sky-400 group-hover:text-sky-300">
              <span>View Service Details</span>
              <svg class="h-4 w-4 transition-transform group-hover:translate-x-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </div>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="col-span-3 text-center text-slate-400">No active services currently listed.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 3B. AEO FAQ Section for UK IT Services -->
<section class="relative bg-[#060A14] py-20 border-t border-white/5 text-white">
  <div class="mx-auto max-w-[1000px] px-5 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-10">
      <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
        Service FAQs
      </span>
      <h2 class="mt-4 font-display text-2xl sm:text-3xl font-extrabold text-white">
        Common Questions About UK IT Services
      </h2>
    </div>
    <div class="space-y-4">
      <details open class="group rounded-2xl border border-white/10 bg-[#0B1120] p-6">
        <summary class="flex cursor-pointer items-center justify-between gap-4 font-display text-base font-bold text-white list-none">
          <span>Which IT services are most popular for UK businesses at Unity Peak?</span>
          <span class="text-sky-400 text-xl font-bold transition group-open:rotate-45">+</span>
        </summary>
        <p class="mt-3 text-sm leading-relaxed text-slate-300">
          UK businesses most frequently partner with Unity Peak for bespoke website and web application development, cloud infrastructure and DevOps, dedicated full-stack engineering squads, AI workflow automation, and authority SEO link outreach.
        </p>
      </details>
      <details class="group rounded-2xl border border-white/10 bg-[#0B1120] p-6">
        <summary class="flex cursor-pointer items-center justify-between gap-4 font-display text-base font-bold text-white list-none">
          <span>Can I combine multiple IT services into a single roadmap?</span>
          <span class="text-sky-400 text-xl font-bold transition group-open:rotate-45">+</span>
        </summary>
        <p class="mt-3 text-sm leading-relaxed text-slate-300">
          Yes. Unity Peak operates as a unified UK digital technology partner, allowing you to combine software engineering, UI/UX design, cloud DevOps, data analytics, and SEO under one UK project lead and milestone contract.
        </p>
      </details>
      <details class="group rounded-2xl border border-white/10 bg-[#0B1120] p-6">
        <summary class="flex cursor-pointer items-center justify-between gap-4 font-display text-base font-bold text-white list-none">
          <span>How do I request a technical quote for IT services in the UK?</span>
          <span class="text-sky-400 text-xl font-bold transition group-open:rotate-45">+</span>
        </summary>
        <p class="mt-3 text-sm leading-relaxed text-slate-300">
          Use our Start a Project scoping form or message our Swindon UK team on WhatsApp (+44 7399 049848). You will receive a structured technical proposal and transparent fixed-milestone or retainer quote within 24 hours.
        </p>
      </details>
    </div>
  </div>
</section>

<!-- 4. Banner CTA -->
<section class="relative bg-[#070B14] py-20 border-t border-white/5 text-white">
  <div class="mx-auto max-w-[1280px] px-5 text-center lg:px-8">
    <div class="mx-auto max-w-2xl">
      <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-sky-400">
        Bespoke Digital Solutions
      </span>
      <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-white md:text-4xl">Have a Bespoke Requirement?</h2>
      <p class="mt-4 text-base text-slate-300">Whether you need dedicated full-stack engineers or a high-impact link outreach campaign, our UK-based team in Swindon is ready to scope and execute.</p>
      <div class="mt-8 flex flex-wrap justify-center gap-4">
        <a href="start-project" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-8 py-3.5 text-sm font-semibold shadow-xl shadow-blue-600/30">
          <span>Start a Project</span>
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <a href="contact" class="btn-peak-secondary rounded-full border border-white/20 bg-white/5 px-8 py-3.5 text-sm font-semibold text-white hover:bg-white/10 transition">
          Speak With Our UK Team
        </a>
      </div>
    </div>
  </div>
</section>

<script>
  // Service category filter
  const sfBtns = document.querySelectorAll('.sf-btn');
  const svcCards = document.querySelectorAll('.svc-card');
  sfBtns.forEach(btn => {
    btn.onclick = () => {
      sfBtns.forEach(b => {
        const on = (b === btn);
        b.className = 'sf-btn rounded-xl px-5 py-2.5 text-xs font-bold uppercase tracking-wider transition ' + (on ? 'bg-electric text-white shadow-md shadow-blue-500/20' : 'bg-white/5 text-slate-400 hover:text-white hover:bg-white/10 border border-white/10');
      });
      const cat = btn.dataset.cat;
      svcCards.forEach(card => {
        card.style.display = (cat === 'all' || card.dataset.cat === cat) ? '' : 'none';
      });
    };
  });
</script>

<?php include __DIR__ . '/include/footer.php'; ?>
