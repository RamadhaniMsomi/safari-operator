<?php
$pageTitle = 'Parks';
require __DIR__ . '/../layouts/header.php';
?>

<div class="parks-container">
    <!-- Header Section -->
    <div class="parks-header">
        <div class="header-left">
            <a href="index.php?action=dashboard" class="back-button" style="border-color: #E2E6E6;">
                <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
            </a>
            <div>
                <p class="text-muted" style="color: #666;">Manage parks, fees and features</p>
            </div>
        </div>
        
        <a href="index.php?action=create_park" class="btn-primary" style="background:var(--primary);">
            <i data-lucide="plus" style="color: white;"></i>
            <span>Add Park</span>
        </a>
    </div>

    <!-- Quick Stats - Simple chips -->
    <div class="stats-chips">
        <span class="stat-chip" style="background: #E6F2F3; color: #1F6F78;">
            <i data-lucide="tree-pine" style="width: 14px;"></i>
            Total: <?php echo count($parks); ?>
        </span>
        <span class="stat-chip" style="background: #E6F2F3; color: #1F6F78;">
            <i data-lucide="check-circle" style="width: 14px;"></i>
            Active: <?php echo count(array_filter($parks, fn($p) => $p['status'] === 'active')); ?>
        </span>
        <span class="stat-chip" style="background: #F5F1E8; color: #C6A969;">
            <i data-lucide="road" style="width: 14px;"></i>
            Transit: <?php echo count(array_filter($parks, fn($p) => $p['has_transit'] === 'yes')); ?>
        </span>
        <span class="stat-chip" style="background: #E6F2F3; color: #1F6F78;">
            <i data-lucide="mountain" style="width: 14px;"></i>
            Crater: <?php echo count(array_filter($parks, fn($p) => $p['has_crater'] === 'yes')); ?>
        </span>
    </div>

    <!-- Search -->
    <div class="search-wrapper">
        <i data-lucide="search" class="search-icon" style="color: #2B1F1A;"></i>
        <input type="text" 
               id="searchParks" 
               placeholder="Search parks..." 
               class="search-input"
               style="border-color: #E2E6E6;">
    </div>

    <!-- Filter Tabs -->
    <div class="filter-row">
        <button class="filter-pill active" data-filter="all" onclick="setFilter('all')">All</button>
        <button class="filter-pill" data-filter="active" onclick="setFilter('active')">Active</button>
        <button class="filter-pill" data-filter="inactive" onclick="setFilter('inactive')">Inactive</button>
        <button class="filter-pill" data-filter="transit" onclick="setFilter('transit')">Has transit</button>
        <button class="filter-pill" data-filter="crater" onclick="setFilter('crater')">Has crater</button>
    </div>

    <!-- Parks Grid -->
    <div id="parksGrid" class="parks-grid">
        <?php if (empty($parks)): ?>
            <!-- Empty State -->
            <div class="empty-state" style="border-color: #E2E6E6;">
                <div class="empty-icon" style="background: #F6F8F8;">
                    <i data-lucide="tree-pine" style="color: #1F6F78;"></i>
                </div>
                <h3 style="color: #2B1F1A;">No parks yet</h3>
                <p class="empty-text" style="color: #666;">Add your first national park to get started</p>
                <a href="index.php?action=create_park" class="btn-primary" style="background: #1F6F78;">
                    <i data-lucide="plus"></i>
                    Add Park
                </a>
                
                <div class="examples-row">
                    <span class="example-tag" style="border-color: #E2E6E6; color: #2B1F1A;">Serengeti NP</span>
                    <span class="example-tag" style="border-color: #E2E6E6; color: #2B1F1A;">Ngorongoro CA</span>
                    <span class="example-tag" style="border-color: #E2E6E6; color: #2B1F1A;">Tarangire NP</span>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($parks as $park): ?>
            <div class="park-card" 
                 data-park-id="<?php echo $park['id']; ?>" 
                 data-status="<?php echo $park['status']; ?>"
                 data-transit="<?php echo $park['has_transit']; ?>"
                 data-crater="<?php echo $park['has_crater']; ?>"
                 data-name="<?php echo strtolower($park['name']); ?>"
                 style="border-color: #E2E6E6;">
                
                <div class="card-header" style="border-bottom-color: #E2E6E6;">
                    <div class="park-icon" style="background: #E6F2F3;">
                        <i data-lucide="tree-pine" style="color: #1F6F78;"></i>
                    </div>
                    
                    <div class="park-info">
                        <h3 style="color: #2B1F1A;"><?php echo htmlspecialchars($park['name']); ?></h3>
                        <?php if ($park['description']): ?>
                        <div class="park-description" style="color: #666;">
                            <?php echo htmlspecialchars(substr($park['description'], 0, 60)); ?>
                            <?php if (strlen($park['description']) > 60): ?>...<?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <div class="park-tags">
                            <?php if ($park['status'] === 'active'): ?>
                            <span class="tag" style="background: #E6F2F3; color: #1F6F78;">
                                <i data-lucide="check-circle" style="width: 12px;"></i>
                                Active
                            </span>
                            <?php else: ?>
                            <span class="tag" style="background: #FBE9E9; color: #B33E3E;">
                                <i data-lucide="pause-circle" style="width: 12px;"></i>
                                Inactive
                            </span>
                            <?php endif; ?>
                            
                            <?php if ($park['has_transit'] === 'yes'): ?>
                            <span class="tag" style="background: #F5F1E8; color: #C6A969;">
                                <i data-lucide="road" style="width: 12px;"></i>
                                Transit
                            </span>
                            <?php endif; ?>
                            
                            <?php if ($park['has_crater'] === 'yes'): ?>
                            <span class="tag" style="background: #E6F2F3; color: #1F6F78;">
                                <i data-lucide="mountain" style="width: 12px;"></i>
                                Crater
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card-actions">
                        <a href="index.php?action=view_park&id=<?php echo $park['id']; ?>" class="action-btn" style="border-color: #E2E6E6;">
                            <i data-lucide="eye" style="color: #1F6F78;"></i>
                        </a>
                        <a href="index.php?action=edit_park&id=<?php echo $park['id']; ?>" class="action-btn" style="border-color: #E2E6E6;">
                            <i data-lucide="edit-2" style="color: #1F6F78;"></i>
                        </a>
                        <div class="dropdown">
                            <button class="action-btn" onclick="toggleDropdown(this)" style="border-color: #E2E6E6;">
                                <i data-lucide="more-vertical" style="color: #2B1F1A;"></i>
                            </button>
                            <div class="dropdown-menu" style="background: white; border-color: #E2E6E6;">
                                <a href="index.php?action=manage_park_fees&id=<?php echo $park['id']; ?>" style="color: #2B1F1A;">
                                    <i data-lucide="tag" style="color: #1F6F78;"></i>
                                    Manage fees
                                </a>
                                <?php if ($park['has_transit'] === 'yes'): ?>
                                <a href="index.php?action=manage_park_fees&id=<?php echo $park['id']; ?>&type=transit" style="color: #2B1F1A;">
                                    <i data-lucide="road" style="color: #C6A969;"></i>
                                    Transit fee
                                </a>
                                <?php endif; ?>
                                <?php if ($park['has_crater'] === 'yes'): ?>
                                <a href="index.php?action=manage_crater_fee&id=<?php echo $park['id']; ?>" style="color: #2B1F1A;">
                                    <i data-lucide="mountain" style="color: #1F6F78;"></i>
                                    Crater fee
                                </a>
                                <?php endif; ?>
                                <button onclick="deletePark(<?php echo $park['id']; ?>)" class="text-danger">
                                    <i data-lucide="trash-2" style="color: #B33E3E;"></i>
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Fee Preview -->
                <div class="fee-preview" style="background: #F6F8F8;">
                    <div class="fee-item">
                        <span style="color: #666;">Entry:</span>
                        <span class="entry-fee" style="color: #1F6F78; font-weight: 600;">$--.--</span>
                    </div>
                    <?php if ($park['has_transit'] === 'yes'): ?>
                    <div class="fee-item">
                        <span style="color: #666;">Transit:</span>
                        <span class="transit-fee" style="color: #1F6F78; font-weight: 600;">$--.--</span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="card-footer" style="border-top-color: #E2E6E6;">
                    <span style="color: #666; font-size: 11px;">
                        <i data-lucide="calendar" style="width: 12px;"></i>
                        <?php echo date('M Y', strtotime($park['created_at'])); ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.parks-container {
    max-width: 720px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* Header */
.parks-header {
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

.parks-header h1 {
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

/* Stats Chips */
.stats-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
}

.stat-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 13px;
    background: #F6F8F8;
    color: #2B1F1A;
}

.stat-chip i {
    width: 14px;
    height: 14px;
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

/* Parks Grid */
.parks-grid {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.park-card {
    background: #FFFFFF;
    border: 1px solid #E2E6E6;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.15s ease;
}

.park-card:active {
    border-color: #1F6F78;
}

.card-header {
    padding: 16px;
    display: flex;
    gap: 12px;
    border-bottom: 1px solid #E2E6E6;
}

.park-icon {
    width: 48px;
    height: 48px;
    background: #E6F2F3;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.park-icon i {
    width: 24px;
    height: 24px;
    color: #1F6F78;
}

.park-info {
    flex: 1;
    min-width: 0;
}

.park-info h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 4px;
    color: #2B1F1A;
}

.park-description {
    font-size: 12px;
    color: #666;
    margin-bottom: 8px;
}

.park-tags {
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
    align-items: flex-start;
}

.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: 1px solid #E2E6E6;
    background: #FFFFFF;
    cursor: pointer;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
}

.action-btn:active {
    background: #E6F2F3;
}

.action-btn i {
    width: 16px;
    height: 16px;
}

/* Dropdown */
.dropdown {
    position: relative;
}

.dropdown-menu {
    position: absolute;
    right: 0;
    top: 100%;
    margin-top: 4px;
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 12px;
    min-width: 160px;
    z-index: 100;
    display: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.dropdown-menu.show {
    display: block;
}

.dropdown-menu a, .dropdown-menu button {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    text-decoration: none;
    font-size: 13px;
    color: #2B1F1A;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
    border-bottom: 1px solid #E2E6E6;
}

.dropdown-menu a:last-child, .dropdown-menu button:last-child {
    border-bottom: none;
}

.dropdown-menu a:active, .dropdown-menu button:active {
    background: #F6F8F8;
}

.dropdown-menu i {
    width: 16px;
    height: 16px;
}

.text-danger {
    color: #B33E3E !important;
}

.text-danger i {
    color: #B33E3E !important;
}

/* Fee Preview */
.fee-preview {
    padding: 12px 16px;
    display: flex;
    gap: 20px;
    background: #F6F8F8;
}

.fee-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Card Footer */
.card-footer {
    padding: 12px 16px;
    border-top: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    gap: 6px;
}

.card-footer i {
    width: 12px;
    height: 12px;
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
    border-radius: 40px;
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
    width: 16px;
    height: 16px;
    color: white;
}

/* Responsive */
@media (max-width: 640px) {
    .parks-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .stats-chips {
        justify-content: flex-start;
    }
}
</style>

<script>
let currentFilter = 'all';

// Toggle dropdown
function toggleDropdown(btn) {
    const dropdown = btn.nextElementSibling;
    dropdown.classList.toggle('show');
    
    // Close other dropdowns
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        if (menu !== dropdown) {
            menu.classList.remove('show');
        }
    });
}

