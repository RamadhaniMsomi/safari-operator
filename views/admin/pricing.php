<?php
$pageTitle = 'Pricing';
require __DIR__ . '/../layouts/header.php';

// Pass data from controller
$parks = $parks ?? [];
$accommodations = $accommodations ?? [];
$parkFees = $parkFees ?? [];
$accommodationRates = $accommodationRates ?? [];
$vehicleCosts = $vehicleCosts ?? [];
$staffCosts = $staffCosts ?? [];
$craterFees = $craterFees ?? [];
$extras = $extras ?? [];
$currentYear = $currentYear ?? date('Y');

// Category styles for consistency
$categoryStyles = [
    'transport' => ['icon' => '🚐', 'bg' => '#e3f2fd', 'color' => '#0d47a1', 'label' => 'Transport'],
    'activity'  => ['icon' => '🎯', 'bg' => '#e8f5e9', 'color' => '#1b5e20', 'label' => 'Activity'],
    'meal'      => ['icon' => '🍽️', 'bg' => '#fff3e0', 'color' => '#bf360c', 'label' => 'Meal'],
    'equipment' => ['icon' => '🎒', 'bg' => '#e0f7fa', 'color' => '#006064', 'label' => 'Equipment'],
    'other'     => ['icon' => '✨', 'bg' => '#f3e5f5', 'color' => '#4a148c', 'label' => 'Other']
];

$seasonStyles = [
    'low' => ['icon' => '🌿', 'bg' => '#f8f9fa', 'color' => '#495057', 'label' => 'Low'],
    'high' => ['icon' => '☀️', 'bg' => '#fff3e0', 'color' => '#b85a1e', 'label' => 'High'],
    'peak' => ['icon' => '⭐', 'bg' => '#fbe9e9', 'color' => '#b33e3e', 'label' => 'Peak']
];
?>

<!-- Warm, friendly header -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 14px;">
        <a href="index.php?action=dashboard" 
           style="color: var(--color-fg-muted); display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; background: white; border: 1px solid var(--color-border-default); border-radius: 16px; transition: all 0.2s;">
            <i class="fas fa-arrow-left" style="font-size: 18px;"></i>
        </a>
        <div>
            <h1 style="font-size: 1.8rem; font-weight: 700; letter-spacing: -0.02em; margin: 0 0 4px 0; color: var(--color-fg-default);">
                Pricing & rates
            </h1>
            <p style="font-size: 15px; color: var(--color-fg-muted); margin: 0; display: flex; align-items: center; gap: 8px;">
                <span>💰 Set your rates for safaris, accommodations, and extras</span>
            </p>
        </div>
    </div>
</div>

<!-- Year selector - clean and prominent -->
<div style="background: white; border: 1px solid var(--color-border-default); border-radius: 20px; padding: 20px 24px; margin-bottom: 28px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: var(--color-accent-subtle); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-calendar" style="color: var(--color-accent-fg); font-size: 22px;"></i>
        </div>
        <div>
            <span style="font-size: 14px; color: var(--color-fg-muted); display: block; margin-bottom: 4px;">Pricing year</span>
            <div style="display: flex; align-items: center; gap: 12px;">
                <select id="yearSelect" 
                        style="padding: 12px 20px; border: 1.5px solid var(--color-border-default); border-radius: 40px; font-size: 16px; font-weight: 600; background: white; min-width: 140px; appearance: none; background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%2365635e" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>'); background-repeat: no-repeat; background-position: right 18px center;">
                    <?php for ($year = date('Y') - 2; $year <= date('Y') + 3; $year++): ?>
                    <option value="<?php echo $year; ?>" <?php echo $year == $currentYear ? 'selected' : ''; ?>>
                        <?php echo $year; ?>
                    </option>
                    <?php endfor; ?>
                </select>
                <span style="font-size: 14px; color: var(--color-accent-fg); background: var(--color-accent-subtle); padding: 6px 16px; border-radius: 40px;">
                    <i class="fas fa-check-circle mr-1"></i> Active
                </span>
            </div>
        </div>
    </div>
    <div style="display: flex; align-items: center; gap: 8px; background: var(--color-canvas-inset); padding: 8px 16px; border-radius: 40px;">
        <i class="fas fa-info-circle" style="color: var(--color-fg-muted);"></i>
        <span style="font-size: 13px; color: var(--color-fg-muted);">One active rate per item per year</span>
    </div>
</div>

