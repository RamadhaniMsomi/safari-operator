<?php
// views/quotes/view.php
$pageTitle = 'Quote Summary';
$details = $details ?? [];
$quote = $details['quote'] ?? [];
$days = $details['days'] ?? [];
$accommodations = $details['accommodations'] ?? [];
$vehicles = $details['vehicles'] ?? [];
$staff = $details['staff'] ?? [];
$extras = $details['extras'] ?? [];
$childrenAges = $details['children_ages'] ?? [];

require __DIR__ . '/../layouts/header.php';

// Safely extract all quote values
$quoteId = $quote['id'] ?? 0;
$clientName = $quote['client_name'] ?? 'N/A';
$pax = (int)($quote['number_of_people'] ?? 1);
$adults = (int)($quote['number_of_adults'] ?? $pax);
$children = (int)($quote['number_of_children'] ?? 0);
$total_days = (int)($quote['number_of_days'] ?? 1);
$total_nights = (int)($quote['number_of_nights'] ?? 0);
$total_vehicles = (int)($quote['number_of_vehicles'] ?? 1);
$profit_pct = (float)($quote['profit_percentage'] ?? 0);
$created_at = $quote['created_at'] ?? date('Y-m-d H:i:s');
$created_by = $quote['created_by_name'] ?? 'Unknown';
$status = $quote['status'] ?? 'draft';

// Financial values from database
$total_cost = (float)($quote['total_cost'] ?? 0);
$accommodation_total = (float)($quote['accommodation_total'] ?? 0);
$park_fees_total = (float)($quote['park_fees_total'] ?? 0);
$crater_fees_total = (float)($quote['crater_fees_total'] ?? 0);
$vehicle_total = (float)($quote['vehicle_total'] ?? 0);
$staff_total = (float)($quote['staff_total'] ?? 0);
$extras_total = (float)($quote['extras_total'] ?? 0);
$selling_price_per_person = (float)($quote['selling_price_per_person'] ?? 0);

// Calculate derived values
$grand_total = $selling_price_per_person * $pax;
$profit_amount = $grand_total - $total_cost;
$cost_per_person = $pax > 0 ? $total_cost / $pax : 0;

// Status colors
$statusColors = [
    'draft' => ['bg' => '#F6F8F8', 'text' => '#666'],
    'sent' => ['bg' => '#E6F2F3', 'text' => '#1F6F78'],
    'approved' => ['bg' => '#E6F2F3', 'text' => '#1F6F78'],
    'rejected' => ['bg' => '#FBE9E9', 'text' => '#B33E3E']
];
$statusColor = $statusColors[$status] ?? $statusColors['draft'];
?>

