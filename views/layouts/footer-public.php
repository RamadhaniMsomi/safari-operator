<!-- Toast Notifications Container -->
<div id="toastContainer"></div>

<script>
    // Toast notification system - Safari style
    function showNotification(type, message) {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        const icon = type === 'success' ? 'check-circle' : 'alert-circle';
        
        toast.innerHTML = `
            <i data-lucide="${icon}"></i>
            <span style="flex: 1; color: var(--text-primary);">${message}</span>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer; padding: 4px; display: flex; align-items: center;">
                <i data-lucide="x" style="width: 16px; height: 16px; color: var(--text-muted);"></i>
            </button>
        `;
        
        container.appendChild(toast);
        
        // Initialize icons in the new toast
        if (typeof lucide !== 'undefined') {
            lucide.createIcons({
                elements: [toast]
            });
        }
        
        // Auto remove after 4 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                toast.style.transition = 'all 0.2s ease';
                setTimeout(() => toast.remove(), 200);
            }
        }, 4000);
    }

    // Loader functions
    function showScreenLoader() {
        const loader = document.getElementById('screenLoader');
        if (loader) {
            loader.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function hideScreenLoader() {
        const loader = document.getElementById('screenLoader');
        if (loader) {
            loader.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    // Initialize Lucide icons and event listeners
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
        // Hide loader when page is fully loaded
        hideScreenLoader();
        
        // Show loader on form submissions
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                // Don't show loader for AJAX submissions
                if (!this.hasAttribute('data-ajax')) {
                    showScreenLoader();
                }
            });
        });
        
        // Show loader on link clicks (except external links)
        document.querySelectorAll('a:not([href^="http"]):not([target="_blank"])').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href && !href.startsWith('#') && !href.startsWith('javascript:')) {
                    showScreenLoader();
                }
            });
        });
        
        // Handle back/forward cache
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                hideScreenLoader();
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            }
        });
        
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    });

    // Helper function for AJAX form submissions
    function submitAjaxForm(formId, callback) {
        const form = document.getElementById(formId);
        if (!form) return;
        
        const formData = new FormData(form);
        
        fetch(form.action || window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('success', data.message || 'Operation successful');
                if (callback) callback(data);
            } else {
                showNotification('error', data.message || 'An error occurred');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Network error. Please try again.');
        });
        
        return false;
    }

    // Format currency helper
    function formatCurrency(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount);
    }

    // Escape HTML helper
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Debounce helper for resize events
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Handle window resize with debounce
    window.addEventListener('resize', debounce(() => {
        // Re-initialize icons if needed (for responsive changes)
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }, 250));

    // Prevent pull-to-refresh on mobile
    let startY = 0;
    document.addEventListener('touchstart', e => {
        startY = e.touches[0].pageY;
    }, { passive: true });

    document.addEventListener('touchmove', e => {
        const scrollTop = window.scrollY;
        const touchY = e.touches[0].pageY;
        
        if (scrollTop === 0 && touchY > startY) {
            e.preventDefault();
        }
    }, { passive: false });

    // Add fade-out animation class
    function fadeOut(element, duration = 200) {
        element.style.transition = `opacity ${duration}ms ease`;
        element.style.opacity = '0';
        setTimeout(() => {
            if (element.parentNode) {
                element.remove();
            }
        }, duration);
    }
</script>

<?php if (isset($_SESSION['success_message'])): ?>
<script>
    showNotification('success', <?php echo json_encode($_SESSION['success_message']); ?>);
</script>
<?php 
unset($_SESSION['success_message']); 
endif; 
?>

<?php if (isset($_SESSION['error_message'])): ?>
<script>
    showNotification('error', <?php echo json_encode($_SESSION['error_message']); ?>);
</script>
<?php 
unset($_SESSION['error_message']); 
endif; 
?>

<!-- Re-initialize icons after session messages -->
<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>

</body>
</html>