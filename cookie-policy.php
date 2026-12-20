<?php
/**
 * UNITY PEAK - Cookie Policy
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Cookie Policy | UNITY PEAK";
$page_desc  = "Information on how Unity Peak utilizes cookies and local storage tokens for security, performance, and user preference tracking.";
$is_solid_header = false;

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-20 lg:pt-36">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-[1280px] px-5 text-center lg:px-8">
    <span class="glass inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300">
      <span class="h-2 w-2 rounded-full bg-electric animate-pulse"></span>
      Transparency &amp; Privacy
    </span>
    <h1 class="mt-6 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">
      Cookie Policy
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
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">1. What Are Cookies?</h2>
        <p>Cookies are small text files placed on your device by your browser when you visit websites. They facilitate seamless navigation, preserve cryptographic session security, and retain user preferences across visits.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">2. Categories of Cookies We Use</h2>
        <ul class="list-disc pl-5 mt-3 space-y-2 text-slate-600">
          <li><strong>Strictly Essential Cookies:</strong> Critical for CSRF verification, secure user authentication, form security, and maintaining intake session integrity. Without these, the site cannot function securely.</li>
          <li><strong>Functional &amp; Preference Tokens:</strong> Storage items that remember cookie banner acknowledgement, theme states, and layout preferences.</li>
          <li><strong>Performance &amp; Analytics:</strong> Aggregated, non-identifying telemetry tracking page response speeds, network errors, and navigation flows to enhance site usability.</li>
        </ul>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">3. Managing and Disabling Cookies</h2>
        <p>You can adjust cookie settings through your browser preferences. Please note that disabling essential cookies may impair form submissions, CSRF verification, and authenticated dashboard access.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">4. Policy Updates</h2>
        <p>We may update this Cookie Policy periodically to reflect technological adjustments or regulatory standards. Revisions take effect immediately upon posting to this page.</p>
      </div>

      <!-- Legal Contact Card -->
      <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-6 sm:p-8">
        <h3 class="font-display text-lg font-bold text-slate-900 mb-2">Cookie Privacy Inquiries</h3>
        <p class="text-sm text-slate-600 mb-4">If you have any questions regarding our use of cookies:</p>
        <div class="space-y-1.5 text-sm font-medium text-slate-800">
          <p class="font-bold text-slate-900">Unity Peak &bull; Data Governance Office</p>
          <p>137 Cricklade Road, Swindon, SN2 1AD, United Kingdom</p>
          <p>Email: <a href="mailto:hello@unity-peak.com" class="text-electric font-semibold hover:underline">hello@unity-peak.com</a></p>
          <p>Phone / WhatsApp: <a href="tel:+447399049848" class="text-electric font-semibold hover:underline">+44 7399 049848</a></p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
