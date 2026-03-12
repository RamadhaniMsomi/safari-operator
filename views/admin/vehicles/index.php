<?php
$pageTitle = 'Vehicles';
require __DIR__ . '/../../layouts/header.php';

$vehicles = $vehicles ?? [];
$regions = $regions ?? [];
$seasons = $seasons ?? [];
?>

<div class="vehicles-container">
    <!-- Header Section -->
    <div class="vehicles-header">
        <div class="header-left">
            <a href="index.php?action=dashboard" class="back-button" style="border-color: #E2E6E6;">
                <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
            </a>
            <div>
                <p class="text-muted" style="color: #666;">Manage fleet and rates</p>
            </div>
        </div>
        
        <button class="btn-primary" onclick="toggleModal('addVehicleModal')" style="background:var(--primary);">
            <i data-lucide="plus" style="color: white;"></i>
            <span>Add Vehicle</span>
        </button>
    </div>


    <!-- Search -->
    <div class="search-wrapper">
        <i data-lucide="search" class="search-icon" style="color: #2B1F1A;"></i>
        <input type="text" 
               id="searchVehicles" 
               placeholder="Search vehicles..." 
               class="search-input"
               style="border-color: #E2E6E6;">
    </div>

    <!-- Filter Chips -->
    <div class="filter-row">
        <button class="filter-pill active" data-filter="all" onclick="setFilter('all')">All</button>
        <?php foreach ($regions as $region): ?>
        <button class="filter-pill" data-filter="<?php echo $region['region']; ?>" onclick="setFilter('<?php echo $region['region']; ?>')">
            <?php echo htmlspecialchars($region['region']); ?>
        </button>
        <?php endforeach; ?>
    </div>

    <!-- Vehicles List -->
    <div id="vehiclesList" class="vehicles-list">
        <?php if (empty($vehicles)): ?>
        <!-- Empty State -->
        <div class="empty-state" style="border-color: #E2E6E6;">
            <div class="empty-icon" style="background: #F6F8F8;">
                <i data-lucide="truck" style="color: #1F6F78;"></i>
            </div>
            <h3 style="color: #2B1F1A;">No vehicles yet</h3>
            <p class="empty-text" style="color: #666;">Add your first vehicle to get started</p>
            <button class="btn-primary" onclick="toggleModal('addVehicleModal')" style="background: #1F6F78;">
                <i data-lucide="plus" style="color: white;"></i>
                Add Vehicle
            </button>
            
            <div class="examples-row">
                <span class="example-tag" style="border-color: #E2E6E6; color: #2B1F1A;">Toyota Land Cruiser</span>
                <span class="example-tag" style="border-color: #E2E6E6; color: #2B1F1A;">Safari Van</span>
                <span class="example-tag" style="border-color: #E2E6E6; color: #2B1F1A;">4x4 Jeep</span>
            </div>
        </div>
        <?php else: ?>
            <?php foreach ($vehicles as $vehicle): ?>
            <div class="vehicle-card" 
                 data-id="<?php echo $vehicle['id']; ?>"
                 data-region="<?php echo $vehicle['region']; ?>"
                 data-name="<?php echo strtolower($vehicle['name']); ?>"
                 style="border-color: #E2E6E6;">
                
                <div class="card-header" style="border-bottom-color: #E2E6E6;">
                    <div class="vehicle-icon" style="background: #E6F2F3;">
                        <i data-lucide="truck" style="color: #1F6F78;"></i>
                    </div>
                    
                    <div class="vehicle-info">
                        <h3 style="color: #2B1F1A;"><?php echo htmlspecialchars($vehicle['name']); ?></h3>
                        <div class="vehicle-tags">
                            <span class="tag" style="background: #E6F2F3; color: #1F6F78;">
                                <i data-lucide="map-pin" style="width: 12px;"></i>
                                <?php echo htmlspecialchars($vehicle['region']); ?>
                            </span>
                            <span class="tag" style="background: <?php 
                                echo $vehicle['season'] === 'high' ? '#F5F1E8' : ($vehicle['season'] === 'peak' ? '#FBE9E9' : '#E6F2F3'); 
                            ?>; color: <?php 
                                echo $vehicle['season'] === 'high' ? '#C6A969' : ($vehicle['season'] === 'peak' ? '#B33E3E' : '#1F6F78'); 
                            ?>;">
                                <i data-lucide="sun" style="width: 12px;"></i>
                                <?php echo ucfirst($vehicle['season']); ?> season
                            </span>
                            <?php if (!empty($vehicle['capacity'])): ?>
                            <span class="tag" style="background: #F6F8F8; color: #2B1F1A;">
                                <i data-lucide="users" style="width: 12px;"></i>
                                <?php echo $vehicle['capacity']; ?> seats
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card-actions">
                        <button class="action-btn" onclick="editVehicle(<?php echo $vehicle['id']; ?>)" style="border-color: #E2E6E6;">
                            <i data-lucide="edit-2" style="color: #1F6F78;"></i>
                        </button>
                        <button class="action-btn delete" onclick="deleteVehicle(<?php echo $vehicle['id']; ?>)" style="border-color: #E2E6E6;">
                            <i data-lucide="trash-2" style="color: #B33E3E;"></i>
                        </button>
                    </div>
                </div>

                <!-- Rates -->
                <div class="rates-preview">
                    <div class="rate-item">
                        <span class="rate-label" style="color: #666;">Per Day</span>
                        <span class="rate-value" style="color: #1F6F78;">
                            $<?php echo number_format($vehicle['rate_per_day'] ?? 0, 0); ?>
                        </span>
                    </div>
                    <div class="rate-item">
                        <span class="rate-label" style="color: #666;">Day Trip</span>
                        <span class="rate-value" style="color: #1F6F78;">
                            $<?php echo number_format($vehicle['rate_per_day_trip'] ?? 0, 0); ?>
                        </span>
                    </div>
                    <div class="rate-item">
                        <span class="rate-label" style="color: #666;">Transfer</span>
                        <span class="rate-value" style="color: #1F6F78;">
                            $<?php echo number_format($vehicle['rate_per_transfer'] ?? 0, 0); ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Add Vehicle Modal -->
