<?php
$pageTitle = 'Edit Extra';
require __DIR__ . '/../../layouts/header.php';

if (!isset($extra) || empty($extra)) {
    header('Location: index.php?action=manage_extras');
    exit;
}

// Category styles
$categoryStyles = [
    'transport' => ['bg' => '#E3F2FD', 'color' => '#0D47A1'],
    'activity' => ['bg' => '#E8F5E9', 'color' => '#1B5E20'],
    'meal' => ['bg' => '#FFF3E0', 'color' => '#BF360C'],
    'equipment' => ['bg' => '#E0F7FA', 'color' => '#006064'],
    'other' => ['bg' => '#F3E5F5', 'color' => '#4A148C']
];
$category = $extra['category'] ?? 'other';
$style = $categoryStyles[$category] ?? $categoryStyles['other'];
?>

<div class="form-container">
    
    <!-- Header with back button -->
    <div class="form-header">
        <a href="index.php?action=manage_extras" class="back-button">
            <i data-lucide="arrow-left"></i>
        </a>
        <div>
            <h1>Edit extra</h1>
            <p class="text-muted">
                <span class="id-badge">ID: <?php echo $extra['id']; ?></span>
                Update details for this service
            </p>
        </div>
    </div>
    
    <!-- Status banner -->
    <div class="status-banner <?php echo $extra['status'] === 'active' ? 'active' : 'inactive'; ?>">
        <div class="status-icon">
            <i data-lucide="<?php echo $extra['status'] === 'active' ? 'check-circle' : 'pause-circle'; ?>"></i>
        </div>
        <div class="status-content">
            <span class="status-title">
                This extra is currently <?php echo $extra['status'] === 'active' ? 'active' : 'inactive'; ?>
            </span>
            <p class="status-description">
                <?php echo $extra['status'] === 'active' 
                    ? 'Active extras appear in quote forms and can be added to trips.' 
                    : 'Inactive extras are hidden from quote forms but existing quotes are unaffected.'; ?>
            </p>
        </div>
    </div>
    
    <!-- Edit form card -->
    <div class="form-card">
        
        <form method="POST" action="" id="editExtraForm">
            
            <!-- Service name -->
            <div class="form-group">
                <label class="form-label">
                    <i data-lucide="tag" style="color: var(--primary);"></i>
                    Service name
                    <span class="required">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       value="<?php echo htmlspecialchars($extra['name']); ?>"
                       required
                       class="form-input"
                       id="editName">
                <p class="help-text">
                    <i data-lucide="pencil"></i>
                    Edit the name if needed — quotes will reflect the updated name
                </p>
            </div>
            
            <!-- Two-column for category and charge basis -->
            <div class="form-row">
                
                <!-- Category -->
                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="folder" style="color: var(--accent);"></i>
                        Category
                        <span class="required">*</span>
                    </label>
                    <select name="category" id="editCategory" required class="form-select">
                        <option value="transport" <?php echo $extra['category'] == 'transport' ? 'selected' : ''; ?>>Transport</option>
                        <option value="activity" <?php echo $extra['category'] == 'activity' ? 'selected' : ''; ?>>Activity</option>
                        <option value="meal" <?php echo $extra['category'] == 'meal' ? 'selected' : ''; ?>>Meal</option>
                        <option value="equipment" <?php echo $extra['category'] == 'equipment' ? 'selected' : ''; ?>>Equipment</option>
                        <option value="other" <?php echo $extra['category'] == 'other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                
                <!-- Charge basis -->
                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="calculator" style="color: var(--primary);"></i>
                        Charge by
                        <span class="required">*</span>
                    </label>
                    <select id="edit_charge_basis" name="charge_basis" required class="form-select">
                        <option value="per_person" <?php echo $extra['charge_basis'] == 'per_person' ? 'selected' : ''; ?>>Per person</option>
                        <option value="per_vehicle" <?php echo $extra['charge_basis'] == 'per_vehicle' ? 'selected' : ''; ?>>Per vehicle</option>
                        <option value="per_day" <?php echo $extra['charge_basis'] == 'per_day' ? 'selected' : ''; ?>>Per day</option>
                        <option value="per_night" <?php echo $extra['charge_basis'] == 'per_night' ? 'selected' : ''; ?>>Per night</option>
                        <option value="per_trip" <?php echo $extra['charge_basis'] == 'per_trip' ? 'selected' : ''; ?>>Per trip</option>
                        <option value="fixed" <?php echo $extra['charge_basis'] == 'fixed' ? 'selected' : ''; ?>>Fixed price</option>
                    </select>
                </div>
            </div>
            
            <!-- Price field -->
            <div class="form-group">
                <label class="form-label">
                    <i data-lucide="dollar-sign" style="color: var(--primary);"></i>
                    Price
                    <span class="required">*</span>
                </label>
                
                <div class="price-input-group">
                    <div class="price-input-wrapper">
                        <span class="currency-symbol">$</span>
                        <input type="number" 
                               id="edit_price"
                               name="price" 
                               step="0.01" 
                               min="0"
                               value="<?php echo number_format($extra['price'], 2); ?>"
                               required
                               class="form-input price-input">
                    </div>
                    
                    <div class="price-unit" id="edit_priceUnit">
                        per unit
                    </div>
                </div>
                
                <p id="edit_priceHelper" class="help-text">
                    <i data-lucide="info"></i>
                    Update the price if rates have changed
                </p>
            </div>
            
            <!-- Description field -->
            <div class="form-group">
                <label class="form-label">
                    <i data-lucide="file-text" style="color: var(--accent);"></i>
                    Description
                    <span class="optional">(optional)</span>
                </label>
                <textarea name="description" 
                          id="editDescription"
                          rows="4"
                          placeholder="Describe what's included, any special notes, or requirements..."
                          class="form-input"><?php echo htmlspecialchars($extra['description'] ?? ''); ?></textarea>
            </div>
            
            <!-- Status selection -->
            <div class="form-group">
                <label class="form-label">
                    <i data-lucide="toggle-left" style="color: var(--primary);"></i>
                    Status
                    <span class="required">*</span>
                </label>
                
                <div class="status-toggle">
                    <label class="status-option <?php echo $extra['status'] == 'active' ? 'selected' : ''; ?>">
                        <input type="radio" name="status" value="active" <?php echo $extra['status'] == 'active' ? 'checked' : ''; ?>>
                        <i data-lucide="check-circle"></i>
                        <span>Active</span>
                    </label>
                    
                    <label class="status-option <?php echo $extra['status'] == 'inactive' ? 'selected' : ''; ?>">
                        <input type="radio" name="status" value="inactive" <?php echo $extra['status'] == 'inactive' ? 'checked' : ''; ?>>
                        <i data-lucide="pause-circle"></i>
                        <span>Inactive</span>
                    </label>
                </div>
                
                <p class="help-text">
                    <i data-lucide="info"></i>
                    Inactive extras won't appear in new quotes but remain in existing ones
                </p>
            </div>
            
            <!-- Metadata -->
            <div class="metadata-section">
                <div class="metadata-item">
                    <i data-lucide="calendar"></i>
                    <span>Created: <?php echo isset($extra['created_at']) ? date('M d, Y', strtotime($extra['created_at'])) : 'N/A'; ?></span>
                </div>
                <div class="metadata-item">
                    <i data-lucide="edit-3"></i>
                    <span>Last updated: <?php echo isset($extra['updated_at']) ? date('M d, Y', strtotime($extra['updated_at'])) : 'N/A'; ?></span>
                </div>
            </div>
            
            <!-- Action buttons -->
            <div class="form-actions">
                <a href="index.php?action=manage_extras" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save"></i>
                    Update Extra
                </button>
            </div>
        </form>
    </div>
    
    <!-- Friendly note -->
    <div class="form-footer-note">
        <i data-lucide="heart" style="color: var(--accent);"></i>
        <span>Changes will be reflected immediately in quote forms</span>
    </div>
