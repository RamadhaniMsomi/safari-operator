<?php
$pageTitle = 'Accommodations';
require __DIR__ . '/../layouts/header.php';

$accommodations = $accommodations ?? [];
$parks = $parks ?? [];
?>

<!-- Simple header with back/home? -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="index.php?action=dashboard" style="color: #2B1F1A; text-decoration: none;">
            <i data-lucide="arrow-left" style="width: 20px; height: 20px; color: #2B1F1A;"></i>
        </a>
    </div>
    <button class="btn btn-primary" onclick="toggleModal('addAccommodationModal')" style="background: #1F6F78; color: white; border: none; padding: 10px 20px; border-radius: 30px; display: flex; align-items: center; gap: 8px; cursor: pointer;">
        <i data-lucide="plus" style="width: 18px; height: 18px; color: white;"></i>
        <span style="display: none; margin-left: 6px;" class="d-inline-block-md">Add</span>
    </button>
</div>

<!-- Quick stats chips -->
<div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px;">
    <span style="background: #E6F2F3; padding: 6px 14px; border-radius: 30px; font-size: 13px; color: #1F6F78; display: inline-flex; align-items: center; gap: 6px;">
        <i data-lucide="circle" style="width: 8px; height: 8px; color: #1F6F78;"></i>
        Total: <?php echo count($accommodations); ?>
    </span>
    <span style="background: #E6F2F3; padding: 6px 14px; border-radius: 30px; font-size: 13px; color: #1F6F78; display: inline-flex; align-items: center; gap: 6px;">
        <i data-lucide="check-circle" style="width: 14px; height: 14px;"></i>
        Active: <?php echo count(array_filter($accommodations, fn($a) => $a['status'] === 'active')); ?>
    </span>
    <span style="background: #F5F1E8; padding: 6px 14px; border-radius: 30px; font-size: 13px; color: #C6A969; display: inline-flex; align-items: center; gap: 6px;">
        <i data-lucide="tree-pine" style="width: 14px; height: 14px;"></i>
        Inside parks: <?php echo count(array_filter($accommodations, fn($a) => !empty($a['inside_park']))); ?>
    </span>
</div>

<!-- Search - simple -->
<div style="margin-bottom: 24px;">
    <div style="position: relative;">
        <i data-lucide="search" style="position: absolute; left: 14px; top: 12px; width: 18px; height: 18px; color: #2B1F1A;"></i>
        <input type="text" 
               id="searchAccommodations" 
               placeholder="Search accommodations..." 
               style="width: 100%; padding: 12px 12px 12px 44px; border: 1px solid #E2E6E6; border-radius: 40px; font-size: 15px; background: white; color: #2B1F1A;">
    </div>
</div>

<!-- Filter tabs - scrollable -->
<div style="display: flex; gap: 8px; margin-bottom: 24px; overflow-x: auto; padding-bottom: 4px; -webkit-overflow-scrolling: touch;">
    <button class="filter-chip active" data-filter="all" onclick="setFilter('all')" style="padding: 8px 16px; border-radius: 30px; border: 1px solid #E2E6E6; background: white; white-space: nowrap; cursor: pointer; color: #2B1F1A;">All</button>
    <button class="filter-chip" data-filter="active" onclick="setFilter('active')" style="padding: 8px 16px; border-radius: 30px; border: 1px solid #E2E6E6; background: white; white-space: nowrap; cursor: pointer; color: #2B1F1A;">Active</button>
    <button class="filter-chip" data-filter="inactive" onclick="setFilter('inactive')" style="padding: 8px 16px; border-radius: 30px; border: 1px solid #E2E6E6; background: white; white-space: nowrap; cursor: pointer; color: #2B1F1A;">Inactive</button>
    <button class="filter-chip" data-filter="hotel" onclick="setFilter('hotel')" style="padding: 8px 16px; border-radius: 30px; border: 1px solid #E2E6E6; background: white; white-space: nowrap; cursor: pointer; color: #2B1F1A;">Hotel</button>
    <button class="filter-chip" data-filter="lodge" onclick="setFilter('lodge')" style="padding: 8px 16px; border-radius: 30px; border: 1px solid #E2E6E6; background: white; white-space: nowrap; cursor: pointer; color: #2B1F1A;">Lodge</button>
    <button class="filter-chip" data-filter="camp" onclick="setFilter('camp')" style="padding: 8px 16px; border-radius: 30px; border: 1px solid #E2E6E6; background: white; white-space: nowrap; cursor: pointer; color: #2B1F1A;">Camp</button>
</div>

