<?php
$pageTitle = 'Sign In';
require __DIR__ . '/../layouts/header-public.php';
?>

<div class="login-container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; background: var(--bg);">
    <div style="width: 100%; max-width: 400px;">
        <!-- Login Card -->
        <div class="section-card" style="border-radius: var(--radius-lg);">
            <div style="padding: 30px 20px;">
                <!-- Logo and Title -->
                <div style="text-align: center; margin-bottom: 32px;">
                    <img src="assets/img/safari-operator-logo.png" 
                         alt="Safari Operator" 
                         style="height: 200px; width: auto; margin-bottom: 2px;">
                    <h2 style="color: var(--text-primary); margin-bottom: 8px;">Welcome Back</h2>
                    <p style="color: var(--text-secondary); font-size: 15px;">Sign in to continue your safari planning</p>
                </div>

                <!-- Error Message -->
                <?php if (isset($error)): ?>
                <div class="toast error" style="margin-bottom: 24px; animation: slideDown 0.3s;">
                    <i data-lucide="alert-circle"></i>
                    <span style="flex: 1;"><?php echo htmlspecialchars($error); ?></span>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer; padding: 4px;">
                        <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                    </button>
                </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form method="POST" action="index.php?action=login" id="loginForm" onsubmit="return handleLogin(event)">
                    <!-- Email Field -->
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div style="position: relative;">
                            <i data-lucide="mail" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--text-muted);"></i>
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   value="admin@safari.com"
                                   required
                                   autocomplete="email"
                                   class="form-input"
                                   style="padding-left: 46px;">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <label class="form-label" style="margin-bottom: 0;">Password</label>
                            <a href="#" style="color: var(--primary); text-decoration: none; font-size: 13px; font-weight: 500;">Forgot?</a>
                        </div>
                        <div style="position: relative;">
                            <i data-lucide="lock" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--text-muted);"></i>
                            <input type="password" 
                                   name="password" 
                                   id="password"
                                   value="password"
                                   required
                                   autocomplete="current-password"
                                   class="form-input"
                                   style="padding-left: 46px; padding-right: 46px;">
                            <button type="button" 
                                    onclick="togglePassword()"
                                    style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 8px;">
                                <i data-lucide="eye" id="togglePasswordIcon" style="width: 18px; height: 18px; color: var(--text-muted);"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="loginButton" class="btn btn-primary" style="margin-top: 24px;">
                        <i data-lucide="log-in"></i>
                        Sign In
                    </button>

                    <!-- Demo Credentials -->
                    <div style="margin-top: 32px; text-align: center;">
                        <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">Demo Access</p>
                        <div style="display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">
                            <span class="badge">
                                <i data-lucide="mail"></i>
                                admin@safari.com
                            </span>
                            <span class="badge">
                                <i data-lucide="key"></i>
                                password
                            </span>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Copyright -->
        <p style="text-align: center; margin-top: 24px; font-size: 12px; color: var(--text-muted);">
            © <?php echo date('Y'); ?> Safari Operator. All rights reserved.
        </p>
    </div>
</div>

<script>
    function handleLogin(event) {
        event.preventDefault();
        
        const button = document.getElementById('loginButton');
        const originalHtml = button.innerHTML;
        
        // Show loading state
        button.innerHTML = '<i data-lucide="loader-2" class="spin"></i> Signing in...';
        button.disabled = true;
        lucide.createIcons();
        
        const form = event.target;
        const formData = new FormData(form);
        
        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (response.redirected) {
                window.location.href = response.url;
            } else {
                return response.text();
            }
        })
        .then(html => {
            if (html) {
                document.open();
                document.write(html);
                document.close();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Login failed. Please try again.');
            
            // Reset button
            button.innerHTML = originalHtml;
            button.disabled = false;
            lucide.createIcons();
        });
        
        return false;
    }
    
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.setAttribute('data-lucide', 'eye-off');
        } else {
            passwordInput.type = 'password';
            toggleIcon.setAttribute('data-lucide', 'eye');
        }
        lucide.createIcons();
    }
    
    // Initialize Lucide icons
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
        document.getElementById('email').focus();
        
        // Add spinner animation
        const style = document.createElement('style');
        style.textContent = `
            .spin {
                animation: spin 1s linear infinite;
            }
            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    });
</script>

<?php require __DIR__ . '/../layouts/footer-public.php'; ?>