<?php
/**
 * UNITY PEAK - Maintenance Mode Page
 * UK-Based Digital Services & Technology Agency
 */
http_response_code(503);
header('Retry-After: 3600');
require_once __DIR__ . '/include/functions.php';

$page_title = "Scheduled Maintenance | Unity Peak";
$page_desc  = "Unity Peak digital platforms are currently undergoing scheduled maintenance.";
$page_robots = "noindex, nofollow";
$is_solid_header = false;

$wa_url = "https://wa.me/447399049848?text=" . urlencode("Hello Unity Peak, I would like to reach support during scheduled maintenance.");

include __DIR__ . '/include/header.php';
?>

<section class="hero relative overflow-hidden pb-28 pt-36 text-white min-h-[70vh] flex items-center">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-[800px] px-5 text-center">
    <div class="mx-auto mb-6 grid h-20 w-20 place-items-center rounded-3xl bg-blue-500/20 text-sky-400">
      <svg class="h-12 w-12 animate-spin text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
    </div>
    <h1 class="font-display text-3xl font-extrabold tracking-tight sm:text-5xl">Scheduled System Maintenance</h1>
    <p class="mx-auto mt-4 max-w-lg text-base text-slate-300">
      We are currently deploying system performance updates. Service will resume shortly. For immediate project inquiries, please reach out on WhatsApp.
    </p>
    <div class="mt-8 flex justify-center gap-4">
      <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-[#25D366] px-7 py-3.5 font-semibold text-white shadow-lg transition hover:bg-[#20ba59]">
        <svg class="h-5 w-5 fill-white" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
        <span>WhatsApp Direct Support</span>
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
