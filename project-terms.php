<?php
/**
 * UNITY PEAK - Project Terms and Conditions
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Project Terms & Conditions | UNITY PEAK";
$page_desc  = "Detailed contractual terms covering project intake, requirements freeze, milestone sign-offs, and warranty support windows.";
$is_solid_header = false;

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-20 lg:pt-36">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-[1280px] px-5 text-center lg:px-8">
    <span class="glass inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300">
      <span class="h-2 w-2 rounded-full bg-electric animate-pulse"></span>
      Contractual Governance
    </span>
    <h1 class="mt-6 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">
      Project Terms &amp; Conditions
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
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">1. Scope of Work (SOW) &amp; Requirements Baseline</h2>
        <p>All project development commences with a mutually agreed Scope of Work (SOW) based on your project intake submission. Any functional enhancements requested after scope baseline sign-off are handled via transparent change requests and quoted accordingly.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">2. Milestone Review &amp; Acceptance Window</h2>
        <p>Upon notification of milestone sprint completion, clients have five (5) business days to review deliverables and provide consolidated feedback. In the absence of feedback or revision requests within this window, the milestone is marked accepted to ensure momentum is sustained.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">3. 30-Day Post-Launch Warranty Support</h2>
        <p>Every bespoke digital solution developed by Unity Peak comes with thirty (30) calendar days of complimentary post-launch technical warranty. This guarantees prompt remediation of any defects or discrepancies between the approved SOW and live operation.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">4. Hosting, Infrastructure &amp; Third-Party Services</h2>
        <p>Unless managed under an ongoing Unity Peak cloud care retainer, domain registrations, dedicated hosting subscriptions, and third-party API accounts (e.g. Stripe, AWS, Twilio) remain registered directly in the client's name.</p>
      </div>

      <!-- Legal Contact Card -->
      <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-6 sm:p-8">
        <h3 class="font-display text-lg font-bold text-slate-900 mb-2">Project Governance Inquiries</h3>
        <p class="text-sm text-slate-600 mb-4">Reach out to our project management team in Swindon:</p>
        <div class="space-y-1.5 text-sm font-medium text-slate-800">
          <p class="font-bold text-slate-900">Unity Peak &bull; Project Office</p>
          <p>137 Cricklade Road, Swindon, SN2 1AD, United Kingdom</p>
          <p>Email: <a href="mailto:hello@unity-peak.com" class="text-electric font-semibold hover:underline">hello@unity-peak.com</a></p>
          <p>Phone / WhatsApp: <a href="tel:+447399049848" class="text-electric font-semibold hover:underline">+44 7399 049848</a></p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
