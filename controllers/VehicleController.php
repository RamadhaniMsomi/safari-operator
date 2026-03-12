<?php

namespace Controllers;


use Includes\Auth;
use Includes\Validator;
use Models\VehicleCost;

class VehicleController extends BaseController {
    private $vehicleModel;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->auth->requireLogin();
        $this->vehicleModel = new VehicleCost();
    }
    
    public function index() {
        $vehicles = $this->vehicleModel->getAll();
        $regions = $this->vehicleModel->getDistinctRegions();
        $seasons = $this->vehicleModel->getDistinctSeasons();

        $this->render('admin/vehicles/index', [
            'vehicles' => $vehicles,
            'regions' => $regions,
            'seasons' => $seasons
        ]);
    }

    public function listJson() {
        $vehicles = $this->vehicleModel->getAll();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $vehicles
        ]);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }
        
        $regions = $this->vehicleModel->getDistinctRegions();
        $seasons = $this->vehicleModel->getDistinctSeasons();
        
        $this->render('admin/vehicles/create', [
            'regions' => $regions,
            'seasons' => $seasons,
            'title' => 'Add New Vehicle'
        ]);
    }
    
    public function store() {
        header('Content-Type: application/json');
        
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'region', 'season'], $data);
        
        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', array_values($errors))
            ]);
            return;
        }
        
        try {
            $this->vehicleModel->create([
                'name' => $data['name'],
                'region' => $data['region'],
                'capacity' => $data['capacity'] ?? null,
                'rate_per_day' => $data['rate_per_day'] ?? 0,
                'rate_per_day_trip' => $data['rate_per_day_trip'] ?? 0,
                'rate_per_transfer' => $data['rate_per_transfer'] ?? 0,
                'season' => $data['season'],
            ]);
          
            echo json_encode([
                'success' => true,
                'message' => 'Vehicle saved successfully'
            ]);
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function edit() {
        header('Content-Type: application/json');

        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'Vehicle ID is required'
            ]);
            return;
        }

        $vehicle = $this->vehicleModel->getById($id);

        if (!$vehicle) {
            echo json_encode([
                'success' => false,
                'message' => 'Vehicle not found'
            ]);
            return;
        }

        echo json_encode([
            'success' => true,
            'data' => $vehicle
        ]);
    }
    
    public function update() {
        header('Content-Type: application/json');

        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'Vehicle ID is required'
            ]);
            return;
        }

        $data = Validator::sanitizeArray($_POST);

        $errors = Validator::validateRequired(['name', 'region', 'season'], $data);

        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', array_values($errors))
            ]);
            return;
        }

        try {
            $success = $this->vehicleModel->update($id, [
                'name' => $data['name'],
                'region' => $data['region'],
                'capacity' => $data['capacity'] ?? null,
                'rate_per_day' => $data['rate_per_day'] ?? 0,
                'rate_per_day_trip' => $data['rate_per_day_trip'] ?? 0,
                'rate_per_transfer' => $data['rate_per_transfer'] ?? 0,
                'season' => $data['season'],
            ]);

            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Vehicle updated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update vehicle'
                ]);
            }

        } catch (\Throwable $e) {
            error_log(sprintf(
                "[%s] Vehicle update failed: %s\n",
                date('Y-m-d H:i:s'),
                $e->getMessage()
            ));

            echo json_encode([
                'success' => false,
                'message' => 'Error updating vehicle'
            ]);
        }
    }
    
    public function delete() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid request method'
            ]);
            return;
        }

        $id = $_POST['id'] ?? null;

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'Vehicle ID is required'
            ]);
            return;
        }
        
        try {
            $success = $this->vehicleModel->delete($id);
            
            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Vehicle deleted successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to delete vehicle'
                ]);
            }
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting vehicle: ' . $e->getMessage()
            ]);
        }
    }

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
            $results = $this->vehicleModel->search($keyword);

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

    public function getStats() {
        header('Content-Type: application/json');

        try {
            $stats = $this->vehicleModel->getStats();
            $regionStats = $this->vehicleModel->getRegionStats();

            echo json_encode([
                'success' => true,
                'data' => [
                    'overall' => $stats,
                    'byRegion' => $regionStats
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
}