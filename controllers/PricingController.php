<?php
namespace Controllers;

use Models\Park;
use Models\ParkFee;
use Models\CraterFee;
use Models\Accommodation;
use Models\VehicleCost;
use Models\StaffCost;
use Models\Extra;
use Includes\Validator;

class PricingController {
    private $auth;
    private $parkModel;
    private $parkFeeModel;
    private $craterFeeModel;
    private $accommodationModel;
    private $vehicleCostModel;
    private $staffCostModel;
    private $extraModel;
    
    public function __construct() {
        $this->auth = new \Includes\Auth();
        $this->auth->requireLogin();
        // $this->auth->requireAdmin();
        
        $this->parkModel = new Park();
        $this->parkFeeModel = new ParkFee();
        $this->craterFeeModel = new CraterFee();
        $this->accommodationModel = new Accommodation();
        $this->vehicleCostModel = new VehicleCost();
        $this->staffCostModel = new StaffCost();
        $this->extraModel = new Extra();
    }
    
    public function index() {
        $year = $_GET['year'] ?? date('Y');
        
        // Get all data for the view
        $data = $this->getPricingDataForYear($year);
        
        $this->render('admin/pricing', $data);
    }
    
    public function getPricingData() {
        $year = $_GET['year'] ?? date('Y');
        
        $data = $this->getPricingDataForYear($year);
        
        $this->jsonResponse(true, 'Pricing data retrieved', $data);
    }
    
    private function getPricingDataForYear($year) {
        return [
            'parks' => $this->parkModel->getAllActive(),
            'accommodations' => $this->accommodationModel->getAllActive(),
            'parkFees' => $this->parkFeeModel->getFeesByYear($year),
            'craterFees' => $this->craterFeeModel->getFeesByYear($year),
            'vehicleCosts' => $this->vehicleCostModel->getByYear($year),
            'staffCosts' => $this->staffCostModel->getAllForYear($year),
            'accommodationRates' => $this->accommodationModel->getRatesByYear($year),
            'extras' => $this->extraModel->getAllActive(),
            'currentYear' => $year
        ];
    }
    
