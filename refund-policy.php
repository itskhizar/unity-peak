<?php
/**
 * UNITY PEAK - Refund and Cancellation Policy
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Refund & Cancellation Policy | UNITY PEAK";
$page_desc  = "Clear and fair commercial terms regarding deposits, milestone sign-offs, cancellations, and refund eligibility for digital services.";
$is_solid_header = false;

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-20 lg:pt-36">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-[1280px] px-5 text-center lg:px-8">
    <span class="glass inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300">
      <span class="h-2 w-2 rounded-full bg-electric animate-pulse"></span>
      Commercial Standards
    </span>
    <h1 class="mt-6 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">
      Refund &amp; Cancellation Policy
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
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">1. Milestone-Based Billing Model</h2>
        <p>Because Unity Peak delivers bespoke digital solutions, engineering, and creative design tailored specifically to each business's requirements, work is structured around transparent milestone stages (e.g. Discovery &amp; Architecture, UI/UX Prototyping, Core Development, QA &amp; Testing, Deployment &amp; Handover).</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">2. Kickoff Deposit &amp; Discovery Phase</h2>
        <p>Initial project commencement deposits cover technical scoping, system architecture planning, wireframing, and team capacity reservation. Kickoff deposits become non-refundable once the discovery sprint has commenced and initial research or design assets have been presented.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">3. Milestone Sign-Off &amp; Approvals</h2>
        <p>Once a project milestone has been demonstrated, reviewed, and formally signed off or approved by the client, funds allocated to that sprint are deemed earned and non-refundable.</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">4. Project Cancellation</h2>
        <p>Either party may terminate a project agreement upon 14 days written notice. In the event of project cancellation:</p>
        <ul class="list-disc pl-5 mt-3 space-y-2 text-slate-600">
          <li>The client is billed only for work completed up to the official termination date.</li>
          <li>Any unspent milestone funds held in advance will be refunded within 14 business days via original payment method.</li>
          <li>All completed design files and repository code for paid milestones will be handed over to the client.</li>
        </ul>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <h2 class="font-display text-xl font-bold text-slate-900 mb-3">5. Retainers &amp; Support Agreements</h2>
        <p>Monthly support, cloud maintenance, or dedicated digital retainers may be cancelled at any time prior to the next billing cycle by giving 14 days written notice.</p>
      </div>

      <!-- Legal Contact Card -->
      <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-6 sm:p-8">
        <h3 class="font-display text-lg font-bold text-slate-900 mb-2">Commercial &amp; Billing Inquiries</h3>
        <p class="text-sm text-slate-600 mb-4">For questions regarding invoices, milestone disbursements, or account balances:</p>
        <div class="space-y-1.5 text-sm font-medium text-slate-800">
          <p class="font-bold text-slate-900">Unity Peak &bull; Finance Operations</p>
          <p>137 Cricklade Road, Swindon, SN2 1AD, United Kingdom</p>
          <p>Email: <a href="mailto:hello@unity-peak.com" class="text-electric font-semibold hover:underline">hello@unity-peak.com</a></p>
          <p>Phone / WhatsApp: <a href="tel:+447399049848" class="text-electric font-semibold hover:underline">+44 7399 049848</a></p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
