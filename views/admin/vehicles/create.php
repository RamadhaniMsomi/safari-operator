<?php
$pageTitle = 'Add Vehicle';
require __DIR__ . '/../layouts/header.php';

$regions = $regions ?? [];
$seasons = $seasons ?? [];
?>

<div class="create-container">
    <!-- Header with back button - Chocolate style -->
    <div class="page-header">
        <a href="index.php?action=manage_vehicles" class="back-link">
            <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
            <span style="color: #2B1F1A;">Back to vehicles</span>
        </a>
        <span class="header-badge" style="background: #F6F8F8; color: #2B1F1A; border: 1px solid #E2E6E6;">New Vehicle</span>
    </div>

    <!-- Form Card -->
    <div class="form-card" style="border-color: #E2E6E6;">
        <div class="form-card-header" style="border-bottom-color: #E2E6E6;">
            <div class="header-icon" style="background: #2B1F1A;">
                <i data-lucide="truck" style="color: white;"></i>
            </div>
            <div class="header-title">
                <h2 style="color: #2B1F1A;">Add New Vehicle</h2>
                <p style="color: #666;">Enter vehicle details and rates</p>
            </div>
        </div>

        <form id="createVehicleForm" onsubmit="return saveVehicle(event)" class="vehicle-form">
            <!-- Vehicle Name -->
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">
                    <i data-lucide="truck" style="color: #1F6F78;"></i>
                    Vehicle Name
                    <span class="required" style="color: #B33E3E;">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       placeholder="e.g., Toyota Land Cruiser" 
                       required
                       class="form-input"
                       style="border-color: #E2E6E6;">
            </div>
            
            <!-- Region -->
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">
                    <i data-lucide="map-pin" style="color: #1F6F78;"></i>
                    Region
                    <span class="required" style="color: #B33E3E;">*</span>
                </label>
                <select name="region" required class="form-select" style="border-color: #E2E6E6;">
                    <option value="">Select Region</option>
                    <?php 
                    $regionOptions = !empty($regions) ? array_column($regions, 'region') : ['Northern Circuit', 'Southern Circuit', 'Serengeti', 'Ngorongoro', 'Tarangire', 'Arusha'];
                    foreach ($regionOptions as $region): 
                    ?>
                    <option value="<?php echo htmlspecialchars($region); ?>">
                        <?php echo ucfirst(htmlspecialchars($region)); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <div class="input-hint" style="color: #666;">
                    <i data-lucide="info" style="color: #1F6F78;"></i>
                    Primary operating region for this vehicle
                </div>
            </div>

            <!-- Season -->
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">
                    <i data-lucide="sun" style="color: #1F6F78;"></i>
                    Season
                    <span class="required" style="color: #B33E3E;">*</span>
                </label>
                <select name="season" required class="form-select" style="border-color: #E2E6E6;">
                    <option value="">Select Season</option>
                    <option value="low">Low Season</option>
                    <option value="high">High Season</option>
                    <option value="peak">Peak Season</option>
                </select>
                <div class="input-hint" style="color: #666;">
                    <i data-lucide="calendar" style="color: #1F6F78;"></i>
                    Rates vary by season
                </div>
            </div>

            <!-- Capacity -->
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">
                    <i data-lucide="users" style="color: #1F6F78;"></i>
                    Capacity (seats)
                </label>
                <input type="number" 
                       name="capacity" 
                       min="1" 
                       placeholder="e.g., 7"
                       class="form-input"
                       style="border-color: #E2E6E6;">
                <div class="input-hint" style="color: #666;">
                    <i data-lucide="info" style="color: #1F6F78;"></i>
                    Maximum number of passengers
                </div>
            </div>

            <!-- Rates Section -->
            <div class="rates-section" style="background: #F6F8F8;">
                <h3 style="color: #2B1F1A;">Pricing</h3>
                
                <div class="form-row">
                    <!-- Rate Per Day -->
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="dollar-sign" style="color: #1F6F78;"></i>
                            Rate Per Day ($)
                        </label>
                        <div class="currency-input">
                            <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                            <input type="number" 
                                   name="rate_per_day" 
                                   step="0.01" 
                                   min="0" 
                                   placeholder="0.00"
                                   class="form-input currency-field"
                                   style="border-color: #E2E6E6;">
                        </div>
                    </div>

                    <!-- Rate Per Day Trip -->
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="dollar-sign" style="color: #1F6F78;"></i>
                            Rate Per Day Trip ($)
                        </label>
                        <div class="currency-input">
                            <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                            <input type="number" 
                                   name="rate_per_day_trip" 
                                   step="0.01" 
                                   min="0" 
                                   placeholder="0.00"
                                   class="form-input currency-field"
                                   style="border-color: #E2E6E6;">
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <!-- Rate Per Transfer -->
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="dollar-sign" style="color: #1F6F78;"></i>
                            Rate Per Transfer ($)
                        </label>
                        <div class="currency-input">
                            <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                            <input type="number" 
                                   name="rate_per_transfer" 
                                   step="0.01" 
                                   min="0" 
                                   placeholder="0.00"
                                   class="form-input currency-field"
                                   style="border-color: #E2E6E6;">
                        </div>
                    </div>
                </div>
                
                <div class="input-hint" style="color: #666; margin-top: 8px;">
                    <i data-lucide="info" style="color: #1F6F78;"></i>
                    Leave blank if not applicable for this vehicle
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-actions" style="border-top-color: #E2E6E6;">
                <a href="index.php?action=manage_vehicles" class="btn btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
                    <i data-lucide="x" style="color: #2B1F1A;"></i>
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary" style="background: #1F6F78; color: white;">
                    <i data-lucide="save" style="color: white;"></i>
                    Save Vehicle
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
.vehicle-form {
    padding: 28px;
}