<div class="view-container">
    <!-- Header -->
    <div class="view-header">
        <div class="header-left">
            <a href="index.php?action=list_quotes" class="back-link">
                <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
                <span style="color: #2B1F1A;">Back to quotes</span>
            </a>
        </div>
        <div class="header-title">
            <h1 style="color: #2B1F1A;">Quote #<?= str_pad($quoteId, 5, '0', STR_PAD_LEFT) ?></h1>
            <div class="header-meta">
                <span class="quote-status" style="background: <?php echo $statusColor['bg']; ?>; color: <?php echo $statusColor['text']; ?>;">
                    <?php echo ucfirst($status); ?>
                </span>
                <span style="color: #666;">
                    <i data-lucide="calendar"></i>
                    <?= date('F j, Y', strtotime($created_at)) ?>
                </span>
                <span style="color: #666;">
                    <i data-lucide="user"></i>
                    <?= htmlspecialchars($created_by) ?>
                </span>
            </div>
        </div>
        <div class="header-actions">
            <a href="index.php?action=edit_quote&id=<?= $quoteId ?>" class="btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
                <i data-lucide="edit-2"></i>
                Edit
            </a>
            <button onclick="window.print()" class="btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
                <i data-lucide="printer"></i>
                Print
            </button>
        </div>
    </div>

    <!-- Client Summary Card -->
    <div class="summary-card" style="border-color: #E2E6E6;">
        <div class="summary-grid">
            <div class="summary-item">
                <i data-lucide="user" style="color: #1F6F78;"></i>
                <div>
                    <span class="summary-label" style="color: #666;">Client</span>
                    <span class="summary-value" style="color: #2B1F1A;"><?= htmlspecialchars($clientName) ?></span>
                </div>
            </div>
            <div class="summary-item">
                <i data-lucide="users" style="color: #1F6F78;"></i>
                <div>
                    <span class="summary-label" style="color: #666;">Guests</span>
                    <span class="summary-value" style="color: #2B1F1A;"><?= $pax ?> pax</span>
                    <span class="summary-sub" style="color: #666;"><?= $adults ?> adults, <?= $children ?> children</span>
                </div>
            </div>
            <div class="summary-item">
                <i data-lucide="calendar" style="color: #1F6F78;"></i>
                <div>
                    <span class="summary-label" style="color: #666;">Duration</span>
                    <span class="summary-value" style="color: #2B1F1A;"><?= $total_days ?> days</span>
                    <span class="summary-sub" style="color: #666;"><?= $total_nights ?> nights</span>
                </div>
            </div>
            <div class="summary-item">
                <i data-lucide="truck" style="color: #1F6F78;"></i>
                <div>
                    <span class="summary-label" style="color: #666;">Vehicles</span>
                    <span class="summary-value" style="color: #2B1F1A;"><?= $total_vehicles ?></span>
                </div>
            </div>
        </div>

        <?php if (!empty($childrenAges)): ?>
        <div class="children-ages" style="border-top-color: #E2E6E6;">
            <i data-lucide="baby" style="color: #1F6F78;"></i>
            <span style="color: #666;">Children ages:</span>
            <?php foreach ($childrenAges as $age): ?>
                <span class="age-badge" style="background: #F6F8F8; color: #2B1F1A;"><?= $age ?> years</span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Main Content Grid -->
    <div class="content-grid">
        <!-- Left Column - Itinerary -->
        <div class="left-column">
            <!-- Itinerary Card -->
            <div class="itinerary-card" style="border-color: #E2E6E6;">
                <div class="card-header" style="border-bottom-color: #E2E6E6;">
                    <i data-lucide="map" style="color: #1F6F78;"></i>
                    <h3 style="color: #2B1F1A;">Safari Itinerary</h3>
                </div>
                
                <?php if (empty($days)): ?>
                    <div class="empty-section">
                        <i data-lucide="map" style="color: #999;"></i>
                        <p style="color: #666;">No itinerary details available</p>
                    </div>
                <?php else: ?>
                    <div class="itinerary-list">
                        <?php foreach ($days as $index => $day): 
                            $dayNumber = $day['day_number'] ?? ($index + 1);
                            $primaryPark = null;
                            $transitParks = [];
                            $includeCrater = false;
                            
                            if (!empty($day['parks'])) {
                                foreach ($day['parks'] as $park) {
                                    if (($park['park_role'] ?? '') === 'primary') {
                                        $primaryPark = $park;
                                        $includeCrater = !empty($park['include_crater']);
                                    } else {
                                        $transitParks[] = $park;
                                    }
                                }
                            }
                        ?>
                        <div class="itinerary-day">
                            <div class="day-number" style="color: #1F6F78;">Day <?= $dayNumber ?></div>
                            <div class="day-content">
                                <div class="day-title" style="color: #2B1F1A;">
                                    <?= htmlspecialchars($primaryPark['park_name'] ?? 'Safari Day') ?>
                                    <?php if ($includeCrater): ?>
                                        <span class="crater-badge" style="background: #F5F1E8; color: #C6A969;">
                                            <i data-lucide="mountain"></i> Crater Descent
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (!empty($transitParks)): ?>
                                <div class="transit-parks">
                                    <span style="color: #666;">Transit through:</span>
                                    <?php foreach ($transitParks as $tp): ?>
                                        <span class="transit-tag" style="background: #F6F8F8; color: #666;">
                                            <?= htmlspecialchars($tp['park_name'] ?? 'Unknown Park') ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>

                                <?php if ($primaryPark): 
                                    $entry_fee = (float)($primaryPark['fee_amount_used'] ?? 0);
                                ?>
                                <div class="day-cost" style="color: #666;">
                                    Park entry: $<?= number_format($entry_fee, 2) ?> × <?= $pax ?> pax
                                </div>
                                <?php endif; ?>
                                <?php if ($includeCrater): 
                                    $crater_fee = (float)($primaryPark['fee_amount_used'] ?? 0);
                                ?>
                                <div class="day-cost" style="color: #666;">
                                    Crater fee: $<?= number_format($crater_fee, 2) ?> × <?= $total_vehicles ?> vehicles
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Accommodations Card -->
            <?php if (!empty($accommodations)): ?>
            <div class="accommodations-card" style="border-color: #E2E6E6;">
                <div class="card-header" style="border-bottom-color: #E2E6E6;">
                    <i data-lucide="building" style="color: #1F6F78;"></i>
                    <h3 style="color: #2B1F1A;">Accommodations</h3>
                </div>
                
                <div class="accommodations-list">
                    <?php foreach ($accommodations as $acc): 
                        $rate = (float)($acc['rate_used'] ?? 0);
                        $nights = (int)($acc['nights'] ?? 1);
                        $roomType = $acc['room_type'] ?? 'double';
                        $mealPlan = $acc['meal_plan'] ?? 'BB';
                    ?>
                    <div class="accommodation-item">
                        <div class="item-header">
                            <span class="item-title" style="color: #2B1F1A;"><?= htmlspecialchars($acc['accommodation_name'] ?? 'Accommodation') ?></span>
                            <span class="nights-badge" style="background: #F6F8F8; color: #2B1F1A;"><?= $nights ?> nights</span>
                        </div>
                        <div class="item-details">
                            <span class="detail-tag" style="background: #E6F2F3; color: #1F6F78;"><?= ucfirst($roomType) ?></span>
                            <span class="detail-tag" style="background: #F6F8F8; color: #666;"><?= $mealPlan ?></span>
                        </div>
                        <div class="item-cost" style="color: #1F6F78;">
                            $<?= number_format($rate * $adults * $nights, 2) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right Column - Financial Summary -->
        <div class="right-column">
            <!-- Cost Summary Card -->
            <div class="cost-card" style="border-color: #E2E6E6;">
                <div class="card-header" style="border-bottom-color: #E2E6E6;">
                    <i data-lucide="pie-chart" style="color: #1F6F78;"></i>
                    <h3 style="color: #2B1F1A;">Financial Summary</h3>
                </div>

                <div class="cost-items">
                    <div class="cost-item">
                        <span style="color: #666;">Accommodation</span>
                        <span style="color: #2B1F1A;">$<?= number_format($accommodation_total, 2) ?></span>
                    </div>
                    <div class="cost-item">
                        <span style="color: #666;">Park Entry Fees</span>
                        <span style="color: #2B1F1A;">$<?= number_format($park_fees_total, 2) ?></span>
                    </div>
                    <?php if ($crater_fees_total > 0): ?>
                    <div class="cost-item">
                        <span style="color: #666;">Crater Fees</span>
                        <span style="color: #2B1F1A;">$<?= number_format($crater_fees_total, 2) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="cost-item">
                        <span style="color: #666;">Vehicle Costs</span>
                        <span style="color: #2B1F1A;">$<?= number_format($vehicle_total, 2) ?></span>
                    </div>
                    <div class="cost-item">
                        <span style="color: #666;">Staff Costs</span>
                        <span style="color: #2B1F1A;">$<?= number_format($staff_total, 2) ?></span>
                    </div>
                    <?php if ($extras_total > 0): ?>
                    <div class="cost-item">
                        <span style="color: #666;">Extras</span>
                        <span style="color: #2B1F1A;">$<?= number_format($extras_total, 2) ?></span>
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
                        <span style="color: #1F6F78; font-weight: 600;">$<?= number_format($selling_price_per_person, 2) ?></span>
                    </div>
                </div>
            </div>

            <!-- Vehicles & Staff Card -->
            <?php if (!empty($vehicles) || !empty($staff)): ?>
            <div class="resources-card" style="border-color: #E2E6E6;">
                <?php if (!empty($vehicles)): ?>
                <div class="resources-section">
                    <h4 style="color: #2B1F1A;">
                        <i data-lucide="truck" style="color: #1F6F78;"></i>
                        Vehicles
                    </h4>
                    <div class="resource-list">
                        <?php foreach ($vehicles as $v): ?>
                        <div class="resource-item">
                            <span style="color: #2B1F1A;"><?= htmlspecialchars($v['vehicle_name'] ?? 'Vehicle') ?></span>
                            <?php if (($v['quantity'] ?? 1) > 1): ?>
                                <span class="quantity-badge" style="background: #F6F8F8; color: #2B1F1A;">x<?= $v['quantity'] ?></span>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($staff)): ?>
                <div class="resources-section">
                    <h4 style="color: #2B1F1A;">
                        <i data-lucide="users" style="color: #1F6F78;"></i>
                        Staff
                    </h4>
                    <div class="resource-list">
                        <?php foreach ($staff as $s): ?>
                        <div class="resource-item">
                            <span style="color: #2B1F1A;"><?= htmlspecialchars($s['staff_name'] ?? 'Staff') ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Extras Card -->
            <?php if (!empty($extras)): ?>
            <div class="extras-card" style="border-color: #E2E6E6;">
                <div class="card-header" style="border-bottom-color: #E2E6E6;">
                    <i data-lucide="sparkles" style="color: #1F6F78;"></i>
                    <h3 style="color: #2B1F1A;">Extras</h3>
                </div>
                
                <div class="extras-list">
                    <?php foreach ($extras as $e): ?>
                    <div class="extra-item">
                        <span style="color: #2B1F1A;"><?= htmlspecialchars($e['extra_name'] ?? 'Extra') ?></span>
                        <?php if (($e['quantity'] ?? 1) > 1): ?>
                            <span class="quantity-badge" style="background: #F6F8F8; color: #2B1F1A;">x<?= $e['quantity'] ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Room Configuration Summary -->
    <?php if (!empty($accommodations)): ?>
    <div class="room-summary" style="border-color: #E2E6E6;">
        <div class="room-header">
            <i data-lucide="bed" style="color: #1F6F78;"></i>
            <h3 style="color: #2B1F1A;">Room Configuration</h3>
        </div>
        <div class="room-grid">
            <?php 
            $roomTypes = [];
            foreach ($accommodations as $acc) {
                $type = $acc['room_type'] ?? 'double';
                $roomTypes[$type] = ($roomTypes[$type] ?? 0) + 1;
            }
            ?>
            <?php foreach ($roomTypes as $type => $count): ?>
            <div class="room-item">
                <span class="room-count" style="color: #1F6F78;"><?= $count ?></span>
                <span class="room-type" style="color: #2B1F1A;"><?= ucfirst($type) ?> Room<?= $count > 1 ? 's' : '' ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Action Buttons -->
    <div class="action-bar">
        <a href="index.php?action=edit_quote&id=<?= $quoteId ?>" class="btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
            <i data-lucide="edit-2"></i>
            Edit Quote
        </a>
        <a href="index.php?action=create_quote" class="btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
            <i data-lucide="plus"></i>
            New Quote
        </a>
        <button onclick="window.print()" class="btn-primary" style="background: #1F6F78;">
            <i data-lucide="printer"></i>
            Print Quote
        </button>
    </div>
