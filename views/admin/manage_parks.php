<?php
$pageTitle = 'Parks';
require __DIR__ . '/../layouts/header.php';

$parks = $parks ?? [];
?>

<!-- Simple Header with Chocolate -->
<div class="header-simple">
    <a href="index.php?action=dashboard" class="back-link">
        <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
    </a>
    <h1 style="color: #2B1F1A;">National Parks</h1>
    <button class="btn-chocolate" onclick="toggleModal('addParkModal')">
        <i data-lucide="plus" style="width: 18px;"></i>
        <span class="desktop-only">Add</span>
    </button>
</div>

<!-- Subtle Info -->
<p class="page-info" style="color: #666;">Manage park entry fees, transit & crater fees</p>

<!-- Search -->
<div class="search-wrapper">
    <i data-lucide="search" class="search-icon" style="color: #2B1F1A;"></i>
    <input type="text" 
           id="searchParks" 
           placeholder="Search parks..."
           class="search-input-simple"
           style="border-color: #E2E6E6;">
</div>

<!-- Simple Filter Row -->
<div class="filter-row">
    <button class="filter-pill active" data-filter="all" onclick="setFilter('all')">All</button>
    <button class="filter-pill" data-filter="active" onclick="setFilter('active')">Active</button>
    <button class="filter-pill" data-filter="transit" onclick="setFilter('transit')">Has Transit</button>
    <button class="filter-pill" data-filter="crater" onclick="setFilter('crater')">Has Crater</button>
</div>

