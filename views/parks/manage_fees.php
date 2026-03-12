<?php
$pageTitle = $title;
require __DIR__ . '/../layouts/header.php';
?>

<div class="fees-container">
    <!-- Back button and title -->
    <div class="page-header">
        <a href="index.php?action=view_park&id=<?php echo $park['id']; ?>" class="back-link">
            <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
            <span style="color: #2B1F1A;">Back to park</span>
        </a>
        <div>
            <h1 style="color: #2B1F1A;"><?php echo htmlspecialchars($title); ?></h1>
            <div class="park-meta">
                <span class="park-name" style="color: #1F6F78;"><?php echo htmlspecialchars($park['name']); ?></span>
                <?php if ($park['has_transit'] === 'yes'): ?>
                <span class="feature-tag" style="background: #F5F1E8; color: #C6A969;">
                    <i data-lucide="road" style="width: 12px;"></i> Transit
                </span>
                <?php endif; ?>
                <?php if ($park['has_crater'] === 'yes'): ?>
                <span class="feature-tag" style="background: #E6F2F3; color: #1F6F78;">
                    <i data-lucide="mountain" style="width: 12px;"></i> Crater
                </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Current Fees - Cards -->
    <div class="fees-grid">
        <!-- Entry Fee Card -->
        <div class="fee-card" style="border-color: #E2E6E6;">
            <div class="fee-icon" style="background: #E6F2F3;">
                <i data-lucide="sign-in" style="color: #1F6F78;"></i>
            </div>
            <div class="fee-content">
                <span class="fee-label" style="color: #666;">Entry Fee</span>
                <?php if ($entryFee): ?>
                    <span class="fee-amount" style="color: #1F6F78;">$<?php echo number_format($entryFee, 2); ?></span>
                    <span class="fee-status active" style="background: #E6F2F3; color: #1F6F78;">Active</span>
                <?php else: ?>
                    <span class="fee-amount" style="color: #999;">$0.00</span>
                    <span class="fee-status inactive" style="background: #FBE9E9; color: #B33E3E;">Not set</span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Transit Fee Card -->
        <div class="fee-card <?php echo $park['has_transit'] !== 'yes' ? 'disabled' : ''; ?>" style="border-color: #E2E6E6; <?php echo $park['has_transit'] !== 'yes' ? 'opacity: 0.6;' : ''; ?>">
            <div class="fee-icon" style="background: <?php echo $park['has_transit'] === 'yes' ? '#F5F1E8' : '#F6F8F8'; ?>;">
                <i data-lucide="road" style="color: <?php echo $park['has_transit'] === 'yes' ? '#C6A969' : '#999'; ?>;"></i>
            </div>
            <div class="fee-content">
                <span class="fee-label" style="color: #666;">Transit Fee</span>
                <?php if ($park['has_transit'] === 'yes'): ?>
                    <?php if ($transitFee): ?>
                        <span class="fee-amount" style="color: #C6A969;">$<?php echo number_format($transitFee, 2); ?></span>
                        <span class="fee-status active" style="background: #F5F1E8; color: #C6A969;">Active</span>
                    <?php else: ?>
                        <span class="fee-amount" style="color: #999;">$0.00</span>
                        <span class="fee-status" style="background: #F5F1E8; color: #C6A969;">Required</span>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="fee-amount" style="color: #999;">—</span>
                    <span class="fee-status" style="background: #F6F8F8; color: #666;">N/A</span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Crater Fee Card -->
        <?php if ($park['has_crater'] === 'yes'): ?>
        <div class="fee-card" style="border-color: #E2E6E6;">
            <div class="fee-icon" style="background: #E6F2F3;">
                <i data-lucide="mountain" style="color: #1F6F78;"></i>
            </div>
            <div class="fee-content">
                <span class="fee-label" style="color: #666;">Crater Fee</span>
                <?php 
                $craterFee = $this->craterFeeModel->getCurrentFee($park['id']);
                ?>
                <?php if ($craterFee): ?>
                    <span class="fee-amount" style="color: #1F6F78;">$<?php echo number_format($craterFee['fee_per_vehicle'], 2); ?></span>
                    <span class="fee-status" style="background: #E6F2F3; color: #1F6F78;">Per vehicle</span>
                    <a href="index.php?action=manage_crater_fee&id=<?php echo $park['id']; ?>" class="fee-action" style="color: #1F6F78;">
                        <i data-lucide="edit-2"></i>
                    </a>
                <?php else: ?>
                    <span class="fee-amount" style="color: #999;">$0.00</span>
                    <span class="fee-status" style="background: #F5F1E8; color: #C6A969;">Required</span>
                    <a href="index.php?action=manage_crater_fee&id=<?php echo $park['id']; ?>" class="fee-action" style="background: #1F6F78; color: white; padding: 4px 12px; border-radius: 20px; text-decoration: none; font-size: 12px; display: inline-flex; align-items: center; gap: 4px;">
                        <i data-lucide="plus" style="width: 14px;"></i> Set fee
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Update Fee Form -->
    <div class="form-card" style="border-color: #E2E6E6;">
        <div class="form-card-header" style="border-bottom-color: #E2E6E6; background: #F6F8F8;">
            <h3 style="color: #2B1F1A;">
                <i data-lucide="edit-2" style="color: #1F6F78;"></i>
                Update Park Fee
            </h3>
        </div>
        
        <form method="POST" action="index.php?action=manage_park_fees&id=<?php echo $park['id']; ?>" class="fee-form">
            <!-- Fee Type Selection -->
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">
                    Fee type <span class="required" style="color: #B33E3E;">*</span>
                </label>
                <div class="fee-type-options">
                    <label class="fee-type-option" style="border-color: #E2E6E6;">
                        <input type="radio" name="fee_type" value="entry" required>
                        <span style="color: #2B1F1A;">Entry fee</span>
                    </label>
                    <?php if ($park['has_transit'] === 'yes'): ?>
                    <label class="fee-type-option" style="border-color: #E2E6E6;">
                        <input type="radio" name="fee_type" value="transit" required>
                        <span style="color: #2B1F1A;">Transit fee</span>
                    </label>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Amount and Year -->
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        Amount ($) <span class="required" style="color: #B33E3E;">*</span>
                    </label>
                    <div class="currency-input">
                        <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                        <input type="number" 
                               step="0.01" 
                               min="0" 
                               max="9999.99"
                               name="amount"
                               placeholder="0.00"
                               required
                               class="form-input currency-field"
                               style="border-color: #E2E6E6;">
                    </div>
                    <span class="input-hint" style="color: #666;">Per person per day</span>
                </div>
                
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        Effective year <span class="required" style="color: #B33E3E;">*</span>
                    </label>
                    <select name="year" required class="form-select" style="border-color: #E2E6E6;">
                        <option value="">Select year</option>
                        <?php 
                        $currentYear = date('Y');
                        $startYear = $currentYear - 2;
                        $endYear = $currentYear + 5;
                        for ($year = $startYear; $year <= $endYear; $year++): 
                            $selected = ($year == $currentYear) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $year; ?>" <?php echo $selected; ?>>
                                <?php echo $year; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn-primary" style="background: #1F6F78; color: white; width: 100%;">
                <i data-lucide="save" style="color: white;"></i>
                Update Fee
            </button>
        </form>
    </div>

    <!-- Fee History -->
    <div class="history-card" style="border-color: #E2E6E6;">
        <div class="history-header" style="border-bottom-color: #E2E6E6; background: #F6F8F8;">
            <i data-lucide="history" style="color: #1F6F78;"></i>
            <h3 style="color: #2B1F1A;">Fee History</h3>
        </div>
        
        <!-- Filter tabs for history -->
        <div class="history-tabs">
            <button class="history-tab active" data-type="entry" onclick="loadFeeHistory('entry'); setActiveHistoryTab(this)" style="border-color: #E2E6E6;">
                Entry fees
            </button>
            <?php if ($park['has_transit'] === 'yes'): ?>
            <button class="history-tab" data-type="transit" onclick="loadFeeHistory('transit'); setActiveHistoryTab(this)" style="border-color: #E2E6E6;">
                Transit fees
            </button>
            <?php endif; ?>
            <?php if ($park['has_crater'] === 'yes'): ?>
            <button class="history-tab" data-type="crater" onclick="loadFeeHistory('crater'); setActiveHistoryTab(this)" style="border-color: #E2E6E6;">
                Crater fees
            </button>
            <?php endif; ?>
        </div>
        
        <!-- History List Container -->
        <div id="feeHistoryContainer" class="history-list">
            <?php if (empty($feeHistory)): ?>
                <div class="empty-history">
                    <i data-lucide="history" style="color: #E2E6E6;"></i>
                    <h4 style="color: #666;">No fee history</h4>
                    <p style="color: #999;">Updates will appear here</p>
                </div>
            <?php else: ?>
                <!-- History items will be loaded via JS, default show entry fees -->
                <div id="historyItems"></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.fees-container {
    max-width: 780px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* Page Header */
.page-header {
    display: flex;
    align-items: center;
    gap: 16px;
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
    margin: 0 0 8px;
    color: #2B1F1A;
}

.park-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.park-name {
    font-size: 14px;
    font-weight: 500;
    color: #1F6F78;
}

.feature-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
}

