<?php
class Response {
    public function json(array $data, int $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    public function view(string $view, array $data = []) {
        extract($data);
        require APP_ROOT . "/views/$view.php";
        exit;
    }
    
    public function redirect(string $url) {
        header("Location: $url");
        exit;
    }
}