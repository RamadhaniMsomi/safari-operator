<?php
namespace Models;

use Config\Database;

class StaffCost
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM STAFF_COSTS ORDER BY name, role";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }


    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM STAFF_COSTS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getByRole(string $role): array
    {
        $sql = "SELECT * FROM STAFF_COSTS WHERE role = ?  ORDER BY name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }

    public function getByRegion(string $region): array
    {
        $sql = "SELECT * FROM STAFF_COSTS WHERE region = ?  ORDER BY name, role";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$region]);
        return $stmt->fetchAll();
    }

    public function getByYear(int $year): array
    {
        $sql = "SELECT * FROM STAFF_COSTS WHERE effective_year = ?  ORDER BY name, role";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$year]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO STAFF_COSTS 
                (name, role, region, cost_per_day, effective_year, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['role'],
            $data['region'] ?? null,
            $data['cost_per_day'] ?? 0,
            $data['effective_year'],
        ]);

        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE STAFF_COSTS SET 
                name = ?,
                role = ?,
                region = ?,
                cost_per_day = ?,
                effective_year = ?
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['role'],
            $data['region'] ?? null,
            $data['cost_per_day'] ?? 0,
            $data['effective_year'],
            $id
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM STAFF_COSTS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function search(string $keyword): array
    {
        $sql = "SELECT * FROM STAFF_COSTS 
                WHERE (name LIKE ? OR role LIKE ? OR region LIKE ?) 
                ORDER BY name, role";
        $stmt = $this->db->prepare($sql);
        $searchTerm = "%$keyword%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }

    public function getDistinctRoles(): array
    {
        $sql = "SELECT DISTINCT role FROM STAFF_COSTS ORDER BY role";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getDistinctRegions(): array
    {
        $sql = "SELECT DISTINCT region FROM STAFF_COSTS WHERE region IS NOT NULL ORDER BY region";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getDistinctYears(): array
    {
        $sql = "SELECT DISTINCT effective_year FROM STAFF_COSTS ORDER BY effective_year DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getStats(): array
    {
        $sql = "SELECT 
                COUNT(*) as total,
                COUNT(DISTINCT role) as roles_count,
                COUNT(DISTINCT region) as regions_count,
                COUNT(DISTINCT effective_year) as years_count
                FROM STAFF_COSTS";
        $stmt = $this->db->query($sql);
        return $stmt->fetch() ?: [];
    }

    public function getRoleStats(): array
    {
        $sql = "SELECT 
                role,
                COUNT(*) as count,
                AVG(cost_per_day) as avg_cost
                FROM STAFF_COSTS
                GROUP BY role
                ORDER BY role";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}