.feature-tag i {
    width: 12px;
    height: 12px;
}

/* Fees Grid */
.fees-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.fee-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    position: relative;
}

.fee-card.disabled {
    opacity: 0.6;
}

.fee-icon {
    width: 48px;
    height: 48px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.fee-icon i {
    width: 22px;
    height: 22px;
}

.fee-content {
    flex: 1;
}

.fee-label {
    display: block;
    font-size: 12px;
    color: #666;
    margin-bottom: 4px;
}

.fee-amount {
    display: block;
    font-size: 24px;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 4px;
}

.fee-status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
}

.fee-action {
    position: absolute;
    top: 16px;
    right: 16px;
    text-decoration: none;
}

.fee-action i {
    width: 18px;
    height: 18px;
}

/* Form Card */
.form-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 24px;
}

.form-card-header {
    padding: 18px 20px;
    border-bottom: 1px solid #E2E6E6;
    background: #F6F8F8;
}

.form-card-header h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-card-header i {
    width: 18px;
    height: 18px;
    color: #1F6F78;
}

.fee-form {
    padding: 24px;
}

/* Form Elements */
.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #2B1F1A;
    margin-bottom: 8px;
}

.required {
    color: #B33E3E;
}

.form-input, .form-select {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid #E2E6E6;
    border-radius: 12px;
    font-size: 14px;
    color: #2B1F1A;
    background: white;
    transition: all 0.15s ease;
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
    background-position: right 12px center;
    padding-right: 40px;
}

