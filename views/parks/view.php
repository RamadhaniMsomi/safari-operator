<?php
$pageTitle = 'Park Details: ' . htmlspecialchars($park['name']);
require __DIR__ . '/../layouts/header.php';
?>

<div class="view-container">
    <!-- Header with back button and actions -->
    <div class="view-header">
        <div class="header-left">
            <a href="index.php?action=manage_parks" class="back-link">
                <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
                <span style="color: #2B1F1A;">Back to parks</span>
            </a>
        </div>
        
        <div class="header-actions">
            <a href="index.php?action=edit_park&id=<?php echo $park['id']; ?>" class="btn btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
                <i data-lucide="edit-2" style="color: #1F6F78;"></i>
                Edit
            </a>
        </div>
    </div>
    
    <!-- Park Title -->
    <div class="park-title">
        <h1 style="color: #2B1F1A;"><?php echo htmlspecialchars($park['name']); ?></h1>
        <div class="title-meta">
            <?php if ($park['status'] === 'active'): ?>
                <span class="status-badge" style="background: #E6F2F3; color: #1F6F78;">
                    <i data-lucide="check-circle" style="width: 14px;"></i>
                    Active
                </span>
            <?php else: ?>
                <span class="status-badge" style="background: #FBE9E9; color: #B33E3E;">
                    <i data-lucide="pause-circle" style="width: 14px;"></i>
                    Inactive
                </span>
            <?php endif; ?>
            
            <span style="color: #666; font-size: 14px;">
                <i data-lucide="calendar" style="width: 14px;"></i>
                Added <?php echo date('M Y', strtotime($park['created_at'])); ?>
            </span>
        </div>
    </div>
    
    <!-- Description card -->
    <?php if ($park['description']): ?>
    <div class="description-card" style="background: #F6F8F8; border-color: #E2E6E6;">
        <p style="color: #2B1F1A;"><?php echo htmlspecialchars($park['description']); ?></p>
    </div>
    <?php endif; ?>
    
    <!-- Feature badges -->
    <div class="feature-badges">
        <div class="feature-badge" style="border-color: #E2E6E6;">
            <i data-lucide="road" style="color: <?php echo $park['has_transit'] === 'yes' ? '#C6A969' : '#999'; ?>;"></i>
            <span style="color: #2B1F1A;">Transit route</span>
            <span class="badge-status" style="background: <?php echo $park['has_transit'] === 'yes' ? '#F5F1E8' : '#F6F8F8'; ?>; color: <?php echo $park['has_transit'] === 'yes' ? '#C6A969' : '#666'; ?>;">
                <?php echo $park['has_transit'] === 'yes' ? 'Available' : 'Not available'; ?>
            </span>
        </div>
        
        <div class="feature-badge" style="border-color: #E2E6E6;">
            <i data-lucide="mountain" style="color: <?php echo $park['has_crater'] === 'yes' ? '#1F6F78' : '#999'; ?>;"></i>
            <span style="color: #2B1F1A;">Crater</span>
            <span class="badge-status" style="background: <?php echo $park['has_crater'] === 'yes' ? '#E6F2F3' : '#F6F8F8'; ?>; color: <?php echo $park['has_crater'] === 'yes' ? '#1F6F78' : '#666'; ?>;">
                <?php echo $park['has_crater'] === 'yes' ? 'Available' : 'Not available'; ?>
            </span>
        </div>
    </div>
    
    <!-- Current Fees - Cards -->
    <h3 class="section-title" style="color: #2B1F1A;">
        <i data-lucide="tag" style="color: #1F6F78;"></i>
        Current fees
    </h3>
    
    <div class="fees-grid">
        <!-- Entry Fee -->
        <div class="fee-card" style="border-color: #E2E6E6;">
            <div class="fee-icon" style="background: #E6F2F3;">
                <i data-lucide="sign-in" style="color: #1F6F78;"></i>
            </div>
            <div class="fee-details">
                <span class="fee-label" style="color: #666;">Entry fee</span>
                <span class="fee-amount" id="entryFeeDisplay" style="color: #1F6F78;">$--.--</span>
                <span class="fee-unit" style="color: #999;">per person/day</span>
            </div>
            <a href="index.php?action=manage_park_fees&id=<?php echo $park['id']; ?>" class="fee-action" style="color: #1F6F78;">
                <i data-lucide="edit-2"></i>
            </a>
        </div>
        
        <!-- Transit Fee -->
        <?php if ($park['has_transit'] === 'yes'): ?>
        <div class="fee-card" style="border-color: #E2E6E6;">
            <div class="fee-icon" style="background: #F5F1E8;">
                <i data-lucide="road" style="color: #C6A969;"></i>
            </div>
            <div class="fee-details">
                <span class="fee-label" style="color: #666;">Transit fee</span>
                <span class="fee-amount" id="transitFeeDisplay" style="color: #C6A969;">$--.--</span>
                <span class="fee-unit" style="color: #999;">per person/day</span>
            </div>
            <a href="index.php?action=manage_park_fees&id=<?php echo $park['id']; ?>&type=transit" class="fee-action" style="color: #C6A969;">
                <i data-lucide="edit-2"></i>
            </a>
        </div>
        <?php endif; ?>
        
        <!-- Crater Fee -->
        <?php if ($park['has_crater'] === 'yes'): ?>
        <div class="fee-card" style="border-color: #E2E6E6;">
            <div class="fee-icon" style="background: #E6F2F3;">
                <i data-lucide="mountain" style="color: #1F6F78;"></i>
            </div>
            <div class="fee-details">
                <span class="fee-label" style="color: #666;">Crater fee</span>
                <span class="fee-amount" id="craterFeeDisplay" style="color: #1F6F78;">$--.--</span>
                <span class="fee-unit" style="color: #999;">per vehicle</span>
            </div>
            <a href="index.php?action=manage_crater_fee&id=<?php echo $park['id']; ?>" class="fee-action" style="color: #1F6F78;">
                <i data-lucide="edit-2"></i>
            </a>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Quick actions -->
    <h3 class="section-title" style="color: #2B1F1A;">
        <i data-lucide="zap" style="color: #1F6F78;"></i>
        Quick actions
    </h3>
    
    <div class="actions-grid">
        <a href="index.php?action=manage_park_fees&id=<?php echo $park['id']; ?>" class="action-card" style="border-color: #E2E6E6;">
            <i data-lucide="ticket" style="color: #1F6F78;"></i>
            <span style="color: #2B1F1A;">Entry fee</span>
            <i data-lucide="chevron-right" style="color: #999; margin-left: auto;"></i>
        </a>
        
        <?php if ($park['has_transit'] === 'yes'): ?>
        <a href="index.php?action=manage_park_fees&id=<?php echo $park['id']; ?>&type=transit" class="action-card" style="border-color: #E2E6E6;">
            <i data-lucide="road" style="color: #C6A969;"></i>
            <span style="color: #2B1F1A;">Transit fee</span>
            <i data-lucide="chevron-right" style="color: #999; margin-left: auto;"></i>
        </a>
        <?php endif; ?>
        
        <?php if ($park['has_crater'] === 'yes'): ?>
        <a href="index.php?action=manage_crater_fee&id=<?php echo $park['id']; ?>" class="action-card" style="border-color: #E2E6E6;">
            <i data-lucide="mountain" style="color: #1F6F78;"></i>
            <span style="color: #2B1F1A;">Crater fee</span>
            <i data-lucide="chevron-right" style="color: #999; margin-left: auto;"></i>
        </a>
        <?php endif; ?>
        
        <a href="index.php?action=edit_park&id=<?php echo $park['id']; ?>" class="action-card" style="border-color: #E2E6E6;">
            <i data-lucide="edit-2" style="color: #666;"></i>
            <span style="color: #2B1F1A;">Edit park</span>
            <i data-lucide="chevron-right" style="color: #999; margin-left: auto;"></i>
        </a>
    </div>
    
    <!-- Fee History -->
    <details class="history-section" style="border-color: #E2E6E6;" open>
        <summary style="color: #2B1F1A;">
            <i data-lucide="history" style="color: #1F6F78;"></i>
            Fee history
            <i data-lucide="chevron-down" style="color: #999; margin-left: auto;"></i>
        </summary>
        
        <div class="history-content">
            <!-- History type tabs -->
            <div class="history-tabs">
                <button class="history-tab active" data-type="entry" onclick="switchHistoryTab('entry'); setActiveHistoryTab(this)" style="border-color: #E2E6E6;">
                    <i data-lucide="tag" style="width: 14px;"></i>
                    Entry fees
                </button>
                <?php if ($park['has_transit'] === 'yes'): ?>
                <button class="history-tab" data-type="transit" onclick="switchHistoryTab('transit'); setActiveHistoryTab(this)" style="border-color: #E2E6E6;">
                    <i data-lucide="road" style="width: 14px;"></i>
                    Transit fees
                </button>
                <?php endif; ?>
                <?php if ($park['has_crater'] === 'yes'): ?>
                <button class="history-tab" data-type="crater" onclick="switchHistoryTab('crater'); setActiveHistoryTab(this)" style="border-color: #E2E6E6;">
                    <i data-lucide="mountain" style="width: 14px;"></i>
                    Crater fees
                </button>
                <?php endif; ?>
            </div>
            
            <!-- History container -->
            <div id="parkHistoryContainer" class="history-list">
                <div class="loading-spinner">
                    <div class="spinner"></div>
                    <p style="color: #666;">Loading history...</p>
                </div>
            </div>
        </div>
    </details>
    
    <!-- Danger zone -->
    <div class="danger-zone" style="border-color: #FBE9E9; background: #FFF9F9;">
        <div>
            <i data-lucide="trash-2" style="color: #B33E3E;"></i>
            <div>
                <h4 style="color: #B33E3E;">Delete park</h4>
                <p style="color: #666;">This will deactivate the park if used in quotes</p>
            </div>
        </div>
        <form method="POST" action="index.php?action=delete_park&id=<?php echo $park['id']; ?>" 
              onsubmit="return confirm('Delete this park? This action cannot be undone.');" style="margin:0">
            <button type="submit" class="btn-danger" style="background: #B33E3E; color: white;">
                Delete
            </button>
        </form>
    </div>