<!-- Accommodations Grid - Card based -->
<div id="accommodationsGrid" style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 30px;">
    <?php if (empty($accommodations)): ?>
        <div style="background: white; border: 1px solid #E2E6E6; border-radius: 20px; padding: 48px 24px; text-align: center;">
            <div style="width: 64px; height: 64px; background: #F6F8F8; border-radius: 40px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                <i data-lucide="building" style="width: 28px; height: 28px; color: #1F6F78;"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px 0; color: #2B1F1A;">No accommodations yet</h3>
            <p style="font-size: 14px; color: #666; margin: 0 0 20px 0;">Add your first accommodation to get started</p>
            <button class="btn btn-primary" onclick="toggleModal('addAccommodationModal')" style="background: #1F6F78; color: white; border: none; padding: 12px 24px; border-radius: 30px; cursor: pointer;">
                <i data-lucide="plus" style="width: 16px; height: 16px; margin-right: 8px;"></i> Add Accommodation
            </button>
        </div>
    <?php else: ?>
        <?php foreach ($accommodations as $acc): ?>
        <div class="accommodation-card" 
             data-acc-id="<?php echo $acc['id']; ?>"
             data-status="<?php echo $acc['status']; ?>"
             data-category="<?php echo $acc['category']; ?>"
             data-name="<?php echo strtolower($acc['name']); ?>">
            
            <div style="background: white; border: 1px solid #E2E6E6; border-radius: 20px; overflow: hidden;">
                
                <!-- Header: Name + Status + Features -->
                <div style="padding: 18px 20px; display: flex; align-items: flex-start; justify-content: space-between; border-bottom: 1px solid #E2E6E6;">
                    <div>
                        <h3 style="font-size: 17px; font-weight: 700; margin: 0 0 4px 0; color: #2B1F1A;">
                            <?php echo htmlspecialchars($acc['name']); ?>
                            <?php if (!empty($acc['inside_park'])): ?>
                            <span style="display: inline-block; margin-left: 8px; background: #E6F2F3; color: #1F6F78; padding: 2px 8px; border-radius: 30px; font-size: 10px; font-weight: 600;">
                                <i data-lucide="tree-pine" style="width: 10px; height: 10px;"></i> Inside Park
                            </span>
                            <?php endif; ?>
                        </h3>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span style="background: <?php 
                                echo $acc['category'] === 'hotel' ? '#E3F2FD' : 
                                    ($acc['category'] === 'lodge' ? '#F5F1E8' : 
                                    ($acc['category'] === 'camp' ? '#E6F2F3' : '#F6F8F8')); 
                            ?>; color: <?php 
                                echo $acc['category'] === 'hotel' ? '#0D47A1' : 
                                    ($acc['category'] === 'lodge' ? '#C6A969' : 
                                    ($acc['category'] === 'camp' ? '#1F6F78' : '#2B1F1A')); 
                            ?>; padding: 4px 12px; border-radius: 30px; font-size: 12px; font-weight: 600;">
                                <?php echo ucfirst($acc['category']); ?>
                            </span>
                            
                            <?php if ($acc['park_name']): ?>
                            <span style="background: #F6F8F8; color: #2B1F1A; padding: 4px 12px; border-radius: 30px; font-size: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                <i data-lucide="map-pin" style="width: 10px; height: 10px; color: #1F6F78;"></i>
                                <?php echo htmlspecialchars($acc['park_name']); ?>
                            </span>
                            <?php endif; ?>

                            <?php if (!empty($acc['has_concession_fee']) && !empty($acc['concession_fee_amount'])): ?>
                            <span style="background: #F5F1E8; color: #C6A969; padding: 4px 12px; border-radius: 30px; font-size: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                <i data-lucide="percent" style="width: 10px; height: 10px;"></i>
                                Concession: $<?php echo number_format($acc['concession_fee_amount'], 2); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <?php if ($acc['status'] === 'active'): ?>
                        <span style="background: #E6F2F3; color: #1F6F78; padding: 4px 12px; border-radius: 30px; font-size: 12px; font-weight: 600;">
                            <i data-lucide="check-circle" style="width: 12px; height: 12px;"></i> Active
                        </span>
                        <?php else: ?>
                        <span style="background: #FBE9E9; color: #B33E3E; padding: 4px 12px; border-radius: 30px; font-size: 12px; font-weight: 600;">
                            <i data-lucide="pause-circle" style="width: 12px; height: 12px;"></i> Inactive
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Rates Preview -->
                <div style="padding: 16px 20px; background: #F6F8F8; border-bottom: 1px solid #E2E6E6;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <span style="font-size: 12px; font-weight: 600; color: #2B1F1A; text-transform: uppercase; letter-spacing: 0.03em;">
                            <i data-lucide="tag" style="width: 14px; height: 14px; color: #1F6F78; margin-right: 4px;"></i> Current rates (<?php echo date('Y'); ?>)
                        </span>
                        <button class="btn btn-sm" onclick="toggleModal('manageRatesModal'); loadRates(<?php echo $acc['id']; ?>)" 
                                style="padding: 4px 12px; font-size: 12px; background: white; border: 1px solid #E2E6E6; border-radius: 20px; cursor: pointer; color: #2B1F1A;">
                            <i data-lucide="edit" style="width: 12px; height: 12px; color: #1F6F78; margin-right: 4px;"></i> Manage
                        </button>
                    </div>
                    
                    <?php if (!empty($acc['current_rates'])): ?>
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <?php 
                            $seasons = ['low' => '#1F6F78', 'high' => '#C6A969', 'peak' => '#B33E3E'];
                            foreach ($acc['current_rates'] as $rate): 
                                $seasonColor = $seasons[$rate['season']] ?? '#666';
                            ?>
                            <div style="display: flex; align-items: center; justify-content: space-between; background: white; border: 1px solid #E2E6E6; border-radius: 12px; padding: 10px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span style="width: 60px; font-size: 12px; color: <?php echo $seasonColor; ?>; font-weight: 600;">
                                        <?php echo ucfirst($rate['season']); ?>
                                    </span>
                                    <div>
                                        <div style="font-size: 13px; font-weight: 600; color: #2B1F1A;"><?php echo htmlspecialchars($rate['room_type']); ?></div>
                                        <div style="font-size: 11px; color: #666;"><?php echo htmlspecialchars($rate['meal_plan']); ?></div>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 15px; font-weight: 800; color: #1F6F78;">
                                        $<?php echo number_format($rate['room_price_per_night'], 2); ?>
                                    </div>
                                    <?php if ($rate['includes_meals'] === 'yes'): ?>
                                    <div style="font-size: 10px; color: #1F6F78;">meals included</div>
                                    <?php endif; ?>
                                    <?php if (!empty($rate['child_rate'])): ?>
                                    <div style="font-size: 10px; color: #C6A969;">child: <?php echo $rate['child_rate']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="background: white; border: 1px dashed #E2E6E6; border-radius: 12px; padding: 16px; text-align: center;">
                            <span style="font-size: 13px; color: #666;">No rates set for <?php echo date('Y'); ?></span>
                            <button class="btn btn-sm" onclick="toggleModal('manageRatesModal'); loadRates(<?php echo $acc['id']; ?>)" 
                                    style="display: block; margin: 8px auto 0; padding: 6px 16px; background: white; border: 1px solid #1F6F78; border-radius: 20px; color: #1F6F78; cursor: pointer;">
                                <i data-lucide="plus" style="width: 12px; height: 12px;"></i> Add rates
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Actions -->
                <div style="padding: 14px 20px; display: flex; justify-content: flex-end; gap: 8px;">
                    <button class="btn btn-sm" onclick="editAccommodation(<?php echo $acc['id']; ?>)" 
                            style="padding: 8px 14px; background: white; border: 1px solid #E2E6E6; border-radius: 8px; color: #2B1F1A; cursor: pointer; display: flex; align-items: center; gap: 4px;" title="Edit">
                        <i data-lucide="edit-2" style="width: 14px; height: 14px; color: #1F6F78;"></i>
                        <span style="display: none; margin-left: 4px;" class="d-inline-block-md">Edit</span>
                    </button>
                    
                    <div class="dropdown" style="position: relative;">
                        <button class="btn btn-sm" onclick="toggleDropdown(this)" style="padding: 8px 14px; background: white; border: 1px solid #E2E6E6; border-radius: 8px; color: #2B1F1A; cursor: pointer;">
                            <i data-lucide="more-vertical" style="width: 14px; height: 14px;"></i>
                        </button>
                        <div class="dropdown-menu" style="position: absolute; right: 0; top: 100%; margin-top: 4px; background: white; border: 1px solid #E2E6E6; border-radius: 12px; min-width: 180px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); z-index: 100; display: none;">
                            <button onclick="toggleModal('manageRatesModal'); loadRates(<?php echo $acc['id']; ?>)" 
                                    style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; width: 100%; background: none; border: none; text-align: left; cursor: pointer; color: #2B1F1A; border-bottom: 1px solid #E2E6E6;">
                                <i data-lucide="tag" style="width: 16px; height: 16px; color: #1F6F78;"></i>
                                <span style="font-size: 13px;">Manage rates</span>
                            </button>
                            <button onclick="deleteAccommodation(<?php echo $acc['id']; ?>)"
                                    style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; width: 100%; background: none; border: none; text-align: left; cursor: pointer; color: #B33E3E;">
                                <i data-lucide="trash-2" style="width: 16px; height: 16px; color: #B33E3E;"></i>
                                <span style="font-size: 13px;">Delete</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Add Accommodation Modal -->