<!-- Parks List -->
<div id="parksList" class="list-container">
    <?php if (empty($parks)): ?>
        <!-- Empty State -->
        <div class="empty-state-simple">
            <i data-lucide="tree-pine" class="empty-icon" style="color: #1F6F78;"></i>
            <h3 style="color: #2B1F1A;">No parks yet</h3>
            <p class="empty-text" style="color: #666;">Add national parks to start building quotes</p>
            <button class="btn-primary" onclick="toggleModal('addParkModal')">
                <i data-lucide="plus"></i>
                Add Park
            </button>
            
            <div class="examples-row">
                <span class="example-tag" style="background: #F6F8F8; color: #2B1F1A; border-color: #E2E6E6;">Serengeti NP</span>
                <span class="example-tag" style="background: #F6F8F8; color: #2B1F1A; border-color: #E2E6E6;">Ngorongoro CA</span>
                <span class="example-tag" style="background: #F6F8F8; color: #2B1F1A; border-color: #E2E6E6;">Tarangire NP</span>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($parks as $park): ?>
        <div class="list-item" 
             data-id="<?php echo $park['id']; ?>"
             data-status="<?php echo $park['status'] ?? 'active'; ?>"
             data-name="<?php echo strtolower($park['name'] ?? ''); ?>"
             data-transit="<?php echo $park['has_transit'] ?? 'no'; ?>"
             data-crater="<?php echo $park['has_crater'] ?? 'no'; ?>"
             style="border-color: #E2E6E6;">
            
            <div class="item-row">
                <div class="item-info">
                    <div class="item-icon" style="background: <?php echo ($park['status'] ?? 'active') === 'active' ? '#E6F2F3' : '#F5F1E8'; ?>">
                        <i data-lucide="tree-pine" style="color: #1F6F78; width: 18px;"></i>
                    </div>
                    
                    <div class="item-details">
                        <h4 class="item-title" style="color: #2B1F1A;"><?php echo htmlspecialchars($park['name'] ?? 'Unnamed'); ?></h4>
                        
                        <div class="item-tags">
                            <?php if (($park['has_transit'] ?? '') === 'yes'): ?>
                            <span class="tag" style="background: #E6F2F3; color: #1F6F78;">
                                <i data-lucide="road" style="width: 10px;"></i>
                                Transit
                            </span>
                            <?php endif; ?>
                            
                            <?php if (($park['has_crater'] ?? '') === 'yes'): ?>
                            <span class="tag" style="background: #F5F1E8; color: #C6A969;">
                                <i data-lucide="mountain" style="width: 10px;"></i>
                                Crater Fee
                            </span>
                            <?php endif; ?>
                            
                            <span class="status-tag" style="background: <?php echo ($park['status'] ?? 'active') === 'active' ? '#E6F2F3' : '#F5F1E8'; ?>; color: <?php echo ($park['status'] ?? 'active') === 'active' ? '#1F6F78' : '#2B1F1A'; ?>;">
                                <?php echo ($park['status'] ?? 'active') === 'active' ? 'Active' : 'Inactive'; ?>
                            </span>
                        </div>
                        
                        <?php if (!empty($park['description'])): ?>
                        <div class="item-description" style="color: #666;">
                            <?php echo htmlspecialchars(substr($park['description'], 0, 60)); ?>
                            <?php if (strlen($park['description']) > 60) echo '...'; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="item-actions">
                    <button class="icon-btn" onclick="toggleItemMenu(<?php echo $park['id']; ?>)" style="border-color: #E2E6E6;">
                        <i data-lucide="more-vertical" style="color: #2B1F1A;"></i>
                    </button>
                </div>
            </div>
            
            <!-- Fee Preview (loaded dynamically) -->
            <div class="fee-preview" id="fee-preview-<?php echo $park['id']; ?>" style="border-top-color: #E2E6E6;">
                <span class="preview-label" style="color: #666;">Loading fees...</span>
            </div>
            
            <!-- Hidden Menu -->
            <div id="menu-<?php echo $park['id']; ?>" class="item-menu hidden" style="background: white; border-color: #E2E6E6;">
                <button onclick="editPark(<?php echo $park['id']; ?>)" style="color: #2B1F1A;">
                    <i data-lucide="edit-2" style="color: #1F6F78;"></i>
                    Edit
                </button>
                <button onclick="loadParkFees(<?php echo $park['id']; ?>)" style="color: #2B1F1A;">
                    <i data-lucide="tag" style="color: #1F6F78;"></i>
                    Fees
                </button>
                <button onclick="duplicatePark(<?php echo $park['id']; ?>)" style="color: #2B1F1A;">
                    <i data-lucide="copy" style="color: #1F6F78;"></i>
                    Duplicate
                </button>
                <button onclick="deletePark(<?php echo $park['id']; ?>)" class="text-danger" style="color: #B33E3E;">
                    <i data-lucide="trash-2" style="color: #B33E3E;"></i>
                    Delete
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Quick Stats Row -->
<?php if (!empty($parks)): ?>
<div class="stats-row" style="background: white; border-color: #E2E6E6;">
    <div class="stat-item">
        <span class="stat-number" style="color: #1F6F78;"><?php echo count($parks); ?></span>
        <span class="stat-label" style="color: #666;">Total Parks</span>
    </div>
    <div class="stat-item">
        <span class="stat-number" style="color: #1F6F78;"><?php echo count(array_filter($parks, fn($p) => ($p['has_transit'] ?? '') === 'yes')); ?></span>
        <span class="stat-label" style="color: #666;">With Transit</span>
    </div>
    <div class="stat-item">
        <span class="stat-number" style="color: #1F6F78;"><?php echo count(array_filter($parks, fn($p) => ($p['has_crater'] ?? '') === 'yes')); ?></span>
        <span class="stat-label" style="color: #666;">With Crater</span>
    </div>
</div>
<?php endif; ?>

<!-- Tip with Chocolate -->
<div class="tip-simple" style="background: #F6F8F8; border-color: #E2E6E6;">
    <i data-lucide="info" style="color: #1F6F78;"></i>
    <span style="color: #2B1F1A;">Tip: Set entry fees first, then add transit/crater fees if applicable</span>
</div>

