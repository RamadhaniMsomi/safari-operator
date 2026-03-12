<?php
// views/quotes/preview.php
$pageTitle = 'Quote Preview';
require __DIR__ . '/../layouts/header.php';

$calculation = $calculation ?? [];
$input_data = $input_data ?? [];
$breakdown = $calculation['breakdown'] ?? [];

$total_cost = $calculation['total_cost'] ?? 0;
$selling_price = $calculation['selling_price_per_person'] ?? 0;
$adults = $calculation['adults_count'] ?? 1;
$children = $calculation['children_count'] ?? 0;
$total_people = $calculation['total_people'] ?? 1;
$profit_pct = $calculation['profit_percentage'] ?? 0;
$grand_total = $selling_price * $total_people;
$profit_amount = $grand_total - $total_cost;
?>

<div class="preview-container">
    <!-- Header -->
    <div class="preview-header">
        <div class="header-left">
            <a href="javascript:history.back()" class="back-link">
                <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
                <span style="color: #2B1F1A;">Back to edit</span>
            </a>
        </div>
        <div class="header-title">
            <h1 style="color: #2B1F1A;">Quote Preview</h1>
            <p style="color: #666;">Review your safari quote before saving</p>
        </div>
        <div class="header-badge" style="background: #E6F2F3; color: #1F6F78;">
            <i data-lucide="eye"></i>
            <span>Preview Mode</span>
        </div>
    </div>

    <!-- Save Prompt -->
    <div class="save-prompt" style="background: #E6F2F3; border-color: #1F6F78;">
        <i data-lucide="check-circle" style="color: #1F6F78;"></i>
        <div>
            <h3 style="color: #1F6F78;">Ready to Save?</h3>
            <p style="color: #2B1F1A;">This quote has been calculated but not yet saved. Click the button below to save it permanently.</p>
        </div>
        <form method="POST" action="index.php?action=save_quote">
            <button type="submit" class="btn-primary" style="background: #1F6F78;">
                <i data-lucide="save" style="color: white;"></i>
                Save Quote
            </button>
        </form>
    </div>

    <!-- Client Summary Card -->
    <div class="summary-card" style="border-color: #E2E6E6;">
        <div class="summary-grid">
            <div class="summary-item">
                <i data-lucide="user" style="color: #1F6F78;"></i>
                <div>
                    <span class="summary-label" style="color: #666;">Client</span>
                    <span class="summary-value" style="color: #2B1F1A;"><?= htmlspecialchars($input_data['client_name'] ?? 'N/A') ?></span>
                </div>
            </div>
            <div class="summary-item">
                <i data-lucide="users" style="color: #1F6F78;"></i>
                <div>
                    <span class="summary-label" style="color: #666;">Guests</span>
                    <span class="summary-value" style="color: #2B1F1A;"><?= $total_people ?> pax</span>
                    <span class="summary-sub" style="color: #666;"><?= $adults ?> adults, <?= $children ?> children</span>
                </div>
            </div>
            <div class="summary-item">
                <i data-lucide="calendar" style="color: #1F6F78;"></i>
                <div>
                    <span class="summary-label" style="color: #666;">Duration</span>
                    <span class="summary-value" style="color: #2B1F1A;"><?= $input_data['number_of_days'] ?? 0 ?> days</span>
                    <span class="summary-sub" style="color: #666;"><?= $input_data['number_of_nights'] ?? 0 ?> nights</span>
                </div>
            </div>
            <div class="summary-item">
                <i data-lucide="percent" style="color: #1F6F78;"></i>
                <div>
                    <span class="summary-label" style="color: #666;">Profit Margin</span>
                    <span class="summary-value" style="color: #2B1F1A;"><?= $profit_pct ?>%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Cost Breakdown -->
    <div class="cost-card" style="border-color: #E2E6E6;">
        <div class="cost-header" style="border-bottom-color: #E2E6E6;">
            <i data-lucide="pie-chart" style="color: #1F6F78;"></i>
            <h3 style="color: #2B1F1A;">Cost Breakdown</h3>
        </div>
        
        <div class="cost-items">
            <div class="cost-item">
                <span style="color: #666;">Accommodation</span>
                <span class="cost-amount" style="color: #2B1F1A;">$<?= number_format($breakdown['accommodation']['total'] ?? 0, 2) ?></span>
            </div>
            <div class="cost-item">
                <span style="color: #666;">Park Entry Fees</span>
                <span class="cost-amount" style="color: #2B1F1A;">$<?= number_format($breakdown['park_fees']['total'] ?? 0, 2) ?></span>
            </div>
            <?php if (($breakdown['crater_fees']['total'] ?? 0) > 0): ?>
            <div class="cost-item">
                <span style="color: #666;">Crater Fees</span>
                <span class="cost-amount" style="color: #2B1F1A;">$<?= number_format($breakdown['crater_fees']['total'] ?? 0, 2) ?></span>
            </div>
            <?php endif; ?>
            <div class="cost-item">
                <span style="color: #666;">Vehicle Costs</span>
                <span class="cost-amount" style="color: #2B1F1A;">$<?= number_format($breakdown['vehicles']['total'] ?? 0, 2) ?></span>
            </div>
            <div class="cost-item">
                <span style="color: #666;">Staff Costs</span>
                <span class="cost-amount" style="color: #2B1F1A;">$<?= number_format($breakdown['staff']['total'] ?? 0, 2) ?></span>
            </div>
            <?php if (($breakdown['extras']['total'] ?? 0) > 0): ?>
            <div class="cost-item">
                <span style="color: #666;">Extras</span>
                <span class="cost-amount" style="color: #2B1F1A;">$<?= number_format($breakdown['extras']['total'] ?? 0, 2) ?></span>
            </div>
            <?php endif; ?>
        </div>

        <div class="cost-total" style="border-top-color: #E2E6E6;">
            <div class="cost-item net-cost">
                <span style="color: #2B1F1A; font-weight: 600;">Net Cost</span>
                <span style="color: #2B1F1A; font-size: 18px; font-weight: 700;">$<?= number_format($total_cost, 2) ?></span>
            </div>
            <div class="cost-item profit">
                <span style="color: #1F6F78;">Profit (<?= $profit_pct ?>%)</span>
                <span style="color: #1F6F78; font-weight: 600;">+$<?= number_format($profit_amount, 2) ?></span>
            </div>
        </div>

        <div class="grand-total" style="background: #E6F2F3;">
            <div>
                <span style="color: #1F6F78;">Grand Total</span>
                <span class="grand-amount" style="color: #1F6F78;">$<?= number_format($grand_total, 2) ?></span>
            </div>
            <div class="per-person">
                <span style="color: #666;">Per person</span>
                <span style="color: #1F6F78; font-weight: 600;">$<?= number_format($selling_price, 2) ?></span>
            </div>
        </div>
    </div>

    <!-- Detailed Breakdown Tabs -->
    <div class="details-card" style="border-color: #E2E6E6;">
        <div class="details-header" style="border-bottom-color: #E2E6E6;">
            <i data-lucide="list" style="color: #1F6F78;"></i>
            <h3 style="color: #2B1F1A;">Detailed Breakdown</h3>
        </div>

        <div class="details-tabs">
            <button class="tab-btn active" onclick="showTab('accommodations')" style="color: #1F6F78; border-bottom-color: #1F6F78;">Accommodations</button>
            <?php if (!empty($breakdown['vehicles']['details'])): ?>
            <button class="tab-btn" onclick="showTab('vehicles')" style="color: #666;">Vehicles</button>
            <?php endif; ?>
            <?php if (!empty($breakdown['staff']['details'])): ?>
            <button class="tab-btn" onclick="showTab('staff')" style="color: #666;">Staff</button>
            <?php endif; ?>
            <?php if (!empty($breakdown['extras']['details'])): ?>
            <button class="tab-btn" onclick="showTab('extras')" style="color: #666;">Extras</button>
            <?php endif; ?>
        </div>

        <!-- Accommodations Tab -->
        <div id="tab-accommodations" class="tab-content active">
            <?php if (!empty($breakdown['accommodation']['details'])): ?>
                <?php foreach ($breakdown['accommodation']['details'] as $acc): ?>
                <div class="detail-item">
                    <div class="detail-title">
                        <i data-lucide="building" style="color: #1F6F78;"></i>
                        <span style="color: #2B1F1A;"><?= htmlspecialchars($acc['name']) ?></span>
                        <span class="nights-badge" style="background: #F6F8F8; color: #2B1F1A;"><?= $acc['nights'] ?> nights</span>
                    </div>
                    <div class="detail-breakdown">
                        <div class="breakdown-row">
                            <span style="color: #666;">Adult rate:</span>
                            <span style="color: #2B1F1A;">$<?= number_format($acc['adult_rate'], 2) ?> × <?= $acc['adult_count'] ?> adults × <?= $acc['nights'] ?> nights</span>
                        </div>
                        <?php if (!empty($acc['child_pricing'])): ?>
                            <?php foreach ($acc['child_pricing'] as $child): ?>
                            <div class="breakdown-row">
                                <span style="color: #666;">Child age <?= $child['age'] ?>:</span>
                                <span style="color: #2B1F1A;">$<?= number_format($child['price_per_night'], 2) ?>/night (<?= $child['sharing'] ?>)</span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <div class="breakdown-total">
                            <span style="color: #1F6F78;">Total:</span>
                            <span style="color: #1F6F78; font-weight: 600;">$<?= number_format($acc['total'], 2) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-detail">
                    <i data-lucide="building" style="color: #999;"></i>
                    <p style="color: #666;">No accommodations added</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Vehicles Tab -->
        <div id="tab-vehicles" class="tab-content">
            <?php if (!empty($breakdown['vehicles']['details'])): ?>
                <?php foreach ($breakdown['vehicles']['details'] as $vehicle): ?>
                <div class="detail-item">
                    <div class="detail-title">
                        <i data-lucide="truck" style="color: #1F6F78;"></i>
                        <span style="color: #2B1F1A;"><?= htmlspecialchars($vehicle['name']) ?></span>
                    </div>
                    <div class="detail-breakdown">
                        <div class="breakdown-row">
                            <span style="color: #666;">Rate:</span>
                            <span style="color: #2B1F1A;">$<?= number_format($vehicle['rate_per_day'], 2) ?>/day × <?= $vehicle['quantity'] ?> × <?= $vehicle['days'] ?> days</span>
                        </div>
                        <div class="breakdown-total">
                            <span style="color: #1F6F78;">Total:</span>
                            <span style="color: #1F6F78; font-weight: 600;">$<?= number_format($vehicle['subtotal'], 2) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Staff Tab -->
        <div id="tab-staff" class="tab-content">
            <?php if (!empty($breakdown['staff']['details'])): ?>
                <?php foreach ($breakdown['staff']['details'] as $staff): ?>
                <div class="detail-item">
                    <div class="detail-title">
                        <i data-lucide="user" style="color: #1F6F78;"></i>
                        <span style="color: #2B1F1A;"><?= htmlspecialchars($staff['name']) ?> (<?= $staff['role'] ?>)</span>
                    </div>
                    <div class="detail-breakdown">
                        <div class="breakdown-row">
                            <span style="color: #666;">Rate:</span>
                            <span style="color: #2B1F1A;">$<?= number_format($staff['cost_per_day'], 2) ?>/day × <?= $staff['quantity'] ?> × <?= $staff['days'] ?> days</span>
                        </div>
                        <div class="breakdown-total">
                            <span style="color: #1F6F78;">Total:</span>
                            <span style="color: #1F6F78; font-weight: 600;">$<?= number_format($staff['subtotal'], 2) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Extras Tab -->
        <div id="tab-extras" class="tab-content">
            <?php if (!empty($breakdown['extras']['details'])): ?>
                <?php foreach ($breakdown['extras']['details'] as $extra): ?>
                <div class="detail-item">
                    <div class="detail-title">
                        <i data-lucide="sparkles" style="color: #1F6F78;"></i>
                        <span style="color: #2B1F1A;"><?= htmlspecialchars($extra['name']) ?></span>
                    </div>
                    <div class="detail-breakdown">
                        <div class="breakdown-row">
                            <span style="color: #666;">Calculation:</span>
                            <span style="color: #2B1F1A;"><?= $extra['calculation'] ?></span>
                        </div>
                        <div class="breakdown-total">
                            <span style="color: #1F6F78;">Total:</span>
                            <span style="color: #1F6F78; font-weight: 600;">$<?= number_format($extra['subtotal'], 2) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-bar">
        <a href="javascript:history.back()" class="btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
            <i data-lucide="edit-2"></i>
            Edit Quote
        </a>
        <form method="POST" action="index.php?action=save_quote" style="display: inline;">
            <button type="submit" class="btn-primary" style="background: #1F6F78;">
                <i data-lucide="save" style="color: white;"></i>
                Save Quote
            </button>
        </form>
    </div>

    <!-- Tip -->
    <div class="tip-banner" style="background: #F6F8F8; border-color: #E2E6E6;">
        <i data-lucide="info" style="color: #1F6F78;"></i>
        <span style="color: #2B1F1A;">Once saved, you can view, print, or send this quote to your client.</span>
    </div>
