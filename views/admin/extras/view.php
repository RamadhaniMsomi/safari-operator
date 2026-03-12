<?php
$pageTitle = 'Extra Details';
require __DIR__ . '/../../layouts/header.php';

if (!isset($extra) || empty($extra)) {
    header('Location: index.php?action=manage_extras');
    exit;
}

// Category styles
$categoryStyles = [
    'transport' => ['icon' => 'bus', 'bg' => '#E3F2FD', 'color' => '#0D47A1', 'label' => 'Transport'],
    'activity' => ['icon' => 'target', 'bg' => '#E8F5E9', 'color' => '#1B5E20', 'label' => 'Activity'],
    'meal' => ['icon' => 'utensils', 'bg' => '#FFF3E0', 'color' => '#BF360C', 'label' => 'Meal'],
    'equipment' => ['icon' => 'backpack', 'bg' => '#E0F7FA', 'color' => '#006064', 'label' => 'Equipment'],
    'other' => ['icon' => 'package', 'bg' => '#F3E5F5', 'color' => '#4A148C', 'label' => 'Other']
];

$category = $extra['category'] ?? 'other';
$style = $categoryStyles[$category] ?? $categoryStyles['other'];

// Charge basis labels
$chargeLabels = [
    'per_person' => 'Per person',
    'per_vehicle' => 'Per vehicle',
    'per_day' => 'Per day',
    'per_night' => 'Per night',
    'per_trip' => 'Per trip',
    'fixed' => 'Fixed price'
];

$basisExplanations = [
    'per_person' => 'Charged for each traveler',
    'per_vehicle' => 'Charged per safari vehicle',
    'per_day' => 'Charged per day of the trip',
    'per_night' => 'Charged per night of stay',
    'per_trip' => 'One-time charge per safari',
    'fixed' => 'Flat rate regardless of group size'
];
?>

