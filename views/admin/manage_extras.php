<?php
$pageTitle = 'Extras';
require __DIR__ . '/../layouts/header.php';

$extras = $extras ?? [];

// Simple category mapping
$categoryMap = [
    'transport' => ['icon' => 'bus', 'label' => 'Transport', 'color' => '#1F6F78'],
    'activity' => ['icon' => 'zap', 'label' => 'Activity', 'color' => '#1F6F78'],
    'meal' => ['icon' => 'coffee', 'label' => 'Meal', 'color' => '#1F6F78'],
    'equipment' => ['icon' => 'package', 'label' => 'Gear', 'color' => '#1F6F78'],
    'other' => ['icon' => 'sparkles', 'label' => 'Other', 'color' => '#1F6F78']
];

$chargeLabels = [
    'per_person' => '/person',
    'per_vehicle' => '/vehicle',
    'per_day' => '/day',
    'per_night' => '/night',
    'per_trip' => '/trip',
    'fixed' => 'fixed'
];
?>

<!-- Simple Header with Chocolate -->
<div class="header-simple">
    <a href="index.php?action=dashboard" class="back-link">
        <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
    </a>
    <button class="btn-chocolate" onclick="toggleModal('addExtraModal')">
        <i data-lucide="plus" style="width: 18px;"></i>
        <span class="desktop-only">Add</span>
    </button>
</div>

<!-- Subtle Info -->
<p class="page-info" style="color: #666;">Special services and experiences for safaris</p>

<!-- Search -->
<div class="search-wrapper">
    <i data-lucide="search" class="search-icon" style="color: #2B1F1A;"></i>
    <input type="text" 
           id="searchExtras" 
           placeholder="Search extras..."
           class="search-input-simple"
           style="border-color: #E2E6E6;">
</div>

<!-- Simple Filter Row -->
<div class="filter-row" id="filterRow">
    <button class="filter-pill active" data-filter="all" onclick="setFilter('all')">All</button>
    <button class="filter-pill" data-filter="active" onclick="setFilter('active')">Active</button>
    <button class="filter-pill" data-filter="transport" onclick="setFilter('transport')">Transport</button>
    <button class="filter-pill" data-filter="activity" onclick="setFilter('activity')">Activities</button>
    <button class="filter-pill" data-filter="meal" onclick="setFilter('meal')">Meals</button>
    <button class="filter-pill" data-filter="equipment" onclick="setFilter('equipment')">Gear</button>
</div>

