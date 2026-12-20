<?php
/**
 * UNITY PEAK - Global Header Component
 * Design System: Midnight Navy, Electric Blue, Elegant Violet Accents, Sora/Inter Typography
 */
require_once __DIR__ . '/functions.php';

$page_title = $page_title ?? get_setting('meta_title', 'Unity Peak | IT Services UK, Bespoke Software & Digital Engineering');
$page_desc  = $page_desc ?? get_setting('meta_description', 'Unity Peak is a UK IT services and software engineering company in Swindon, UK. We deliver bespoke web & mobile apps, cloud DevOps, AI automation, authority SEO, and dedicated engineering teams across the UK and worldwide.');
$page_keywords = $page_keywords ?? 'IT services UK, IT services in UK, UK IT company, managed IT services Swindon, bespoke software engineering UK, web development UK, web application development, mobile app development UK, cloud infrastructure DevOps UK, AI automation engines, curated links and SEO outreach UK, dedicated engineering teams UK, e-commerce development UK, data science analytics UK, Unity Peak';
$page_robots = $page_robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
$is_indexable = (stripos($page_robots, 'noindex') === false);
$current_page = basename($_SERVER['PHP_SELF'], '.php');
if ($current_page === 'index') $current_page = 'home';
$contact_phone = get_setting('contact_phone', '+44 7399 049848');
$contact_whatsapp = get_setting('contact_whatsapp', '+44 7399 049848');
$clean_whatsapp = preg_replace('/[^0-9]/', '', $contact_whatsapp);
$is_solid_header = $is_solid_header ?? false;