.currency-input {
    position: relative;
}

.currency-symbol {
    position: absolute;
    left: 16px;
    top: 12px;
    font-size: 14px;
    font-weight: 500;
    color: #2B1F1A;
    z-index: 1;
}

.currency-field {
    padding-left: 36px;
}

.input-hint {
    display: block;
    font-size: 11px;
    color: #666;
    margin-top: 6px;
}

/* Fee Type Options */
.fee-type-options {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.fee-type-option {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    padding: 10px 16px;
    border-radius: 30px;
    border: 1px solid #E2E6E6;
    cursor: pointer;
    flex: 1 1 auto;
    transition: all 0.15s ease;
}

.fee-type-option:active {
    background: #F6F8F8;
}

.fee-type-option input[type="radio"] {
    margin: 0;
    accent-color: #1F6F78;
}

.fee-type-option span {
    font-size: 14px;
    color: #2B1F1A;
}

/* Button */
.btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 24px;
    background: #1F6F78;
    color: white;
    border: none;
    border-radius: 40px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.15s ease;
}

.btn-primary:active {
    background: #185B62;
    transform: scale(0.98);
}

.btn-primary i {
    width: 16px;
    height: 16px;
    color: white;
}

/* History Card */
.history-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 20px;
    overflow: hidden;
}

.history-header {
    padding: 18px 20px;
    border-bottom: 1px solid #E2E6E6;
    background: #F6F8F8;
    display: flex;
    align-items: center;
    gap: 8px;
}

.history-header i {
    width: 18px;
    height: 18px;
    color: #1F6F78;
}

.history-header h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    color: #2B1F1A;
}

/* History Tabs */
.history-tabs {
    padding: 16px 20px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    gap: 8px;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.history-tab {
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    color: #2B1F1A;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.history-tab:active {
    transform: scale(0.95);
}

.history-tab.active {
    background: #1F6F78;
    border-color: #1F6F78;
    color: white;
}

/* History List */
.history-list {
    padding: 20px;
}

.empty-history {
    text-align: center;
    padding: 40px 20px;
    color: #666;
}

.empty-history i {
    width: 40px;
    height: 40px;
    color: #E2E6E6;
    margin-bottom: 16px;
}

.empty-history h4 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 8px;
    color: #666;
}

.empty-history p {
    font-size: 13px;
    margin: 0;
    color: #999;
}

/* History Items */
.history-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 14px;
    margin-bottom: 12px;
    transition: all 0.15s ease;
}

.history-item:last-child {
    margin-bottom: 0;
}

.history-item:hover {
    background: #F6F8F8;
}

