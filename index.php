<?php
// Start session
session_start();
 require_once __DIR__ . '/includes/Logger.php';
 
// Define application root
define('APP_ROOT', dirname(__FILE__));

// Auto-load classes
spl_autoload_register(function ($class) {
    $prefixes = [
        'Config\\' => 'config/',
        'Controllers\\' => 'controllers/',
        'Models\\' => 'models/',
        'Services\\' => 'services/',
        'Includes\\' => 'includes/',
        'Core\\' => 'core/'
    ];
    
    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) === 0) {
            $relative_class = substr($class, $len);
            $file = APP_ROOT . '/' . $base_dir . str_replace('\\', '/', $relative_class) . '.php';
            
            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    }
});

// Get action from URL
$action = $_GET['action'] ?? 'login';
$id = $_GET['id'] ?? null;

// Route definitions
$routes = [
    // ========== AUTHENTICATION ROUTES ==========
    'login' => ['controller' => 'AuthController', 'method' => 'login'],
    'logout' => ['controller' => 'AuthController', 'method' => 'logout'],
    'register' => ['controller' => 'AuthController', 'method' => 'register'],
    'forgot_password' => ['controller' => 'AuthController', 'method' => 'forgotPassword'],
    'reset_password' => ['controller' => 'AuthController', 'method' => 'resetPassword'],
    
    // ========== DASHBOARD ROUTES ==========
    'dashboard' => ['controller' => 'DashboardController', 'method' => 'index'],
    'dashboard_stats' => ['controller' => 'DashboardController', 'method' => 'stats'],

    // ========== QUOTE ROUTES ==========
    'create_quote' => ['controller' => 'QuoteController', 'method' => 'create'],
    'preview_quote' => ['controller' => 'QuoteController', 'method' => 'previewQuote'],
    'view_quote' => ['controller' => 'QuoteController', 'method' => 'view'],
    'save_quote' => ['controller' => 'QuoteController', 'method' => 'save'],
    'edit_quote' => ['controller' => 'QuoteController', 'method' => 'edit'],
    'list_quotes' => ['controller' => 'QuoteController', 'method' => 'list'],
    'delete_quote' => ['controller' => 'QuoteController', 'method' => 'delete'],
    'duplicate_quote' => ['controller' => 'QuoteController', 'method' => 'duplicate'],
    'export_quote' => ['controller' => 'QuoteController', 'method' => 'export'],
    
    // ========== PARK ROUTES ==========
    'manage_parks' => ['controller' => 'ParkController', 'method' => 'index'],
    'create_park' => ['controller' => 'ParkController', 'method' => 'create'],
    'edit_park' => ['controller' => 'ParkController', 'method' => 'edit'],
    'view_park' => ['controller' => 'ParkController', 'method' => 'view'],
    'delete_park' => ['controller' => 'ParkController', 'method' => 'delete'],
    'manage_park_fees' => ['controller' => 'ParkController', 'method' => 'manageFees'],
    'get_park_fees' => ['controller' => 'ParkController', 'method' => 'apiGetPark'],
    'get_park_fees_history' => ['controller' => 'ParkController', 'method' => 'apiGetFeeHistory'],
    'manage_crater_fee' => ['controller' => 'ParkController', 'method' => 'manageCraterFee'],
    'parks_stats' => ['controller' => 'ParkController', 'method' => 'stats'],
    'export_parks' => ['controller' => 'ParkController', 'method' => 'export'],
    'search_parks' => ['controller' => 'ParkController', 'method' => 'search'],
    
    // ========== ACCOMMODATION ROUTES ==========
    'manage_accommodations' => ['controller' => 'AccommodationController', 'method' => 'index'],
    'list_accommodations_json' => ['controller' => 'AccommodationController', 'method' => 'listJson'],
    'create_accommodation' => ['controller' => 'AccommodationController', 'method' => 'create'],
    'edit_accommodation' => ['controller' => 'AccommodationController', 'method' => 'edit'],
    'update_accommodation' => ['controller' => 'AccommodationController', 'method' => 'update'],
    'delete_accommodation' => ['controller' => 'AccommodationController', 'method' => 'delete'],
    'manage_accommodation_rates' => ['controller' => 'AccommodationController', 'method' => 'manageRates'],
    'save_accommodation_rate' => ['controller' => 'AccommodationController', 'method' => 'addRate'],
    'delete_accommodation_rate' => ['controller' => 'AccommodationController', 'method' => 'deleteRate'],
    'view_accommodation' => ['controller' => 'AccommodationController', 'method' => 'view'],
    
    // ========== EXTRA ROUTES ==========
    'manage_extras' => ['controller' => 'ExtraController', 'method' => 'index'],
    'create_extra' => ['controller' => 'ExtraController', 'method' => 'create'],
    'edit_extra' => ['controller' => 'ExtraController', 'method' => 'edit'],
    'delete_extra' => ['controller' => 'ExtraController', 'method' => 'delete'],
    'view_extra' => ['controller' => 'ExtraController', 'method' => 'view'],
    
    // ========== USER ROUTES ==========
    'manage_users' => ['controller' => 'UserController', 'method' => 'index'],
    'create_user' => ['controller' => 'UserController', 'method' => 'create'],
    'edit_user' => ['controller' => 'UserController', 'method' => 'edit'],
    'delete_user' => ['controller' => 'UserController', 'method' => 'delete'],
    'view_user' => ['controller' => 'UserController', 'method' => 'view'],
    'profile' => ['controller' => 'UserController', 'method' => 'profile'],
    'change_password' => ['controller' => 'UserController', 'method' => 'changePassword'],
    
    // ========== PRICING ROUTES ==========
    'manage_staff' => ['controller' => 'StaffController', 'method' => 'index'],
    'create_staff' => ['controller' => 'StaffController', 'method' => 'create'],
    'edit_staff' => ['controller' => 'StaffController', 'method' => 'edit'],
    'update_staff' => ['controller' => 'StaffController', 'method' => 'update'],
    'delete_staff' => ['controller' => 'StaffController', 'method' => 'delete'],
    'manage_vehicle' => ['controller' => 'VehicleController', 'method' => 'index'],
    'create_vehicle' => ['controller' => 'VehicleController', 'method' => 'create'],
    'edit_vehicle' => ['controller' => 'VehicleController', 'method' => 'edit'],
    'update_park_fee' => ['controller' => 'PricingController', 'method' => 'updateParkFee'],
    'update_crater_fee' => ['controller' => 'PricingController', 'method' => 'updateCraterFee'],
    'update_vehicle_cost' => ['controller' => 'PricingController', 'method' => 'updateVehicleCost'],
    'update_staff_cost' => ['controller' => 'PricingController', 'method' => 'updateStaffCost'],
    'pricing_history' => ['controller' => 'PricingController', 'method' => 'history'],
    
    // ========== REPORT ROUTES ==========
    'reports' => ['controller' => 'ReportController', 'method' => 'index'],
    'report_quotes' => ['controller' => 'ReportController', 'method' => 'quotes'],
    'report_revenue' => ['controller' => 'ReportController', 'method' => 'revenue'],
    'report_parks' => ['controller' => 'ReportController', 'method' => 'parks'],
    'report_accommodations' => ['controller' => 'ReportController', 'method' => 'accommodations'],
    'report_extras' => ['controller' => 'ReportController', 'method' => 'extras'],
    'export_report' => ['controller' => 'ReportController', 'method' => 'export'],
    'custom_report' => ['controller' => 'ReportController', 'method' => 'custom'],
    
    // ========== SETTING ROUTES ==========
    'settings' => ['controller' => 'SettingController', 'method' => 'index'],
    'update_settings' => ['controller' => 'SettingController', 'method' => 'update'],
    'backup_database' => ['controller' => 'SettingController', 'method' => 'backupDatabase'],
    'restore_database' => ['controller' => 'SettingController', 'method' => 'restoreDatabase'],
    'system_logs' => ['controller' => 'SettingController', 'method' => 'systemLogs'],
    'clear_cache' => ['controller' => 'SettingController', 'method' => 'clearCache'],
    
    // ========== API ROUTES ==========
    // Park API
    'api_parks' => ['controller' => 'ApiController', 'method' => 'getParks'],
    'api_get_park' => ['controller' => 'ParkController', 'method' => 'apiGetPark'],
    'api_search_parks' => ['controller' => 'ParkController', 'method' => 'apiSearch'],
    
    // Accommodation API
    'api_accommodations' => ['controller' => 'ApiController', 'method' => 'getAccommodations'],
    'api_accommodation_rates' => ['controller' => 'ApiController', 'method' => 'getAccommodationRates'],
    
    // Extra API
    
    // Quote API
    'api_calculate' => ['controller' => 'ApiController', 'method' => 'calculate'],
    'api_quick_quote' => ['controller' => 'ApiController', 'method' => 'quickQuote'],
    'api_quote_details' => ['controller' => 'ApiController', 'method' => 'getQuoteDetails'],
    
    // User API
    'api_users' => ['controller' => 'ApiController', 'method' => 'getUsers'],
    'api_check_email' => ['controller' => 'ApiController', 'method' => 'checkEmail'],
    
    // Report API
    'api_revenue_data' => ['controller' => 'ApiController', 'method' => 'getRevenueData'],
    'api_popular_items' => ['controller' => 'ApiController', 'method' => 'getPopularItems'],
];

