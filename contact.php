<?php
/**
 * UNITY PEAK - Contact Us
 * UK Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 * Telephone & WhatsApp: +44 7399 049848
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Contact Unity Peak | UK IT Services & Software Consultation";
$page_desc  = "Contact Unity Peak's UK headquarters in Swindon, Wiltshire. Call +44 7399 049848 or message on WhatsApp to scope your UK IT services, bespoke software, cloud DevOps, or SEO project within 24 hours.";
$page_keywords = "Contact Unity Peak, UK IT services consultation, hire software developers UK, IT company Swindon, web engineering quote UK, WhatsApp project inquiry";
$canonical_url = 'https://unity-peak.com/contact';
$webpage_schema_type = 'ContactPage';
$breadcrumb_items = [
    ['name' => 'Home', 'url' => 'https://unity-peak.com/'],
    ['name' => 'Contact', 'url' => 'https://unity-peak.com/contact'],
];
$is_solid_header = false;

$errors = [];
$success_msg = false;
$contact_phone = get_setting('contact_phone', '+44 7399 049848');
$contact_whatsapp = get_setting('contact_whatsapp', '+44 7399 049848');
$clean_whatsapp = preg_replace('/[^0-9]/', '', $contact_whatsapp);
$contact_email = get_setting('contact_email', 'hello@unity-peak.com');
$wa_url = "https://wa.me/447399049848?text=" . urlencode("Hello Unity Peak, I would like to discuss a project. Please let me know how we can get started.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors['csrf'] = "Security session expired. Please refresh and try again.";
    }

    $name    = trim($_POST['name'] ?? '');
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $privacy = isset($_POST['privacy_accepted']);

    if (empty($name)) {
        $errors['name'] = "Your name is required.";
    }
    if (!$email) {
        $errors['email'] = "A valid email address is required.";
    }
    if (empty($subject)) {
        $errors['subject'] = "Please provide an inquiry subject.";
    }
    if (empty($message)) {
        $errors['message'] = "Please write your message.";
    }
    if (!$privacy) {
        $errors['privacy'] = "Please agree to the privacy policy before submitting.";
    }

    if (empty($errors)) {
        try {
            $db = get_db();
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            $stmt = $db->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, status, ip_address) VALUES (?, ?, ?, ?, ?, 'New', ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message, $ip]);
            
            $success_msg = "Thank you! Your message has been received by our UK team. An advisor will contact you within one business day.";
            $_POST = []; // Clear form fields
        } catch (Exception $e) {
            error_log("Contact message save failed: " . $e->getMessage());
            $errors['db'] = "Unable to save your message right now. Please message us directly on WhatsApp or email.";
        }
    }
}

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-20 pt-32 text-white lg:pb-28 lg:pt-40 text-center">
  <div class="grid-bg absolute inset-0"></div>
  
  <!-- Ambient Glow -->
  <div class="absolute left-1/2 top-1/3 -translate-x-1/2 -translate-y-1/2 h-80 w-[600px] rounded-full bg-blue-600/15 blur-[120px] pointer-events-none"></div>

  <div class="relative mx-auto max-w-[1280px] px-5 lg:px-8 z-10">
    <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300 backdrop-blur-md">
      <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
      <span>Get in Touch &bull; UK Headquarters</span>
    </div>

    <h1 class="mt-6 font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white max-w-4xl mx-auto">
      Let's Discuss Your Next<br>
      <span class="italic font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#38bdf8] via-[#67e8f9] to-[#818cf8] drop-shadow-[0_0_35px_rgba(56,189,248,0.45)]" style="-webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block;">Digital Initiative</span>
    </h1>

    <p class="mx-auto mt-5 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Speak directly with our UK digital solutions team in Swindon. We provide rapid technical scoping, clear proposals, and dedicated worldwide delivery.
    </p>
  </div>
</section>

<!-- Main Contact Section (Dark Luxury Theme) -->
<section class="relative bg-[#070B14] py-16 lg:py-24 text-white border-t border-white/5">
  <div class="mx-auto max-w-[1280px] px-5 lg:px-8">
    <div class="grid gap-12 lg:grid-cols-12">
      
      <!-- Left: Contact Details & Channels -->
      <div class="space-y-6 lg:col-span-5">
        <div>
          <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-blue-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-sky-400">
            Our Head Office
          </span>
          <h2 class="mt-3 font-display text-3xl font-bold text-white">Unity Peak UK</h2>
          <p class="mt-2 text-sm leading-6 text-slate-300">
            Reach out through your preferred channel. We respond promptly during UK business hours and maintain 24/7 technical monitoring.
          </p>
        </div>

        <!-- Info Cards -->
        <div class="space-y-4">
          
          <!-- Address Card -->
          <div class="flex items-start gap-4 rounded-2xl border border-white/10 bg-[#0B1120] p-6 shadow-xl">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-blue-500/10 text-sky-400 border border-blue-500/20">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </span>
            <div>
              <p class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono">Registered UK Office</p>
              <p class="mt-1 font-display text-base font-bold text-white leading-snug">
                Unity Peak<br>
                137 Cricklade Road<br>
                Swindon, SN2 1AD<br>
                United Kingdom
              </p>
            </div>
          </div>

          <!-- Phone Card (Clickable) -->
          <div class="flex items-start gap-4 rounded-2xl border border-white/10 bg-[#0B1120] p-6 shadow-xl">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-blue-500/10 text-sky-400 border border-blue-500/20">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </span>
            <div>
              <p class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono">Telephone (UK Direct)</p>
              <a href="tel:+447399049848" class="mt-1 block font-display text-lg font-bold text-white hover:text-sky-300 transition-colors">
                +44 7399 049848
              </a>
              <p class="text-xs text-slate-400 mt-0.5">Monday to Friday, 9:00 - 18:00 (GMT/BST)</p>
            </div>
          </div>

          <!-- WhatsApp Card -->
          <div class="flex items-start gap-4 rounded-2xl border border-emerald-500/30 bg-[#0E1B24] p-6 shadow-xl">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-[#25D366] text-white">
              <svg class="h-6 w-6 fill-white" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.79 14.07c-.24.68-1.39 1.3-1.95 1.38-.52.08-1.16.12-3.33-.78-2.77-1.15-4.55-3.99-4.69-4.17-.14-.19-1.13-1.5-1.13-2.87 0-1.37.71-2.04.96-2.32.25-.28.55-.35.73-.35.19 0 .37 0 .53.01.17.01.41-.06.63.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.3-.13.6.17.29.76 1.26 1.64 2.04 1.13 1.01 2.08 1.32 2.37 1.47.3.15.47.12.64-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.22.58.35.07.13.07.72-.17 1.4z"/></svg>
            </span>
            <div>
              <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 font-mono">WhatsApp Worldwide</p>
              <a href="<?= e($wa_url) ?>" target="_blank" rel="noopener noreferrer" class="mt-1 block font-display text-lg font-bold text-white hover:text-emerald-300 transition-colors">
                +44 7399 049848
              </a>
              <p class="text-xs text-emerald-400/80 mt-0.5">Fast direct messaging and exploratory chats</p>
            </div>
          </div>

          <!-- Email Card -->
          <div class="flex items-start gap-4 rounded-2xl border border-white/10 bg-[#0B1120] p-6 shadow-xl">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-blue-500/10 text-sky-400 border border-blue-500/20">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </span>
            <div>
              <p class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono">Email Address</p>
              <a href="mailto:<?= e($contact_email) ?>" class="mt-1 block font-display text-lg font-bold text-white hover:text-sky-300 transition-colors">
                <?= e($contact_email) ?>
              </a>
              <p class="text-xs text-slate-400 mt-0.5">Formal scoping briefs and RFPs</p>
            </div>
          </div>

        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#0B1428] via-[#0E1A3D] to-[#121B3B] p-6 text-white border border-blue-500/30 shadow-xl">
          <h4 class="font-display text-base font-bold text-sky-400">Have a Detailed Project Brief?</h4>
          <p class="mt-2 text-xs text-slate-300">If you have specific deliverables, technical constraints, or documents to upload, our structured intake form is the fastest route to an accurate 24-hour proposal.</p>
          <a href="start-project" class="btn-peak-primary mt-4 inline-flex items-center gap-1.5 rounded-full px-5 py-2.5 text-xs font-semibold shadow-lg">
            <span>Use Project Intake Form</span>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
      </div>

      <!-- Right: Contact Form -->
      <div class="lg:col-span-7">
        <div class="rounded-3xl border border-white/10 bg-[#0B1120] p-8 shadow-2xl md:p-10">
          <h3 class="font-display text-2xl font-bold text-white">Send Us a Direct Message</h3>
          <p class="mt-1 text-sm text-slate-400">Complete this form and our client solutions team will review and reply within one business day.</p>

          <?php if ($success_msg): ?>
            <div class="my-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-6 text-emerald-300">
              <div class="flex items-center gap-3">
                <svg class="h-6 w-6 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <p class="font-semibold text-sm"><?= e($success_msg) ?></p>
              </div>
            </div>
          <?php endif; ?>

          <?php if (!empty($errors)): ?>
            <div class="my-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-5 text-sm text-rose-300">
              <ul class="list-disc list-inside space-y-1">
                <?php foreach ($errors as $err): ?>
                  <li><?= e($err) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form action="contact" method="post" class="mt-6 space-y-5">
            <?= csrf_field() ?>

            <div class="grid gap-5 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Your Name <span class="text-sky-400">*</span></label>
                <input type="text" name="name" required value="<?= e($_POST['name'] ?? '') ?>" placeholder="e.g. Oliver Smith" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Email Address <span class="text-sky-400">*</span></label>
                <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="oliver@company.co.uk" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Phone Number</label>
                <input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="+44 7399 049848" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>

              <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Subject <span class="text-sky-400">*</span></label>
                <input type="text" name="subject" required value="<?= e($_POST['subject'] ?? '') ?>" placeholder="Web Development / Architecture Consultation" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition">
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Your Message <span class="text-sky-400">*</span></label>
              <textarea name="message" rows="5" required placeholder="Tell us about your project, goals, or questions..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400 transition"><?= e($_POST['message'] ?? '') ?></textarea>
            </div>

            <div class="rounded-xl bg-white/5 p-4 border border-white/10">
              <label class="flex items-start gap-2.5 text-xs text-slate-300 cursor-pointer">
                <input type="checkbox" name="privacy_accepted" value="1" required class="mt-0.5 rounded text-electric focus:ring-electric">
                <span>I consent to Unity Peak processing my details in accordance with the UK Data Protection Act and <a href="privacy-policy" target="_blank" class="text-sky-400 font-semibold underline">Privacy Policy</a>.</span>
              </label>
            </div>

            <button type="submit" class="btn-peak-primary w-full rounded-xl py-4 text-center font-bold text-sm shadow-xl flex items-center justify-center gap-2">
              <span>Send Message</span>
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