<div id="addVehicleModal" class="modal">
    <div class="modal-content" style="background: white;">
        <div class="modal-header" style="border-bottom-color: #E2E6E6;">
            <h2 style="color: #2B1F1A;">
                <i data-lucide="truck" style="color:var(--primary)"></i>
                Add Vehicle
            </h2>
            <button class="modal-close" onclick="toggleModal('addVehicleModal')" style="border-color: #E2E6E6;">
                <i data-lucide="x" style="color: #2B1F1A;"></i>
            </button>
        </div>
        
        <form id="addVehicleForm" onsubmit="return saveVehicle(event)" class="modal-form">
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Vehicle Name <span class="required" style="color: #B33E3E;">*</span></label>
                <input type="text" name="name" placeholder="e.g., Toyota Land Cruiser" required class="form-input" style="border-color: #E2E6E6;">
            </div>
            
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Region <span class="required" style="color: #B33E3E;">*</span></label>
                <select name="region" required class="form-select" style="border-color: #E2E6E6;">
                    <option value="">Select Region</option>
                    <?php foreach ($regions as $region): ?>
                    <option value="<?php echo htmlspecialchars($region['region']); ?>">
                        <?php echo htmlspecialchars($region['region']); ?>
                    </option>
                    <?php endforeach; ?>
                    <option value="Northern Circuit">Northern Circuit</option>
                    <option value="Southern Circuit">Southern Circuit</option>
                    <option value="Serengeti">Serengeti</option>
                    <option value="Ngorongoro">Ngorongoro</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Season <span class="required" style="color: #B33E3E;">*</span></label>
                <select name="season" required class="form-select" style="border-color: #E2E6E6;">
                    <option value="low">Low Season</option>
                    <option value="high">High Season</option>
                    <option value="peak">Peak Season</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Capacity (seats)</label>
                <input type="number" name="capacity" min="1" placeholder="e.g., 7" class="form-input" style="border-color: #E2E6E6;">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Rate Per Day ($)</label>
                    <input type="number" name="rate_per_day" step="0.01" min="0" placeholder="0.00" class="form-input" style="border-color: #E2E6E6;">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Rate Per Day Trip ($)</label>
                    <input type="number" name="rate_per_day_trip" step="0.01" min="0" placeholder="0.00" class="form-input" style="border-color: #E2E6E6;">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Rate Per Transfer ($)</label>
                <input type="number" name="rate_per_transfer" step="0.01" min="0" placeholder="0.00" class="form-input" style="border-color: #E2E6E6;">
            </div>
            
            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="toggleModal('addVehicleModal')" style="border-color: #E2E6E6; color: #2B1F1A;">Cancel</button>
                <button type="submit" class="btn-primary" style="background: #1F6F78; color: white;">Save Vehicle</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Vehicle Modal -->
