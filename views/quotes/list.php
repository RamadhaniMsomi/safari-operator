<?php
$pageTitle = 'Quotes';
require __DIR__ . '/../layouts/header.php';
?>

<div class="quotes-container">
    <!-- Header -->
    <div class="quotes-header">
        <div class="header-left">
            <a href="index.php?action=dashboard" class="back-link">
                <i data-lucide="arrow-left" style="color: #2B1F1A;"></i>
                <span style="color: #2B1F1A;">Dashboard</span>
            </a>
        </div>
        <div class="header-title">
            <p style="color: #666;">Manage and track all your safari quotes</p>
        </div>
        <div class="header-actions">
            <a href="index.php?action=create_quote" class="btn-primary" style="background: #1F6F78;">
                <i data-lucide="plus" style="color: white;"></i>
                <span>New Quote</span>
            </a>
        </div>
    </div>

    <!-- Tip Banner -->
    <div class="tip-banner" style="background: #F6F8F8; border-color: #E2E6E6;">
        <i data-lucide="info" style="color: #1F6F78;"></i>
        <span style="color: #2B1F1A;">Use the filters below to find specific quotes. Click on any quote to view details.</span>
    </div>

    <!-- Filters Card -->
    <div class="filters-card" style="border-color: #E2E6E6;">
        <div class="filters-header" style="border-bottom-color: #E2E6E6;">
            <i data-lucide="filter" style="color: #1F6F78;"></i>
            <h3 style="color: #2B1F1A;">Filter Quotes</h3>
        </div>
        <div class="filters-body">
            <div class="filters-grid">
                <!-- Status Filter -->
                <div class="filter-group">
                    <label class="filter-label" style="color: #2B1F1A;">
                        <i data-lucide="circle" style="color: #1F6F78;"></i>
                        Status
                    </label>
                    <select class="filter-select" id="filterStatus" onchange="filterQuotes()" style="border-color: #E2E6E6;">
                        <option value="">All Statuses</option>
                        <option value="draft">Draft</option>
                        <option value="sent">Sent</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>

                <!-- Client Filter -->
                <div class="filter-group">
                    <label class="filter-label" style="color: #2B1F1A;">
                        <i data-lucide="user" style="color: #1F6F78;"></i>
                        Client Name
                    </label>
                    <input type="text" class="filter-input" id="filterClient" placeholder="Search by client..." onkeyup="filterQuotes()" style="border-color: #E2E6E6;">
                </div>

                <!-- Date Range -->
                <div class="filter-group">
                    <label class="filter-label" style="color: #2B1F1A;">
                        <i data-lucide="calendar" style="color: #1F6F78;"></i>
                        From Date
                    </label>
                    <input type="date" class="filter-input" id="filterDateFrom" onchange="filterQuotes()" style="border-color: #E2E6E6;">
                </div>

                <div class="filter-group">
                    <label class="filter-label" style="color: #2B1F1A;">
                        <i data-lucide="calendar" style="color: #1F6F78;"></i>
                        To Date
                    </label>
                    <input type="date" class="filter-input" id="filterDateTo" onchange="filterQuotes()" style="border-color: #E2E6E6;">
                </div>
            </div>

            <!-- Active Filters -->
            <div class="active-filters" id="activeFilters" style="display: none;">
                <span style="color: #666;">Active filters:</span>
                <button class="clear-filters" onclick="clearFilters()" style="color: #1F6F78;">
                    <i data-lucide="x"></i> Clear all
                </button>
            </div>
        </div>
    </div>

    <!-- Quotes Grid -->
    <div id="quotesGrid" class="quotes-grid">
        <?php if (empty($quotes)): ?>
            <!-- Empty State -->
            <div class="empty-state" style="border-color: #E2E6E6;">
                <div class="empty-icon" style="background: #F6F8F8;">
                    <i data-lucide="file-text" style="color: #1F6F78;"></i>
                </div>
                <h3 style="color: #2B1F1A;">No quotes yet</h3>
                <p class="empty-text" style="color: #666;">Create your first safari quote to get started</p>
                <a href="index.php?action=create_quote" class="btn-primary" style="background: #1F6F78;">
                    <i data-lucide="plus"></i>
                    New Quote
                </a>
                
                <!-- Quick Tips -->
                <div class="quick-tips">
                    <div class="tip-item">
                        <i data-lucide="lightbulb" style="color: #1F6F78;"></i>
                        <span>Start by adding trip details</span>
                    </div>
                    <div class="tip-item">
                        <i data-lucide="lightbulb" style="color: #1F6F78;"></i>
                        <span>Add accommodations for each night</span>
                    </div>
                    <div class="tip-item">
                        <i data-lucide="lightbulb" style="color: #1F6F78;"></i>
                        <span>Include vehicles and staff</span>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($quotes as $quote): 
                $statusColors = [
                    'draft' => ['bg' => '#F6F8F8', 'text' => '#666'],
                    'sent' => ['bg' => '#E6F2F3', 'text' => '#1F6F78'],
                    'approved' => ['bg' => '#E6F2F3', 'text' => '#1F6F78'],
                    'rejected' => ['bg' => '#FBE9E9', 'text' => '#B33E3E']
                ];
                $statusColor = $statusColors[$quote['status']] ?? $statusColors['draft'];
            ?>
            <div class="quote-card" 
                 data-quote-id="<?php echo $quote['id']; ?>"
                 data-status="<?php echo $quote['status']; ?>"
                 data-client="<?php echo strtolower($quote['client_name']); ?>"
                 data-date="<?php echo $quote['created_at']; ?>"
                 onclick="viewQuote(<?php echo $quote['id']; ?>)"
                 style="border-color: #E2E6E6;">
                
                <div class="quote-card-header">
                    <div class="quote-id" style="color: #2B1F1A;">
                        #<?php echo str_pad($quote['id'], 5, '0', STR_PAD_LEFT); ?>
                    </div>
                    <span class="quote-status" style="background: <?php echo $statusColor['bg']; ?>; color: <?php echo $statusColor['text']; ?>;">
                        <?php echo ucfirst($quote['status']); ?>
                    </span>
                </div>

                <div class="quote-card-body">
                    <div class="quote-client">
                        <i data-lucide="user" style="color: #1F6F78;"></i>
                        <span style="color: #2B1F1A;"><?php echo htmlspecialchars($quote['client_name']); ?></span>
                    </div>

                    <div class="quote-details">
                        <div class="detail-chip" style="background: #F6F8F8;">
                            <i data-lucide="users" style="color: #1F6F78;"></i>
                            <span><?php echo $quote['number_of_people']; ?> pax</span>
                        </div>
                        <div class="detail-chip" style="background: #F6F8F8;">
                            <i data-lucide="calendar" style="color: #1F6F78;"></i>
                            <span><?php echo $quote['number_of_days']; ?> days</span>
                        </div>
                        <div class="detail-chip" style="background: #F6F8F8;">
                            <i data-lucide="truck" style="color: #1F6F78;"></i>
                            <span><?php echo $quote['number_of_vehicles'] ?? 1; ?> vehicle(s)</span>
                        </div>
                    </div>

                    <div class="quote-date" style="color: #666;">
                        <i data-lucide="clock"></i>
                        <?php echo date('M d, Y', strtotime($quote['created_at'])); ?>
                    </div>
                </div>

                <div class="quote-card-footer">
                    <div class="quote-total">
                        <span style="color: #666;">Total:</span>
                        <span class="total-amount" style="color: #1F6F78;">$<?php echo number_format($quote['total_cost'] ?? 0, 2); ?></span>
                    </div>
                    
                    <div class="quote-actions" onclick="event.stopPropagation()">
                        <a href="index.php?action=view_quote&id=<?php echo $quote['id']; ?>" class="action-btn" style="border-color: #E2E6E6;" title="View">
                            <i data-lucide="eye" style="color: #1F6F78;"></i>
                        </a>
                        <button class="action-btn" onclick="duplicateQuote(<?php echo $quote['id']; ?>)" style="border-color: #E2E6E6;" title="Duplicate">
                            <i data-lucide="copy" style="color: #1F6F78;"></i>
                        </button>
                        <button class="action-btn" onclick="sendQuote(<?php echo $quote['id']; ?>)" style="border-color: #E2E6E6;" title="Send to client">
                            <i data-lucide="send" style="color: #1F6F78;"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Results Info -->
    <?php if (!empty($quotes)): ?>
    <div class="results-info" style="color: #666;">
        <span id="visibleCount"><?php echo count($quotes); ?></span> quotes shown
    </div>
    <?php endif; ?>