    // Park Fee Methods
    public function addParkFee() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['park_id', 'fee_type', 'amount', 'year'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            // Deactivate old fee for same park, type, and year
            $this->parkFeeModel->deactivateOldFees($data['park_id'], $data['fee_type'], $data['year']);
            
            $feeId = $this->parkFeeModel->create([
                'park_id' => $data['park_id'],
                'fee_type' => $data['fee_type'],
                'charge_basis' => 'per_person_per_day',
                'amount' => $data['amount'],
                'effective_year' => $data['year']
            ]);
            
            $newFee = $this->parkFeeModel->getById($feeId);
            
            $this->jsonResponse(true, 'Park fee added successfully', ['fee' => $newFee]);
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error adding park fee: ' . $e->getMessage());
        }
    }
    
    public function getParkFee() {
        $parkId = $_GET['park_id'] ?? 0;
        $feeType = $_GET['fee_type'] ?? '';
        $year = $_GET['year'] ?? date('Y');
        
        if (!$parkId || !$feeType) {
            $this->jsonResponse(false, 'Park ID and fee type are required');
            return;
        }
        
        $fee = $this->parkFeeModel->getCurrentFee($parkId, $feeType, $year);
        
        if (!$fee) {
            $this->jsonResponse(false, 'Fee not found for this park and year');
            return;
        }
        
        $this->jsonResponse(true, 'Fee retrieved', $fee);
    }
    
    public function updateParkFee($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['park_id', 'fee_type', 'amount', 'year'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            // Deactivate old fee for same park, type, and year
            $this->parkFeeModel->deactivateOldFees($data['park_id'], $data['fee_type'], $data['year']);
            
            $feeId = $this->parkFeeModel->create([
                'park_id' => $data['park_id'],
                'fee_type' => $data['fee_type'],
                'charge_basis' => 'per_person_per_day',
                'amount' => $data['amount'],
                'effective_year' => $data['year']
            ]);
            
            $updatedFee = $this->parkFeeModel->getById($feeId);
            
            $this->jsonResponse(true, 'Park fee updated successfully', ['fee' => $updatedFee]);
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error updating park fee: ' . $e->getMessage());
        }
    }
    
    // Accommodation Rate Methods
    public function addAccommodationRate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['accommodation_id', 'season', 'price', 'year', 'includes_meals'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            $rateId = $this->accommodationModel->createRate([
                'accommodation_id' => $data['accommodation_id'],
                'year' => $data['year'],
                'season' => $data['season'],
                'price_per_person_per_night' => $data['price'],
                'includes_meals' => $data['includes_meals']
            ]);
            
            $newRate = $this->accommodationModel->getRateById($rateId);
            
            $this->jsonResponse(true, 'Accommodation rate added successfully', ['rate' => $newRate]);
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error adding accommodation rate: ' . $e->getMessage());
        }
    }
    
    public function getAccommodationRate($id) {
        $rate = $this->accommodationModel->getRateById($id);
        
        if (!$rate) {
            $this->jsonResponse(false, 'Rate not found');
            return;
        }
        
        $this->jsonResponse(true, 'Rate retrieved', $rate);
    }
    
    public function updateAccommodationRate($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['price', 'includes_meals', 'status'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            $success = $this->accommodationModel->updateRate($id, [
                'price_per_person_per_night' => $data['price'],
                'includes_meals' => $data['includes_meals'],
                'status' => $data['status']
            ]);
            
            if ($success) {
                $updatedRate = $this->accommodationModel->getRateById($id);
                $this->jsonResponse(true, 'Rate updated successfully', ['rate' => $updatedRate]);
            } else {
                $this->jsonResponse(false, 'Failed to update rate');
            }
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error updating rate: ' . $e->getMessage());
        }
    }
    
    public function deleteAccommodationRate($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        try {
            $success = $this->accommodationModel->deleteRate($id);
            
            if ($success) {
                $this->jsonResponse(true, 'Rate deleted successfully');
            } else {
                $this->jsonResponse(false, 'Failed to delete rate');
            }
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error deleting rate: ' . $e->getMessage());
        }
    }
    
    // Vehicle Cost Methods
    public function addVehicleCost() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['cost_per_vehicle_per_day', 'year'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            $costId = $this->vehicleCostModel->create([
                'cost_per_vehicle_per_day' => $data['cost_per_vehicle_per_day'],
                'effective_year' => $data['year']
            ]);
            
            $newCost = $this->vehicleCostModel->getById($costId);
            
            $this->jsonResponse(true, 'Vehicle cost added successfully', ['cost' => $newCost]);
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error adding vehicle cost: ' . $e->getMessage());
        }
    }
    
    public function getVehicleCost($id) {
        $cost = $this->vehicleCostModel->getById($id);
        
        if (!$cost) {
            $this->jsonResponse(false, 'Vehicle cost not found');
            return;
        }
        
        $this->jsonResponse(true, 'Vehicle cost retrieved', $cost);
    }
    
    public function updateVehicleCost($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['cost_per_vehicle_per_day'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            $success = $this->vehicleCostModel->update($id, [
                'cost_per_vehicle_per_day' => $data['cost_per_vehicle_per_day']
            ]);
            
            if ($success) {
                $updatedCost = $this->vehicleCostModel->getById($id);
                $this->jsonResponse(true, 'Vehicle cost updated successfully', ['cost' => $updatedCost]);
            } else {
                $this->jsonResponse(false, 'Failed to update vehicle cost');
            }
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error updating vehicle cost: ' . $e->getMessage());
        }
    }
    
    // Staff Cost Methods
    public function addStaffCost() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['role', 'cost_per_day', 'year'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            $costId = $this->staffCostModel->create([
                'role' => $data['role'],
                'cost_per_day' => $data['cost_per_day'],
                'effective_year' => $data['year']
            ]);
            
            $newCost = $this->staffCostModel->getById($costId);
            
            $this->jsonResponse(true, 'Staff cost added successfully', ['cost' => $newCost]);
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error adding staff cost: ' . $e->getMessage());
        }
    }
    
    public function getStaffCost($id) {
        $cost = $this->staffCostModel->getById($id);
        
        if (!$cost) {
            $this->jsonResponse(false, 'Staff cost not found');
            return;
        }
        
        $this->jsonResponse(true, 'Staff cost retrieved', $cost);
    }
    
    public function updateStaffCost($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['role', 'cost_per_day', 'status'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            $success = $this->staffCostModel->update($id, [
                'role' => $data['role'],
                'cost_per_day' => $data['cost_per_day'],
                'status' => $data['status']
            ]);
            
            if ($success) {
                $updatedCost = $this->staffCostModel->getById($id);
                $this->jsonResponse(true, 'Staff cost updated successfully', ['cost' => $updatedCost]);
            } else {
                $this->jsonResponse(false, 'Failed to update staff cost');
            }
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error updating staff cost: ' . $e->getMessage());
        }
    }
    
    public function deleteStaffCost($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        try {
            $success = $this->staffCostModel->delete($id);
            
            if ($success) {
                $this->jsonResponse(true, 'Staff cost deleted successfully');
            } else {
                $this->jsonResponse(false, 'Failed to delete staff cost');
            }
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error deleting staff cost: ' . $e->getMessage());
        }
    }
    
    // Crater Fee Methods
    public function addCraterFee() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['park_id', 'fee_per_vehicle', 'year'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            // Check if park has crater
            $park = $this->parkModel->getById($data['park_id']);
            if (!$park || $park['has_crater'] !== 'yes') {
                $this->jsonResponse(false, 'Selected park does not have a crater');
                return;
            }
            
            $feeId = $this->craterFeeModel->create([
                'park_id' => $data['park_id'],
                'fee_per_vehicle' => $data['fee_per_vehicle'],
                'effective_year' => $data['year']
            ]);
            
            $newFee = $this->craterFeeModel->getById($feeId);
            
            $this->jsonResponse(true, 'Crater fee added successfully', ['fee' => $newFee]);
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error adding crater fee: ' . $e->getMessage());
        }
    }
    
    public function getCraterFee($id) {
        $fee = $this->craterFeeModel->getById($id);
        
        if (!$fee) {
            $this->jsonResponse(false, 'Crater fee not found');
            return;
        }
        
        $this->jsonResponse(true, 'Crater fee retrieved', $fee);
    }
    
    public function updateCraterFee($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['fee_per_vehicle'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            $success = $this->craterFeeModel->update($id, [
                'fee_per_vehicle' => $data['fee_per_vehicle']
            ]);
            
            if ($success) {
                $updatedFee = $this->craterFeeModel->getById($id);
                $this->jsonResponse(true, 'Crater fee updated successfully', ['fee' => $updatedFee]);
            } else {
                $this->jsonResponse(false, 'Failed to update crater fee');
            }
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error updating crater fee: ' . $e->getMessage());
        }
    }
    
    public function deleteCraterFee($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        try {
            $success = $this->craterFeeModel->delete($id);
            
            if ($success) {
                $this->jsonResponse(true, 'Crater fee deleted successfully');
            } else {
                $this->jsonResponse(false, 'Failed to delete crater fee');
            }
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error deleting crater fee: ' . $e->getMessage());
        }
    }
    
    // Extra Methods
    public function addExtra() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['name', 'category', 'charge_basis', 'price'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            $extraId = $this->extraModel->create([
                'name' => $data['name'],
                'category' => $data['category'],
                'charge_basis' => $data['charge_basis'],
                'price' => $data['price']
            ]);
            
            $newExtra = $this->extraModel->getById($extraId);
            
            $this->jsonResponse(true, 'Extra added successfully', ['extra' => $newExtra]);
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error adding extra: ' . $e->getMessage());
        }
    }
    
    public function getExtra($id) {
        $extra = $this->extraModel->getById($id);
        
        if (!$extra) {
            $this->jsonResponse(false, 'Extra not found');
            return;
        }
        
        $this->jsonResponse(true, 'Extra retrieved', $extra);
    }
    
    public function updateExtra($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        $data = Validator::sanitizeArray($_POST);
        $errors = Validator::validateRequired(['name', 'category', 'charge_basis', 'price', 'status'], $data);
        
        if (!empty($errors)) {
            $this->jsonResponse(false, 'Validation failed', ['errors' => $errors]);
            return;
        }
        
        try {
            $success = $this->extraModel->update($id, [
                'name' => $data['name'],
                'category' => $data['category'],
                'charge_basis' => $data['charge_basis'],
                'price' => $data['price'],
                'status' => $data['status']
            ]);
            
            if ($success) {
                $updatedExtra = $this->extraModel->getById($id);
                $this->jsonResponse(true, 'Extra updated successfully', ['extra' => $updatedExtra]);
            } else {
                $this->jsonResponse(false, 'Failed to update extra');
            }
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error updating extra: ' . $e->getMessage());
        }
    }
    
    public function deleteExtra($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->jsonResponse(false, 'Invalid request method');
            return;
        }
        
        try {
            $success = $this->extraModel->delete($id);
            
            if ($success) {
                $this->jsonResponse(true, 'Extra deleted successfully');
            } else {
                $this->jsonResponse(false, 'Failed to delete extra');
            }
            
        } catch (\Exception $e) {
            $this->jsonResponse(false, 'Error deleting extra: ' . $e->getMessage());
        }
    }
    
    // AJAX Endpoints for Data Updates
    public function refreshParkFees() {
        $year = $_GET['year'] ?? date('Y');
        $fees = $this->parkFeeModel->getFeesByYear($year);
        $this->jsonResponse(true, 'Park fees retrieved', $fees);
    }
    
    public function refreshAccommodationRates() {
        $year = $_GET['year'] ?? date('Y');
        $rates = $this->accommodationModel->getRatesByYear($year);
        $this->jsonResponse(true, 'Accommodation rates retrieved', $rates);
    }
    
    public function refreshVehicleCosts() {
        $year = $_GET['year'] ?? date('Y');
        $costs = $this->vehicleCostModel->getByYear($year);
        $this->jsonResponse(true, 'Vehicle costs retrieved', $costs);
    }
    
    public function refreshStaffCosts() {
        $year = $_GET['year'] ?? date('Y');
        $costs = $this->staffCostModel->getAllForYear($year);
        $this->jsonResponse(true, 'Staff costs retrieved', $costs);
    }
    
    public function refreshCraterFees() {
        $year = $_GET['year'] ?? date('Y');
        $fees = $this->craterFeeModel->getFeesByYear($year);
        $this->jsonResponse(true, 'Crater fees retrieved', $fees);
    }
    
    private function jsonResponse($success, $message, $data = null) {
        header('Content-Type: application/json');
        $response = [
            'success' => $success,
            'message' => $message,
            'data' => $data
        ];
        echo json_encode($response);
        exit;
    }
    
    private function render(string $view, array $data = []) {
        extract($data);
        require APP_ROOT . "/views/$view.php";
    }
}