<div id="addAccommodationModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; border-radius: 24px; width: 100%; max-width: 520px; max-height: 90vh; overflow-y: auto;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #E2E6E6; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 18px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px; color: #2B1F1A;">
                <i data-lucide="plus-circle" style="color: #1F6F78;"></i>
                Add Accommodation
            </h3>
            <button onclick="toggleModal('addAccommodationModal')" style="background: none; border: none; cursor: pointer; color: #666;">&times;</button>
        </div>
        
        <form id="addAccommodationForm" onsubmit="return saveAccommodation(event)" style="padding: 24px;">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                    Name <span style="color: #B33E3E;">*</span>
                </label>
                <input type="text" name="name" placeholder="e.g., Serengeti Safari Lodge" required
                       style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; font-size: 15px; color: #2B1F1A;">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                        Category <span style="color: #B33E3E;">*</span>
                    </label>
                    <select name="category" required style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; font-size: 14px; background: white; color: #2B1F1A;">
                        <option value="">Select</option>
                        <option value="hotel">Hotel</option>
                        <option value="lodge">Lodge</option>
                        <option value="camp">Camp</option>
                        <option value="resort">Resort</option>
                        <option value="guesthouse">Guesthouse</option>
                        <option value="villa">Villa</option>
                    </select>
                </div>
                
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                        Park (optional)
                    </label>
                    <select name="park_id" style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; font-size: 14px; background: white; color: #2B1F1A;">
                        <option value="">None</option>
                        <?php foreach ($parks as $park): ?>
                        <option value="<?php echo $park['id']; ?>">
                            <?php echo htmlspecialchars($park['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Inside Park Checkbox -->
            <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #2B1F1A;">
                    <input type="checkbox" name="inside_park" value="1" style="width: 16px; height: 16px; accent-color: #1F6F78;">
                    <span style="font-size: 14px;">Inside Park</span>
                </label>
            </div>

            <!-- Concession Fee Section -->
            <div style="margin-bottom: 20px; padding: 16px; background: #F6F8F8; border-radius: 12px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 12px; color: #2B1F1A;">
                    <input type="checkbox" name="has_concession_fee" value="1" id="addHasConcessionFee" style="width: 16px; height: 16px; accent-color: #1F6F78;">
                    <span style="font-size: 14px; font-weight: 600;">Has Concession Fee</span>
                </label>
                
                <div id="addConcessionFeeField" style="display: none;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                        Concession Fee Amount ($)
                    </label>
                    <input type="number" name="concession_fee_amount" step="0.01" min="0" placeholder="0.00"
                           style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; font-size: 15px; color: #2B1F1A;">
                    <small style="display: block; margin-top: 6px; font-size: 11px; color: #666;">
                        Enter the concession fee amount in USD
                    </small>
                </div>
            </div>
            
            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" class="btn" onclick="toggleModal('addAccommodationModal')" style="padding: 12px 24px; background: white; border: 1px solid #E2E6E6; border-radius: 30px; cursor: pointer; color: #2B1F1A;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px; background: #1F6F78; color: white; border: none; border-radius: 30px; cursor: pointer;">
                    <i data-lucide="save" style="width: 16px; height: 16px; margin-right: 8px;"></i> Save Accommodation
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Accommodation Modal -->
<div id="editAccommodationModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; border-radius: 24px; width: 100%; max-width: 520px;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #E2E6E6; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 18px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px; color: #2B1F1A;">
                <i data-lucide="edit-2" style="color: #1F6F78;"></i>
                Edit Accommodation
            </h3>
            <button onclick="toggleModal('editAccommodationModal')" style="background: none; border: none; cursor: pointer; color: #666;">&times;</button>
        </div>
        
        <form id="editAccommodationForm" onsubmit="return updateAccommodation(event)" style="padding: 24px;">
            <input type="hidden" id="editAccId" name="accommodation_id">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                    Name <span style="color: #B33E3E;">*</span>
                </label>
                <input type="text" id="editAccName" name="name" required
                       style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; font-size: 15px; color: #2B1F1A;">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                        Category <span style="color: #B33E3E;">*</span>
                    </label>
                    <select id="editAccCategory" name="category" required style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; font-size: 14px; background: white; color: #2B1F1A;">
                        <option value="hotel">Hotel</option>
                        <option value="lodge">Lodge</option>
                        <option value="camp">Camp</option>
                        <option value="resort">Resort</option>
                        <option value="guesthouse">Guesthouse</option>
                        <option value="villa">Villa</option>
                    </select>
                </div>
                
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                        Park (optional)
                    </label>
                    <select id="editAccPark" name="park_id" style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; font-size: 14px; background: white; color: #2B1F1A;">
                        <option value="">None</option>
                        <?php foreach ($parks as $park): ?>
                        <option value="<?php echo $park['id']; ?>">
                            <?php echo htmlspecialchars($park['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Inside Park Checkbox -->
            <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #2B1F1A;">
                    <input type="checkbox" name="inside_park" value="1" id="editInsidePark" style="width: 16px; height: 16px; accent-color: #1F6F78;">
                    <span style="font-size: 14px;">Inside Park</span>
                </label>
            </div>

            <!-- Concession Fee Section -->
            <div style="margin-bottom: 20px; padding: 16px; background: #F6F8F8; border-radius: 12px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 12px; color: #2B1F1A;">
                    <input type="checkbox" name="has_concession_fee" value="1" id="editHasConcessionFee" style="width: 16px; height: 16px; accent-color: #1F6F78;">
                    <span style="font-size: 14px; font-weight: 600;">Has Concession Fee</span>
                </label>
                
                <div id="editConcessionFeeField" style="display: none;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                        Concession Fee Amount ($)
                    </label>
                    <input type="number" id="editConcessionAmount" name="concession_fee_amount" step="0.01" min="0" placeholder="0.00"
                           style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; font-size: 15px; color: #2B1F1A;">
                </div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                    Status <span style="color: #B33E3E;">*</span>
                </label>
                <div style="display: flex; gap: 16px;">
                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; color: #2B1F1A;">
                        <input type="radio" name="status" value="active" id="editStatusActive" style="margin: 0; accent-color: #1F6F78;">
                        <span style="font-size: 14px;">Active</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; color: #2B1F1A;">
                        <input type="radio" name="status" value="inactive" id="editStatusInactive" style="margin: 0; accent-color: #B33E3E;">
                        <span style="font-size: 14px;">Inactive</span>
                    </label>
                </div>
            </div>
            
            <div style="display: flex; gap: 12px; justify-content: flex-end;">
                <button type="button" class="btn" onclick="toggleModal('editAccommodationModal')" style="padding: 12px 24px; background: white; border: 1px solid #E2E6E6; border-radius: 30px; cursor: pointer; color: #2B1F1A;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px; background: #1F6F78; color: white; border: none; border-radius: 30px; cursor: pointer;">
                    <i data-lucide="save" style="width: 16px; height: 16px; margin-right: 8px;"></i> Update Accommodation
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Manage Rates Modal -->
<div id="manageRatesModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; border-radius: 24px; width: 100%; max-width: 800px; max-height: 85vh; overflow-y: auto;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #E2E6E6; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; background: white; z-index: 10;">
            <h3 style="font-size: 18px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px; color: #2B1F1A;">
                <i data-lucide="tag" style="color: #1F6F78;"></i>
                <span id="rateModalTitle">Manage Rates</span>
            </h3>
            <button onclick="toggleModal('manageRatesModal')" style="background: none; border: none; cursor: pointer; color: #666;">&times;</button>
        </div>
        
        <div id="ratesContent" style="padding: 24px;">
            <!-- Rates will be loaded here -->
            <div style="text-align: center; padding: 40px 20px;">
                <div class="loader" style="margin: 0 auto; width: 30px; height: 30px; border: 2px solid #E2E6E6; border-top-color: #1F6F78; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                <p style="font-size: 14px; color: #666; margin-top: 16px;">Loading rates...</p>
            </div>
        </div>
    </div>
</div>

<style>
.filter-chip.active {
    background: #1F6F78 !important;
    border-color: #1F6F78 !important;
    color: white !important;
}
.dropdown-menu {
    display: none;
}
.dropdown-menu.show {
    display: block !important;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
let currentAccommodationId = null;
let currentFilter = 'all';

// Filter chips
function setFilter(filter) {
    currentFilter = filter;
    
    document.querySelectorAll('.filter-chip').forEach(chip => {
        chip.classList.remove('active');
        if (chip.dataset.filter === filter) {
            chip.classList.add('active');
        }
    });
    
    filterAccommodations();
}

// Dropdown toggle
function toggleDropdown(btn) {
    const dropdown = btn.nextElementSibling;
    const isVisible = dropdown.style.display === 'block';
    
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        menu.style.display = 'none';
    });
    
    dropdown.style.display = isVisible ? 'none' : 'block';
}

// Close dropdowns on click outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            menu.style.display = 'none';
        });
    }
});