</div>

<style>
.quotes-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px 16px;
}

/* Header */
.quotes-header {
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

.header-actions {
    display: flex;
    gap: 12px;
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

/* Filters Card */
.filters-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    margin-bottom: 24px;
    overflow: hidden;
}

.filters-header {
    padding: 16px 20px;
    border-bottom: 1px solid #E2E6E6;
    display: flex;
    align-items: center;
    gap: 10px;
}

.filters-header i {
    width: 18px;
    height: 18px;
    color: #1F6F78;
}

.filters-header h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    color: #2B1F1A;
}

.filters-body {
    padding: 20px;
}

.filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 16px;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.filter-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 500;
    color: #2B1F1A;
}

.filter-label i {
    width: 14px;
    height: 14px;
    color: #1F6F78;
}

.filter-input, .filter-select {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #E2E6E6;
    border-radius: 10px;
    font-size: 13px;
    color: #2B1F1A;
    background: white;
    transition: all 0.15s ease;
}

.filter-input:focus, .filter-select:focus {
    outline: none;
    border-color: #1F6F78;
    box-shadow: 0 0 0 3px rgba(31, 111, 120, 0.1);
}

.filter-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%232B1F1A' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 36px;
}

.active-filters {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 16px;
    border-top: 1px solid #E2E6E6;
    font-size: 13px;
}

.clear-filters {
    display: flex;
    align-items: center;
    gap: 4px;
    background: none;
    border: none;
    color: #1F6F78;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 20px;
}

