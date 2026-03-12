<?php
namespace Includes;

use Models\User;

class Auth {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function login(string $email, string $password): bool {
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            // Update last login
            $this->updateLastLogin($user['id']);
            
            return true;
        }
        
        return false;
    }
    
    public function logout(): void {
        session_destroy();
        session_start(); // Start fresh session for messages
    }
    
    public function isLoggedIn(): bool {
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin(): bool {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    public function isStaff(): bool {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'staff';
    }
    
    public function getUser(): ?array {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return $this->userModel->getById($_SESSION['user_id']);
    }
    
    public function requireLogin(): void {
        if (!$this->isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }
    }
    
    public function requireAdmin(): void {
        $this->requireLogin();
        
        if (!$this->isAdmin()) {
            header('Location: index.php?action=dashboard');
            exit;
        }
    }
    
    public function requireStaff(): void {
        $this->requireLogin();
        
        if (!$this->isStaff()) {
            header('Location: index.php?action=dashboard');
            exit;
        }
    }
    
    private function updateLastLogin(int $userId): void {
        // You could add a last_login field to USERS table
        // For now, we'll just update session
        $_SESSION['last_login'] = date('Y-m-d H:i:s');
    }
    
    public function checkPermission(string $requiredRole): bool {
        if (!$this->isLoggedIn()) {
            return false;
        }
        
        $userRole = $_SESSION['user_role'];
        
        // Role hierarchy: admin > staff
        if ($requiredRole === 'admin') {
            return $userRole === 'admin';
        } elseif ($requiredRole === 'staff') {
            return in_array($userRole, ['admin', 'staff']);
        }
        
        return false;
    }
    
    public function generateToken(): string {
        return bin2hex(random_bytes(32));
    }
    
    public function validateToken(string $token): bool {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}