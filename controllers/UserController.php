<?php
// app/Controllers/UserController.php
namespace Controllers;

use Models\User;
use Includes\Validator;

class UserController extends BaseController {
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
        
        $this->userModel = new User();
    }
    
    public function index() {
        $users = $this->userModel->getAll();
        
        $this->render('admin/manage_users', [
            'users' => $users,
            'title' => 'Manage Users'
        ]);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }
        
        $this->render('admin/users/create', [
            'title' => 'Add New User'
        ]);
    }
    
    public function store() {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'email', 'role'], $data);
        
        if (!empty($errors)) {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', array_values($errors));
            $this->redirect('index.php?action=create_user');
            return;
        }
        
        // Check if email exists
        $existingUser = $this->userModel->getByEmail($data['email']);
        if ($existingUser) {
            $_SESSION['error_message'] = 'Email already exists!';
            $this->redirect('index.php?action=create_user');
            return;
        }
        
        try {
            $this->userModel->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role']
            ]);
            
            $_SESSION['success_message'] = 'User created successfully!';
            $this->redirect('index.php?action=manage_users');
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error creating user: ' . $e->getMessage();
            $this->redirect('index.php?action=create_user');
        }
    }
    
    public function edit(int $id) {
        $user = $this->userModel->getById($id);
        
        if (!$user) {
            $_SESSION['error_message'] = 'User not found!';
            $this->redirect('index.php?action=manage_users');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update($id);
            return;
        }
        
        $this->render('admin/users/edit', [
            'user' => $user,
            'title' => 'Edit User'
        ]);
    }
    
    public function update(int $id) {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'email', 'role', 'status'], $data);
        
        if (!empty($errors)) {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', array_values($errors));
            $this->redirect("index.php?action=edit_user&id=$id");
            return;
        }
        
        // Don't allow editing own role/status to non-admin
        if ($id == $_SESSION['user_id'] && $data['role'] !== 'admin') {
            $_SESSION['error_message'] = 'You cannot change your own role!';
            $this->redirect("index.php?action=edit_user&id=$id");
            return;
        }
        
        try {
            $success = $this->userModel->update($id, [
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'status' => $data['status']
            ]);
            
            if ($success) {
                $_SESSION['success_message'] = 'User updated successfully!';
            } else {
                $_SESSION['error_message'] = 'Failed to update user!';
            }
            
            $this->redirect('index.php?action=manage_users');
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error updating user: ' . $e->getMessage();
            $this->redirect("index.php?action=edit_user&id=$id");
        }
    }
    
    public function delete(int $id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error_message'] = 'Invalid request method!';
            $this->redirect('index.php?action=manage_users');
            return;
        }
        
        // Don't allow deleting yourself
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error_message'] = 'You cannot delete your own account!';
            $this->redirect('index.php?action=manage_users');
            return;
        }
        
        try {
            $success = $this->userModel->delete($id);
            
            if ($success) {
                $_SESSION['success_message'] = 'User deleted successfully!';
            } else {
                $_SESSION['error_message'] = 'Failed to delete user!';
            }
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error deleting user: ' . $e->getMessage();
        }
        
        $this->redirect('index.php?action=manage_users');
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