<!-- Two-column layout for Park Fees and Accommodation Rates -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
    
    <!-- Park Fees Card -->
    <div style="background: white; border: 1px solid var(--color-border-default); border-radius: 24px; overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--color-border-muted); display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; background: #eef6f2; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tree" style="color: #1f6f4a; font-size: 20px;"></i>
                </div>
                <h2 style="font-size: 18px; font-weight: 700; margin: 0;">Park fees</h2>
            </div>
            <button onclick="openAddParkFeeModal()" 
                    style="background: white; border: 1.5px solid var(--color-border-default); border-radius: 40px; padding: 10px 20px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s;">
                <i class="fas fa-plus" style="color: var(--color-accent-fg);"></i>
                Add fee
            </button>
        </div>
        
        <div style="padding: 20px;">
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <?php if (empty($parks)): ?>
                    <div style="text-align: center; padding: 40px 20px; background: var(--color-canvas-inset); border-radius: 16px;">
                        <i class="fas fa-tree" style="font-size: 32px; color: var(--color-border-default); margin-bottom: 12px;"></i>
                        <p style="font-size: 14px; color: var(--color-fg-muted);">No parks added yet</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($parks as $park): 
                        $entryFee = null;
                        $transitFee = null;
                        
                        foreach ($parkFees as $fee) {
                            if ($fee['park_id'] == $park['id']) {
                                if ($fee['fee_type'] == 'entry') $entryFee = $fee;
                                if ($fee['fee_type'] == 'transit') $transitFee = $fee;
                            }
                        }
                    ?>
                    <div style="background: var(--color-canvas-inset); border-radius: 18px; padding: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                            <div>
                                <span style="font-weight: 700; font-size: 15px; color: var(--color-fg-default);">
                                    <?php echo htmlspecialchars($park['name']); ?>
                                </span>
                                <?php if ($park['has_crater'] === 'yes'): ?>
                                <span style="background: #fff5e5; color: #b85a1e; padding: 3px 10px; border-radius: 30px; font-size: 11px; font-weight: 600; margin-left: 10px; display: inline-block;">
                                    <i class="fas fa-mountain mr-1"></i> Crater
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <!-- Entry fee -->
                            <div style="background: white; border-radius: 14px; padding: 12px; border: 1px solid var(--color-border-muted);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <span style="font-size: 12px; color: var(--color-fg-muted);">
                                        <i class="fas fa-sign-in-alt mr-1"></i> Entry
                                    </span>
                                    <?php if ($entryFee): ?>
                                    <button onclick="editParkFee(<?php echo $park['id']; ?>, 'entry')" 
                                            style="background: none; border: none; color: var(--color-fg-muted); cursor: pointer; padding: 4px;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                                <?php if ($entryFee): ?>
                                    <span style="font-size: 18px; font-weight: 800; color: var(--color-accent-fg);">
                                        $<?php echo number_format($entryFee['amount'], 2); ?>
                                    </span>
                                <?php else: ?>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="font-size: 14px; color: var(--color-fg-subtle);">Not set</span>
                                        <button onclick="editParkFee(<?php echo $park['id']; ?>, 'entry')" 
                                                style="background: var(--color-btn-bg); border: none; border-radius: 30px; padding: 4px 12px; font-size: 11px; font-weight: 600; cursor: pointer;">
                                            + Add
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Transit fee -->
                            <div style="background: white; border-radius: 14px; padding: 12px; border: 1px solid var(--color-border-muted); <?php echo $park['has_transit'] !== 'yes' ? 'opacity: 0.6;' : ''; ?>">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <span style="font-size: 12px; color: var(--color-fg-muted);">
                                        <i class="fas fa-road mr-1"></i> Transit
                                    </span>
                                    <?php if ($park['has_transit'] === 'yes' && $transitFee): ?>
                                    <button onclick="editParkFee(<?php echo $park['id']; ?>, 'transit')" 
                                            style="background: none; border: none; color: var(--color-fg-muted); cursor: pointer; padding: 4px;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                                <?php if ($park['has_transit'] === 'yes'): ?>
                                    <?php if ($transitFee): ?>
                                        <span style="font-size: 18px; font-weight: 800; color: #b85a1e;">
                                            $<?php echo number_format($transitFee['amount'], 2); ?>
                                        </span>
                                    <?php else: ?>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span style="font-size: 14px; color: var(--color-fg-subtle);">Not set</span>
                                            <button onclick="editParkFee(<?php echo $park['id']; ?>, 'transit')" 
                                                    style="background: var(--color-btn-bg); border: none; border-radius: 30px; padding: 4px 12px; font-size: 11px; font-weight: 600; cursor: pointer;">
                                                + Add
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="font-size: 14px; color: var(--color-fg-subtle);">—</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Accommodation Rates Card -->
    <div style="background: white; border: 1px solid var(--color-border-default); border-radius: 24px; overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--color-border-muted); display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; background: #fff5e5; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-hotel" style="color: #b85a1e; font-size: 20px;"></i>
                </div>
                <h2 style="font-size: 18px; font-weight: 700; margin: 0;">Accommodation rates</h2>
            </div>
            <button onclick="openAddAccommodationRateModal()" 
                    style="background: white; border: 1.5px solid var(--color-border-default); border-radius: 40px; padding: 10px 20px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <i class="fas fa-plus" style="color: var(--color-accent-fg);"></i>
                Add rate
            </button>
        </div>
        
        <div style="padding: 20px; max-height: 500px; overflow-y: auto;">
            <?php if (empty($accommodationRates)): ?>
                <div style="text-align: center; padding: 48px 20px; background: var(--color-canvas-inset); border-radius: 20px;">
                    <div style="width: 64px; height: 64px; background: white; border-radius: 32px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; border: 1px solid var(--color-border-default);">
                        <i class="fas fa-hotel" style="font-size: 28px; color: var(--color-fg-subtle);"></i>
                    </div>
                    <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px 0; color: var(--color-fg-default);">
                        No rates for <?php echo $currentYear; ?>
                    </h3>
                    <p style="font-size: 14px; color: var(--color-fg-muted); margin: 0 0 20px 0;">
                        Add seasonal rates for your accommodations
                    </p>
                    <button onclick="openAddAccommodationRateModal()" class="btn btn-primary" style="padding: 12px 24px;">
                        <i class="fas fa-plus mr-1"></i> Add first rate
                    </button>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($accommodationRates as $rate): 
                        $season = $seasonStyles[$rate['season']] ?? $seasonStyles['low'];
                    ?>
                    <div style="background: var(--color-canvas-inset); border-radius: 18px; padding: 16px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <div style="width: 48px; height: 48px; background: <?php echo $season['bg']; ?>; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                                <span style="font-size: 22px;"><?php echo $season['icon']; ?></span>
                            </div>
                            <div>
                                <div style="font-weight: 700; margin-bottom: 4px; color: var(--color-fg-default);">
                                    <?php echo htmlspecialchars($rate['accommodation_name'] ?? 'Unknown'); ?>
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="background: <?php echo $season['bg']; ?>; color: <?php echo $season['color']; ?>; padding: 4px 12px; border-radius: 30px; font-size: 12px; font-weight: 600;">
                                        <?php echo $season['icon']; ?> <?php echo $season['label']; ?>
                                    </span>
                                    <?php if ($rate['includes_meals'] === 'yes'): ?>
                                    <span style="background: #eef6f2; color: #1f6f4a; padding: 4px 12px; border-radius: 30px; font-size: 12px;">
                                        <i class="fas fa-utensils mr-1"></i> Meals
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div style="text-align: right;">
                                <div style="font-size: 22px; font-weight: 800; color: var(--color-accent-fg);">
                                    $<?php echo number_format($rate['price_per_person_per_night'] ?? 0, 2); ?>
                                </div>
                                <div style="font-size: 11px; color: var(--color-fg-subtle);">per person/night</div>
                            </div>
                            <button onclick="editAccommodationRate(<?php echo $rate['id']; ?>)" 
                                    style="background: white; border: 1px solid var(--color-border-default); border-radius: 30px; padding: 8px 12px; cursor: pointer;">
                                <i class="fas fa-edit" style="color: var(--color-fg-muted);"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Three-column layout for Vehicle, Staff, Extras -->
