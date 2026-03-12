<?php
$pageTitle = 'Staff Management';
require __DIR__ . '/../../layouts/header.php';

$staff = $staff ?? [];
$roles = $roles ?? [];
$regions = $regions ?? [];
$years = $years ?? [];
?>

<div class="staff-container">
    <!-- Header Section with Chocolate/Turquoise -->
    <div class="staff-header">
        <div class="header-left">
            <a href="index.php?action=dashboard" class="back-button" style="border-color: #E2E6E6;">
                <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
            </a>
            <div>
                <p class="text-muted" style="color: #666;">Manage team members and their rates</p>
            </div>
        </div>
        
        <button class="btn-primary" onclick="toggleModal('addStaffModal')" style="background:var(--primary)">
            <i data-lucide="user-plus" style="color: white;"></i>
            <span>Add Staff</span>
        </button>
    </div>

    <!-- Search and Filter Bar -->
    <div class="filter-section">
        <div class="search-box">
            <i data-lucide="search" style="color: #2B1F1A;"></i>
            <input type="text" 
                   id="searchStaff" 
                   placeholder="Search by name..."
                   class="search-input"
                   style="border-color: #E2E6E6;">
        </div>

        <div class="filter-group">
            <select id="yearFilter" class="filter-select" style="border-color: #E2E6E6;">
                <option value="">All Years</option>
                <?php foreach ($years as $year): ?>
                    <option value="<?php echo $year['effective_year']; ?>">
                        <?php echo $year['effective_year']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select id="regionFilter" class="filter-select" style="border-color: #E2E6E6;">
                <option value="">All Regions</option>
                <?php foreach ($regions as $region): ?>
                    <option value="<?php echo htmlspecialchars($region['region']); ?>">
                        <?php echo htmlspecialchars($region['region']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Role Filters -->
    <div class="role-filters">
        <button class="role-filter active" data-filter="all" onclick="setFilter('all')" style="background: #1F6F78; border-color: #1F6F78; color: white;">
            All
        </button>
        <?php foreach ($roles as $role): ?>
            <button class="role-filter" data-filter="<?php echo $role['role']; ?>" 
                    onclick="setFilter('<?php echo $role['role']; ?>')"
                    style="border-color: #E2E6E6; color: #2B1F1A;">
                <?php echo htmlspecialchars(ucfirst($role['role'])); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Staff Grid -->
    <div id="staffGrid" class="staff-grid">
        <?php if (empty($staff)): ?>
            <!-- Empty State -->
            <div class="empty-state" style="border-color: #E2E6E6;">
                <div class="empty-icon" style="background: #F6F8F8;">
                    <i data-lucide="users" style="color: #1F6F78;"></i>
                </div>
                <h3 style="color: #2B1F1A;">No staff members yet</h3>
                <p class="text-muted" style="color: #666;">Add your first team member to get started</p>
                <button class="btn-primary" onclick="toggleModal('addStaffModal')" style="background: #1F6F78; color: white;">
                    <i data-lucide="user-plus" style="color: white;"></i>
                    Add Staff
                </button>
            </div>
        <?php else: ?>
            <?php foreach ($staff as $member): ?>
            <div class="staff-card" 
                 data-id="<?php echo $member['id']; ?>"
                 data-role="<?php echo $member['role']; ?>"
                 data-year="<?php echo $member['effective_year']; ?>"
                 data-region="<?php echo htmlspecialchars($member['region'] ?? ''); ?>"
                 data-name="<?php echo strtolower($member['name']); ?>"
                 style="border-color: #E2E6E6;">
                
                <div class="card-header" style="border-bottom-color: #E2E6E6;">
                    <div class="staff-avatar">
                        <?php 
                        $initial = strtoupper(substr($member['name'], 0, 1));
                        ?>
                        <span style="background: #2B1F1A; color: white;">
                            <?php echo $initial; ?>
                        </span>
                    </div>
                    
                    <div class="staff-info">
                        <h3 style="color: #2B1F1A;"><?php echo htmlspecialchars($member['name']); ?></h3>
                        <div class="staff-meta">
                            <span class="role-tag" style="background: #E6F2F3; color: #1F6F78;">
                                <?php echo htmlspecialchars(ucfirst($member['role'])); ?>
                            </span>
                            <?php if (!empty($member['region'])): ?>
                            <span class="region-tag" style="background: #F6F8F8; color: #2B1F1A;">
                                <i data-lucide="map-pin" style="width: 12px; color: #1F6F78;"></i>
                                <?php echo htmlspecialchars($member['region']); ?>
                            </span>
                            <?php endif; ?>
                            <span class="year-tag" style="background: #F6F8F8; color: #2B1F1A;">
                                <i data-lucide="calendar" style="width: 12px; color: #1F6F78;"></i>
                                <?php echo $member['effective_year']; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-actions">
                        <button class="action-btn" onclick="editStaff(<?php echo $member['id']; ?>)" style="border-color: #E2E6E6;">
                            <i data-lucide="edit-2" style="color: #1F6F78;"></i>
                        </button>
                        <button class="action-btn delete" onclick="deleteStaff(<?php echo $member['id']; ?>)" style="border-color: #E2E6E6;">
                            <i data-lucide="trash-2" style="color: #B33E3E;"></i>
                        </button>
                    </div>
                </div>
                
                <div class="card-footer" style="background: #F6F8F8;">
                    <span class="cost-label" style="color: #666;">Daily rate</span>
                    <span class="cost-value" style="color: #1F6F78;">$<?php echo number_format($member['cost_per_day'] ?? 0, 2); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Add Staff Modal -->
<div id="addStaffModal" class="modal">
    <div class="modal-content" style="background: white;">
        <div class="modal-header" style="border-bottom-color: #E2E6E6;">
            <h2 style="color: #2B1F1A;">
                <i data-lucide="user-plus" style="color: #1F6F78;"></i>
                Add Staff Member
            </h2>
            <button class="modal-close" onclick="toggleModal('addStaffModal')" style="border-color: #E2E6E6;">
                <i data-lucide="x" style="color: #2B1F1A;"></i>
            </button>
        </div>

        <form id="addStaffForm" onsubmit="return saveStaff(event)" class="modal-form">
            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Full Name <span class="required" style="color: #B33E3E;">*</span></label>
                <input type="text" name="name" class="form-input" placeholder="e.g., John Doe" required style="border-color: #E2E6E6;">
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Role <span class="required" style="color: #B33E3E;">*</span></label>
                <select name="role" class="form-select" required style="border-color: #E2E6E6;">
                    <option value="" disabled selected>Select role</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?php echo htmlspecialchars($role['role']); ?>">
                            <?php echo htmlspecialchars(ucfirst($role['role'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Region <span class="required" style="color: #B33E3E;">*</span></label>
                <input type="text" name="region" class="form-input" 
                       placeholder="e.g., Northern Circuit" list="regionOptions" required
                       style="border-color: #E2E6E6;">
                <datalist id="regionOptions">
                    <?php 
                    $allRegions = array_unique(array_merge(
                        array_column($regions, 'region'),
                        ['Northern Circuit', 'Southern Circuit', 'Serengeti', 'Ngorongoro', 'Tarangire', 'Arusha', 'Kilimanjaro', 'Zanzibar']
                    ));
                    sort($allRegions);
                    foreach ($allRegions as $regionName): ?>
                    <option value="<?php echo htmlspecialchars($regionName); ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Effective Year <span class="required" style="color: #B33E3E;">*</span></label>
                    <select name="effective_year" class="form-select" required style="border-color: #E2E6E6;">
                        <option value="" disabled>Select year</option>
                        <?php 
                        $currentYear = date('Y');
                        for ($i = $currentYear - 2; $i <= $currentYear + 3; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $i == $currentYear ? 'selected' : ''; ?>>
                            <?php echo $i; ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Cost Per Day ($) <span class="required" style="color: #B33E3E;">*</span></label>
                    <div class="currency-input">
                        <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                        <input type="number" name="cost_per_day" step="0.01" min="0" 
                               placeholder="0.00" class="form-input currency-field" required
                               style="border-color: #E2E6E6;">
                    </div>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="toggleModal('addStaffModal')" style="border-color: #E2E6E6; color: #2B1F1A;">Cancel</button>
                <button type="submit" class="btn-primary" style="background: #1F6F78; color: white;">Save Staff</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Staff Modal -->
<div id="editStaffModal" class="modal">
    <div class="modal-content" style="background: white;">
        <div class="modal-header" style="border-bottom-color: #E2E6E6;">
            <h2 style="color: #2B1F1A;">
                <i data-lucide="edit-2" style="color: #1F6F78;"></i>
                Edit Staff Member
            </h2>
            <button class="modal-close" onclick="toggleModal('editStaffModal')" style="border-color: #E2E6E6;">
                <i data-lucide="x" style="color: #2B1F1A;"></i>
            </button>
        </div>

        <form id="editStaffForm" onsubmit="return updateStaff(event)" class="modal-form">
            <input type="hidden" id="editStaffId" name="staff_id">

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Full Name <span class="required" style="color: #B33E3E;">*</span></label>
                <input type="text" id="editStaffName" name="name" class="form-input" required style="border-color: #E2E6E6;">
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Role <span class="required" style="color: #B33E3E;">*</span></label>
                <select id="editStaffRole" name="role" class="form-select" required style="border-color: #E2E6E6;">
                    <option value="" disabled>Select role</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?php echo htmlspecialchars($role['role']); ?>">
                            <?php echo htmlspecialchars(ucfirst($role['role'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" style="color: #2B1F1A;">Region</label>
                <input type="text" id="editStaffRegion" name="region" class="form-input" 
                       placeholder="e.g., Northern Circuit" list="editRegionOptions"
                       style="border-color: #E2E6E6;">
                <datalist id="editRegionOptions">
                    <?php foreach ($allRegions ?? [] as $regionName): ?>
                    <option value="<?php echo htmlspecialchars($regionName); ?>">
                    <?php endforeach; ?>
                </datalist>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Effective Year <span class="required" style="color: #B33E3E;">*</span></label>
                    <select id="editStaffYear" name="effective_year" class="form-select" required style="border-color: #E2E6E6;">
                        <option value="" disabled>Select year</option>
                        <?php 
                        $currentYear = date('Y');
                        for ($i = $currentYear - 2; $i <= $currentYear + 3; $i++): ?>
                        <option value="<?php echo $i; ?>">
                            <?php echo $i; ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Cost Per Day ($) <span class="required" style="color: #B33E3E;">*</span></label>
                    <div class="currency-input">
                        <span class="currency-symbol" style="color: #2B1F1A;">$</span>
                        <input type="number" id="editStaffCost" name="cost_per_day" 
                               step="0.01" min="0" class="form-input currency-field" required
                               style="border-color: #E2E6E6;">
                    </div>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-secondary" onclick="toggleModal('editStaffModal')" style="border-color: #E2E6E6; color: #2B1F1A;">Cancel</button>
                <button type="submit" class="btn-primary" style="background: #1F6F78; color: white;">Update Staff</button>
            </div>
        </form>
    </div>
</div>

<style>
/* Container */
.staff-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* Header */
.staff-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 32px;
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

.staff-header h1 {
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

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}

.stat-card {
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 20px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.15s ease;
}

.stat-card:active {
    background: #F6F8F8;
}

.stat-icon {
    width: 48px;
    height: 48px;
    background: #E6F2F3;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon i {
    width: 24px;
    height: 24px;
    color: #1F6F78;
}

.stat-content {
    flex: 1;
}

.stat-label {
    display: block;
    font-size: 13px;
    color: #666;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.stat-value {
    display: block;
    font-size: 28px;
    font-weight: 600;
    color: #2B1F1A;
    line-height: 1.2;
}

/* Filter Section */
.filter-section {
    margin-bottom: 24px;
}

.search-box {
    position: relative;
    margin-bottom: 16px;
}

.search-box i {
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

.filter-group {
    display: flex;
    gap: 12px;
}

.filter-select {
    flex: 1;
    padding: 12px 16px;
    border: 1.5px solid #E2E6E6;
    border-radius: 40px;
    font-size: 14px;
    background: #FFFFFF;
    cursor: pointer;
    color: #2B1F1A;
}

.filter-select:focus {
    outline: none;
    border-color: #1F6F78;
}

/* Role Filters */
.role-filters {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 8px;
    margin-bottom: 24px;
    -webkit-overflow-scrolling: touch;
}

.role-filter {
    padding: 8px 20px;
    background: #FFFFFF;
    border: 1.5px solid #E2E6E6;
    border-radius: 40px;
    font-size: 14px;
    font-weight: 500;
    color: #2B1F1A;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.15s ease;
}

.role-filter.active {
    background: #1F6F78;
    border-color: #1F6F78;
    color: white;
}

.role-filter:active {
    transform: scale(0.95);
}

/* Staff Grid */
.staff-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 16px;
}

.staff-card {
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.15s ease;
}

.staff-card:active {
    border-color: #1F6F78;
}

.card-header {
    padding: 20px;
    display: flex;
    gap: 16px;
    border-bottom: 1px solid #E2E6E6;
}

.staff-avatar span {
    width: 48px;
    height: 48px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 20px;
    background: #2B1F1A;
    color: white;
}

.staff-info {
    flex: 1;
    min-width: 0;
}

.staff-info h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 8px;
    color: #2B1F1A;
}

.staff-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.role-tag {
    background: #E6F2F3;
    padding: 4px 10px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 600;
    color: #1F6F78;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.region-tag, .year-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #F6F8F8;
    padding: 4px 10px;
    border-radius: 30px;
    font-size: 11px;
    color: #2B1F1A;
}

.region-tag i, .year-tag i {
    color: #1F6F78;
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

.card-footer {
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #F6F8F8;
}

.cost-label {
    font-size: 13px;
    color: #666;
}

.cost-value {
    font-size: 20px;
    font-weight: 600;
    color: #1F6F78;
}

/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 24px;
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 24px;
}

.empty-icon {
    width: 80px;
    height: 80px;
    background: #F6F8F8;
    border-radius: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.empty-icon i {
    width: 40px;
    height: 40px;
    color: #1F6F78;
}

.empty-state h3 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 8px;
    color: #2B1F1A;
}

.empty-state p {
    margin-bottom: 24px;
    color: #666;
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

.currency-input {
    position: relative;
}

.currency-symbol {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #2B1F1A;
    font-weight: 500;
}

.currency-field {
    padding-left: 32px;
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
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .staff-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-group {
        flex-direction: column;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .staff-header {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<script>
let currentFilter = 'all';

// Filter functions
function setFilter(filter) {
    currentFilter = filter;
    
    document.querySelectorAll('.role-filter').forEach(chip => {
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
    
    filterStaff();
}

function filterStaff() {
    const searchTerm = document.getElementById('searchStaff')?.value.toLowerCase() || '';
    const yearFilter = document.getElementById('yearFilter')?.value || '';
    const regionFilter = document.getElementById('regionFilter')?.value || '';
    
    const cards = document.querySelectorAll('.staff-card');
    let visibleCount = 0;
    
    cards.forEach(card => {
        let show = true;
        
        if (currentFilter !== 'all' && card.dataset.role !== currentFilter) {
            show = false;
        }
        
        if (yearFilter && card.dataset.year !== yearFilter) {
            show = false;
        }
        
        if (regionFilter && card.dataset.region !== regionFilter) {
            show = false;
        }
        
        if (searchTerm && !card.dataset.name.includes(searchTerm)) {
            show = false;
        }
        
        card.style.display = show ? 'block' : 'none';
        if (show) visibleCount++;
    });
}

// Initialize filters
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchStaff');
    const yearFilter = document.getElementById('yearFilter');
    const regionFilter = document.getElementById('regionFilter');
    
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(filterStaff, 300);
        });
    }
    
    if (yearFilter) {
        yearFilter.addEventListener('change', filterStaff);
    }
    
    if (regionFilter) {
        regionFilter.addEventListener('change', filterStaff);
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

// Save staff
async function saveStaff(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalContent = submitBtn.innerHTML;
    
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
            toggleModal('addStaffModal');
            form.reset();
            showNotification('success', 'Staff member added');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification('error', data.message || 'Failed to add staff');
        }
    } catch (error) {
        showNotification('error', 'Failed to add staff');
    } finally {
        submitBtn.innerHTML = originalContent;
        submitBtn.disabled = false;
        lucide.createIcons();
    }
}

// Edit staff
async function editStaff(id) {
    try {
        const response = await fetch(`index.php?action=edit_staff&id=${id}`);
        const result = await response.json();
        
        if (!result.success) {
            showNotification('error', result.message);
            return;
        }
        
        const member = result.data;
        
        document.getElementById('editStaffId').value = member.id;
        document.getElementById('editStaffName').value = member.name;
        document.getElementById('editStaffRole').value = member.role;
        document.getElementById('editStaffRegion').value = member.region || '';
        document.getElementById('editStaffYear').value = member.effective_year;
        document.getElementById('editStaffCost').value = member.cost_per_day || '';
        
        toggleModal('editStaffModal');
    } catch (error) {
        showNotification('error', 'Failed to load staff');
    }
}

// Update staff
async function updateStaff(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const id = document.getElementById('editStaffId').value;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalContent = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i data-lucide="loader-2" class="spin"></i> Updating...';
    submitBtn.disabled = true;
    lucide.createIcons();
    
    try {
        const response = await fetch(`index.php?action=update_staff&id=${id}`, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            toggleModal('editStaffModal');
            showNotification('success', result.message || 'Staff updated');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification('error', result.message);
        }
    } catch (error) {
        showNotification('error', 'Failed to update staff');
    } finally {
        submitBtn.innerHTML = originalContent;
        submitBtn.disabled = false;
        lucide.createIcons();
    }
}

// Delete staff
async function deleteStaff(id) {
    if (!confirm('Delete this staff member?')) return;
    
    try {
        const response = await fetch('index.php?action=delete_staff', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + id
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Staff deleted');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification('error', data.message || 'Failed to delete');
        }
    } catch (error) {
        showNotification('error', 'Failed to delete staff');
    }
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
    }, 3000);
}

// Add spin animation
const style = document.createElement('style');
style.textContent = `
    .spin {
        animation: rotate 1s linear infinite;
    }
    
    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    .notification {
        position: fixed;
        top: 24px;
        right: 24px;
        padding: 12px 20px;
        background: #FFFFFF;
        border: 1px solid #E2E6E6;
        border-radius: 12px;
        font-size: 14px;
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        animation: slideIn 0.2s ease forwards;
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