// Close dropdowns on click outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});

// Set filter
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
    
    filterParks();
}

// Filter parks based on search and filters
function filterParks() {
    const searchTerm = document.getElementById('searchParks')?.value.toLowerCase() || '';
    const cards = document.querySelectorAll('.park-card');
    
    cards.forEach(card => {
        let show = true;
        
        // Filter by status/features
        if (currentFilter !== 'all') {
            if (currentFilter === 'active' && card.dataset.status !== 'active') show = false;
            if (currentFilter === 'inactive' && card.dataset.status !== 'inactive') show = false;
            if (currentFilter === 'transit' && card.dataset.transit !== 'yes') show = false;
            if (currentFilter === 'crater' && card.dataset.crater !== 'yes') show = false;
        }
        
        // Search by name
        if (searchTerm && !card.dataset.name.includes(searchTerm)) {
            show = false;
        }
        
        card.style.display = show ? 'block' : 'none';
    });
}

// Load fees
document.addEventListener('DOMContentLoaded', function() {
    loadParkFees();
    
    // Set initial active filter
    const allChip = document.querySelector('.filter-pill[data-filter="all"]');
    if (allChip) {
        allChip.classList.add('active');
        allChip.style.background = '#1F6F78';
        allChip.style.color = 'white';
        allChip.style.borderColor = '#1F6F78';
    }
    
    // Search debounce
    const searchInput = document.getElementById('searchParks');
    if (searchInput) {
        let timer;
        searchInput.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(filterParks, 300);
        });
    }
    
    lucide.createIcons();
});