.clear-filters i {
    width: 14px;
    height: 14px;
}

.clear-filters:active {
    background: #E6F2F3;
}

/* Quotes Grid */
.quotes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
}

.quote-card {
    background: white;
    border: 1px solid #E2E6E6;
    border-radius: 16px;
    padding: 16px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.quote-card:hover {
    border-color: #1F6F78;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.quote-card:active {
    transform: translateY(0);
}

.quote-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.quote-id {
    font-size: 14px;
    font-weight: 600;
    color: #2B1F1A;
}

.quote-status {
    font-size: 11px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 20px;
    text-transform: uppercase;
}

.quote-card-body {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.quote-client {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 15px;
}

.quote-client i {
    width: 16px;
    height: 16px;
    color: #1F6F78;
}

.quote-details {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.detail-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
    background: #F6F8F8;
    color: #2B1F1A;
}

.detail-chip i {
    width: 12px;
    height: 12px;
    color: #1F6F78;
}

.quote-date {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    color: #666;
}

.quote-date i {
    width: 12px;
    height: 12px;
}

.quote-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 12px;
    border-top: 1px solid #E2E6E6;
}

.quote-total {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
}

.total-amount {
    font-weight: 700;
    font-size: 16px;
    color: #1F6F78;
}

.quote-actions {
    display: flex;
    gap: 4px;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #E2E6E6;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
    text-decoration: none;
}

.action-btn:active {
    background: #E6F2F3;
}

.action-btn i {
    width: 16px;
    height: 16px;
    color: #1F6F78;
}

/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 48px 24px;
    background: white;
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

.quick-tips {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    justify-content: center;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #E2E6E6;
}

.tip-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #666;
}

.tip-item i {
    width: 16px;
    height: 16px;
    color: #1F6F78;
}

/* Results Info */
.results-info {
    text-align: center;
    font-size: 13px;
    color: #666;
    padding: 16px 0;
}

/* Buttons */
.btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 20px;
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

/* Responsive */
@media (max-width: 768px) {
    .quotes-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
    }
    
    .quotes-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-tips {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<script>
let allQuotes = <?php echo json_encode($quotes ?? []); ?>;

// Filter quotes
function filterQuotes() {
    const status = document.getElementById('filterStatus').value.toLowerCase();
    const client = document.getElementById('filterClient').value.toLowerCase();
    const dateFrom = document.getElementById('filterDateFrom').value;
    const dateTo = document.getElementById('filterDateTo').value;
    
    const cards = document.querySelectorAll('.quote-card');
    let visibleCount = 0;
    
    cards.forEach(card => {
        let show = true;
        
        // Status filter
        if (status && card.dataset.status !== status) {
            show = false;
        }
        
        // Client filter
        if (client && !card.dataset.client.includes(client)) {
            show = false;
        }
        
        // Date filters
        if (dateFrom || dateTo) {
            const cardDate = new Date(card.dataset.date);
            if (dateFrom && new Date(dateFrom) > cardDate) show = false;
            if (dateTo && new Date(dateTo) < cardDate) show = false;
        }
        
        card.style.display = show ? 'block' : 'none';
        if (show) visibleCount++;
    });
    
    // Update visible count
    const countEl = document.getElementById('visibleCount');
    if (countEl) countEl.textContent = visibleCount;
    
    // Show/hide active filters
    const activeFilters = document.getElementById('activeFilters');
    if (status || client || dateFrom || dateTo) {
        activeFilters.style.display = 'flex';
    } else {
        activeFilters.style.display = 'none';
    }
}

// Clear all filters
function clearFilters() {
    document.getElementById('filterStatus').value = '';
    document.getElementById('filterClient').value = '';
    document.getElementById('filterDateFrom').value = '';
    document.getElementById('filterDateTo').value = '';
    filterQuotes();
}

// View quote
function viewQuote(id) {
    window.location.href = `index.php?action=view_quote&id=${id}`;
}

// Duplicate quote
async function duplicateQuote(id) {
    if (!confirm('Duplicate this quote?')) return;
    
    showLoader();
    
    try {
        const response = await fetch(`api/duplicate_quote.php?id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Quote duplicated');
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('error', data.message || 'Failed to duplicate');
        }
    } catch (error) {
        showNotification('error', 'Failed to duplicate quote');
    } finally {
        hideLoader();
    }
}

// Send quote
async function sendQuote(id) {
    if (!confirm('Send this quote to client?')) return;
    
    showLoader();
    
    try {
        const response = await fetch(`api/send_quote.php?id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', 'Quote sent successfully');
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('error', data.message || 'Failed to send');
        }
    } catch (error) {
        showNotification('error', 'Failed to send quote');
    } finally {
        hideLoader();
    }
}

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

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    
    // Set default date range (last 30 days)
    const dateTo = new Date();
    const dateFrom = new Date();
    dateFrom.setDate(dateFrom.getDate() - 30);
    
    document.getElementById('filterDateTo').valueAsDate = dateTo;
    document.getElementById('filterDateFrom').valueAsDate = dateFrom;
    
    filterQuotes();
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>