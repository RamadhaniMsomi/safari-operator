<?php
$pageTitle = 'Add Park';
require __DIR__ . '/../layouts/header.php';
?>

<div class="create-container">
    <!-- Header with back button - Chocolate style -->
    <div class="page-header">
        <a href="index.php?action=manage_parks" class="back-link">
            <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
            <span style="color: #2B1F1A;">Back to parks</span>
        </a>
        <span class="header-badge" style="background: #F6F8F8; color: #2B1F1A; border: 1px solid #E2E6E6;">New Park</span>
    </div>
    
    <!-- Form Card -->
    <div class="form-card" style="border-color: #E2E6E6;">
        <div class="form-card-header" style="border-bottom-color: #E2E6E6;">
            <div class="header-icon" style="background: #2B1F1A;">
                <i data-lucide="tree-pine" style="color: white;"></i>
            </div>
            <div class="header-title">
                <h2 style="color: #2B1F1A;">Add New Park</h2>
                <p style="color: #666;">Enter park details and fees</p>
            </div>
        </div>
        
        <form method="POST" action="index.php?action=create_park" class="park-form">
            <!-- Basic Information -->
            <div class="form-section">
                <h3 style="color: #2B1F1A;">
                    <i data-lucide="info" style="color: #1F6F78;"></i>
                    Basic information
                </h3>
                
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        Park name <span class="required" style="color: #B33E3E;">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           placeholder="e.g., Serengeti National Park"
                           required
                           class="form-input"
                           style="border-color: #E2E6E6;">
                </div>
                
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        Description <span style="color: #666; font-weight: normal;">(optional)</span>
                    </label>
                    <textarea name="description" 
                              rows="3"
                              placeholder="Brief description, notable features..."
                              class="form-input"
                              style="border-color: #E2E6E6; resize: vertical;"></textarea>
                </div>
            </div>
            
            <!-- Park Features -->
            <div class="form-section" style="border-top-color: #E2E6E6;">
                <h3 style="color: #2B1F1A;">
                    <i data-lucide="mountain" style="color: #1F6F78;"></i>
                    Park features
                </h3>
                
                <!-- Feature toggles -->
                <div class="features-grid">
                    <!-- Transit route -->
                    <div class="feature-item">
                        <div>
                            <div class="feature-title" style="color: #2B1F1A;">Transit route</div>
                            <div class="feature-subtitle" style="color: #666;">Can vehicles transit through?</div>
                        </div>
                        <div class="feature-toggle">
                            <label class="toggle-option" style="border-color: #E2E6E6;">
                                <input type="radio" name="has_transit" value="yes" required> Yes
                            </label>
                            <label class="toggle-option" style="border-color: #E2E6E6;">
                                <input type="radio" name="has_transit" value="no" required checked> No
                            </label>
                        </div>
                    </div>
                    
                    <!-- Crater -->
                    <div class="feature-item">
                        <div>
                            <div class="feature-title" style="color: #2B1F1A;">Crater</div>
                            <div class="feature-subtitle" style="color: #666;">Does it have a crater for game drives?</div>
                        </div>
                        <div class="feature-toggle">
                            <label class="toggle-option" style="border-color: #E2E6E6;">
                                <input type="radio" name="has_crater" value="yes" required> Yes
                            </label>
                            <label class="toggle-option" style="border-color: #E2E6E6;">
                                <input type="radio" name="has_crater" value="no" required checked> No
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Feature preview -->
                <div class="preview-panel" style="background: #F6F8F8;">
                    <div class="preview-item">
                        <i data-lucide="road" id="transitIcon" style="color: #999;"></i>
                        <span style="color: #666;">Transit</span>
                        <span id="transitBadge" class="preview-badge" style="background: #E2E6E6; color: #666;">Not set</span>
                    </div>
                    <div class="preview-item">
                        <i data-lucide="mountain" id="craterIcon" style="color: #999;"></i>
                        <span style="color: #666;">Crater</span>
                        <span id="craterBadge" class="preview-badge" style="background: #E2E6E6; color: #666;">Not set</span>
                    </div>
                </div>
            </div>
            
            <!-- Fees Section -->
            <div class="form-section" style="border-top-color: #E2E6E6;">
                <h3 style="color: #2B1F1A;">
                    <i data-lucide="dollar-sign" style="color: #1F6F78;"></i>
                    Park fees
                </h3>
                
                <!-- Entry fee -->
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        Entry fee ($ per person/day) <span class="required" style="color: #B33E3E;">*</span>
                    </label>
                    <div class="currency-input">
                        <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                        <input type="number" 
                               id="entryFee"
                               name="entry_fee" 
                               step="0.01" 
                               min="0"
                               placeholder="0.00"
                               required
                               class="form-input currency-field"
                               style="border-color: #E2E6E6;">
                    </div>
                    <input type="hidden" name="entry_fee_type" value="entry">
                    <input type="hidden" name="entry_charge_basis" value="per_person_per_day">
                </div>
                
                <!-- Transit fee - conditional -->
                <div id="transitFeeGroup" class="form-group" style="display: none;">
                    <label class="form-label" style="color: #2B1F1A;">
                        Transit fee ($ per person/day)
                    </label>
                    <div class="currency-input">
                        <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                        <input type="number" 
                               id="transitFee"
                               name="transit_fee" 
                               step="0.01" 
                               min="0"
                               placeholder="0.00"
                               class="form-input currency-field"
                               style="border-color: #E2E6E6;">
                    </div>
                    <input type="hidden" name="transit_fee_type" value="transit">
                    <input type="hidden" name="transit_charge_basis" value="per_person_per_day">
                </div>
                
                <!-- Crater fee - conditional -->
                <div id="craterFeeGroup" class="form-group" style="display: none;">
                    <label class="form-label" style="color: #2B1F1A;">
                        Crater fee ($ per vehicle)
                    </label>
                    <div class="currency-input">
                        <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                        <input type="number" 
                               id="craterFee"
                               name="crater_fee" 
                               step="0.01" 
                               min="0"
                               placeholder="295.00"
                               value="295.00"
                               class="form-input currency-field"
                               style="border-color: #E2E6E6;">
                    </div>
                </div>
                
                <!-- Effective year -->
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        Effective year <span class="required" style="color: #B33E3E;">*</span>
                    </label>
                    <select name="effective_year" required class="form-select" style="border-color: #E2E6E6;">
                        <option value="">Select year</option>
                        <?php
                        $currentYear = date('Y');
                        for ($year = $currentYear; $year <= $currentYear + 5; $year++) {
                            $selected = ($year == $currentYear) ? 'selected' : '';
                            echo "<option value='$year' $selected>$year</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <!-- Fee summary -->
                <div class="summary-panel" style="background: #F6F8F8;">
                    <div class="summary-title" style="color: #2B1F1A;">FEE SUMMARY</div>
                    <div class="summary-items">
                        <div class="summary-item">
                            <span style="color: #666;">Entry fee</span>
                            <span id="entryFeePreview" style="color: #1F6F78; font-weight: 600;">$0.00</span>
                        </div>
                        <div id="transitFeePreviewItem" class="summary-item" style="display: none;">
                            <span style="color: #666;">Transit fee</span>
                            <span id="transitFeePreview" style="color: #1F6F78; font-weight: 600;">$0.00</span>
                        </div>
                        <div id="craterFeePreviewItem" class="summary-item" style="display: none;">
                            <span style="color: #666;">Crater fee</span>
                            <span id="craterFeePreview" style="color: #1F6F78; font-weight: 600;">$295.00</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="form-actions" style="border-top-color: #E2E6E6;">
                <a href="index.php?action=manage_parks" class="btn btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
                    <i data-lucide="x" style="color: #2B1F1A;"></i>
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary" style="background: #1F6F78; color: white;">
                    <i data-lucide="save" style="color: white;"></i>
                    Create Park
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.create-container {
    max-width: 720px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* Page Header */
.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 32px;
}

.back-link {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
    padding: 8px 12px;
    border-radius: 30px;
}

.back-link:active {
    background: #E6F2F3;
}

.back-link i {
    width: 18px;
    height: 18px;
    color: #2B1F1A;
}

.header-badge {
    font-size: 12px;
    font-weight: 500;
    padding: 4px 12px;
    border-radius: 100px;
    background: #F6F8F8;
    color: #2B1F1A;
    border: 1px solid #E2E6E6;
}

/* Form Card */
.form-card {
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 24px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
}

.form-card-header {
    padding: 24px 28px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    gap: 16px;
}

.header-icon {
    width: 48px;
    height: 48px;
    background: #2B1F1A;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    width: 24px;
    height: 24px;
    color: #FFFFFF;
}

.header-title h2 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 4px;
    color: #2B1F1A;
}

