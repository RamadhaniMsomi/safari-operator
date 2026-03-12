<?php
namespace Models;

use Config\Database;

class Extra {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll(): array {
        $sql = "SELECT * FROM EXTRAS ORDER BY category, name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getAllActive(): array {
        $sql = "SELECT * FROM EXTRAS WHERE status = 'active' ORDER BY category, name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getById(int $id): ?array {
        $sql = "SELECT * FROM EXTRAS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    
    public function getByName(string $name): ?array {
        $sql = "SELECT * FROM EXTRAS WHERE name = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$name]);
        return $stmt->fetch() ?: null;
    }
    
    public function getByCategory(string $category): array {
        $sql = "SELECT * FROM EXTRAS WHERE category = ? AND status = 'active' ORDER BY name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }
    
    public function getByChargeBasis(string $chargeBasis): array {
        $sql = "SELECT * FROM EXTRAS WHERE charge_basis = ? AND status = 'active' ORDER BY name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$chargeBasis]);
        return $stmt->fetchAll();
    }
    
    public function getActivities(): array {
        return $this->getByCategory('activity');
    }
    
    public function getConsumables(): array {
        return $this->getByCategory('consumable');
    }
    
    public function create(array $data): int {
        $sql = "INSERT INTO EXTRAS 
                (name, category, charge_basis, price, status, created_at)
                VALUES (?, ?, ?, ?, 'active', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['category'],
            $data['charge_basis'],
            $data['price']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    public function update(int $id, array $data): bool {
        $sql = "UPDATE EXTRAS SET 
                name = ?,
                category = ?,
                charge_basis = ?,
                price = ?,
                status = ?
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['category'],
            $data['charge_basis'],
            $data['price'],
            $data['status'] ?? 'active',
            $id
        ]);
    }
    
    public function delete(int $id): bool {
        $sql = "DELETE FROM EXTRAS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    public function search(string $keyword): array {
        $sql = "SELECT * FROM EXTRAS 
                WHERE (name LIKE ? OR category LIKE ? OR charge_basis LIKE ?) 
                AND status = 'active'
                ORDER BY name";
        $stmt = $this->db->prepare($sql);
        $searchTerm = "%$keyword%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
    
    public function getMostUsedExtras(int $limit = 10): array {
        $sql = "SELECT e.*, COUNT(qe.id) as usage_count
                FROM EXTRAS e
                LEFT JOIN QUOTE_EXTRAS qe ON e.id = qe.extra_id
                WHERE e.status = 'active'
                GROUP BY e.id
                ORDER BY usage_count DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}