<!-- Add Modal -->
<div id="addParkModal" class="modal">
    <div class="modal-content" style="background: white;">
        <div class="modal-header" style="border-bottom-color: #E2E6E6;">
            <h2 style="color: #2B1F1A;">Add Park</h2>
            <button class="close-btn" onclick="toggleModal('addParkModal')">
                <i data-lucide="x" style="color: #666;"></i>
            </button>
        </div>
        
        <form id="addParkForm" onsubmit="return savePark(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Park Name</label>
                    <input type="text" name="name" class="form-input" placeholder="e.g., Serengeti National Park" required style="border-color: #E2E6E6;">
                </div>
                
                <div class="form-group">
                    <label class="form-label" style="color: #2B1F1A;">Description <span style="color: #666;">(optional)</span></label>
                    <textarea name="description" rows="2" class="form-input" placeholder="Brief description..." style="border-color: #E2E6E6;"></textarea>
                </div>
                
                <div class="checkbox-group">
                    <label class="checkbox-label" style="color: #2B1F1A;">
                        <input type="checkbox" name="has_transit" value="yes" style="accent-color: #1F6F78;">
                        <span>Has transit fees</span>
                    </label>
                </div>
                
                <div class="checkbox-group">
                    <label class="checkbox-label" style="color: #2B1F1A;">
                        <input type="checkbox" name="has_crater" value="yes" style="accent-color: #1F6F78;">
                        <span>Has crater fee</span>
                    </label>
                </div>
            </div>
            
            <div class="modal-footer" style="border-top-color: #E2E6E6;">
                <button type="button" class="btn-outline" onclick="toggleModal('addParkModal')" style="border-color: #E2E6E6; color: #2B1F1A;">Cancel</button>
                <button type="submit" class="btn-primary" style="background: #1F6F78; color: white;">Save Park</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="modal modal-sm">
    <div class="modal-content" style="background: white;">
        <div class="modal-body text-center" style="padding: 32px;">
            <i data-lucide="alert-triangle" class="warning-icon" style="color: #B33E3E; width: 48px; height: 48px; margin-bottom: 16px;"></i>
            <h3 style="color: #2B1F1A; margin-bottom: 8px;">Delete park?</h3>
            <p class="modal-text" style="color: #666;">Parks used in quotes cannot be deleted.</p>
            
            <div class="modal-actions" style="margin-top: 24px;">
                <button class="btn-outline" onclick="toggleDeleteModal(false)" style="border-color: #E2E6E6; color: #2B1F1A;">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    <input type="hidden" id="deleteParkId" name="id">
                    <button type="submit" class="btn-danger" style="background: #B33E3E; color: white; border: none;">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Additional Styles -->
<style>
/* Stats Row */
.stats-row {
    display: flex;
    justify-content: space-around;
    padding: 16px;
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    margin-bottom: 16px;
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

/* Fee Preview */
.fee-preview {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px dashed #E2E6E6;
    font-size: 13px;
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.fee-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

.fee-dot {
    width: 6px;
    height: 6px;
    border-radius: 6px;
    background: #1F6F78;
}

.fee-amount {
    font-weight: 600;
    color: #1F6F78;
}

/* Status Tag */
.status-tag {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
}

/* Reuse styles from extras */
.header-simple, .back-link, .btn-chocolate, .page-info,
.search-wrapper, .search-icon, .search-input-simple,
.filter-row, .filter-pill, .list-container, .list-item,
.item-row, .item-info, .item-icon, .item-details, .item-title,
.item-tags, .tag, .item-description, .item-actions, .icon-btn,
.item-menu, .text-danger, .tip-simple, .empty-state-simple,
.empty-icon, .empty-text, .examples-row, .example-tag,
.modal, .modal-content, .modal-header, .close-btn, .modal-body,
.modal-footer, .form-group, .form-label, .form-input,
.checkbox-group, .checkbox-label, .btn-primary, .btn-outline,
.btn-danger, .hidden, .desktop-only {
    /* Styles are already defined in the HTML above */
}

/* Animation */
@keyframes slideUp {
    from {
        transform: translateY(100%);
    }
    to {
        transform: translateY(0);
    }
}
</style>

<script>
let currentFilter = 'all';

// Load fee previews on page load
document.addEventListener('DOMContentLoaded', function() {
    loadAllFeePreviews();
    setupFilterAndSearch();
    
    // Close menus when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.item-actions')) {
            document.querySelectorAll('.item-menu').forEach(menu => {
                menu.classList.add('hidden');
            });
        }
    });
    
    lucide.createIcons();
});

function setupFilterAndSearch() {
    const searchInput = document.getElementById('searchParks');
    if (searchInput) {
        let timer;
        searchInput.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(filterItems, 300);
        });
    }
}

async function loadAllFeePreviews() {
    const parkItems = document.querySelectorAll('.list-item');
    
    for (const item of parkItems) {
        const parkId = item.dataset.id;
        await loadFeePreview(parkId);
    }
}

