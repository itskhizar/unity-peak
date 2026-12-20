<?php
/**
 * UNITY PEAK - Guest Posting & Publisher Sites Management
 * Allows admins to dynamically add, edit, price, and manage verified publisher websites
 */
require_once __DIR__ . '/auth_check.php';

$db = get_db();
$edit_id = (int)($_GET['edit'] ?? 0);

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('error', 'CSRF verification failed.');
        header("Location: guest-posts.php");
        exit;
    }

    $action = trim($_POST['action'] ?? '');

    // Add or Edit Site
    if ($action === 'save_site') {
        $site_id     = (int)($_POST['site_id'] ?? 0);
        $domain      = strtolower(trim($_POST['domain'] ?? ''));
        // Clean domain format (remove https://, trailing slashes, www)
        $domain      = preg_replace('#^https?://#i', '', $domain);
        $domain      = rtrim($domain, '/');
        
        $name        = trim($_POST['name'] ?? '');
        $niche       = trim($_POST['niche'] ?? 'General Business');
        $price       = floatval($_POST['price'] ?? 0);
        $currency    = strtoupper(trim($_POST['currency'] ?? 'USD'));
        $da          = (int)($_POST['da'] ?? 50);
        $dr          = (int)($_POST['dr'] ?? 50);
        $traffic     = trim($_POST['traffic'] ?? '100K+ Monthly');
        $tat_days    = trim($_POST['tat_days'] ?? '2-3 Days');
        $link_type   = trim($_POST['link_type'] ?? 'DoFollow In-Content');
        $description = trim($_POST['description'] ?? '');
        $status      = ($_POST['status'] ?? 'active') === 'active' ? 'active' : 'inactive';
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $sort_order  = (int)($_POST['sort_order'] ?? 0);

        if (empty($domain)) {
            set_flash('error', 'Publisher domain is required (e.g. apnews.com).');
        } elseif (empty($name)) {
            set_flash('error', 'Publisher / publication name is required.');
        } elseif ($price <= 0) {
            set_flash('error', 'Placement price must be greater than 0.');
        } else {
            try {
                if ($site_id > 0) {
                    $stmt = $db->prepare("UPDATE guest_post_sites SET domain = ?, name = ?, niche = ?, price = ?, currency = ?, da = ?, dr = ?, traffic = ?, tat_days = ?, link_type = ?, description = ?, status = ?, is_featured = ?, sort_order = ? WHERE id = ?");
                    $stmt->execute([$domain, $name, $niche, $price, $currency, $da, $dr, $traffic, $tat_days, $link_type, $description, $status, $is_featured, $sort_order, $site_id]);
                    set_flash('success', "Publisher site '{$domain}' updated successfully.");
                } else {
                    $stmt = $db->prepare("INSERT INTO guest_post_sites (domain, name, niche, price, currency, da, dr, traffic, tat_days, link_type, description, status, is_featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$domain, $name, $niche, $price, $currency, $da, $dr, $traffic, $tat_days, $link_type, $description, $status, $is_featured, $sort_order]);
                    set_flash('success', "Publisher site '{$domain}' added successfully.");
                }
            } catch (Exception $e) {
                error_log("Guest post site save error: " . $e->getMessage());
                set_flash('error', 'Database error: ' . $e->getMessage());
            }
        }
        header("Location: guest-posts.php");
        exit;
    }

    // Toggle Active Status
    if ($action === 'toggle_status') {
        $site_id = (int)($_POST['site_id'] ?? 0);
        if ($site_id > 0) {
            $curr = $db->query("SELECT status FROM guest_post_sites WHERE id = {$site_id}")->fetchColumn();
            $new = ($curr === 'active') ? 'inactive' : 'active';
            $db->prepare("UPDATE guest_post_sites SET status = ? WHERE id = ?")->execute([$new, $site_id]);
            set_flash('success', "Publisher site status toggled to '{$new}'.");
        }
        header("Location: guest-posts.php");
        exit;
    }

    // Delete Site
    if ($action === 'delete_site') {
        $site_id = (int)($_POST['site_id'] ?? 0);
        if ($site_id > 0) {
            $db->prepare("DELETE FROM guest_post_sites WHERE id = ?")->execute([$site_id]);
            set_flash('success', "Publisher site deleted successfully.");
        }
        header("Location: guest-posts.php");
        exit;
    }
}

// Page Layout Header
$admin_title = "Guest Post & Publisher Sites";
require_once __DIR__ . '/header.php';