</div>

<style>
.preview-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* Header */
.preview-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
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
    padding: 8px 12px;
    border-radius: 30px;
    transition: all 0.2s ease;
}

.back-link:active {
    background: #E6F2F3;
}

.header-title h1 {
    font-size: 24px;
    font-weight: 600;
    margin: 0 0 4px;
    color: #2B1F1A;
}

.header-title p {
    margin: 0;
    color: #666;
}

.header-badge {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
}

.header-badge i {
    width: 16px;
    height: 16px;
}

/* Save Prompt */
.save-prompt {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    border: 1px solid #1F6F78;
    border-radius: 16px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}

.save-prompt i {
    width: 32px;
    height: 32px;
    flex-shrink: 0;
}

.save-prompt h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 4px;
}

.save-prompt p {
    margin: 0;
    font-size: 13px;
}

/* Summary Card */
.summary-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 24px;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.summary-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.summary-item i {
    width: 20px;
    height: 20px;
    margin-top: 2px;
    flex-shrink: 0;
}

.summary-label {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    margin-bottom: 2px;
}

.summary-value {
    display: block;
    font-size: 16px;
    font-weight: 600;
    line-height: 1.3;
}

.summary-sub {
    display: block;
    font-size: 11px;
    margin-top: 2px;
}

/* Cost Card */
.cost-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    margin-bottom: 24px;
    overflow: hidden;
}