</div>

<style>
.view-container {
    max-width: 880px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* View Header */
.view-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}

.header-left {
    display: flex;
    align-items: center;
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

.header-actions {
    display: flex;
    gap: 8px;
}

.btn {
    padding: 10px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.15s ease;
}

.btn-secondary {
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    color: #2B1F1A;
}

.btn-secondary:active {
    background: #F6F8F8;
    transform: scale(0.98);
}

/* Park Title */
.park-title {
    margin-bottom: 24px;
}

.park-title h1 {
    font-size: 28px;
    font-weight: 600;
    margin: 0 0 12px;
    color: #2B1F1A;
}

.title-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
}

/* Description Card */
.description-card {
    padding: 20px;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    background: #F6F8F8;
    margin-bottom: 24px;
}

.description-card p {
    margin: 0;
    font-size: 14px;
    line-height: 1.6;
    color: #2B1F1A;
}

/* Feature Badges */
.feature-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 32px;
}

.feature-badge {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border: 1px solid #E2E6E6;
    border-radius: 40px;
    background: #FFFFFF;
}

.feature-badge i {
    width: 18px;
    height: 18px;
}

.badge-status {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
}

/* Section Title */
.section-title {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #2B1F1A;
}

.section-title i {
    width: 20px;
    height: 20px;
    color: #1F6F78;
}

