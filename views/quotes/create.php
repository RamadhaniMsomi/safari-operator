<?php
// views/quotes/create.php
$pageTitle = 'Create Quote';
require __DIR__ . '/../layouts/header.php';

// Get recommended values from controller if available
$recommendedAdults = $recommended_adults ?? 1;
$recommendedChildren = $recommended_children ?? 0;
?>

<div class="quote-builder">
    <!-- Header with progress indicator -->
    <div class="builder-header">
        <div class="header-left">
            <a href="index.php?action=dashboard" class="back-link">
                <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
                <span style="color: #2B1F1A;">Dashboard</span>
            </a>
        </div>
        <div class="header-title">
            <h1 style="color: #2B1F1A;">Create New Quote</h1>
            <p style="color: #666;">Build a custom safari quote step by step</p>
        </div>
        <div class="header-progress">
            <span class="progress-step active">1</span>
            <span class="progress-step">2</span>
            <span class="progress-step">3</span>
        </div>
    </div>

    <!-- Helpful tip -->
    <div class="tip-banner" style="background: #F6F8F8; border-color: #E2E6E6;">
        <i data-lucide="info" style="color: #1F6F78;"></i>
        <span style="color: #2B1F1A;">Start by entering your trip details below. You can add accommodations, vehicles, and staff later.</span>
    </div>

    <form method="POST" action="index.php?action=create_quote" id="quoteForm">
        <!-- Trip Details Card -->
        <div class="form-card" style="border-color: #E2E6E6;">
            <div class="form-card-header" style="border-bottom-color: #E2E6E6;">
                <div class="header-icon" style="background: #2B1F1A;">
                    <i data-lucide="info" style="color: white;"></i>
                </div>
                <div>
                    <h3 style="color: #2B1F1A;">Trip Details</h3>
                    <p style="color: #666; font-size: 13px;">Basic information about the safari</p>
                </div>
            </div>
            
            <div class="form-card-body">
                <!-- Client Name -->
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">
                        <i data-lucide="user" style="color: #1F6F78;"></i>
                        Client Name
                    </label>
                    <input type="text" name="client_name" class="form-input" required placeholder="e.g., John Smith" style="border-color: #E2E6E6;">
                </div>
                
                <!-- Trip Duration & People -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="calendar" style="color: #1F6F78;"></i>
                            Trip Days
                        </label>
                        <input type="number" name="total_trip_days" id="total_trip_days" 
                               class="form-input" value="1" min="1" required style="border-color: #E2E6E6;">
                        <span class="input-hint" style="color: #666;">Total days including travel</span>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="activity" style="color: #1F6F78;"></i>
                            Activity Days
                        </label>
                        <input type="number" name="number_of_days" id="num_days" 
                               class="form-input" value="1" min="1" onchange="generateItinerary()" required style="border-color: #E2E6E6;">
                        <span class="input-hint" style="color: #666;">Days with park activities</span>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="users" style="color: #1F6F78;"></i>
                            Total People
                        </label>
                        <input type="number" name="number_of_people" id="number_of_people" 
                               class="form-input" value="1" min="1" onchange="updatePeopleBreakdown()" required style="border-color: #E2E6E6;">
                    </div>
                </div>
                
                <!-- Children Toggle -->
                <div class="toggle-section" style="background: #F6F8F8;">
                    <div class="toggle-label">
                        <i data-lucide="baby" style="color: #1F6F78;"></i>
                        <span style="color: #2B1F1A;">Are there children in the group?</span>
                    </div>
                    <div class="toggle-options">
                        <label class="toggle-option" style="border-color: #E2E6E6;">
                            <input type="radio" name="has_children" value="no" checked onchange="toggleChildrenSection()"> No
                        </label>
                        <label class="toggle-option" style="border-color: #E2E6E6;">
                            <input type="radio" name="has_children" value="yes" onchange="toggleChildrenSection()"> Yes
                        </label>
                    </div>
                </div>
                
                <!-- Adults/Children Breakdown -->
                <div id="childrenSection" class="children-section" style="display: none; border-color: #E2E6E6;">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" style="color: #2B1F1A;">Adults</label>
                            <input type="number" name="adults_count" id="adults_count" 
                                   class="form-input" value="<?= $recommendedAdults ?>" min="1" onchange="syncTotalPeople(); updateAccommodationRecommendations()" style="border-color: #E2E6E6;">
                        </div>
                        <div class="form-group">
                            <label class="form-label" style="color: #2B1F1A;">Children</label>
                            <input type="number" name="children_count" id="children_count" 
                                   class="form-input" value="<?= $recommendedChildren ?>" min="0" onchange="syncTotalPeople(); updateChildrenAges(); updateAccommodationRecommendations()" style="border-color: #E2E6E6;">
                        </div>
                    </div>
                    
                    <!-- Children Ages Section -->
                    <div id="childrenAgesSection" style="display: none;">
                        <label class="form-label" style="color: #2B1F1A;">Children Ages</label>
                        <div id="childrenAgesContainer" class="ages-grid"></div>
                        <span class="input-hint" style="color: #666;">
                            <i data-lucide="info" style="color: #1F6F78;"></i>
                            Ages determine child pricing and room recommendations
                        </span>
                    </div>
                </div>
                
                <!-- Nights & Vehicles -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="moon" style="color: #1F6F78;"></i>
                            Nights
                        </label>
                        <input type="number" name="number_of_nights" class="form-input" value="0" min="0" style="border-color: #E2E6E6;">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="truck" style="color: #1F6F78;"></i>
                            Vehicles Needed
                        </label>
                        <input type="number" name="number_of_vehicles" id="number_of_vehicles" class="form-input" value="1" min="1" readonly style="border-color: #E2E6E6; background: #F6F8F8;">
                    </div>
                </div>
                
                <!-- Rate Year & Profit -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="calendar" style="color: #1F6F78;"></i>
                            Rate Year
                        </label>
                        <select name="rate_year" id="rate_year" class="form-select" onchange="updateAllAccommodationRates()" required style="border-color: #E2E6E6;">
                            <?php 
                            $currentYear = date('Y');
                            $nextYear = $currentYear + 1;
                            ?>
                            <option value="<?php echo $currentYear; ?>"><?php echo $currentYear; ?></option>
                            <option value="<?php echo $nextYear; ?>"><?php echo $nextYear; ?></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="color: #2B1F1A;">
                            <i data-lucide="percent" style="color: #1F6F78;"></i>
                            Profit %
                        </label>
                        <input type="number" name="profit_percentage" class="form-input" value="20" step="0.1" min="0" style="border-color: #E2E6E6;">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Daily Itinerary Card -->
        <div class="form-card" style="border-color: #E2E6E6;">
            <div class="form-card-header" style="border-bottom-color: #E2E6E6;">
                <div class="header-icon" style="background: #2B1F1A;">
                    <i data-lucide="map" style="color: white;"></i>
                </div>
                <div>
                    <h3 style="color: #2B1F1A;">Daily Itinerary</h3>
                    <p style="color: #666; font-size: 13px;">Plan each day's park visits</p>
                </div>
            </div>
            
            <div class="form-card-body">
                <div class="tip-mini" style="background: #F6F8F8;">
                    <i data-lucide="map-pin" style="color: #1F6F78;"></i>
                    <span style="color: #666;">Select a primary park for each day. Parks with crater fees will show a checkbox for crater descent.</span>
                </div>
                
                <div id="itineraryContainer" class="itinerary-list"></div>
            </div>
        </div>
        
        <!-- Vehicles Card -->
        <div class="form-card" style="border-color: #E2E6E6;">
            <div class="form-card-header" style="border-bottom-color: #E2E6E6; cursor: pointer;" onclick="toggleSection('vehiclesSection')">
                <div class="header-left">
                    <div class="header-icon" style="background: #2B1F1A;">
                        <i data-lucide="truck" style="color: white;"></i>
                    </div>
                    <div>
                        <h3 style="color: #2B1F1A;">Safari Vehicles</h3>
                        <p style="color: #666; font-size: 13px;">Add vehicles for your safari</p>
                    </div>
                </div>
                <div class="header-right">
                    <span class="section-count" id="vehicleCount">0</span>
                    <i data-lucide="chevron-down" id="vehiclesSectionChevron" style="color: #2B1F1A;"></i>
                </div>
            </div>
            
            <div class="form-card-body" id="vehiclesSection" style="display: none;">
                <button type="button" onclick="addVehicle()" class="btn-add" style="border-color: #1F6F78; color: #1F6F78;">
                    <i data-lucide="plus"></i> Add Vehicle
                </button>
                
                <div id="vehiclesList" class="items-list"></div>
                
                <!-- Vehicle capacity tip -->
                <div class="tip-mini" style="background: #F6F8F8; margin-top: 12px;">
                    <i data-lucide="info" style="color: #1F6F78;"></i>
                    <span style="color: #666;">Vehicle capacity is automatically calculated. Add enough vehicles to accommodate all guests.</span>
                </div>
            </div>
        </div>
        
        <!-- Staff Card -->
        <div class="form-card" style="border-color: #E2E6E6;">
            <div class="form-card-header" style="border-bottom-color: #E2E6E6; cursor: pointer;" onclick="toggleSection('staffSection')">
                <div class="header-left">
                    <div class="header-icon" style="background: #2B1F1A;">
                        <i data-lucide="users" style="color: white;"></i>
                    </div>
                    <div>
                        <h3 style="color: #2B1F1A;">Staff Members</h3>
                        <p style="color: #666; font-size: 13px;">Add guides, drivers, cooks</p>
                    </div>
                </div>
                <div class="header-right">
                    <span class="section-count" id="staffCount">0</span>
                    <i data-lucide="chevron-down" id="staffSectionChevron" style="color: #2B1F1A;"></i>
                </div>
            </div>
            
            <div class="form-card-body" id="staffSection" style="display: none;">
                <button type="button" onclick="addStaff()" class="btn-add" style="border-color: #1F6F78; color: #1F6F78;">
                    <i data-lucide="plus"></i> Add Staff
                </button>
                
                <div id="staffList" class="items-list"></div>
            </div>
        </div>
        
        <!-- Accommodations & Extras Card -->
        <div class="form-card" style="border-color: #E2E6E6;">
            <div class="form-card-header" style="border-bottom-color: #E2E6E6;">
                <div class="header-left">
                    <div class="header-icon" style="background: #2B1F1A;">
                        <i data-lucide="building" style="color: white;"></i>
                    </div>
                    <div>
                        <h3 style="color: #2B1F1A;">Accommodations & Extras</h3>
                        <p style="color: #666; font-size: 13px;">Add lodges, camps, and extra services</p>
                    </div>
                </div>
                <div class="header-right">
                    <span class="section-count" id="accommodationCount">0</span>
                </div>
            </div>
            
            <div class="form-card-body">
                <div class="action-group">
                    <button type="button" onclick="addAccommodation()" class="btn-add" style="border-color: #1F6F78; color: #1F6F78;">
                        <i data-lucide="plus"></i> Add Accommodation
                    </button>
                    <button type="button" onclick="addExtra()" class="btn-add-outline" style="border-color: #E2E6E6; color: #2B1F1A;">
                        <i data-lucide="sparkles"></i> Add Extra
                    </button>
                </div>
                
                <div id="accommodationsList" class="items-list"></div>
                
                <!-- Room recommendation tip -->
                <div class="tip-mini" style="background: #E6F2F3; margin: 12px 0;">
                    <i data-lucide="lightbulb" style="color: #1F6F78;"></i>
                    <span style="color: #1F6F78;"><strong>Smart tip:</strong> Based on your group composition, we'll recommend the best room types.</span>
                </div>
                
                <div id="extrasList" class="items-list"></div>
            </div>
        </div>
        
        <!-- Submit Buttons -->
        <div class="form-actions">
            <a href="index.php?action=dashboard" class="btn btn-secondary" style="border-color: #E2E6E6; color: #2B1F1A;">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary" style="background: #1F6F78; color: white;">
                <i data-lucide="calculator" style="color: white;"></i>
                Calculate & Preview
            </button>
        </div>
    </form>
    
    <!-- Quick Summary Sidebar (floating on desktop) -->
    <div class="summary-sidebar">
        <div class="summary-card" style="border-color: #E2E6E6;">
            <h4 style="color: #2B1F1A;">Quick Summary</h4>
            <div id="summaryPreview" class="summary-content">
                <div class="empty-summary" style="color: #666;">
                    <i data-lucide="file-text" style="color: #999;"></i>
                    <p>Fill in details to see summary</p>
                </div>
            </div>
            
            <!-- Room Recommendation Summary -->
            <div id="roomRecommendationSummary" class="recommendation-box" style="background: #E6F2F3; display: none;">
                <h5 style="color: #1F6F78;">
                    <i data-lucide="lightbulb"></i>
                    Room Recommendations
                </h5>
                <div id="recommendationText" style="color: #2B1F1A;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Templates -->
