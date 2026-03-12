<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Safari Operator'); ?></title>
    
    <!-- Inter font - cleaner than Mona Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons (outline only) -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Safari-inspired CSS - Calm, minimal, mobile-first -->
    <style>
        /* Design System - Safari Turquoise & Sand */
        :root {
            --primary: #1F6F78;
            --primary-hover: #185B62;
            --primary-light: #E6F2F3;
            --accent: #C6A969;
            --accent-hover: #B39557;
            --accent-light: #F5F1E8;
            --bg: #F6F8F8;
            --card: #FFFFFF;
            --border: #E2E6E6;
            --text-primary: #1F2D2F;
            --text-secondary: #5E6E71;
            --text-muted: #8A9B9E;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.02);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.03);
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 24px;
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
            min-height: 100vh;
        }

        /* Typography */
        h1 { font-size: 28px; font-weight: 700; letter-spacing: -0.02em; }
        h2 { font-size: 22px; font-weight: 600; letter-spacing: -0.01em; }
        h3 { font-size: 18px; font-weight: 600; }
        .text-muted { color: var(--text-secondary); }

        /* Apple-style Loader */
        #screenLoader {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 16px;
        }

        .loader-dots {
            display: flex;
            gap: 8px;
        }

        .loader-dots span {
            width: 12px;
            height: 12px;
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

        @keyframes pulse {
            0%, 100% { 
                transform: scale(1);
                opacity: 1;
            }
            50% { 
                transform: scale(1.3);
                opacity: 0.7;
            }
        }

        /* Toast Notifications - Primer style */
        #toastContainer {
            position: fixed;
            top: 20px;
            left: 20px;
            right: 20px;
            z-index: 10000;
            display: flex;
            flex-direction: column;
            gap: 8px;
            pointer-events: none;
        }

        .toast {
            background: var(--card);
            border-left: 4px solid var(--primary);
            border-radius: var(--radius-sm);
            padding: 16px 20px;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
            pointer-events: auto;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid var(--border);
        }

        .toast i {
            width: 20px;
            height: 20px;
            color: var(--primary);
        }

        .toast.success {
            border-left-color: var(--primary);
        }

        .toast.success i {
            color: var(--primary);
        }

        .toast.error {
            border-left-color: #DC2626;
        }

        .toast.error i {
            color: #DC2626;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 8px;
            letter-spacing: 0.02em;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            font-size: 16px;
            background: var(--card);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text-primary);
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 24px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 40px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            background: var(--card);
            border: 1.5px solid var(--border);
            color: var(--text-primary);
        }

        .btn i {
            width: 20px;
            height: 20px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary:active {
            background: var(--primary-hover);
            transform: scale(0.98);
        }

        .btn:active {
            transform: scale(0.98);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
            background: var(--primary-light);
            color: var(--primary);
            gap: 6px;
        }

        .badge i {
            width: 14px;
            height: 14px;
        }

        /* Cards */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
        }

        /* Utility Classes */
        .hidden {
            display: none !important;
        }

        .text-center {
            text-align: center;
        }

        .mt-4 {
            margin-top: 24px;
        }

        .mb-2 {
            margin-bottom: 12px;
        }

        .mb-4 {
            margin-bottom: 24px;
        }

        /* Mobile optimizations */
        @media (max-width: 380px) {
            body {
                font-size: 14px;
            }
            
            .toast {
                padding: 14px 16px;
            }
        }
    </style>
</head>
<body>
    <!-- Apple-style Loader -->
    <div id="screenLoader">
        <div class="loader-dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <p style="color: var(--text-secondary); font-size: 14px; margin-top: 8px;">Loading...</p>
    </div>

    <style>
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>