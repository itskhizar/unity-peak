<?php
/**
 * UNITY PEAK - 404 Page Not Found
 * UK-Based Digital Services & Technology Agency
 */
http_response_code(404);
require_once __DIR__ . '/include/functions.php';

$page_title = "404 - Page Not Found | Unity Peak";
$page_desc  = "The requested page could not be located on the Unity Peak server.";
$page_robots = "noindex, nofollow";
$is_solid_header = false;

include __DIR__ . '/include/header.php';
?>

<section class="hero relative overflow-hidden pb-28 pt-36 text-white min-h-[70vh] flex items-center">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-[800px] px-5 text-center">
    <p class="font-display text-8xl font-extrabold text-sky-400">404</p>
    <h1 class="mt-4 font-display text-3xl font-extrabold tracking-tight sm:text-5xl">Page Not Found</h1>
    <p class="mx-auto mt-4 max-w-lg text-base text-slate-300">
      The page or resource you are looking for may have moved, been renamed, or does not exist.
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-4">
      <a href="./" class="btn-peak-primary inline-flex items-center gap-2 rounded-xl px-7 py-3.5 font-semibold text-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span>Return to Home</span>
      </a>
      <a href="services" class="btn-peak-secondary inline-flex items-center gap-2 rounded-xl px-7 py-3.5 font-semibold text-sm">
        <span>Explore Services</span>
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
