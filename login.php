<?php 
require_once __DIR__ . '/include/classes/session.php';
require_once __DIR__ . '/include/functions.php';

if ($session->logged_in) {
    if ($session->isAdmin()) {
        header("Location: /admin/index.php");
    } else {
        header("Location: /index.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign In — UNITY PEAK</title>
    <link rel="icon" href="/images/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --brand-navy: #0B1120;
            --brand-navy-light: #151F32;
            --brand-blue: #2563EB;
            --brand-blue-hover: #1D4ED8;
            --brand-violet: #7C3AED;
            --text-dark: #0F172A;
            --text-muted: #64748B;
            --surface-card: #FFFFFF;
            --surface-bg: #F8FAFC;
            --border-light: #E2E8F0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--brand-navy);
            background-image: 
                radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.18) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(124, 58, 237, 0.18) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: var(--text-dark);
        }

        .auth-container {
            width: 100%;
            max-width: 440px;
            background: var(--surface-card);
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            padding: 40px;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-logo img {
            height: 48px;
            width: auto;
        }

        .auth-heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-heading h1 {
            font-family: 'Sora', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--brand-navy);
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }

        .auth-heading p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            font-family: inherit;
            font-size: 0.95rem;
            border: 1.5px solid var(--border-light);
            border-radius: 10px;
            background-color: #F8FAFC;
            color: var(--brand-navy);
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--brand-blue);
            background-color: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #2563EB, #1D4ED8);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            font-family: 'Sora', sans-serif;
            cursor: pointer;
            box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.4);
            transition: all 0.2s ease;
            margin-top: 8px;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #1D4ED8, #1E40AF);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -5px rgba(37, 99, 235, 0.5);
        }

        .auth-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .auth-footer a {
            color: var(--brand-blue);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .error-badge {
            background: #FEE2E2;
            color: #991B1B;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #94A3B8;
            font-size: 0.85rem;
            text-decoration: none;
            margin-bottom: 20px;
            transition: color 0.2s ease;
        }

        .back-home:hover {
            color: var(--brand-blue);
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <a href="./" class="back-home"><i class="fa-solid fa-arrow-left"></i> Return to Unity Peak</a>
        
        <div class="auth-logo" style="display: flex; justify-content: center;">
            <a href="./" style="display: inline-flex; align-items: center; gap: 12px; text-decoration: none;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #2563EB, #7C3AED); padding: 1.5px; display: flex; align-items: center; justify-content: center;">
                    <div style="width: 100%; height: 100%; background: #0B1120; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <svg style="width: 28px; height: 28px;" viewBox="0 0 48 48" fill="none">
                            <polygon points="6,39 24,29 42,39 36,42 24,34 12,42" fill="#3B82F6" opacity="0.3"/>
                            <polygon points="24,6 6,38 24,28" fill="#2563EB"/>
                            <polygon points="24,6 42,38 24,28" fill="#7C3AED"/>
                            <polygon points="24,6 18,21 24,17 30,21" fill="#60A5FA"/>
                            <line x1="24" y1="6" x2="24" y2="28" stroke="#93C5FD" stroke-width="1.2" opacity="0.9"/>
                            <circle cx="24" cy="6" r="1.8" fill="#FFFFFF"/>
                        </svg>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; text-align: left;">
                    <div style="font-family: 'Sora', sans-serif; font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em; line-height: 1; color: #0B1120;">
                        UNITY <span style="background: linear-gradient(135deg, #2563EB, #7C3AED); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">PEAK</span>
                    </div>
                    <span style="font-size: 8px; font-weight: 700; letter-spacing: 0.22em; text-transform: uppercase; color: #64748B; margin-top: 4px;">Digital Agency &bull; UK</span>
                </div>
            </a>
        </div>

        <div class="auth-heading">
            <h1>Welcome Back</h1>
            <p>Sign in to access your Unity Peak client account</p>
        </div>

        <form action="process.php" method="post" id="loginForm">
            <div class="form-group">
                <label class="form-label" for="user">Username</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user input-icon"></i>
                    <input 
                        type="text" 
                        class="form-input" 
                        id="user"
                        name="user" 
                        placeholder="Enter your username" 
                        maxlength="30"
                        value="<?php if(isset($form)) echo e($form->value('user')); ?>"
                        required
                        autocomplete="username"
                    >
                </div>
                <?php if(isset($form) && $form->error("user")): ?>
                    <div class="error-badge">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo e($form->error("user")); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="pass">Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input 
                        type="password" 
                        class="form-input" 
                        id="pass"
                        name="pass" 
                        placeholder="Enter your password" 
                        maxlength="30"
                        value="<?php if(isset($form)) echo e($form->value('pass')); ?>"
                        required
                        autocomplete="current-password"
                    >
                </div>
                <?php if(isset($form) && $form->error("pass")): ?>
                    <div class="error-badge">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo e($form->error("pass")); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <button type="submit" name="sublogin" class="btn-submit">
                Sign In
            </button>
        </form>

        <div class="auth-footer">
            <p>New client? <a href="start-project">Start a Project</a> or <a href="signup">Create Account</a></p>
            <p style="margin-top: 14px; font-size: 0.8rem; color: #94A3B8;">&copy; <?php echo date('Y'); ?> UNITY PEAK. All rights reserved.</p>
        </div>
    </div>

</body>
</html>