.form-group {
    margin-bottom: 24px;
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

/* Rates Section */
.rates-section {
    padding: 20px;
    border-radius: 16px;
    background: #F6F8F8;
    margin: 24px 0;
}

.rates-section h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 16px 0;
    color: #2B1F1A;
}

/* Form Row */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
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

/* Form Actions */
.form-actions {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
    margin-top: 32px;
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
// Save vehicle
async function saveVehicle(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const submitButton = form.querySelector('button[type="submit"]');
    const originalContent = submitButton.innerHTML;
    
    // Show loading state
    submitButton.innerHTML = '<i data-lucide="loader-2" class="spin"></i> Saving...';
    submitButton.disabled = true;
    lucide.createIcons();
    
    try {
        const response = await fetch('index.php?action=create_vehicle', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Vehicle added successfully');
            
            setTimeout(() => {
                window.location.href = 'index.php?action=manage_vehicles';
            }, 1500);
        } else {
            showNotification('error', data.message || 'Failed to add vehicle');
            submitButton.innerHTML = originalContent;
            submitButton.disabled = false;
            lucide.createIcons();
        }
    } catch (error) {
        showNotification('error', 'Failed to add vehicle');
        submitButton.innerHTML = originalContent;
        submitButton.disabled = false;
        lucide.createIcons();
    }
}

// Notification system
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i data-lucide="${type === 'success' ? 'check-circle' : 'alert-circle'}"></i>
        <span>${message}</span>
        <button onclick="this.parentNode.remove()" style="background: none; border: none; color: white; margin-left: 12px; cursor: pointer;">&times;</button>
    `;
    
    document.body.appendChild(notification);
    lucide.createIcons();
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 4000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    .notification {
        position: fixed;
        top: 80px;
        right: 20px;
        padding: 14px 20px;
        color: white;
        border-radius: 40px;
        font-size: 14px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideIn 0.3s ease;
    }
    
    .notification.success {
        background: #1F6F78;
    }
    
    .notification.error {
        background: #B33E3E;
    }
    
    .notification i {
        width: 18px;
        height: 18px;
    }
    
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOut {
        to { transform: translateX(100%); opacity: 0; }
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

<?php require __DIR__ . '/../layouts/footer.php'; ?>