</div>

<style>
.view-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* Header */
.view-header {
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
    margin: 0 0 8px;
    color: #2B1F1A;
}

.header-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.header-meta i {
    width: 14px;
    height: 14px;
    margin-right: 4px;
}

.quote-status {
    font-size: 12px;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 20px;
    text-transform: uppercase;
}

.header-actions {
    display: flex;
    gap: 8px;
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
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 16px;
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

.children-ages {
    display: flex;
    align-items: center;
    gap: 8px;
    padding-top: 16px;
    border-top: 1px solid #E2E6E6;
    flex-wrap: wrap;
}

.children-ages i {
    width: 16px;
    height: 16px;
}

.age-badge {
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 11px;
}

/* Content Grid */
.content-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 24px;
    margin-bottom: 24px;
}

@media (max-width: 900px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
}

/* Cards */
.card-header {
    padding: 16px 20px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-header i {
    width: 18px;
    height: 18px;
    color: #1F6F78;
}

.card-header h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    color: #2B1F1A;
}

/* Itinerary Card */
.itinerary-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    margin-bottom: 20px;
    overflow: hidden;
}

.itinerary-list {
    padding: 8px 0;
}

.itinerary-day {
    display: flex;
    padding: 16px 20px;
    border-bottom: 1px solid #E2E6E6;
}

