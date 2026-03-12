<?php
namespace Controllers;

use Includes\Auth;
use Core\Response;

abstract class BaseController {
    protected $auth;
    protected $response;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->response = new Response();
    }
    
    protected function requireLogin() {
        $this->auth->requireLogin();
    }
    
    protected function requireAdmin() {
        $this->auth->requireAdmin();
    }
}