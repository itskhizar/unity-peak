<?php
/**
 * UNITY PEAK - Global Helper Functions & Security Library
 */

if (!ob_get_level()) {
    ob_start();
}

if (!defined('DB_SERVER')) {
    require_once __DIR__ . '/classes/constants.php';
}
require_once __DIR__ . '/classes/session.php';

/**
 * Get MySQLi Database Connection
 *
 * @return mysqli|null
 */
function get_mysqli(): ?mysqli
{
    global $database;
    if ($database && is_object($database) && $database->connection instanceof mysqli) {
        return $database->connection;
    }
    return null;
}

/**
 * Get PDO Database Connection (Singleton)
 *
 * @return PDO
 */
function get_db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Attempt 2: 127.0.0.1 with live credentials
            if (DB_SERVER === 'localhost') {
                try {
                    $pdo = new PDO("mysql:host=127.0.0.1;dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, $options);
                } catch (Throwable $e_ip) {}
            }
            // Attempt 3: Localhost fallback
            if (!$pdo && defined('DB_NAME_LOCAL')) {
                try {
                    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME_LOCAL . ";charset=utf8mb4", DB_USER_LOCAL, DB_PASS_LOCAL, $options);
                } catch (Throwable $e2) {
                    try {
                        $pdo = new PDO("mysql:host=127.0.0.1;dbname=" . DB_NAME_LOCAL . ";charset=utf8mb4", DB_USER_LOCAL, DB_PASS_LOCAL, $options);
                    } catch (Throwable $e3) {}
                }
            }
            // Attempt 4: Root with DB_NAME (breetqyf_unity_peak)
            if (!$pdo) {
                try {
                    $pdo = new PDO("mysql:host=localhost;dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER_LOCAL, DB_PASS_LOCAL, $options);
                } catch (Throwable $e4) {
                    try {
                        $pdo = new PDO("mysql:host=127.0.0.1;dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER_LOCAL, DB_PASS_LOCAL, $options);
                    } catch (Throwable $e5) {
                        error_log("Database connection error: " . $e->getMessage());
                    }
                }
            }
        }
    }
    return $pdo;
}

/**
 * Escape output for HTML context (prevent XSS)
 *
 * @param mixed $value
 * @return string
 */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate or get CSRF token with Double Submit Cookie support
 *
 * @return string
 */
function csrf_token(): string
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        @session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    $token = $_SESSION['csrf_token'];
    if (!headers_sent() && (empty($_COOKIE['up_csrf']) || $_COOKIE['up_csrf'] !== $token)) {
        @setcookie('up_csrf', $token, time() + 86400, '/', '', false, false);
    }
    return $token;
}

/**
 * Output hidden CSRF input field
 *
 * @return string
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verify CSRF token
 *
 * @param string|null $token
 * @return bool
 */
function verify_csrf(?string $token = null): bool
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        @session_start();
    }
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    }
    $token = trim((string)$token);
    if ($token === '') {
        return false;
    }
    if (!empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    if (!empty($_SESSION['prev_csrf_token']) && hash_equals($_SESSION['prev_csrf_token'], $token)) {
        return true;
    }
    if (!empty($_COOKIE['up_csrf']) && hash_equals($_COOKIE['up_csrf'], $token)) {
        $_SESSION['csrf_token'] = $token;
        return true;
    }
    return false;
}

/**
 * Get Setting by Key with optional fallback
 *
 * @param string $key
 * @param string $default
 * @return string
 */
function get_setting(string $key, string $default = ''): string
{
    static $cached_settings = null;
    if ($cached_settings === null) {
        $cached_settings = [];
        try {
            $db = get_db();
            $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
            while ($row = $stmt->fetch()) {
                $cached_settings[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Exception $e) {
            error_log("Failed to load settings: " . $e->getMessage());
        }
    }
    return $cached_settings[$key] ?? $default;
}

/**
 * Update or insert a setting
 *
 * @param string $key
 * @param string $value
 * @return bool
 */
function set_setting(string $key, string $value): bool
{
    try {
        $db = get_db();
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        return $stmt->execute([$key, $value, $value]);
    } catch (Exception $e) {
        error_log("Failed to save setting: " . $e->getMessage());
        return false;
    }
}

/**
 * Set flash alert message
 *
 * @param string $type success|error|warning|info
 * @param string $message
 */
function set_flash(string $type, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash_messages'][$type][] = $message;
}

/**
 * Get and clear flash alert messages
 *
 * @param string|null $type
 * @return array
 */
function get_flash(?string $type = null): array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['flash_messages'])) {
        return [];
    }
    if ($type !== null) {
        $messages = $_SESSION['flash_messages'][$type] ?? [];
        unset($_SESSION['flash_messages'][$type]);
        return $messages;
    }
    $all = $_SESSION['flash_messages'];
    unset($_SESSION['flash_messages']);
    return $all;
}