// Handle the request
if (isset($routes[$action])) {
    $route = $routes[$action];
    $controllerName = "Controllers\\" . $route['controller'];
    $method = $route['method'];
    
    try {
        // Check if controller file exists
        $controllerFile = APP_ROOT . '/controllers/' . $route['controller'] . '.php';
        if (!file_exists($controllerFile)) {
            throw new Exception("Controller file not found: $controllerFile");
        }
        
        // Check if class exists
        if (!class_exists($controllerName)) {
            throw new Exception("Controller class not found: $controllerName");
        }
        
        // Create controller instance
        $controller = new $controllerName();
        
        // Check if method exists
        if (!method_exists($controller, $method)) {
            throw new Exception("Method $method not found in controller $controllerName");
        }
        
        // Call method with ID if provided
        if ($id !== null) {
            // Validate ID is numeric
            if (!is_numeric($id)) {
                throw new Exception("Invalid ID parameter: $id");
            }
            $controller->$method((int)$id);
        } else {
            $controller->$method();
        }
        
    } catch (Exception $e) {
        // Handle errors gracefully
        error_log("Error in index.php: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        
        // Log additional context
        error_log("Action: $action, Controller: $controllerName, Method: $method, ID: $id");
        
        // Show error page
        $this->showErrorPage($e->getMessage(), $action);
    }
} else {
    // 404 page - using Halfmoon
    $this->showErrorPage("The page you are looking for doesn't exist or has been moved.", $action, true);
    exit;
}

/**
 * Display error page
 */
function showErrorPage(string $message, string $action = '', bool $is404 = false): void {
    $pageTitle = $is404 ? '404 Not Found' : 'Error';
    require __DIR__ . '/views/layouts/header.php';
    ?>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6">
                <div class="card card-elegant">
                    <div class="card-body text-center p-50">
                        <div class="mb-40">
                            <?php if ($is404): ?>
                                <i class="fas fa-map-signs fa-5x text-warning mb-30"></i>
                                <h1 class="display-1 text-warning mb-20">404</h1>
                                <h3 class="mb-20">Page Not Found</h3>
                                <p class="text-muted mb-30">
                                    <?php echo htmlspecialchars($message); ?>
                                </p>
                            <?php else: ?>
                                <i class="fas fa-exclamation-triangle fa-5x text-danger mb-30"></i>
                                <h1 class="display-1 text-danger mb-20">Error</h1>
                                <h3 class="mb-20">Something Went Wrong</h3>
                                <p class="text-muted mb-30">
                                    An error occurred while processing your request.
                                </p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="alert <?php echo $is404 ? 'alert-info' : 'alert-danger'; ?>">
                            <i class="fas <?php echo $is404 ? 'fa-info-circle' : 'fa-bug'; ?> mr-10"></i>
                            <strong><?php echo $is404 ? 'Requested Action:' : 'Error Details:'; ?></strong> 
                            <?php echo htmlspecialchars($is404 ? $action : $message); ?>
                        </div>
                        
                        <div class="mt-40">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="index.php?action=dashboard" class="btn btn-gradient btn-lg">
                                    <i class="fas fa-home mr-10"></i>
                                    Return to Dashboard
                                </a>
                                <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg ml-10">
                                    <i class="fas fa-arrow-left mr-10"></i>
                                    Go Back
                                </a>
                            <?php else: ?>
                                <a href="index.php?action=login" class="btn btn-gradient btn-lg">
                                    <i class="fas fa-sign-in-alt mr-10"></i>
                                    Go to Login
                                </a>
                                <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg ml-10">
                                    <i class="fas fa-arrow-left mr-10"></i>
                                    Go Back
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (!$is404 && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <div class="mt-30">
                            <button onclick="toggleDebugInfo()" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-bug mr-5"></i>
                                Toggle Debug Info
                            </button>
                            <div id="debugInfo" style="display: none; margin-top: 20px;">
                                <div class="alert alert-dark text-left">
                                    <h6>Debug Information:</h6>
                                    <pre class="mb-0"><?php 
                                        echo "Action: " . htmlspecialchars($action) . "\n";
                                        echo "Controller: " . htmlspecialchars($route['controller'] ?? 'N/A') . "\n";
                                        echo "Method: " . htmlspecialchars($method ?? 'N/A') . "\n";
                                        echo "ID: " . htmlspecialchars($id ?? 'N/A') . "\n";
                                        echo "Session ID: " . session_id() . "\n";
                                        echo "User ID: " . ($_SESSION['user_id'] ?? 'Not logged in') . "\n";
                                        echo "User Role: " . ($_SESSION['user_role'] ?? 'N/A') . "\n";
                                        echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "\n";
                                        echo "Request URI: " . $_SERVER['REQUEST_URI'] . "\n";
                                    ?></pre>
                                </div>
                            </div>
                        </div>
                        <script>
                        function toggleDebugInfo() {
                            var debugInfo = document.getElementById('debugInfo');
                            debugInfo.style.display = debugInfo.style.display === 'none' ? 'block' : 'none';
                        }
                        </script>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    require __DIR__ . '/views/layouts/footer.php';
    exit;
}