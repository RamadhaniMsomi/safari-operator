<?php
$pageTitle = 'Add Staff';
require __DIR__ . '/../../layouts/header.php';

$roles = $roles ?? [];
$currentYear = date('Y');
?>

<div class="create-container">
    <!-- Header with back button - Chocolate style -->
    <div class="page-header">
        <a href="index.php?action=manage_staff" class="back-link">
            <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
            <span style="color: #2B1F1A;">Back to staff</span>
        </a>
        <span class="header-badge" style="background: #F6F8F8; color: #2B1F1A; border: 1px solid #E2E6E6;">New Entry</span>
    </div>

    <!-- Main Form Card -->
    <div class="form-card" style="border-color: #E2E6E6;">
        <div class="form-card-header" style="border-bottom-color: #E2E6E6;">
            <div class="header-icon" style="background: #2B1F1A;">
                <i data-lucide="user-plus" style="color: white;"></i>
            </div>
            <div class="header-title">
                <h2 style="color: #2B1F1A;">Add Staff Member</h2>
                <p style="color: #666;">Enter the details below to create a new staff record</p>
            </div>
        </div>

        <form id="createStaffForm" onsubmit="return saveStaff(event)" class="staff-form">
            <!-- Name Field -->
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">
                    <i data-lucide="user" style="color: #1F6F78;"></i>
                    Full Name
                    <span class="required" style="color: #B33E3E;">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       id="staffName"
                       placeholder="e.g., John Doe" 
                       required
                       class="form-input"
                       style="border-color: #E2E6E6;"
                       autocomplete="off">
                <div class="input-hint" style="color: #666;">
                    <i data-lucide="info" style="color: #1F6F78;"></i>
                    Enter the complete name as it should appear in records
                </div>
            </div>

            <!-- Role Field -->
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">
                    <i data-lucide="briefcase" style="color: #1F6F78;"></i>
                    Role
                    <span class="required" style="color: #B33E3E;">*</span>
                </label>
                <select name="role" id="staffRole" required class="form-select" style="border-color: #E2E6E6;">
                    <option value="" disabled selected>— Select a role —</option>
                    <?php 
                    $roleOptions = !empty($roles) ? array_column($roles, 'role') : ['Guide', 'Driver', 'Cook', 'Tour Leader', 'Assistant', 'Manager', 'Administrator'];
                    foreach ($roleOptions as $role): 
                    ?>
                    <option value="<?php echo htmlspecialchars($role); ?>">
                        <?php echo htmlspecialchars(ucfirst($role)); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Region Field with Suggestions -->
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">
                    <i data-lucide="map-pin" style="color: #1F6F78;"></i>
                    Region
                    <span class="required" style="color: #B33E3E;">*</span>
                </label>
                <input type="text" 
                       name="region" 
                       id="regionInput"
                       placeholder="e.g., Northern Circuit, Serengeti" 
                       required
                       class="form-input"
                       style="border-color: #E2E6E6;"
                       list="region-suggestions"
                       autocomplete="off">
                
                <datalist id="region-suggestions">
                    <option value="Northern Circuit">
                    <option value="Southern Circuit">
                    <option value="Serengeti">
                    <option value="Ngorongoro">
                    <option value="Tarangire">
                    <option value="Lake Manyara">
                    <option value="Arusha">
                    <option value="Kilimanjaro">
                    <option value="Zanzibar">
                    <option value="Ruaha">
                    <option value="Selous">
                </datalist>
                
                <div class="suggestions-wrapper">
                    <span class="suggestions-label" style="color: #666;">Common regions:</span>
                    <div class="suggestion-chips">
                        <span class="suggestion-chip" data-value="Northern Circuit" style="border-color: #E2E6E6; color: #2B1F1A;">Northern Circuit</span>
                        <span class="suggestion-chip" data-value="Southern Circuit" style="border-color: #E2E6E6; color: #2B1F1A;">Southern Circuit</span>
                        <span class="suggestion-chip" data-value="Serengeti" style="border-color: #E2E6E6; color: #2B1F1A;">Serengeti</span>
                        <span class="suggestion-chip" data-value="Ngorongoro" style="border-color: #E2E6E6; color: #2B1F1A;">Ngorongoro</span>
                        <span class="suggestion-chip" data-value="Tarangire" style="border-color: #E2E6E6; color: #2B1F1A;">Tarangire</span>
                        <span class="suggestion-chip" data-value="Arusha" style="border-color: #E2E6E6; color: #2B1F1A;">Arusha</span>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout for Year and Cost -->
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        <i data-lucide="calendar" style="color: #1F6F78;"></i>
                        Effective Year
                        <span class="required" style="color: #B33E3E;">*</span>
                    </label>
                    <select name="effective_year" id="effectiveYear" required class="form-select" style="border-color: #E2E6E6;">
                        <option value="" disabled>— Select year —</option>
                        <?php for ($i = $currentYear - 2; $i <= $currentYear + 5; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $i == $currentYear ? 'selected' : ''; ?>>
                            <?php echo $i; ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                    <div class="input-hint" style="color: #666;">
                        <i data-lucide="calendar" style="color: #1F6F78;"></i>
                        Year when this rate becomes active
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        <i data-lucide="dollar-sign" style="color: #1F6F78;"></i>
                        Cost Per Day
                        <span class="required" style="color: #B33E3E;">*</span>
                    </label>
                    <div class="currency-input">
                        <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                        <input type="number" 
                               name="cost_per_day" 
                               id="costPerDay"
                               step="0.01" 
                               min="0" 
                               placeholder="0.00" 
                               required
                               class="form-input currency-field"
                               style="border-color: #E2E6E6;">
                    </div>
                    <div class="input-hint" style="color: #666;">
                        <i data-lucide="trending-up" style="color: #1F6F78;"></i>
                        Daily rate in USD
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions" style="border-top-color: #E2E6E6;">
                <a href="index.php?action=manage_staff" class="btn btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
                    <i data-lucide="x" style="color: #2B1F1A;"></i>
                    Cancel
                </a>
                <button type="submit" id="submitBtn" class="btn btn-primary" style="background: #1F6F78; color: white;">
                    <i data-lucide="save" style="color: white;"></i>
                    Save Staff Member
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
.staff-form {
    padding: 28px;
}

.form-group {
    margin-bottom: 28px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #2B1F1A;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.form-label i {
    width: 16px;
    height: 16px;
    color: #1F6F78;
}

.required {
    color: #B33E3E;
    margin-left: 4px;
    font-size: 12px;
}

.form-input, .form-select {
    width: 100%;
    padding: 14px 18px;
    border: 1.5px solid #E2E6E6;
    border-radius: 14px;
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

.input-hint {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
    font-size: 12px;
    color: #666;
}

.input-hint i {
    width: 14px;
    height: 14px;
    color: #1F6F78;
}

/* Suggestions */
.suggestions-wrapper {
    margin-top: 12px;
}

.suggestions-label {
    font-size: 12px;
    color: #666;
    display: block;
    margin-bottom: 8px;
}

.suggestion-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.suggestion-chip {
    padding: 6px 14px;
    background: #F9FAFB;
    border: 1px solid #E2E6E6;
    border-radius: 40px;
    font-size: 12px;
    color: #2B1F1A;
    cursor: pointer;
    transition: all 0.15s ease;
}

.suggestion-chip:active {
    background: #1F6F78;
    border-color: #1F6F78;
    color: #FFFFFF;
}

/* Currency Input */
.currency-input {
    position: relative;
    display: flex;
    align-items: center;
}

.currency-symbol {
    position: absolute;
    left: 18px;
    font-size: 15px;
    font-weight: 500;
    color: #2B1F1A;
    z-index: 1;
}

.currency-field {
    padding-left: 36px;
}

/* Form Row */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
    margin-top: 40px;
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
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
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
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Focus effects
    const inputs = document.querySelectorAll('.form-input, .form-select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.style.borderColor = '#1F6F78';
            this.style.boxShadow = '0 0 0 3px rgba(31, 111, 120, 0.1)';
        });
        
        input.addEventListener('blur', function() {
            this.style.borderColor = '#E2E6E6';
            this.style.boxShadow = 'none';
        });
    });

    // Region suggestions
    const regionInput = document.getElementById('regionInput');
    const suggestionChips = document.querySelectorAll('.suggestion-chip');
    
    suggestionChips.forEach(chip => {
        chip.addEventListener('click', function() {
            regionInput.value = this.dataset.value;
            regionInput.focus();
            
            // Visual feedback
            suggestionChips.forEach(c => {
                c.style.background = '#F9FAFB';
                c.style.color = '#2B1F1A';
            });
            this.style.background = '#1F6F78';
            this.style.color = '#FFFFFF';
        });
    });
});