async function loadParkFees() {
    const cards = document.querySelectorAll('.park-card');
    
    for (const card of cards) {
        const parkId = card.dataset.parkId;
        
        try {
            const response = await fetch(`index.php?action=get_park_fees&id=${parkId}`);
            const result = await response.json();
            
            if (!result.success) continue;
            
            const fees = result.data;
            
            const entryFeeEl = card.querySelector('.entry-fee');
            if (entryFeeEl && fees.entry_fee) {
                entryFeeEl.textContent = `$${parseFloat(fees.entry_fee).toFixed(0)}`;
            }
            
            const transitFeeEl = card.querySelector('.transit-fee');
            if (transitFeeEl && fees.transit_fee) {
                transitFeeEl.textContent = `$${parseFloat(fees.transit_fee).toFixed(0)}`;
            }
            
        } catch (error) {
            console.error(`Failed loading fees for park ${parkId}`, error);
        }
    }
}

async function deletePark(parkId) {
    if (!confirm('Delete this park? It will be deactivated if used in quotes.')) return;
    
    showLoader();
    
    try {
        const response = await fetch(`index.php?action=delete_park&id=${parkId}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${parkId}`
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Park deleted');
            setTimeout(() => location.reload(), 800);
        } else {
            showNotification('error', data.message || 'Failed to delete');
        }
    } catch (error) {
        showNotification('error', 'Failed to delete');
    } finally {
        hideLoader();
    }
}

function showLoader() {
    const loader = document.getElementById('screenLoader');
    if (loader) loader.classList.remove('hidden');
}

function hideLoader() {
    const loader = document.getElementById('screenLoader');
    if (loader) loader.classList.add('hidden');
}

function showNotification(type, message) {
    if (typeof window.showNotification === 'function') {
        window.showNotification(type, message);
    }
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>