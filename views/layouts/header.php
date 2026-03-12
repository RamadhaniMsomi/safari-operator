<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? 'Guest';
$userRole = $_SESSION['user_role'] ?? 'guest';
$currentAction = $_GET['action'] ?? 'dashboard';
$currentPage = $currentAction; // For mobile nav active state
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Safari Operator'); ?></title>

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* ===== DESIGN SYSTEM ===== */
        :root {
            /* Primary colors */
            --primary:rgb(107, 79, 48);
            --primary-dark:rgb(61, 35, 18);
            --primary-light: rgba(31, 111, 120, 0.08);
            
            /* Secondary accent */
            --accent: #C6A969;
            --accent-light: rgba(198, 169, 105, 0.08);
            
            /* Neutral colors */
            --black: #000000;
            --chocolate: #2B1F1A;
            --dark-gray: #333333;
            --bg: #F6F8F8;
            --card:rgb(255, 250, 241);
            --border: #E2E6E6;
            
            /* Text colors */
            --text-primary: #1F2D2F;
            --text-secondary: #5E6E71;
            --text-muted: #8A9B9E;
            --text-light: #FFFFFF;
            
            /* Shadows */
            --shadow-xs: 0 1px 2px rgba(0, 0, 0, 0.02);
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.02);
            --shadow-md: 0 4px 8px rgba(0, 0, 0, 0.02);
            
            /* Border radius */
            --radius-xs: 8px;
            --radius-sm: 12px;
            --radius-md: 16px;
            
            /* Spacing */
            --space-xs: 4px;
            --space-sm: 8px;
            --space-md: 12px;
            --space-lg: 16px;
            --space-xl: 20px;
            --space-2xl: 24px;
            --space-3xl: 32px;
            
            /* Safe area */
            --safe-bottom: env(safe-area-inset-bottom, 0px);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--text-primary);
            line-height: 1.5;
            font-size: 15px;
            -webkit-font-smoothing: antialiased;
            padding-bottom: calc(72px + var(--safe-bottom));
            min-height: 100vh;
            position: relative;
        }

        /* ===== TYPOGRAPHY ===== */
        h1 { 
            font-size: 24px; 
            font-weight: 600; 
            letter-spacing: -0.02em; 
            color: var(--text-primary);
        }
        
        h2 { 
            font-size: 20px; 
            font-weight: 600; 
            letter-spacing: -0.01em; 
        }
        
        h3 { 
            font-size: 16px; 
            font-weight: 600; 
            color: var(--text-primary);
        }
        
        .text-muted { 
            color: var(--text-secondary); 
            font-size: 14px; 
        }
        
        .text-small {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* ===== HEADER ===== */
        .app-header {
            background: var(--chocolate);
            padding: var(--space-xl) var(--space-xl) var(--space-lg);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .app-header h1 {
            color: var(--text-light);
            margin: 0 0 var(--space-xs);
            font-weight: 500;
            opacity: 0.95;
        }

        .app-header .subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            font-weight: 400;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .app-header .subtitle i {
            width: 16px;
            height: 16px;
        }

        /* ===== MAIN CONTENT ===== */
        .content {
            padding: var(--space-xl);
            max-width: 600px;
            margin: 0 auto;
        }

        /* ===== BOTTOM NAVIGATION ===== */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--card);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.98);
            border-top: 1px solid var(--border);
            padding: var(--space-sm) var(--space-xl) calc(var(--space-sm) + var(--safe-bottom));
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 100;
            box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.02);
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 500;
            gap: 4px;
            padding: var(--space-sm) var(--space-md);
            border-radius: var(--radius-sm);
            transition: all 0.2s ease;
            flex: 1;
            max-width: 80px;
        }

        .nav-item i {
            width: 22px;
            height: 22px;
            stroke-width: 1.8;
        }

        .nav-item.active {
            color: var(--primary);
        }

        .nav-item.active i {
            color: var(--primary);
        }

        .nav-item:active {
            background: var(--primary-light);
        }

        /* ===== MODULE CARDS ===== */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--space-md);
            margin-top: var(--space-lg);
        }

        .module-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: var(--space-lg) var(--space-md);
            text-decoration: none;
            color: var(--text-primary);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: var(--space-md);
            transition: all 0.2s ease;
            box-shadow: var(--shadow-xs);
        }

        .module-card i {
            width: 24px;
            height: 24px;
            color: var(--primary);
            stroke-width: 1.5;
        }

        .module-card span {
            font-weight: 500;
            font-size: 14px;
            text-align: center;
            color: var(--text-primary);
        }

        .module-card:active {
            background: var(--primary-light);
            border-color: var(--primary);
        }

        /* ===== SECTION CARDS ===== */
        .section-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            overflow: hidden;
            box-shadow: var(--shadow-xs);
        }

        .section-header {
            padding: var(--space-lg) var(--space-lg) var(--space-sm);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-header h3 {
            margin: 0;
            font-weight: 500;
        }

        .section-body {
            padding: var(--space-sm) var(--space-lg) var(--space-lg);
        }

        /* ===== FORMS ===== */
        .form-group {
            margin-bottom: var(--space-lg);
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: var(--space-xs);
        }

        .form-input {
            width: 100%;
            padding: var(--space-md) var(--space-lg);
            font-size: 15px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius-xs);
            color: var(--text-primary);
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .form-input:active {
            background: var(--primary-light);
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            padding: var(--space-md) var(--space-xl);
            font-size: 14px;
            font-weight: 500;
            border-radius: 40px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            background: var(--card);
            border: 1px solid var(--border);
            color: var(--text-primary);
            text-decoration: none;
        }

        .btn i {
            width: 18px;
            height: 18px;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--text-light);
            border: none;
        }

        .btn-primary:active {
            background: var(--primary-dark);
        }

        .btn-sm {
            padding: var(--space-sm) var(--space-lg);
            font-size: 13px;
        }

        .btn:active {
            transform: scale(0.98);
        }

        /* ===== BADGES ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: var(--space-xs) var(--space-md);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 500;
            background: var(--primary-light);
            color: var(--primary);
        }

        .badge i {
            width: 14px;
            height: 14px;
            margin-right: var(--space-xs);
        }

        /* ===== TOAST NOTIFICATIONS ===== */
        #toastContainer {
            position: fixed;
            top: var(--space-xl);
            left: var(--space-xl);
            right: var(--space-xl);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: var(--space-sm);
            pointer-events: none;
        }

        .toast {
            background: var(--card);
            border-left: 3px solid var(--primary);
            border-radius: var(--radius-xs);
            padding: var(--space-md) var(--space-lg);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: var(--space-md);
            animation: slideDown 0.2s ease;
            pointer-events: auto;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.98);
            font-size: 14px;
        }

        .toast i {
            width: 18px;
            height: 18px;
            color: var(--primary);
        }

        .toast.error {
            border-left-color: #DC2626;
        }

        .toast.error i {
            color: #DC2626;
        }

        /* ===== LOADER OVERLAY ===== */
        .loader-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            transition: opacity 0.2s ease;
        }

        .loader-dots {
            display: flex;
            gap: var(--space-sm);
        }

        .loader-dots span {
            width: 8px;
            height: 8px;
            background: var(--primary);
            border-radius: 50%;
            animation: pulse 0.8s ease infinite;
        }

        .loader-dots span:nth-child(2) {
            animation-delay: 0.2s;
            background: var(--accent);
        }

        .loader-dots span:nth-child(3) {
            animation-delay: 0.4s;
            background: var(--primary);
        }

        /* ===== UTILITY CLASSES ===== */
        .hidden { display: none !important; }
        .mt-2 { margin-top: var(--space-lg); }
        .mt-3 { margin-top: var(--space-xl); }
        .mb-1 { margin-bottom: var(--space-md); }
        .mb-2 { margin-bottom: var(--space-lg); }
        .mb-3 { margin-bottom: var(--space-xl); }
        .d-flex { display: flex; }
        .align-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-1 { gap: var(--space-sm); }
        .gap-2 { gap: var(--space-md); }
        .flex-1 { flex: 1; }
        .w-100 { width: 100%; }

        /* ===== TIPS ===== */
        .tip {
            background: var(--accent-light);
            border-radius: var(--radius-xs);
            padding: var(--space-md) var(--space-lg);
            margin: var(--space-lg) 0;
            display: flex;
            align-items: center;
            gap: var(--space-md);
            color: var(--text-secondary);
            font-size: 13px;
            border: 1px solid rgba(198, 169, 105, 0.2);
        }

        .tip i {
            width: 16px;
            height: 16px;
            color: var(--accent);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: scale(0.98);
            }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.7; }
        }

        .fade-out {
            animation: fadeOut 0.2s ease forwards;
        }

        .animate-slide-up {
            animation: slideUp 0.2s ease;
        }

        /* ===== RESPONSIVE ===== */
        @media (min-width: 768px) {
            .content {
                max-width: 1200px;
            }
            
            .modules-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>
</head>

<body>
    <!-- Loader Overlay -->
    <div class="loader-overlay hidden" id="screenLoader">
        <div class="loader-dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer"></div>

    <?php if ($isLoggedIn && $userRole !== 'guest'): ?>
        <!-- App Header - Chocolate Black -->
        <div class="app-header">
            <h1><?php echo htmlspecialchars($pageTitle ?? 'Dashboard'); ?></h1>
            <div class="subtitle">
                <i data-lucide="user"></i>
                <span><?php echo htmlspecialchars(explode(' ', $userName)[0]); ?></span>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Content will be injected here -->
        <?php else: ?>
            <!-- Public content (login page) -->
            <div class="content" style="padding-bottom: 0;">
        <?php endif; ?>