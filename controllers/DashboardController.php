<?php
namespace Controllers;

use Includes\Auth;
use Models\User;

class DashboardController {
    private $auth;
    private $user;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->auth->requireLogin();
        $this->user = $_SESSION['user_name'] ?? null;
    }
    
    public function index() {
        // Get current user info
        $currentUser = $this->user;
        
        $this->render('admin/dashboard', [
            'user' => $currentUser,
            'title' => 'Dashboard'
        ]);
    }
    
    public function stats() {
        $this->auth->requireAdmin();
        $this->render('admin/dashboard_stats', [
            'title' => 'Detailed Statistics'
        ]);
    }
    
    private function render(string $view, array $data = []) {
        extract($data);
        require APP_ROOT . "/views/$view.php";
    }
}