.header-title p {
    font-size: 14px;
    margin: 0;
    color: #666;
}

/* Form */
.park-form {
    padding: 28px;
}

.form-section {
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 1px solid #E2E6E6;
}

.form-section:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.form-section h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 20px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-section h3 i {
    width: 20px;
    height: 20px;
    color: #1F6F78;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #2B1F1A;
    margin-bottom: 6px;
}

.required {
    color: #B33E3E;
    margin-left: 4px;
}

.form-input, .form-select {
    width: 100%;
    padding: 14px 16px;
    border: 1.5px solid #E2E6E6;
    border-radius: 12px;
    font-size: 15px;
    color: #2B1F1A;
    background: #FFFFFF;
    transition: all 0.15s ease;
    font-family: inherit;
}

.form-input:focus, .form-select:focus {
    outline: none;
    border-color: #1F6F78;
    box-shadow: 0 0 0 3px rgba(31, 111, 120, 0.1);
}

.form-input::placeholder {
    color: #999;
}

.form-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%232B1F1A' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    padding-right: 44px;
}

/* Features Grid */
.features-grid {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 20px;
}

.feature-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.feature-title {
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 4px;
    color: #2B1F1A;
}

.feature-subtitle {
    font-size: 12px;
    color: #666;
}

.feature-toggle {
    display: flex;
    gap: 8px;
}