.history-icon {
    width: 44px;
    height: 44px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.history-icon i {
    width: 18px;
    height: 18px;
}

.history-details {
    flex: 1;
    min-width: 0;
}

.history-amount {
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 4px;
}

.history-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.history-year {
    font-size: 12px;
    color: #999;
}

.history-status {
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 500;
}

.history-status.active {
    background: #E6F2F3;
    color: #1F6F78;
}

.history-status.inactive {
    background: #FBE9E9;
    color: #B33E3E;
}

.history-date {
    font-size: 10px;
    color: #999;
    margin-top: 4px;
}

/* Loading Spinner */
.loading-spinner {
    text-align: center;
    padding: 30px;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 3px solid #E2E6E6;
    border-top-color: #1F6F78;
    border-radius: 50%;
    margin: 0 auto 16px;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 640px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .fee-type-options {
        flex-direction: column;
    }
    
    .fee-type-option {
        width: 100%;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .fees-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
let currentParkId = <?php echo $park['id']; ?>;
let currentFeeType = 'entry';

// Set active history tab
function setActiveHistoryTab(btn) {
    document.querySelectorAll('.history-tab').forEach(el => {
        el.classList.remove('active');
        el.style.background = '#FFFFFF';
        el.style.color = '#2B1F1A';
        el.style.borderColor = '#E2E6E6';
    });
    btn.classList.add('active');
    btn.style.background = '#1F6F78';
    btn.style.color = 'white';
    btn.style.borderColor = '#1F6F78';
}

// Load fee history for selected type
async function loadFeeHistory(feeType) {
    currentFeeType = feeType;
    
    const container = document.getElementById('feeHistoryContainer');
    
    // Show loading state
    container.innerHTML = `
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p style="color: #666;">Loading history...</p>
        </div>
    `;
    
    try {
        const response = await fetch(`index.php?action=get_park_fees_history&id=${currentParkId}&fee_type=${feeType}`);
        const result = await response.json();
        
        if (result.success && result.data && result.data.length > 0) {
            let html = '<div style="display: flex; flex-direction: column; gap: 12px;">';
            
            result.data.forEach(fee => {
                const amount = feeType === 'crater' ? fee.fee_per_vehicle : fee.amount;
                const formattedAmount = `$${parseFloat(amount).toFixed(2)}`;
                const statusClass = fee.status === 'active' ? 'active' : 'inactive';
                const date = new Date(fee.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                
                let icon = 'tag';
                let iconBg = '#E6F2F3';
                let iconColor = '#1F6F78';
                
                if (feeType === 'transit') {
                    icon = 'road';
                    iconBg = '#F5F1E8';
                    iconColor = '#C6A969';
                } else if (feeType === 'crater') {
                    icon = 'mountain';
                    iconBg = '#E6F2F3';
                    iconColor = '#1F6F78';
                }
                
                html += `
                    <div class="history-item">
                        <div class="history-icon" style="background: ${iconBg};">
                            <i data-lucide="${icon}" style="color: ${iconColor};"></i>
                        </div>
                        <div class="history-details">
                            <div class="history-amount" style="color: ${iconColor};">${formattedAmount}</div>
                            <div class="history-meta">
                                <span class="history-year">${fee.effective_year || 'N/A'}</span>
                                <span class="history-status ${statusClass}" style="background: ${fee.status === 'active' ? '#E6F2F3' : '#FBE9E9'}; color: ${fee.status === 'active' ? '#1F6F78' : '#B33E3E'};">${fee.status}</span>
                            </div>
                            <div class="history-date">${date}</div>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            container.innerHTML = html;
            lucide.createIcons();
        } else {
            let icon = feeType === 'entry' ? 'tag' : (feeType === 'transit' ? 'road' : 'mountain');
            
            container.innerHTML = `
                <div class="empty-history">
                    <i data-lucide="${icon}"></i>
                    <h4 style="color: #666;">No ${feeType} fee history</h4>
                    <p style="color: #999;">Add a ${feeType} fee to see history</p>
                </div>
            `;
            lucide.createIcons();
        }
    } catch (error) {
        console.error('Error loading history:', error);
        container.innerHTML = `
            <div class="empty-history" style="color: #B33E3E;">
                <i data-lucide="alert-circle" style="color: #B33E3E;"></i>
                <p style="font-size: 13px;">Failed to load history</p>
            </div>
        `;
        lucide.createIcons();
    }
}

// Load entry fee history by default
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($feeHistory)): ?>
    loadFeeHistory('entry');
    <?php endif; ?>
    lucide.createIcons();
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>