// Query all active services from MySQL database for global navigation and dynamic mega dropdown
if (!isset($header_services)) {
    try {
        $db_hdr = get_db();
        $header_services = $db_hdr->query("SELECT id, title, slug, short_desc, icon, category, display_order FROM services WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
    } catch (Throwable $e) {
        $header_services = [];
    }
}
$col1_services = array_slice($header_services, 0, 7);
$col2_services = array_slice($header_services, 7);

// Canonical URL Resolution — strictly normalized to https://unity-peak.com clean URLs
$site_origin = 'https://unity-peak.com';
$req_uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$req_uri = preg_replace('/\.php$/i', '', $req_uri);
if ($req_uri === '/index' || $req_uri === '') {
    $req_uri = '/';
} elseif ($req_uri !== '/') {
    $req_uri = rtrim($req_uri, '/');
}
$canonical_url = $canonical_url ?? ($site_origin . $req_uri);
$og_image = $og_image ?? ($site_origin . '/images/logo.png');
$og_image_alt = $og_image_alt ?? 'Unity Peak — UK IT Services & Software Engineering Partner';
$wa_url = "https://wa.me/447399049848?text=" . urlencode("Hello Unity Peak, I would like to discuss a project. Please let me know how we can get started.");

// Build unified, GSC-validated JSON-LD @graph
$global_graph = [
    [
        '@type' => ['Organization', 'LocalBusiness', 'ProfessionalService'],
        '@id' => $site_origin . '/#organization',
        'name' => 'Unity Peak',
        'legalName' => 'Unity Peak',
        'alternateName' => ['Unity Peak UK', 'Unity Peak IT Services', 'Unity Peak Technology'],
        'url' => $site_origin . '/',
        'logo' => [
            '@type' => 'ImageObject',
            '@id' => $site_origin . '/#logo',
            'url' => $site_origin . '/images/logo.png',
            'contentUrl' => $site_origin . '/images/logo.png',
            'caption' => 'Unity Peak — UK IT Services & Software Engineering Company'
        ],
        'image' => $site_origin . '/images/logo.png',
        'description' => 'UK-headquartered IT services, bespoke software engineering, cloud DevOps, AI automation, and authority SEO company based in Swindon, serving businesses across the United Kingdom and worldwide.',
        'telephone' => '+447399049848',
        'email' => 'hello@unity-peak.com',
        'priceRange' => '££',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '137 Cricklade Road',
            'addressLocality' => 'Swindon',
            'addressRegion' => 'Wiltshire',
            'postalCode' => 'SN2 1AD',
            'addressCountry' => 'GB'
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => 51.5685,
            'longitude' => -1.7722
        ],
        'openingHoursSpecification' => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens' => '09:00',
            'closes' => '18:00'
        ],
        'contactPoint' => [
            [
                '@type' => 'ContactPoint',
                'telephone' => '+447399049848',
                'contactType' => 'customer service',
                'email' => 'hello@unity-peak.com',
                'areaServed' => ['GB', 'US', 'CA', 'AU', 'AE', 'PK'],
                'availableLanguage' => ['English']
            ],
            [
                '@type' => 'ContactPoint',
                'telephone' => '+447399049848',
                'contactType' => 'sales',
                'email' => 'hello@unity-peak.com',
                'areaServed' => ['GB', 'US', 'CA', 'AU', 'AE', 'PK'],
                'availableLanguage' => ['English']
            ]
        ],
        'areaServed' => [
            ['@type' => 'Country', 'name' => 'United Kingdom'],
            ['@type' => 'City', 'name' => 'Swindon'],
            ['@type' => 'City', 'name' => 'London'],
            ['@type' => 'City', 'name' => 'Manchester'],
            ['@type' => 'City', 'name' => 'Birmingham'],
            ['@type' => 'City', 'name' => 'Bristol'],
            ['@type' => 'City', 'name' => 'Leeds'],
            ['@type' => 'City', 'name' => 'Edinburgh'],
            ['@type' => 'City', 'name' => 'Glasgow'],
            ['@type' => 'City', 'name' => 'Reading'],
            ['@type' => 'City', 'name' => 'Oxford'],
            ['@type' => 'Country', 'name' => 'United States'],
            ['@type' => 'Country', 'name' => 'Canada'],
            ['@type' => 'Country', 'name' => 'Australia'],
            ['@type' => 'Country', 'name' => 'United Arab Emirates']
        ],
        'knowsAbout' => [
            'IT Services in the UK',
            'Bespoke Software Development',
            'Website Development',
            'Web Application & SaaS Engineering',
            'Mobile Application Development (iOS, Android, Flutter)',
            'Cloud Infrastructure & DevOps',
            'Dedicated Engineering Teams',
            'AI & Automation Engines',
            'Technical SEO, Curated Links & Guest Posting',
            'E-commerce Development & Management',
            'Data Science & Business Intelligence Analytics',
            'Brand Identity & UI/UX Design'
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Unity Peak UK IT Services & Digital Engineering Catalog',
            'itemListElement' => [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Website Development', 'url' => $site_origin . '/website-development', 'description' => 'Corporate websites, portals, and bespoke high-performance web platforms for UK and global businesses.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Web Application Development', 'url' => $site_origin . '/web-application-development', 'description' => 'Custom enterprise SaaS applications, APIs, and scalable cloud backends.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Mobile Application Development', 'url' => $site_origin . '/mobile-application-development', 'description' => 'Cross-platform iOS and Android mobile apps engineered with Flutter and React Native.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Cloud Infrastructure & DevOps', 'url' => $site_origin . '/cloud-infrastructure-devops', 'description' => 'AWS, Azure, Kubernetes, Docker, CI/CD pipelines, and 99.95% SLA cloud hosting.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Dedicated Engineering Teams', 'url' => $site_origin . '/dedicated-engineering-teams', 'description' => 'Autonomous full-stack engineering squads managed under UK technical governance.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'AI & Automation Engines', 'url' => $site_origin . '/ai-automation-engines', 'description' => 'Enterprise LLM agents, RAG knowledge bases, workflow automation, and OCR pipelines.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Curated Links, Guest Posts & SEO Outreach', 'url' => $site_origin . '/curated-links-guest-posts-seo', 'description' => 'White-hat editorial backlinks and high-authority guest posts on verified UK and global publications.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'E-commerce Development', 'url' => $site_origin . '/ecommerce-development', 'description' => 'High-conversion Shopify Plus, WooCommerce, and custom e-commerce stores.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'E-commerce Account Management', 'url' => $site_origin . '/ecommerce-account-management', 'description' => 'Amazon FBA, TikTok Shop, catalogue optimization, and PPC advertising management.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Logo & Brand Identity Design', 'url' => $site_origin . '/logo-and-brand-identity-design', 'description' => 'Distinctive visual identities, vector suites, and comprehensive brand guidelines.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Graphic Design', 'url' => $site_origin . '/graphic-design', 'description' => 'Pitch decks, marketing collaterals, and high-impact digital graphics.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Data Science & Analytics', 'url' => $site_origin . '/data-science-and-analytics', 'description' => 'Power BI dashboards, automated ETL data pipelines, and predictive analytics.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Architecture Design', 'url' => $site_origin . '/architecture-design', 'description' => 'Precision 2D/3D BIM drafting and architectural permit drawings.']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Interior Design', 'url' => $site_origin . '/interior-design', 'description' => 'Photorealistic 3D interior renderings and spatial layouts.']]
            ]
        ],
        'sameAs' => [
            'https://wa.me/447399049848',
            'https://facebook.com/unitypeakofficial',
            'https://linkedin.com/company/unitypeak',
            'https://instagram.com/unitypeakofficial'
        ]
    ],
    [
        '@type' => 'WebSite',
        '@id' => $site_origin . '/#website',
        'url' => $site_origin . '/',
        'name' => 'Unity Peak',
        'alternateName' => ['Unity Peak UK', 'Unity Peak IT Services'],
        'description' => 'UK IT Services, Bespoke Software Engineering, Cloud DevOps, AI Automation & Authority SEO Partner headquartered in Swindon, United Kingdom.',
        'inLanguage' => 'en-GB',
        'publisher' => ['@id' => $site_origin . '/#organization'],
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => $site_origin . '/services?q={search_term_string}'
            ],
            'query-input' => 'required name=search_term_string'
        ]
    ]
];