/* Fees Grid */
.fees-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 16px;
    margin-bottom: 32px;
}

.fee-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    background: #FFFFFF;
    position: relative;
}

.fee-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.fee-icon i {
    width: 24px;
    height: 24px;
}

.fee-details {
    flex: 1;
}

.fee-label {
    display: block;
    font-size: 12px;
    color: #666;
    margin-bottom: 2px;
}

.fee-amount {
    display: block;
    font-size: 22px;
    font-weight: 700;
    line-height: 1.2;
}

.fee-unit {
    font-size: 11px;
    color: #999;
}

.fee-action {
    position: absolute;
    top: 16px;
    right: 16px;
    color: #1F6F78;
    text-decoration: none;
}

.fee-action i {
    width: 18px;
    height: 18px;
}

/* Actions Grid */
.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
    margin-bottom: 32px;
}

.action-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    border: 1px solid #E2E6E6;
    border-radius: 14px;
    text-decoration: none;
    background: #FFFFFF;
    transition: all 0.15s ease;
}

.action-card:active {
    background: #F6F8F8;
}

.action-card i:first-child {
    width: 20px;
    height: 20px;
}

.action-card span {
    font-weight: 500;
    font-size: 14px;
}

/* History Section */
.history-section {
    border: 1px solid #E2E6E6;
    border-radius: 20px;
    margin-bottom: 24px;
    background: #FFFFFF;
}

.history-section summary {
    padding: 18px 20px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    list-style: none;
}

.history-section summary i:first-child {
    width: 20px;
    height: 20px;
    color: #1F6F78;
}

.history-section summary::-webkit-details-marker {
    display: none;
}

.history-content {
    padding: 0 20px 20px;
    border-top: 1px solid #E2E6E6;
}

.history-tabs {
    display: flex;
    gap: 8px;
    margin: 20px 0 16px;
    overflow-x: auto;
    padding-bottom: 4px;
}

