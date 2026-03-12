<?php

namespace Controllers;

use Models\Accommodation;
use Includes\Auth;
use Models\Park;
use Includes\Validator;
require_once __DIR__ . "/../includes/Logger.php";

class AccommodationController extends BaseController {
    private $accommodationModel;
    private $parkModel;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->auth->requireLogin();
        
        $this->accommodationModel = new Accommodation();
        $this->parkModel = new Park();
    }
    
    /**
     * Display accommodations management page
     */
    public function index() {
        $accommodations = $this->accommodationModel->getAllWithCurrentRates();
        $parks = $this->parkModel->getAllActive();

        $this->render('admin/manage_accommodations', [
            'accommodations' => $accommodations,
            'parks' => $parks,
        ]);
    }

    /**
     * JSON endpoint for accommodations list
     */
    public function listJson() {
        $accommodations = $this->accommodationModel->getAll();
        $parks = $this->parkModel->getAllActive();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => [
                'accommodations' => $accommodations,
                'parks' => $parks
            ]
        ]);
    }
    
    /**
     * Show create accommodation form
     */
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }
        
        $parks = $this->parkModel->getAllActive();
        $this->render('admin/accommodations/create', [
            'parks' => $parks,
            'title' => 'Add New Accommodation'
        ]);
    }
    
    /**
     * Store new accommodation
     */
    public function store() {
        header('Content-Type: application/json');
        
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'category'], $data);
        
        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', array_values($errors))
            ]);
            return;
        }
        
        try {
            $this->accommodationModel->create([
                'name' => $data['name'],
                'category' => $data['category'],
                'park_id' => !empty($data['park_id']) ? $data['park_id'] : null,
                'status' => 'active',
                'inside_park' => $data['inside_park'] ?? 0,
                'has_concession_fee' => $data['has_concession_fee'] ?? 0,
                'concession_fee_amount' => $data['concession_fee_amount'] ?? null
            ]);
          
            echo json_encode([
                'success' => true,
                'message' => 'Accommodation saved successfully'
            ]);
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Get accommodation details for editing
     */
    public function edit() {
        header('Content-Type: application/json');

        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'Accommodation ID is required'
            ]);
            return;
        }

        $accommodation = $this->accommodationModel->getById($id);

        if (!$accommodation) {
            echo json_encode([
                'success' => false,
                'message' => 'Accommodation not found'
            ]);
            return;
        }

        echo json_encode([
            'success' => true,
            'data' => $accommodation
        ]);
    }
    
    /**
     * Update accommodation
     */
    public function update() {
        header('Content-Type: application/json');

        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'Accommodation ID is required'
            ]);
            return;
        }

        $data = Validator::sanitizeArray($_POST);

        $errors = Validator::validateRequired(['name', 'category', 'status'], $data);

        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', array_values($errors))
            ]);
            return;
        }

        try {
            $success = $this->accommodationModel->update($id, [
                'name' => $data['name'],
                'category' => $data['category'],
                'park_id' => !empty($data['park_id']) ? $data['park_id'] : null,
                'status' => $data['status'],
                'inside_park' => $data['inside_park'] ?? 0,
                'has_concession_fee' => $data['has_concession_fee'] ?? 0,
                'concession_fee_amount' => $data['concession_fee_amount'] ?? null
            ]);

            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Accommodation updated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update accommodation'
                ]);
            }

        } catch (\Throwable $e) {
            error_log(sprintf(
                "[%s] Accommodation update failed: %s | %s:%d\n",
                date('Y-m-d H:i:s'),
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            ));

            echo json_encode([
                'success' => false,
                'message' => 'Error updating accommodation'
            ]);
        }
    }
    
    /**
     * Delete accommodation
     */
    public function delete(int $id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error_message'] = 'Invalid request method!';
            $this->redirect('index.php?action=manage_accommodations');
            return;
        }
        
        try {
            $success = $this->accommodationModel->delete($id);
            
            if ($success) {
                $_SESSION['success_message'] = 'Accommodation deleted successfully!';
            } else {
                $_SESSION['error_message'] = 'Failed to delete accommodation!';
            }
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error deleting accommodation: ' . $e->getMessage();
        }
        
        $this->redirect('index.php?action=manage_accommodations');
    }
    
    /**
     * Manage rates for an accommodation
     */
    public function manageRates(int $id) {
        header("Content-Type: application/json");
        
        $accommodation = $this->accommodationModel->getById($id);
        if (!$accommodation) {
            echo json_encode([
                'success' => false,
                'message' => 'Accommodation not found!',
            ]);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->addRate($id);
            return;
        }
        
        $currentYear = date('Y');

        try {
            //code...
            $rates = $this->accommodationModel->getAccommodationRates($id);
            $roomTypes = $this->accommodationModel->getRoomTypes($id);
            $mealPlans = $this->accommodationModel->getMealPlans($id);
            \Logger::info("data logged from rates", [$rates, $roomTypes, $mealPlans]);
        } catch (\Throwable $e) {
            \Logger::error( $e->getMessage());
        }
        
        echo json_encode([
            'success' => true,
            'data' => [
                'accommodation' => $accommodation,
                'rates' => $rates,
                'roomTypes' => $roomTypes,
                'mealPlans' => $mealPlans,
                'currentYear' => $currentYear,
                'title' => 'Manage Rates: ' . $accommodation['name']
            ],
        ]);
    }
    
    /**
     * Add a new rate
     */
    public function addRate(int $accommodationId = null) {
        header('Content-Type: application/json');
        
        if ($accommodationId === null) {
            $accommodationId = $_GET['id'] ?? null;
        }
        
        if (!$accommodationId) {
            echo json_encode([
                'success' => false,
                'message' => 'Accommodation ID is required'
            ]);
            return;
        }
        
        try {
            $data = Validator::sanitizeArray($_POST);

            $errors = Validator::validateRequired(
                ['season', 'room_price_per_night', 'year', 'room_type', 'meal_plan'], 
                $data
            );
            
            if (!empty($errors)) {
                echo json_encode([
                    'success' => false,
                    'message' => implode(', ', $errors)
                ]);
                return;
            }

            $this->accommodationModel->createRate([
                'accommodation_id' => $accommodationId,
                'year' => $data['year'],
                'season' => $data['season'],
                'room_price_per_night' => $data['room_price_per_night'],
                'room_type' => $data['room_type'],
                'meal_plan' => $data['meal_plan'],
                'includes_meals' => $data['includes_meals'] ?? 'yes',
                'child_rate' => $data['child_rate'] ?? null,
                'child_age_min' => $data['child_age_min'] ?? null,
                'child_age_max' => $data['child_age_max'] ?? null,
                'child_sharing_with_adults' => $data['child_sharing_with_adults'] ?? null,
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Rate added successfully'
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Update an existing rate
     */
    public function updateRate() {
        header('Content-Type: application/json');

        $rateId = $_GET['rate_id'] ?? null;

        if (!$rateId) {
            echo json_encode([
                'success' => false,
                'message' => 'Rate ID is required'
            ]);
            return;
        }

        try {
            $data = Validator::sanitizeArray($_POST);

            $errors = Validator::validateRequired(
                ['season', 'room_price_per_night', 'year', 'room_type', 'meal_plan'], 
                $data
            );

            if (!empty($errors)) {
                echo json_encode([
                    'success' => false,
                    'message' => implode(', ', $errors)
                ]);
                return;
            }

            $success = $this->accommodationModel->updateRate($rateId, [
                'year' => $data['year'],
                'season' => $data['season'],
                'room_price_per_night' => $data['room_price_per_night'],
                'room_type' => $data['room_type'],
                'meal_plan' => $data['meal_plan'],
                'includes_meals' => $data['includes_meals'] ?? 'yes',
                'child_rate' => $data['child_rate'] ?? null,
                'child_age_min' => $data['child_age_min'] ?? null,
                'child_age_max' => $data['child_age_max'] ?? null,
                'child_sharing_with_adults' => $data['child_sharing_with_adults'] ?? null,
            ]);

            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Rate updated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update rate'
                ]);
            }

        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Delete a rate
     */
    public function deleteRate() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'success' => false,
                'message' => 'valid request method'
            ]);
            return;
        }

        $rateId = $_GET['rate_id'] ?? $_GET['id'] ?? null;

        if (!$rateId) {
            echo json_encode([
                'success' => false,
                'message' => 'Rate ID is required'
            ]);
            return;
        }

        try {
            $success = $this->accommodationModel->deleteRate($rateId);

            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Rate deleted successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to delete rate'
                ]);
            }

        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get rates for a specific year
     */
    public function getRatesByYear() {
        header('Content-Type: application/json');

        $year = $_GET['year'] ?? date('Y');
        $accommodationId = $_GET['accommodation_id'] ?? null;

        try {
            if ($accommodationId) {
                $rates = $this->accommodationModel->getRatesByYear($accommodationId, $year);
            } else {
                $rates = $this->accommodationModel->getAllRatesByYear($year);
            }

            echo json_encode([
                'success' => true,
                'data' => $rates
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get accommodation statistics
     */
    public function getStats() {
        header('Content-Type: application/json');

        try {
            $stats = $this->accommodationModel->getStats();
            $categoryStats = $this->accommodationModel->getCategoryStats();
            $parkStats = $this->accommodationModel->getParkStats();

            echo json_encode([
                'success' => true,
                'data' => [
                    'overall' => $stats,
                    'byCategory' => $categoryStats,
                    'byPark' => $parkStats
                ]
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Search accommodations
     */
    public function search() {
        header('Content-Type: application/json');

        $keyword = $_GET['q'] ?? '';

        if (empty($keyword)) {
            echo json_encode([
                'success' => false,
                'message' => 'Search keyword is required'
            ]);
            return;
        }

        try {
            $results = $this->accommodationModel->search($keyword);

            echo json_encode([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Batch update rates
     */
    public function batchUpdateRates() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid request method'
            ]);
            return;
        }

        $ratesData = $_POST['rates'] ?? [];

        if (empty($ratesData)) {
            echo json_encode([
                'success' => false,
                'message' => 'No rate data provided'
            ]);
            return;
        }

        try {
            $results = $this->accommodationModel->batchUpdateRates($ratesData);

            echo json_encode([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Calculate child price
     */
    public function calculateChildPrice() {
        header('Content-Type: application/json');

        $adultPrice = $_GET['adult_price'] ?? 0;
        $rateId = $_GET['rate_id'] ?? null;
        $childAge = $_GET['child_age'] ?? 0;

        if (!$rateId || !$childAge) {
            echo json_encode([
                'success' => false,
                'message' => 'Rate ID and child age are required'
            ]);
            return;
        }

        try {
            // Get rate configuration
            $sql = "SELECT * FROM ACCOMMODATION_RATES WHERE id = ?";
            $stmt = $this->accommodationModel->getDb()->prepare($sql);
            $stmt->execute([$rateId]);
            $rateConfig = $stmt->fetch();

            if (!$rateConfig) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Rate not found'
                ]);
                return;
            }

            $childPrice = $this->accommodationModel->calculateChildPrice(
                $adultPrice, 
                $rateConfig, 
                $childAge
            );

            echo json_encode([
                'success' => true,
                'data' => [
                    'child_price' => $childPrice,
                    'can_share' => $rateConfig['child_sharing_with_adults'] ?? null
                ]
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    private function render(string $view, array $data = []) {
        extract($data);
        require APP_ROOT . "/views/$view.php";
    }
    
    private function redirect(string $url) {
        header("Location: $url");
        exit;
    }
}