<template id="dayTpl">
    <div class="day-block" style="border-color: #E2E6E6; border-left-color: #1F6F78;">
        <div class="day-number">
            <span style="color: #1F6F78;">Day</span>
            <span class="d-label" style="color: #2B1F1A;">1</span>
            <input type="hidden" name="days[0][day_number]" class="day-number-input" value="1">
        </div>
        <div class="day-content">
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Primary Park</label>
                <select name="days[0][primary_park_id]" class="form-select" onchange="checkCrater(this)" required style="border-color: #E2E6E6;">
                    <option value="">Select park</option>
                    <?php foreach ($parks as $p): ?>
                        <option value="<?= $p['id'] ?>" data-crater="<?= $p['has_crater'] == 'yes' ? '1' : '0' ?>">
                            <?= htmlspecialchars($p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Transit Parks <span style="color: #666;">(optional)</span></label>
                <select name="days[0][transit_parks][]" class="form-select" multiple size="2" style="border-color: #E2E6E6;">
                    <?php foreach ($parks as $p): if($p['has_transit']): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                    <?php endif; endforeach; ?>
                </select>
                <span class="input-hint" style="color: #666;">Ctrl/Cmd to select multiple</span>
            </div>
            <div class="crater-toggle-box hidden">
                <label class="checkbox-label" style="color: #2B1F1A;">
                    <input type="checkbox" class="cr-check" name="days[0][include_crater]" value="1">
                    <span>Include crater descent</span>
                </label>
            </div>
        </div>
        <button type="button" onclick="removeDay(this)" class="btn-remove" style="color: #999;">
            <i data-lucide="x"></i>
        </button>
    </div>
</template>

<template id="vehicleTpl">
    <div class="item-row" style="border-color: #E2E6E6;">
        <div class="item-header">
            <i data-lucide="truck" style="color: #1F6F78;"></i>
            <span style="color: #2B1F1A;">Vehicle</span>
        </div>
        <div class="item-content">
            <div class="form-group">
                <select name="vehicles[INDEX][vehicle_id]" class="form-select vehicle-select" onchange="updateVehiclePrice(this)" required style="border-color: #E2E6E6;">
                    <option value="">Select vehicle</option>
                    <?php foreach ($vehicles as $v): ?>
                        <option value="<?= $v['id'] ?>" 
                                data-price="<?= htmlspecialchars($v['rate_per_day']) ?>"
                                data-capacity="<?= $v['capacity'] ?>"
                                data-name="<?= htmlspecialchars($v['name']) ?>">
                            <?= htmlspecialchars($v['name']) ?> (<?= $v['capacity'] ?> pax) - $<?= number_format($v['rate_per_day'], 2) ?>/day
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="item-details">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Qty</label>
                    <input type="number" name="vehicles[INDEX][quantity]" class="form-input vehicle-quantity" value="1" min="1" onchange="updateVehicleTotal()" style="border-color: #E2E6E6;">
                </div>
                <div class="price-display">
                    <span style="color: #666;">$</span>
                    <span class="vehicle-price-display" style="color: #1F6F78;">0.00</span>
                    <span style="color: #666;">/day</span>
                    <input type="hidden" name="vehicles[INDEX][price_per_day]" class="vehicle-price-input" value="0">
                </div>
            </div>
        </div>
        <button type="button" onclick="removeItem(this)" class="btn-remove" style="color: #999;">
            <i data-lucide="x"></i>
        </button>
    </div>
</template>

<template id="staffTpl">
    <div class="item-row" style="border-color: #E2E6E6;">
        <div class="item-header">
            <i data-lucide="user" style="color: #1F6F78;"></i>
            <span style="color: #2B1F1A;">Staff</span>
        </div>
        <div class="item-content">
            <div class="form-group">
                <select name="staff[INDEX][staff_id]" class="form-select staff-select" onchange="updateStaffPrice(this)" required style="border-color: #E2E6E6;">
                    <option value="">Select staff</option>
                    <?php foreach ($staff as $s): ?>
                        <option value="<?= $s['id'] ?>" 
                                data-price="<?= htmlspecialchars($s['cost_per_day']) ?>"
                                data-role="<?= htmlspecialchars($s['role']) ?>">
                            <?= htmlspecialchars($s['name']) ?> (<?= htmlspecialchars($s['role']) ?>) - $<?= number_format($s['cost_per_day'], 2) ?>/day
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="item-details">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Qty</label>
                    <input type="number" name="staff[INDEX][quantity]" class="form-input staff-quantity" value="1" min="1" onchange="updateStaffTotal()" style="border-color: #E2E6E6;">
                </div>
                <div class="price-display">
                    <span style="color: #666;">$</span>
                    <span class="staff-price-display" style="color: #1F6F78;">0.00</span>
                    <span style="color: #666;">/day</span>
                    <input type="hidden" name="staff[INDEX][cost_per_day]" class="staff-price-input" value="0">
                </div>
            </div>
        </div>
        <button type="button" onclick="removeItem(this)" class="btn-remove" style="color: #999;">
            <i data-lucide="x"></i>
        </button>
    </div>
</template>

<template id="accommodationTpl">
    <div class="accommodation-row" style="border-color: #E2E6E6;" data-recommended="false">
        <div class="item-header">
            <i data-lucide="building" style="color: #1F6F78;"></i>
            <span style="color: #2B1F1A;">Accommodation</span>
            <span class="recommendation-badge" style="background: #1F6F78; color: white; display: none;">Recommended</span>
        </div>
        <div class="accommodation-grid">
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Accommodation</label>
                <select name="accommodations[INDEX][accommodation_id]" class="form-select accommodation-select" onchange="updateAccommodationRates(this)" required style="border-color: #E2E6E6;">
                    <option value="">Select accommodation</option>
                    <?php foreach ($accommodations as $a): ?>
                        <option value="<?= $a['id'] ?>" 
                                data-name="<?= htmlspecialchars($a['name']) ?>"
                                data-has-child-rates="<?= isset($a['has_child_rates']) && $a['has_child_rates'] ? '1' : '0' ?>">
                            <?= htmlspecialchars($a['name']) ?>
                            <?php if (isset($a['has_child_rates']) && $a['has_child_rates']): ?>
                                (Child Friendly)
                            <?php endif; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Season</label>
                <select name="accommodations[INDEX][season]" class="form-select season-select" onchange="updateAccommodationRates(this)" style="border-color: #E2E6E6;">
                    <option value="high">High Season</option>
                    <option value="low">Low Season</option>
                    <option value="peak">Peak Season</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Room Type</label>
                <select name="accommodations[INDEX][room_type]" class="form-select room-type-select" onchange="updateRoomRate(this)" required style="border-color: #E2E6E6;">
                    <option value="">Select room type</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Meal Plan</label>
                <select name="accommodations[INDEX][meal_plan]" class="form-select mealplan-select" onchange="updateAccommodationRates(this)" required style="border-color: #E2E6E6;">
                    <option value="">Select</option>
                    <option value="BB">BB (Bed & Breakfast)</option>
                    <option value="HB">HB (Half Board)</option>
                    <option value="FB">FB (Full Board)</option>
                    <option value="AI">AI (All Inclusive)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Nights</label>
                <input type="number" name="accommodations[INDEX][nights]" class="form-input" value="1" min="1" required style="border-color: #E2E6E6;">
            </div>
        </div>
        
        <div class="rate-info">
            <span style="color: #666;">Rate: </span>
            <span class="rate-display" style="color: #1F6F78; font-weight: 600;">$0.00</span>
            <span style="color: #666;">/night</span>
            <input type="hidden" name="accommodations[INDEX][rate_per_night]" class="rate-input" value="0">
            <input type="hidden" name="accommodations[INDEX][child_rate]" class="child-rate-input" value="">
            <input type="hidden" name="accommodations[INDEX][child_age_min]" class="child-age-min-input" value="">
            <input type="hidden" name="accommodations[INDEX][child_age_max]" class="child-age-max-input" value="">
            <input type="hidden" name="accommodations[INDEX][child_sharing]" class="child-sharing-input" value="">
        </div>
        
        <button type="button" onclick="removeItem(this)" class="btn-remove" style="color: #999;">
            <i data-lucide="x"></i>
        </button>
    </div>
</template>

<template id="extraTpl">
    <div class="extra-row" style="border-color: #E2E6E6;">
        <i data-lucide="sparkles" style="color: #1F6F78;"></i>
        <select name="extras[INDEX][extra_id]" class="form-select" style="border-color: #E2E6E6;" required>
            <option value="">Select extra</option>
            <?php foreach ($extras as $e): ?>
                <option value="<?= $e['id'] ?>" 
                        data-price="<?= $e['price'] ?>"
                        data-charge-basis="<?= $e['charge_basis'] ?>">
                    <?= htmlspecialchars($e['name']) ?> ($<?= number_format($e['price'], 2) ?> - <?= $e['charge_basis'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="extras[INDEX][quantity]" class="form-input" style="width: 70px; border-color: #E2E6E6;" value="1" min="1" required>
        <button type="button" onclick="removeItem(this)" style="background: none; border: none; color: #999; cursor: pointer;">
            <i data-lucide="x"></i>
        </button>
    </div>
</template>

<style>
.quote-builder {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px 16px;
    position: relative;
}

/* Header */
.builder-header {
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

.header-progress {
    display: flex;
    gap: 8px;
}

.progress-step {
    width: 32px;
    height: 32px;
    border-radius: 16px;
    background: #F6F8F8;
    border: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 500;
    color: #666;
}

.progress-step.active {
    background: #1F6F78;
    border-color: #1F6F78;
    color: white;
}

/* Tip Banner */
.tip-banner {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    border: 1px solid #E2E6E6;
    border-radius: 12px;
    margin-bottom: 24px;
    background: #F6F8F8;
}

.tip-banner i {
    width: 20px;
    height: 20px;
    color: #1F6F78;
    flex-shrink: 0;
}

.tip-mini {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 12px;
}

.tip-mini i {
    width: 16px;
    height: 16px;
    color: #1F6F78;
    flex-shrink: 0;
}

/* Form Cards */
.form-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 20px;
    margin-bottom: 20px;
    overflow: hidden;
}

.form-card-header {
    padding: 18px 20px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    gap: 16px;
}

.form-card-header .header-left {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
}

.form-card-header .header-right {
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
    flex-shrink: 0;
}

.header-icon i {
    width: 20px;
    height: 20px;
    color: white;
}

.section-count {
    background: #F6F8F8;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    color: #2B1F1A;
}

.form-card-body {
    padding: 20px;
}

/* Form Elements */
.form-group {
    margin-bottom: 16px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 16px;
    margin-bottom: 8px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 500;
    color: #2B1F1A;
    margin-bottom: 6px;
}

.form-label i {
    width: 16px;
    height: 16px;
    color: #1F6F78;
}

.form-input, .form-select {
    width: 100%;
    padding: 12px 14px;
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

.input-hint {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    color: #666;
    margin-top: 6px;
}

/* Toggle Section */
.toggle-section {
    padding: 16px;
    border-radius: 12px;
    background: #F6F8F8;
    margin: 20px 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.toggle-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}

.toggle-options {
    display: flex;
    gap: 12px;
}

.toggle-option {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 30px;
    font-size: 13px;
    cursor: pointer;
}

.toggle-option input[type="radio"] {
    margin: 0;
    accent-color: #1F6F78;
}

/* Children Section */
.children-section {
    margin-top: 16px;
    padding: 16px;
    border: 1px solid #E2E6E6;
    border-radius: 12px;
    background: white;
}

.ages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 10px;
    margin: 12px 0;
}

/* Itinerary */
.itinerary-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.day-block {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px;
    border: 1px solid #E2E6E6;
    border-left: 4px solid #1F6F78;
    border-radius: 12px;
    background: #F6F8F8;
    position: relative;
}

.day-number {
    min-width: 60px;
}

.day-number span {
    display: block;
    font-size: 11px;
    color: #1F6F78;
}

.day-number .d-label {
    font-size: 24px;
    font-weight: 700;
    color: #2B1F1A;
}

.day-content {
    flex: 1;
}

.crater-toggle-box {
    margin-top: 12px;
}

/* Items */
.items-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 16px;
}

.item-row {
    padding: 16px;
    border: 1px solid #E2E6E6;
    border-radius: 12px;
    background: white;
    position: relative;
}

.item-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
    font-size: 13px;
    font-weight: 500;
}

.item-header i {
    width: 18px;
    height: 18px;
}

.item-content {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.item-details {
    display: flex;
    gap: 16px;
    align-items: flex-end;
    flex-wrap: wrap;
}

.price-display {
    padding: 8px 0;
    font-size: 15px;
    font-weight: 500;
}

/* Accommodation Grid */
.accommodation-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px;
    margin-bottom: 12px;
}

.rate-info {
    padding: 8px 0;
    font-size: 14px;
}

/* Extra Row */
.extra-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border: 1px solid #E2E6E6;
    border-radius: 8px;
    background: #F6F8F8;
}