<div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px; margin-bottom: 24px;">
    
    <!-- Vehicle Costs -->
    <div style="background: white; border: 1px solid var(--color-border-default); border-radius: 24px; overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--color-border-muted);">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 44px; height: 44px; background: #e3f2fd; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-car" style="color: #0d47a1; font-size: 20px;"></i>
                    </div>
                    <h2 style="font-size: 18px; font-weight: 700; margin: 0;">Vehicle costs</h2>
                </div>
            </div>
        </div>
        
        <div style="padding: 24px;">
            <?php if (!empty($vehicleCosts)): ?>
                <?php foreach ($vehicleCosts as $cost): ?>
                <div style="text-align: center;">
                    <div style="background: var(--color-accent-subtle); width: 80px; height: 80px; border-radius: 40px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto;">
                        <i class="fas fa-car" style="color: var(--color-accent-fg); font-size: 32px;"></i>
                    </div>
                    <div style="font-size: 14px; color: var(--color-fg-muted); margin-bottom: 8px;">Cost per vehicle/day</div>
                    <div style="font-size: 36px; font-weight: 800; color: var(--color-accent-fg); margin-bottom: 8px;">
                        $<?php echo number_format($cost['cost_per_vehicle_per_day'], 2); ?>
                    </div>
                    <div style="font-size: 13px; color: var(--color-fg-subtle); margin-bottom: 20px;">
                        Effective <?php echo $cost['effective_year']; ?>
                    </div>
                    <div style="display: flex; gap: 8px; justify-content: center;">
                        <button onclick="editVehicleCost(<?php echo $cost['id']; ?>)" 
                                style="background: white; border: 1.5px solid var(--color-border-default); border-radius: 40px; padding: 10px 24px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                            <i class="fas fa-edit"></i>
                            Edit
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 20px 0;">
                    <div style="width: 64px; height: 64px; background: var(--color-canvas-inset); border-radius: 32px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto;">
                        <i class="fas fa-car" style="font-size: 28px; color: var(--color-fg-subtle);"></i>
                    </div>
                    <p style="font-size: 14px; color: var(--color-fg-muted); margin-bottom: 20px;">No vehicle costs set for <?php echo $currentYear; ?></p>
                    <button onclick="openAddVehicleCostModal()" class="btn btn-primary" style="padding: 12px 24px;">
                        <i class="fas fa-plus mr-1"></i> Set cost
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Staff Costs -->
    <div style="background: white; border: 1px solid var(--color-border-default); border-radius: 24px; overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--color-border-muted); display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; background: #f3e5f5; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-users" style="color: #4a148c; font-size: 20px;"></i>
                </div>
                <h2 style="font-size: 18px; font-weight: 700; margin: 0;">Staff costs</h2>
            </div>
            <button onclick="openAddStaffCostModal()" 
                    style="background: white; border: 1.5px solid var(--color-border-default); border-radius: 40px; padding: 8px 16px; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 6px; cursor: pointer;">
                <i class="fas fa-plus" style="color: var(--color-accent-fg);"></i>
                Add
            </button>
        </div>
        
        <div style="padding: 20px; max-height: 300px; overflow-y: auto;">
            <?php if (empty($staffCosts)): ?>
                <div style="text-align: center; padding: 32px 16px;">
                    <i class="fas fa-users" style="font-size: 32px; color: var(--color-border-default); margin-bottom: 12px;"></i>
                    <p style="font-size: 14px; color: var(--color-fg-muted);">No staff costs set</p>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($staffCosts as $cost): ?>
                    <div style="background: var(--color-canvas-inset); border-radius: 18px; padding: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-weight: 700; color: var(--color-fg-default); text-transform: capitalize;">
                                <?php echo htmlspecialchars($cost['role']); ?>
                            </span>
                            <button onclick="editStaffCost(<?php echo $cost['id']; ?>)" 
                                    style="background: none; border: none; color: var(--color-fg-muted); cursor: pointer;">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: baseline;">
                            <span style="font-size: 13px; color: var(--color-fg-muted);">Per day</span>
                            <span style="font-size: 20px; font-weight: 800; color: var(--color-accent-fg);">
                                $<?php echo number_format($cost['cost_per_day'], 2); ?>
                            </span>
                        </div>
                        <div style="font-size: 11px; color: var(--color-fg-subtle); margin-top: 8px; text-align: right;">
                            <?php echo $cost['effective_year']; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Extra Services -->
    <div style="background: white; border: 1px solid var(--color-border-default); border-radius: 24px; overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--color-border-muted); display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; background: #e8f5e9; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-plus-circle" style="color: #1b5e20; font-size: 20px;"></i>
                </div>
                <h2 style="font-size: 18px; font-weight: 700; margin: 0;">Extra services</h2>
            </div>
            <a href="index.php?action=manage_extras" 
               style="background: white; border: 1.5px solid var(--color-border-default); border-radius: 40px; padding: 8px 16px; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 6px; text-decoration: none; color: var(--color-fg-default);">
                <i class="fas fa-arrow-right" style="color: var(--color-accent-fg);"></i>
                Manage
            </a>
        </div>
        
        <div style="padding: 20px; max-height: 300px; overflow-y: auto;">
            <?php if (empty($extras)): ?>
                <div style="text-align: center; padding: 32px 16px;">
                    <i class="fas fa-plus-circle" style="font-size: 32px; color: var(--color-border-default); margin-bottom: 12px;"></i>
                    <p style="font-size: 14px; color: var(--color-fg-muted);">No extras added</p>
                    <a href="index.php?action=create_extra" style="color: var(--color-accent-fg); font-size: 13px; font-weight: 600; text-decoration: none; display: inline-block; margin-top: 12px;">
                        + Add your first extra
                    </a>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php 
                    $displayExtras = array_slice($extras, 0, 5);
                    foreach ($displayExtras as $extra): 
                        $category = $categoryStyles[$extra['category']] ?? $categoryStyles['other'];
                    ?>
                    <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: var(--color-canvas-inset); border-radius: 14px;">
                        <div style="width: 40px; height: 40px; background: <?php echo $category['bg']; ?>; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 20px;"><?php echo $category['icon']; ?></span>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; font-size: 14px; margin-bottom: 2px;">
                                <?php echo htmlspecialchars($extra['name']); ?>
                            </div>
                            <div style="font-size: 11px; color: var(--color-fg-muted);">
                                <?php echo $category['label']; ?> · <?php echo str_replace('_', ' ', $extra['charge_basis']); ?>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 16px; font-weight: 700; color: var(--color-accent-fg);">
                                $<?php echo number_format($extra['price'], 2); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (count($extras) > 5): ?>
                    <div style="text-align: center; margin-top: 8px;">
                        <a href="index.php?action=manage_extras" style="font-size: 13px; color: var(--color-accent-fg); font-weight: 600; text-decoration: none;">
                            + <?php echo count($extras) - 5; ?> more extras
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Crater Fees - Full width card -->
<div style="background: white; border: 1px solid var(--color-border-default); border-radius: 24px; overflow: hidden; margin-bottom: 30px;">
    <div style="padding: 20px 24px; border-bottom: 1px solid var(--color-border-muted); display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; background: #fff5e5; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-mountain" style="color: #b85a1e; font-size: 20px;"></i>
            </div>
            <div>
                <h2 style="font-size: 18px; font-weight: 700; margin: 0 0 4px 0;">Crater game drive fees</h2>
                <p style="font-size: 13px; color: var(--color-fg-muted); margin: 0;">
                    Per vehicle fees for crater descents
                </p>
            </div>
        </div>
        <button onclick="openAddCraterFeeModal()" 
                style="background: white; border: 1.5px solid var(--color-border-default); border-radius: 40px; padding: 10px 20px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <i class="fas fa-plus" style="color: var(--color-accent-fg);"></i>
            Add crater fee
        </button>
    </div>
    
    <div style="padding: 24px;">
        <?php if (empty($craterFees)): ?>
            <div style="text-align: center; padding: 48px 20px;">
                <div style="width: 80px; height: 80px; background: var(--color-canvas-inset); border-radius: 40px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                    <i class="fas fa-mountain" style="font-size: 36px; color: var(--color-fg-subtle);"></i>
                </div>
                <h3 style="font-size: 20px; font-weight: 700; margin: 0 0 12px 0;">No crater fees yet</h3>
                <p style="font-size: 15px; color: var(--color-fg-muted); max-width: 400px; margin: 0 auto 24px auto;">
                    Parks with craters need a fee per vehicle for game drives. Add your first crater fee to get started.
                </p>
                <button onclick="openAddCraterFeeModal()" class="btn btn-primary" style="padding: 14px 32px;">
                    <i class="fas fa-plus mr-2"></i>
                    Add crater fee
                </button>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
                <?php foreach ($craterFees as $fee): ?>
                <div style="background: var(--color-canvas-inset); border-radius: 20px; padding: 20px; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 56px; height: 56px; background: white; border-radius: 20px; display: flex; align-items: center; justify-content: center; border: 1px solid var(--color-border-default);">
                            <i class="fas fa-mountain" style="color: #b85a1e; font-size: 28px;"></i>
                        </div>
                        <div>
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">
                                <?php echo htmlspecialchars($fee['park_name'] ?? 'Unknown Park'); ?>
                            </div>
                            <div style="font-size: 22px; font-weight: 800; color: #b85a1e;">
                                $<?php echo number_format($fee['fee_per_vehicle'], 2); ?>
                            </div>
                            <div style="font-size: 12px; color: var(--color-fg-subtle);">
                                Per vehicle · <?php echo $fee['effective_year']; ?>
                            </div>
                        </div>
                    </div>
                    <button onclick="editCraterFee(<?php echo $fee['id']; ?>)" 
                            style="background: white; border: 1px solid var(--color-border-default); border-radius: 30px; padding: 10px 14px; cursor: pointer;">
                        <i class="fas fa-edit" style="color: var(--color-fg-muted);"></i>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Pricing Modal - Clean, no Bootstrap -->
