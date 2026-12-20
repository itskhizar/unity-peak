<?php
/**
 * UNITY PEAK - Acceptable Use Policy
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Acceptable Use Policy | UNITY PEAK";
$page_desc  = "Standards of acceptable conduct when accessing Unity Peak digital infrastructure, intake portals, and client systems.";
$is_solid_header = false;

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-20 lg:pt-36">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-[1280px] px-5 text-center lg:px-8">
    <span class="glass inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300">
      <span class="h-2 w-2 rounded-full bg-electric animate-pulse"></span>
      Infrastructure Security
    </span>
    <h1 class="mt-6 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">
      Acceptable Use Policy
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
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">1. Permitted Usage</h2>
        <p>Users may access the Unity Peak website (unity-peak.com) and interactive project intake portals solely for legitimate enquiries, contracting professional digital services, reviewing agency case studies, and engaging in collaborative commercial discussions.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">2. Prohibited Conduct</h2>
        <p>Users and automated systems are strictly prohibited from:</p>
        <ul class="list-disc pl-5 mt-3 space-y-2 text-slate-600">
          <li>Attempting SQL injections, cross-site scripting (XSS), or unauthorised automated vulnerability scanning.</li>
          <li>Uploading malicious or executable files (.php, .exe, .sh, .bat, etc.) disguised as project briefs or attachments.</li>
          <li>Executing automated credential stuffing or brute-forcing authentication endpoints.</li>
          <li>Scraping proprietary design assets, case studies, or portfolio code for unauthorised commercial redistribution.</li>
        </ul>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">3. Enforcement &amp; UK Legal Compliance</h2>
        <p>Violations of this Acceptable Use Policy will result in immediate network IP blacklisting and, where malicious or criminal intent is identified, formal reporting to law enforcement authorities under the UK Computer Misuse Act 1990 and applicable international cybercrime conventions.</p>
      </div>

      <!-- Legal Contact Card -->
      <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-6 sm:p-8">
        <h3 class="font-display text-lg font-bold text-slate-900 mb-2">Security &amp; Abuse Reporting</h3>
        <p class="text-sm text-slate-600 mb-4">To report security vulnerabilities or service misuse:</p>
        <div class="space-y-1.5 text-sm font-medium text-slate-800">
          <p class="font-bold text-slate-900">Unity Peak &bull; Cyber Security Office</p>
          <p>137 Cricklade Road, Swindon, SN2 1AD, United Kingdom</p>
          <p>Email: <a href="mailto:hello@unity-peak.com" class="text-electric font-semibold hover:underline">hello@unity-peak.com</a></p>
          <p>Phone / WhatsApp: <a href="tel:+447399049848" class="text-electric font-semibold hover:underline">+44 7399 049848</a></p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
