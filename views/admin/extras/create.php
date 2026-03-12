<?php
$pageTitle = 'Add Extra';
require __DIR__ . '/../../layouts/header.php';
?>

<div class="form-container">
    
    <!-- Header with back button -->
    <div class="form-header">
        <a href="index.php?action=manage_extras" class="back-button">
            <i data-lucide="arrow-left"></i>
        </a>
        <div>
            <h1>Add an extra</h1>
            <p class="text-muted">Create a new service or add-on for your safari quotes</p>
        </div>
    </div>
    
    <!-- Main form card -->
    <div class="form-card">
        
        <form method="POST" action="" id="createExtraForm">
            
            <!-- Service name field -->
            <div class="form-group">
                <label class="form-label">
                    <i data-lucide="tag" style="width: 16px; color: var(--primary);"></i>
                    What is this extra service?
                    <span class="required">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       placeholder="e.g., Hot air balloon ride, Bush dinner, Safari guide"
                       required
                       class="form-input"
                       id="extraName">
                <p class="help-text">
                    <i data-lucide="lightbulb" style="width: 12px;"></i>
                    Choose a clear, descriptive name that staff will recognize
                </p>
            </div>
            
            <!-- Two-column layout for category and charge basis -->
            <div class="form-row">
                
                <!-- Category field -->
                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="folder" style="width: 16px; color: var(--accent);"></i>
                        Category
                        <span class="required">*</span>
                    </label>
                    <select name="category" id="extraCategory" required class="form-select">
                        <option value="" disabled selected>— Select type —</option>
                        <option value="transport">Transport</option>
                        <option value="activity">Activity</option>
                        <option value="meal">Meal</option>
                        <option value="equipment">Equipment</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <!-- Charge basis field -->
                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="calculator" style="width: 16px; color: var(--primary);"></i>
                        Charge by
                        <span class="required">*</span>
                    </label>
                    <select id="charge_basis" name="charge_basis" required class="form-select">
                        <option value="" disabled selected>— Select basis —</option>
                        <option value="per_person">Per person</option>
                        <option value="per_vehicle">Per vehicle</option>
                        <option value="per_day">Per day</option>
                        <option value="per_night">Per night</option>
                        <option value="per_trip">Per trip</option>
                        <option value="fixed">Fixed price</option>
                    </select>
                </div>
            </div>
            
            <!-- Price field with dynamic unit display -->
            <div class="form-group">
                <label class="form-label">
                    <i data-lucide="dollar-sign" style="width: 16px; color: var(--primary);"></i>
                    Price
                    <span class="required">*</span>
                </label>
                
                <div class="price-input-group">
                    <div class="price-input-wrapper">
                        <span class="currency-symbol">$</span>
                        <input type="number" 
                               id="price"
                               name="price" 
                               step="0.01" 
                               min="0"
                               placeholder="0.00"
                               required
                               class="form-input price-input">
                    </div>
                    
                    <!-- Dynamic unit display -->
                    <div class="price-unit" id="priceUnit">
                        per unit
                    </div>
                </div>
                
                <p id="priceHelper" class="help-text">
                    <i data-lucide="info"></i>
                    Enter the amount you charge for this service
                </p>
            </div>
            
            <!-- Description field -->
            <div class="form-group">
                <label class="form-label">
                    <i data-lucide="file-text" style="width: 16px; color: var(--accent);"></i>
                    Description
                    <span class="optional">(optional)</span>
                </label>
                <textarea name="description" 
                          id="extraDescription"
                          rows="4"
                          placeholder="What's included? Any special notes? This helps your team understand exactly what this extra offers..."
                          class="form-input"></textarea>
                <p class="help-text">
                    <i data-lucide="smile"></i>
                    A good description helps everyone use this extra correctly
                </p>
            </div>
            
            <!-- Preview card -->
            <div class="preview-card">
                <div class="preview-header">
                    <i data-lucide="eye" style="width: 16px;"></i>
                    <span>Quick preview</span>
                </div>
                
                <div id="previewContent" class="preview-content">
                    <div class="preview-left">
                        <div class="preview-icon">
                            <i data-lucide="package"></i>
                        </div>
                        <div class="preview-details">
                            <div class="preview-name" id="previewName">New extra</div>
                            <div class="preview-meta" id="previewDetails">Fill in the details</div>
                        </div>
                    </div>
                    <div class="preview-price" id="previewPrice">$0.00</div>
                </div>
            </div>
            
            <!-- Action buttons -->
            <div class="form-actions">
                <a href="index.php?action=manage_extras" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save"></i>
                    Save Extra
                </button>
            </div>
        </form>
    </div>
    
    <!-- Gentle reminder -->
    <div class="form-footer-note">
        <i data-lucide="info" style="width: 14px;"></i>
        <span>Your new extra will be available in quotes once saved</span>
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