async function loadFeePreview(parkId) {
    const previewEl = document.getElementById(`fee-preview-${parkId}`);
    if (!previewEl) return;
    
    try {
        const response = await fetch(`index.php?action=get_park_fees&id=${parkId}`);
        const data = await response.json();
        
        if (data.success && data.data.fees) {
            let html = '';
            const fees = data.data.fees.slice(0, 3);
            
            fees.forEach(fee => {
                const type = fee.fee_type.charAt(0).toUpperCase() + fee.fee_type.slice(1);
                html += `
                    <div class="fee-item">
                        <span class="fee-dot"></span>
                        <span>${type}: $${parseFloat(fee.amount).toFixed(0)}</span>
                    </div>
                `;
            });
            
            if (data.data.fees.length > 3) {
                html += `<span style="color: #666;">+${data.data.fees.length - 3} more</span>`;
            }
            
            previewEl.innerHTML = html || '<span style="color: #666;">No fees set</span>';
        } else {
            previewEl.innerHTML = '<span style="color: #666;">No fees set</span>';
        }
    } catch (error) {
        previewEl.innerHTML = '<span style="color: #666;">Error loading fees</span>';
    }
}

function toggleItemMenu(id) {
    const menu = document.getElementById(`menu-${id}`);
    if (menu) {
        menu.classList.toggle('hidden');
        
        // Close other menus
        document.querySelectorAll('.item-menu').forEach(m => {
            if (m.id !== `menu-${id}`) {
                m.classList.add('hidden');
            }
        });
    }
}

function setFilter(filter) {
    currentFilter = filter;
    
    document.querySelectorAll('.filter-pill').forEach(pill => {
        pill.classList.remove('active');
        if (pill.dataset.filter === filter) {
            pill.classList.add('active');
        }
    });
    
    filterItems();
}

function filterItems() {
    const searchTerm = document.getElementById('searchParks')?.value.toLowerCase() || '';
    const items = document.querySelectorAll('.list-item');
    
    items.forEach(item => {
        let show = true;
        
        if (currentFilter !== 'all') {
            if (currentFilter === 'active') {
                if (item.dataset.status !== 'active') show = false;
            } else if (currentFilter === 'inactive') {
                if (item.dataset.status !== 'inactive') show = false;
            } else if (currentFilter === 'transit') {
                if (item.dataset.transit !== 'yes') show = false;
            } else if (currentFilter === 'crater') {
                if (item.dataset.crater !== 'yes') show = false;
            }
        }
        
        if (searchTerm && !item.dataset.name.includes(searchTerm)) {
            show = false;
        }
        
        item.style.display = show ? 'block' : 'none';
    });
}

// Modal functions
function toggleModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.toggle('show');
        document.body.style.overflow = modal.classList.contains('show') ? 'hidden' : '';
    }
}

function toggleDeleteModal(show) {
    const modal = document.getElementById('deleteModal');
    if (show) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    } else {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }
}

// Save park
async function savePark(event) {
    event.preventDefault();
    showLoader();
    
    const form = event.target;
    const formData = new FormData(form);
    
    if (!formData.has('has_transit')) formData.append('has_transit', 'no');
    if (!formData.has('has_crater')) formData.append('has_crater', 'no');
    
    try {
        const response = await fetch('index.php?action=create_park', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            toggleModal('addParkModal');
            form.reset();
            showNotification('success', 'Park added successfully');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification('error', data.message || 'Failed to add park');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to add park');
    } finally {
        hideLoader();
    }
}

// Delete park
function deletePark(id) {
    document.getElementById('deleteParkId').value = id;
    toggleDeleteModal(true);
}

document.getElementById('deleteForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const id = document.getElementById('deleteParkId').value;
    showLoader();
    toggleDeleteModal(false);
    
    try {
        const response = await fetch(`index.php?action=delete_park&id=${id}`, {
            method: 'POST'
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Park deleted');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification('error', data.message || 'Failed to delete');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to delete');
    } finally {
        hideLoader();
    }
});

// Helper functions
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

function editPark(id) {
    window.location.href = `index.php?action=edit_park&id=${id}`;
}

function loadParkFees(id) {
    window.location.href = `index.php?action=park_fees&id=${id}`;
}

function duplicatePark(id) {
    window.location.href = `index.php?action=duplicate_park&id=${id}`;
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>