<div id="editVehicleModal" class="modal">
    <div class="modal-content" style="background: white;">
        <div class="modal-header" style="border-bottom-color: #E2E6E6;">
            <h2 style="color: #2B1F1A;">
                <i data-lucide="edit-2" style="color:var(--primary);"></i>
                Edit Vehicle
            </h2>
            <button class="modal-close" onclick="toggleModal('editVehicleModal')" style="border-color: #E2E6E6;">
                <i data-lucide="x" style="color: #2B1F1A;"></i>
            </button>
        </div>
        
        <form id="editVehicleForm" onsubmit="return updateVehicle(event)" class="modal-form">
            <input type="hidden" id="editVehicleId" name="vehicle_id">
            
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Vehicle Name <span class="required" style="color: #B33E3E;">*</span></label>
                <input type="text" id="editVehicleName" name="name" required class="form-input" style="border-color: #E2E6E6;">
            </div>
            
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Region <span class="required" style="color: #B33E3E;">*</span></label>
                <select id="editVehicleRegion" name="region" required class="form-select" style="border-color: #E2E6E6;">
                    <option value="">Select Region</option>
                    <?php foreach ($regions as $region): ?>
                    <option value="<?php echo htmlspecialchars($region['region']); ?>">
                        <?php echo htmlspecialchars($region['region']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Season <span class="required" style="color: #B33E3E;">*</span></label>
                <select id="editVehicleSeason" name="season" required class="form-select" style="border-color: #E2E6E6;">
                    <option value="low">Low Season</option>
                    <option value="high">High Season</option>
                    <option value="peak">Peak Season</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Capacity (seats)</label>
                <input type="number" id="editVehicleCapacity" name="capacity" min="1" class="form-input" style="border-color: #E2E6E6;">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Rate Per Day ($)</label>
                    <input type="number" id="editVehicleRateDay" name="rate_per_day" step="0.01" min="0" class="form-input" style="border-color: #E2E6E6;">
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Rate Per Day Trip ($)</label>
                    <input type="number" id="editVehicleRateDayTrip" name="rate_per_day_trip" step="0.01" min="0" class="form-input" style="border-color: #E2E6E6;">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Rate Per Transfer ($)</label>
                <input type="number" id="editVehicleRateTransfer" name="rate_per_transfer" step="0.01" min="0" class="form-input" style="border-color: #E2E6E6;">
            </div>
            
            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="toggleModal('editVehicleModal')" style="border-color: #E2E6E6; color: #2B1F1A;">Cancel</button>
                <button type="submit" class="btn-primary" style="background: #1F6F78; color: white;">Update Vehicle</button>
            </div>
        </form>
    </div>
</div>

<style>
/* Container */
.vehicles-container {
    max-width: 720px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* Header */
.vehicles-header {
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
    gap: 16px;
}

.back-button {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    border: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}

.back-button:active {
    background: #E6F2F3;
}

.back-button i {
    width: 18px;
    height: 18px;
    color: #2B1F1A;
}

.vehicles-header h1 {
    font-size: 28px;
    font-weight: 600;
    margin: 0 0 4px;
    color: #2B1F1A;
}

.text-muted {
    color: #666;
    font-size: 14px;
    margin: 0;
}

/* Stats Row */
.stats-row {
    display: flex;
    justify-content: space-around;
    padding: 16px;
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    margin-bottom: 24px;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 20px;
    font-weight: 600;
    color: #1F6F78;
    line-height: 1.2;
}

.stat-label {
    font-size: 11px;
    color: #666;
    text-transform: uppercase;
}

/* Search */
.search-wrapper {
    position: relative;
    margin-bottom: 16px;
}

.search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: #2B1F1A;
}

.search-input {
    width: 100%;
    padding: 14px 16px 14px 48px;
    border: 1.5px solid #E2E6E6;
    border-radius: 40px;
    font-size: 15px;
    transition: all 0.15s ease;
    color: #2B1F1A;
}

.search-input:focus {
    outline: none;
    border-color: #1F6F78;
    box-shadow: 0 0 0 3px rgba(31, 111, 120, 0.1);
}

.search-input::placeholder {
    color: #999;
}

/* Filter Row */
.filter-row {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 8px;
    margin-bottom: 20px;
    -webkit-overflow-scrolling: touch;
}

.filter-pill {
    padding: 8px 16px;
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 30px;
    font-size: 13px;
    color: #2B1F1A;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.15s ease;
}

.filter-pill.active {
    background: #1F6F78;
    border-color: #1F6F78;
    color: white;
}

.filter-pill:active {
    transform: scale(0.95);
}

/* Vehicles List */
.vehicles-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.vehicle-card {
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.15s ease;
}

.vehicle-card:active {
    border-color: #1F6F78;
}

.card-header {
    padding: 16px;
    display: flex;
    gap: 12px;
    border-bottom: 1px solid #E2E6E6;
}

.vehicle-icon {
    width: 48px;
    height: 48px;
    background: #E6F2F3;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.vehicle-icon i {
    width: 24px;
    height: 24px;
    color: #1F6F78;
}

.vehicle-info {
    flex: 1;
    min-width: 0;
}

.vehicle-info h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 8px;
    color: #2B1F1A;
}

