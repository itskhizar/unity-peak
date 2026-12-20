<?php
/**
 * UNITY PEAK - Data Rights & Privacy Request
 * UK-Based Digital Services & Technology Agency
 * Head Office: 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
 */
require_once __DIR__ . '/include/functions.php';

$page_title = "Data Request & Privacy Contact | UNITY PEAK";
$page_desc  = "Submit formal requests regarding your personal information, data export, or deletion under UK GDPR.";
$page_robots = "noindex, nofollow";
$is_solid_header = false;

$success_msg = false;
$error_msg = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error_msg = "Session expired. Please try again.";
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $req_type = trim($_POST['request_type'] ?? 'Export My Data');
        $details = trim($_POST['details'] ?? '');

        if (!$email || empty($name)) {
            $error_msg = "Please provide your full name and a valid email address.";
        } else {
            try {
                $db = get_db();
                $subject = "Privacy Data Request: " . $req_type;
                $msg_body = "Request Type: {$req_type}\n\nClient Name: {$name}\nEmail: {$email}\n\nDetails:\n{$details}";
                $stmt = $db->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, status, ip_address) VALUES (?, ?, '', ?, ?, 'New', ?)");
                $stmt->execute([$name, $email, $subject, $msg_body, $_SERVER['REMOTE_ADDR'] ?? '']);
                $success_msg = "Your data request has been officially logged with Unity Peak. Our privacy officer will verify identity and fulfill your request within 30 days.";
            } catch (Exception $e) {
                $error_msg = "Database error logging request. Please contact hello@unity-peak.com directly.";
            }
        }
    }
}

include __DIR__ . '/include/header.php';
?>

<!-- Header Banner -->
<section class="hero relative overflow-hidden pb-16 pt-32 text-white lg:pb-20 lg:pt-36">
  <div class="grid-bg absolute inset-0"></div>
  <div class="relative mx-auto max-w-[1280px] px-5 text-center lg:px-8">
    <span class="glass inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-[.18em] text-sky-300">
      <span class="h-2 w-2 rounded-full bg-electric animate-pulse"></span>
      Data Rights Portal
    </span>
    <h1 class="mt-6 font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">
      Data Rights &amp; Privacy Request
    </h1>
    <p class="mx-auto mt-4 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
      Submit requests to access, rectify, export, or erase personal data stored by Unity Peak under UK GDPR.
    </p>
  </div>
</section>

<!-- Content Section -->
<section class="bg-white py-16 lg:py-24">
  <div class="mx-auto max-w-[760px] px-5 lg:px-8">
    
    <?php if ($success_msg): ?>
      <div class="mb-8 rounded-2xl border border-emerald-300 bg-emerald-50 p-6 text-center text-emerald-900 shadow-sm">
        <svg class="h-10 w-10 text-emerald-600 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <h3 class="font-display text-lg font-bold">Request Formally Acknowledged</h3>
        <p class="mt-2 text-sm text-emerald-700"><?= e($success_msg) ?></p>
      </div>
    <?php endif; ?>

    <?php if ($error_msg): ?>
      <div class="mb-8 rounded-2xl border border-red-300 bg-red-50 p-5 text-sm text-red-700">
        <?= e($error_msg) ?>
      </div>
    <?php endif; ?>

    <div class="rounded-3xl border border-slate-200 bg-slate-50/70 p-7 sm:p-10 shadow-sm">
      <form action="privacy-contact" method="post" class="space-y-6 text-xs sm:text-sm">
        <?= csrf_field() ?>

        <div>
          <label class="block font-bold text-slate-700 uppercase tracking-wider mb-2">Full Legal Name <span class="text-electric">*</span></label>
          <input type="text" name="name" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 focus:border-electric focus:ring-1 focus:ring-electric focus:outline-none transition">
        </div>

        <div>
          <label class="block font-bold text-slate-700 uppercase tracking-wider mb-2">Registered Email Address <span class="text-electric">*</span></label>
          <input type="email" name="email" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 focus:border-electric focus:ring-1 focus:ring-electric focus:outline-none transition">
        </div>

        <div>
          <label class="block font-bold text-slate-700 uppercase tracking-wider mb-2">Request Type <span class="text-electric">*</span></label>
          <select name="request_type" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 focus:border-electric focus:ring-1 focus:ring-electric focus:outline-none transition">
            <option value="Export My Data">Export My Data (Portability Copy)</option>
            <option value="Delete My Data">Delete All Personal Information &amp; Files</option>
            <option value="Rectify My Data">Update / Rectify Inaccurate Information</option>
            <option value="General Privacy Inquiry">General UK GDPR Inquiry</option>
          </select>
        </div>

        <div>
          <label class="block font-bold text-slate-700 uppercase tracking-wider mb-2">Specification / Details</label>
          <textarea name="details" rows="4" placeholder="Provide any additional identifiers, project reference numbers, or context..." class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 focus:border-electric focus:ring-1 focus:ring-electric focus:outline-none transition"></textarea>
        </div>

        <button type="submit" class="btn-peak-primary w-full rounded-xl py-3.5 text-center font-bold text-sm shadow-lg shadow-blue-500/20">
          Submit Formal Data Request
        </button>
      </form>
    </div>

    <div class="mt-8 text-center text-xs text-slate-500">
      Official Data Controller: Unity Peak, 137 Cricklade Road, Swindon, SN2 1AD, United Kingdom
    </div>

  </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