.history-tab {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    color: #2B1F1A;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.history-tab.active {
    background: #1F6F78;
    border-color: #1F6F78;
    color: white;
}

.history-tab.active i {
    color: white;
}

.history-list {
    min-height: 200px;
}

.loading-spinner {
    text-align: center;
    padding: 40px;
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

/* History Items */
.history-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    border: 1px solid #E2E6E6;
    border-radius: 14px;
    margin-bottom: 12px;
}

.history-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.history-icon i {
    width: 20px;
    height: 20px;
}

.history-details {
    flex: 1;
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
    font-size: 11px;
}

.history-year {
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

.empty-history {
    text-align: center;
    padding: 40px;
    color: #666;
}

.empty-history i {
    width: 40px;
    height: 40px;
    color: #E2E6E6;
    margin-bottom: 16px;
}

/* Danger Zone */
.danger-zone {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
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
    .danger-zone {
        flex-direction: column;
        gap: 16px;
        text-align: center;
    }
    
    .danger-zone > div:first-child {
        flex-direction: column;
        text-align: center;
    }
    
    .view-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .park-title h1 {
        font-size: 24px;
    }
}
</style>

<script>
let parkId = <?php echo $park['id']; ?>;

document.addEventListener('DOMContentLoaded', function() {
    loadCurrentFees();
    switchHistoryTab('entry');
    lucide.createIcons();
});

// Load current fees
async function loadCurrentFees() {
    try {
        const response = await fetch(`index.php?action=get_park_fees&id=${parkId}`);
        const result = await response.json();
        
        if (result.success) {
            const fees = result.data;
            
            // Entry fee
            const entryDisplay = document.getElementById('entryFeeDisplay');
            if (entryDisplay && fees.entry_fee) {
                entryDisplay.textContent = `$${parseFloat(fees.entry_fee).toFixed(2)}`;
            } else if (entryDisplay) {
                entryDisplay.textContent = `$0.00`;
            }
            
            // Transit fee
            const transitDisplay = document.getElementById('transitFeeDisplay');
            if (transitDisplay && fees.transit_fee) {
                transitDisplay.textContent = `$${parseFloat(fees.transit_fee).toFixed(2)}`;
            } else if (transitDisplay) {
                transitDisplay.textContent = `$0.00`;
            }
            
            // Crater fee
            const craterDisplay = document.getElementById('craterFeeDisplay');
            if (craterDisplay && fees.crater_fee) {
                craterDisplay.textContent = `$${parseFloat(fees.crater_fee).toFixed(2)}`;
            } else if (craterDisplay) {
                craterDisplay.textContent = `$0.00`;
            }
        }
    } catch (error) {
        console.error('Error loading fees:', error);
    }
}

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

// Switch history tab
async function switchHistoryTab(feeType) {
    const container = document.getElementById('parkHistoryContainer');
    container.innerHTML = `
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p style="color: #666;">Loading ${feeType} history...</p>
        </div>
    `;
    
    try {
        const response = await fetch(`index.php?action=get_park_fees_history&id=${parkId}&fee_type=${feeType}`);
        const result = await response.json();
        
        if (result.success && result.data && result.data.length > 0) {
            let html = '';
            
            result.data.forEach(fee => {
                const amount = feeType === 'crater' ? fee.fee_per_vehicle : fee.amount;
                const formattedAmount = `$${parseFloat(amount).toFixed(2)}`;
                const statusClass = fee.status === 'active' ? 'active' : 'inactive';
                const date = new Date(fee.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                
                let icon = feeType === 'entry' ? 'tag' : (feeType === 'transit' ? 'road' : 'mountain');
                let iconBg = feeType === 'entry' ? '#E6F2F3' : (feeType === 'transit' ? '#F5F1E8' : '#E6F2F3');
                let iconColor = feeType === 'entry' ? '#1F6F78' : (feeType === 'transit' ? '#C6A969' : '#1F6F78');
                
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
                            <div style="font-size: 10px; color: #999; margin-top: 4px;">${date}</div>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
            lucide.createIcons();
        } else {
            let icon = feeType === 'entry' ? 'tag' : (feeType === 'transit' ? 'road' : 'mountain');
            
            container.innerHTML = `
                <div class="empty-history">
                    <i data-lucide="${icon}"></i>
                    <h4 style="color: #666;">No ${feeType} fee history</h4>
                    <p style="color: #999; font-size: 13px;">Add a ${feeType} fee to see history</p>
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
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>