<!-- Extras List -->
<div id="extrasList" class="list-container">
    <?php if (empty($extras)): ?>
        <!-- Empty State -->
        <div class="empty-state-simple">
            <i data-lucide="sparkles" class="empty-icon" style="color: #1F6F78;"></i>
            <h3 style="color: #2B1F1A;">No extras yet</h3>
            <p class="empty-text" style="color: #666;">Add services like balloon safaris, bush dinners, etc.</p>
            <button class="btn-primary" onclick="toggleModal('addExtraModal')">
                <i data-lucide="plus"></i>
                Add Extra
            </button>
            
            <div class="examples-row">
                <span class="example-tag" style="background: #F6F8F8; color: #2B1F1A; border-color: #E2E6E6;">Hot Air Balloon</span>
                <span class="example-tag" style="background: #F6F8F8; color: #2B1F1A; border-color: #E2E6E6;">Bush Dinner</span>
                <span class="example-tag" style="background: #F6F8F8; color: #2B1F1A; border-color: #E2E6E6;">Photo Safari</span>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($extras as $extra): 
            $cat = $extra['category'] ?? 'other';
            $style = $categoryMap[$cat] ?? $categoryMap['other'];
            $chargeLabel = $chargeLabels[$extra['charge_basis'] ?? 'per_person'] ?? '';
        ?>
        <div class="list-item" 
             data-id="<?php echo $extra['id']; ?>"
             data-category="<?php echo $cat; ?>"
             data-status="<?php echo $extra['status'] ?? 'active'; ?>"
             data-name="<?php echo strtolower($extra['name'] ?? ''); ?>"
             style="border-color: #E2E6E6;">
            
            <div class="item-row">
                <div class="item-info">
                    <div class="item-icon" style="background: <?php echo ($extra['status'] ?? 'active') === 'active' ? '#E6F2F3' : '#F5F1E8'; ?>">
                        <i data-lucide="<?php echo $style['icon']; ?>" style="color: #1F6F78; width: 18px;"></i>
                    </div>
                    
                    <div class="item-details">
                        <h4 class="item-title" style="color: #2B1F1A;"><?php echo htmlspecialchars($extra['name'] ?? 'Unnamed'); ?></h4>
                        
                        <div class="item-tags">
                            <span class="tag" style="background: #E6F2F3; color: #1F6F78;">
                                <?php echo $style['label']; ?>
                            </span>
                            
                            <?php if (!empty($extra['price'])): ?>
                            <span class="tag-price" style="background: #F6F8F8; color: #2B1F1A;">
                                $<?php echo number_format($extra['price'], 0); ?><?php echo $chargeLabel; ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (!empty($extra['description'])): ?>
                        <div class="item-description" style="color: #666;">
                            <?php echo htmlspecialchars(substr($extra['description'], 0, 60)); ?>
                            <?php if (strlen($extra['description']) > 60) echo '...'; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="item-actions">
                    <span class="status-indicator status-<?php echo $extra['status'] ?? 'active'; ?>" 
                          style="<?php echo ($extra['status'] ?? 'active') === 'active' ? 'background: #E6F2F3; color: #1F6F78;' : 'background: #F5F1E8; color: #2B1F1A;'; ?>">
                        <?php echo ($extra['status'] ?? 'active') === 'active' ? 'Active' : 'Inactive'; ?>
                    </span>
                    
                    <button class="icon-btn" onclick="toggleItemMenu(<?php echo $extra['id']; ?>)" style="border-color: #E2E6E6;">
                        <i data-lucide="more-vertical" style="color: #2B1F1A;"></i>
                    </button>
                </div>
            </div>
            
            <!-- Hidden Menu -->
            <div id="menu-<?php echo $extra['id']; ?>" class="item-menu hidden" style="background: white; border-color: #E2E6E6;">
                <button onclick="editExtra(<?php echo $extra['id']; ?>)" style="color: #2B1F1A;">
                    <i data-lucide="edit-2" style="color: #1F6F78;"></i>
                    Edit
                </button>
                <button onclick="duplicateExtra(<?php echo $extra['id']; ?>)" style="color: #2B1F1A;">
                    <i data-lucide="copy" style="color: #1F6F78;"></i>
                    Duplicate
                </button>
                <button onclick="deleteExtra(<?php echo $extra['id']; ?>)" class="text-danger" style="color: #B33E3E;">
                    <i data-lucide="trash-2" style="color: #B33E3E;"></i>
                    Delete
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Simple Stats Bar -->
<?php if (!empty($extras)): ?>
<div class="stats-bar-simple" style="background: white; border-color: #E2E6E6;">
    <div>
        <span class="stat-value" style="color: #1F6F78;"><?php echo count($extras); ?></span>
        <span class="stat-label" style="color: #666;">total</span>
    </div>
    <div>
        <span class="stat-value" style="color: #1F6F78;"><?php echo count(array_filter($extras, fn($e) => ($e['status'] ?? '') === 'active')); ?></span>
        <span class="stat-label" style="color: #666;">active</span>
    </div>
    <div>
        <span class="stat-value" style="color: #1F6F78;">
            $<?php 
                $prices = array_column($extras, 'price');
                echo !empty($prices) ? number_format(min($prices), 0) : '0';
            ?>
        </span>
        <span class="stat-label" style="color: #666;">starting</span>
    </div>
</div>
<?php endif; ?>

<!-- Tip with Chocolate -->
<div class="tip-simple" style="background: #F6F8F8; border-color: #E2E6E6;">
    <i data-lucide="info" style="color: #1F6F78;"></i>
    <span style="color: #2B1F1A;">Tip: Extras appear in quotes and can be added per person or per vehicle</span>
</div>