.itinerary-day:last-child {
    border-bottom: none;
}

.day-number {
    min-width: 60px;
    font-size: 13px;
    font-weight: 600;
    color: #1F6F78;
}

.day-content {
    flex: 1;
}

.day-title {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.crater-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
}

.crater-badge i {
    width: 12px;
    height: 12px;
}

.transit-parks {
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    font-size: 12px;
}

.transit-tag {
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 11px;
}

.day-cost {
    font-size: 11px;
    margin-top: 4px;
}

/* Accommodations Card */
.accommodations-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    overflow: hidden;
}

.accommodations-list {
    padding: 12px;
}

.accommodation-item {
    padding: 12px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
}

.accommodation-item:last-child {
    border-bottom: none;
}

.item-header {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
    min-width: 200px;
}

.item-title {
    font-weight: 600;
    font-size: 14px;
}

.nights-badge {
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 500;
}

.item-details {
    display: flex;
    gap: 6px;
}

.detail-tag {
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 10px;
}

.item-cost {
    font-weight: 600;
    font-size: 14px;
    min-width: 80px;
    text-align: right;
}

/* Cost Card */
.cost-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    margin-bottom: 20px;
    overflow: hidden;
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

/* Resources Card */
.resources-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    margin-bottom: 20px;
    overflow: hidden;
    padding: 16px 20px;
}

