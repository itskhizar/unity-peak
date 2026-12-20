<?php
/**
 * UNITY PEAK - Global Footer Component
 * Contact Details: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 * Phone / WhatsApp: +44 7399 049848
 */
require_once __DIR__ . '/functions.php';

$contact_phone = get_setting('contact_phone', '+44 7399 049848');
$contact_whatsapp = get_setting('contact_whatsapp', '+44 7399 049848');
$contact_email = get_setting('contact_email', 'hello@unity-peak.com');
$clean_whatsapp = preg_replace('/[^0-9]/', '', $contact_whatsapp);
$current_year = date('Y');
$wa_url = "https://wa.me/447399049848?text=" . urlencode("Hello Unity Peak, I would like to discuss a project. Please let me know how we can get started.");

// Fetch top services for footer links
try {
    $db = get_db();
    $footer_services = $db->query("SELECT title, slug FROM services WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
} catch (Exception $e) {
    $footer_services = [];
}
?>
  </main>

  <!-- Global Footer -->
  <footer class="bg-navy text-slate-300 relative border-t border-slate-800/80">
    <!-- Top Gradient Accent Line -->
    <div class="h-1 bg-gradient-to-r from-electric via-violet to-sky-400"></div>

    <div class="mx-auto grid max-w-[1280px] gap-12 px-5 py-16 sm:grid-cols-2 lg:grid-cols-12 lg:px-8">
      
      <!-- Brand & Mission Column -->
      <div class="lg:col-span-4">
        <a href="./" class="inline-flex items-center gap-3 group select-none" aria-label="Unity Peak Home">
          <div class="relative flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-[1.5px] shadow-md shadow-blue-500/25">
            <div class="flex h-full w-full items-center justify-center rounded-[10px] bg-[#0B1120]">
              <svg class="h-7 w-7" viewBox="0 0 48 48" fill="none">
                <polygon points="6,39 24,29 42,39 36,42 24,34 12,42" fill="#3B82F6" opacity="0.3"/>
                <polygon points="24,6 6,38 24,28" fill="url(#upFtrGradLeft)"/>
                <polygon points="24,6 42,38 24,28" fill="url(#upFtrGradRight)"/>
                <polygon points="24,6 18,21 24,17 30,21" fill="url(#upFtrGradCrest)"/>
                <line x1="24" y1="6" x2="24" y2="28" stroke="#93C5FD" stroke-width="1.2" opacity="0.9"/>
                <circle cx="24" cy="6" r="1.8" fill="#FFFFFF"/>
                <defs>
                  <linearGradient id="upFtrGradLeft" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#2563EB"/>
                    <stop offset="100%" stop-color="#3B82F6"/>
                  </linearGradient>
                  <linearGradient id="upFtrGradRight" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#3B82F6"/>
                    <stop offset="100%" stop-color="#8B5CF6"/>
                  </linearGradient>
                  <linearGradient id="upFtrGradCrest" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#60A5FA"/>
                    <stop offset="100%" stop-color="#C084FC"/>
                  </linearGradient>
                </defs>
              </svg>
            </div>
          </div>
          <div class="flex flex-col">
            <div class="flex items-center gap-1 font-display text-xl font-extrabold tracking-tight leading-none">
              <span class="text-white">UNITY</span>
              <span class="bg-gradient-to-r from-sky-400 via-blue-400 to-indigo-300 bg-clip-text text-transparent">PEAK</span>
            </div>
            <span class="mt-1 text-[8.5px] font-bold uppercase tracking-[0.24em] text-slate-400 leading-none">Digital &bull; UK</span>
          </div>
        </a>
        <p class="mt-5 text-sm font-semibold text-white">Turning Bold Ideas Into Powerful Digital Experiences.</p>
        <p class="mt-2.5 text-sm leading-6 text-slate-400">
          Unity Peak is a UK-based digital technology partner and software engineering studio partnering with ambitious enterprises and startups worldwide to deliver bespoke software, exceptional design, and measurable growth.
        </p>

        <!-- Newsletter Subscription -->
        <form id="newsletterForm" action="newsletter-subscribe.php" method="post" class="mt-6 flex gap-2">
          <?= csrf_field() ?>
          <input type="email" name="email" required placeholder="Enter your work email" aria-label="Email for newsletter" class="min-w-0 flex-1 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-electric focus:ring-1 focus:ring-electric focus:outline-none transition">
          <button type="submit" class="btn-peak-primary rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-none hover:shadow-md transition">Subscribe</button>
        </form>
        <div id="newsletterMsg" class="mt-2 text-xs hidden"></div>

        <!-- Social Media Links -->
        <div class="mt-6 flex gap-2.5">
          <a href="<?= e(get_setting('social_linkedin', 'https://linkedin.com/company/unitypeak')) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="grid h-9 w-9 place-items-center rounded-xl bg-white/5 border border-white/10 text-xs font-bold text-slate-300 transition hover:bg-electric hover:text-white hover:border-transparent">in</a>
          <a href="<?= e(get_setting('social_facebook', 'https://facebook.com/unitypeak')) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="grid h-9 w-9 place-items-center rounded-xl bg-white/5 border border-white/10 text-xs font-bold text-slate-300 transition hover:bg-electric hover:text-white hover:border-transparent">f</a>
          <a href="<?= e(get_setting('social_instagram', 'https://instagram.com/unitypeak')) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="grid h-9 w-9 place-items-center rounded-xl bg-white/5 border border-white/10 text-xs font-bold text-slate-300 transition hover:bg-violet hover:text-white hover:border-transparent">ig</a>
          <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="grid h-9 w-9 place-items-center rounded-xl bg-white/5 border border-white/10 text-xs font-bold text-slate-300 transition hover:bg-[#25D366] hover:text-white hover:border-transparent">wa</a>
        </div>
      </div>

      <!-- Services Navigation -->
      <div class="lg:col-span-3">
        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-200">Our Services</h3>
        <ul class="mt-5 space-y-2.5 text-sm">
          <?php if (!empty($footer_services)): ?>
            <?php foreach ($footer_services as $fs): ?>
              <li><a href="<?= urlencode($fs['slug']) ?>" class="text-slate-400 transition-colors hover:text-sky-300"><?= e($fs['title']) ?></a></li>
            <?php endforeach; ?>
          <?php else: ?>
            <li><a href="services" class="text-slate-400 transition-colors hover:text-sky-300">Website Development</a></li>
            <li><a href="services" class="text-slate-400 transition-colors hover:text-sky-300">Web Application Development</a></li>
            <li><a href="services" class="text-slate-400 transition-colors hover:text-sky-300">Mobile Application Development</a></li>
            <li><a href="services" class="text-slate-400 transition-colors hover:text-sky-300">Graphic &amp; Brand Identity</a></li>
            <li><a href="services" class="text-slate-400 transition-colors hover:text-sky-300">E-commerce Solutions</a></li>
            <li><a href="services" class="text-slate-400 transition-colors hover:text-sky-300">Data Science &amp; Analytics</a></li>
            <li><a href="services" class="text-slate-400 transition-colors hover:text-sky-300">Architecture &amp; Interior 3D</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Company Navigation -->
      <div class="lg:col-span-2">
        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-200">Company</h3>
        <ul class="mt-5 space-y-2.5 text-sm">
          <li><a href="about" class="text-slate-400 transition-colors hover:text-sky-300">About Unity Peak</a></li>
          <li><a href="portfolio" class="text-slate-400 transition-colors hover:text-sky-300">Portfolio &amp; Work</a></li>
          <li><a href="team" class="text-slate-400 transition-colors hover:text-sky-300">Our Team</a></li>
          <li><a href="./#cadence" class="text-slate-400 transition-colors hover:text-sky-300">Working Process</a></li>
          <li><a href="blog" class="text-slate-400 transition-colors hover:text-sky-300">Blog &amp; Insights</a></li>
          <li><a href="contact" class="text-slate-400 transition-colors hover:text-sky-300">Contact Us</a></li>
          <li><a href="start-project" class="text-electric font-semibold hover:text-sky-300">Start a Project &rarr;</a></li>
          <li><a href="admin/login.php" class="text-slate-500 hover:text-slate-400 text-xs">Admin Portal</a></li>
        </ul>
      </div>

      <!-- Contact & UK Office Details -->
      <div class="lg:col-span-3">
        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-200">Head Office</h3>
        <ul class="mt-5 space-y-3.5 text-sm text-slate-400">
          <li class="flex items-start gap-3">
            <svg class="h-5 w-5 text-sky-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>
              <strong class="block text-slate-200">Unity Peak</strong>
              137 Cricklade Road<br>
              Swindon, SN2 1AD<br>
              United Kingdom
            </span>
          </li>
          <li class="flex items-center gap-3">
            <svg class="h-4 w-4 text-sky-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <a href="tel:+447399049848" class="hover:text-white font-medium">+44 7399 049848</a>
          </li>
          <li class="flex items-center gap-3">
            <svg class="h-4 w-4 text-sky-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <a href="mailto:<?= e($contact_email) ?>" class="hover:text-white"><?= e($contact_email) ?></a>
          </li>
          <li class="flex items-center gap-3">
            <svg class="h-4 w-4 fill-[#25D366] shrink-0" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
            <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white">WhatsApp: +44 7399 049848</a>
          </li>
          <li class="flex items-center gap-3 text-xs text-slate-500 pt-1">
            <svg class="h-4 w-4 text-purple-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
            <span>Serving Clients Worldwide</span>
          </li>
        </ul>
      </div>

    </div>

    <!-- Bottom Bar with Legal Links -->
    <div class="border-t border-slate-800/80 bg-midnight">
      <div class="mx-auto flex max-w-[1280px] flex-col items-center justify-between gap-4 px-5 py-6 text-xs text-slate-400 sm:flex-row lg:px-8">
        <p>&copy; <?= $current_year ?> Unity Peak. Registered in the United Kingdom. All rights reserved.</p>
        <div class="flex flex-wrap justify-center gap-x-6 gap-y-2">
          <a href="privacy-policy" class="hover:text-white transition">Privacy Policy</a>
          <a href="terms-and-conditions" class="hover:text-white transition">Terms &amp; Conditions</a>
          <a href="refund-policy" class="hover:text-white transition">Refund Policy</a>
          <a href="cookie-policy" class="hover:text-white transition">Cookie Policy</a>
          <a href="project-terms" class="hover:text-white transition">Project Terms</a>
          <a href="accessibility" class="hover:text-white transition">Accessibility</a>
          <a href="disclaimer" class="hover:text-white transition">Disclaimer</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating WhatsApp Quick Button (Present on All Public Pages) -->
  <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with Unity Peak on WhatsApp" class="group fixed bottom-5 right-5 z-40 flex items-center gap-2.5">
    <!-- Interactive Tooltip Pill -->
    <span class="pointer-events-none hidden rounded-full bg-navy/95 border border-white/10 px-4 py-2 text-xs font-semibold text-white shadow-2xl transition-all duration-300 group-hover:translate-x-0 group-hover:opacity-100 sm:flex sm:items-center sm:gap-2">
      <span class="h-2 w-2 rounded-full bg-[#25D366] animate-pulse"></span>
      <span>Chat on WhatsApp</span>
    </span>
    
    <!-- Button with Radar Pulse -->
    <div class="relative grid h-14 w-14 place-items-center rounded-full bg-[#25D366] text-white shadow-[0_10px_30px_rgba(37,211,102,0.45)] transition-all duration-300 hover:scale-110 hover:shadow-[0_12px_35px_rgba(37,211,102,0.65)]">
      <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#25D366] opacity-35"></span>
      <!-- Official WhatsApp SVG Icon -->
      <svg class="relative h-7 w-7 fill-white" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/>
      </svg>
    </div>
  </a>

  <!-- Floating Scroll To Top -->
  <button id="toTop" aria-label="Back to top" class="fixed bottom-24 right-5 z-40 hidden h-11 w-11 place-items-center rounded-full bg-slate-900 border border-slate-700 text-white shadow-xl transition-all duration-300 hover:bg-electric hover:scale-105">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
  </button>

  <!-- Cookie Consent Banner -->
  <div id="ck" class="fixed inset-x-4 bottom-4 z-50 hidden max-w-xl rounded-2xl bg-white p-5 shadow-2xl ring-1 ring-slate-200 sm:left-6">
    <p class="text-sm text-slate-600">We use cookies to personalise content, monitor performance and offer an optimal browsing experience. Read our <a href="cookie-policy" class="font-semibold text-electric underline">Cookie Policy</a>.</p>
    <div class="mt-4 flex gap-2.5">
      <button data-ck="1" class="btn-peak-primary rounded-xl px-4 py-2 text-xs font-semibold text-white">Accept Cookies</button>
      <button data-ck="0" class="rounded-xl bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">Decline Non-Essential</button>
    </div>
  </div>

  <!-- jQuery & Global Script -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script>
    const $q = (s, r = document) => r.querySelector(s);
    const $$q = (s, r = document) => [...r.querySelectorAll(s)];
    
    // Header & To-top behavior
    const hdr = $q('#hdr');
    const toTop = $q('#toTop');
    const menuBtn = $q('#menuBtn');
    const mobMenu = $q('#mobileMenu');
    
    const handleScroll = () => {
      if (hdr && !hdr.classList.contains('always-solid')) {
        hdr.classList.toggle('solid', window.scrollY > 20 || (mobMenu && !mobMenu.classList.contains('hidden')));
      }
      if (toTop) {
        toTop.classList.toggle('hidden', window.scrollY < 400);
        toTop.classList.toggle('grid', window.scrollY >= 400);
      }
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    if (menuBtn && mobMenu) {
      menuBtn.onclick = () => {
        mobMenu.classList.toggle('hidden');
        menuBtn.setAttribute('aria-expanded', !mobMenu.classList.contains('hidden'));
        handleScroll();
      };
    }

    // Services Mega Dropdown Robust Hover & Click Controller
    const svcContainer = $q('#servicesDropdownContainer');
    const svcBtn = $q('#servicesDropdownBtn');
    const svcMenu = $q('#servicesDropdownMenu');
    if (svcContainer && svcBtn) {
      let svcTimer = null;
      const openSvc = () => {
        if (svcTimer) clearTimeout(svcTimer);
        if (svcMenu) svcMenu.classList.remove('closed');
        svcContainer.classList.remove('closed');
        svcContainer.classList.add('open');
        svcBtn.setAttribute('aria-expanded', 'true');
      };
      const closeSvc = (delay = 280) => {
        if (svcTimer) clearTimeout(svcTimer);
        if (delay === 0) {
          svcContainer.classList.remove('open');
          svcBtn.setAttribute('aria-expanded', 'false');
        } else {
          svcTimer = setTimeout(() => {
            svcContainer.classList.remove('open');
            svcBtn.setAttribute('aria-expanded', 'false');
          }, delay);
        }
      };

      svcContainer.addEventListener('mouseenter', openSvc);
      svcContainer.addEventListener('mouseleave', () => {
        closeSvc(280);
        setTimeout(() => {
          if (svcMenu) svcMenu.classList.remove('closed');
          svcContainer.classList.remove('closed');
        }, 320);
      });

      if (svcMenu) {
        svcMenu.addEventListener('mouseenter', () => {
          if (!svcMenu.classList.contains('closed')) openSvc();
        });
        svcMenu.addEventListener('mouseleave', () => closeSvc(280));
        svcMenu.addEventListener('click', (e) => {
          if (e.target.closest('a')) {
            // Dismiss menu immediately on clicking any link
            svcMenu.classList.add('closed');
            svcContainer.classList.add('closed');
            closeSvc(0);
          }
        });
      }

      svcBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        if (svcContainer.classList.contains('open')) {
          closeSvc(0);
        } else {
          openSvc();
        }
      });

      document.addEventListener('click', (e) => {
        if (!svcContainer.contains(e.target)) {
          closeSvc(0);
        }
      });
    }

    if (toTop) {
      toTop.onclick = () => window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Scroll Reveal Observer
    let currentIoReveal = null;
    function initScrollReveals() {
      if (currentIoReveal) {
        currentIoReveal.disconnect();
      }
      const reveals = $$q('.reveal');
      currentIoReveal = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('in');
            currentIoReveal.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
      
      reveals.forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
          el.classList.add('in');
        } else {
          currentIoReveal.observe(el);
        }
      });
    }
    initScrollReveals();

    // Stats counter animation
    function initStatsCounters() {
      const statsSec = $q('#stats');
      if (!statsSec) return;
      const co = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) return;
          $$q('[data-count]', entry.target).forEach(el => {
            const target = +el.dataset.count;
            if (isNaN(target)) return;
            const t0 = performance.now();
            (function loop(t) {
              const p = Math.min((t - t0) / 1400, 1);
              el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
              if (p < 1) requestAnimationFrame(loop);
            })(t0);
          });
          co.unobserve(entry.target);
        });
      }, { threshold: 0.3 });
      co.observe(statsSec);
    }
    initStatsCounters();

    // Dynamic Portfolio & Category Filter Binding
    function initFilterHandlers() {
      const filterBtns = $$q('[data-f]');
      if (filterBtns.length > 0) {
        filterBtns.forEach(btn => {
          btn.onclick = () => {
            const f = btn.dataset.f;
            filterBtns.forEach(b => {
              b.classList.remove('bg-electric', 'text-white', 'shadow-md');
              b.classList.add('bg-white', 'text-slate-600');
            });
            btn.classList.add('bg-electric', 'text-white', 'shadow-md');
            btn.classList.remove('bg-white', 'text-slate-600');

            const cards = $$q('[data-c], [data-cat]');
            cards.forEach(card => {
              const cat = card.dataset.c || card.dataset.cat || '';
              if (f === 'all' || cat.toLowerCase().includes(f.toLowerCase())) {
                card.style.display = '';
                setTimeout(() => card.classList.add('in'), 10);
              } else {
                card.style.display = 'none';
              }
            });
          };
        });
      }
    }
    initFilterHandlers();

    // Update active nav state across desktop and mobile menus
    function updateNavActiveState(targetUrl) {
      try {
        const u = new URL(targetUrl, window.location.href);
        const pathSegments = u.pathname.split('/').filter(Boolean);
        let lastSegment = pathSegments.pop() || '';
        if (lastSegment === 'unity-peak' || lastSegment === '') lastSegment = 'home';
        lastSegment = lastSegment.replace(/\.php$/, '');

        // Desktop links
        $$q('nav a.nl').forEach(a => {
          const href = a.getAttribute('href') || '';
          let aSegment = href.split('/').filter(Boolean).pop() || '';
          if (aSegment === '.' || aSegment === './' || aSegment === 'index' || aSegment === 'index.php') aSegment = 'home';
          aSegment = aSegment.replace(/\.php$/, '');

          const isMatch = (lastSegment === 'home' && aSegment === 'home') ||
                          (lastSegment !== 'home' && aSegment !== 'home' && (lastSegment === aSegment || lastSegment.startsWith(aSegment)));
          if (isMatch) {
            a.classList.add('act');
          } else {
            a.classList.remove('act');
          }
        });

        // Mobile drawer links
        $$q('#mobileMenu nav a').forEach(a => {
          const href = a.getAttribute('href') || '';
          let aSegment = href.split('/').filter(Boolean).pop() || '';
          if (aSegment === '.' || aSegment === './' || aSegment === 'index' || aSegment === 'index.php') aSegment = 'home';
          aSegment = aSegment.replace(/\.php$/, '');

          const isMatch = (lastSegment === 'home' && aSegment === 'home') ||
                          (lastSegment !== 'home' && aSegment !== 'home' && (lastSegment === aSegment || lastSegment.startsWith(aSegment)));
          if (isMatch) {
            a.classList.add('text-electric', 'font-semibold', 'bg-blue-50/60');
          } else {
            a.classList.remove('text-electric', 'font-semibold', 'bg-blue-50/60');
          }
        });
      } catch (e) {}
    }

    // Cookie consent storage
    const ckEl = $q('#ck');
    if (ckEl) {
      try {
        if (!localStorage.getItem('unity_peak_cookie_consent')) {
          ckEl.classList.remove('hidden');
        }
      } catch (e) {}
      $$q('[data-ck]', ckEl).forEach(btn => {
        btn.onclick = () => {
          try { localStorage.setItem('unity_peak_cookie_consent', btn.dataset.ck); } catch (e) {}
          ckEl.classList.add('hidden');
        };
      });
    }

    // Newsletter AJAX handler
    function bindNewsletter() {
      $('#newsletterForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $msg = $('#newsletterMsg');
        $.ajax({
          url: $form.attr('action'),
          type: 'POST',
          data: $form.serialize(),
          dataType: 'json',
          success: function(resp) {
            $msg.removeClass('hidden text-red-400 text-green-400');
            if (resp.success) {
              $msg.addClass('text-green-400').text(resp.message || 'Thank you for subscribing to Unity Peak updates!').show();
              $form[0].reset();
            } else {
              $msg.addClass('text-red-400').text(resp.message || 'Subscription failed.').show();
            }
          },
          error: function() {
            $msg.removeClass('hidden text-green-400').addClass('text-red-400').text('Server error. Please try again later.').show();
          }
        });
      });
    }
    bindNewsletter();

    // ==============================================================
    // ZERO-REFRESH SEAMLESS NAVIGATION & INSTANT HOVER PREFETCHING
    // ==============================================================
    (function initSeamlessNavigation() {
      const pjaxBar = $q('#pjax-bar');
      const mainEl  = $q('#main');
      if (!mainEl) return;

      const pageCache = new Map();
      let isNavigating = false;

      function setBar(pct, done = false) {
        if (!pjaxBar) return;
        if (pct === 0) {
          pjaxBar.style.transition = 'none';
          pjaxBar.style.width = '0%';
          pjaxBar.style.opacity = '1';
        } else {
          pjaxBar.style.transition = done ? 'width 0.15s ease-out, opacity 0.25s ease-out 0.1s' : 'width 0.28s cubic-bezier(0.16, 1, 0.3, 1)';
          pjaxBar.style.width = pct + '%';
          if (done) {
            setTimeout(() => { pjaxBar.style.opacity = '0'; }, 160);
            setTimeout(() => { pjaxBar.style.width = '0%'; }, 420);
          }
        }
      }

      function isInternalLink(a) {
        if (!a || !a.href) return false;
        if (a.target && a.target !== '_self') return false;
        if (a.hasAttribute('download')) return false;
        const rawHref = a.getAttribute('href') || '';
        if (rawHref.startsWith('#')) return false;
        if (rawHref.startsWith('mailto:') || rawHref.startsWith('tel:') || rawHref.startsWith('javascript:')) return false;

        try {
          const url = new URL(a.href, window.location.href);
          if (url.origin !== window.location.origin) return false;
          const p = url.pathname.toLowerCase();
          // Exclude admin panel and raw download assets
          if (p.includes('/admin/') || p.endsWith('.sql') || p.endsWith('.zip') || p.endsWith('.pdf')) return false;
          return true;
        } catch (e) {
          return false;
        }
      }

      function getCacheKey(href) {
        try {
          const u = new URL(href, window.location.href);
          return u.pathname + u.search;
        } catch (e) {
          return href;
        }
      }

      function prefetchUrl(href) {
        const key = getCacheKey(href);
        if (pageCache.has(key)) return;
        fetch(href, { priority: 'low' })
          .then(res => {
            if (res.ok && (res.headers.get('content-type') || '').includes('text/html')) {
              return res.text();
            }
            return null;
          })
          .then(html => {
            if (html && html.includes('<main id="main">')) {
              pageCache.set(key, html);
            }
          })
          .catch(() => {});
      }

      async function navigateTo(urlStr, pushHistory = true, hash = '') {
        if (isNavigating) return;
        isNavigating = true;
        const key = getCacheKey(urlStr);

        setBar(0);
        setBar(35);
        mainEl.classList.add('pjax-loading');

        try {
          let html = pageCache.get(key);
          if (!html) {
            const res = await fetch(urlStr);
            if (!res.ok) {
              window.location.href = urlStr;
              return;
            }
            html = await res.text();
            pageCache.set(key, html);
          }

          setBar(75);

          const doc = new DOMParser().parseFromString(html, 'text/html');
          const incomingMain = doc.querySelector('#main');

          if (!incomingMain) {
            window.location.href = urlStr;
            return;
          }

          // Update Document Title & Canonical
          if (doc.title) {
            document.title = doc.title;
          }

          // Swap #main with smooth crossfade
          mainEl.innerHTML = incomingMain.innerHTML;
          mainEl.className = incomingMain.className;
          mainEl.classList.remove('pjax-loading');

          // Update browser history
          if (pushHistory) {
            history.pushState({ pjax: true, url: urlStr }, '', urlStr);
          }

          setBar(100, true);

          // Scroll positioning
          if (hash && hash !== '#') {
            const targetEl = $q(hash);
            if (targetEl) {
              targetEl.scrollIntoView({ behavior: 'smooth' });
            } else {
              window.scrollTo({ top: 0, behavior: 'instant' });
            }
          } else {
            window.scrollTo({ top: 0, behavior: 'instant' });
          }

          // Close mobile menu if open
          if (mobMenu && !mobMenu.classList.contains('hidden')) {
            mobMenu.classList.add('hidden');
            if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
          }

          // Close services mega dropdown immediately
          if (svcMenu) svcMenu.classList.add('closed');
          if (svcContainer) {
            svcContainer.classList.add('closed');
            svcContainer.classList.remove('open');
            if (svcBtn) svcBtn.setAttribute('aria-expanded', 'false');
          }

          // Re-execute scripts contained in incoming #main
          const scripts = mainEl.querySelectorAll('script');
          scripts.forEach(oldScript => {
            const newScript = document.createElement('script');
            Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
            newScript.textContent = oldScript.textContent;
            oldScript.parentNode.replaceChild(newScript, oldScript);
          });

          // Re-initialize dynamic listeners & observers
          initScrollReveals();
          initStatsCounters();
          initFilterHandlers();
          bindNewsletter();
          updateNavActiveState(urlStr);
          handleScroll();

        } catch (err) {
          console.warn('Seamless navigation encountered an issue, falling back to full navigation:', err);
          window.location.href = urlStr;
        } finally {
          isNavigating = false;
          mainEl.classList.remove('pjax-loading');
        }
      }

      // Delegate click on internal links
      document.addEventListener('click', (e) => {
        const a = e.target.closest('a');
        if (!a || !isInternalLink(a)) return;

        // Allow user modifiers (Ctrl/Cmd/Shift click to open new tab)
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;

        const url = new URL(a.href, window.location.href);

        // In-page hash jump only
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
          return;
        }

        e.preventDefault();
        navigateTo(a.href, true, url.hash);
      });

      // Instant prefetching on hover and mobile touchstart
      document.addEventListener('pointerover', (e) => {
        const a = e.target.closest('a');
        if (a && isInternalLink(a)) {
          prefetchUrl(a.href);
        }
      }, { passive: true });

      document.addEventListener('touchstart', (e) => {
        const a = e.target.closest('a');
        if (a && isInternalLink(a)) {
          prefetchUrl(a.href);
        }
      }, { passive: true });

      // Handle browser back / forward navigation
      window.addEventListener('popstate', (e) => {
        navigateTo(window.location.href, false, window.location.hash);
      });
    })();

    // ==============================================================
    // SUBTLE BLUISH SMOKE CURSOR TRAIL (ELEGANT, HIGH-PERFORMANCE)
    // ==============================================================
    (function initBluishSmokeCursor() {
      // Only enable for desktop mice/trackpads and respect reduced-motion preference
      if (!window.matchMedia || !window.matchMedia('(pointer: fine)').matches) return;
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

      const canvas = document.createElement('canvas');
      canvas.id = 'smokeCursor';
      canvas.setAttribute('aria-hidden', 'true');
      canvas.style.position = 'fixed';
      canvas.style.top = '0';
      canvas.style.left = '0';
      canvas.style.width = '100vw';
      canvas.style.height = '100vh';
      canvas.style.pointerEvents = 'none';
      canvas.style.zIndex = '99997';
      document.body.appendChild(canvas);

      const ctx = canvas.getContext('2d');
      let width = (canvas.width = window.innerWidth);
      let height = (canvas.height = window.innerHeight);

      window.addEventListener('resize', () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
      }, { passive: true });

      const particles = [];
      let lastX = -100, lastY = -100;
      let animId = null;

      class SmokePuff {
        constructor(x, y, dx, dy) {
          this.x = x + (Math.random() - 0.5) * 4;
          this.y = y + (Math.random() - 0.5) * 4;
          // Soft atmospheric velocity with gentle upward drift
          this.vx = dx * 0.12 + (Math.random() - 0.5) * 0.35;
          this.vy = dy * 0.12 - (Math.random() * 0.45 + 0.12);
          this.radius = Math.random() * 6 + 7; // Starts small (7-13px)
          this.maxRadius = this.radius * (Math.random() * 1.6 + 2.4); // Expands to 22-38px
          this.alpha = Math.random() * 0.08 + 0.16; // Soft, delicate opacity (0.16 - 0.24)
          this.decay = Math.random() * 0.006 + 0.010; // Graceful dissipation
          // Bluish smoke palette: 205°-225° (sky blue to deep electric azure)
          this.hue = Math.random() > 0.4 ? 212 + (Math.random() * 16) : 198 + (Math.random() * 14);
        }

        update() {
          this.x += this.vx;
          this.y += this.vy;
          this.vx *= 0.96;
          this.vy *= 0.96;
          this.radius += (this.maxRadius - this.radius) * 0.04;
          this.alpha -= this.decay;
          return this.alpha > 0.005;
        }

        draw(c) {
          const grad = c.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.radius);
          grad.addColorStop(0, `hsla(${this.hue}, 85%, 65%, ${this.alpha})`);
          grad.addColorStop(0.4, `hsla(${this.hue}, 80%, 55%, ${this.alpha * 0.55})`);
          grad.addColorStop(1, `hsla(${this.hue}, 75%, 45%, 0)`);

          c.beginPath();
          c.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
          c.fillStyle = grad;
          c.fill();
        }
      }

      function renderSmoke() {
        ctx.clearRect(0, 0, width, height);
        ctx.globalCompositeOperation = 'screen';

        for (let i = particles.length - 1; i >= 0; i--) {
          const p = particles[i];
          if (p.update()) {
            p.draw(ctx);
          } else {
            particles.splice(i, 1);
          }
        }

        if (particles.length > 0) {
          animId = requestAnimationFrame(renderSmoke);
        } else {
          animId = null; // Auto-sleep when idle: 0% CPU consumption
        }
      }

      window.addEventListener('mousemove', (e) => {
        const dx = e.clientX - lastX;
        const dy = e.clientY - lastY;
        const dist = Math.sqrt(dx * dx + dy * dy);

        if (dist > 4) {
          const count = dist > 25 ? 2 : 1;
          for (let i = 0; i < count; i++) {
            if (particles.length < 42) {
              particles.push(new SmokePuff(e.clientX, e.clientY, dx, dy));
            }
          }
          lastX = e.clientX;
          lastY = e.clientY;

          if (!animId) {
            animId = requestAnimationFrame(renderSmoke);
          }
        }
      }, { passive: true });
    })();
  </script>
</body>
</html>
