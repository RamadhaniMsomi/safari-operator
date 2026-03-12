<?php if ($isLoggedIn && $userRole !== 'guest'): ?>
            </div> <!-- Close content div -->
        </div> <!-- Close main content div -->

        <!-- Mobile Bottom Navigation - Minimal -->
        <nav class="bottom-nav">
            <a href="index.php?action=dashboard" class="nav-item <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
                <i data-lucide="layout-dashboard"></i>
                <span>Home</span>
            </a>
            <a href="index.php?action=create_quote" class="nav-item <?php echo $currentPage === 'create_quote' ? 'active' : ''; ?>">
                <i data-lucide="plus-circle"></i>
                <span>New</span>
            </a>
            <a href="index.php?action=list_quotes" class="nav-item <?php echo $currentPage === 'list_quotes' ? 'active' : ''; ?>">
                <i data-lucide="file-text"></i>
                <span>Quotes</span>
            </a>
        </nav>
    </div> <!-- Close page-wrapper -->
<?php endif; ?>

<script>
    // ===== TOAST NOTIFICATION SYSTEM =====
    function showNotification(type, message) {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        const icon = type === 'success' ? 'check-circle' : 'alert-circle';
        
        toast.innerHTML = `
            <i data-lucide="${icon}"></i>
            <span style="flex: 1;">${message}</span>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer; padding: 2px;">
                <i data-lucide="x" style="width: 16px; height: 16px; color: var(--text-muted);"></i>
            </button>
        `;
        
        container.appendChild(toast);
        lucide.createIcons();
        
        setTimeout(() => {
            if (toast.parentNode) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                toast.style.transition = 'all 0.2s ease';
                setTimeout(() => toast.remove(), 200);
            }
        }, 4000);
    }

    // ===== LOADER FUNCTIONS =====
    function showLoader() {
        const loader = document.getElementById('screenLoader');
        if (loader) {
            loader.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function hideLoader() {
        const loader = document.getElementById('screenLoader');
        if (loader) {
            loader.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    // ===== PAGE LOAD HANDLING =====
    document.addEventListener('DOMContentLoaded', function() {
        // Hide loader when page is loaded
        hideLoader();
        
        // Show loader on link clicks (except anchors and external)
        document.querySelectorAll('a:not([href^="#"]):not([target="_blank"])').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href && !href.startsWith('javascript:') && !this.hasAttribute('data-no-loader')) {
                    showLoader();
                }
            });
        });

        // Show loader on form submits
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                showLoader();
            });
        });

        // Initialize Lucide icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Prevent form resubmission
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        // Add subtle animation to cards
        document.querySelectorAll('.module-card, .section-card').forEach((el, index) => {
            el.style.animation = `slideUp 0.2s ease ${index * 0.05}s both`;
        });
    });

    // ===== BACK BUTTON HANDLING =====
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            hideLoader();
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
    });

    // ===== FORMAT HELPERS =====
    function formatCurrency(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount);
    }

    function formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
    }
</script>

<!-- Session Messages -->
<?php if (isset($_SESSION['success_message'])): ?>
<script>
    showNotification('success', <?php echo json_encode($_SESSION['success_message']); ?>);
</script>
<?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
<script>
    showNotification('error', <?php echo json_encode($_SESSION['error_message']); ?>);
</script>
<?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

</body>
</html>