.resources-section {
    margin-bottom: 16px;
}

.resources-section:last-child {
    margin-bottom: 0;
}

.resources-section h4 {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    margin: 0 0 12px;
}

.resources-section h4 i {
    width: 16px;
    height: 16px;
}

.resource-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.resource-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
}

.quantity-badge {
    padding: 2px 6px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 600;
}

/* Extras Card */
.extras-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    overflow: hidden;
}

.extras-list {
    padding: 16px 20px;
}

.extra-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 4px 0;
    font-size: 13px;
}

/* Room Summary */
.room-summary {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 24px;
}

.room-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
}

.room-header i {
    width: 20px;
    height: 20px;
    color: #1F6F78;
}

.room-header h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    color: #2B1F1A;
}

.room-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px;
}

.room-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background: #F6F8F8;
    border-radius: 8px;
}

.room-count {
    font-size: 18px;
    font-weight: 700;
    min-width: 24px;
}

.room-type {
    font-size: 13px;
}

/* Action Bar */
.action-bar {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
    margin-top: 24px;
}

/* Empty Section */
.empty-section {
    text-align: center;
    padding: 40px;
    color: #666;
}

.empty-section i {
    width: 32px;
    height: 32px;
    margin-bottom: 12px;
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

/* Print Styles */
@media print {
    .back-link,
    .header-actions,
    .action-bar,
    .btn-primary,
    .btn-secondary {
        display: none !important;
    }
    
    .view-container {
        padding: 0;
    }
    
    .summary-card,
    .itinerary-card,
    .accommodations-card,
    .cost-card,
    .resources-card,
    .extras-card,
    .room-summary {
        break-inside: avoid;
        page-break-inside: avoid;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .view-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .summary-grid {
        grid-template-columns: 1fr;
    }
    
    .action-bar {
        flex-direction: column;
    }
    
    .action-bar .btn-primary,
    .action-bar .btn-secondary {
        width: 100%;
    }
    
    .accommodation-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .item-cost {
        text-align: left;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>