/* Price input group */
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
    border: 1px solid transparent;
}

/* Preview card */
.preview-card {
    background: var(--bg);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 28px;
    border: 1px solid var(--border);
}

.preview-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 14px;
}

.preview-header i {
    width: 16px;
    height: 16px;
    color: var(--primary);
}

.preview-header span {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.03em;
}

.preview-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
}

.preview-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.preview-icon {
    width: 44px;
    height: 44px;
    background: var(--card);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--border);
}

.preview-icon i {
    width: 20px;
    height: 20px;
    color: var(--primary);
}

.preview-name {
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 4px;
}

.preview-meta {
    font-size: 12px;
    color: var(--text-muted);
}

.preview-price {
    background: var(--card);
    padding: 8px 16px;
    border-radius: 30px;
    border: 1px solid var(--border);
    font-weight: 700;
    color: var(--primary);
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
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chargeBasis = document.getElementById('charge_basis');
    const priceUnit = document.getElementById('priceUnit');
    const priceHelper = document.getElementById('priceHelper');
    const nameInput = document.getElementById('extraName');
    const priceInput = document.getElementById('price');
    const categorySelect = document.getElementById('extraCategory');
    const descriptionInput = document.getElementById('extraDescription');
    
    // Preview elements
    const previewName = document.getElementById('previewName');
    const previewDetails = document.getElementById('previewDetails');
    const previewPrice = document.getElementById('previewPrice');
    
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
        'per_person': 'per person, suitable for activities and meals',
        'per_vehicle': 'per vehicle, ideal for transport add-ons',
        'per_day': 'per day, for daily rentals or services',
        'per_night': 'per night, perfect for accommodation extras',
        'per_trip': 'per trip, one-time service charge',
        'fixed': 'fixed price, one flat rate regardless of group size'
    };
    
    const categoryMap = {
        'transport': 'Transport',
        'activity': 'Activity',
        'meal': 'Meal',
        'equipment': 'Equipment',
        'other': 'Other'
    };
    
    // Update price unit and helper text
    function updatePriceUnit() {
        if (chargeBasis.value) {
            const basis = chargeBasis.value;
            priceUnit.textContent = unitMap[basis] || 'per unit';
            priceHelper.innerHTML = `<i data-lucide="info" style="width: 12px;"></i> ${helperMap[basis] || 'Enter the amount for this service'}`;
            lucide.createIcons();
        }
    }
    
    // Update preview
    function updatePreview() {
        // Name preview
        const name = nameInput.value.trim();
        previewName.textContent = name || 'New extra';
        
        // Category and basis preview
        const category = categorySelect.value;
        const basis = chargeBasis.value;
        
        let details = [];
        if (category) {
            details.push(categoryMap[category] || category);
        }
        if (basis) {
            details.push(unitMap[basis] || basis.replace('_', ' '));
        }
        previewDetails.textContent = details.join(' · ') || 'Fill in the details';
        
        // Price preview
        const price = parseFloat(priceInput.value) || 0;
        previewPrice.textContent = `$${price.toFixed(2)}`;
    }
    
    // Add event listeners
    if (chargeBasis) {
        chargeBasis.addEventListener('change', function() {
            updatePriceUnit();
            updatePreview();
        });
    }
    
    if (nameInput) {
        nameInput.addEventListener('input', updatePreview);
    }
    
    if (priceInput) {
        priceInput.addEventListener('input', updatePreview);
    }
    
    if (categorySelect) {
        categorySelect.addEventListener('change', updatePreview);
    }
    
    // Initialize
    updatePriceUnit();
    updatePreview();
    
    // Reinitialize icons after updates
    lucide.createIcons();
});
</script>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>