/* Buttons */
.btn-add {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: white;
    border: 1.5px solid #1F6F78;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    color: #1F6F78;
    cursor: pointer;
    transition: all 0.15s ease;
}

.btn-add:active {
    background: #E6F2F3;
    transform: scale(0.98);
}

.btn-add-outline {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: white;
    border: 1.5px solid #E2E6E6;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    color: #2B1F1A;
    cursor: pointer;
    transition: all 0.15s ease;
}

.btn-add-outline:active {
    background: #F6F8F8;
    transform: scale(0.98);
}

.btn-remove {
    position: absolute;
    top: 12px;
    right: 12px;
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
}

.btn-remove:hover {
    background: #F6F8F8;
}

.action-group {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
    margin-top: 24px;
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

.btn-primary {
    background: #1F6F78;
    color: white;
}

.btn-primary:active {
    background: #185B62;
    transform: scale(0.98);
}

.btn-secondary {
    background: white;
    border: 1.5px solid #E2E6E6;
    color: #2B1F1A;
}

.btn-secondary:active {
    background: #F6F8F8;
    transform: scale(0.98);
}

/* Summary Sidebar */
.summary-sidebar {
    position: fixed;
    right: 20px;
    top: 100px;
    width: 280px;
    display: none;
}

@media (min-width: 1400px) {
    .summary-sidebar {
        display: block;
    }
    
    .quote-builder {
        margin-right: 320px;
    }
}

.summary-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.summary-card h4 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #E2E6E6;
}