if ($is_indexable) {
    $global_graph[] = [
        '@type' => $webpage_schema_type ?? 'WebPage',
        '@id' => $canonical_url . '#webpage',
        'url' => $canonical_url,
        'name' => $page_title,
        'description' => $page_desc,
        'inLanguage' => 'en-GB',
        'isPartOf' => ['@id' => $site_origin . '/#website'],
        'about' => ['@id' => $site_origin . '/#organization'],
        'primaryImageOfPage' => [
            '@type' => 'ImageObject',
            'url' => $og_image
        ]
    ];

    if (!empty($breadcrumb_items) && is_array($breadcrumb_items)) {
        $bc_list = [];
        $pos = 1;
        foreach ($breadcrumb_items as $bc) {
            $bc_list[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => $bc['name'],
                'item' => $bc['url']
            ];
        }
        $global_graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical_url . '#breadcrumb',
            'itemListElement' => $bc_list
        ];
    }
}

$global_schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => $global_graph
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="en-GB" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($page_title) ?></title>
  
  <!-- Technical & Search Engine Optimisation -->
  <meta name="description" content="<?= e($page_desc) ?>">
  <meta name="keywords" content="<?= e($page_keywords) ?>">
  <meta name="author" content="Unity Peak">
  <meta name="robots" content="<?= e($page_robots) ?>">
  <meta name="googlebot" content="<?= e($page_robots) ?>">
  <meta name="bingbot" content="<?= e($page_robots) ?>">
  <meta name="theme-color" content="#070B14">
  <meta name="color-scheme" content="dark">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="application-name" content="Unity Peak">
  <?php if ($is_indexable): ?>
  <link rel="canonical" href="<?= e($canonical_url) ?>">
  <link rel="alternate" hreflang="en-GB" href="<?= e($canonical_url) ?>">
  <link rel="alternate" hreflang="en" href="<?= e($canonical_url) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e($canonical_url) ?>">
  <?php endif; ?>
  <link rel="sitemap" type="application/xml" title="Sitemap" href="<?= e($site_origin) ?>/sitemap.xml">
  <link rel="alternate" type="application/rss+xml" title="Unity Peak UK IT &amp; Engineering Blog RSS" href="<?= e($site_origin) ?>/feed.xml">
  <link rel="alternate" type="text/plain" title="LLMs.txt" href="<?= e($site_origin) ?>/llms.txt">
  
  <!-- UK Business Geo Meta Tags -->
  <meta name="geo.region" content="GB-SWD">
  <meta name="geo.placename" content="Swindon, Wiltshire, United Kingdom">
  <meta name="geo.position" content="51.5685;-1.7722">
  <meta name="ICBM" content="51.5685, -1.7722">
  
  <!-- Open Graph / Social Sharing Protocol -->
  <meta property="og:locale" content="en_GB">
  <meta property="og:type" content="<?= e($og_type ?? 'website') ?>">
  <meta property="og:site_name" content="Unity Peak">
  <meta property="og:title" content="<?= e($page_title) ?>">
  <meta property="og:description" content="<?= e($page_desc) ?>">
  <meta property="og:url" content="<?= e($canonical_url) ?>">
  <meta property="og:image" content="<?= e($og_image) ?>">
  <meta property="og:image:alt" content="<?= e($og_image_alt) ?>">
  
  <!-- Twitter Card Data -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($page_title) ?>">
  <meta name="twitter:description" content="<?= e($page_desc) ?>">
  <meta name="twitter:image" content="<?= e($og_image) ?>">
  
  <!-- Unified Schema.org JSON-LD @graph (Organization, LocalBusiness, ProfessionalService, WebSite, WebPage, BreadcrumbList) -->
  <script type="application/ld+json">
  <?= $global_schema_json ?>
  </script>
  <?php if (!empty($schema_json)): ?>
  <script type="application/ld+json">
  <?= $schema_json ?>
  </script>
  <?php endif; ?>

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
  <link rel="apple-touch-icon" href="/images/logo.png">
  
  <!-- Preconnect & DNS Prefetch for Instant Resource Fetching -->
  <link rel="dns-prefetch" href="https://fonts.googleapis.com">
  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
  <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
  <link rel="dns-prefetch" href="https://code.jquery.com">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Manrope:wght@500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">

  <!-- Tailwind CSS Configuration -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            navy: '#0B1120',
            midnight: '#070B14',
            surface: '#0F172A',
            electric: '#2563EB',
            electricHover: '#1D4ED8',
            violet: '#7C3AED',
            accent: '#8B5CF6',
            soft: '#F8FAFC',
            ink: '#0F172A',
            muted: '#64748B'
          },
          fontFamily: {
            display: ['Sora', 'Manrope', 'sans-serif'],
            sans: ['Inter', 'sans-serif']
          }
        }
      }
    }
  </script>
  
  <style>
    html, body { overflow-x: hidden; }
    html { scroll-padding-top: 80px; }
    body {
      font-family: 'Inter', sans-serif;
      color: #0F172A;
      background: #FFFFFF;
      -webkit-font-smoothing: antialiased;
    }
    
    #servicesDropdownMenu {
      display: none;
      position: absolute;
      top: 60px;
      left: 50%;
      transform: translateX(-50%);
      width: 900px;
      max-width: calc(100vw - 24px);
      z-index: 99999;
      pointer-events: auto !important;
    }
    #servicesDropdownMenu::before {
      content: '';
      position: absolute;
      top: -24px;
      left: 0;
      right: 0;
      height: 24px;
      background: transparent;
      pointer-events: auto;
    }
    
    #servicesDropdownContainer:hover #servicesDropdownMenu,
    #servicesDropdownContainer.open #servicesDropdownMenu,
    #servicesDropdownMenu:hover {
      display: block !important;
    }
    
    /* Immediate dismissal upon link click */
    #servicesDropdownMenu.closed,
    #servicesDropdownContainer.closed #servicesDropdownMenu {
      display: none !important;
      opacity: 0 !important;
      visibility: hidden !important;
      pointer-events: none !important;
    }

    /* 100% Solid Opaque Midnight Card - Zero Bleed-Through */
    #servicesDropdownCard {
      background-color: #060B18 !important;
      background: #060B18 !important;
      border: 1px solid rgba(255, 255, 255, 0.14) !important;
      box-shadow: 0 35px 70px -15px rgba(0, 0, 0, 0.98), 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
      opacity: 1 !important;
    }
    
    /* Seamless Page Transition Styles */
    #main {
      transition: opacity 0.16s ease-in-out;
    }
    #main.pjax-loading {
      opacity: 0.35;
    }
    
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400;
      line-height: 1;
      vertical-align: middle;
    }
    
    /* Unity Peak High-End Button Styles */
    .btn-peak-primary {
      background: linear-gradient(135deg, #2563EB 0%, #7C3AED 100%);
      color: #FFFFFF;
      box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.45);
      transition: all .28s cubic-bezier(0.16, 1, 0.3, 1);
      position: relative;
      overflow: hidden;
    }
    .btn-peak-primary::after {
      content: '';
      position: absolute;
      top: -50%;
      left: -60%;
      width: 40%;
      height: 200%;
      background: linear-gradient(60deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.22) 50%, rgba(255,255,255,0) 100%);
      transform: rotate(25deg);
      animation: btn-shimmer 4s infinite;
      pointer-events: none;
    }
    .btn-peak-primary:hover {
      background: linear-gradient(135deg, #1D4ED8 0%, #6D28D9 100%);
      transform: translateY(-2px);
      box-shadow: 0 15px 30px -5px rgba(124, 58, 237, 0.55);
    }
    .btn-peak-secondary {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #FFFFFF;
      backdrop-filter: blur(12px);
      transition: all .25s ease;
    }
    .btn-peak-secondary:hover {
      background: rgba(255, 255, 255, 0.16);
      border-color: rgba(255, 255, 255, 0.35);
      transform: translateY(-2px);
    }
    
    /* Smooth Scroll Reveals */
    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity .8s cubic-bezier(0.16, 1, 0.3, 1), transform .8s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal.in {
      opacity: 1;
      transform: translateY(0);
    }
    .delay-100 { transition-delay: 100ms; }
    .delay-150 { transition-delay: 150ms; }
    .delay-200 { transition-delay: 200ms; }
    .delay-300 { transition-delay: 300ms; }
    .delay-400 { transition-delay: 400ms; }

    /* Custom Animation Keyframes */
    @keyframes btn-shimmer {
      0%, 100% { left: -60%; }
      35%, 55% { left: 140%; }
    }
    @keyframes float-slow {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }
    @keyframes float-reverse {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(8px); }
    }
    @keyframes pulse-glow {
      0%, 100% { opacity: 0.35; transform: scale(1); }
      50% { opacity: 0.65; transform: scale(1.05); }
    }
    @keyframes radar-ping {
      0% { transform: scale(0.95); opacity: 0.8; }
      100% { transform: scale(1.8); opacity: 0; }
    }
    @keyframes wave-bounce {
      0%, 100% { transform: scaleY(1); }
      50% { transform: scaleY(0.4); }
    }
    .animate-float { animation: float-slow 5s ease-in-out infinite; }
    .animate-float-reverse { animation: float-reverse 6s ease-in-out infinite; }
    .animate-pulse-glow { animation: pulse-glow 4s ease-in-out infinite; }
    .animate-radar { animation: radar-ping 2s cubic-bezier(0, 0, 0.2, 1) infinite; }
    .wave-bar {
      transform-origin: bottom;
      animation: wave-bounce 2.2s ease-in-out infinite;
    }
    .wave-bar:nth-child(2) { animation-delay: 0.25s; }
    .wave-bar:nth-child(3) { animation-delay: 0.5s; }
    .wave-bar:nth-child(4) { animation-delay: 0.15s; }
    .wave-bar:nth-child(5) { animation-delay: 0.65s; }
    .wave-bar:nth-child(6) { animation-delay: 0.35s; }
    .wave-bar:nth-child(7) { animation-delay: 0.75s; }
    .wave-bar:nth-child(8) { animation-delay: 0.3s; }
    .wave-bar:nth-child(9) { animation-delay: 0.55s; }

    :focus-visible {
      outline: 3px solid #2563EB;
      outline-offset: 2px;
    }
    .hide-sb { scrollbar-width: none; }
    .hide-sb::-webkit-scrollbar { display: none; }
    
    /* Header State Styling - Deep Midnight Navy Luxury */
    #hdr {
      background: rgba(7, 11, 20, 0.82);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      transition: background-color .3s ease, box-shadow .3s ease, border-color .3s ease;
    }
    #hdr.solid, #hdr.always-solid {
      background: rgba(7, 11, 20, 0.96);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.7);
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }
    #hdr.solid .hdr-brand-title, #hdr.always-solid .hdr-brand-title {
      color: #FFFFFF !important;
    }
    #hdr.solid .hdr-brand-tag, #hdr.always-solid .hdr-brand-tag {
      color: #94A3B8 !important;
    }

    .nl { color: #94A3B8; }
    .nl:hover { color: #FFFFFF; }
    .nl.act { color: #60A5FA; font-weight: 600; }
    #hdr.solid .nl, #hdr.always-solid .nl { color: #94A3B8; }
    #hdr.solid .nl:hover { color: #FFFFFF; }
    #hdr.solid .nl.act, #hdr.always-solid .nl.act { color: #60A5FA; font-weight: 600; }

    #menuBtn { color: #FFFFFF; }
    #hdr.solid #menuBtn, #hdr.always-solid #menuBtn { color: #FFFFFF; }
    
    .hero {
      background: radial-gradient(70rem 45rem at 85% -10%, rgba(37, 99, 235, 0.38), transparent 65%),
                  radial-gradient(50rem 35rem at -10% 110%, rgba(124, 58, 237, 0.25), transparent 60%),
                  #0B1120;
    }
    .grid-bg {
      background-image: linear-gradient(rgba(255, 255, 255, .04) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(255, 255, 255, .04) 1px, transparent 1px);
      background-size: 48px 48px;
      -webkit-mask-image: radial-gradient(ellipse at center, #000 35%, transparent 80%);
      mask-image: radial-gradient(ellipse at center, #000 35%, transparent 80%);
    }
    .glass {
      background: rgba(255, 255, 255, .06);
      border: 1px solid rgba(255, 255, 255, .12);
      backdrop-filter: blur(16px);
    }
    .mq { animation: mq 38s linear infinite; }
    @keyframes mq { to { transform: translateX(-50%); } }
    @keyframes fl { 50% { transform: translateY(-8px); } }
    .fl { animation: fl 6s ease-in-out infinite; }
    details summary { list-style: none; cursor: pointer; }
    details summary::-webkit-details-marker { display: none; }
    details[open] .chev { transform: rotate(180deg); }
    details[open] { box-shadow: 0 12px 30px rgba(37, 99, 235, .1); }

    .tall-img-wrap {
      overflow: hidden;
      position: relative;
    }
    .tall-img-wrap img {
      transition: transform 3.5s cubic-bezier(0.25, 1, 0.5, 1);
      transform: translateY(0);
    }
    .tall-img-wrap:hover img {
      transform: translateY(calc(-100% + 280px));
    }
    @media (prefers-reduced-motion: reduce) {
      * { animation: none !important; transition: none !important; }
      .reveal { opacity: 1; transform: none; }
    }
  </style>
</head>
<body>
  <!-- Vector SVG Defs for Reusable Unity Peak Mountain Mark -->
  <svg width="0" height="0" class="absolute" aria-hidden="true">
    <defs>
      <linearGradient id="upSymbolLeft" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" stop-color="#1E40AF"/>
        <stop offset="100%" stop-color="#3B82F6"/>
      </linearGradient>
      <linearGradient id="upSymbolRight" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" stop-color="#3B82F6"/>
        <stop offset="100%" stop-color="#8B5CF6"/>
      </linearGradient>
      <linearGradient id="upSymbolCrest" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" stop-color="#60A5FA"/>
        <stop offset="100%" stop-color="#C084FC"/>
      </linearGradient>
      <symbol id="unity-peak-mark" viewBox="0 0 48 48">
        <polygon points="6,39 24,29 42,39 36,42 24,34 12,42" fill="#3B82F6" opacity="0.3"/>
        <polygon points="24,6 6,38 24,28" fill="url(#upSymbolLeft)"/>
        <polygon points="24,6 42,38 24,28" fill="url(#upSymbolRight)"/>
        <polygon points="24,6 18,21 24,17 30,21" fill="url(#upSymbolCrest)"/>
        <line x1="24" y1="6" x2="24" y2="28" stroke="#93C5FD" stroke-width="1.2" opacity="0.9"/>
        <circle cx="24" cy="6" r="1.8" fill="#FFFFFF"/>
      </symbol>
    </defs>
  </svg>

  <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[100] focus:rounded focus:bg-white focus:p-3">Skip to content</a>

  <!-- Top Micro Progress Bar for Instant Seamless Navigation -->
  <div id="pjax-bar" style="position:fixed;top:0;left:0;height:3px;width:0%;background:linear-gradient(90deg,#2563EB,#8B5CF6,#38BDF8);z-index:99999;transition:width 0.25s ease,opacity 0.25s ease;pointer-events:none;box-shadow:0 0 12px rgba(37,99,235,0.85);"></div>

  <!-- Navigation Header -->
  <header id="hdr" class="fixed inset-x-0 top-0 z-50 <?= $is_solid_header ? 'always-solid' : '' ?>">
    <div class="mx-auto flex h-16 max-w-[1280px] items-center justify-between px-5 lg:px-8 relative">
      
      <!-- Logo Branding -->
      <a href="./" class="flex items-center gap-3 group select-none py-1" aria-label="Unity Peak Home">
        <!-- Glowing Mountain Peak Icon -->
        <div class="relative flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-[1.5px] shadow-md shadow-blue-500/25 transition-transform duration-300 group-hover:scale-105 flex-shrink-0">
          <div class="flex h-full w-full items-center justify-center rounded-[10px] bg-[#0B1120]">
            <svg class="h-5 w-5 sm:h-6 sm:w-6" viewBox="0 0 48 48" fill="none">
              <polygon points="6,39 24,29 42,39 36,42 24,34 12,42" fill="#3B82F6" opacity="0.3"/>
              <polygon points="24,6 6,38 24,28" fill="url(#upNavGradLeft)"/>
              <polygon points="24,6 42,38 24,28" fill="url(#upNavGradRight)"/>
              <polygon points="24,6 18,21 24,17 30,21" fill="url(#upNavGradCrest)"/>
              <line x1="24" y1="6" x2="24" y2="28" stroke="#93C5FD" stroke-width="1.2" opacity="0.9"/>
              <circle cx="24" cy="6" r="1.8" fill="#FFFFFF"/>
              <defs>
                <linearGradient id="upNavGradLeft" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#2563EB"/>
                  <stop offset="100%" stop-color="#3B82F6"/>
                </linearGradient>
                <linearGradient id="upNavGradRight" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#3B82F6"/>
                  <stop offset="100%" stop-color="#8B5CF6"/>
                </linearGradient>
                <linearGradient id="upNavGradCrest" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#60A5FA"/>
                  <stop offset="100%" stop-color="#C084FC"/>
                </linearGradient>
              </defs>
            </svg>
          </div>
        </div>

        <!-- Typography -->
        <div class="flex flex-col">
          <div class="flex items-center gap-1 font-display text-base sm:text-lg font-extrabold tracking-tight leading-none">
            <span class="hdr-brand-title text-white transition-colors duration-300">UNITY</span>
            <span class="bg-gradient-to-r from-sky-400 via-blue-400 to-indigo-300 bg-clip-text text-transparent">PEAK</span>
          </div>
          <span class="hdr-brand-tag mt-0.5 text-[7.5px] sm:text-[8.5px] font-bold uppercase tracking-[0.24em] text-slate-400 transition-colors duration-300 leading-none">Digital &bull; UK</span>
        </div>
      </a>

      <!-- Desktop Navigation Menu -->
      <nav class="hidden items-center gap-6 xl:gap-8 lg:flex h-full" aria-label="Main Navigation">
        <a href="./" class="nl text-sm font-medium transition-colors <?= ($current_page === 'home' || $current_page === 'index') ? 'act' : '' ?>">Home</a>
        
        <!-- Services Mega Dropdown -->
        <div class="group static flex items-center h-full cursor-pointer" id="servicesDropdownContainer">
          <button type="button" id="servicesDropdownBtn" class="nl text-sm font-medium transition-colors inline-flex items-center gap-1.5 <?= (strpos($current_page, 'service') !== false) ? 'act' : '' ?>" aria-haspopup="true" aria-expanded="false">
            <span>Services</span>
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
            </svg>
          </button>

          <!-- Dropdown Card (100% Solid Opaque Midnight Background) -->
          <div id="servicesDropdownMenu" class="pt-2">
            <div id="servicesDropdownCard" class="rounded-2xl p-6 text-left">
              <div class="grid grid-cols-2 gap-6">
                
                <!-- Column 1: Software & Cloud Squads (Dynamic from DB) -->
                <div>
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-white/10">
                    <span class="h-2 w-2 rounded-full bg-blue-500 animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-sky-400">Software &amp; Cloud Squads</span>
                  </div>
                  <ul class="space-y-1 text-xs">
                    <?php foreach ($col1_services as $s): ?>
                      <li>
                        <a href="<?= urlencode($s['slug']) ?>" class="group/item flex items-start gap-2.5 rounded-xl p-2 transition hover:bg-white/5 border border-transparent hover:border-white/10">
                          <div class="grid h-8 w-8 place-items-center rounded-lg bg-blue-500/15 text-sky-400 shrink-0 mt-0.5">
                            <?= render_service_icon($s['slug'], 'h-4 w-4') ?>
                          </div>
                          <div class="min-w-0">
                            <div class="font-semibold text-white text-sm group-hover/item:text-sky-300 truncate"><?= e($s['title']) ?></div>
                            <div class="text-[11px] text-slate-300 leading-tight line-clamp-1"><?= e($s['short_desc']) ?></div>
                          </div>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>

                <!-- Column 2: Authority SEO & Growth (Dynamic from DB) -->
                <div>
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-white/10">
                    <span class="h-2 w-2 rounded-full bg-violet-500 animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-violet-400">Authority SEO &amp; Growth</span>
                  </div>
                  <ul class="space-y-1 text-xs">
                    <?php foreach ($col2_services as $s): ?>
                      <?php 
                        $item_title = ($s['slug'] === 'curated-links-guest-posts-seo') ? 'Curated Links & Guest Posts' : $s['title'];
                        $item_desc = ($s['slug'] === 'curated-links-guest-posts-seo') ? 'In-content link edits, high DA guest posts & visual links' : $s['short_desc'];
                      ?>
                      <li>
                        <a href="<?= urlencode($s['slug']) ?>" class="group/item flex items-start gap-2.5 rounded-xl p-2 transition hover:bg-white/5 border border-transparent hover:border-white/10">
                          <div class="grid h-8 w-8 place-items-center rounded-lg bg-blue-500/15 text-sky-400 shrink-0 mt-0.5 group-hover/item:bg-blue-500/25 group-hover/item:text-sky-300">
                            <?= render_service_icon($s['slug'], 'h-4 w-4') ?>
                          </div>
                          <div class="min-w-0">
                            <div class="font-semibold text-white text-sm group-hover/item:text-sky-300 truncate"><?= e($item_title) ?></div>
                            <div class="text-[11px] text-slate-300 leading-tight line-clamp-1"><?= e($item_desc) ?></div>
                          </div>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>

              </div>

              <!-- Mega Menu Bottom Bar -->
              <div class="mt-4 pt-3.5 border-t border-slate-800 flex items-center justify-between text-xs">
                <span class="text-slate-300">All services engineered to British standards &bull; Guaranteed on-time delivery &bull; 100% IP ownership</span>
                <a href="services" class="text-sky-400 font-semibold hover:text-white inline-flex items-center gap-1 transition-colors">
                  <span>Explore All 14 Services</span>
                  <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
              </div>
            </div>
          </div>
        </div>

        <a href="portfolio" class="nl text-sm font-medium transition-colors <?= (strpos($current_page, 'portfolio') !== false || strpos($current_page, 'case-study') !== false) ? 'act' : '' ?>">Our Work</a>
        <a href="team" class="nl text-sm font-medium transition-colors <?= (strpos($current_page, 'team') !== false) ? 'act' : '' ?>">Team</a>
        <a href="about" class="nl text-sm font-medium transition-colors <?= $current_page === 'about' ? 'act' : '' ?>">About</a>
        <a href="blog" class="nl text-sm font-medium transition-colors <?= (strpos($current_page, 'blog') !== false) ? 'act' : '' ?>">Blog</a>
        <a href="contact" class="nl text-sm font-medium transition-colors <?= $current_page === 'contact' ? 'act' : '' ?>">Contact</a>
      </nav>

      <!-- Action Button, Sign In & Mobile Toggle -->
      <div class="flex items-center gap-3 sm:gap-4">
        <a href="login" class="hidden sm:inline-flex text-xs font-semibold text-slate-300 hover:text-white transition-colors">Sign In</a>
        <a href="start-project" class="btn-peak-primary hidden rounded-xl px-4 sm:px-5 py-2 text-xs sm:text-sm font-semibold sm:inline-flex items-center gap-1.5 shadow-sm">
          <span>Start a project</span>
          <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <button id="menuBtn" aria-label="Toggle navigation menu" aria-expanded="false" class="rounded-lg p-2 lg:hidden transition hover:bg-white/10 text-white">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
      </div>
    </div>

    <!-- Mobile Drawer Menu (Luxury Dark Theme) -->
    <div id="mobileMenu" class="hidden border-t border-slate-800 bg-[#070B14]/98 backdrop-blur-2xl px-6 py-5 shadow-2xl lg:hidden text-left max-h-[85vh] overflow-y-auto">
      <nav class="space-y-1">
        <a href="./" class="block rounded-lg px-3 py-2 text-slate-300 font-medium hover:bg-white/5 <?= ($current_page === 'home' || $current_page === 'index') ? 'text-sky-400 font-semibold bg-white/5' : '' ?>">Home</a>
        
        <!-- Mobile Services Collapsible -->
        <details class="group/mob">
          <summary class="flex items-center justify-between rounded-lg px-3 py-2 text-slate-300 font-medium hover:bg-white/5 cursor-pointer">
            <span>Services (14 Disciplines)</span>
            <svg class="h-4 w-4 transition-transform group-open/mob:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
          </summary>
          <div class="pl-4 pr-2 py-2 space-y-1 text-xs border-l-2 border-slate-800 ml-3 mt-1">
            <span class="block text-[10px] font-bold uppercase tracking-wider text-sky-400 pt-1 pb-0.5">Software &amp; Cloud Squads</span>
            <?php foreach ($col1_services as $s): ?>
              <a href="<?= urlencode($s['slug']) ?>" class="block py-1 text-slate-300 hover:text-white"><?= e($s['title']) ?></a>
            <?php endforeach; ?>

            <span class="block text-[10px] font-bold uppercase tracking-wider text-violet-400 pt-2 pb-0.5">Authority SEO &amp; Growth</span>
            <?php foreach ($col2_services as $s): ?>
              <?php $mob_title = ($s['slug'] === 'curated-links-guest-posts-seo') ? 'Curated Links & Guest Posts' : $s['title']; ?>
              <a href="<?= urlencode($s['slug']) ?>" class="block py-1 text-slate-300 hover:text-white"><?= e($mob_title) ?></a>
            <?php endforeach; ?>

            <a href="services" class="block pt-2 pb-1 text-sky-400 font-bold hover:underline">Explore All 14 Services &rarr;</a>
          </div>
        </details>

        <a href="portfolio" class="block rounded-lg px-3 py-2 text-slate-300 font-medium hover:bg-white/5 <?= (strpos($current_page, 'portfolio') !== false || strpos($current_page, 'case-study') !== false) ? 'text-sky-400 font-semibold bg-white/5' : '' ?>">Our Work &amp; Case Studies</a>
        <a href="team" class="block rounded-lg px-3 py-2 text-slate-300 font-medium hover:bg-white/5 <?= (strpos($current_page, 'team') !== false) ? 'text-sky-400 font-semibold bg-white/5' : '' ?>">Team</a>
        <a href="about" class="block rounded-lg px-3 py-2 text-slate-300 font-medium hover:bg-white/5 <?= $current_page === 'about' ? 'text-sky-400 font-semibold bg-white/5' : '' ?>">About Unity Peak</a>
        <a href="blog" class="block rounded-lg px-3 py-2 text-slate-300 font-medium hover:bg-white/5 <?= (strpos($current_page, 'blog') !== false) ? 'text-sky-400 font-semibold bg-white/5' : '' ?>">Blog &amp; Insights</a>
        <a href="contact" class="block rounded-lg px-3 py-2 text-slate-300 font-medium hover:bg-white/5 <?= $current_page === 'contact' ? 'text-sky-400 font-semibold bg-white/5' : '' ?>">Contact Us</a>
        <a href="login" class="block rounded-lg px-3 py-2 text-slate-300 font-medium hover:bg-white/5">Client Sign In</a>
      </nav>
      <div class="mt-4 pt-4 border-t border-slate-800/80 flex flex-col gap-2">
        <a href="start-project" class="btn-peak-primary block rounded-xl px-5 py-2.5 text-center text-sm font-semibold">Start a project</a>
        <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 rounded-xl bg-[#25D366] text-white px-5 py-2.5 text-center text-sm font-semibold hover:bg-[#20ba59] transition">
          <svg class="h-4 w-4 fill-white" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
          <span>Chat on WhatsApp</span>
        </a>
      </div>
    </div>
  </header>
  <main id="main">
