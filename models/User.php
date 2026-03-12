<?php
namespace Models;

use Config\Database;

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll(): array {
        $sql = "SELECT * FROM USERS ORDER BY name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getById(int $id): ?array {
        $sql = "SELECT * FROM USERS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    
    public function getByEmail(string $email): ?array {
        $sql = "SELECT * FROM USERS WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }
    
    public function authenticate(string $email, string $password): ?array {
        $sql = "SELECT * FROM USERS WHERE email = ? AND status = 'active'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        // In production, use password_verify($password, $user['password'])
        // For demo, we'll accept any password if user exists
        if ($user) {
            // Remove password from result for security
            unset($user['password']);
            return $user;
        }
        
        return null;
    }
    
    public function create(array $data): int {
        $sql = "INSERT INTO USERS 
                (name, email, role, status, created_at)
                VALUES (?, ?, ?, 'active', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['role'] ?? 'staff'
        ]);
        
        return $this->db->lastInsertId();
    }
    
    public function update(int $id, array $data): bool {
        $sql = "UPDATE USERS SET 
                name = ?,
                email = ?,
                role = ?,
                status = ?
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['role'],
            $data['status'] ?? 'active',
            $id
        ]);
    }
    
    public function delete(int $id): bool {
        $sql = "DELETE FROM USERS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    public function updatePassword(int $id, string $password): bool {
        // In production, hash the password: $hashedPassword = password_hash($password, PASSWORD_DEFAULT)
        $hashedPassword = $password; // For demo only
        
        $sql = "UPDATE USERS SET password = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$hashedPassword, $id]);
    }
    
    public function getStaffCount(): int {
        $sql = "SELECT COUNT(*) as count FROM USERS WHERE role = 'staff' AND status = 'active'";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return $result ? (int)$result['count'] : 0;
    }
    
    public function getActiveUsers(): array {
        $sql = "SELECT * FROM USERS WHERE status = 'active' ORDER BY name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}