.toggle-option {
    display: flex;
    align-items: center;
    gap: 6px;
    background: #FFFFFF;
    padding: 8px 16px;
    border-radius: 30px;
    border: 1px solid #E2E6E6;
    cursor: pointer;
    font-size: 14px;
    color: #2B1F1A;
}

.toggle-option:active {
    background: #E6F2F3;
}

.toggle-option input[type="radio"] {
    margin: 0;
    accent-color: #1F6F78;
}

/* Preview Panel */
.preview-panel {
    display: flex;
    gap: 24px;
    padding: 16px;
    border-radius: 12px;
    background: #F6F8F8;
    margin-top: 16px;
}

.preview-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.preview-item i {
    width: 18px;
    height: 18px;
}

.preview-badge {
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 10px;
    background: #E2E6E6;
    color: #666;
}

/* Currency Input */
.currency-input {
    position: relative;
    display: flex;
    align-items: center;
}

.currency-symbol {
    position: absolute;
    left: 16px;
    font-size: 15px;
    font-weight: 500;
    color: #2B1F1A;
    z-index: 1;
}

.currency-field {
    padding-left: 36px;
}

/* Summary Panel */
.summary-panel {
    margin-top: 24px;
    padding: 16px;
    background: #F6F8F8;
    border-radius: 12px;
}

.summary-title {
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 12px;
    color: #2B1F1A;
}

.summary-items {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #E2E6E6;
}

.btn {
    padding: 14px 32px;
    border-radius: 40px;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.15s ease;
    border: none;
    text-decoration: none;
}

