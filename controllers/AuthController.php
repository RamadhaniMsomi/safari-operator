<?php
namespace Controllers;

use Config\Database;

class AuthController {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Simple authentication (in real app, use password hashing)
            $sql = "SELECT * FROM USERS WHERE email = ? AND status = 'active'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // For demo purposes, accept any password
                // In production, use: password_verify($password, $user['password'])
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                
                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $error = "Invalid email or password";
                $this->render('auth/login', ['error' => $error]);
            }
        } else {
            $this->render('auth/login');
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
    
    private function render(string $view, array $data = []) {
        extract($data);
        require APP_ROOT . "/views/$view.php";
    }
}