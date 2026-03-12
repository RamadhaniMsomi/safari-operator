<?php
$pageTitle = 'Dashboard';
require __DIR__ . '/../layouts/header.php';

// Get counts for dashboard stats (keeping backend variables)
$quotesCount = $quotesCount ?? 0;
$parksCount = $parksCount ?? 0;
$accommodationsCount = $accommodationsCount ?? 0;
$extrasCount = $extrasCount ?? 0;

// Recent activity
$recentQuotes = $recentQuotes ?? [];
?>

<!-- Dashboard - Minimal Design -->
<div class="dashboard-container">

    <!-- Welcome Message - Simple -->
    <div class="welcome-section">
        <p class="text-muted" style="margin-bottom: 4px;"><?php echo date('l, F j'); ?></p>
        <h2 style="font-weight: 500;">Ready to create a safari?</h2>
        
        <!-- Quick Tip -->
        <div class="tip" style="margin-top: var(--space-lg);">
            <i data-lucide="compass"></i>
            <span>Tip: Start by adding parks, then accommodations to build your quote</span>
        </div>
    </div>

    <!-- Module Cards - Clean Grid -->
    <div style="margin-top: var(--space-xl);">
        <h3 style="margin-bottom: var(--space-md); font-weight: 500;">Modules</h3>
        <div class="modules-grid">
            <a href="index.php?action=manage_parks" class="module-card">
                <i data-lucide="tree-pine"></i>
                <span>Parks</span>
            </a>
            <a href="index.php?action=manage_vehicle" class="module-card">
                <i data-lucide="truck"></i>
                <span>Vehicles</span>
            </a>
            <a href="index.php?action=manage_staff" class="module-card">
                <i data-lucide="users"></i>
                <span>Staff</span>
            </a>
            <a href="index.php?action=manage_accommodations" class="module-card">
                <i data-lucide="building"></i>
                <span>Accommodation</span>
            </a>
            <a href="index.php?action=manage_extras" class="module-card">
                <i data-lucide="package-plus"></i>
                <span>Extras</span>
            </a>
            <?php if ($userRole === 'admin'): ?>
            <a href="index.php?action=pricing" class="module-card">
                <i data-lucide="tag"></i>
                <span>Pricing</span>
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Quotes Section -->
    <div style="margin-top: var(--space-2xl);">
        <div class="section-header">
            <h3>Recent Quotes</h3>
            <?php if (!empty($recentQuotes)): ?>
            <a href="index.php?action=list_quotes" class="btn btn-sm" style="padding: var(--space-sm) var(--space-md);">
                View all
                <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
            </a>
            <?php endif; ?>
        </div>

        <div class="section-card">
            <?php if (empty($recentQuotes)): ?>
                <!-- Empty State - Minimal -->
                <div style="text-align: center; padding: var(--space-2xl) var(--space-xl);">
                    <i data-lucide="file-text" style="width: 40px; height: 40px; color: var(--text-muted); margin-bottom: var(--space-md);"></i>
                    <p style="color: var(--text-secondary); margin-bottom: var(--space-lg);">No quotes yet</p>
                    <a href="index.php?action=create_quote" class="btn btn-primary btn-sm">
                        <i data-lucide="plus-circle"></i>
                        Create your first quote
                    </a>
                </div>
            <?php else: ?>
                <!-- Quote List - Clean -->
                <div style="display: flex; flex-direction: column;">
                    <?php foreach (array_slice($recentQuotes, 0, 5) as $quote): ?>
                    <a href="index.php?action=view_quote&id=<?php echo $quote['id']; ?>" style="display: flex; align-items: center; padding: var(--space-lg); text-decoration: none; color: inherit; border-bottom: 1px solid var(--border); gap: var(--space-md; transition: background 0.2s ease;" onmouseover="this.style.background='var(--primary-light)'" onmouseout="this.style.background='transparent'">
                        <div style="width: 36px; height: 36px; background: var(--primary-light); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <i data-lucide="file-text" style="width: 18px; height: 18px; color: var(--primary);"></i>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 500; color: var(--text-primary); margin-bottom: 2px;"><?php echo htmlspecialchars($quote['client_name']); ?></div>
                            <div style="display: flex; gap: var(--space-md); font-size: 12px; color: var(--text-muted);">
                                <span><?php echo date('M d', strtotime($quote['created_at'])); ?></span>
                                <span><?php echo $quote['number_of_people']; ?> pax</span>
                                <span><?php echo $quote['number_of_days']; ?> days</span>
                            </div>
                        </div>
                        <div style="font-weight: 500; color: var(--primary);">
                            $<?php echo number_format($quote['total_cost'] ?? 0, 0); ?>
                        </div>
                        <i data-lucide="chevron-right" style="width: 16px; height: 16px; color: var(--text-muted);"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
                
                <!-- Quick Tip for Quotes -->
                <div style="padding: var(--space-md) var(--space-lg); border-top: 1px solid var(--border); background: var(--bg);">
                    <div style="display: flex; align-items: center; gap: var(--space-sm); color: var(--text-secondary); font-size: 12px;">
                        <i data-lucide="info" style="width: 14px; height: 14px;"></i>
                        <span>Review extras and accommodations before finalizing quotes</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Actions - Minimal -->
    <div style="margin-top: var(--space-2xl); display: flex; gap: var(--space-md);">
        <a href="index.php?action=create_quote" class="btn btn-primary flex-1">
            <i data-lucide="plus-circle"></i>
            New Quote
        </a>
        <a href="index.php?action=list_quotes" class="btn flex-1">
            <i data-lucide="file-text"></i>
            View All
        </a>
    </div>

    <!-- Footer Note - Minimal -->
    <div style="margin-top: var(--space-2xl); text-align: center; color: var(--text-muted); font-size: 12px; display: flex; align-items: center; justify-content: center; gap: var(--space-sm);">
        <i data-lucide="compass" style="width: 12px; height: 12px;"></i>
        <span>Safari Operator · <?php echo date('Y'); ?></span>
    </div>
</div>

<!-- Minimal Dashboard Styles -->
<style>
.dashboard-container {
    max-width: 600px;
    margin: 0 auto;
    animation: fadeIn 0.3s ease;
}

.welcome-section {
    margin-bottom: var(--space-lg);
}

/* Hover states for desktop */
@media (min-width: 768px) {
    .module-card:hover {
        background: var(--primary-light);
        border-color: var(--primary);
    }
}

/* Small mobile adjustments */
@media (max-width: 380px) {
    .modules-grid {
        grid-template-columns: 1fr;
    }
    
    .content {
        padding: var(--space-lg);
    }
}
</style>

<script>
// Initialize Lucide icons
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>