.cost-header {
    padding: 16px 20px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    gap: 10px;
}

.cost-header i {
    width: 18px;
    height: 18px;
    color: #1F6F78;
}

.cost-header h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    color: #2B1F1A;
}

.cost-items {
    padding: 16px 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.cost-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.cost-amount {
    font-weight: 500;
}

.cost-total {
    padding: 16px 20px;
    border-top: 1px solid #E2E6E6;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.net-cost {
    font-size: 16px;
}

.profit {
    color: #1F6F78;
}

.grand-total {
    padding: 20px;
    background: #E6F2F3;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.grand-total > div:first-child {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 16px;
    font-weight: 600;
}

.grand-amount {
    font-size: 28px;
    font-weight: 800;
}

.per-person {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}

/* Details Card */
.details-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    margin-bottom: 24px;
    overflow: hidden;
}

.details-header {
    padding: 16px 20px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    gap: 10px;
}

.details-header i {
    width: 18px;
    height: 18px;
    color: #1F6F78;
}

.details-header h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    color: #2B1F1A;
}

.details-tabs {
    display: flex;
    gap: 20px;
    padding: 0 20px;
    border-bottom: 1px solid #E2E6E6;
    overflow-x: auto;
}

.tab-btn {
    padding: 12px 0;
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.tab-btn.active {
    color: #1F6F78;
    border-bottom-color: #1F6F78;
}

.tab-content {
    display: none;
    padding: 20px;
}

.tab-content.active {
    display: block;
}

.detail-item {
    margin-bottom: 20px;
    padding: 16px;
    background: #F6F8F8;
    border-radius: 12px;
}

.detail-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}

