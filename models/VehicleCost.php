<?php
namespace Models;

use Config\Database;

class VehicleCost
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM VEHICLE_COSTS ORDER BY name, season";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM VEHICLE_COSTS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getByRegion(string $region): array
    {
        $sql = "SELECT * FROM VEHICLE_COSTS WHERE region = ?  ORDER BY name, season";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$region]);
        return $stmt->fetchAll();
    }

    public function getBySeason(string $season): array
    {
        $sql = "SELECT * FROM VEHICLE_COSTS WHERE season = ?  ORDER BY name, region";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$season]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO VEHICLE_COSTS 
                (name, region, capacity, rate_per_day, rate_per_day_trip, rate_per_transfer, season, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['region'],
            $data['capacity'] ?? null,
            $data['rate_per_day'] ?? 0,
            $data['rate_per_day_trip'] ?? 0,
            $data['rate_per_transfer'] ?? 0,
            $data['season'],
        ]);

        return $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE VEHICLE_COSTS SET 
                name = ?,
                region = ?,
                capacity = ?,
                rate_per_day = ?,
                rate_per_day_trip = ?,
                rate_per_transfer = ?,
                season = ?,
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['region'],
            $data['capacity'] ?? null,
            $data['rate_per_day'] ?? 0,
            $data['rate_per_day_trip'] ?? 0,
            $data['rate_per_transfer'] ?? 0,
            $data['season'],
            $id
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM VEHICLE_COSTS WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function search(string $keyword): array
    {
        $sql = "SELECT * FROM VEHICLE_COSTS 
                WHERE (name LIKE ? OR region LIKE ?) 
                ORDER BY name, season";
        $stmt = $this->db->prepare($sql);
        $searchTerm = "%$keyword%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }

    public function getDistinctRegions(): array
    {
        $sql = "SELECT DISTINCT region FROM VEHICLE_COSTS WHERE region IS NOT NULL ORDER BY region";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getDistinctSeasons(): array
    {
        $sql = "SELECT DISTINCT season FROM VEHICLE_COSTS ORDER BY season";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getStats(): array
    {
        $sql = "SELECT 
                COUNT(*) as total,
                COUNT(DISTINCT region) as regions_count,
                COUNT(DISTINCT name) as vehicle_types_count
                FROM VEHICLE_COSTS";
        $stmt = $this->db->query($sql);
        return $stmt->fetch() ?: [];
    }

    public function getRegionStats(): array
    {
        $sql = "SELECT 
                region,
                COUNT(*) as count,
                COUNT(DISTINCT name) as vehicle_types,
                FROM VEHICLE_COSTS
                WHERE region IS NOT NULL
                GROUP BY region
                ORDER BY region";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}