<div class="view-container">
    
    <!-- Header with back button -->
    <div class="view-header">
        <a href="index.php?action=manage_extras" class="back-button">
            <i data-lucide="arrow-left"></i>
        </a>
        <div>
            <h1><?php echo htmlspecialchars($extra['name']); ?></h1>
            <div class="header-badges">
                <span class="category-badge" style="background: <?php echo $style['bg']; ?>; color: <?php echo $style['color']; ?>;">
                    <i data-lucide="<?php echo $style['icon']; ?>" style="width: 14px;"></i>
                    <?php echo $style['label']; ?>
                </span>
                
                <span class="status-badge <?php echo $extra['status']; ?>">
                    <i data-lucide="<?php echo $extra['status'] === 'active' ? 'check-circle' : 'pause-circle'; ?>" style="width: 14px;"></i>
                    <?php echo ucfirst($extra['status']); ?>
                </span>
            </div>
        </div>
    </div>
    
    <!-- Main detail card -->
    <div class="detail-card">
        
        <!-- Hero section - Price and icon -->
        <div class="hero-section">
            <div class="hero-icon" style="background: <?php echo $style['bg']; ?>;">
                <i data-lucide="<?php echo $style['icon']; ?>" style="width: 40px; height: 40px; color: <?php echo $style['color']; ?>;"></i>
            </div>
            
            <div class="hero-price">
                <span class="price-label">Current price</span>
                <div class="price-display">
                    <span class="price-amount">$<?php echo number_format($extra['price'], 2); ?></span>
                    <span class="price-basis">/ <?php echo $chargeLabels[$extra['charge_basis']] ?? str_replace('_', ' ', $extra['charge_basis']); ?></span>
                </div>
                
                <div class="price-explanation">
                    <i data-lucide="info" style="width: 14px;"></i>
                    <span><?php echo $basisExplanations[$extra['charge_basis']] ?? 'Charged based on selection'; ?></span>
                </div>
            </div>
        </div>
        
        <!-- Details grid -->
        <div class="details-section">
            
            <!-- Description - if exists -->
            <?php if (!empty($extra['description'])): ?>
            <div class="description-section">
                <div class="section-title">
                    <i data-lucide="file-text" style="color: var(--accent);"></i>
                    <span>Description</span>
                </div>
                <div class="description-content" style="border-left-color: <?php echo $style['color']; ?>;">
                    <?php echo nl2br(htmlspecialchars($extra['description'])); ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Key details grid -->
            <div class="details-grid">
                
                <!-- ID Card -->
                <div class="detail-item">
                    <div class="detail-label">
                        <i data-lucide="hash"></i>
                        ID
                    </div>
                    <div class="detail-value">
                        #<?php echo str_pad($extra['id'], 4, '0', STR_PAD_LEFT); ?>
                    </div>
                </div>
                
                <!-- Category Card -->
                <div class="detail-item">
                    <div class="detail-label">
                        <i data-lucide="folder"></i>
                        Category
                    </div>
                    <div class="detail-value" style="color: <?php echo $style['color']; ?>;">
                        <?php echo $style['label']; ?>
                    </div>
                </div>
                
                <!-- Created Date -->
                <?php if (isset($extra['created_at'])): ?>
                <div class="detail-item">
                    <div class="detail-label">
                        <i data-lucide="calendar"></i>
                        Created
                    </div>
                    <div class="detail-value">
                        <?php echo date('M d, Y', strtotime($extra['created_at'])); ?>
                        <span class="detail-time"><?php echo date('g:i A', strtotime($extra['created_at'])); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Last Updated -->
                <?php if (isset($extra['updated_at'])): ?>
                <div class="detail-item">
                    <div class="detail-label">
                        <i data-lucide="edit-3"></i>
                        Updated
                    </div>
                    <div class="detail-value">
                        <?php echo date('M d, Y', strtotime($extra['updated_at'])); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Usage info -->
            <div class="usage-info">
                <div class="usage-icon">
                    <i data-lucide="info"></i>
                </div>
                <div class="usage-content">
                    <span class="usage-title">Ready to use</span>
                    <p class="usage-text">
                        This extra can be added to any quote. 
                        <?php if ($extra['status'] === 'active'): ?>
                        It's currently <strong>active</strong> and available in quote forms.
                        <?php else: ?>
                        It's currently <strong>inactive</strong>. Enable it in edit to make it available.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Action buttons -->
    <div class="action-buttons">
        <a href="index.php?action=edit_extra&id=<?php echo $extra['id']; ?>" class="btn btn-primary">
            <i data-lucide="edit-2"></i>
            Edit Extra
        </a>
        
        <a href="index.php?action=manage_extras" class="btn btn-outline">
            <i data-lucide="arrow-left"></i>
            Back to List
        </a>
    </div>
    
    <!-- Delete option -->
    <div class="delete-section">
        <form method="POST" action="index.php?action=delete_extra" onsubmit="return confirm('Delete this extra? This action cannot be undone and may affect existing quotes.')">
            <input type="hidden" name="id" value="<?php echo $extra['id']; ?>">
            <button type="submit" class="delete-button">
                <i data-lucide="trash-2"></i>
                Delete this extra
            </button>
        </form>
        <p class="delete-warning">
            Only delete if you're sure — quotes using this extra will be affected
        </p>
    </div>
</div>

<!-- Styles -->
<style>
.view-container {
    max-width: 720px;
    margin: 0 auto;
    animation: fadeIn 0.3s ease;
}

.view-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 28px;
}

.back-button {
    width: 40px;
    height: 40px;
    border-radius: 30px;
    background: var(--card);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-secondary);
    transition: all 0.2s ease;
}

.back-button:active {
    background: var(--primary-light);
    color: var(--primary);
}

.view-header h1 {
    font-size: 1.6rem;
    font-weight: 700;
    margin: 0 0 8px;
    color: var(--text-primary);
}

.header-badges {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.category-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 14px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 14px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
}

.status-badge.active {
    background: var(--primary-light);
    color: var(--primary);
}