// Save staff function
async function saveStaff(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const submitBtn = document.getElementById('submitBtn');
    const originalContent = submitBtn.innerHTML;
    
    // Validation
    const name = formData.get('name')?.trim();
    const region = formData.get('region')?.trim();
    const cost = formData.get('cost_per_day');
    
    if (!name || name.length < 2) {
        showNotification('error', 'Please enter a valid name');
        return false;
    }
    
    if (!region) {
        showNotification('error', 'Please enter a region');
        return false;
    }
    
    if (!cost || parseFloat(cost) <= 0) {
        showNotification('error', 'Please enter a valid cost per day');
        return false;
    }
    
    // Loading state
    submitBtn.innerHTML = '<i data-lucide="loader-2" class="spin"></i> Saving...';
    submitBtn.disabled = true;
    lucide.createIcons();
    
    try {
        const response = await fetch('index.php?action=create_staff', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Staff member added successfully');
            form.reset();
            
            setTimeout(() => {
                window.location.href = 'index.php?action=manage_staff';
            }, 1500);
        } else {
            throw new Error(data.message || 'Failed to add staff');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', error.message || 'Failed to add staff');
        
        submitBtn.innerHTML = originalContent;
        submitBtn.disabled = false;
        lucide.createIcons();
    }
    
    return false;
}

// Notification system
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    
    notification.innerHTML = `
        <i data-lucide="${type === 'success' ? 'check-circle' : 'alert-circle'}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    lucide.createIcons();
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.2s ease forwards';
        setTimeout(() => notification.remove(), 200);
    }, 4000);
}

// Add styles
const style = document.createElement('style');
style.textContent = `
    .notification {
        position: fixed;
        top: 24px;
        right: 24px;
        padding: 14px 20px;
        background: #FFFFFF;
        border: 1px solid #E2E6E6;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        animation: slideIn 0.2s ease forwards;
        max-width: 360px;
    }
    
    .notification.success {
        border-left: 4px solid #1F6F78;
    }
    
    .notification.error {
        border-left: 4px solid #B33E3E;
    }
    
    .notification i {
        width: 18px;
        height: 18px;
    }
    
    .notification.success i {
        color: #1F6F78;
    }
    
    .notification.error i {
        color: #B33E3E;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideOut {
        to {
            opacity: 0;
            transform: translateX(20px);
        }
    }
    
    .spin {
        animation: rotate 1s linear infinite;
    }
    
    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>