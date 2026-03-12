<?php

namespace Controllers;

use Includes\Auth;
use Includes\Validator;
use Models\StaffCost;
require_once __DIR__ . "/../includes/Logger.php";
class StaffController {
    private $staffModel;
    private $auth;
    public function __construct() {
        $this->auth = new Auth();
        $this->auth->requireLogin();
        $this->staffModel = new StaffCost();
    }
    
    public function index() {
        $staff = $this->staffModel->getAll();
        $roles = $this->staffModel->getDistinctRoles();
        $regions = $this->staffModel->getDistinctRegions();
        $years = $this->staffModel->getDistinctYears();
        try {
            $this->render('admin/staff/index', [
                'staff' => $staff,
                'roles' => $roles,
                'regions' => $regions,
                'years' => $years
            ]);
        } catch (\Throwable $e) {
            \Logger::exception($e);
            die("Error fetching the staffs: " . $e->getMessage());
        }
    }

    public function listJson() {
        $staff = $this->staffModel->getAll();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $staff
        ]);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }
        
        $roles = $this->staffModel->getDistinctRoles();
        $regions = $this->staffModel->getDistinctRegions();
        $years = $this->staffModel->getDistinctYears();
        
        try {
            //code...
            $this->render('admin/staff/create', [
                'roles' => $roles,
                'regions' => $regions,
                'years' => $years,
                'title' => 'Add New Staff'
            ]);
        } catch (\Throwable $e) {
           \Logger::exception($e);
           die("Error adding the staff: " . $e->getMessage());
        }
    }
    
    public function store() {
        header('Content-Type: application/json');
        
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'role', 'effective_year'], $data);
        
        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', array_values($errors))
            ]);
            return;
        }
        
        try {
            $this->staffModel->create([
                'name' => $data['name'],
                'role' => $data['role'],
                'region' => $data['region'] ?? null,
                'cost_per_day' => $data['cost_per_day'] ?? 0,
                'effective_year' => $data['effective_year'],
            ]);
          
            echo json_encode([
                'success' => true,
                'message' => 'Staff saved successfully'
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
                'message' => 'Staff ID is required'
            ]);
            return;
        }

        $staff = $this->staffModel->getById($id);

        if (!$staff) {
            echo json_encode([
                'success' => false,
                'message' => 'Staff not found'
            ]);
            return;
        }

        echo json_encode([
            'success' => true,
            'data' => $staff
        ]);
    }
    
    public function update() {
        header('Content-Type: application/json');

        $id = $_GET['id'] ?? null;

        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'Staff ID is required'
            ]);
            return;
        }

        $data = Validator::sanitizeArray($_POST);

        $errors = Validator::validateRequired(['name', 'role', 'effective_year'], $data);

        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', array_values($errors))
            ]);
            return;
        }

        try {
            $success = $this->staffModel->update($id, [
                'name' => $data['name'],
                'role' => $data['role'],
                'region' => $data['region'] ?? null,
                'cost_per_day' => $data['cost_per_day'] ?? 0,
                'effective_year' => $data['effective_year'],
            ]);

            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Staff updated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update staff'
                ]);
            }

        } catch (\Throwable $e) {
            \Logger::exception($e);

            echo json_encode([
                'success' => false,
                'message' => 'Error updating staff'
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
                'message' => 'Staff ID is required'
            ]);
            return;
        }
        
        try {
            $success = $this->staffModel->delete($id);
            
            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Staff deleted successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to delete staff'
                ]);
            }
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting staff: ' . $e->getMessage()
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
            $results = $this->staffModel->search($keyword);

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
            $stats = $this->staffModel->getStats();
            $roleStats = $this->staffModel->getRoleStats();

            echo json_encode([
                'success' => true,
                'data' => [
                    'overall' => $stats,
                    'byRole' => $roleStats
                ]
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getByRole() {
        header('Content-Type: application/json');

        $role = $_GET['role'] ?? '';

        if (empty($role)) {
            echo json_encode([
                'success' => false,
                'message' => 'Role is required'
            ]);
            return;
        }

        try {
            $staff = $this->staffModel->getByRole($role);

            echo json_encode([
                'success' => true,
                'data' => $staff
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