<div id="pricingModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; padding: 20px; backdrop-filter: blur(4px);">
    <div style="background: white; border-radius: 32px; width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 40px rgba(0,0,0,0.15); animation: modalFadeIn 0.2s ease;">
        
        <!-- Modal header -->
        <div style="padding: 24px 28px; border-bottom: 1px solid var(--color-border-muted); display: flex; justify-content: space-between; align-items: center;">
            <h3 id="pricingModalTitle" style="font-size: 20px; font-weight: 700; margin: 0; color: var(--color-fg-default);">
                Add pricing
            </h3>
            <button onclick="closeModal()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: var(--color-fg-muted); padding: 0; line-height: 1;">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div id="pricingModalBody" style="padding: 28px;">
            <!-- Content will be loaded here -->
        </div>
        
        <!-- Modal footer -->
        <div id="pricingModalFooter" style="padding: 20px 28px; border-top: 1px solid var(--color-border-muted); display: flex; justify-content: flex-end; gap: 16px;">
            <button onclick="closeModal()" style="padding: 12px 24px; border-radius: 40px; background: white; border: 1.5px solid var(--color-border-default); font-weight: 600; cursor: pointer;">
                Cancel
            </button>
            <button onclick="submitModalForm()" class="btn btn-primary" style="padding: 12px 28px; border-radius: 40px; font-weight: 600; border: none; cursor: pointer;">
                <i class="fas fa-save mr-1"></i>
                Save changes
            </button>
        </div>
    </div>
