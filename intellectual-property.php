<?php
/**
 * UNITY PEAK - Intellectual Property Policy
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Intellectual Property Policy | UNITY PEAK";
$page_desc  = "Learn about client ownership of code, design files, trademarks, and third-party open-source components at Unity Peak.";
$is_solid_header = false;

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-20 lg:pt-36">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-[1280px] px-5 text-center lg:px-8">
    <span class="glass inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300">
      <span class="h-2 w-2 rounded-full bg-electric animate-pulse"></span>
      Ownership &amp; Rights
    </span>
    <h1 class="mt-6 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">
      Intellectual Property Policy
    </h1>
    <p class="mx-auto mt-4 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Effective Date: 2026 &bull; United Kingdom &amp; Global Operations
    </p>
  </div>
</section>

<!-- Content Section -->
<section class="bg-white py-16 lg:py-24">
  <div class="mx-auto max-w-[900px] px-5 lg:px-8">
    <div class="space-y-10 text-slate-700 leading-relaxed text-sm sm:text-base">

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">1. Client Ownership of Custom Deliverables</h2>
        <p>Unity Peak adheres to a complete work-for-hire model for bespoke client work. Upon final payment settlement of project invoices, all custom written source code, tailored database schemas, graphic designs, vectors, Figma master files, and brand assets become the exclusive intellectual property of the client.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">2. Open-Source &amp; Third-Party Libraries</h2>
        <p>Deliverables may incorporate open-source libraries, frameworks, or PHP utilities (such as Font Awesome, Google Fonts, and modern CSS frameworks). These components remain licensed under their respective MIT, Apache, BSD, or GPL licences and do not constrain client ownership of bespoke business logic.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">3. Pre-Existing Frameworks &amp; Tooling</h2>
        <p>Unity Peak retains ownership of its internal boilerplates, developer scaffolds, and core utility modules. The client is granted a perpetual, worldwide, irrevocable, royalty-free licence to run, adapt, and host such code as part of the delivered application.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">4. Portfolio &amp; Case Study Display Rights</h2>
        <p>Unless an explicit Non-Disclosure Agreement (NDA) is executed prior to engagement, Unity Peak reserves the right to showcase screenshots, live previews, and high-level architectural case studies within our marketing portfolio.</p>
      </div>

      <!-- Legal Contact Card -->
      <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-6 sm:p-8">
        <h3 class="font-display text-lg font-bold text-slate-900 mb-2">Intellectual Property Governance</h3>
        <p class="text-sm text-slate-600 mb-4">For inquiries regarding IP assignments, NDAs, or custom licensing:</p>
        <div class="space-y-1.5 text-sm font-medium text-slate-800">
          <p class="font-bold text-slate-900">Unity Peak &bull; Legal Affairs</p>
          <p>137 Cricklade Road, Swindon, SN2 1AD, United Kingdom</p>
          <p>Email: <a href="mailto:hello@unity-peak.com" class="text-electric font-semibold hover:underline">hello@unity-peak.com</a></p>
          <p>Phone / WhatsApp: <a href="tel:+447399049848" class="text-electric font-semibold hover:underline">+44 7399 049848</a></p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