/**
 * Generate URL-friendly slug
 *
 * @param string $text
 * @return string
 */
function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'item-' . time() : $text;
}

/**
 * Generate unique Project Reference Number (e.g. UP-2026-AB12)
 *
 * @return string
 */
function generate_project_ref(): string
{
    $year = date('Y');
    $random = strtoupper(bin2hex(random_bytes(2)));
    return "UP-{$year}-{$random}";
}

/**
 * Safe file upload handler
 *
 * @param array $file $_FILES['input_name']
 * @param string $subDirectory (e.g. 'attachments', 'services', 'team')
 * @param array $allowedExts
 * @param int $maxSizeBytes
 * @return array ['success' => bool, 'path' => string, 'filename' => string, 'error' => string]
 */
function safe_upload(array $file, string $subDirectory, array $allowedExts = [], int $maxSizeBytes = 10485760): array
{
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['success' => false, 'error' => 'Invalid file parameter'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server size limit',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds form size limit',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder on server',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the file upload',
        ];
        return ['success' => false, 'error' => $errors[$file['error']] ?? 'Unknown upload error'];
    }

    if ($file['size'] > $maxSizeBytes) {
        $mb = round($maxSizeBytes / (1024 * 1024));
        return ['success' => false, 'error' => "File size cannot exceed {$mb}MB"];
    }

    $originalName = basename($file['name']);
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    // Default safe extensions if none provided
    if (empty($allowedExts)) {
        $allowedExts = ['pdf', 'doc', 'docx', 'txt', 'zip', 'rar', 'jpg', 'jpeg', 'png', 'webp', 'gif'];
    }

    // Disallow dangerous executable extensions always
    $blocked = ['php', 'phtml', 'php3', 'php4', 'php5', 'php7', 'phps', 'phar', 'exe', 'bat', 'cmd', 'sh', 'js', 'vbs', 'cgi', 'pl'];
    if (in_array($extension, $blocked, true) || !in_array($extension, $allowedExts, true)) {
        return ['success' => false, 'error' => 'File type not permitted'];
    }

    // Verify MIME type using finfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    $allowedMimes = [
        'pdf'  => ['application/pdf'],
        'doc'  => ['application/msword'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'txt'  => ['text/plain'],
        'zip'  => ['application/zip', 'application/x-zip-compressed', 'multipart/x-zip'],
        'rar'  => ['application/x-rar-compressed', 'application/octet-stream'],
        'jpg'  => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png'  => ['image/png'],
        'webp' => ['image/webp'],
        'gif'  => ['image/gif']
    ];

    if (isset($allowedMimes[$extension]) && !in_array($mimeType, $allowedMimes[$extension], true)) {
        // Fallback check for safe image or text types
        if (strpos($mimeType, 'image/') !== 0 && $extension !== 'zip' && $extension !== 'rar') {
            return ['success' => false, 'error' => 'File content does not match its extension'];
        }
    }

    $uploadRoot = dirname(__DIR__) . '/uploads/' . trim($subDirectory, '/');
    if (!is_dir($uploadRoot)) {
        mkdir($uploadRoot, 0755, true);
    }

    $safeFileName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
    $targetPath = $uploadRoot . '/' . $safeFileName;
    $relativeDbPath = 'uploads/' . trim($subDirectory, '/') . '/' . $safeFileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => false, 'error' => 'Failed to save uploaded file'];
    }

    return [
        'success'       => true,
        'original_name' => $originalName,
        'saved_name'    => $safeFileName,
        'path'          => $targetPath,
        'relative_path' => $relativeDbPath,
        'size'          => $file['size'],
        'mime'          => $mimeType,
        'extension'     => $extension
    ];
}

/**
 * Require Admin Authentication or Redirect
 */
