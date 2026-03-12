<?php
$pageTitle = 'Edit Park';
require __DIR__ . '/../layouts/footer.php';
?>

<div class="edit-container">
    <!-- Header with back button - Chocolate style -->
    <div class="page-header">
        <a href="index.php?action=manage_parks" class="back-link">
            <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
            <span style="color: #2B1F1A;">Back to parks</span>
        </a>
        <div>
            <h1 style="color: #2B1F1A;"><?php echo htmlspecialchars($park['name']); ?></h1>
        </div>
    </div>
    
    <!-- Status Banner -->
    <div class="status-banner" style="background: #F6F8F8; border-color: #E2E6E6;">
        <i data-lucide="info" style="color: #1F6F78;"></i>
        <div>
            <span style="font-weight: 600; color: #2B1F1A;">Park status:</span>
            <span class="status-badge <?php echo $park['status']; ?>" 
                  style="<?php echo $park['status'] === 'active' ? 'background: #E6F2F3; color: #1F6F78;' : 'background: #FBE9E9; color: #B33E3E;'; ?> padding: 4px 12px; border-radius: 30px; font-size: 12px; font-weight: 600; margin-left: 8px;">
                <?php echo ucfirst($park['status']); ?>
            </span>
            <div style="margin-top: 8px; font-size: 12px; color: #666;">
                Created <?php echo date('M d, Y', strtotime($park['created_at'])); ?> · 
                Updated <?php echo date('M d, Y', strtotime($park['updated_at'])); ?>
            </div>
        </div>
    </div>
    
    <!-- Edit Form Card -->
    <div class="form-card" style="border-color: #E2E6E6;">
        <div class="form-card-header" style="border-bottom-color: #E2E6E6;">
            <div class="header-icon" style="background: #2B1F1A;">
                <i data-lucide="edit-2" style="color: white;"></i>
            </div>
            <div class="header-title">
                <h2 style="color: #2B1F1A;">Edit Park Details</h2>
            </div>
        </div>
        
        <form method="POST" action="index.php?action=edit_park&id=<?php echo $park['id']; ?>" class="park-form">
            <!-- Basic Information -->
            <div class="form-section">
                <h3 style="color: #2B1F1A;">
                    <i data-lucide="info" style="color: #1F6F78;"></i>
                    Park details
                </h3>
                
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        Park name <span class="required" style="color: #B33E3E;">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           value="<?php echo htmlspecialchars($park['name']); ?>"
                           required
                           class="form-input"
                           style="border-color: #E2E6E6;">
                </div>
                
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        Description
                    </label>
                    <textarea name="description" 
                              rows="3"
                              class="form-input"
                              style="border-color: #E2E6E6;"><?php echo htmlspecialchars($park['description']); ?></textarea>
                </div>
            </div>
            
            <!-- Park Status & Features -->
            <div class="form-section" style="border-top-color: #E2E6E6;">
                <h3 style="color: #2B1F1A;">
                    <i data-lucide="toggle-left" style="color: #1F6F78;"></i>
                    Status & features
                </h3>
                
                <!-- Status toggle -->
                <div class="feature-item" style="margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #E2E6E6;">
                    <div>
                        <div class="feature-title" style="color: #2B1F1A;">Park status</div>
                        <div class="feature-subtitle" style="color: #666;">Active parks appear in quote forms</div>
                    </div>
                    <label class="toggle-checkbox" style="border-color: #E2E6E6;">
                        <input type="checkbox" name="status" value="active" 
                               <?php echo $park['status'] === 'active' ? 'checked' : ''; ?>>
                        <span style="color: #2B1F1A;">Active</span>
                    </label>
                </div>
                
                <!-- Transit feature -->
                <div class="feature-item">
                    <div>
                        <div class="feature-title" style="color: #2B1F1A;">Transit route</div>
                        <div class="feature-subtitle" style="color: #666;">Vehicles can pass through</div>
                    </div>
                    <div class="feature-toggle">
                        <label class="toggle-option" style="border-color: #E2E6E6;">
                            <input type="radio" name="has_transit" value="yes" 
                                   <?php echo $park['has_transit'] === 'yes' ? 'checked' : ''; ?> required> Yes
                        </label>
                        <label class="toggle-option" style="border-color: #E2E6E6;">
                            <input type="radio" name="has_transit" value="no" 
                                   <?php echo $park['has_transit'] === 'no' ? 'checked' : ''; ?> required> No
                        </label>
                    </div>
                </div>
                
                <!-- Crater feature -->
                <div class="feature-item">
                    <div>
                        <div class="feature-title" style="color: #2B1F1A;">Crater</div>
                        <div class="feature-subtitle" style="color: #666;">Has crater for game drives</div>
                    </div>
                    <div class="feature-toggle">
                        <label class="toggle-option" style="border-color: #E2E6E6;">
                            <input type="radio" name="has_crater" value="yes" 
                                   <?php echo $park['has_crater'] === 'yes' ? 'checked' : ''; ?> required> Yes
                        </label>
                        <label class="toggle-option" style="border-color: #E2E6E6;">
                            <input type="radio" name="has_crater" value="no" 
                                   <?php echo $park['has_crater'] === 'no' ? 'checked' : ''; ?> required> No
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Warning for crater changes -->
            <div id="craterWarning" class="warning-panel" style="background: #FBE9E9; border-color: #B33E3E; display: none;">
                <i data-lucide="alert-triangle" style="color: #B33E3E;"></i>
                <div style="color: #B33E3E; font-size: 13px;">
                    <strong>Note:</strong> Changing crater from "No" to "Yes" will create a default crater fee of $295 per vehicle.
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
                    Update Park
                </button>
            </div>
        </form>
    </div>
    
    <!-- Danger zone -->
    <div class="danger-zone" style="border-color: #FBE9E9; background: #FFF9F9;">
        <div>
            <i data-lucide="trash-2" style="color: #B33E3E;"></i>
            <div>
                <h4 style="color: #B33E3E;">Delete park</h4>
                <p style="color: #666;">This will deactivate the park if it's used in quotes.</p>
            </div>
        </div>
        <button onclick="deletePark(<?php echo $park['id']; ?>)" 
                class="btn-danger" style="background: #B33E3E; color: white;">
            Delete
        </button>
    </div>
