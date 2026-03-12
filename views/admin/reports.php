<?php
$pageTitle = 'Reports & Analytics';
require __DIR__ . '/../layouts/header.php';

// Get data from controller/backend
$stats = $stats ?? [
    'total_quotes' => 0,
    'total_revenue' => 0,
    'avg_quote_value' => 0,
    'conversion_rate' => 0,
    'most_popular_park' => '-'
];

$revenueData = $revenueByMonth ?? array_fill(1, 12, 0);
$parkPopularity = $parkPopularity ?? [];
$accommodationPopularity = $accommodationPopularity ?? [];
$recentActivity = $recentActivity ?? [];
$topParks = $topParks ?? [];

$currentYear = $currentYear ?? date('Y');
?>

<div class="row">
    <div class="col-12">
        <h2 class="page-title mb-40">
            <i class="fas fa-chart-bar mr-10 text-primary"></i>
            Reports & Analytics
        </h2>
    </div>
</div>

<div class="row mb-40">
    <div class="col-12">
        <div class="card card-elegant">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="reportYear">Year</label>
                            <select class="form-control" id="reportYear">
                                <?php for ($year = date('Y') - 2; $year <= date('Y'); $year++): ?>
                                <option value="<?php echo $year; ?>" <?php echo $year == $currentYear ? 'selected' : ''; ?>>
                                    <?php echo $year; ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="reportType">Report Type</label>
                            <select class="form-control" id="reportType">
                                <option value="overview">Overview</option>
                                <option value="revenue">Revenue Analysis</option>
                                <option value="parks">Park Performance</option>
                                <option value="accommodations">Accommodation Performance</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="exportFormat">Export</label>
                            <select class="form-control" id="exportFormat">
                                <option value="">Select Format</option>
                                <option value="pdf">PDF</option>
                                <option value="excel">Excel</option>
                                <option value="csv">CSV</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-gradient btn-block" id="refreshReportsBtn">
                                <i class="fas fa-sync-alt mr-10"></i>
                                Refresh Reports
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Revenue Chart -->
    <div class="col-lg-8 mb-30">
        <div class="card card-elegant">
            <div class="card-body">
                <h5 class="card-title mb-30">
                    <i class="fas fa-chart-line mr-10 text-primary"></i>
                    Monthly Revenue - <?php echo $currentYear; ?>
                </h5>
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="col-lg-4 mb-30">
        <div class="card card-elegant">
            <div class="card-body">
                <h5 class="card-title mb-30">
                    <i class="fas fa-tachometer-alt mr-10 text-primary"></i>
                    Quick Stats
                </h5>
                
                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Total Quotes</span>
                        <span class="badge badge-primary" id="totalQuotesStat"><?php echo $stats['total_quotes']; ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Total Revenue</span>
                        <span class="badge badge-success" id="totalRevenueStat">$<?php echo number_format($stats['total_revenue'] ?? 0, 0); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Avg. Quote Value</span>
                        <span class="badge badge-info" id="avgQuoteStat">$<?php echo number_format($stats['avg_quote_value'] ?? 0, 0); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Conversion Rate</span>
                        <span class="badge badge-warning" id="conversionRateStat"><?php echo $stats['conversion_rate'] ?? 0; ?>%</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Most Popular Park</span>
                        <span class="badge badge-danger" id="popularParkStat"><?php echo htmlspecialchars($stats['most_popular_park'] ?? '-'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top Parks -->
        <div class="card card-elegant mt-30">
            <div class="card-body">
                <h5 class="card-title mb-30">
                    <i class="fas fa-trophy mr-10 text-primary"></i>
                    Top 5 Parks
                </h5>
                <div id="topParksChart">
                    <?php if (!empty($topParks)): ?>
                        <?php foreach ($topParks as $index => $park): ?>
                        <div class="d-flex justify-content-between align-items-center mb-15 p-10 bg-light rounded">
                            <div class="d-flex align-items-center">
                                <span class="mr-15" style="font-size: 1.5rem;">
                                    <?php echo $index == 0 ? '🥇' : ($index == 1 ? '🥈' : ($index == 2 ? '🥉' : '🏅')); ?>
                                </span>
                                <div>
                                    <strong><?php echo htmlspecialchars($park['park_name'] ?? ''); ?></strong>
                                    <div class="small text-muted"><?php echo $park['quote_count'] ?? 0; ?> quotes</div>
                                </div>
                            </div>
                            <div class="text-primary">
                                $<?php echo number_format($park['total_revenue'] ?? 0, 0); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">No data available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Park Popularity -->
    <div class="col-lg-6 mb-30">
        <div class="card card-elegant">
            <div class="card-body">
                <h5 class="card-title mb-30">
                    <i class="fas fa-tree mr-10 text-primary"></i>
                    Park Popularity
                </h5>
                <div class="chart-container">
                    <canvas id="parkPopularityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Accommodation Performance -->
    <div class="col-lg-6 mb-30">
        <div class="card card-elegant">
            <div class="card-body">
                <h5 class="card-title mb-30">
                    <i class="fas fa-hotel mr-10 text-primary"></i>
                    Accommodation Performance
                </h5>
                <div class="chart-container">
                    <canvas id="accommodationChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activity -->
    <div class="col-12 mb-30">
        <div class="card card-elegant">
            <div class="card-body">
                <h5 class="card-title mb-30">
                    <i class="fas fa-history mr-10 text-primary"></i>
                    Recent Activity
                </h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Activity</th>
                                <th>User</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody id="activityLog">
                            <?php if (!empty($recentActivity)): ?>
                                <?php foreach ($recentActivity as $activity): ?>
                                <tr>
                                    <td>
                                        <small class="text-muted">
                                            <?php echo date('Y-m-d H:i', strtotime($activity['created_at'])); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php
                                        $colorMap = [
                                            'quote_created' => 'primary',
                                            'quote_sent' => 'info',
                                            'quote_approved' => 'success',
                                            'user_login' => 'warning',
                                            'price_updated' => 'danger'
                                        ];
                                        $color = $colorMap[$activity['type']] ?? 'secondary';
                                        ?>
                                        <span class="badge badge-<?php echo $color; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $activity['type'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($activity['user_name'] ?? 'System'); ?></td>
                                    <td><?php echo htmlspecialchars($activity['description'] ?? ''); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-30">
                                        <div class="empty-state">
                                            <i class="fas fa-history fa-2x text-muted mb-20"></i>
                                            <p class="text-muted">No recent activity</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let revenueChart, parkChart, accommodationChart;
let initialRevenueData = <?php echo json_encode($revenueData); ?>;
let initialParkPopularity = <?php echo json_encode($parkPopularity); ?>;
let initialAccommodationPopularity = <?php echo json_encode($accommodationPopularity); ?>;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts with initial data
    updateRevenueChart(initialRevenueData);
    updateParkPopularity(initialParkPopularity);
    updateAccommodationPerformance(initialAccommodationPopularity);
    
    // Add event listeners
    document.getElementById('reportYear').addEventListener('change', loadReports);
    document.getElementById('reportType').addEventListener('change', loadReports);
    document.getElementById('exportFormat').addEventListener('change', exportReport);
    document.getElementById('refreshReportsBtn').addEventListener('click', refreshReports);
});