</div>

<!-- Styles -->
<style>
.form-container {
    max-width: 680px;
    margin: 0 auto;
    animation: fadeIn 0.3s ease;
}

.form-header {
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

.form-header h1 {
    font-size: 1.6rem;
    font-weight: 700;
    margin: 0 0 4px;
    color: var(--text-primary);
}

.id-badge {
    background: var(--primary-light);
    color: var(--primary);
    padding: 4px 12px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    margin-right: 8px;
}

/* Status Banner */
.status-banner {
    border-radius: 20px;
    padding: 16px 20px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.status-banner.active {
    background: var(--primary-light);
    border: 1px solid #D4E6DD;
}

.status-banner.inactive {
    background: #FBE9E9;
    border: 1px solid #F5C6CB;
}

.status-icon {
    width: 40px;
    height: 40px;
    background: var(--card);
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.status-icon i {
    width: 20px;
    height: 20px;
}

.status-banner.active .status-icon i {
    color: var(--primary);
}

.status-banner.inactive .status-icon i {
    color: #B33E3E;
}

.status-title {
    font-weight: 700;
    display: block;
    margin-bottom: 2px;
}

.status-banner.active .status-title {
    color: var(--primary);
}

.status-banner.inactive .status-title {
    color: #B33E3E;
}

.status-description {
    font-size: 13px;
    color: var(--text-secondary);
    margin: 0;
}

/* Form Card */
.form-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 28px;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.form-card form {
    padding: 28px 24px;
}

.form-group {
    margin-bottom: 24px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--text-primary);
}

.form-label i {
    width: 16px;
    height: 16px;
}

.required {
    color: #B33E3E;
    margin-left: 4px;
}

.optional {
    color: var(--text-muted);
    font-weight: normal;
    margin-left: 4px;
    font-size: 13px;
}

.form-input, .form-select {
    width: 100%;
    padding: 14px 18px;
    border: 1.5px solid var(--border);
    border-radius: 18px;
    font-size: 16px;
    background: var(--bg);
    transition: all 0.2s ease;
    font-family: inherit;
}

.form-input:focus, .form-select:focus {
    outline: none;
    border-color: var(--primary);
    background: var(--card);
    box-shadow: 0 0 0 4px var(--primary-light);
}

.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%235E6E71' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    padding-right: 44px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.help-text {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 8px;
    margin-left: 6px;
}

.help-text i {
    width: 12px;
    height: 12px;
}

/* Price input */
.price-input-group {
    display: flex;
    align-items: stretch;
    gap: 8px;
}

.price-input-wrapper {
    position: relative;
    flex: 1;
}

.currency-symbol {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    font-weight: 500;
}

.price-input {
    padding-left: 36px;
    font-weight: 600;
}

.price-unit {
    background: var(--primary-light);
    border-radius: 16px;
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 100px;
    font-size: 14px;
    font-weight: 600;
    color: var(--primary);
    white-space: nowrap;
}

/* Status toggle */
.status-toggle {
    display: flex;
    gap: 12px;
    background: var(--bg);
    padding: 8px;
    border-radius: 30px;
}

.status-option {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 16px;
    border-radius: 24px;
    background: transparent;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.status-option.selected {
    background: var(--card);
    border-color: var(--primary);
    box-shadow: var(--shadow-sm);
}

.status-option input[type="radio"] {
    display: none;
}

.status-option i {
    width: 18px;
    height: 18px;
}

.status-option.selected[for*="active"] i,
.status-option.selected[for*="active"] span {
    color: var(--primary);
}

.status-option.selected[for*="inactive"] i,
.status-option.selected[for*="inactive"] span {
    color: #B33E3E;
}

/* Metadata section */
.metadata-section {
    background: var(--bg);
    border-radius: 18px;
    padding: 16px 20px;
    margin-bottom: 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: var(--text-muted);
    flex-wrap: wrap;
    gap: 12px;
}

.metadata-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.metadata-item i {
    width: 16px;
    height: 16px;
}

/* Form actions */
.form-actions {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
    border-top: 1px solid var(--border);
    padding-top: 24px;
}

.btn {
    padding: 14px 24px;
    border-radius: 40px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
    font-size: 14px;
}

.btn-outline {
    background: var(--card);
    border: 1.5px solid var(--border);
    color: var(--text-primary);
    text-decoration: none;
}

.btn-outline:active {
    background: var(--primary-light);
    border-color: var(--primary);
    color: var(--primary);
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-primary:active {
    background: var(--primary-hover);
    transform: scale(0.98);
}

.btn i {
    width: 16px;
    height: 16px;
}

.form-footer-note {
    margin-top: 24px;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 13px;
    color: var(--text-muted);
}

/* Mobile optimizations */
@media (max-width: 640px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .price-input-group {
        flex-direction: column;
    }
    
    .price-unit {
        padding: 12px;
        width: 100%;
    }
    
    .form-actions {
        flex-direction: column-reverse;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
    
    .metadata-section {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chargeBasis = document.getElementById('edit_charge_basis');
    const priceUnit = document.getElementById('edit_priceUnit');
    const priceHelper = document.getElementById('edit_priceHelper');
    
    // Unit mapping
    const unitMap = {
        'per_person': 'per person',
        'per_vehicle': 'per vehicle',
        'per_day': 'per day',
        'per_night': 'per night',
        'per_trip': 'per trip',
        'fixed': 'fixed price'
    };
    
    const helperMap = {
        'per_person': 'per person — suitable for activities, meals',
        'per_vehicle': 'per vehicle — for transport, vehicle extras',
        'per_day': 'per day — daily rental or service',
        'per_night': 'per night — accommodation add-ons',
        'per_trip': 'per trip — one-time fee per safari',
        'fixed': 'fixed price — one flat rate'
    };
    
    // Update price unit
    function updatePriceUnit() {
        if (chargeBasis.value) {
            const basis = chargeBasis.value;
            priceUnit.textContent = unitMap[basis] || 'per unit';
            priceHelper.innerHTML = `<i data-lucide="info" style="width: 12px;"></i> ${helperMap[basis] || 'Update the price if rates have changed'}`;
            lucide.createIcons();
        }
    }
    
    // Add event listener
    if (chargeBasis) {
        chargeBasis.addEventListener('change', updatePriceUnit);
    }
    
    // Initialize
    updatePriceUnit();
    
    // Status toggle visual feedback
    const statusOptions = document.querySelectorAll('.status-option');
    statusOptions.forEach(option => {
        option.addEventListener('click', function() {
            statusOptions.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
        });
    });
    
    lucide.createIcons();
});
</script>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>