</div>

<style>
.edit-container {
    max-width: 720px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* Page Header */
.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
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

.page-header h1 {
    font-size: 24px;
    font-weight: 600;
    margin: 0;
}

/* Status Banner */
.status-banner {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    border: 1px solid #E2E6E6;
    border-radius: 12px;
    margin-bottom: 24px;
    background: #F6F8F8;
}

.status-banner i {
    width: 20px;
    height: 20px;
    color: #1F6F78;
    flex-shrink: 0;
}

/* Form Card */
.form-card {
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 24px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
    margin-bottom: 24px;
}

.form-card-header {
    padding: 20px 24px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    gap: 12px;
}

.header-icon {
    width: 40px;
    height: 40px;
    background: #2B1F1A;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    width: 20px;
    height: 20px;
    color: #FFFFFF;
}

.header-title h2 {
    font-size: 18px;
    font-weight: 600;
    margin: 0;
    color: #2B1F1A;
}

/* Form */
.park-form {
    padding: 24px;
}

.form-section {
    margin-bottom: 24px;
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
    width: 18px;
    height: 18px;
    color: #1F6F78;
}

.form-group {
    margin-bottom: 16px;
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
}

.form-input {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid #E2E6E6;
    border-radius: 12px;
    font-size: 14px;
    color: #2B1F1A;
    background: #FFFFFF;
    transition: all 0.15s ease;
}

.form-input:focus {
    outline: none;
    border-color: #1F6F78;
    box-shadow: 0 0 0 3px rgba(31, 111, 120, 0.1);
}

/* Feature Items */
.feature-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 16px;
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

.toggle-checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    padding: 8px 16px;
    border-radius: 30px;
    border: 1px solid #E2E6E6;
    cursor: pointer;
}

.toggle-checkbox input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #1F6F78;
}

/* Warning Panel */
.warning-panel {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    border: 1px solid #B33E3E;
    border-radius: 12px;
    margin: 16px 0 24px;
    background: #FBE9E9;
}

.warning-panel i {
    width: 20px;
    height: 20px;
    color: #B33E3E;
    flex-shrink: 0;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #E2E6E6;
}

.btn {
    padding: 12px 24px;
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

/* Danger Zone */
.danger-zone {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
    border: 1px solid #FBE9E9;
    border-radius: 16px;
    background: #FFF9F9;
    margin-top: 24px;
}

.danger-zone > div:first-child {
    display: flex;
    align-items: center;
    gap: 12px;
}

.danger-zone i {
    width: 20px;
    height: 20px;
    color: #B33E3E;
}

.danger-zone h4 {
    font-size: 14px;
    font-weight: 600;
    margin: 0 0 4px;
    color: #B33E3E;
}

.danger-zone p {
    font-size: 12px;
    margin: 0;
    color: #666;
}

.btn-danger {
    padding: 10px 20px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: all 0.15s ease;
    background: #B33E3E;
    color: white;
}

.btn-danger:active {
    background: #8f3232;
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
    
    .danger-zone {
        flex-direction: column;
        gap: 16px;
        text-align: center;
    }
    
    .danger-zone > div:first-child {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<script>
// Show warning if crater status changes
document.addEventListener('DOMContentLoaded', function() {
    const craterRadios = document.querySelectorAll('input[name="has_crater"]');
    const originalCrater = '<?php echo $park['has_crater']; ?>';
    const warningEl = document.getElementById('craterWarning');
    
    craterRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'yes' && originalCrater === 'no' && this.checked) {
                warningEl.style.display = 'flex';
            } else {
                warningEl.style.display = 'none';
            }
        });
    });
    
    lucide.createIcons();
});

async function deletePark(parkId) {
    if (!confirm('Delete this park? This action cannot be undone.')) return;
    
    showLoader();
    
    try {
        const response = await fetch(`index.php?action=delete_park&id=${parkId}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Park deleted');
            setTimeout(() => window.location.href = 'index.php?action=manage_parks', 800);
        } else {
            showNotification('error', data.message || 'Failed to delete park');
        }
    } catch (error) {
        showNotification('error', 'Failed to delete park');
    } finally {
        hideLoader();
    }
}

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
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>