.vehicle-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
}

.tag i {
    width: 12px;
    height: 12px;
}

.card-actions {
    display: flex;
    gap: 4px;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #E2E6E6;
    background: #FFFFFF;
    cursor: pointer;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.action-btn:active {
    background: #E6F2F3;
}

.action-btn i {
    width: 16px;
    height: 16px;
}

.action-btn.delete i {
    color: #B33E3E;
}

/* Rates Preview */
.rates-preview {
    padding: 12px 16px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    background: #F6F8F8;
}

.rate-item {
    text-align: center;
}

.rate-label {
    display: block;
    font-size: 11px;
    color: #666;
    margin-bottom: 2px;
}

.rate-value {
    display: block;
    font-size: 16px;
    font-weight: 600;
    color: #1F6F78;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 48px 24px;
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 24px;
}

.empty-icon {
    width: 64px;
    height: 64px;
    background: #F6F8F8;
    border-radius: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.empty-icon i {
    width: 32px;
    height: 32px;
    color: #1F6F78;
}

.empty-state h3 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 8px;
    color: #2B1F1A;
}

.empty-text {
    color: #666;
    font-size: 14px;
    margin-bottom: 24px;
}

.examples-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: center;
    margin-top: 24px;
}

.example-tag {
    padding: 6px 12px;
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 30px;
    font-size: 12px;
    color: #2B1F1A;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal.show {
    display: flex;
    animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    background: #FFFFFF;
    border-radius: 24px;
    width: 100%;
    max-width: 480px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.modal-header h2 {
    font-size: 18px;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #2B1F1A;
}

.modal-header i {
    width: 20px;
    height: 20px;
    color: #1F6F78;
}

.modal-close {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #E2E6E6;
    background: #FFFFFF;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}

.modal-close:active {
    background: #E6F2F3;
}

.modal-close i {
    color: #2B1F1A;
}

.modal-form {
    padding: 24px;
}

.modal-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 24px;
}

/* Form Elements */
.form-group {
    margin-bottom: 16px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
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

.form-input, .form-select {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid #E2E6E6;
    border-radius: 12px;
    font-size: 14px;
    transition: all 0.15s ease;
    color: #2B1F1A;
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

/* Buttons */
.btn-primary {
    padding: 12px 24px;
    background: #1F6F78;
    color: white;
    border: none;
    border-radius: 40px;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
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

.btn-secondary {
    padding: 12px 24px;
    background: #FFFFFF;
    border: 1.5px solid #E2E6E6;
    border-radius: 40px;
    font-size: 14px;
    font-weight: 500;
    color: #2B1F1A;
    cursor: pointer;
    transition: all 0.15s ease;
}

.btn-secondary:active {
    background: #F6F8F8;
    transform: scale(0.98);
}

/* Responsive */
@media (max-width: 640px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .vehicles-header {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<script>
let currentFilter = 'all';

// Filter chips
function setFilter(filter) {
    currentFilter = filter;
    
    document.querySelectorAll('.filter-pill').forEach(chip => {
        chip.classList.remove('active');
        chip.style.background = '#FFFFFF';
        chip.style.color = '#2B1F1A';
        chip.style.borderColor = '#E2E6E6';
        
        if (chip.dataset.filter === filter) {
            chip.classList.add('active');
            chip.style.background = '#1F6F78';
            chip.style.color = 'white';
            chip.style.borderColor = '#1F6F78';
        }
    });
    
    filterVehicles();
}

// Search and filter
function filterVehicles() {
    const searchTerm = document.getElementById('searchVehicles')?.value.toLowerCase() || '';
    const cards = document.querySelectorAll('.vehicle-card');
    
    cards.forEach(card => {
        let show = true;
        
        // Filter by region
        if (currentFilter !== 'all' && card.dataset.region !== currentFilter) {
            show = false;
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
    const searchInput = document.getElementById('searchVehicles');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(filterVehicles, 300);
        });
    }
    
    // Set active filter
    const allChip = document.querySelector('.filter-pill[data-filter="all"]');
    if (allChip) {
        allChip.style.background = '#1F6F78';
        allChip.style.color = 'white';
        allChip.style.borderColor = '#1F6F78';
    }
    
    lucide.createIcons();
});

// Modal toggle
function toggleModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.toggle('show');
        document.body.style.overflow = modal.classList.contains('show') ? 'hidden' : '';
    }
}

// Save vehicle
async function saveVehicle(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalContent = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i data-lucide="loader-2" class="spin"></i> Saving...';
    submitBtn.disabled = true;
    lucide.createIcons();
    
    try {
        const response = await fetch('index.php?action=create_vehicle', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            toggleModal('addVehicleModal');
            form.reset();
            showNotification('success', 'Vehicle added successfully');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showNotification('error', data.message || 'Failed to add vehicle');
            submitBtn.innerHTML = originalContent;
            submitBtn.disabled = false;
            lucide.createIcons();
        }
    } catch (error) {
        showNotification('error', 'Failed to add vehicle');
        submitBtn.innerHTML = originalContent;
        submitBtn.disabled = false;
        lucide.createIcons();
    }
}

// Edit vehicle
async function editVehicle(id) {
    try {
        const response = await fetch(`index.php?action=edit_vehicle&id=${id}`);
        const result = await response.json();

        if (!result.success) {
            showNotification('error', result.message);
            return;
        }

        const vehicle = result.data;
        
        document.getElementById('editVehicleId').value = vehicle.id;
        document.getElementById('editVehicleName').value = vehicle.name;
        document.getElementById('editVehicleRegion').value = vehicle.region;
        document.getElementById('editVehicleSeason').value = vehicle.season;
        document.getElementById('editVehicleCapacity').value = vehicle.capacity || '';
        document.getElementById('editVehicleRateDay').value = vehicle.rate_per_day || '';
        document.getElementById('editVehicleRateDayTrip').value = vehicle.rate_per_day_trip || '';
        document.getElementById('editVehicleRateTransfer').value = vehicle.rate_per_transfer || '';
        
        toggleModal('editVehicleModal');
    } catch (error) {
        showNotification('error', 'Failed to load vehicle');
    }
}

// Update vehicle
async function updateVehicle(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const id = document.getElementById('editVehicleId').value;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalContent = submitBtn.innerHTML;

    submitBtn.innerHTML = '<i data-lucide="loader-2" class="spin"></i> Updating...';
    submitBtn.disabled = true;
    lucide.createIcons();

    try {
        const response = await fetch(`index.php?action=update_vehicle&id=${id}`, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            toggleModal('editVehicleModal');
            showNotification('success', result.message || 'Vehicle updated successfully');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showNotification('error', result.message);
            submitBtn.innerHTML = originalContent;
            submitBtn.disabled = false;
            lucide.createIcons();
        }
    } catch (error) {
        showNotification('error', 'Failed to update vehicle');
        submitBtn.innerHTML = originalContent;
        submitBtn.disabled = false;
        lucide.createIcons();
    }
}

// Delete vehicle
async function deleteVehicle(id) {
    if (!confirm('Delete this vehicle?')) return;
    
    try {
        const response = await fetch('index.php?action=delete_vehicle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + id
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Vehicle deleted');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showNotification('error', data.message || 'Failed to delete');
        }
    } catch (error) {
        showNotification('error', 'Failed to delete vehicle');
    }
}

// Show notification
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

// Add styles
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

// Close modals on escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal.show').forEach(modal => {
            modal.classList.remove('show');
        });
        document.body.style.overflow = '';
    }
});
</script>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>