.detail-title i {
    width: 16px;
    height: 16px;
    color: #1F6F78;
}

.nights-badge {
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 500;
    margin-left: 8px;
}

.detail-breakdown {
    margin-left: 24px;
}

.breakdown-row {
    display: flex;
    justify-content: space-between;
    padding: 4px 0;
    font-size: 12px;
    border-bottom: 1px dotted #E2E6E6;
}

.breakdown-total {
    display: flex;
    justify-content: space-between;
    padding: 8px 0 0;
    font-size: 13px;
    font-weight: 600;
}

.empty-detail {
    text-align: center;
    padding: 32px;
    color: #666;
}

.empty-detail i {
    width: 32px;
    height: 32px;
    margin-bottom: 12px;
}

/* Action Bar */
.action-bar {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
    margin: 24px 0;
}

/* Tip Banner */
.tip-banner {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    border: 1px solid #E2E6E6;
    border-radius: 12px;
    background: #F6F8F8;
}

.tip-banner i {
    width: 20px;
    height: 20px;
    color: #1F6F78;
    flex-shrink: 0;
}

/* Buttons */
.btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    background: #1F6F78;
    color: white;
    border: none;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s ease;
}

.btn-primary:active {
    background: #185B62;
    transform: scale(0.98);
}

.btn-primary i {
    width: 18px;
    height: 18px;
    color: white;
}

.btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    background: white;
    border: 1.5px solid #E2E6E6;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s ease;
}

.btn-secondary:active {
    background: #F6F8F8;
    transform: scale(0.98);
}

/* Responsive */
@media (max-width: 768px) {
    .preview-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .summary-grid {
        grid-template-columns: 1fr;
    }
    
    .save-prompt {
        flex-direction: column;
        text-align: center;
    }
    
    .grand-total {
        flex-direction: column;
        text-align: center;
    }
    
    .action-bar {
        flex-direction: column;
    }
    
    .action-bar .btn-primary,
    .action-bar .btn-secondary {
        width: 100%;
    }
}
</style>

<script>
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
        btn.style.color = '#666';
        btn.style.borderBottomColor = 'transparent';
    });
    
    // Show selected tab
    const selectedTab = document.getElementById(`tab-${tabName}`);
    if (selectedTab) {
        selectedTab.classList.add('active');
    }
    
    // Activate clicked button
    const activeBtn = Array.from(document.querySelectorAll('.tab-btn')).find(
        btn => btn.textContent.toLowerCase().includes(tabName)
    );
    if (activeBtn) {
        activeBtn.classList.add('active');
        activeBtn.style.color = '#1F6F78';
        activeBtn.style.borderBottomColor = '#1F6F78';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>