async function loadReports() {
    const loader = showContentLoader();
    const year = document.getElementById('reportYear').value;
    const reportType = document.getElementById('reportType').value;
    
    try {
        // For now, use current data until API is implemented
        console.log('Loading reports for:', {year, reportType});
        
        // Simulate API call - Replace with actual API endpoint
        const response = await fetch(`/admin/api/get_reports.php?year=${year}&type=${reportType}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        
        if (!response.ok) {
            throw new Error('Failed to fetch reports');
        }
        
        const data = await response.json();
        
        // Update charts and data
        if (data.revenueByMonth) {
            updateRevenueChart(data.revenueByMonth);
        }
        if (data.stats) {
            updateQuickStats(data.stats);
        }
        if (data.parkPopularity) {
            updateParkPopularity(data.parkPopularity);
        }
        if (data.accommodationPopularity) {
            updateAccommodationPerformance(data.accommodationPopularity);
        }
        if (data.recentActivity) {
            updateActivityLog(data.recentActivity);
        }
        if (data.topParks) {
            updateTopParks(data.topParks);
        }
        
    } catch (error) {
        console.error('Error loading reports:', error);
        showNotification('error', 'Failed to load reports. Using cached data.');
    } finally {
        hideContentLoader(loader);
    }
}

function updateRevenueChart(revenueData) {
    const ctx = document.getElementById('revenueChart');
    if (!ctx) return;
    
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const data = months.map((month, index) => revenueData[index + 1] || 0);
    
    if (revenueChart) {
        revenueChart.destroy();
    }
    
    revenueChart = new Chart(ctx.getContext('2d'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Revenue',
                data: data,
                borderColor: 'rgb(108, 99, 255)',
                backgroundColor: 'rgba(108, 99, 255, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Revenue: $${context.parsed.y.toLocaleString()}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
}

function updateQuickStats(stats) {
    const updateElement = (id, value) => {
        const element = document.getElementById(id);
        if (element) element.textContent = value;
    };
    
    updateElement('totalQuotesStat', stats.total_quotes || 0);
    updateElement('totalRevenueStat', `$${(stats.total_revenue || 0).toLocaleString()}`);
    updateElement('avgQuoteStat', `$${(stats.avg_quote_value || 0).toLocaleString()}`);
    updateElement('conversionRateStat', `${(stats.conversion_rate || 0)}%`);
    updateElement('popularParkStat', stats.most_popular_park || '-');
}

function updateParkPopularity(popularityData) {
    const ctx = document.getElementById('parkPopularityChart');
    if (!ctx || !popularityData.length) return;
    
    const labels = popularityData.map(p => p.park_name || p.name || 'Unknown');
    const data = popularityData.map(p => p.quote_count || p.count || 0);
    
    if (parkChart) {
        parkChart.destroy();
    }
    
    parkChart = new Chart(ctx.getContext('2d'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Number of Quotes',
                data: data,
                backgroundColor: 'rgba(108, 99, 255, 0.8)',
                borderColor: 'rgb(108, 99, 255)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

function updateAccommodationPerformance(performanceData) {
    const ctx = document.getElementById('accommodationChart');
    if (!ctx || !performanceData.length) return;
    
    const labels = performanceData.map(p => p.accommodation_name || p.name || 'Unknown');
    const data = performanceData.map(p => p.usage_count || p.count || 0);
    
    if (accommodationChart) {
        accommodationChart.destroy();
    }
    
    accommodationChart = new Chart(ctx.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: [
                    'rgba(108, 99, 255, 0.8)',
                    'rgba(255, 101, 132, 0.8)',
                    'rgba(54, 179, 126, 0.8)',
                    'rgba(255, 171, 0, 0.8)',
                    'rgba(255, 86, 48, 0.8)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right'
                }
            }
        }
    });
}

function updateTopParks(topParks) {
    const container = document.getElementById('topParksChart');
    if (!container) return;
    
    if (!topParks || topParks.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">No data available</p>';
        return;
    }
    
    let html = '';
    topParks.forEach((park, index) => {
        const medal = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '🏅';
        const parkName = park.park_name || park.name || 'Unknown';
        const quoteCount = park.quote_count || park.count || 0;
        const revenue = park.total_revenue || park.revenue || 0;
        
        html += `
            <div class="d-flex justify-content-between align-items-center mb-15 p-10 bg-light rounded">
                <div class="d-flex align-items-center">
                    <span class="mr-15" style="font-size: 1.5rem;">${medal}</span>
                    <div>
                        <strong>${escapeHtml(parkName)}</strong>
                        <div class="small text-muted">${quoteCount} quotes</div>
                    </div>
                </div>
                <div class="text-primary">
                    $${parseFloat(revenue).toLocaleString()}
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function updateActivityLog(activities) {
    const tbody = document.getElementById('activityLog');
    if (!tbody) return;
    
    if (!activities || activities.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4" class="text-center py-30">
                    <div class="empty-state">
                        <i class="fas fa-history fa-2x text-muted mb-20"></i>
                        <p class="text-muted">No recent activity</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    activities.forEach(activity => {
        const iconMap = {
            'quote_created': 'file-invoice-dollar',
            'quote_sent': 'paper-plane',
            'quote_approved': 'check-circle',
            'user_login': 'sign-in-alt',
            'price_updated': 'tags',
            'park_added': 'tree',
            'accommodation_added': 'hotel'
        };
        
        const colorMap = {
            'quote_created': 'primary',
            'quote_sent': 'info',
            'quote_approved': 'success',
            'user_login': 'warning',
            'price_updated': 'danger',
            'park_added': 'secondary',
            'accommodation_added': 'secondary'
        };
        
        const type = activity.type || 'unknown';
        const icon = iconMap[type] || 'bell';
        const color = colorMap[type] || 'secondary';
        const date = activity.created_at ? new Date(activity.created_at).toLocaleString() : 'Unknown';
        
        html += `
            <tr>
                <td>
                    <small class="text-muted">${date}</small>
                </td>
                <td>
                    <span class="badge badge-${color}">
                        <i class="fas fa-${icon} mr-5"></i>
                        ${type.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ')}
                    </span>
                </td>
                <td>${escapeHtml(activity.user_name || 'System')}</td>
                <td>${escapeHtml(activity.description || '')}</td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function refreshReports() {
    loadReports();
    showNotification('success', 'Reports refreshed');
}

function exportReport() {
    const format = document.getElementById('exportFormat').value;
    if (!format) return;
    
    const year = document.getElementById('reportYear').value;
    const type = document.getElementById('reportType').value;
    
    showScreenLoader();
    
    // Create download URL
    const url = `/admin/api/export_report.php?year=${year}&type=${type}&format=${format}`;
    const a = document.createElement('a');
    a.href = url;
    a.download = `Report_${type}_${year}_${Date.now()}.${format}`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    
    hideScreenLoader();
    showNotification('success', `Report exported as ${format.toUpperCase()}`);
    
    // Reset select
    document.getElementById('exportFormat').value = '';
}

// Utility functions
function showContentLoader() {
    const loader = document.createElement('div');
    loader.className = 'loader-overlay';
    loader.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
    document.body.appendChild(loader);
    return loader;
}

function hideContentLoader(loader) {
    if (loader && loader.parentNode) {
        loader.parentNode.removeChild(loader);
    }
}

function showScreenLoader() {
    const loader = document.createElement('div');
    loader.className = 'screen-loader';
    loader.innerHTML = '<div class="spinner-border text-white" role="status"></div>';
    document.body.appendChild(loader);
    return loader;
}

function hideScreenLoader() {
    const loader = document.querySelector('.screen-loader');
    if (loader && loader.parentNode) {
        loader.parentNode.removeChild(loader);
    }
}

function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show`;
    notification.innerHTML = `
        ${message}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    `;
    
    const container = document.querySelector('.notification-container');
    if (!container) {
        const container = document.createElement('div');
        container.className = 'notification-container';
        document.body.appendChild(container);
    }
    
    document.querySelector('.notification-container').appendChild(notification);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 5000);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>