// Modal toggle
function toggleModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        const isVisible = modal.style.display === 'flex';
        modal.style.display = isVisible ? 'none' : 'flex';
        document.body.style.overflow = isVisible ? '' : 'hidden';
    }
}

// Concession fee toggle for add modal
document.addEventListener('DOMContentLoaded', function() {
    const addHasConcessionCheckbox = document.getElementById('addHasConcessionFee');
    const addConcessionField = document.getElementById('addConcessionFeeField');
    
    if (addHasConcessionCheckbox && addConcessionField) {
        addHasConcessionCheckbox.addEventListener('change', function() {
            addConcessionField.style.display = this.checked ? 'block' : 'none';
        });
    }
    
    const editHasConcessionCheckbox = document.getElementById('editHasConcessionFee');
    const editConcessionField = document.getElementById('editConcessionFeeField');
    
    if (editHasConcessionCheckbox && editConcessionField) {
        editHasConcessionCheckbox.addEventListener('change', function() {
            editConcessionField.style.display = this.checked ? 'block' : 'none';
        });
    }
    
    // Initialize icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});

// Search and filter
function filterAccommodations() {
    const searchTerm = document.getElementById('searchAccommodations').value.toLowerCase();
    const cards = document.querySelectorAll('.accommodation-card');
    
    cards.forEach(card => {
        let show = true;
        
        // Filter by status/category
        if (currentFilter !== 'all') {
            if (currentFilter === 'active' && card.dataset.status !== 'active') show = false;
            if (currentFilter === 'inactive' && card.dataset.status !== 'inactive') show = false;
            if (['hotel', 'lodge', 'camp', 'resort', 'guesthouse', 'villa'].includes(currentFilter)) {
                if (card.dataset.category !== currentFilter) show = false;
            }
        }
        
        // Search by name
        if (searchTerm && !card.dataset.name.includes(searchTerm)) {
            show = false;
        }
        
        card.style.display = show ? 'block' : 'none';
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchAccommodations');
    if (searchInput) {
        searchInput.addEventListener('input', filterAccommodations);
    }
    
    // Set active filter
    document.querySelector('.filter-chip[data-filter="all"]').classList.add('active');
});

// Save accommodation
async function saveAccommodation(event) {
    event.preventDefault();
    const loader = showContentLoader();
    const form = event.target;
    const formData = new FormData(form);
    
    // Handle checkbox values
    if (!formData.has('inside_park')) {
        formData.append('inside_park', '0');
    }
    if (!formData.has('has_concession_fee')) {
        formData.append('has_concession_fee', '0');
    }
    
    try {
        const response = await fetch('index.php?action=create_accommodation', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            toggleModal('addAccommodationModal');
            form.reset();
            showNotification('success', 'Accommodation added successfully');
            refreshAccommodations();
        } else {
            showNotification('error', data.message || 'Failed to add accommodation');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to add accommodation');
    } finally {
        hideContentLoader(loader);
    }
}

// Edit accommodation
async function editAccommodation(accId) {
    const loader = showContentLoader();
    
    try {
        const response = await fetch(`index.php?action=edit_accommodation&id=${accId}`);
        const result = await response.json();

        if (!result.success) {
            showNotification('error', result.message);
            return;
        }

        const acc = result.data;
        
        document.getElementById('editAccId').value = acc.id;
        document.getElementById('editAccName').value = acc.name;
        document.getElementById('editAccCategory').value = acc.category;
        document.getElementById('editAccPark').value = acc.park_id || '';
        
        // Handle checkboxes
        document.getElementById('editInsidePark').checked = acc.inside_park == 1;
        document.getElementById('editHasConcessionFee').checked = acc.has_concession_fee == 1;
        
        // Show concession field if checked
        const editConcessionField = document.getElementById('editConcessionFeeField');
        if (acc.has_concession_fee == 1) {
            editConcessionField.style.display = 'block';
            document.getElementById('editConcessionAmount').value = acc.concession_fee_amount || '';
        } else {
            editConcessionField.style.display = 'none';
        }
        
        // Handle status radios
        if (acc.status === 'active') {
            document.getElementById('editStatusActive').checked = true;
        } else {
            document.getElementById('editStatusInactive').checked = true;
        }
        
        toggleModal('editAccommodationModal');
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to load accommodation');
    } finally {
        hideContentLoader(loader);
    }
}

// Update accommodation
async function updateAccommodation(event) {
    event.preventDefault();
    const loader = showContentLoader();
    const form = event.target;
    const formData = new FormData(form);
    const id = document.getElementById('editAccId').value;

    // Handle checkbox values
    if (!formData.has('inside_park')) {
        formData.append('inside_park', '0');
    }
    if (!formData.has('has_concession_fee')) {
        formData.append('has_concession_fee', '0');
    }

    try {
        const response = await fetch(`index.php?action=update_accommodation&id=${id}`, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            toggleModal('editAccommodationModal');
            showNotification('success', result.message || 'Accommodation updated successfully');
            refreshAccommodations();
        } else {
            showNotification('error', result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to update accommodation');
    } finally {
        hideContentLoader(loader);
    }
}

// Load rates
async function loadRates(accId) {
    currentAccommodationId = accId;
    const content = document.getElementById('ratesContent');
    
    content.innerHTML = `
        <div style="text-align: center; padding: 40px 20px;">
            <div class="loader" style="margin: 0 auto; width: 30px; height: 30px; border: 2px solid #E2E6E6; border-top-color: #1F6F78; border-radius: 50%; animation: spin 1s linear infinite;"></div>
            <p style="font-size: 14px; color: #666; margin-top: 16px;">Loading rates...</p>
        </div>
    `;
    
    try {
        const response = await fetch(`index.php?action=manage_accommodation_rates&id=${accId}`);
        const data = await response.json();
      
        const accommodation = data.data?.accommodation || {};
        const rates = data.data?.rates || [];
        document.getElementById('rateModalTitle').textContent = `${accommodation.name || 'Accommodation'} - Rates`;
        
        let html = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <span style="font-size: 14px; color: #666;">
                    <i data-lucide="info" style="width: 14px; height: 14px;"></i> Rates are per room per night
                </span>
                <button class="btn btn-primary btn-sm" onclick="addNewRate()" style="padding: 8px 16px; background: #1F6F78; color: white; border: none; border-radius: 30px; cursor: pointer;">
                    <i data-lucide="plus" style="width: 14px; height: 14px;"></i> Add New Rate
                </button>
            </div>
        `;
        
        if (rates.length > 0) {
            html += `<div style="display: flex; flex-direction: column; gap: 12px;">`;
            
            rates.forEach(rate => {
                const seasonColor = rate.season === 'high' ? '#C6A969' : (rate.season === 'peak' ? '#B33E3E' : '#1F6F78');
                const seasonBg = rate.season === 'high' ? '#F5F1E8' : (rate.season === 'peak' ? '#FBE9E9' : '#E6F2F3');
                
                html += `
                    <div style="background: white; border: 1px solid #E2E6E6; border-radius: 16px; padding: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; flex-wrap: wrap;">
                                    <span style="background: ${seasonBg}; color: ${seasonColor}; padding: 4px 12px; border-radius: 30px; font-size: 12px; font-weight: 600;">
                                        ${rate.season.charAt(0).toUpperCase() + rate.season.slice(1)} Season
                                    </span>
                                    <span style="font-size: 13px; font-weight: 700; color: #2B1F1A;">${rate.year}</span>
                                    <span style="background: #E6F2F3; color: #1F6F78; padding: 2px 8px; border-radius: 30px; font-size: 11px;">
                                        ${rate.room_type}
                                    </span>
                                    <span style="background: #F5F1E8; color: #C6A969; padding: 2px 8px; border-radius: 30px; font-size: 11px;">
                                        ${rate.meal_plan}
                                    </span>
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                                    <div>
                                        <span style="font-size: 20px; font-weight: 800; color: #1F6F78;">
                                            $${parseFloat(rate.room_price_per_night || 0).toFixed(2)}
                                        </span>
                                        <span style="font-size: 12px; color: #666; margin-left: 4px;">/room/night</span>
                                    </div>
                                    
                                    <div style="font-size: 12px;">
                                        <span style="background: ${rate.includes_meals === 'yes' ? '#E6F2F3' : '#FBE9E9'}; color: ${rate.includes_meals === 'yes' ? '#1F6F78' : '#B33E3E'}; padding: 4px 10px; border-radius: 20px;">
                                            <i data-lucide="utensils" style="width: 12px;"></i> Meals: ${rate.includes_meals === 'yes' ? 'Included' : 'Not included'}
                                        </span>
                                    </div>
                                </div>
                                
                                ${rate.child_rate ? `
                                <div style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #E2E6E6;">
                                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                        <span style="font-size: 12px; font-weight: 600; color: #C6A969;">Child Rate:</span>
                                        <span style="font-size: 13px; background: #F5F1E8; padding: 2px 8px; border-radius: 20px; color: #C6A969;">
                                            ${rate.child_rate}
                                        </span>
                                        ${rate.child_age_min || rate.child_age_max ? `
                                        <span style="font-size: 12px; color: #666;">
                                            (Ages ${rate.child_age_min || 0} - ${rate.child_age_max || 18})
                                        </span>
                                        ` : ''}
                                        ${rate.child_sharing_with_adults ? `
                                        <span style="font-size: 12px; color: #666;">
                                            <i data-lucide="users" style="width: 12px;"></i> ${rate.child_sharing_with_adults === 'yes' ? 'Can share with adults' : 'Needs own room'}
                                        </span>
                                        ` : ''}
                                    </div>
                                </div>
                                ` : ''}
                            </div>
                            
                            <div style="display: flex; gap: 8px;">
                                <button class="btn btn-sm" onclick="editRate(${rate.id})" style="padding: 6px 12px; background: white; border: 1px solid #E2E6E6; border-radius: 8px; cursor: pointer;" title="Edit">
                                    <i data-lucide="edit-2" style="width: 14px; color: #1F6F78;"></i>
                                </button>
                                <button class="btn btn-sm" onclick="deleteRate(${rate.id})" style="padding: 6px 12px; background: white; border: 1px solid #E2E6E6; border-radius: 8px; cursor: pointer; color: #B33E3E;" title="Delete">
                                    <i data-lucide="trash-2" style="width: 14px; color: #B33E3E;"></i>
                                </button>
                            </div>
                        </div>
                        <div style="font-size: 11px; color: #999; text-align: right;">
                            Added: ${new Date(rate.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}
                        </div>
                    </div>
                `;
            });
            
            html += `</div>`;
        } else {
            html += `
                <div style="text-align: center; padding: 48px 20px; background: #F6F8F8; border-radius: 16px;">
                    <i data-lucide="tag" style="width: 32px; height: 32px; color: #999; margin-bottom: 16px;"></i>
                    <h4 style="font-size: 16px; font-weight: 600; margin: 0 0 8px 0; color: #2B1F1A;">No rates yet</h4>
                    <p style="font-size: 13px; color: #666; margin: 0 0 20px 0;">Add your first rate for this accommodation</p>
                    <button class="btn btn-primary" onclick="addNewRate()" style="padding: 10px 20px; background: #1F6F78; color: white; border: none; border-radius: 30px; cursor: pointer;">
                        <i data-lucide="plus" style="width: 14px;"></i> Add Rate
                    </button>
                </div>
            `;
        }
        
        content.innerHTML = html;
        lucide.createIcons();
        
    } catch (error) {
        console.error('Error:', error);
        content.innerHTML = `
            <div style="text-align: center; padding: 40px 20px; color: #B33E3E;">
                <i data-lucide="alert-circle" style="width: 32px; height: 32px; margin-bottom: 16px;"></i>
                <p style="font-size: 14px;">Failed to load rates</p>
                <button class="btn btn-sm" onclick="loadRates(${accId})" style="margin-top: 12px; padding: 8px 16px; background: white; border: 1px solid #E2E6E6; border-radius: 30px; cursor: pointer;">Try Again</button>
            </div>
        `;
        lucide.createIcons();
    }
}

// Add new rate form
function addNewRate() {
    const content = document.getElementById('ratesContent');
    const currentYear = new Date().getFullYear();
    
    let yearOptions = '';
    for (let i = currentYear - 2; i <= currentYear + 3; i++) {
        const selected = i === currentYear ? 'selected' : '';
        yearOptions += `<option value="${i}" ${selected}>${i}</option>`;
    }
    
    content.innerHTML = `
        <div>
            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                <button class="btn btn-sm" onclick="loadRates(currentAccommodationId)" style="margin-right: 12px; padding: 8px 12px; background: white; border: 1px solid #E2E6E6; border-radius: 8px; cursor: pointer;">
                    <i data-lucide="arrow-left" style="width: 14px;"></i> Back
                </button>
                <h4 style="font-size: 16px; font-weight: 700; margin: 0; color: #2B1F1A;">Add New Rate</h4>
            </div>
            
            <form id="addRateForm" onsubmit="return saveNewRate(event)">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                            Year <span style="color: #B33E3E;">*</span>
                        </label>
                        <select name="year" required style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; background: white; color: #2B1F1A;">
                            ${yearOptions}
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                            Season <span style="color: #B33E3E;">*</span>
                        </label>
                        <select name="season" required style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; background: white; color: #2B1F1A;">
                            <option value="low">Low Season</option>
                            <option value="high">High Season</option>
                            <option value="peak">Peak Season</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                            Room Type <span style="color: #B33E3E;">*</span>
                        </label>
                        <select name="room_type" required style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px;">
                            <option value="single">Single</option>
                            <option value="double">Double</option>
                            <option value="twin">Twin</option>
                            <option value="triple">Triple</option>
                            <option value="family">Family</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                            Meal Plan <span style="color: #B33E3E;">*</span>
                        </label>
                        <select name="meal_plan" required style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px;">
                            <option value="BB">BB</option>
                            <option value="HB">HB</option>
                            <option value="FB">FB</option>
                            <option value="AI">AI</option>
                        </select>
                    </div>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                        Room Price per Night ($) <span style="color: #B33E3E;">*</span>
                    </label>
                    <input type="number" name="room_price_per_night" step="0.01" min="0" placeholder="0.00" required
                           style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; color: #2B1F1A;">
                    <small style="display: block; margin-top: 6px; font-size: 11px; color: #666;">
                        Rate charged per room per night
                    </small>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                        Includes Meals?
                    </label>
                    <select name="includes_meals" style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; background: white; color: #2B1F1A;">
                        <option value="yes">Yes - Meals included</option>
                        <option value="no">No - Meals not included</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 20px; padding: 16px; background: #F6F8F8; border-radius: 12px;">
                    <h5 style="font-size: 14px; font-weight: 600; margin: 0 0 12px 0; color: #2B1F1A;">Child Rate Configuration (Optional)</h5>
                    
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                            Child Rate
                        </label>
                        <input type="text" name="child_rate" placeholder="e.g., 50% or 75.00"
                               style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; color: #2B1F1A;">
                        <small style="display: block; margin-top: 6px; font-size: 11px; color: #666;">
                            Use % for percentage (e.g., 50%) or enter fixed amount (e.g., 75.00)
                        </small>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                                Min Age
                            </label>
                            <input type="number" name="child_age_min" min="0" max="17" placeholder="e.g., 2"
                                   style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; color: #2B1F1A;">
                        </div>
                        <div>
                            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                                Max Age
                            </label>
                            <input type="number" name="child_age_max" min="1" max="18" placeholder="e.g., 11"
                                   style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; color: #2B1F1A;">
                        </div>
                    </div>
                    
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #2B1F1A;">
                            Child Sharing with Adults
                        </label>
                        <select name="child_sharing_with_adults" style="width: 100%; padding: 12px 14px; border: 1px solid #E2E6E6; border-radius: 12px; background: white; color: #2B1F1A;">
                            <option value="">-- Select --</option>
                            <option value="yes">Yes, can share with adults</option>
                            <option value="no">No, needs own room</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" class="btn" onclick="loadRates(currentAccommodationId)" style="padding: 12px 24px; background: white; border: 1px solid #E2E6E6; border-radius: 30px; cursor: pointer; color: #2B1F1A;">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px; background: #1F6F78; color: white; border: none; border-radius: 30px; cursor: pointer;">
                        <i data-lucide="save" style="width: 16px;"></i> Save Rate
                    </button>
                </div>
            </form>
        </div>
    `;
    lucide.createIcons();
}

// Save new rate
async function saveNewRate(event) {
    event.preventDefault();
    
    if (!currentAccommodationId) {
        showNotification('error', 'No accommodation selected');
        return;
    }
    
    const loader = showContentLoader();
    const form = event.target;
    const formData = new FormData(form);
    
    try {
        const response = await fetch(`index.php?action=save_accommodation_rate&id=${currentAccommodationId}`, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('success', 'Rate added successfully');
            loadRates(currentAccommodationId);
        } else {
            showNotification('error', result.message || 'Failed to add rate');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to add rate');
    } finally {
        hideContentLoader(loader);
    }
}

// Edit rate
function editRate(rateId) {
    window.location.href = `index.php?action=manage_rates&id=${rateId}`;
}

// Delete rate
async function deleteRate(rateId) {
    if (!confirm('Are you sure you want to delete this rate? This action cannot be undone.')) {
        return;
    }
    
    const loader = showContentLoader();
    
    try {
        const response = await fetch(`index.php?action=delete_accommodation_rate&id=${rateId}`, {
            method: 'POST'
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Rate deleted successfully');
            loadRates(currentAccommodationId);
        } else {
            showNotification('error', data.message || 'Failed to delete rate');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to delete rate');
    } finally {
        hideContentLoader(loader);
    }
}

// Delete accommodation
async function deleteAccommodation(accId) {
    if (!confirm('Delete this accommodation? This action cannot be undone.')) return;
    
    const loader = showContentLoader();
    
    try {
        const response = await fetch(`index.php?action=delete_accommodation&id=${accId}`, {
            method: 'POST'
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Accommodation deleted');
            refreshAccommodations();
        } else {
            showNotification('error', data.message || 'Failed to delete');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to delete');
    } finally {
        hideContentLoader(loader);
    }
}

// Refresh accommodations
function refreshAccommodations() {
    window.location.reload();
}

// Utility functions
function showContentLoader() {
    const loader = document.createElement('div');
    loader.style.cssText = 'position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.8); display: flex; align-items: center; justify-content: center; z-index: 9999;';
    loader.innerHTML = '<div class="loader" style="width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #1F6F78; border-radius: 50%; animation: spin 1s linear infinite;"></div>';
    document.body.appendChild(loader);
    return loader;
}

function hideContentLoader(loader) {
    if (loader && loader.parentNode) {
        loader.parentNode.removeChild(loader);
    }
}

function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed; top: 80px; right: 20px; padding: 14px 20px; 
        background: ${type === 'success' ? '#1F6F78' : '#B33E3E'}; 
        color: white; border-radius: 40px; font-size: 14px; font-weight: 500; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 10000;
        display: flex; align-items: center; gap: 10px; animation: slideIn 0.2s ease;
    `;
    notification.innerHTML = `
        <i data-lucide="${type === 'success' ? 'check-circle' : 'alert-circle'}" style="width: 18px;"></i>
        <span>${message}</span>
        <button onclick="this.parentNode.remove()" style="background: none; border: none; color: white; margin-left: 12px; cursor: pointer; opacity: 0.8;">&times;</button>
    `;
    document.body.appendChild(notification);
    lucide.createIcons();
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 4000);
}

// Add animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
`;
document.head.appendChild(style);
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>