<!-- Add Modal -->
<div id="addExtraModal" class="modal">
    <div class="modal-content" style="background: white;">
        <div class="modal-header" style="border-bottom-color: #E2E6E6;">
            <h2 style="color: #2B1F1A;">Add Extra</h2>
            <button class="close-btn" onclick="toggleModal('addExtraModal')">
                <i data-lucide="x" style="color: #666;"></i>
            </button>
        </div>
        
        <form id="addExtraForm" onsubmit="return saveExtra(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Name</label>
                    <input type="text" name="name" class="form-input" placeholder="e.g., Hot Air Balloon" required style="border-color: #E2E6E6;">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">Category</label>
                        <select name="category" class="form-input" required style="border-color: #E2E6E6;">
                            <option value="transport">Transport</option>
                            <option value="activity">Activity</option>
                            <option value="meal">Meal</option>
                            <option value="equipment">Gear</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">Charge by</label>
                        <select name="charge_basis" class="form-input" required id="addChargeBasis" style="border-color: #E2E6E6;">
                            <option value="per_person">Per person</option>
                            <option value="per_vehicle">Per vehicle</option>
                            <option value="per_day">Per day</option>
                            <option value="per_night">Per night</option>
                            <option value="per_trip">Per trip</option>
                            <option value="fixed">Fixed</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Price ($)</label>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <input type="number" name="price" step="0.01" min="0" class="form-input" style="border-color: #E2E6E6; flex: 1;" required>
                        <span class="price-unit" id="addUnit" style="background: #F6F8F8; color: #2B1F1A; border-color: #E2E6E6;">/person</span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Description <span style="color: #666;">(optional)</span></label>
                    <textarea name="description" rows="2" class="form-input" placeholder="Brief description..." style="border-color: #E2E6E6;"></textarea>
                </div>
            </div>
            
            <div class="modal-footer" style="border-top-color: #E2E6E6;">
                <button type="button" class="btn-outline" onclick="toggleModal('addExtraModal')" style="border-color: #E2E6E6; color: #2B1F1A;">Cancel</button>
                <button type="submit" class="btn-primary" style="background: #1F6F78; color: white;">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="modal modal-sm">
    <div class="modal-content" style="background: white;">
        <div class="modal-body text-center" style="padding: 32px;">
            <i data-lucide="alert-triangle" class="warning-icon" style="color: #B33E3E; width: 48px; height: 48px; margin-bottom: 16px;"></i>
            <h3 style="color: #2B1F1A; margin-bottom: 8px;">Delete extra?</h3>
            <p class="modal-text" id="deleteExtraName" style="color: #666;"></p>
            
            <div class="modal-actions" style="margin-top: 24px;">
                <button class="btn-outline" onclick="toggleDeleteModal(false)" style="border-color: #E2E6E6; color: #2B1F1A;">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    <input type="hidden" id="deleteExtraId" name="id">
                    <button type="submit" class="btn-danger" style="background: #B33E3E; color: white; border: none;">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Styles -->
<style>
/* Header */
.header-simple {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 4px;
    padding: 0 4px;
}

.back-link {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 30px;
    transition: background 0.2s ease;
}

.back-link:active {
    background: #E6F2F3;
}

.btn-chocolate {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 16px;
    background: #2B1F1A;
    border: none;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    color: white;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-chocolate:active {
    background: #1a1310;
    transform: scale(0.98);
}

.btn-chocolate i {
    color: white;
}

.page-info {
    color: #666;
    font-size: 14px;
    margin-bottom: 20px;
    padding: 0 4px;
}

/* Search */
.search-wrapper {
    position: relative;
    margin-bottom: 16px;
}

.search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: #2B1F1A;
}

.search-input-simple {
    width: 100%;
    padding: 14px 16px 14px 48px;
    border: 1px solid #E2E6E6;
    border-radius: 40px;
    font-size: 15px;
    background: white;
    color: #2B1F1A;
}

.search-input-simple:focus {
    outline: none;
    border-color: #1F6F78;
}

.search-input-simple::placeholder {
    color: #999;
}

/* Filter Row */
.filter-row {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 8px;
    margin-bottom: 16px;
    -webkit-overflow-scrolling: touch;
}

.filter-pill {
    padding: 8px 16px;
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 30px;
    font-size: 13px;
    color: #2B1F1A;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.2s ease;
}

.filter-pill.active {
    background: #1F6F78;
    border-color: #1F6F78;
    color: white;
}

.filter-pill:active {
    transform: scale(0.95);
}

/* List Container */
.list-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 20px;
}

.list-item {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    padding: 16px;
    position: relative;
}

.item-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.item-info {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
}

.item-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.item-details {
    flex: 1;
}

.item-title {
    font-size: 16px;
    font-weight: 500;
    margin: 0 0 6px;
    color: #2B1F1A;
}

.item-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 6px;
}

.tag {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
    background: #E6F2F3;
    color: #1F6F78;
}

.tag-price {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    background: #F6F8F8;
    color: #2B1F1A;
}

.item-description {
    font-size: 12px;
    color: #666;
    line-height: 1.4;
    margin-top: 4px;
}

.item-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.status-indicator {
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: 500;
}

