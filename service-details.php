<?php
/**
 * UNITY PEAK - Service Detail & Authority Publisher Marketplace View
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 * Features: High-Converting Publisher Inventory, Live Dynamic Site Filtering, Multi-Selection Cart, RhinoRank Tiers
 */
require_once __DIR__ . '/include/functions.php';

$slug = trim($_GET['slug'] ?? '');
$id   = (int)($_GET['id'] ?? 0);

if (empty($slug) && $id <= 0) {
    header("Location: services");
    exit;
}

try {
    $db = get_db();
    if (!empty($slug)) {
        $stmt = $db->prepare("SELECT * FROM services WHERE slug = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$slug]);
    } else {
        $stmt = $db->prepare("SELECT * FROM services WHERE id = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$id]);
    }
    $service = $stmt->fetch();

    if (!$service) {
        http_response_code(404);
        include __DIR__ . '/404.php';
        exit;
    }

    // Canonical 301 Permanent Redirect from legacy query URL to clean root slug
    if (isset($_SERVER['REQUEST_URI']) && (strpos($_SERVER['REQUEST_URI'], 'service-details') !== false || strpos($_SERVER['REQUEST_URI'], '?slug=') !== false)) {
        header("HTTP/1.1 301 Moved Permanently");
        header("Location: /" . $service['slug']);
        exit;
    }

    // Related services
    $stmt_related = $db->prepare("SELECT * FROM services WHERE id != ? AND is_active = 1 ORDER BY (category = ?) DESC, display_order ASC LIMIT 3");
    $stmt_related->execute([$service['id'], $service['category']]);
    $related_services = $stmt_related->fetchAll();

    // Fetch dynamic publisher websites if this is the guest posting & SEO outreach service
    $publisher_sites = [];
    $all_niches = [];
    $is_seo_service = ($service['slug'] === 'curated-links-guest-posts-seo');

    if ($is_seo_service) {
        try {
            $stmt_sites = $db->query("SELECT * FROM guest_post_sites WHERE status = 'active' ORDER BY is_featured DESC, sort_order ASC, da DESC");
            $publisher_sites = $stmt_sites->fetchAll();
            $all_niches = array_values(array_unique(array_filter(array_column($publisher_sites, 'niche'))));
        } catch (Throwable $e) {
            $publisher_sites = [];
            $all_niches = [];
        }
    }

} catch (Exception $e) {
    error_log("Service detail error: " . $e->getMessage());
    header("Location: services");
    exit;
}

if ($is_seo_service) {
    $page_title = "Curated Links, Guest Posts & Authority SEO Outreach UK | Unity Peak";
    $page_desc  = "Order verified in-content editorial links and guest posts on high DA10-DA92+ websites starting from $50-$200. Real organic traffic, permanent DoFollow links, and native UK copywriting from Unity Peak.";
    $page_keywords = "guest posting agency UK, curated links UK, buy guest posts, authority SEO outreach UK, white hat link building Swindon, in-content backlinks, niche edits, Unity Peak SEO";
} else {
    $page_title = (!empty($service['meta_title'])) ? $service['meta_title'] : $service['title'] . " | UK IT Services — Unity Peak";
    $page_desc  = (!empty($service['meta_desc'])) ? $service['meta_desc'] : $service['short_desc'];
    $page_keywords = $service['title'] . ', ' . $service['title'] . ' UK, IT services in UK, UK IT services company, Unity Peak Swindon';
}
$canonical_url = 'https://unity-peak.com/' . $service['slug'];
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'IT Services UK', 'url' => 'https://unity-peak.com/services'],
    ['name' => $service['title'], 'url' => $canonical_url],
];
$is_solid_header = false;

