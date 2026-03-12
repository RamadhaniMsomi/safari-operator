<?php
// app/Controllers/ExtraController.php
namespace Controllers;

use Models\Extra;
use Includes\Validator;

class ExtraController{
    private $extraModel;
    
    public function __construct() {
        // $this->requireAdmin();
        $this->extraModel = new Extra();
    }
    
    public function index() {
        $extras = $this->extraModel->getAll();
        
        $this->render('admin/manage_extras', [
            'extras' => $extras,
            'title' => 'Manage Extras'
        ]);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }
        
        $this->render('admin/extras/create', [
            'title' => 'Add New Extra'
        ]);
    }
    
    private function store() {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'category', 'charge_basis', 'price'], $data);
        
        if (!empty($errors)) {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', array_values($errors));
            $this->redirect('index.php?action=create_extra');
            return;
        }
        
        try {
            header('Content-Type: application/json');

            $extraId = $this->extraModel->create([
                'name' => $data['name'],
                'category' => $data['category'],
                'charge_basis' => $data['charge_basis'],
                'price' => $data['price'],
                'description' => $data['description'] ?? '',
                'status' => 'active'
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Extra created successfully'
            ]);
            
        } catch (\Exception $e) {
           echo json_encode([
                'success' => false,
                'message' => 'failed to create Extra'
            ]);
    }
}
    
    public function edit() {
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $_SESSION['error_message'] = 'Extra ID is required';
            $this->redirect('index.php?action=manage_extras');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update($id);
            return;
        }
        
        $extra = $this->extraModel->getById($id);
        
        if (!$extra) {
            $_SESSION['error_message'] = 'Extra not found!';
            $this->redirect('index.php?action=manage_extras');
            return;
        }
        
        $this->render('admin/extras/edit', [
            'extra' => $extra,
            'title' => 'Edit Extra'
        ]);
    }
    
    private function update($id) {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'category', 'charge_basis', 'price', 'status'], $data);
        
        if (!empty($errors)) {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', array_values($errors));
            $this->redirect("index.php?action=edit_extra&id=$id");
            return;
        }
        
        try {
            $success = $this->extraModel->update($id, [
                'name' => $data['name'],
                'category' => $data['category'],
                'charge_basis' => $data['charge_basis'],
                'price' => $data['price'],
                'description' => $data['description'] ?? '',
                'status' => $data['status']
            ]);
            
            if ($success) {
                $_SESSION['success_message'] = 'Extra updated successfully!';
            } else {
                $_SESSION['error_message'] = 'Failed to update extra!';
            }
            
            $this->redirect('index.php?action=manage_extras');
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error updating extra: ' . $e->getMessage();
            $this->redirect("index.php?action=edit_extra&id=$id");
        }
    }
    
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error_message'] = 'Invalid request method!';
            $this->redirect('index.php?action=manage_extras');
            return;
        }
        
        $id = $_POST['id'] ?? 0;
        
        if (!$id) {
            $_SESSION['error_message'] = 'Extra ID is required';
            $this->redirect('index.php?action=manage_extras');
            return;
        }
        
        try {
            $success = $this->extraModel->delete($id);
            
            if ($success) {
                $_SESSION['success_message'] = 'Extra deleted successfully!';
            } else {
                $_SESSION['error_message'] = 'Failed to delete extra!';
            }
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error deleting extra: ' . $e->getMessage();
        }
        
        $this->redirect('index.php?action=manage_extras');
    }
    
    public function view() {
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $_SESSION['error_message'] = 'Extra ID is required';
            $this->redirect('index.php?action=manage_extras');
            return;
        }
        
        $extra = $this->extraModel->getById($id);
        
        if (!$extra) {
            $_SESSION['error_message'] = 'Extra not found!';
            $this->redirect('index.php?action=manage_extras');
            return;
        }
        
        $this->render('admin/extras/view', [
            'extra' => $extra,
            'title' => 'View Extra'
        ]);
    }
    
    // API methods for AJAX operations (optional but recommended)
    public function apiGetExtras() {
        header('Content-Type: application/json');
        try {
            $extras = $this->extraModel->getAll();
            echo json_encode($extras);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
    }
    
    public function apiGetExtra() {
        header('Content-Type: application/json');
        
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Extra ID required']);
            exit;
        }
        
        try {
            $extra = $this->extraModel->getById($id);
            
            if ($extra) {
                echo json_encode($extra);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Extra not found']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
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