.icon-btn {
    width: 36px;
    height: 36px;
    border: 1px solid #E2E6E6;
    background: white;
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.icon-btn:active {
    background: #E6F2F3;
}

.icon-btn i {
    color: #2B1F1A;
}

/* Item Menu */
.item-menu {
    position: absolute;
    right: 16px;
    top: 60px;
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    z-index: 10;
    min-width: 140px;
}

.item-menu button {
    width: 100%;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    background: none;
    border: none;
    border-bottom: 1px solid #E2E6E6;
    font-size: 13px;
    color: #2B1F1A;
    text-align: left;
    cursor: pointer;
    transition: background 0.2s ease;
}

.item-menu button:last-child {
    border-bottom: none;
}

.item-menu button:active {
    background: #E6F2F3;
}

.item-menu i {
    width: 16px;
    height: 16px;
}

.text-danger {
    color: #B33E3E !important;
}

.text-danger i {
    color: #B33E3E !important;
}

/* Stats Bar */
.stats-bar-simple {
    display: flex;
    justify-content: space-around;
    padding: 16px;
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    margin-bottom: 16px;
}

.stats-bar-simple > div {
    text-align: center;
}

.stats-bar-simple .stat-value {
    display: block;
    font-size: 18px;
    font-weight: 600;
    color: #1F6F78;
    line-height: 1.2;
}

.stats-bar-simple .stat-label {
    font-size: 11px;
    color: #666;
    text-transform: uppercase;
}

/* Tip */
.tip-simple {
    margin-top: 24px;
    padding: 12px 16px;
    background: #F6F8F8;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    border: 1px solid #E2E6E6;
}

.tip-simple i {
    color: #1F6F78;
}

.tip-simple span {
    color: #2B1F1A;
}

/* Empty State */
.empty-state-simple {
    text-align: center;
    padding: 48px 24px;
}

.empty-icon {
    width: 48px;
    height: 48px;
    color: #1F6F78;
    margin-bottom: 16px;
}

.empty-state-simple h3 {
    font-size: 18px;
    font-weight: 500;
    margin-bottom: 8px;
    color: #2B1F1A;
}

.empty-text {
    color: #666;
    font-size: 14px;
    margin-bottom: 24px;
}

.examples-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: center;
    margin-top: 24px;
}

.example-tag {
    padding: 6px 12px;
    background: #F6F8F8;
    border: 1px solid #E2E6E6;
    border-radius: 30px;
    font-size: 12px;
    color: #2B1F1A;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(4px);
    z-index: 1000;
    align-items: flex-end;
}

@media (min-width: 768px) {
    .modal {
        align-items: center;
        justify-content: center;
    }
}

.modal.show {
    display: flex;
}

.modal-content {
    background: white;
    border-radius: 24px 24px 0 0;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    animation: slideUp 0.3s ease;
}

@media (min-width: 768px) {
    .modal-content {
        border-radius: 24px;
        max-width: 500px;
    }
    
    .modal-sm .modal-content {
        max-width: 400px;
    }
}

.modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    background: white;
}

.modal-header h2 {
    font-size: 18px;
    font-weight: 500;
    margin: 0;
    color: #2B1F1A;
}

.close-btn {
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px;
    border-radius: 30px;
    transition: background 0.2s ease;
}

.close-btn:active {
    background: #E6F2F3;
}

.close-btn i {
    color: #666;
}

.modal-body {
    padding: 24px;
}

.modal-footer {
    padding: 20px 24px;
    border-top: 1px solid #E2E6E6;
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

/* Form Elements */
.form-group {
    margin-bottom: 16px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 16px;
}

.form-label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: #2B1F1A;
    margin-bottom: 6px;
}

.form-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #E2E6E6;
    border-radius: 12px;
    font-size: 15px;
    background: white;
    color: #2B1F1A;
}

.form-input:focus {
    outline: none;
    border-color: #1F6F78;
}

.form-input::placeholder {
    color: #999;
}

.price-unit {
    padding: 0 12px;
    color: #2B1F1A;
    font-size: 13px;
    background: #F6F8F8;
    height: 46px;
    display: flex;
    align-items: center;
    border-radius: 12px;
    border: 1px solid #E2E6E6;
}

/* Buttons */
.btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 24px;
    background: #1F6F78;
    border: none;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    color: white;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-primary:active {
    background: #185B62;
    transform: scale(0.98);
}

.btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 24px;
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    color: #2B1F1A;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-outline:active {
    background: #F6F8F8;
    transform: scale(0.98);
}

.btn-danger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 24px;
    background: #B33E3E;
    border: none;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    color: white;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-danger:active {
    background: #8f3232;
    transform: scale(0.98);
}