.btn i {
    width: 16px;
    height: 16px;
}

.btn-primary {
    background: #1F6F78;
    color: white;
}

.btn-primary:active {
    background: #185B62;
    transform: scale(0.98);
}

.btn-secondary {
    background: #FFFFFF;
    border: 1.5px solid #E2E6E6;
    color: #2B1F1A;
}

.btn-secondary:active {
    background: #F6F8F8;
    transform: scale(0.98);
}

/* Responsive */
@media (max-width: 640px) {
    .feature-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
    
    .form-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .preview-panel {
        flex-direction: column;
        gap: 12px;
    }
}
</style>

<script>
// Live preview for features and fees
document.addEventListener('DOMContentLoaded', function() {
    const transitRadios = document.querySelectorAll('input[name="has_transit"]');
    const craterRadios = document.querySelectorAll('input[name="has_crater"]');
    const entryFee = document.getElementById('entryFee');
    const transitFee = document.getElementById('transitFee');
    const craterFee = document.getElementById('craterFee');
    
    // Transit toggle
    transitRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const transitFeeGroup = document.getElementById('transitFeeGroup');
            const transitPreviewItem = document.getElementById('transitFeePreviewItem');
            const transitBadge = document.getElementById('transitBadge');
            const transitIcon = document.getElementById('transitIcon');
            
            if (this.value === 'yes' && this.checked) {
                transitFeeGroup.style.display = 'block';
                transitPreviewItem.style.display = 'flex';
                transitBadge.innerHTML = 'Available';
                transitBadge.style.background = '#E6F2F3';
                transitBadge.style.color = '#1F6F78';
                transitIcon.style.color = '#1F6F78';
            } else if (this.value === 'no' && this.checked) {
                transitFeeGroup.style.display = 'none';
                transitPreviewItem.style.display = 'none';
                transitBadge.innerHTML = 'Not available';
                transitBadge.style.background = '#E2E6E6';
                transitBadge.style.color = '#666';
                transitIcon.style.color = '#999';
                if (transitFee) transitFee.value = '';
            }
        });
    });
    
    // Crater toggle
    craterRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const craterFeeGroup = document.getElementById('craterFeeGroup');
            const craterPreviewItem = document.getElementById('craterFeePreviewItem');
            const craterBadge = document.getElementById('craterBadge');
            const craterIcon = document.getElementById('craterIcon');
            
            if (this.value === 'yes' && this.checked) {
                craterFeeGroup.style.display = 'block';
                craterPreviewItem.style.display = 'flex';
                craterBadge.innerHTML = 'Available';
                craterBadge.style.background = '#E6F2F3';
                craterBadge.style.color = '#1F6F78';
                craterIcon.style.color = '#1F6F78';
            } else if (this.value === 'no' && this.checked) {
                craterFeeGroup.style.display = 'none';
                craterPreviewItem.style.display = 'none';
                craterBadge.innerHTML = 'Not available';
                craterBadge.style.background = '#E2E6E6';
                craterBadge.style.color = '#666';
                craterIcon.style.color = '#999';
                if (craterFee) craterFee.value = '';
            }
        });
    });
    
    // Update fee previews
    if (entryFee) {
        entryFee.addEventListener('input', function() {
            document.getElementById('entryFeePreview').textContent = 
                this.value ? `$${parseFloat(this.value).toFixed(2)}` : '$0.00';
        });
    }
    
    if (transitFee) {
        transitFee.addEventListener('input', function() {
            document.getElementById('transitFeePreview').textContent = 
                this.value ? `$${parseFloat(this.value).toFixed(2)}` : '$0.00';
        });
    }
    
    if (craterFee) {
        craterFee.addEventListener('input', function() {
            document.getElementById('craterFeePreview').textContent = 
                this.value ? `$${parseFloat(this.value).toFixed(2)}` : '$295.00';
        });
    }
    
    lucide.createIcons();
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>