// Fetch all sites
try {
    $sites = $db->query("SELECT * FROM guest_post_sites ORDER BY sort_order ASC, id ASC")->fetchAll();
    $total_count  = count($sites);
    $active_count = count(array_filter($sites, fn($s) => $s['status'] === 'active'));
    $avg_da       = $total_count ? round(array_sum(array_column($sites, 'da')) / $total_count) : 0;
    
    $editing_site = null;
    if ($edit_id > 0) {
        $stmt_ed = $db->prepare("SELECT * FROM guest_post_sites WHERE id = ?");
        $stmt_ed->execute([$edit_id]);
        $editing_site = $stmt_ed->fetch();
    }
} catch (Exception $e) {
    $sites = [];
    $total_count = $active_count = $avg_da = 0;
    $editing_site = null;
}
?>

<div class="space-y-8">

  <!-- Overview Stats Row -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Publisher Sites</span>
        <span class="p-2.5 rounded-xl bg-blue-50 text-blue-600">
          <span class="material-symbols-outlined text-xl">language</span>
        </span>
      </div>
      <p class="mt-4 font-display text-3xl font-extrabold text-slate-900"><?= $total_count ?></p>
      <p class="mt-1 text-xs text-slate-500">Live verified editorial outlets</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active on Frontend</span>
        <span class="p-2.5 rounded-xl bg-green-50 text-green-600">
          <span class="material-symbols-outlined text-xl">check_circle</span>
        </span>
      </div>
      <p class="mt-4 font-display text-3xl font-extrabold text-green-600"><?= $active_count ?></p>
      <p class="mt-1 text-xs text-slate-500">Orderable by clients</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Average Authority</span>
        <span class="p-2.5 rounded-xl bg-purple-50 text-purple-600">
          <span class="material-symbols-outlined text-xl">trending_up</span>
        </span>
      </div>
      <p class="mt-4 font-display text-3xl font-extrabold text-purple-600">DA <?= $avg_da ?></p>
      <p class="mt-1 text-xs text-slate-500">High-trust organic domains</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Public Page</span>
        <span class="p-2.5 rounded-xl bg-amber-50 text-amber-600">
          <span class="material-symbols-outlined text-xl">visibility</span>
        </span>
      </div>
      <div class="mt-4">
        <a href="../curated-links-guest-posts-seo" target="_blank" class="inline-flex items-center gap-1.5 text-sm font-bold text-electric hover:underline">
          <span>View Outreach Service</span>
          <span class="material-symbols-outlined text-base">open_in_new</span>
        </a>
      </div>
      <p class="mt-1 text-xs text-slate-500">Preview live customer inventory</p>
    </div>
  </div>

  <!-- Form: Add or Edit Publisher Site -->
  <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:p-8 shadow-sm">
    <div class="flex items-center justify-between pb-6 border-b border-slate-100">
      <div>
        <h2 class="font-display text-lg font-bold text-slate-900">
          <?= $editing_site ? 'Edit Publisher Website: ' . e($editing_site['domain']) : 'Add New Publisher Website' ?>
        </h2>
        <p class="text-xs text-slate-500 mt-1">Configure pricing, metrics (DA/DR), monthly traffic, and niche categories for clients to order directly.</p>
      </div>
      <?php if ($editing_site): ?>
        <a href="guest-posts.php" class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
          &larr; Cancel Edit
        </a>
      <?php endif; ?>
    </div>

    <form method="POST" action="guest-posts.php" class="mt-6 space-y-6">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save_site">
      <input type="hidden" name="site_id" value="<?= (int)($editing_site['id'] ?? 0) ?>">

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Domain -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Website Domain <span class="text-red-500">*</span></label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 font-mono text-xs">https://</span>
            <input type="text" name="domain" required placeholder="apnews.com" value="<?= e($editing_site['domain'] ?? '') ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-20 pr-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
          </div>
          <span class="text-[11px] text-slate-400 mt-1 block">Root domain without protocol (e.g. apnews.com)</span>
        </div>

        <!-- Publication Name -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Publisher / Media Name <span class="text-red-500">*</span></label>
          <input type="text" name="name" required placeholder="Associated Press (AP News)" value="<?= e($editing_site['name'] ?? '') ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
          <span class="text-[11px] text-slate-400 mt-1 block">Display name shown to prospective clients</span>
        </div>

        <!-- Niche / Category -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Niche / Category <span class="text-red-500">*</span></label>
          <input type="text" name="niche" required placeholder="News & Global Media" value="<?= e($editing_site['niche'] ?? '') ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
          <span class="text-[11px] text-slate-400 mt-1 block">E.g. Healthcare, Technology, Business, News</span>
        </div>

      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

        <!-- Price -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Placement Price ($ USD) <span class="text-red-500">*</span></label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 font-bold text-sm">$</span>
            <input type="number" step="0.01" min="1" name="price" required placeholder="100.00" value="<?= e($editing_site['price'] ?? '') ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-4 py-2.5 text-sm font-bold text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
          </div>
        </div>

        <!-- Currency -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Currency</label>
          <select name="currency" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
            <option value="USD" <?= (($editing_site['currency'] ?? 'USD') === 'USD') ? 'selected' : '' ?>>USD ($)</option>
            <option value="GBP" <?= (($editing_site['currency'] ?? '') === 'GBP') ? 'selected' : '' ?>>GBP (£)</option>
            <option value="EUR" <?= (($editing_site['currency'] ?? '') === 'EUR') ? 'selected' : '' ?>>EUR (€)</option>
          </select>
        </div>

        <!-- Domain Authority (DA) -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Domain Authority (DA)</label>
          <input type="number" min="1" max="100" name="da" placeholder="75" value="<?= e($editing_site['da'] ?? '50') ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
        </div>

        <!-- Domain Rating (DR) -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Domain Rating (DR)</label>
          <input type="number" min="1" max="100" name="dr" placeholder="75" value="<?= e($editing_site['dr'] ?? '50') ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
        </div>

      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

        <!-- Organic Traffic -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Estimated Monthly Traffic</label>
          <input type="text" name="traffic" placeholder="1.2M+ Monthly" value="<?= e($editing_site['traffic'] ?? '100K+ Monthly') ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
        </div>

        <!-- Turnaround Time (TAT) -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Turnaround Time (TAT)</label>
          <input type="text" name="tat_days" placeholder="2-3 Days" value="<?= e($editing_site['tat_days'] ?? '2-3 Days') ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
        </div>

        <!-- Link Type -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Link Placement Type</label>
          <input type="text" name="link_type" placeholder="DoFollow In-Content" value="<?= e($editing_site['link_type'] ?? 'DoFollow In-Content') ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
        </div>

        <!-- Sort Order -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Sort Display Order</label>
          <input type="number" name="sort_order" placeholder="0" value="<?= (int)($editing_site['sort_order'] ?? 0) ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition">
        </div>

      </div>

      <!-- Description / Editorial Notes -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Editorial Guidelines &amp; Publisher Description</label>
        <textarea name="description" rows="2" placeholder="Brief notes on the publication guidelines, topical coverage, and link inclusion rules..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:border-electric focus:outline-none transition"><?= e($editing_site['description'] ?? '') ?></textarea>
      </div>

      <!-- Toggles & Status -->
      <div class="flex flex-wrap items-center gap-6 pt-2">
        <label class="inline-flex items-center gap-2 cursor-pointer">
          <input type="checkbox" name="is_featured" value="1" <?= (!empty($editing_site['is_featured'])) ? 'checked' : '' ?> class="rounded border-slate-300 text-electric focus:ring-blue-500 h-4 w-4">
          <span class="text-xs font-bold text-slate-700">Feature this publication (Highlight badge on frontend)</span>
        </label>

        <div class="flex items-center gap-2">
          <span class="text-xs font-bold text-slate-700">Display Status:</span>
          <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs">
            <input type="radio" name="status" value="active" <?= (($editing_site['status'] ?? 'active') === 'active') ? 'checked' : '' ?> class="text-electric">
            <span class="text-green-700 font-semibold">Active (Live)</span>
          </label>
          <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs ml-3">
            <input type="radio" name="status" value="inactive" <?= (($editing_site['status'] ?? '') === 'inactive') ? 'checked' : '' ?> class="text-slate-500">
            <span class="text-slate-500 font-semibold">Inactive (Hidden)</span>
          </label>
        </div>
      </div>

      <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
        <?php if ($editing_site): ?>
          <a href="guest-posts.php" class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">Cancel</a>
        <?php endif; ?>
        <button type="submit" class="btn-cta inline-flex items-center gap-2 rounded-xl px-6 py-2.5 text-xs font-bold shadow-md shadow-blue-500/20">
          <span class="material-symbols-outlined text-lg"><?= $editing_site ? 'save' : 'add' ?></span>
          <span><?= $editing_site ? 'Update Publisher Site' : 'Save Publisher Site' ?></span>
        </button>
      </div>
    </form>
  </div>

  <!-- Table: All Publisher Websites -->
  <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h3 class="font-display text-base font-bold text-slate-900">Current Publisher Inventory</h3>
        <p class="text-xs text-slate-500 mt-0.5">Manage pricing, status, and metrics for guest post outlets.</p>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-xs text-slate-500 font-medium">Quick count: <b><?= count($sites) ?> websites</b></span>
      </div>
    </div>

    <?php if (empty($sites)): ?>
      <div class="p-12 text-center text-slate-400">
        <span class="material-symbols-outlined text-4xl mb-2 text-slate-300">newspaper</span>
        <p class="text-sm">No publisher websites added yet. Use the form above to add your first site.</p>
      </div>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-semibold">
              <th class="py-3.5 px-6">Publisher &amp; Domain</th>
              <th class="py-3.5 px-4">Niche</th>
              <th class="py-3.5 px-4 text-center">DA / DR</th>
              <th class="py-3.5 px-4 text-center">Traffic &amp; TAT</th>
              <th class="py-3.5 px-4 text-right">Price (USD)</th>
              <th class="py-3.5 px-4 text-center">Status</th>
              <th class="py-3.5 px-6 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-slate-700">
            <?php foreach ($sites as $s): ?>
              <tr class="hover:bg-slate-50/50 transition">
                
                <!-- Publisher & Domain -->
                <td class="py-4 px-6">
                  <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 font-bold flex items-center justify-center shrink-0 uppercase text-xs">
                      <?= substr($s['domain'], 0, 2) ?>
                    </div>
                    <div>
                      <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-900 text-sm"><?= e($s['name']) ?></span>
                        <?php if ($s['is_featured']): ?>
                          <span class="rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 text-[10px] font-bold text-amber-700">FEATURED</span>
                        <?php endif; ?>
                      </div>
                      <a href="https://<?= e($s['domain']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-mono text-[11px] text-blue-600 hover:underline mt-0.5">
                        <span><?= e($s['domain']) ?></span>
                        <span class="material-symbols-outlined text-[13px]">open_in_new</span>
                      </a>
                    </div>
                  </div>
                </td>

                <!-- Niche -->
                <td class="py-4 px-4">
                  <span class="inline-block rounded-lg bg-slate-100 border border-slate-200 px-2.5 py-1 font-semibold text-slate-800 text-[11px]">
                    <?= e($s['niche']) ?>
                  </span>
                </td>

                <!-- Authority DA / DR -->
                <td class="py-4 px-4 text-center">
                  <div class="inline-flex items-center gap-1.5">
                    <span class="rounded-md bg-blue-50 border border-blue-200 px-2 py-0.5 font-mono font-bold text-blue-700 text-[11px]">
                      DA <?= (int)$s['da'] ?>
                    </span>
                    <span class="rounded-md bg-purple-50 border border-purple-200 px-2 py-0.5 font-mono font-bold text-purple-700 text-[11px]">
                      DR <?= (int)$s['dr'] ?>
                    </span>
                  </div>
                </td>

                <!-- Traffic & TAT -->
                <td class="py-4 px-4 text-center">
                  <div class="text-xs font-semibold text-slate-800"><?= e($s['traffic']) ?></div>
                  <div class="text-[10px] text-slate-400 mt-0.5">TAT: <?= e($s['tat_days']) ?></div>
                </td>

                <!-- Price -->
                <td class="py-4 px-4 text-right">
                  <span class="font-display font-bold text-base text-slate-900">
                    $<?= number_format((float)$s['price'], 0) ?>
                  </span>
                  <span class="text-[10px] text-slate-400 block"><?= e($s['currency']) ?></span>
                </td>

                <!-- Status -->
                <td class="py-4 px-4 text-center">
                  <form method="POST" action="guest-posts.php" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="toggle_status">
                    <input type="hidden" name="site_id" value="<?= $s['id'] ?>">
                    <button type="submit" title="Click to toggle status" class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-bold cursor-pointer transition <?= $s['status'] === 'active' ? 'bg-green-50 text-green-700 border border-green-200 hover:bg-green-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' ?>">
                      <span class="h-1.5 w-1.5 rounded-full <?= $s['status'] === 'active' ? 'bg-green-500' : 'bg-slate-400' ?>"></span>
                      <span><?= ucfirst($s['status']) ?></span>
                    </button>
                  </form>
                </td>

                <!-- Actions -->
                <td class="py-4 px-6 text-right">
                  <div class="flex items-center justify-end gap-2">
                    <a href="guest-posts.php?edit=<?= $s['id'] ?>" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition" title="Edit Site">
                      <span class="material-symbols-outlined text-lg">edit</span>
                    </a>
                    
                    <form method="POST" action="guest-posts.php" onsubmit="return confirm('Delete <?= addslashes($s['domain']) ?>?');" class="inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_site">
                      <input type="hidden" name="site_id" value="<?= $s['id'] ?>">
                      <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600 transition" title="Delete Site">
                        <span class="material-symbols-outlined text-lg">delete</span>
                      </button>
                    </form>
                  </div>
                </td>

              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

  </div>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>