/* Hidden */
.hidden {
    display: none !important;
}

/* Desktop Only */
.desktop-only {
    display: none;
}

@media (min-width: 768px) {
    .desktop-only {
        display: inline;
    }
}

/* Animations */
@keyframes slideUp {
    from {
        transform: translateY(100%);
    }
    to {
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>

<script>
let currentFilter = 'all';

// Toggle item menu
function toggleItemMenu(id) {
    const menu = document.getElementById(`menu-${id}`);
    if (menu) {
        menu.classList.toggle('hidden');
        
        // Close other menus
        document.querySelectorAll('.item-menu').forEach(m => {
            if (m.id !== `menu-${id}`) {
                m.classList.add('hidden');
            }
        });
    }
}

// Close menus when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.item-actions')) {
        document.querySelectorAll('.item-menu').forEach(menu => {
            menu.classList.add('hidden');
        });
    }
});

// Filter functions
function setFilter(filter) {
    currentFilter = filter;
    
    document.querySelectorAll('.filter-pill').forEach(pill => {
        pill.classList.remove('active');
        if (pill.dataset.filter === filter) {
            pill.classList.add('active');
        }
    });
    
    filterItems();
}

function filterItems() {
    const searchTerm = document.getElementById('searchExtras')?.value.toLowerCase() || '';
    const items = document.querySelectorAll('.list-item');
    
    items.forEach(item => {
        let show = true;
        
        if (currentFilter !== 'all') {
            if (currentFilter === 'active' || currentFilter === 'inactive') {
                if (item.dataset.status !== currentFilter) show = false;
            } else {
                if (item.dataset.category !== currentFilter) show = false;
            }
        }
        
        if (searchTerm && !item.dataset.name.includes(searchTerm)) {
            show = false;
        }
        
        item.style.display = show ? 'block' : 'none';
    });
}

// Search debounce
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchExtras');
    if (searchInput) {
        let timer;
        searchInput.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(filterItems, 300);
        });
    }
    
    // Update unit label
    const chargeBasis = document.getElementById('addChargeBasis');
    const unitSpan = document.getElementById('addUnit');
    
    if (chargeBasis && unitSpan) {
        chargeBasis.addEventListener('change', function() {
            const units = {
                'per_person': '/person',
                'per_vehicle': '/vehicle',
                'per_day': '/day',
                'per_night': '/night',
                'per_trip': '/trip',
                'fixed': 'fixed'
            };
            unitSpan.textContent = units[this.value] || '/person';
        });
    }
    
    lucide.createIcons();
});

// Modal functions
function toggleModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.toggle('show');
        document.body.style.overflow = modal.classList.contains('show') ? 'hidden' : '';
    }
}

function toggleDeleteModal(show) {
    const modal = document.getElementById('deleteModal');
    if (show) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    } else {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }
}

// Save extra
async function saveExtra(event) {
    event.preventDefault();
    showLoader();
    
    const form = event.target;
    const formData = new FormData(form);
    
    try {
        const response = await fetch('index.php?action=create_extra', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            toggleModal('addExtraModal');
            form.reset();
            showNotification('success', 'Extra added successfully');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification('error', data.message || 'Failed to add extra');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to add extra');
    } finally {
        hideLoader();
    }
}

// Delete extra
function deleteExtra(id, name) {
    document.getElementById('deleteExtraName').textContent = name ? `"${name}" will be removed.` : 'This action cannot be undone.';
    document.getElementById('deleteExtraId').value = id;
    toggleDeleteModal(true);
}

document.getElementById('deleteForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const id = document.getElementById('deleteExtraId').value;
    showLoader();
    toggleDeleteModal(false);
    
    try {
        const response = await fetch('index.php?action=delete_extra', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}`
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Extra deleted');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification('error', data.message || 'Failed to delete');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to delete');
    } finally {
        hideLoader();
    }
});

// Helper functions
function showLoader() {
    const loader = document.getElementById('screenLoader');
    if (loader) loader.classList.remove('hidden');
}

function hideLoader() {
    const loader = document.getElementById('screenLoader');
    if (loader) loader.classList.add('hidden');
}

function showNotification(type, message) {
    if (typeof window.showNotification === 'function') {
        window.showNotification(type, message);
    }
}

function editExtra(id) {
    window.location.href = `index.php?action=edit_extra&id=${id}`;
}

function duplicateExtra(id) {
    window.location.href = `index.php?action=duplicate_extra&id=${id}`;
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>