.status-badge.inactive {
    background: #FBE9E9;
    color: #B33E3E;
}

/* Detail Card */
.detail-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 28px;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    margin-bottom: 28px;
}

/* Hero Section */
.hero-section {
    padding: 32px 28px;
    background: linear-gradient(145deg, var(--card) 0%, var(--bg) 100%);
    display: flex;
    align-items: center;
    gap: 24px;
    flex-wrap: wrap;
    border-bottom: 1px solid var(--border);
}

.hero-icon {
    width: 80px;
    height: 80px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 4px solid var(--card);
    box-shadow: var(--shadow-sm);
}

.hero-price {
    flex: 1;
}

.price-label {
    font-size: 14px;
    color: var(--text-muted);
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}

.price-display {
    display: flex;
    align-items: baseline;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}

.price-amount {
    font-size: 48px;
    font-weight: 800;
    color: var(--primary);
    line-height: 1;
}

.price-basis {
    font-size: 18px;
    font-weight: 500;
    color: var(--text-muted);
}

.price-explanation {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 30px;
    font-size: 14px;
    color: var(--text-muted);
}

/* Details Section */
.details-section {
    padding: 28px;
}

/* Description */
.description-section {
    margin-bottom: 32px;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
}

.section-title i {
    width: 20px;
    height: 20px;
}

.section-title span {
    font-size: 16px;
    font-weight: 700;
    color: var(--text-primary);
}

.description-content {
    background: var(--bg);
    border-radius: 20px;
    padding: 20px;
    font-size: 15px;
    line-height: 1.6;
    color: var(--text-primary);
    border-left: 4px solid var(--primary);
}

/* Details Grid */
.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.detail-item {
    background: var(--bg);
    border-radius: 20px;
    padding: 18px;
}

.detail-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: var(--text-muted);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}

.detail-label i {
    width: 14px;
    height: 14px;
}

.detail-value {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
}

.detail-time {
    font-size: 12px;
    font-weight: normal;
    color: var(--text-muted);
    margin-left: 8px;
}

/* Usage Info */
.usage-info {
    margin-top: 24px;
    padding: 20px;
    background: #F5F1E8;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.usage-icon {
    width: 44px;
    height: 44px;
    background: var(--card);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.usage-icon i {
    width: 20px;
    height: 20px;
    color: var(--accent);
}

.usage-content {
    flex: 1;
}

.usage-title {
    font-weight: 700;
    color: var(--accent);
    display: block;
    margin-bottom: 2px;
}

.usage-text {
    font-size: 13px;
    color: var(--text-muted);
    margin: 0;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 28px;
}

.btn {
    padding: 14px 28px;
    border-radius: 40px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
    font-size: 14px;
    text-decoration: none;
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-primary:active {
    background: var(--primary-hover);
    transform: scale(0.98);
}

.btn-outline {
    background: var(--card);
    border: 1.5px solid var(--border);
    color: var(--text-primary);
}

.btn-outline:active {
    background: var(--primary-light);
    border-color: var(--primary);
    color: var(--primary);
}

.btn i {
    width: 16px;
    height: 16px;
}

/* Delete Section */
.delete-section {
    text-align: center;
    padding: 16px;
    border-top: 1px dashed var(--border);
}

.delete-button {
    background: none;
    border: none;
    color: #B33E3E;
    font-size: 13px;
    cursor: pointer;
    padding: 8px 16px;
    border-radius: 30px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}

.delete-button:active {
    background: #FBE9E9;
}

.delete-button i {
    width: 14px;
    height: 14px;
}

.delete-warning {
    font-size: 11px;
    color: var(--text-muted);
    margin-top: 8px;
}

/* Mobile optimizations */
@media (max-width: 640px) {
    .hero-section {
        flex-direction: column;
        text-align: center;
    }
    
    .price-display {
        justify-content: center;
    }
    
    .details-grid {
        grid-template-columns: 1fr;
    }
    
    .usage-info {
        flex-direction: column;
        text-align: center;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>