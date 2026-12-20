<?php
/**
 * UNITY PEAK - Accessibility Statement
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Accessibility Statement | UNITY PEAK";
$page_desc  = "Unity Peak's commitment to web accessibility (WCAG 2.1 AA) and inclusive digital experiences for all users.";
$is_solid_header = false;

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-20 lg:pt-36">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-[1280px] px-5 text-center lg:px-8">
    <span class="glass inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300">
      <span class="h-2 w-2 rounded-full bg-electric animate-pulse"></span>
      Inclusive Standards
    </span>
    <h1 class="mt-6 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">
      Accessibility Statement
    </h1>
    <p class="mx-auto mt-4 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Last Reviewed: 2026 &bull; Committed to WCAG 2.1 AA Conformance
    </p>
  </div>
</section>

<!-- Content Section -->
<section class="bg-white py-16 lg:py-24">
  <div class="mx-auto max-w-[900px] px-5 lg:px-8">
    <div class="space-y-10 text-slate-700 leading-relaxed text-sm sm:text-base">

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">1. Our Commitment to Digital Accessibility</h2>
        <p>Unity Peak is committed to ensuring that its web platform, intake portals, and client tools are accessible to everyone, including individuals relying on screen readers, keyboard navigation, voice commands, and personalized contrast configurations.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">2. Standards &amp; Conformance</h2>
        <p>We build in accordance with the World Wide Web Consortium (W3C) Web Content Accessibility Guidelines (WCAG) 2.1 Level AA standards. Key accessibility measures across our site include:</p>
        <ul class="list-disc pl-5 mt-3 space-y-2 text-slate-600">
          <li>Semantic HTML5 landmarks and accessible navigational headings.</li>
          <li>Contrast ratios exceeding WCAG AA minimum thresholds across all primary text elements.</li>
          <li>Accessible intake forms with clear programmatic labels, descriptive error states, and keyboard focus rings.</li>
          <li>Full support for system <code>prefers-reduced-motion</code> directives.</li>
        </ul>
      </div>

      <!-- Legal Contact Card -->
      <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-6 sm:p-8">
        <h3 class="font-display text-lg font-bold text-slate-900 mb-2">Feedback &amp; Accessibility Assistance</h3>
        <p class="text-sm text-slate-600 mb-4">If you encounter any accessibility barrier on our website, please let us know:</p>
        <div class="space-y-1.5 text-sm font-medium text-slate-800">
          <p class="font-bold text-slate-900">Unity Peak &bull; Accessibility Office</p>
          <p>137 Cricklade Road, Swindon, SN2 1AD, United Kingdom</p>
          <p>Email: <a href="mailto:hello@unity-peak.com" class="text-electric font-semibold hover:underline">hello@unity-peak.com</a></p>
          <p>Phone / WhatsApp: <a href="tel:+447399049848" class="text-electric font-semibold hover:underline">+44 7399 049848</a></p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