.empty-summary {
    text-align: center;
    padding: 24px 0;
}

.empty-summary i {
    width: 40px;
    height: 40px;
    color: #999;
    margin-bottom: 12px;
}

.recommendation-box {
    margin-top: 16px;
    padding: 16px;
    border-radius: 12px;
    background: #E6F2F3;
}

.recommendation-box h5 {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    margin: 0 0 8px;
}

.recommendation-box i {
    width: 16px;
    height: 16px;
}

/* Hidden */
.hidden {
    display: none !important;
}

/* Checkbox */
.checkbox-label {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-size: 14px;
}

.checkbox-label input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #1F6F78;
}

/* Responsive */
@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .builder-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .toggle-section {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .action-group {
        flex-direction: column;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
    
    .day-block {
        flex-direction: column;
    }
    
    .day-number {
        width: 100%;
    }
}
</style>

<script>
// Pass PHP data to JavaScript
const parkData = <?= json_encode($parks) ?>;
const accData = <?= json_encode($accommodations) ?>;
const extData = <?= json_encode($extras) ?>;
const vehicleData = <?= json_encode($vehicles) ?>;
const staffData = <?= json_encode($staff) ?>;

// Build accommodation rates lookup
const accommodationRates = {};
accData.forEach(acc => {
    if (acc.current_rates && Array.isArray(acc.current_rates)) {
        acc.current_rates.forEach(rate => {
            const key = `${acc.id}_${rate.season}_${rate.meal_plan}_${rate.room_type}`;
            accommodationRates[key] = {
                rate: parseFloat(rate.room_price_per_night) || 0,
                child_rate: rate.child_rate,
                child_age_min: rate.child_age_min,
                child_age_max: rate.child_age_max,
                child_sharing: rate.child_sharing_with_adults
            };
        });
    }
});

let vehicleCount = 0;
let staffCount = 0;
let accommodationIndex = 0;
let extraIndex = 0;

// Toggle section
function toggleSection(sectionId) {
    const section = document.getElementById(sectionId);
    const chevron = document.getElementById(sectionId + 'Chevron');
    
    if (section.style.display === 'none') {
        section.style.display = 'block';
        chevron.setAttribute('data-lucide', 'chevron-up');
    } else {
        section.style.display = 'none';
        chevron.setAttribute('data-lucide', 'chevron-down');
    }
    lucide.createIcons();
}

// Toggle children section
function toggleChildrenSection() {
    const hasChildren = document.querySelector('input[name="has_children"]:checked').value === 'yes';
    const section = document.getElementById('childrenSection');
    
    if (hasChildren) {
        section.style.display = 'block';
        document.getElementById('adults_count').value = Math.max(1, parseInt(document.getElementById('number_of_people').value) - parseInt(document.getElementById('children_count').value));
    } else {
        section.style.display = 'none';
        document.getElementById('children_count').value = 0;
        document.getElementById('childrenAgesSection').style.display = 'none';
        document.getElementById('adults_count').value = document.getElementById('number_of_people').value;
    }
    updateAccommodationRecommendations();
}

// Update people breakdown
function updatePeopleBreakdown() {
    const totalPeople = parseInt(document.getElementById('number_of_people').value) || 1;
    const hasChildren = document.querySelector('input[name="has_children"]:checked').value === 'yes';
    
    if (hasChildren) {
        const adults = parseInt(document.getElementById('adults_count').value) || 1;
        const children = parseInt(document.getElementById('children_count').value) || 0;
        
        if (adults + children > totalPeople) {
            document.getElementById('children_count').value = Math.max(0, totalPeople - adults);
        } else if (adults + children < totalPeople) {
            document.getElementById('adults_count').value = totalPeople - children;
        }
    } else {
        document.getElementById('adults_count').value = totalPeople;
        document.getElementById('children_count').value = 0;
    }
    
    updateChildrenAges();
    calculateRequiredVehicles();
    updateAccommodationRecommendations();
    updateSummaryPreview();
}

// Sync total people
function syncTotalPeople() {
    const adults = parseInt(document.getElementById('adults_count').value) || 1;
    const children = parseInt(document.getElementById('children_count').value) || 0;
    const total = adults + children;
    
    document.getElementById('number_of_people').value = total;
    updateChildrenAges();
    calculateRequiredVehicles();
    updateSummaryPreview();
    updateAccommodationRecommendations();
}

// Update children ages
function updateChildrenAges() {
    const childrenCount = parseInt(document.getElementById('children_count').value) || 0;
    const section = document.getElementById('childrenAgesSection');
    const container = document.getElementById('childrenAgesContainer');
    
    if (childrenCount > 0) {
        section.style.display = 'block';
        
        let html = '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 10px;">';
        for (let i = 0; i < childrenCount; i++) {
            html += `
                <div>
                    <label style="font-size: 11px; display: block; margin-bottom: 4px; color: #666;">Child ${i+1}</label>
                    <select name="children_ages[]" class="form-select child-age-select" style="font-size: 13px;" onchange="updateAccommodationRecommendations()" required>
                        <option value="">Age</option>
            `;
            
            for (let age = 0; age <= 17; age++) {
                html += `<option value="${age}">${age} years</option>`;
            }
            
            html += `
                    </select>
                </div>
            `;
        }
        html += '</div>';
        
        container.innerHTML = html;
    } else {
        section.style.display = 'none';
        container.innerHTML = '';
    }
}

// Generate itinerary
function generateItinerary() {
    const container = document.getElementById('itineraryContainer');
    const activityDays = parseInt(document.getElementById('num_days').value) || 1;
    
    container.innerHTML = '';
    
    for(let i = 0; i < activityDays; i++) {
        const tpl = document.getElementById('dayTpl').content.cloneNode(true);
        
        const dayLabel = tpl.querySelector('.d-label');
        if (dayLabel) dayLabel.textContent = i + 1;
        
        const dayNumberInput = tpl.querySelector('.day-number-input');
        if (dayNumberInput) {
            dayNumberInput.value = i + 1;
            dayNumberInput.name = `days[${i}][day_number]`;
        }
        
        tpl.querySelectorAll('[name]').forEach(el => {
            if (el.name) {
                el.name = el.name.replace('[0]', `[${i}]`);
            }
        });
        
        const chk = tpl.querySelector('.cr-check');
        if (chk) {
            chk.id = `cr_${i}`;
            chk.name = `days[${i}][include_crater]`;
        }
        
        container.appendChild(tpl);
    }
    
    updateSummaryPreview();
}

// Check crater
function checkCrater(sel) {
    const isCrater = sel.options[sel.selectedIndex]?.dataset.crater === '1';
    const toggleBox = sel.closest('.day-block')?.querySelector('.crater-toggle-box');
    if (toggleBox) {
        if (isCrater) toggleBox.classList.remove('hidden');
        else toggleBox.classList.add('hidden');
    }
}

// Remove day
function removeDay(btn) {
    btn.closest('.day-block').remove();
}

// Add vehicle
function addVehicle() {
    const container = document.getElementById('vehiclesList');
    const tpl = document.getElementById('vehicleTpl').content.cloneNode(true);
    
    tpl.querySelectorAll('[name*="[INDEX]"]').forEach(el => {
        el.name = el.name.replace('INDEX', vehicleCount);
    });
    
    container.appendChild(tpl);
    vehicleCount++;
    document.getElementById('vehicleCount').textContent = vehicleCount;
    updateVehicleTotal();
    lucide.createIcons();
}

// Update vehicle price
function updateVehiclePrice(select) {
    const row = select.closest('.item-row');
    const priceDisplay = row.querySelector('.vehicle-price-display');
    const priceInput = row.querySelector('.vehicle-price-input');
    const selected = select.options[select.selectedIndex];
    
    if (selected && selected.value) {
        const price = selected.dataset.price || 0;
        priceDisplay.textContent = parseFloat(price).toFixed(2);
        priceInput.value = price;
    } else {
        priceDisplay.textContent = '0.00';
        priceInput.value = 0;
    }
    
    updateVehicleTotal();
    calculateRequiredVehicles();
}

// Update vehicle total
function updateVehicleTotal() {
    const rows = document.querySelectorAll('.item-row');
    let totalPerDay = 0;
    
    rows.forEach(row => {
        if (row.querySelector('.vehicle-select')) {
            const select = row.querySelector('.vehicle-select');
            const quantity = row.querySelector('.vehicle-quantity')?.value || 1;
            
            if (select && select.selectedIndex > 0) {
                const price = parseFloat(select.options[select.selectedIndex].dataset.price || 0);
                totalPerDay += price * parseInt(quantity);
            }
        }
    });
    
    const tripDays = parseInt(document.getElementById('total_trip_days').value) || 1;
    
    updateSummaryPreview();
}

// Calculate required vehicles
function calculateRequiredVehicles() {
    const people = parseInt(document.getElementById('number_of_people').value) || 1;
    let totalCapacity = 0;
    let vehiclesNeeded = 0;
    
    const vehicleRows = document.querySelectorAll('.vehicle-select');
    vehicleRows.forEach(select => {
        const row = select.closest('.item-row');
        const quantity = parseInt(row.querySelector('.vehicle-quantity')?.value) || 1;
        
        if (select && select.selectedIndex > 0) {
            const capacity = parseInt(select.options[select.selectedIndex].dataset.capacity || 0);
            totalCapacity += capacity * quantity;
            vehiclesNeeded += quantity;
        }
    });
    
    document.getElementById('number_of_vehicles').value = vehiclesNeeded;
    
    // Show warning if capacity insufficient
    const vehiclesList = document.getElementById('vehiclesList');
    let warning = document.getElementById('capacityWarning');
    
    if (vehiclesNeeded > 0 && totalCapacity < people) {
        if (!warning) {
            warning = document.createElement('div');
            warning.id = 'capacityWarning';
            warning.className = 'tip-mini';
            warning.style.background = '#FBE9E9';
            warning.style.color = '#B33E3E';
            vehiclesList.parentNode.insertBefore(warning, vehiclesList.nextSibling);
        }
        warning.innerHTML = '<i data-lucide="alert-triangle" style="color: #B33E3E;"></i> Warning: Total vehicle capacity (' + totalCapacity + ' pax) is less than number of people (' + people + ' pax). Please add more vehicles.';
        lucide.createIcons();
    } else if (warning) {
        warning.remove();
    }
}

// Add staff
function addStaff() {
    const container = document.getElementById('staffList');
    const tpl = document.getElementById('staffTpl').content.cloneNode(true);
    
    tpl.querySelectorAll('[name*="[INDEX]"]').forEach(el => {
        el.name = el.name.replace('INDEX', staffCount);
    });
    
    container.appendChild(tpl);
    staffCount++;
    document.getElementById('staffCount').textContent = staffCount;
    updateStaffTotal();
    lucide.createIcons();
}

// Update staff price
function updateStaffPrice(select) {
    const row = select.closest('.item-row');
    const priceDisplay = row.querySelector('.staff-price-display');
    const priceInput = row.querySelector('.staff-price-input');
    const selected = select.options[select.selectedIndex];
    
    if (selected && selected.value) {
        const price = selected.dataset.price || 0;
        priceDisplay.textContent = parseFloat(price).toFixed(2);
        priceInput.value = price;
    } else {
        priceDisplay.textContent = '0.00';
        priceInput.value = 0;
    }
    
    updateStaffTotal();
}

// Update staff total
function updateStaffTotal() {
    const rows = document.querySelectorAll('.item-row');
    let totalPerDay = 0;
    
    rows.forEach(row => {
        if (row.querySelector('.staff-select')) {
            const select = row.querySelector('.staff-select');
            const quantity = row.querySelector('.staff-quantity')?.value || 1;
            
            if (select && select.selectedIndex > 0) {
                const price = parseFloat(select.options[select.selectedIndex].dataset.price || 0);
                totalPerDay += price * parseInt(quantity);
            }
        }
    });
    
    updateSummaryPreview();
}

// Add accommodation
function addAccommodation() {
    const container = document.getElementById('accommodationsList');
    const tpl = document.getElementById('accommodationTpl').content.cloneNode(true);
    
    tpl.querySelectorAll('[name*="[INDEX]"]').forEach(el => {
        el.name = el.name.replace('INDEX', accommodationIndex);
    });
    
    container.appendChild(tpl);
    accommodationIndex++;
    document.getElementById('accommodationCount').textContent = accommodationIndex;
    
    const newRow = container.lastElementChild;
    const accommodationSelect = newRow.querySelector('.accommodation-select');
    if (accommodationSelect.options.length > 1) {
        accommodationSelect.selectedIndex = 1;
        updateAccommodationRates(accommodationSelect);
    }
    lucide.createIcons();
}

// Update accommodation rates
function updateAccommodationRates(element) {
    const row = element.closest('.accommodation-row');
    const accommodationId = row.querySelector('.accommodation-select').value;
    const season = row.querySelector('.season-select').value;
    
    if (accommodationId && season) {
        updateRoomTypeOptions(row, accommodationId, season);
    }
}

// Update room rate
function updateRoomRate(select) {
    const row = select.closest('.accommodation-row');
    const accommodationId = row.querySelector('.accommodation-select').value;
    const season = row.querySelector('.season-select').value;
    const mealPlan = row.querySelector('.mealplan-select').value;
    const roomType = select.value;
    
    if (accommodationId && season && mealPlan && roomType) {
        const key = `${accommodationId}_${season}_${mealPlan}_${roomType}`;
        const rateData = accommodationRates[key];
        
        if (rateData) {
            row.querySelector('.rate-display').textContent = '$' + parseFloat(rateData.rate).toFixed(2);
            row.querySelector('.rate-input').value = rateData.rate;
            row.querySelector('.child-rate-input').value = rateData.child_rate || '';
            row.querySelector('.child-age-min-input').value = rateData.child_age_min || '';
            row.querySelector('.child-age-max-input').value = rateData.child_age_max || '';
            row.querySelector('.child-sharing-input').value = rateData.child_sharing || 'yes';
        } else {
            row.querySelector('.rate-display').textContent = '$0.00';
        }
    }
}

// Get recommended room types
function getRecommendedRoomTypes(adults, children, childrenAges = []) {
    const totalPax = adults + children;
    const canShare = childrenAges.length === 0 || childrenAges.every(age => parseInt(age) <= 12);
    
    if (adults === 1 && children === 0) {
        return [{ type: 'single', label: 'Single Room', description: 'Perfect for solo traveler' }];
    } else if (adults % 2 === 0 && adults > 0 && children === 0) {
        const rooms = adults / 2;
        return [{ type: 'double', label: 'Double Room', description: `${rooms} room(s) needed` }];
    } else if (adults === 1 && children >= 1) {
        return [{ type: 'double', label: 'Double Room', description: canShare ? 'Adult + children sharing' : 'Children need own beds' }];
    } else if (adults > 1 && children >= 1) {
        return [{ type: 'double', label: 'Double Room', description: canShare ? 'Children sharing with adults' : 'Children need own beds' }];
    }
    return [{ type: 'double', label: 'Double Room', description: 'Standard option' }];
}

// Update room type options
function updateRoomTypeOptions(accommodationRow, accommodationId, season) {
    const adults = parseInt(document.getElementById('adults_count')?.value) || 1;
    const children = parseInt(document.getElementById('children_count')?.value) || 0;
    
    const childrenAges = [];
    document.querySelectorAll('select[name="children_ages[]"]').forEach(select => {
        if (select.value) childrenAges.push(parseInt(select.value));
    });
    
    const recommendations = getRecommendedRoomTypes(adults, children, childrenAges);
    
    const roomTypeSelect = accommodationRow.querySelector('.room-type-select');
    const recommendationBadge = accommodationRow.querySelector('.recommendation-badge');
    
    roomTypeSelect.innerHTML = '<option value="">Select room type</option>';
    
    recommendations.forEach(rec => {
        const option = document.createElement('option');
        option.value = rec.type;
        option.textContent = rec.label;
        roomTypeSelect.appendChild(option);
    });
    
    // Show recommendation badge
    if (recommendations.length > 0) {
        recommendationBadge.style.display = 'inline-block';
        accommodationRow.dataset.recommended = 'true';
    }
    
    if (roomTypeSelect.options.length > 1) {
        roomTypeSelect.selectedIndex = 1;
        updateRoomRate(roomTypeSelect);
    }
    
    updateRecommendationSummary(adults, children, childrenAges);
}

// Update recommendation summary
function updateRecommendationSummary(adults, children, childrenAges) {
    const summaryDiv = document.getElementById('roomRecommendationSummary');
    const recommendationText = document.getElementById('recommendationText');
    
    if (adults > 0 || children > 0) {
        const recommendations = getRecommendedRoomTypes(adults, children, childrenAges);
        const topRec = recommendations[0];
        
        let text = `<strong>Your group:</strong> ${adults} adult(s), ${children} child(ren)<br>`;
        text += `<strong>Recommended:</strong> ${topRec.label}<br>`;
        text += `<small style="color: #666;">${topRec.description}</small>`;
        
        recommendationText.innerHTML = text;
        summaryDiv.style.display = 'block';
    } else {
        summaryDiv.style.display = 'none';
    }
}

// Update all accommodation rates
function updateAllAccommodationRates() {
    document.querySelectorAll('.accommodation-row').forEach(row => {
        const accommodationId = row.querySelector('.accommodation-select')?.value;
        const season = row.querySelector('.season-select')?.value;
        if (accommodationId && season) {
            updateRoomTypeOptions(row, accommodationId, season);
        }
    });
}

// Update accommodation recommendations
function updateAccommodationRecommendations() {
    document.querySelectorAll('.accommodation-row').forEach(row => {
        const accommodationId = row.querySelector('.accommodation-select')?.value;
        const season = row.querySelector('.season-select')?.value;
        if (accommodationId && season) {
            updateRoomTypeOptions(row, accommodationId, season);
        }
    });
}

// Add extra
function addExtra() {
    const container = document.getElementById('extrasList');
    const tpl = document.getElementById('extraTpl').content.cloneNode(true);
    
    tpl.querySelectorAll('[name*="[INDEX]"]').forEach(el => {
        el.name = el.name.replace('INDEX', extraIndex);
    });
    
    container.appendChild(tpl);
    extraIndex++;
    lucide.createIcons();
}

// Remove item
function removeItem(btn) {
    btn.closest('.item-row, .extra-row').remove();
    lucide.createIcons();
}

// Update summary preview
function updateSummaryPreview() {
    const tripDays = document.getElementById('total_trip_days')?.value || 1;
    const vehicles = document.querySelector('input[name="number_of_vehicles"]')?.value || 1;
    const people = document.querySelector('input[name="number_of_people"]')?.value || 1;
    const activityDays = document.getElementById('num_days')?.value || 1;
    
    const preview = document.getElementById('summaryPreview');
    preview.innerHTML = `
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <i data-lucide="calendar" style="color: #1F6F78; width: 18px;"></i>
                <div>
                    <div style="font-size: 11px; color: #666;">Trip</div>
                    <div style="font-size: 15px; font-weight: 600; color: #2B1F1A;">${tripDays} days</div>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 12px;">
                <i data-lucide="users" style="color: #1F6F78; width: 18px;"></i>
                <div>
                    <div style="font-size: 11px; color: #666;">Travelers</div>
                    <div style="font-size: 15px; font-weight: 600; color: #2B1F1A;">${people} pax</div>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 12px;">
                <i data-lucide="truck" style="color: #1F6F78; width: 18px;"></i>
                <div>
                    <div style="font-size: 11px; color: #666;">Vehicles</div>
                    <div style="font-size: 15px; font-weight: 600; color: #2B1F1A;">${vehicles}</div>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 12px;">
                <i data-lucide="activity" style="color: #1F6F78; width: 18px;"></i>
                <div>
                    <div style="font-size: 11px; color: #666;">Activity Days</div>
                    <div style="font-size: 15px; font-weight: 600; color: #2B1F1A;">${activityDays}</div>
                </div>
            </div>
        </div>
    `;
    lucide.createIcons();
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    generateItinerary();
    updateSummaryPreview();
    updatePeopleBreakdown();
    lucide.createIcons();
    
    setTimeout(() => {
        updateAccommodationRecommendations();
    }, 500);
    
    document.getElementById('total_trip_days').addEventListener('change', function() {
        const tripDays = parseInt(this.value) || 1;
        const nightsInput = document.querySelector('input[name="number_of_nights"]');
        if (nightsInput && !nightsInput.value) {
            nightsInput.value = tripDays - 1;
        }
        updateVehicleTotal();
        updateStaffTotal();
        updateSummaryPreview();
    });
    
    document.getElementById('number_of_people').addEventListener('change', function() {
        updateSummaryPreview();
        calculateRequiredVehicles();
    });
    
    document.getElementById('num_days').addEventListener('change', updateSummaryPreview);
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>