// Structured Schema Data
if ($is_seo_service && !empty($publisher_sites)) {
    $offers = [];
    foreach ($publisher_sites as $ps) {
        $offers[] = [
            "@type" => "Offer",
            "name" => "Guest Post Placement on " . $ps['domain'] . " (" . $ps['name'] . ")",
            "price" => (float)$ps['price'],
            "priceCurrency" => $ps['currency'] ?: 'USD',
            "availability" => "https://schema.org/InStock",
            "url" => "https://unity-peak.com/curated-links-guest-posts-seo",
            "description" => $ps['link_type'] . " on " . $ps['domain'] . " (DA " . $ps['da'] . ", " . $ps['traffic'] . ")"
        ];
    }
    $schema_data = [
        "@context" => "https://schema.org",
        "@graph" => [
            [
                "@type" => "Service",
                "name" => "Curated Links, Guest Posts & SEO Outreach",
                "serviceType" => "Search Engine Optimization & Link Outreach",
                "description" => $service['short_desc'],
                "provider" => [
                    "@type" => "ProfessionalService",
                    "name" => "Unity Peak",
                    "url" => "https://unity-peak.com",
                    "telephone" => "+447399049848",
                    "address" => [
                        "@type" => "PostalAddress",
                        "streetAddress" => "137 Cricklade Road",
                        "addressLocality" => "Swindon",
                        "postalCode" => "SN2 1AD",
                        "addressCountry" => "GB"
                    ]
                ],
                "hasOfferCatalog" => [
                    "@type" => "OfferCatalog",
                    "name" => "Verified Publisher Placements & Authority Media Outlets",
                    "itemListElement" => $offers
                ]
            ],
            [
                "@type" => "FAQPage",
                "mainEntity" => [
                    [
                        "@type" => "Question",
                        "name" => "Are these placements on real websites with verifiable organic search traffic?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "Yes. Every single publication in Unity Peak's marketplace is an active, verified commercial media property with genuine organic search visitors from Google. We strictly prohibit PBNs, private blog networks, dropped domains, or automated link farms."
                        ]
                    ],
                    [
                        "@type" => "Question",
                        "name" => "Are the links DoFollow and permanent?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "All placements are permanent, natural, in-content DoFollow editorial links. We provide a complete 12-month replacement warranty on every publication."
                        ]
                    ],
                    [
                        "@type" => "Question",
                        "name" => "What is the turnaround time for publication?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "Typical turnaround time ranges from 1 to 5 business days from order confirmation, including native UK/US copywriting and editorial review."
                        ]
                    ],
                    [
                        "@type" => "Question",
                        "name" => "Can I select multiple websites for a bundled link campaign?",
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => "Yes. You can select any combination of publisher sites directly using our interactive marketplace, review your combined investment, and submit your project intake with one click or order via WhatsApp."
                        ]
                    ]
                ]
            ]
        ]
    ];
    $schema_json = json_encode($schema_data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
} else {
    $schema_json = json_encode([
        "@context" => "https://schema.org",
        "@type" => "Service",
        "@id" => $canonical_url . "#service",
        "name" => $service['title'],
        "url" => $canonical_url,
        "serviceType" => $service['category'] ?: 'IT Services',
        "description" => $service['short_desc'],
        "provider" => [
            "@id" => "https://unity-peak.com/#organization"
        ],
        "areaServed" => [
            ["@type" => "Country", "name" => "United Kingdom"],
            ["@type" => "City", "name" => "Swindon"],
            ["@type" => "City", "name" => "London"],
            ["@type" => "City", "name" => "Manchester"],
            ["@type" => "City", "name" => "Birmingham"],
            ["@type" => "City", "name" => "Bristol"],
            ["@type" => "AdministrativeArea", "name" => "Worldwide"]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

$wa_url = "https://wa.me/447399049848?text=" . urlencode("Hello Unity Peak, I would like to discuss " . $service['title'] . ". Please let me know how we can get started.");

include __DIR__ . '/include/header.php';
?>

<!-- Service Header Banner -->
<section class="hero relative overflow-hidden pb-20 pt-32 text-white lg:pb-28 lg:pt-40">
  <div class="grid-bg absolute inset-0"></div>
  
  <!-- Ambient Glow -->
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-80 w-[600px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1280px] px-5 lg:px-8 z-10">
    
    <!-- Breadcrumb -->
    <nav class="mb-6 flex items-center gap-2 text-xs font-semibold text-slate-400">
      <a href="./" class="hover:text-sky-300 transition-colors">Home</a>
      <svg class="h-3 w-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      <a href="services" class="hover:text-sky-300 transition-colors">Services</a>
      <svg class="h-3 w-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      <span class="text-white"><?= e($service['title']) ?></span>
    </nav>

    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
      <div>
        <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300 backdrop-blur-md">
          <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
          <span><?= e($service['category']) ?></span>
          <?php if ($is_seo_service): ?>
            <span class="text-slate-400">&bull;</span>
            <span class="text-emerald-400 font-mono">100% In-Content DoFollow</span>
          <?php endif; ?>
        </div>
        <h1 class="mt-4 font-display text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl text-white">
          <?= e($service['title']) ?>
        </h1>
        <p class="mt-4 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
          <?= e($service['short_desc']) ?>
        </p>
      </div>

      <div class="shrink-0 flex flex-wrap gap-3">
        <?php if ($is_seo_service): ?>
          <a href="#publisherInventory" class="btn-peak-secondary inline-flex items-center gap-2 rounded-full px-6 py-4 text-sm font-semibold text-white">
            <span>Explore Publisher Sites</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
          </a>
        <?php endif; ?>
        <a href="start-project?service=<?= urlencode($service['slug']) ?>" class="btn-peak-primary inline-flex items-center gap-2 rounded-full px-8 py-4 text-sm font-semibold text-white shadow-xl shadow-blue-600/30">
          <span>Start a Project</span>
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Content Body & Sidebar (Dark Luxury Theme) -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid gap-12 lg:grid-cols-12">
      
      <!-- Main Content Column -->
      <div class="lg:col-span-8 space-y-12">
        <style>
          .service-content h3 {
            font-family: 'Sora', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: #FFFFFF;
            margin-top: 2.25rem;
            margin-bottom: 0.85rem;
            letter-spacing: -0.01em;
          }
          .service-content p {
            color: #94A3B8;
            line-height: 1.85;
            margin-bottom: 1.25rem;
            font-size: 1.05rem;
          }
          .service-content ul {
            list-style: none;
            padding: 0;
            margin: 1rem 0 1.75rem 0;
            display: grid;
            gap: 0.65rem;
          }
          .service-content li {
            position: relative;
            padding-left: 2rem;
            color: #E2E8F0;
            font-size: 0.95rem;
            line-height: 1.6;
          }
          .service-content li::before {
            content: "✓";
            position: absolute;
            left: 0.25rem;
            top: 0;
            color: #38BDF8;
            font-weight: 800;
            font-size: 1.05rem;
          }

          /* Completely eliminate horizontal scrollbar on filter pills while preserving natural responsiveness */
          #nicheFilterBar::-webkit-scrollbar,
          .no-scrollbar::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
          }
          #nicheFilterBar,
          .no-scrollbar {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
          }

          .publisher-card.selected-card {
            border-color: #38BDF8 !important;
            background: linear-gradient(145deg, #0E1A3A 0%, #0B132B 100%) !important;
            box-shadow: 0 12px 30px -10px rgba(56, 189, 248, 0.25) !important;
            transform: translateY(-2px);
          }
        </style>
        
        <?php if ($is_seo_service): ?>
          <!-- High-Authority SEO Overview Feature Box -->
          <div class="rounded-3xl border border-blue-500/30 bg-gradient-to-br from-[#0B142B] via-[#0E1A3D] to-[#080E21] p-7 sm:p-9 shadow-2xl relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-52 h-52 rounded-full bg-blue-600/15 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 space-y-4">
              <span class="text-xs font-mono font-bold uppercase tracking-[.22em] text-sky-400">UK Outreach &amp; Authority Link Acquisition</span>
              <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                Acquire Organic Search Dominance with Verified Manual Outreach
              </h2>
              <p class="text-slate-300 leading-relaxed text-sm sm:text-base">
                Unity Peak connects high-growth brands and enterprise clients with top-tier digital media outlets, national news wires, and niche-dominant publications. We secure contextual in-content editorial links on aged, indexed pages that already rank on Google and receive legitimate organic traffic.
              </p>
              <div class="pt-2 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                  <span class="text-sky-400 font-bold block">✓ Zero PBNs</span>
                  <span class="text-slate-400 text-[11px]">100% Real Websites</span>
                </div>
                <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                  <span class="text-emerald-400 font-bold block">✓ DoFollow Equity</span>
                  <span class="text-slate-400 text-[11px]">In-Content Editorial</span>
                </div>
                <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                  <span class="text-purple-300 font-bold block">✓ Native Copy</span>
                  <span class="text-slate-400 text-[11px]">750+ Word Articles</span>
                </div>
                <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                  <span class="text-amber-300 font-bold block">✓ 12-Mo Warranty</span>
                  <span class="text-slate-400 text-[11px]">Guaranteed Indexing</span>
                </div>
              </div>
            </div>
          </div>
        <?php else: ?>
          <div class="service-content max-w-none text-slate-300 leading-relaxed text-base">
            <?php if (!empty($service['full_desc'])): ?>
              <?= $service['full_desc'] ?>
            <?php else: ?>
              <p><?= nl2br(e($service['short_desc'])) ?></p>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if ($is_seo_service): ?>
          
          <!-- RHINORANK 3-TIER OUTREACH ARCHITECTURE -->
          <div class="space-y-6 pt-2">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
              <div>
                <span class="text-xs font-mono font-bold uppercase tracking-[.2em] text-sky-400">Outreach Architecture</span>
                <h3 class="font-display text-2xl font-bold text-white mt-1">Outreach Models &amp; Pricing Tiers</h3>
              </div>
              <span class="text-xs text-slate-400 font-medium">Bespoke UK Editorial Squad</span>
            </div>
            
            <div class="grid gap-6 sm:grid-cols-3">
              <!-- Tier 1 -->
              <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-6 flex flex-col justify-between hover:border-sky-400/40 transition">
                <div>
                  <span class="rounded-full bg-blue-500/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-sky-400">In-Content</span>
                  <h4 class="mt-3 font-display text-lg font-bold text-white">Curated Links</h4>
                  <p class="mt-2 text-xs text-slate-400 leading-relaxed">Your link inserted into existing ranking articles that already receive consistent Google impressions.</p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-300">
                    <li class="flex items-center gap-1.5"><span class="text-sky-400">✓</span> Natural contextual edit</li>
                    <li class="flex items-center gap-1.5"><span class="text-sky-400">✓</span> Fast authority pass</li>
                  </ul>
                </div>
                <div class="mt-6 pt-4 border-t border-white/10">
                  <div class="font-display text-xl font-bold text-white">Custom Quote</div>
                  <a href="start-project?service=curated-links-guest-posts-seo&plan=curated" class="mt-3 w-full block text-center rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs py-2.5 transition">
                    Configure &rarr;
                  </a>
                </div>
              </div>

              <!-- Tier 2 -->
              <div class="rounded-2xl border-2 border-electric bg-[#0E1528] p-6 flex flex-col justify-between shadow-xl shadow-blue-900/40 hover:border-blue-400 transition">
                <div>
                  <div class="flex items-center justify-between">
                    <span class="rounded-full bg-purple-500/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-purple-300">Top Niche Authority</span>
                    <span class="text-[9px] font-mono text-emerald-400 font-bold uppercase">Popular</span>
                  </div>
                  <h4 class="mt-3 font-display text-lg font-bold text-white">Guest Posts</h4>
                  <p class="mt-2 text-xs text-slate-300 leading-relaxed">Brand new 750+ word original articles written by native copywriters and published on verified DA10+ to DA92+ websites.</p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-200">
                    <li class="flex items-center gap-1.5"><span class="text-emerald-400">✓</span> 100% Original 750+ words</li>
                    <li class="flex items-center gap-1.5"><span class="text-emerald-400">✓</span> Real niche-specific sites</li>
                  </ul>
                </div>
                <div class="mt-6 pt-4 border-t border-white/10">
                  <div class="font-display text-xl font-bold text-sky-400">From $25 / post</div>
                  <a href="start-project?service=curated-links-guest-posts-seo&plan=guest-post" class="btn-peak-primary mt-3 w-full block text-center rounded-xl font-bold text-xs py-2.5 transition shadow-lg shadow-blue-600/30">
                    Order Guest Posts &rarr;
                  </a>
                </div>
              </div>

              <!-- Tier 3 -->
              <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-6 flex flex-col justify-between hover:border-sky-400/40 transition">
                <div>
                  <span class="rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-400">Link Variety</span>
                  <h4 class="mt-3 font-display text-lg font-bold text-white">Visual Links</h4>
                  <p class="mt-2 text-xs text-slate-400 leading-relaxed">Infographics, diagrams, and image-based links placed inside authoritative articles with clean anchor alt-text.</p>
                  <ul class="mt-4 space-y-2 text-xs text-slate-300">
                    <li class="flex items-center gap-1.5"><span class="text-sky-400">✓</span> High-CTR image backlink</li>
                    <li class="flex items-center gap-1.5"><span class="text-sky-400">✓</span> Profile diversification</li>
                  </ul>
                </div>
                <div class="mt-6 pt-4 border-t border-white/10">
                  <div class="font-display text-xl font-bold text-emerald-400">From $35 / link</div>
                  <a href="start-project?service=curated-links-guest-posts-seo&plan=visual" class="mt-3 w-full block text-center rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs py-2.5 transition">
                    Configure &rarr;
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- DYNAMIC VERIFIED PUBLISHER INVENTORY & PRICING MARKETPLACE -->
          <div id="publisherInventory" class="pt-8 border-t border-white/10 space-y-6 scroll-mt-24">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
              <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/30 bg-blue-500/10 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-sky-400">
                  <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                  <span>Live Publisher Network</span>
                  <span class="text-slate-400">&bull;</span>
                  <span class="text-white"><?= count($publisher_sites) ?> Verified Sites</span>
                </div>
                <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-white mt-2">
                  Verified Publisher Marketplace &amp; Pricing
                </h3>
                <p class="text-sm text-slate-300 max-w-2xl mt-1 leading-relaxed">
                  Select individual publications to construct a tailored outreach campaign. Click any card to select/deselect it, or order single outlets directly.
                </p>
              </div>

              <!-- Quick Stats Pill -->
              <div class="flex items-center gap-3 shrink-0">
                <span class="rounded-xl border border-white/10 bg-[#0B1120] px-3.5 py-2 text-xs font-semibold text-slate-300">
                  <b class="text-emerald-400">100%</b> Real Organic Traffic
                </span>
                <span class="rounded-xl border border-white/10 bg-[#0B1120] px-3.5 py-2 text-xs font-semibold text-slate-300">
                  <b class="text-sky-400">DA 42 - 92+</b> Authority
                </span>
              </div>
            </div>

            <!-- Search Bar & Filters Card (Clean Wrap, No Ugly Scrollbar) -->
            <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-5 space-y-4 shadow-xl">
              
              <!-- Search & Sort Row -->
              <div class="flex flex-col sm:flex-row gap-3">
                <!-- Search Input -->
                <div class="relative flex-1">
                  <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                  </span>
                  <input type="text" id="siteSearchInput" placeholder="Search by domain, publication name, or niche (e.g., apnews, london, dental, tech)..." class="w-full rounded-xl border border-white/10 bg-[#070D1A] pl-10 pr-4 py-3 text-sm text-white placeholder-slate-400 focus:border-sky-400 focus:outline-none transition">
                </div>

                <!-- Sort Dropdown -->
                <div class="sm:w-56 shrink-0">
                  <select id="siteSortSelect" class="w-full rounded-xl border border-white/10 bg-[#070D1A] px-4 py-3 text-sm text-white focus:border-sky-400 focus:outline-none transition">
                    <option value="featured">Sort: Featured First</option>
                    <option value="da_desc">Highest Authority (DA)</option>
                    <option value="price_asc">Price: Lowest to Highest</option>
                    <option value="price_desc">Price: Highest to Lowest</option>
                  </select>
                </div>
              </div>

              <!-- Niche Filter Badges (Clean Wrap Across Neat Rows - No Horizontal Scrollbar) -->
              <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-2">Filter by Category:</span>
                <div class="flex flex-wrap items-center gap-2 text-xs" id="nicheFilterBar">
                  <button type="button" data-niche="all" class="niche-filter-btn active rounded-xl px-3.5 py-2 font-bold text-white bg-electric shadow-sm shadow-blue-500/25 transition">
                    All Outlets (<?= count($publisher_sites) ?>)
                  </button>
                  <?php foreach ($all_niches as $n): 
                    $nicheCount = count(array_filter($publisher_sites, fn($s) => strtolower($s['niche']) === strtolower($n)));
                  ?>
                    <button type="button" data-niche="<?= e(strtolower($n)) ?>" class="niche-filter-btn rounded-xl px-3.5 py-2 font-medium text-slate-300 bg-white/5 hover:bg-white/10 hover:text-white transition border border-white/10">
                      <?= e($n) ?> <span class="text-slate-400 font-mono text-[11px]">(<?= $nicheCount ?>)</span>
                    </button>
                  <?php endforeach; ?>
                </div>
              </div>

            </div>

            <!-- Publications Grid -->
            <?php if (empty($publisher_sites)): ?>
              <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-12 text-center text-slate-400">
                <p>No active publisher sites found in database.</p>
              </div>
            <?php else: ?>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="publisherGrid">
                <?php foreach ($publisher_sites as $s): 
                  $domainSafe = e($s['domain']);
                  $priceVal   = (float)$s['price'];
                  $daVal      = (int)$s['da'];
                  $drVal      = (int)$s['dr'];
                  $nicheSafe  = e($s['niche']);
                  $nameSafe   = e($s['name']);
                ?>
                  <div class="publisher-card rounded-2xl border border-white/10 bg-[#0B1120] p-5 sm:p-6 flex flex-col justify-between transition-all duration-300 hover:border-sky-400/50 hover:bg-[#0E1528] cursor-pointer group relative overflow-hidden"
                       data-domain="<?= $domainSafe ?>"
                       data-name="<?= $nameSafe ?>"
                       data-price="<?= $priceVal ?>"
                       data-da="<?= $daVal ?>"
                       data-dr="<?= $drVal ?>"
                       data-niche="<?= strtolower($nicheSafe) ?>"
                       data-featured="<?= (int)$s['is_featured'] ?>">
                    
                    <div class="relative z-10">
                      <!-- Card Top Bar: Icon, Domain, Price -->
                      <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                          <div class="h-11 w-11 rounded-xl bg-gradient-to-br from-blue-600/20 to-purple-600/20 border border-white/10 text-sky-400 font-bold flex items-center justify-center shrink-0 uppercase text-xs font-mono group-hover:border-sky-400/40 transition">
                            <?= substr($s['domain'], 0, 2) ?>
                          </div>
                          <div>
                            <div class="flex items-center gap-1.5 flex-wrap">
                              <h4 class="font-display font-bold text-white text-base leading-tight group-hover:text-sky-300 transition-colors">
                                <?= $nameSafe ?>
                              </h4>
                              <?php if ($s['is_featured']): ?>
                                <span class="rounded bg-amber-500/20 px-2 py-0.5 text-[9px] font-mono font-bold text-amber-300 border border-amber-500/30">TOP AUTHORITY</span>
                              <?php endif; ?>
                            </div>
                            <a href="https://<?= $domainSafe ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-mono text-sky-400 hover:underline mt-1" title="Visit website in new tab" onclick="event.stopPropagation();">
                              <span><?= $domainSafe ?></span>
                              <svg class="h-3.5 w-3.5 text-slate-400 group-hover:text-sky-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                          </div>
                        </div>

                        <!-- Price Pill -->
                        <div class="text-right shrink-0">
                          <div class="font-display text-2xl font-black text-white tracking-tight">
                            $<?= number_format($priceVal, 0) ?>
                          </div>
                          <span class="text-[10px] text-slate-400 font-mono uppercase tracking-wider"><?= e($s['currency']) ?> / Post</span>
                        </div>
                      </div>

                      <!-- Balanced Metrics Grid (2x2 on Mobile, 4-Cols on Desktop) -->
                      <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-2 text-center text-xs">
                        <div class="rounded-xl bg-blue-500/10 border border-blue-400/20 py-2 px-1">
                          <span class="text-[10px] text-slate-400 block uppercase font-mono">Moz DA</span>
                          <span class="font-display font-extrabold text-sky-300 text-sm"><?= $daVal ?></span>
                        </div>
                        <div class="rounded-xl bg-purple-500/10 border border-purple-400/20 py-2 px-1">
                          <span class="text-[10px] text-slate-400 block uppercase font-mono">Ahrefs DR</span>
                          <span class="font-display font-extrabold text-purple-300 text-sm"><?= $drVal ?></span>
                        </div>
                        <div class="rounded-xl bg-emerald-500/10 border border-emerald-400/20 py-2 px-1">
                          <span class="text-[10px] text-slate-400 block uppercase font-mono">Est. Traffic</span>
                          <span class="font-display font-extrabold text-emerald-300 text-xs truncate block"><?= e($s['traffic']) ?></span>
                        </div>
                        <div class="rounded-xl bg-white/5 border border-white/10 py-2 px-1">
                          <span class="text-[10px] text-slate-400 block uppercase font-mono">Speed (TAT)</span>
                          <span class="font-bold text-slate-200 text-xs truncate block"><?= e($s['tat_days']) ?></span>
                        </div>
                      </div>

                      <!-- Editorial Category & Attribution -->
                      <div class="mt-3 flex items-center justify-between text-[11px] text-slate-400">
                        <span class="inline-flex items-center gap-1.5 text-slate-300 font-medium">
                          <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
                          <span><?= $nicheSafe ?></span>
                        </span>
                        <span class="font-mono text-emerald-400 font-semibold">✓ DoFollow In-Content</span>
                      </div>

                      <!-- Description -->
                      <?php if (!empty($s['description'])): ?>
                        <p class="mt-2.5 text-xs text-slate-400 line-clamp-2 leading-relaxed">
                          <?= e($s['description']) ?>
                        </p>
                      <?php endif; ?>
                    </div>

                    <!-- Card Actions: Selection Toggle & Direct Link -->
                    <div class="relative z-10 mt-5 pt-4 border-t border-white/10 flex items-center justify-between gap-3">
                      
                      <!-- Prominent Toggle Button -->
                      <button type="button" class="site-toggle-btn rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 px-3.5 py-2 text-xs font-semibold text-slate-200 transition flex items-center gap-2 select-none">
                        <input type="checkbox" 
                               class="site-select-chk hidden"
                               data-domain="<?= $domainSafe ?>"
                               data-price="<?= $priceVal ?>"
                               data-name="<?= $nameSafe ?>">
                        <span class="chk-box-indicator w-4 h-4 rounded border border-white/30 grid place-items-center transition text-[10px] font-black"></span>
                        <span class="chk-label-text">Select Site</span>
                      </button>

                      <a href="start-project?service=curated-links-guest-posts-seo&sites=<?= urlencode($domainSafe) ?>&total=<?= $priceVal ?>" 
                         class="inline-flex items-center gap-1.5 rounded-xl bg-white/10 hover:bg-white/20 px-3.5 py-2 text-xs font-semibold text-white transition hover:text-sky-300"
                         onclick="event.stopPropagation();">
                        <span>Order Single</span>
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                      </a>
                    </div>

                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

          </div>

          <!-- WHITE-HAT GOOGLE QUALITY & POLICY COMPLIANCE -->
          <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8 space-y-6">
            <div class="flex items-center gap-3">
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-500/20 text-emerald-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
              </span>
              <div>
                <h3 class="font-display text-xl font-bold text-white">Google Quality &amp; Spam Policy Compliance</h3>
                <p class="text-xs text-slate-400">Engineered to safely build domain equity without footprint risks.</p>
              </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 text-sm text-slate-300">
              <div class="rounded-xl border border-white/5 bg-white/[0.02] p-4">
                <span class="font-bold text-white block mb-1">✓ No PBNs or Dropped Domains</span>
                <p class="text-xs text-slate-400 leading-relaxed">Every site in our publisher inventory has uninterrupted domain registration history, unique nameservers, and individual C-class IP addresses.</p>
              </div>
              <div class="rounded-xl border border-white/5 bg-white/[0.02] p-4">
                <span class="font-bold text-white block mb-1">✓ Native Editorial Content</span>
                <p class="text-xs text-slate-400 leading-relaxed">Our UK &amp; US research team crafts informative, topically relevant articles that satisfy Google's Helpful Content guidelines and provide genuine reader utility.</p>
              </div>
              <div class="rounded-xl border border-white/5 bg-white/[0.02] p-4">
                <span class="font-bold text-white block mb-1">✓ Natural Anchor Text Ratio</span>
                <p class="text-xs text-slate-400 leading-relaxed">We balance branded, topical, long-tail, and naked URL anchors to maintain a resilient, natural backlink velocity that protects your primary search visibility.</p>
              </div>
              <div class="rounded-xl border border-white/5 bg-white/[0.02] p-4">
                <span class="font-bold text-white block mb-1">✓ 12-Month Replacement Guarantee</span>
                <p class="text-xs text-slate-400 leading-relaxed">If any placed editorial link is modified or dropped by the publisher within 12 months, our squad immediately arranges an equivalent or higher-authority replacement at zero cost.</p>
              </div>
            </div>
          </div>

          <!-- FREQUENTLY ASKED QUESTIONS (ACCORDION) -->
          <div class="space-y-4 pt-4 border-t border-white/10">
            <h3 class="font-display text-2xl font-bold text-white">Frequently Asked Questions</h3>
            
            <div class="space-y-3" id="faqAccordion">
              
              <div class="rounded-2xl border border-white/10 bg-[#0B1120] overflow-hidden">
                <button type="button" class="faq-toggle-btn w-full p-5 text-left font-display font-semibold text-white flex items-center justify-between gap-4 hover:bg-white/5 transition">
                  <span>How do I order guest posts on specific sites from this list?</span>
                  <svg class="h-4 w-4 shrink-0 transition-transform duration-300 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="faq-content px-5 pb-5 text-sm text-slate-300 leading-relaxed hidden">
                  Simply click on the publications you wish to book in the marketplace above. A floating bottom order bar and sticky sidebar summary will automatically calculate your total campaign investment. Click "Proceed to Project Intake" to specify your landing page URLs and anchor texts, or click "Order via WhatsApp" for instant booking with our UK squad.
                </div>
              </div>

              <div class="rounded-2xl border border-white/10 bg-[#0B1120] overflow-hidden">
                <button type="button" class="faq-toggle-btn w-full p-5 text-left font-display font-semibold text-white flex items-center justify-between gap-4 hover:bg-white/5 transition">
                  <span>Are these backlinks DoFollow and permanently indexed?</span>
                  <svg class="h-4 w-4 shrink-0 transition-transform duration-300 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="faq-content px-5 pb-5 text-sm text-slate-300 leading-relaxed hidden">
                  Yes, 100%. Every link placed through Unity Peak is an in-content, DoFollow editorial backlink integrated naturally within the body copy. We verify indexation using Google Search Console and automated crawler ping tools.
                </div>
              </div>

              <div class="rounded-2xl border border-white/10 bg-[#0B1120] overflow-hidden">
                <button type="button" class="faq-toggle-btn w-full p-5 text-left font-display font-semibold text-white flex items-center justify-between gap-4 hover:bg-white/5 transition">
                  <span>Can you target regional audiences in the UK, USA, or Pakistan?</span>
                  <svg class="h-4 w-4 shrink-0 transition-transform duration-300 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="faq-content px-5 pb-5 text-sm text-slate-300 leading-relaxed hidden">
                  Yes. We have dedicated publisher tiers tailored to regional commercial markets including the United Kingdom (e.g. London Daily News), North America (e.g. AP News, Explore McAllen), and global tech ecosystems (e.g. EDUCBA, Wefunder). Specify your geographical target during checkout and we will route outreach accordingly.
                </div>
              </div>

              <div class="rounded-2xl border border-white/10 bg-[#0B1120] overflow-hidden">
                <button type="button" class="faq-toggle-btn w-full p-5 text-left font-display font-semibold text-white flex items-center justify-between gap-4 hover:bg-white/5 transition">
                  <span>Do you provide the content or do I supply my own articles?</span>
                  <svg class="h-4 w-4 shrink-0 transition-transform duration-300 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="faq-content px-5 pb-5 text-sm text-slate-300 leading-relaxed hidden">
                  Our service is completely turnkey: our in-house British &amp; US content writers author 750 to 1,000+ words of original, well-researched copy per publication. If you prefer to supply your own pre-approved draft, you can upload it during project intake and our editorial team will coordinate directly with the publisher.
                </div>
              </div>

            </div>
          </div>

        <?php endif; ?>

        <!-- Features Checklist -->
        <?php if (!empty($service['features'])): 
          $features = array_filter(array_map('trim', explode(',', $service['features'])));
        ?>
          <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-8">
            <h3 class="font-display text-xl font-bold text-white">Key Capabilities &amp; Deliverables</h3>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
              <?php foreach ($features as $f): ?>
                <div class="flex items-start gap-3">
                  <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-blue-500/20 text-sky-400">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                  </span>
                  <span class="text-sm font-medium text-slate-200"><?= e($f) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Dedicated Project Launch Callout -->
        <div class="rounded-2xl bg-gradient-to-br from-[#0B1428] via-[#0E1A3D] to-[#121B3B] p-8 sm:p-10 relative overflow-hidden border border-blue-500/30 shadow-2xl">
          <div class="absolute -right-10 -bottom-10 h-40 w-40 rounded-full bg-blue-600/20 blur-2xl pointer-events-none"></div>
          <div class="relative z-10 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <span class="text-xs font-mono font-bold uppercase tracking-[.2em] text-sky-400">UK Engineering Scoping</span>
              <h3 class="mt-2 font-display text-2xl font-bold text-white">Ready to get started with <?= e($service['title']) ?>?</h3>
              <p class="mt-2 text-sm text-slate-300">Share your specifications and receive a tailored technical proposal within 24 hours.</p>
            </div>
            <a href="start-project?service=<?= urlencode($service['slug']) ?>" class="btn-peak-primary shrink-0 rounded-full px-7 py-3.5 text-center text-sm font-semibold shadow-xl">
              Get Started Now
            </a>
          </div>
        </div>
      </div>

      <!-- Sidebar Column -->
      <aside class="space-y-8 lg:col-span-4">
        
        <?php if ($is_seo_service): ?>
          <!-- Live Selected Publications Box (Desktop Sticky Summary) -->
          <div id="sidebarCartBox" class="rounded-2xl border border-electric/40 bg-[#0E1528] p-6 shadow-xl sticky top-28 transition duration-300">
            <div class="flex items-center justify-between pb-4 border-b border-white/10">
              <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <h4 class="font-display font-bold text-white text-sm">Selected Placements</h4>
              </div>
              <span id="sidebarCountBadge" class="rounded-full bg-blue-500/20 px-2.5 py-0.5 font-mono text-[11px] font-bold text-sky-300">0 Sites</span>
            </div>

            <div id="sidebarSiteList" class="mt-4 space-y-2 max-h-52 overflow-y-auto text-xs">
              <p class="text-slate-400 italic text-center py-4">No publications selected yet. Click any outlet in the marketplace to build your package.</p>
            </div>

            <div class="mt-4 pt-4 border-t border-white/10 flex items-center justify-between">
              <span class="text-xs text-slate-400">Total Investment:</span>
              <span id="sidebarTotalDisplay" class="font-display font-extrabold text-xl text-white">$0 USD</span>
            </div>

            <div class="mt-5 space-y-2">
              <a href="start-project?service=curated-links-guest-posts-seo" id="sidebarProceedBtn" class="btn-peak-primary block w-full rounded-xl py-3 text-center text-xs font-bold shadow-lg opacity-60 pointer-events-none transition">
                Proceed to Intake &rarr;
              </a>
              <a href="#" id="sidebarWaBtn" target="_blank" rel="noopener noreferrer" class="hidden w-full items-center justify-center gap-1.5 rounded-xl bg-[#25D366] hover:bg-[#20ba59] py-2.5 text-center text-xs font-bold text-white shadow-lg transition">
                <svg class="h-3.5 w-3.5 fill-white" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
                <span>Book via WhatsApp</span>
              </a>
            </div>
          </div>
        <?php endif; ?>

        <!-- Service Quick Summary Card -->
        <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-7 shadow-xl">
          <h3 class="font-display text-lg font-bold text-white">Service Overview</h3>
          <ul class="mt-5 space-y-4 text-sm divide-y divide-white/5">
            <li class="flex justify-between pt-3">
              <span class="text-slate-400">Discipline</span>
              <span class="font-semibold text-white"><?= e($service['category']) ?></span>
            </li>
            <li class="flex justify-between pt-3">
              <span class="text-slate-400">Proposal Speed</span>
              <span class="font-semibold text-sky-400">Within 24 Hours</span>
            </li>
            <li class="flex justify-between pt-3">
              <span class="text-slate-400">Deliverables</span>
              <span class="font-semibold text-white"><?= $is_seo_service ? 'Published URLs & Reports' : '100% IP & Source Files' ?></span>
            </li>
            <li class="flex justify-between pt-3">
              <span class="text-slate-400">Engagement</span>
              <span class="font-semibold text-purple-300"><?= $is_seo_service ? 'Per Placement / Retainer' : 'Fixed Milestone / Retainer' ?></span>
            </li>
          </ul>

          <div class="mt-7 pt-2">
            <a href="start-project?service=<?= urlencode($service['slug']) ?>" class="btn-peak-primary block w-full rounded-xl py-3.5 text-center text-sm font-semibold shadow-lg">
              Inquire About This Service
            </a>
          </div>
        </div>

        <!-- Direct WhatsApp Contact Box -->
        <div class="rounded-2xl border border-white/10 bg-[#0E1528] p-7">
          <h3 class="font-display text-lg font-bold text-white">Direct Consultation</h3>
          <p class="mt-2 text-xs text-slate-300 leading-relaxed">
            Discuss your outreach requirements directly with our technical squad in Swindon, UK via WhatsApp.
          </p>
          <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#25D366] py-3.5 text-sm font-semibold text-white shadow-lg transition hover:bg-[#20ba59]">
            <svg class="h-4 w-4 fill-white" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
            <span>Chat on WhatsApp</span>
          </a>
        </div>

        <!-- Related Services -->
        <?php if (!empty($related_services)): ?>
          <div class="rounded-2xl border border-white/10 bg-[#0B1120] p-7 shadow-xl">
            <h3 class="font-display text-lg font-bold text-white">Related Capabilities</h3>
            <div class="mt-4 space-y-3">
              <?php foreach ($related_services as $rs): ?>
                <a href="<?= urlencode($rs['slug']) ?>" class="group block rounded-xl border border-white/5 bg-white/[0.02] p-4 transition hover:border-sky-400/40 hover:bg-white/[0.05]">
                  <h4 class="font-display text-sm font-semibold text-white group-hover:text-sky-300 transition-colors"><?= e($rs['title']) ?></h4>
                  <p class="mt-1 text-xs text-slate-400 line-clamp-1"><?= e($rs['short_desc']) ?></p>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

      </aside>

    </div>
  </div>
</section>

<?php if ($is_seo_service): ?>
  <!-- DOCKED FLOATING CART SELECTION BAR (POPS UP WHEN >= 1 PUBLISHER SELECTED) -->
  <div id="floatingCartDock" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 w-[94%] max-w-3xl rounded-2xl border-2 border-sky-400/40 bg-[#070D1A]/95 p-4 text-white shadow-2xl backdrop-blur-xl transition-all duration-300 translate-y-28 opacity-0 pointer-events-none">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-xl bg-electric text-white font-bold grid place-items-center text-sm shadow-md shrink-0" id="dockCountBadge">
          0
        </div>
        <div>
          <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-white">Publications Selected</span>
            <span class="font-display text-base font-extrabold text-sky-400" id="dockTotalDisplay">$0 USD</span>
          </div>
          <p class="text-[11px] text-slate-300 truncate max-w-xs sm:max-w-md" id="dockSitesPreview">No sites selected</p>
        </div>
      </div>

      <div class="flex items-center gap-2.5 shrink-0">
        <button type="button" id="dockClearBtn" class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-slate-400 hover:text-white transition">
          Clear
        </button>
        <a href="#" id="dockWaBtn" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-[#25D366] hover:bg-[#20ba59] px-3.5 py-2 text-xs font-bold text-white transition">
          <svg class="h-3.5 w-3.5 fill-white" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
          <span>WhatsApp</span>
        </a>
        <a href="start-project?service=curated-links-guest-posts-seo" id="dockProceedBtn" class="btn-peak-primary rounded-xl px-5 py-2 text-xs font-bold shadow-lg shadow-blue-600/30">
          <span>Proceed &rarr;</span>
        </a>
      </div>
    </div>
  </div>

  <!-- INTERACTIVE MARKETPLACE SCRIPT -->
  <script>
  (function initPublisherMarketplace() {
    const selectedSites = new Map(); // domain -> { domain, name, price }

    const searchInput     = document.getElementById('siteSearchInput');
    const sortSelect      = document.getElementById('siteSortSelect');
    const nicheBtns       = document.querySelectorAll('.niche-filter-btn');
    const cards           = Array.from(document.querySelectorAll('.publisher-card'));
    const gridContainer   = document.getElementById('publisherGrid');

    const floatingDock    = document.getElementById('floatingCartDock');
    const dockCountBadge  = document.getElementById('dockCountBadge');
    const dockTotalDisp   = document.getElementById('dockTotalDisplay');
    const dockSitesPrev   = document.getElementById('dockSitesPreview');
    const dockProceedBtn  = document.getElementById('dockProceedBtn');
    const dockWaBtn       = document.getElementById('dockWaBtn');
    const dockClearBtn    = document.getElementById('dockClearBtn');

    const sidebarSiteList = document.getElementById('sidebarSiteList');
    const sidebarCount    = document.getElementById('sidebarCountBadge');
    const sidebarTotal    = document.getElementById('sidebarTotalDisplay');
    const sidebarProceed  = document.getElementById('sidebarProceedBtn');
    const sidebarWa       = document.getElementById('sidebarWaBtn');

    let currentNiche = 'all';

    function filterAndSort() {
      const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
      const sortVal = sortSelect ? sortSelect.value : 'featured';

      cards.forEach(card => {
        const domain = (card.dataset.domain || '').toLowerCase();
        const name   = (card.dataset.name || '').toLowerCase();
        const niche  = (card.dataset.niche || '').toLowerCase();

        const matchSearch = !q || domain.includes(q) || name.includes(q) || niche.includes(q);
        const matchNiche  = (currentNiche === 'all') || niche.includes(currentNiche);

        if (matchSearch && matchNiche) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });

      // Sorting
      if (gridContainer) {
        const visibleCards = cards.filter(c => c.style.display !== 'none');
        visibleCards.sort((a, b) => {
          if (sortVal === 'da_desc') {
            return (parseInt(b.dataset.da, 10) || 0) - (parseInt(a.dataset.da, 10) || 0);
          } else if (sortVal === 'price_asc') {
            return (parseFloat(a.dataset.price) || 0) - (parseFloat(b.dataset.price) || 0);
          } else if (sortVal === 'price_desc') {
            return (parseFloat(b.dataset.price) || 0) - (parseFloat(a.dataset.price) || 0);
          } else {
            // featured first, then DA
            const featA = parseInt(a.dataset.featured, 10) || 0;
            const featB = parseInt(b.dataset.featured, 10) || 0;
            if (featB !== featA) return featB - featA;
            return (parseInt(b.dataset.da, 10) || 0) - (parseInt(a.dataset.da, 10) || 0);
          }
        });
        visibleCards.forEach(c => gridContainer.appendChild(c));
      }
    }

    // Filter event listeners
    if (searchInput) {
      searchInput.addEventListener('input', filterAndSort);
    }
    if (sortSelect) {
      sortSelect.addEventListener('change', filterAndSort);
    }
    nicheBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        nicheBtns.forEach(b => {
          b.classList.remove('active', 'bg-electric', 'text-white', 'shadow-sm', 'shadow-blue-500/25', 'font-bold');
          b.classList.add('bg-white/5', 'text-slate-300', 'font-medium');
        });
        btn.classList.add('active', 'bg-electric', 'text-white', 'shadow-sm', 'shadow-blue-500/25', 'font-bold');
        btn.classList.remove('bg-white/5', 'text-slate-300', 'font-medium');
        currentNiche = (btn.dataset.niche || 'all').toLowerCase();
        filterAndSort();
      });
    });

    // Toggle single card selection state
    function toggleCard(card, forcedState = null) {
      const chk = card.querySelector('.site-select-chk');
      const indicator = card.querySelector('.chk-box-indicator');
      const labelText = card.querySelector('.chk-label-text');
      const toggleBtn = card.querySelector('.site-toggle-btn');
      if (!chk) return;

      const newState = (forcedState !== null) ? forcedState : !chk.checked;
      chk.checked = newState;

      const domain = chk.dataset.domain;
      const price  = parseFloat(chk.dataset.price) || 0;
      const name   = chk.dataset.name;

      if (newState) {
        selectedSites.set(domain, { domain, price, name });
        card.classList.add('selected-card');
        if (toggleBtn) {
          toggleBtn.classList.add('border-sky-400', 'bg-sky-500/25', 'text-sky-300');
          toggleBtn.classList.remove('border-white/15', 'bg-white/5', 'text-slate-200');
        }
        if (indicator) {
          indicator.classList.add('bg-sky-400', 'border-sky-400', 'text-[#070D1A]');
          indicator.textContent = '✓';
        }
        if (labelText) labelText.textContent = 'Added ✓';
      } else {
        selectedSites.delete(domain);
        card.classList.remove('selected-card');
        if (toggleBtn) {
          toggleBtn.classList.remove('border-sky-400', 'bg-sky-500/25', 'text-sky-300');
          toggleBtn.classList.add('border-white/15', 'bg-white/5', 'text-slate-200');
        }
        if (indicator) {
          indicator.classList.remove('bg-sky-400', 'border-sky-400', 'text-[#070D1A]');
          indicator.textContent = '';
        }
        if (labelText) labelText.textContent = 'Select Site';
      }
      updateCartState();
    }

    // Attach card click handlers (allow clicking entire card or button)
    cards.forEach(card => {
      card.addEventListener('click', (e) => {
        // Do not toggle if clicked on links
        if (e.target.closest('a')) return;
        toggleCard(card);
      });
    });

    function updateCartState() {
      const count = selectedSites.size;
      let total = 0;
      const domainsArr = [];

      selectedSites.forEach(s => {
        total += s.price;
        domainsArr.push(s.domain);
      });

      const domainsParam = domainsArr.join(',');
      const proceedUrl = `start-project?service=curated-links-guest-posts-seo&sites=${encodeURIComponent(domainsParam)}&total=${total}`;
      const waMsg = `Hello Unity Peak, I would like to book guest post placements on: ${domainsArr.join(', ')}. Total: $${total} USD. Please guide me through onboarding.`;
      const waUrl = `https://wa.me/447399049848?text=${encodeURIComponent(waMsg)}`;

      // Update Floating Dock
      if (floatingDock) {
        if (count > 0) {
          floatingDock.classList.remove('translate-y-28', 'opacity-0', 'pointer-events-none');
          floatingDock.classList.add('translate-y-0', 'opacity-100');
        } else {
          floatingDock.classList.add('translate-y-28', 'opacity-0', 'pointer-events-none');
          floatingDock.classList.remove('translate-y-0', 'opacity-100');
        }
      }
      if (dockCountBadge) dockCountBadge.textContent = count;
      if (dockTotalDisp)  dockTotalDisp.textContent  = `$${total} USD`;
      if (dockSitesPrev)  dockSitesPrev.textContent  = count > 0 ? domainsArr.join(', ') : 'No sites selected';
      if (dockProceedBtn) dockProceedBtn.href        = proceedUrl;
      if (dockWaBtn)      dockWaBtn.href             = waUrl;

      // Update Desktop Sidebar Summary
      if (sidebarCount)  sidebarCount.textContent  = `${count} ${count === 1 ? 'Site' : 'Sites'}`;
      if (sidebarTotal)  sidebarTotal.textContent  = `$${total} USD`;

      if (sidebarProceed) {
        if (count > 0) {
          sidebarProceed.classList.remove('opacity-60', 'pointer-events-none');
          sidebarProceed.href = proceedUrl;
        } else {
          sidebarProceed.classList.add('opacity-60', 'pointer-events-none');
          sidebarProceed.href = '#';
        }
      }

      if (sidebarWa) {
        if (count > 0) {
          sidebarWa.classList.remove('hidden');
          sidebarWa.classList.add('inline-flex');
          sidebarWa.href = waUrl;
        } else {
          sidebarWa.classList.add('hidden');
          sidebarWa.classList.remove('inline-flex');
        }
      }

      if (sidebarSiteList) {
        if (count === 0) {
          sidebarSiteList.innerHTML = '<p class="text-slate-400 italic text-center py-4">No publications selected yet. Click any outlet in the marketplace to build your package.</p>';
        } else {
          let listHtml = '';
          selectedSites.forEach(s => {
            listHtml += `
              <div class="flex items-center justify-between py-2 px-3 rounded-xl bg-white/5 border border-white/5">
                <span class="font-mono text-sky-300 truncate max-w-[150px] font-medium">${s.domain}</span>
                <span class="font-bold text-white">$${s.price}</span>
              </div>
            `;
          });
          sidebarSiteList.innerHTML = listHtml;
        }
      }
    }

    if (dockClearBtn) {
      dockClearBtn.addEventListener('click', () => {
        cards.forEach(card => toggleCard(card, false));
        selectedSites.clear();
        updateCartState();
      });
    }

    // FAQ Accordion Interaction
    const faqBtns = document.querySelectorAll('.faq-toggle-btn');
    faqBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector('svg');
        const isClosed = content.classList.contains('hidden');

        // Close all
        document.querySelectorAll('.faq-content').forEach(c => c.classList.add('hidden'));
        document.querySelectorAll('.faq-toggle-btn svg').forEach(i => i.classList.remove('rotate-180'));

        if (isClosed) {
          content.classList.remove('hidden');
          if (icon) icon.classList.add('rotate-180');
        }
      });
    });

  })();
  </script>
<?php endif; ?>

<?php include __DIR__ . '/include/footer.php'; ?>
