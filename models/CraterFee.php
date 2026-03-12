<?php
namespace Models;

use Config\Database;

class CraterFee {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getCurrentFee(int $parkId): ?float {
        $currentYear = date('Y');
        $sql = "SELECT fee_per_vehicle FROM CRATER_FEES 
                WHERE park_id = ? AND effective_year = ? 
                AND status = 'active' 
                ORDER BY created_at DESC LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parkId, $currentYear]);
        $result = $stmt->fetch();
        
        return $result ? (float)$result['fee_per_vehicle'] : null;
    }
    
    public function getFeeByYear(int $parkId, int $year): ?float {
        $sql = "SELECT fee_per_vehicle FROM CRATER_FEES 
                WHERE park_id = ? AND effective_year = ? 
                AND status = 'active' 
                ORDER BY created_at DESC LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parkId, $year]);
        $result = $stmt->fetch();
        
        return $result ? (float)$result['fee_per_vehicle'] : null;
    }
    
    public function getAllFeesForPark(int $parkId): array {
        $sql = "SELECT cf.*, p.name as park_name 
                FROM CRATER_FEES cf
                JOIN PARKS p ON cf.park_id = p.id
                WHERE cf.park_id = ?
                ORDER BY cf.effective_year DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parkId]);
        return $stmt->fetchAll();
    }
    
    public function getFeesByYear(int $year): array {
        $sql = "SELECT cf.*, p.name as park_name 
                FROM CRATER_FEES cf
                JOIN PARKS p ON cf.park_id = p.id
                WHERE cf.effective_year = ? AND cf.status = 'active'
                ORDER BY p.name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$year]);
        return $stmt->fetchAll();
    }
    
    public function create(array $data): int {
        $sql = "INSERT INTO CRATER_FEES 
                (park_id, fee_per_vehicle, charge_type, effective_year, status, created_at)
                VALUES (?, ?, 'per_entry', ?, 'active', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['park_id'],
            $data['fee_per_vehicle'],
            $data['effective_year']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    public function update(int $id, array $data): bool {
        $sql = "UPDATE CRATER_FEES SET 
                fee_per_vehicle = ?,
                status = ?,
                effective_year = ?
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['fee_per_vehicle'],
            $data['status'] ?? 'active',
            $data['effective_year'],
            $id
        ]);
    }
    
    public function getFeeHistory(int $parkId): array {
        $sql = "SELECT * FROM CRATER_FEES 
                WHERE park_id = ?
                ORDER BY effective_year DESC, created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parkId]);
        return $stmt->fetchAll();
    }
    
    public function getNgorongoroCurrentFee(): ?float {
        // Find Ngorongoro park ID first
        $parkModel = new Park();
        $ngorongoro = $parkModel->getByName('Ngorongoro');
        
        if (!$ngorongoro) {
            return null;
        }
        
        return $this->getCurrentFee($ngorongoro['id']);
    }
}