function require_admin(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check session or session class
    $isAdmin = false;
    if (isset($_SESSION['userlevel']) && (int)$_SESSION['userlevel'] === 9) {
        $isAdmin = true;
    } elseif (!empty($_SESSION['username'])) {
        // Verify userlevel directly in database
        try {
            $db = get_db();
            $stmt = $db->prepare("SELECT userlevel FROM users WHERE username = ? LIMIT 1");
            $stmt->execute([$_SESSION['username']]);
            $level = $stmt->fetchColumn();
            if ($level !== false && (int)$level === 9) {
                $_SESSION['userlevel'] = 9;
                $isAdmin = true;
            }
        } catch (Exception $e) {
            $isAdmin = false;
        }
    }

    if (!$isAdmin) {
        header("Location: /admin/login.php?msg=auth_required");
        exit;
    }
}

/**
 * Render Project Preview Cover (High-Fidelity Agency Mockup when image is absent)
 *
 * @param array $project
 * @return string
 */
function render_project_cover(array $project): string
{
    $image = $project['featured_image'] ?? '';
    if (!empty($image) && file_exists(dirname(__DIR__) . '/' . ltrim($image, '/'))) {
        $safeImg = e($image);
        $safeTitle = e($project['title'] ?? 'Unity Peak Project');
        return "<img src=\"{$safeImg}\" alt=\"{$safeTitle}\" loading=\"lazy\" decoding=\"async\" class=\"h-full w-full object-cover transition-transform duration-500 group-hover:scale-105\">";
    }

    $cat = strtolower($project['category'] ?? 'web');
    $icon = 'code';
    $gradFrom = '#1E3A8A';
    $gradTo = '#0B1120';
    $accentColor = '#38BDF8';
    $badgeText = 'WEB APPLICATION';

    if (strpos($cat, 'app') !== false || strpos($cat, 'mobile') !== false) {
        $icon = 'phone_iphone';
        $gradFrom = '#4338CA';
        $accentColor = '#818CF8';
        $badgeText = 'MOBILE PRODUCT';
    } elseif (strpos($cat, 'brand') !== false || strpos($cat, 'ui') !== false || strpos($cat, 'graphic') !== false) {
        $icon = 'palette';
        $gradFrom = '#6D28D9';
        $accentColor = '#C084FC';
        $badgeText = 'BRAND & UI SYSTEM';
    } elseif (strpos($cat, 'shop') !== false || strpos($cat, 'ecom') !== false) {
        $icon = 'shopping_bag';
        $gradFrom = '#0F766E';
        $accentColor = '#2DD4BF';
        $badgeText = 'COMMERCE PLATFORM';
    } elseif (strpos($cat, 'data') !== false || strpos($cat, 'bi') !== false) {
        $icon = 'analytics';
        $gradFrom = '#1D4ED8';
        $accentColor = '#60A5FA';
        $badgeText = 'DATA INTELLIGENCE';
    } elseif (strpos($cat, 'arch') !== false || strpos($cat, '3d') !== false) {
        $icon = 'architecture';
        $gradFrom = '#374151';
        $accentColor = '#94A3B8';
        $badgeText = 'SPATIAL & 3D';
    }

    $techString = $project['technologies'] ?? 'PHP, MySQL, Cloud';
    $techArr = array_slice(array_map('trim', explode(',', $techString)), 0, 3);
    $techBadges = '';
    foreach ($techArr as $t) {
        if (!empty($t)) {
            $techBadges .= "<span style=\"font-size: 9px; padding: 2px 7px; border-radius: 4px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); color: #E2E8F0; font-family: monospace;\">" . e($t) . "</span>";
        }
    }

    $iconSvg = render_service_icon($icon, 'h-6 w-6');

    $html = <<<HTML
    <div style="position: absolute; inset: 0; background: linear-gradient(145deg, {$gradFrom} 0%, {$gradTo} 85%); display: flex; flex-direction: column; justify-content: space-between; padding: 18px; overflow: hidden;" class="transition-transform duration-500 group-hover:scale-105">
      <!-- Ambient Grid & Glow -->
      <div style="position: absolute; inset: 0; background-image: radial-gradient(rgba(255,255,255,0.08) 1px, transparent 1px); background-size: 16px 16px; opacity: 0.6; pointer-events: none;"></div>
      <div style="position: absolute; top: -30px; right: -30px; width: 120px; height: 120px; border-radius: 50%; background: {$accentColor}; filter: blur(40px); opacity: 0.25; pointer-events: none;"></div>

      <!-- Mock Browser Header Bar -->
      <div style="position: relative; z-index: 2; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 8px;">
        <div style="display: flex; gap: 5px;">
          <span style="width: 7px; height: 7px; border-radius: 50%; background: #EF4444; opacity: 0.85;"></span>
          <span style="width: 7px; height: 7px; border-radius: 50%; background: #F59E0B; opacity: 0.85;"></span>
          <span style="width: 7px; height: 7px; border-radius: 50%; background: #10B981; opacity: 0.85;"></span>
        </div>
        <span style="font-size: 8px; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; color: {$accentColor}; font-family: 'Inter', sans-serif;">
          {$badgeText}
        </span>
      </div>

      <!-- Center Icon & Visual Blueprint -->
      <div style="position: relative; z-index: 2; text-align: center; margin: auto 0; padding: 10px 0;">
        <div style="display: inline-flex; width: 50px; height: 50px; border-radius: 14px; background: rgba(255,255,255,0.07); border: 1.5px solid rgba(255,255,255,0.15); align-items: center; justify-content: center; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.5); backdrop-filter: blur(8px); color: {$accentColor};">
          {$iconSvg}
        </div>
      </div>

      <!-- Bottom Tech Pills Bar -->
      <div style="position: relative; z-index: 2; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
        {$techBadges}
      </div>
    </div>
HTML;

    return $html;
}

