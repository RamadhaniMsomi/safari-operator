<?php
namespace Models;

use Config\Database;

class Park {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll(): array {
        $sql = "SELECT * FROM PARKS ORDER BY name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getAllActive(): array {
        $sql = "SELECT * FROM PARKS WHERE status = 'active' ORDER BY name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getById(int $id): ?array {
        $sql = "SELECT * FROM PARKS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    
    public function getByName(string $name): ?array {
        $sql = "SELECT * FROM PARKS WHERE name LIKE ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["%$name%"]);
        return $stmt->fetch() ?: null;
    }
    
    public function getTransitParks(): array {
        $sql = "SELECT * FROM PARKS WHERE has_transit = 'yes' AND status = 'active' ORDER BY name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getCraterParks(): array {
        $sql = "SELECT * FROM PARKS WHERE has_crater = 'yes' AND status = 'active' ORDER BY name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getWithCurrentFees(): array {
        $currentYear = date('Y');
        $sql = "SELECT p.*, 
                pf_entry.amount as entry_fee,
                pf_transit.amount as transit_fee,
                cf.fee_per_vehicle as crater_fee
                FROM PARKS p
                LEFT JOIN PARK_FEES pf_entry ON p.id = pf_entry.park_id 
                    AND pf_entry.fee_type = 'entry' 
                    AND pf_entry.effective_year = ?
                    AND pf_entry.status = 'active'
                LEFT JOIN PARK_FEES pf_transit ON p.id = pf_transit.park_id 
                    AND pf_transit.fee_type = 'transit' 
                    AND pf_transit.effective_year = ?
                    AND pf_transit.status = 'active'
                LEFT JOIN CRATER_FEES cf ON p.id = cf.park_id 
                    AND cf.effective_year = ?
                    AND cf.status = 'active'
                WHERE p.status = 'active'
                ORDER BY p.name";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$currentYear, $currentYear, $currentYear]);
        return $stmt->fetchAll();
    }
    
    public function create(array $data): int {
        $sql = "INSERT INTO PARKS (name, has_transit, has_crater, status, created_at)
                VALUES (?, ?, ?, 'active', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['has_transit'] ?? 'no',
            $data['has_crater'] ?? 'no'
        ]);
        
        return $this->db->lastInsertId();
    }
    
    public function update(int $id, array $data): bool {
        $sql = "UPDATE PARKS SET 
                name = ?,
                has_transit = ?,
                has_crater = ?,
                status = ?
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['has_transit'] ?? 'no',
            $data['has_crater'] ?? 'no',
            $data['status'] ?? 'active',
            $id
        ]);
    }
    
    public function delete(int $id): bool {
        $sql = "DELETE FROM PARKS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    public function search(string $keyword): array {
        $sql = "SELECT * FROM PARKS 
                WHERE (name LIKE ? OR id LIKE ?) 
                AND status = 'active'
                ORDER BY name";
        $stmt = $this->db->prepare($sql);
        $searchTerm = "%$keyword%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
}