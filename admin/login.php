<?php
/**
 * UNITY PEAK - Admin Authentication Portal
 * Secure Administrator Sign In
 */
require_once __DIR__ . '/../include/classes/session.php';
require_once __DIR__ . '/../include/functions.php';

// If already logged in as admin, redirect to dashboard
if ($session->logged_in && $session->isAdmin()) {
    header("Location: index.php");
    exit;
}

$error = '';
$msg = trim($_GET['msg'] ?? '');
if ($msg === 'logged_out') {
    $info_msg = "You have been securely logged out.";
} elseif ($msg === 'auth_required') {
    $info_msg = "Please log in with administrative credentials.";
}

// Throttling attempts
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['last_attempt_time'] = time();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = "Session verification failed. Please try again.";
    } elseif ($_SESSION['login_attempts'] >= 5 && (time() - $_SESSION['last_attempt_time']) < 300) {
        $remaining = 300 - (time() - $_SESSION['last_attempt_time']);
        $error = "Too many failed attempts. Please wait {$remaining} seconds.";
    } else {
        $user = trim($_POST['username'] ?? '');
        $pass = trim($_POST['password'] ?? '');

        if (empty($user) || empty($pass)) {
            $error = "Please enter both username and password.";
        } else {
            $login_ok = $session->login($user, $pass);
            if ($login_ok && $session->isAdmin()) {
                $_SESSION['login_attempts'] = 0;
                session_regenerate_id(true);
                header("Location: index.php");
                exit;
            } else {
                $_SESSION['login_attempts']++;
                $_SESSION['last_attempt_time'] = time();
                $session->logout();
                $error = "Invalid username, password, or insufficient permissions.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Sign In | Unity Peak Portal</title>
  <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            navy: '#0B1120',
            midnight: '#070B14',
            surface: '#0F172A',
            electric: '#2563EB',
            violet: '#7C3AED',
            soft: '#F8FAFC',
            ink: '#0F172A',
            muted: '#64748B'
          },
          fontFamily: {
            display: ['Sora', 'Manrope', 'sans-serif'],
            sans: ['Inter', 'sans-serif']
          }
        }
      }
    }
  </script>
</head>
<body class="bg-[#0B1120] font-sans text-slate-100 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
  <!-- Subtle ambient gradients -->
  <div class="absolute -top-40 -left-40 h-96 w-96 rounded-full bg-electric/20 blur-3xl pointer-events-none"></div>
  <div class="absolute -bottom-40 -right-40 h-96 w-96 rounded-full bg-violet/20 blur-3xl pointer-events-none"></div>

  <div class="w-full max-w-md relative z-10">
    
    <!-- Brand Logo -->
    <div class="text-center mb-8">
      <a href="../index.php" class="inline-flex items-center gap-3.5 group select-none">
        <div class="relative flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-[1.5px] shadow-lg shadow-blue-500/25">
          <div class="flex h-full w-full items-center justify-center rounded-[14px] bg-[#0B1120]">
            <svg class="h-8 w-8" viewBox="0 0 48 48" fill="none">
              <polygon points="6,39 24,29 42,39 36,42 24,34 12,42" fill="#3B82F6" opacity="0.3"/>
              <polygon points="24,6 6,38 24,28" fill="#2563EB"/>
              <polygon points="24,6 42,38 24,28" fill="#7C3AED"/>
              <polygon points="24,6 18,21 24,17 30,21" fill="#60A5FA"/>
              <line x1="24" y1="6" x2="24" y2="28" stroke="#93C5FD" stroke-width="1.2" opacity="0.9"/>
              <circle cx="24" cy="6" r="1.8" fill="#FFFFFF"/>
            </svg>
          </div>
        </div>
        <div class="flex flex-col text-left">
          <div class="flex items-center gap-1 font-display text-2xl font-extrabold tracking-tight leading-none">
            <span class="text-white">UNITY</span>
            <span class="bg-gradient-to-r from-sky-400 via-blue-400 to-indigo-300 bg-clip-text text-transparent">PEAK</span>
          </div>
          <span class="mt-1 text-[9px] font-bold uppercase tracking-[0.25em] text-slate-400 leading-none">Management Portal &bull; UK</span>
        </div>
      </a>
    </div>

    <!-- Login Box -->
    <div class="rounded-3xl border border-white/10 bg-[#0F172A]/90 p-8 shadow-2xl backdrop-blur-xl">
      <h2 class="font-display text-xl font-bold text-white mb-1">Administrator Sign In</h2>
      <p class="text-xs text-slate-400 mb-6">Enter your authorized credentials to access the management portal.</p>

      <?php if (!empty($info_msg)): ?>
        <div class="mb-5 rounded-xl border border-blue-500/30 bg-blue-500/10 p-3.5 text-xs text-sky-300">
          <?= e($info_msg) ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($error)): ?>
        <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 p-3.5 text-xs text-red-400">
          <?= e($error) ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <div>
          <label class="block text-xs font-semibold text-slate-300 mb-2">Username</label>
          <div class="relative">
            <span class="material-symbols-outlined absolute left-3.5 top-3 text-slate-400 text-lg">person</span>
            <input type="text" name="username" required value="<?= e($_POST['username'] ?? '') ?>" placeholder="admin" class="w-full rounded-xl border border-white/10 bg-white/5 pl-10 pr-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-electric focus:ring-1 focus:ring-electric focus:outline-none transition">
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-300 mb-2">Password</label>
          <div class="relative">
            <span class="material-symbols-outlined absolute left-3.5 top-3 text-slate-400 text-lg">lock</span>
            <input type="password" name="password" required placeholder="••••••••" class="w-full rounded-xl border border-white/10 bg-white/5 pl-10 pr-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-electric focus:ring-1 focus:ring-electric focus:outline-none transition">
          </div>
        </div>

        <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-electric to-violet py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:brightness-110 mt-2">
          Sign In to Portal
        </button>
      </form>

      <div class="mt-6 border-t border-white/5 pt-4 text-center">
        <a href="../index.php" class="text-xs text-slate-400 hover:text-white transition-colors">
          &larr; Return to Public Website
        </a>
      </div>
    </div>

  </div>
</body>
</html>