/**
 * Format relative time (e.g. 2 hours ago)
 *
 * @param string $datetime
 * @return string
 */
function relative_time(string $datetime): string
{
    $timestamp = strtotime($datetime);
    if (!$timestamp) return $datetime;
    
    $diff = time() - $timestamp;
    if ($diff < 60) return "Just now";
    if ($diff < 3600) return floor($diff / 60) . " mins ago";
    if ($diff < 86400) return floor($diff / 3600) . " hours ago";
    if ($diff < 604800) return floor($diff / 86400) . " days ago";
    return date("M j, Y", $timestamp);
}

/**
 * Render crisp inline SVG icon for services & tech disciplines
 * Guarantees zero FOUT (flash of unstyled text) and no unrendered Material Symbol ligatures
 *
 * @param string $icon Name or keyword
 * @param string $class Tailwind classes
 * @return string Pure SVG element
 */
function render_service_icon(string $icon, string $class = "h-5 w-5"): string
{
    $clean = strtolower(trim($icon));
    
    switch ($clean) {
        case 'code':
        case 'website-development':
        case 'web':
        case 'devices':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>';
            
        case 'terminal':
        case 'web-application-development':
        case 'custom-software':
        case 'software':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
            
        case 'phone_iphone':
        case 'mobile-application-development':
        case 'mobile':
        case 'app':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>';
            
        case 'cloud_sync':
        case 'cloud-infrastructure-devops':
        case 'cloud':
        case 'devops':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>';
            
        case 'groups':
        case 'group_work':
        case 'dedicated-engineering-teams':
        case 'team':
        case 'squad':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>';
            
        case 'architecture':
        case 'architecture-design':
        case 'arch':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>';
            
        case 'chair':
        case 'interior-design':
        case 'interior':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>';
            
        case 'link':
        case 'curated-links-guest-posts-seo':
        case 'seo':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>';
            
        case 'smart_toy':
        case 'ai-automation-engines':
        case 'neurology':
        case 'ai':
        case 'automation':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>';
            
        case 'draw':
        case 'logo-and-brand-identity-design':
        case 'branding':
        case 'ui':
        case 'ux':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4 4 4 0 014-4c.73 0 1.4.2 2 .54V6a2 2 0 012-2h4a2 2 0 012 2v2.54A4 4 0 0121 17a4 4 0 01-4 4 4 4 0 01-4-4c0-.73.2-1.4.54-2H11.46c.34.6.54 1.27.54 2a4 4 0 01-4 4z"/></svg>';
            
        case 'palette':
        case 'graphic-design':
        case 'graphic':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
            
        case 'shopping_cart':
        case 'ecommerce-development':
        case 'ecommerce':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>';
            
        case 'shopping_bag':
        case 'ecommerce-account-management':
        case 'amazon':
        case 'account':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>';
            
        case 'hub':
        case 'data-science-and-analytics':
        case 'analytics':
        case 'data':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>';
            
        case 'account_balance':
        case 'bank':
        case 'fintech':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>';
            
        case 'precision_manufacturing':
        case 'robotics':
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>';
            
        default:
            return '<svg class="' . e($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>';
    }
}


