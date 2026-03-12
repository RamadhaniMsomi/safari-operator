<?php
namespace Controllers;

use Includes\Auth;
use Models\Park;
use Models\ParkFee;
use Models\CraterFee;
use Models\Accommodation;
use Models\VehicleCost;
use Models\StaffCost;
use Models\Extra;
use Models\User;
use Models\Report;
use Includes\Validator;

class AdminController {
    private $auth;
    private $parkModel;
    private $parkFeeModel;
    private $craterFeeModel;
    private $accommodationModel;
    private $vehicleCostModel;
    private $staffCostModel;
    private $extraModel;
    private $userModel;
    private $reportModel;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->auth->requireAdmin();
        
        $this->parkModel = new Park();
        $this->parkFeeModel = new ParkFee();
        $this->craterFeeModel = new CraterFee();
        $this->accommodationModel = new Accommodation();
        $this->vehicleCostModel = new VehicleCost();
        $this->staffCostModel = new StaffCost();
        $this->extraModel = new Extra();
        $this->userModel = new User();
        $this->reportModel = new Report();
    }
    
    public function dashboard() {
        // Get statistics
        $quoteModel = new \Models\Quote();
        $stats = [
            'total_quotes' => count($quoteModel->getAll()),
            'total_revenue' => $quoteModel->getTotalRevenue(),
            'active_parks' => count($this->parkModel->getAllActive()),
            'month_revenue' => $this->getCurrentMonthRevenue()
        ];
        
        $recent_quotes = array_slice($quoteModel->getAll(), 0, 5);
        
        $this->render('admin/dashboard', [
            'stats' => $stats,
            'recent_quotes' => $recent_quotes
        ]);
    }
    
    public function pricing() {
        $currentYear = date('Y');
        $parks = $this->parkModel->getAllActive();
        $accommodations = $this->accommodationModel->getAllActive();
        $extras = $this->extraModel->getAllActive();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePricingUpdate();
        }
        
        $this->render('admin/pricing', [
            'currentYear' => $currentYear,
            'parks' => $parks,
            'accommodations' => $accommodations,
            'extras' => $extras,
            'parkFees' => $this->parkFeeModel->getFeesByYear($currentYear),
            'craterFees' => $this->craterFeeModel->getFeesByYear($currentYear),
            'vehicleCosts' => $this->vehicleCostModel->getByYear($currentYear),
            'staffCosts' => $this->staffCostModel->getAllForYear($currentYear),
            'accommodationRates' => $this->accommodationModel->getRatesByYear($currentYear)
        ]);
    }
    
    public function manageParks() {
        $parks = $this->parkModel->getAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            switch ($action) {
                case 'add_park':
                    $this->handleAddPark();
                    break;
                case 'edit_park':
                    $this->handleEditPark();
                    break;
                case 'delete_park':
                    $this->handleDeletePark();
                    break;
            }
        }
        
        $this->render('admin/manage_parks', [
            'parks' => $parks
        ]);
    }
    
    public function manageAccommodations() {
        $accommodations = $this->accommodationModel->getAll();
        $parks = $this->parkModel->getAllActive();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            switch ($action) {
                case 'add_accommodation':
                    $this->handleAddAccommodation();
                    break;
                case 'edit_accommodation':
                    $this->handleEditAccommodation();
                    break;
                case 'delete_accommodation':
                    $this->handleDeleteAccommodation();
                    break;
                case 'add_accommodation_rate':
                    $this->handleAddAccommodationRate();
                    break;
            }
        }
        
        $this->render('admin/manage_accommodations', [
            'accommodations' => $accommodations,
            'parks' => $parks
        ]);
    }
    
    public function manageExtras() {
        $extras = $this->extraModel->getAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            switch ($action) {
                case 'add_extra':
                    $this->handleAddExtra();
                    break;
                case 'edit_extra':
                    $this->handleEditExtra();
                    break;
                case 'delete_extra':
                    $this->handleDeleteExtra();
                    break;
            }
        }
        
        $this->render('admin/manage_extras', [
            'extras' => $extras
        ]);
    }
    
    public function manageUsers() {
        $users = $this->userModel->getAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            switch ($action) {
                case 'add_user':
                    $this->handleAddUser();
                    break;
                case 'edit_user':
                    $this->handleEditUser();
                    break;
                case 'delete_user':
                    $this->handleDeleteUser();
                    break;
            }
        }
        
        $this->render('admin/manage_users', [
            'users' => $users
        ]);
    }
    
    public function reports() {
        $currentYear = date('Y');
        $revenueByMonth = $this->reportModel->getRevenueByMonth($currentYear);
        $parkPopularity = $this->reportModel->getParkPopularity();
        $accommodationPopularity = $this->reportModel->getAccommodationPopularity();
        $extraPopularity = $this->reportModel->getExtraPopularity();
        
        $this->render('admin/reports', [
            'revenueByMonth' => $revenueByMonth,
            'parkPopularity' => $parkPopularity,
            'accommodationPopularity' => $accommodationPopularity,
            'extraPopularity' => $extraPopularity,
            'currentYear' => $currentYear
        ]);
    }
    
    // Private handler methods
    
    private function handlePricingUpdate() {
        $action = $_POST['action'] ?? '';
        $year = $_POST['year'] ?? date('Y');
        
        $errors = Validator::validatePricingData($_POST);
        
        if (!empty($errors)) {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', $errors);
            return;
        }
        
        try {
            switch ($action) {
                case 'update_park_fee':
                    // Deactivate old fee for same park, type, and year
                    $this->parkFeeModel->deactivateOldFees($_POST['park_id'], $_POST['fee_type'], $year);
                    
                    $this->parkFeeModel->create([
                        'park_id' => $_POST['park_id'],
                        'fee_type' => $_POST['fee_type'],
                        'charge_basis' => 'per_person_per_day',
                        'amount' => $_POST['amount'],
                        'effective_year' => $year
                    ]);
                    break;
                    
                case 'update_crater_fee':
                    $this->craterFeeModel->create([
                        'park_id' => $_POST['park_id'],
                        'fee_per_vehicle' => $_POST['fee_per_vehicle'],
                        'effective_year' => $year
                    ]);
                    break;
                    
                case 'update_vehicle_cost':
                    $this->vehicleCostModel->create([
                        'cost_per_vehicle_per_day' => $_POST['cost_per_vehicle_per_day'],
                        'effective_year' => $year
                    ]);
                    break;
                    
                case 'update_staff_cost':
                    $this->staffCostModel->create([
                        'role' => $_POST['role'],
                        'cost_per_day' => $_POST['cost_per_day'],
                        'effective_year' => $year
                    ]);
                    break;
                    
                case 'add_extra':
                    $this->extraModel->create([
                        'name' => $_POST['name'],
                        'category' => $_POST['category'],
                        'charge_basis' => $_POST['charge_basis'],
                        'price' => $_POST['price']
                    ]);
                    break;
                    
                case 'update_accommodation_rate':
                    $this->accommodationModel->createRate([
                        'accommodation_id' => $_POST['accommodation_id'],
                        'year' => $year,
                        'season' => $_POST['season'],
                        'price_per_person_per_night' => $_POST['price'],
                        'includes_meals' => $_POST['includes_meals'] ?? 'yes'
                    ]);
                    break;
            }
            
            $_SESSION['success_message'] = 'Operation completed successfully!';
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error: ' . $e->getMessage();
        }
    }
    
    private function handleAddPark() {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'has_transit', 'has_crater'], $data);
        
        if (empty($errors)) {
            $this->parkModel->create([
                'name' => $data['name'],
                'has_transit' => $data['has_transit'],
                'has_crater' => $data['has_crater']
            ]);
            
            $_SESSION['success_message'] = 'Park added successfully!';
        } else {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', $errors);
        }
    }
    
    private function handleEditPark() {
        $data = Validator::sanitizeArray($_POST);
        $id = (int)$data['park_id'];
        
        $errors = Validator::validateRequired(['name', 'has_transit', 'has_crater', 'status'], $data);
        
        if (empty($errors) && $id > 0) {
            $this->parkModel->update($id, [
                'name' => $data['name'],
                'has_transit' => $data['has_transit'],
                'has_crater' => $data['has_crater'],
                'status' => $data['status']
            ]);
            
            $_SESSION['success_message'] = 'Park updated successfully!';
        } else {
            $_SESSION['error_message'] = 'Validation failed or invalid ID';
        }
    }
    
    private function handleDeletePark() {
        $id = (int)($_POST['park_id'] ?? 0);
        
        if ($id > 0) {
            $this->parkModel->delete($id);
            $_SESSION['success_message'] = 'Park deleted successfully!';
        } else {
            $_SESSION['error_message'] = 'Invalid park ID';
        }
    }
    
    private function handleAddAccommodation() {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'category'], $data);
        
        if (empty($errors)) {
            $this->accommodationModel->create([
                'name' => $data['name'],
                'category' => $data['category'],
                'park_id' => !empty($data['park_id']) ? $data['park_id'] : null
            ]);
            
            $_SESSION['success_message'] = 'Accommodation added successfully!';
        } else {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', $errors);
        }
    }
    
    private function handleEditAccommodation() {
        $data = Validator::sanitizeArray($_POST);
        $id = (int)$data['accommodation_id'];
        
        $errors = Validator::validateRequired(['name', 'category', 'status'], $data);
        
        if (empty($errors) && $id > 0) {
            $this->accommodationModel->update($id, [
                'name' => $data['name'],
                'category' => $data['category'],
                'park_id' => !empty($data['park_id']) ? $data['park_id'] : null,
                'status' => $data['status']
            ]);
            
            $_SESSION['success_message'] = 'Accommodation updated successfully!';
        } else {
            $_SESSION['error_message'] = 'Validation failed or invalid ID';
        }
    }
    
    private function handleDeleteAccommodation() {
        $id = (int)($_POST['accommodation_id'] ?? 0);
        
        if ($id > 0) {
            $this->accommodationModel->delete($id);
            $_SESSION['success_message'] = 'Accommodation deleted successfully!';
        } else {
            $_SESSION['error_message'] = 'Invalid accommodation ID';
        }
    }
    
    private function handleAddAccommodationRate() {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['accommodation_id', 'season', 'price', 'year'], $data);
        
        if (empty($errors)) {
            $this->accommodationModel->createRate([
                'accommodation_id' => $data['accommodation_id'],
                'year' => $data['year'],
                'season' => $data['season'],
                'price_per_person_per_night' => $data['price'],
                'includes_meals' => $data['includes_meals'] ?? 'yes'
            ]);
            
            $_SESSION['success_message'] = 'Accommodation rate added successfully!';
        } else {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', $errors);
        }
    }
    
    private function handleAddExtra() {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'category', 'charge_basis', 'price'], $data);
        
        if (empty($errors)) {
            $this->extraModel->create([
                'name' => $data['name'],
                'category' => $data['category'],
                'charge_basis' => $data['charge_basis'],
                'price' => $data['price']
            ]);
            
            $_SESSION['success_message'] = 'Extra added successfully!';
        } else {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', $errors);
        }
    }
    
    private function handleEditExtra() {
        $data = Validator::sanitizeArray($_POST);
        $id = (int)$data['extra_id'];
        
        $errors = Validator::validateRequired(['name', 'category', 'charge_basis', 'price', 'status'], $data);
        
        if (empty($errors) && $id > 0) {
            $this->extraModel->update($id, [
                'name' => $data['name'],
                'category' => $data['category'],
                'charge_basis' => $data['charge_basis'],
                'price' => $data['price'],
                'status' => $data['status']
            ]);
            
            $_SESSION['success_message'] = 'Extra updated successfully!';
        } else {
            $_SESSION['error_message'] = 'Validation failed or invalid ID';
        }
    }
    
    private function handleDeleteExtra() {
        $id = (int)($_POST['extra_id'] ?? 0);
        
        if ($id > 0) {
            $this->extraModel->delete($id);
            $_SESSION['success_message'] = 'Extra deleted successfully!';
        } else {
            $_SESSION['error_message'] = 'Invalid extra ID';
        }
    }
    
    private function handleAddUser() {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'email', 'role'], $data);
        
        if (empty($errors)) {
            // Check if email exists
            $existingUser = $this->userModel->getByEmail($data['email']);
            if ($existingUser) {
                $_SESSION['error_message'] = 'Email already exists!';
                return;
            }
            
            $this->userModel->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role']
            ]);
            
            $_SESSION['success_message'] = 'User added successfully!';
        } else {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', $errors);
        }
    }
    
    private function handleEditUser() {
        $data = Validator::sanitizeArray($_POST);
        $id = (int)$data['user_id'];
        
        $errors = Validator::validateRequired(['name', 'email', 'role', 'status'], $data);
        
        if (empty($errors) && $id > 0) {
            $this->userModel->update($id, [
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'status' => $data['status']
            ]);
            
            $_SESSION['success_message'] = 'User updated successfully!';
        } else {
            $_SESSION['error_message'] = 'Validation failed or invalid ID';
        }
    }
    
    private function handleDeleteUser() {
        $id = (int)($_POST['user_id'] ?? 0);
        
        if ($id > 0) {
            // Don't allow deleting yourself
            if ($id == $_SESSION['user_id']) {
                $_SESSION['error_message'] = 'You cannot delete your own account!';
                return;
            }
            
            $this->userModel->delete($id);
            $_SESSION['success_message'] = 'User deleted successfully!';
        } else {
            $_SESSION['error_message'] = 'Invalid user ID';
        }
    }
    
    private function getCurrentMonthRevenue(): float {
        $currentMonth = date('Y-m');
        $sql = "SELECT SUM(total_cost) as revenue FROM QUOTES 
                WHERE DATE_FORMAT(created_at, '%Y-%m') = ?";
        
        $db = \Config\Database::getInstance();
        $stmt = $db->prepare($sql);
        $stmt->execute([$currentMonth]);
        $result = $stmt->fetch();
        
        return $result ? (float)$result['revenue'] : 0;
    }
    
    private function render(string $view, array $data = []) {
        extract($data);
        require APP_ROOT . "/views/$view.php";
    }
}