</div>

<!-- Modal backdrop -->
<div id="modalBackdrop" onclick="closeModal()" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999;"></div>

<style>
@keyframes modalFadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

/* Scrollbar styling */
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

::-webkit-scrollbar-track {
    background: var(--color-canvas-inset);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: var(--color-border-default);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--color-fg-subtle);
}

/* Mobile responsiveness */
@media (max-width: 768px) {
    div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
    
    div[style*="grid-template-columns: 1fr 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
// Modal functions
function openModal() {
    document.getElementById('pricingModal').style.display = 'flex';
    document.getElementById('modalBackdrop').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('pricingModal').style.display = 'none';
    document.getElementById('modalBackdrop').style.display = 'none';
    document.body.style.overflow = '';
}

function submitModalForm() {
    const form = document.getElementById('modalForm');
    if (form) {
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Saving...';
        }
        form.submit();
    }
}

// Initialize year selector
document.addEventListener('DOMContentLoaded', function() {
    const yearSelect = document.getElementById('yearSelect');
    if (yearSelect) {
        yearSelect.addEventListener('change', function() {
            const year = this.value;
            window.location.href = `index.php?action=pricing&year=${year}`;
        });
    }
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
});

// ============ MODAL FORM BUILDERS ============

function openAddParkFeeModal() {
    const year = document.getElementById('yearSelect').value;
    const parks = <?php echo json_encode($parks); ?>;
    
    let options = '<option value="" disabled selected>— Select a park —</option>';
    parks.forEach(park => {
        options += `<option value="${park.id}">${escapeHtml(park.name)}</option>`;
    });
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=update_park_fee">
            <input type="hidden" name="year" value="${year}">
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Park <span style="color: #b33e3e;">*</span>
                </label>
                <select name="park_id" required style="width: 100%; padding: 14px 16px; border: 1.5px solid var(--color-border-default); border-radius: 16px; font-size: 15px; background: white; appearance: none; background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%2365635e" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>'); background-repeat: no-repeat; background-position: right 16px center;">
                    ${options}
                </select>
            </div>
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Fee type <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; gap: 20px;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="radio" name="fee_type" value="entry" required style="width: 18px; height: 18px;">
                        <span style="font-size: 15px;">Entry fee</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="radio" name="fee_type" value="transit" required style="width: 18px; height: 18px;">
                        <span style="font-size: 15px;">Transit fee</span>
                    </label>
                </div>
            </div>
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Amount <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="amount" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 16px; font-weight: 600;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 14px; color: var(--color-fg-muted); border-left: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">per person</span>
                </div>
            </div>
            
            <div style="background: var(--color-canvas-inset); border-radius: 16px; padding: 16px; margin-top: 16px;">
                <i class="fas fa-info-circle" style="color: var(--color-accent-fg); margin-right: 8px;"></i>
                <span style="font-size: 13px; color: var(--color-fg-muted);">
                    Previous fees for ${year} will be automatically deactivated.
                </span>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = '<i class="fas fa-tree mr-2" style="color: var(--color-accent-fg);"></i> Add park fee';
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

function editParkFee(parkId, feeType) {
    const year = document.getElementById('yearSelect').value;
    
    // Find park name for display
    const parks = <?php echo json_encode($parks); ?>;
    const park = parks.find(p => p.id == parkId);
    const parkName = park ? park.name : 'Park';
    const feeTypeLabel = feeType === 'entry' ? 'Entry' : 'Transit';
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=update_park_fee">
            <input type="hidden" name="year" value="${year}">
            <input type="hidden" name="park_id" value="${parkId}">
            <input type="hidden" name="fee_type" value="${feeType}">
            
            <div style="background: var(--color-accent-subtle); border-radius: 16px; padding: 16px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
                <div style="width: 48px; height: 48px; background: white; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tree" style="color: var(--color-accent-fg); font-size: 22px;"></i>
                </div>
                <div>
                    <div style="font-weight: 600; font-size: 15px;">${escapeHtml(parkName)}</div>
                    <div style="font-size: 13px; color: var(--color-accent-fg);">${feeTypeLabel} fee · ${year}</div>
                </div>
            </div>
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    New amount <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="amount" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 16px; font-weight: 600;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 14px; color: var(--color-fg-muted); border-left: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">per person</span>
                </div>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = `<i class="fas fa-edit mr-2" style="color: #b85a1e;"></i> Edit ${feeTypeLabel} fee`;
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

function openAddAccommodationRateModal() {
    const year = document.getElementById('yearSelect').value;
    const accommodations = <?php echo json_encode($accommodations); ?>;
    
    let options = '<option value="" disabled selected>— Select accommodation —</option>';
    accommodations.forEach(acc => {
        options += `<option value="${acc.id}">${escapeHtml(acc.name)} (${acc.category})</option>`;
    });
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=add_accommodation_rate">
            <input type="hidden" name="year" value="${year}">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Accommodation <span style="color: #b33e3e;">*</span>
                </label>
                <select name="accommodation_id" required style="width: 100%; padding: 14px 16px; border: 1.5px solid var(--color-border-default); border-radius: 16px; font-size: 15px; background: white;">
                    ${options}
                </select>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                        Season <span style="color: #b33e3e;">*</span>
                    </label>
                    <select name="season" required style="width: 100%; padding: 14px 16px; border: 1.5px solid var(--color-border-default); border-radius: 16px; font-size: 15px; background: white;">
                        <option value="low">🌿 Low Season</option>
                        <option value="high">☀️ High Season</option>
                        <option value="peak">⭐ Peak Season</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                        Meals <span style="color: #b33e3e;">*</span>
                    </label>
                    <select name="includes_meals" required style="width: 100%; padding: 14px 16px; border: 1.5px solid var(--color-border-default); border-radius: 16px; font-size: 15px; background: white;">
                        <option value="yes">✅ Yes, meals included</option>
                        <option value="no">❌ No, meals not included</option>
                    </select>
                </div>
            </div>
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Rate per person/night <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="price" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 16px; font-weight: 600;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 14px; color: var(--color-fg-muted); border-left: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">per night</span>
                </div>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = '<i class="fas fa-hotel mr-2" style="color: #b85a1e;"></i> Add accommodation rate';
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

function openAddVehicleCostModal() {
    const year = document.getElementById('yearSelect').value;
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=update_vehicle_cost">
            <input type="hidden" name="year" value="${year}">
            
            <div style="text-align: center; margin-bottom: 24px;">
                <div style="width: 80px; height: 80px; background: #e3f2fd; border-radius: 40px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto;">
                    <i class="fas fa-car" style="color: #0d47a1; font-size: 36px;"></i>
                </div>
                <p style="font-size: 15px; color: var(--color-fg-muted); margin: 0;">
                    Set the daily cost per vehicle for ${year}
                </p>
            </div>
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Cost per vehicle per day <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="cost_per_vehicle_per_day" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 20px; font-weight: 800;">
                </div>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = '<i class="fas fa-car mr-2" style="color: #0d47a1;"></i> Set vehicle cost';
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

function openAddStaffCostModal() {
    const year = document.getElementById('yearSelect').value;
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=update_staff_cost">
            <input type="hidden" name="year" value="${year}">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Role <span style="color: #b33e3e;">*</span>
                </label>
                <select name="role" required style="width: 100%; padding: 14px 16px; border: 1.5px solid var(--color-border-default); border-radius: 16px; font-size: 15px; background: white;">
                    <option value="driver">🚗 Driver</option>
                    <option value="guide">🧭 Guide</option>
                    <option value="cook">🍳 Cook</option>
                    <option value="porter">🎒 Porter</option>
                    <option value="other">✨ Other</option>
                </select>
            </div>
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Cost per day <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="cost_per_day" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 16px; font-weight: 600;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 14px; color: var(--color-fg-muted); border-left: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">per day</span>
                </div>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = '<i class="fas fa-users mr-2" style="color: #4a148c;"></i> Add staff cost';
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

function openAddCraterFeeModal() {
    const year = document.getElementById('yearSelect').value;
    const parks = <?php echo json_encode($parks); ?>;
    const parksWithCrater = parks.filter(park => park.has_crater === 'yes');
    
    let options = '<option value="" disabled selected>— Select park with crater —</option>';
    parksWithCrater.forEach(park => {
        options += `<option value="${park.id}">${escapeHtml(park.name)}</option>`;
    });
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=update_crater_fee">
            <input type="hidden" name="year" value="${year}">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Park <span style="color: #b33e3e;">*</span>
                </label>
                <select name="park_id" required style="width: 100%; padding: 14px 16px; border: 1.5px solid var(--color-border-default); border-radius: 16px; font-size: 15px; background: white;">
                    ${options}
                </select>
            </div>
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Fee per vehicle <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="fee_per_vehicle" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 16px; font-weight: 600;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 14px; color: var(--color-fg-muted); border-left: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">per vehicle</span>
                </div>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = '<i class="fas fa-mountain mr-2" style="color: #b85a1e;"></i> Add crater fee';
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

function editVehicleCost(costId) {
    // Simplified - would fetch current cost in production
    const year = document.getElementById('yearSelect').value;
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=update_vehicle_cost">
            <input type="hidden" name="year" value="${year}">
            <input type="hidden" name="cost_id" value="${costId}">
            
            <div style="text-align: center; margin-bottom: 24px;">
                <div style="width: 80px; height: 80px; background: #e3f2fd; border-radius: 40px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto;">
                    <i class="fas fa-car" style="color: #0d47a1; font-size: 36px;"></i>
                </div>
                <p style="font-size: 15px; color: var(--color-fg-muted); margin: 0;">
                    Update vehicle cost for ${year}
                </p>
            </div>
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    New cost per vehicle per day <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="cost_per_vehicle_per_day" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 20px; font-weight: 800;">
                </div>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = '<i class="fas fa-edit mr-2" style="color: #0d47a1;"></i> Edit vehicle cost';
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

function editStaffCost(costId) {
    const year = document.getElementById('yearSelect').value;
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=update_staff_cost">
            <input type="hidden" name="year" value="${year}">
            <input type="hidden" name="cost_id" value="${costId}">
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Update cost per day <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="cost_per_day" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 16px; font-weight: 600;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 14px; color: var(--color-fg-muted); border-left: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">per day</span>
                </div>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = '<i class="fas fa-edit mr-2" style="color: #4a148c;"></i> Edit staff cost';
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

function editAccommodationRate(rateId) {
    const year = document.getElementById('yearSelect').value;
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=update_accommodation_rate">
            <input type="hidden" name="year" value="${year}">
            <input type="hidden" name="rate_id" value="${rateId}">
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Update rate <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="price" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 16px; font-weight: 600;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 14px; color: var(--color-fg-muted); border-left: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">per night</span>
                </div>
            </div>
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Includes meals?
                </label>
                <select name="includes_meals" style="width: 100%; padding: 14px 16px; border: 1.5px solid var(--color-border-default); border-radius: 16px; font-size: 15px; background: white;">
                    <option value="yes">✅ Yes</option>
                    <option value="no">❌ No</option>
                </select>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = '<i class="fas fa-edit mr-2" style="color: #b85a1e;"></i> Edit accommodation rate';
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

function editCraterFee(feeId) {
    const year = document.getElementById('yearSelect').value;
    
    const content = `
        <form id="modalForm" method="POST" action="index.php?action=update_crater_fee">
            <input type="hidden" name="year" value="${year}">
            <input type="hidden" name="fee_id" value="${feeId}">
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    Update fee per vehicle <span style="color: #b33e3e;">*</span>
                </label>
                <div style="display: flex; align-items: center; border: 1.5px solid var(--color-border-default); border-radius: 16px; overflow: hidden;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 16px; font-weight: 600; color: var(--color-fg-muted); border-right: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">$</span>
                    <input type="number" name="fee_per_vehicle" step="0.01" min="0" placeholder="0.00" required
                           style="flex: 1; padding: 14px 16px; border: none; font-size: 16px; font-weight: 600;">
                    <span style="padding: 0 16px; background: var(--color-canvas-inset); font-size: 14px; color: var(--color-fg-muted); border-left: 1.5px solid var(--color-border-default); height: 52px; display: flex; align-items: center;">per vehicle</span>
                </div>
            </div>
            
            <button type="submit" style="display: none;"></button>
        </form>
    `;
    
    document.getElementById('pricingModalTitle').innerHTML = '<i class="fas fa-edit mr-2" style="color: #b85a1e;"></i> Edit crater fee';
    document.getElementById('pricingModalBody').innerHTML = content;
    document.getElementById('pricingModalFooter').style.display = 'flex';
    openModal();
}

// Utility functions
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showNotification(type, message) {
    // Use global notification if available
    if (typeof window.showNotification === 'function') {
        window.showNotification(type, message);
    } else {
        alert(message);
    }
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>