<?php
class Request {
    private $data;
    
    public function __construct() {
        $this->data = array_merge($_GET, $_POST);
    }
    
    public function get(string $key, $default = null) {
        return $this->data[$key] ?? $default;
    }
    
    public function all(): array {
        return $this->data;
    }
    
    public function method(): string {
        return $_SERVER['REQUEST_METHOD'];
    }
}

