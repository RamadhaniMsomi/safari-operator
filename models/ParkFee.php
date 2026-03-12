<?php
namespace Models;

use Config\Database;

class ParkFee {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getCurrentFee(int $parkId, string $feeType): ?float {
        $currentYear = date('Y');
        $sql = "SELECT amount FROM PARK_FEES 
                WHERE park_id = ? AND fee_type = ? 
                AND effective_year = ? AND status = 'active' 
                ORDER BY created_at DESC LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parkId, $feeType, $currentYear]);
        $result = $stmt->fetch();
        
        return $result ? (float)$result['amount'] : null;
    }
    
    public function getFeeByYear(int $parkId, string $feeType, int $year): ?float {
        $sql = "SELECT amount FROM PARK_FEES 
                WHERE park_id = ? AND fee_type = ? 
                AND effective_year = ? AND status = 'active' 
                ORDER BY created_at DESC LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parkId, $feeType, $year]);
        $result = $stmt->fetch();
        
        return $result ? (float)$result['amount'] : null;
    }
    
    public function getAllFeesForPark(int $parkId): array {
        $sql = "SELECT pf.*, p.name as park_name 
                FROM PARK_FEES pf
                JOIN PARKS p ON pf.park_id = p.id
                WHERE pf.park_id = ?
                ORDER BY pf.effective_year DESC, pf.fee_type";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parkId]);
        return $stmt->fetchAll();
    }
    
    public function getFeesByYear(int $year): array {
        $sql = "SELECT pf.*, p.name as park_name 
                FROM PARK_FEES pf
                JOIN PARKS p ON pf.park_id = p.id
                WHERE pf.effective_year = ? AND pf.status = 'active'
                ORDER BY p.name, pf.fee_type";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$year]);
        return $stmt->fetchAll();
    }
    
    public function create(array $data): int {
        $sql = "INSERT INTO PARK_FEES 
                (park_id, fee_type, charge_basis, amount, effective_year, status, created_at)
                VALUES (?, ?, ?, ?, ?, 'active', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['park_id'],
            $data['fee_type'],
            $data['charge_basis'] ?? 'per_person_per_day',
            $data['amount'],
            $data['effective_year']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    public function update(int $id, array $data): bool {
        $sql = "UPDATE PARK_FEES SET 
                amount = ?,
                status = ?,
                effective_year = ?
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['amount'],
            $data['status'] ?? 'active',
            $data['effective_year'],
            $id
        ]);
    }
    
    public function deactivateOldFees(int $parkId, string $feeType, int $year): bool {
        $sql = "UPDATE PARK_FEES SET status = 'inactive' 
                WHERE park_id = ? AND fee_type = ? AND effective_year = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$parkId, $feeType, $year]);
    }
    
    public function getFeeHistory(int $parkId, string $feeType): array {
        $sql = "SELECT * FROM PARK_FEES 
                WHERE park_id = ? AND fee_type = ?
                ORDER BY effective_year DESC, created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parkId, $feeType]);
        return $stmt->fetchAll();
    }
}