<?php
// Models/Accommodation.php
namespace Models;

use Config\Database;

class Accommodation
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        $sql = "SELECT a.*, p.name as park_name 
                FROM ACCOMMODATIONS a
                LEFT JOIN PARKS p ON a.park_id = p.id
                ORDER BY a.name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getAllActive(): array
    {
        $sql = "SELECT a.*, p.name as park_name 
                FROM ACCOMMODATIONS a
                LEFT JOIN PARKS p ON a.park_id = p.id
                WHERE a.status = 'active'
                ORDER BY a.name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT a.*, p.name as park_name 
                FROM ACCOMMODATIONS a
                LEFT JOIN PARKS p ON a.park_id = p.id
                WHERE a.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getByPark(int $parkId): array
    {
        $sql = "SELECT * FROM ACCOMMODATIONS 
                WHERE park_id = ? AND status = 'active'
                ORDER BY category, name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parkId]);
        return $stmt->fetchAll();
    }

    /**
     * Get room rate by specific criteria - RETURNS SINGLE RATE ARRAY
     */
    public function getRoomRate(int $accommodationId, string $season, string $roomType, string $mealPlan = null, int $year = null): ?array
    {
        if ($year === null) {
            $year = date('Y');
        }

        $sql = "SELECT * FROM ACCOMMODATION_RATES 
                WHERE accommodation_id = ? 
                AND year = ? 
                AND season = ?
                AND room_type = ?
                AND meal_plan = ?
                ORDER BY created_at DESC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$accommodationId, $year, $season, $roomType, $mealPlan]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Get all rates for an accommodation in a specific year - RETURNS ARRAY OF RATES
     */
    public function getRatesByYear(int $accommodationId, int $year): array
    {
        $sql = "SELECT * FROM ACCOMMODATION_RATES 
                WHERE accommodation_id = ? AND year = ?
                ORDER BY FIELD(season, 'peak', 'high', 'low'), room_type, meal_plan";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$accommodationId, $year]);
        return $stmt->fetchAll();
    }

    /**
     * Get rates by year and season - RETURNS ARRAY OF RATES
     */
    public function getRatesByYearAndSeason(int $accommodationId, int $year, string $season): array
    {
        $sql = "SELECT * FROM ACCOMMODATION_RATES 
                WHERE accommodation_id = ? AND year = ? AND season = ?
                ORDER BY room_type, meal_plan";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$accommodationId, $year, $season]);
        return $stmt->fetchAll();
    }

    /**
     * Get the best matching rate for an accommodation based on season
     * This returns a SINGLE rate array (the first one found)
     */
    public function getBestRateForSeason(int $accommodationId, int $year, string $season): ?array
    {
        $sql = "SELECT * FROM ACCOMMODATION_RATES 
                WHERE accommodation_id = ? AND year = ? AND season = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$accommodationId, $year, $season]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Calculate child price based on adult rate and child rate configuration
     */
    public function calculateChildPrice(float $adultPrice, array $rateConfig, int $childAge): ?float
    {
        // Check if child age is within allowed range
        if (isset($rateConfig['child_age_min']) && $rateConfig['child_age_min'] !== null && $childAge < $rateConfig['child_age_min']) {
            return 0; // Child too young, no charge
        }
        if (isset($rateConfig['child_age_max']) && $rateConfig['child_age_max'] !== null && $childAge > $rateConfig['child_age_max']) {
            return $adultPrice; // Child too old, pay adult price
        }

        // If no child rate configured, return adult price
        if (!isset($rateConfig['child_rate']) || $rateConfig['child_rate'] === null || $rateConfig['child_rate'] === '') {
            return $adultPrice;
        }

        $childRate = $rateConfig['child_rate'];

        // If child rate is percentage-based (ends with %)
        if (is_string($childRate) && strpos($childRate, '%') !== false) {
            $percentage = (float) str_replace('%', '', $childRate);
            return $adultPrice * ($percentage / 100);
        }

        // If child rate is fixed amount
        if (is_numeric($childRate)) {
            return (float) $childRate;
        }

        return $adultPrice; // Default to adult price
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO ACCOMMODATIONS 
                (name, category, park_id, status, inside_park, has_concession_fee, concession_fee_amount, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['category'],
            $data['park_id'] ?? null,
            $data['status'] ?? 'active',
            $data['inside_park'] ?? 0,
            $data['has_concession_fee'] ?? 0,
            $data['concession_fee_amount'] ?? null
        ]);

        return $this->db->lastInsertId();
    }

    public function getAccommodationRates($accommodationId)
    {
        $sql = "SELECT * FROM ACCOMMODATION_RATES WHERE accommodation_id = ?;";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$accommodationId]);
        return $stmt->fetchAll();
    }

    public function getRoomTypes(int $accommodationId)
    {
        $sql = "SELECT room_type FROM ACCOMMODATION_RATES WHERE accommodation_id = ?;";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$accommodationId]);
        return $stmt->fetchAll();
    }

    public function getMealPlans(int $accommodationId)
    {
        $sql = "SELECT meal_plan FROM ACCOMMODATION_RATES WHERE accommodation_id = ?;";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$accommodationId]);
        return $stmt->fetchAll();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE ACCOMMODATIONS SET 
                name = ?,
                category = ?,
                park_id = ?,
                status = ?,
                inside_park = ?,
                has_concession_fee = ?,
                concession_fee_amount = ?
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['category'],
            $data['park_id'] ?? null,
            $data['status'] ?? 'active',
            $data['inside_park'] ?? 0,
            $data['has_concession_fee'] ?? 0,
            $data['concession_fee_amount'] ?? null,
            $id
        ]);
    }

    public function delete(int $id): bool
    {
        // First, check if accommodation is used in any quotes
        $checkSql = "SELECT COUNT(*) as count FROM QUOTE_ACCOMMODATIONS WHERE accommodation_id = ?";
        $checkStmt = $this->db->prepare($checkSql);
        $checkStmt->execute([$id]);
        $result = $checkStmt->fetch();

        if ($result && $result['count'] > 0) {
            // If used in quotes, just deactivate instead of deleting
            $sql = "UPDATE ACCOMMODATIONS SET status = 'inactive' WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        } else {
            // If not used, delete accommodation and its rates
            $this->db->beginTransaction();
            try {
                // Delete accommodation rates first
                $deleteRatesSql = "DELETE FROM ACCOMMODATION_RATES WHERE accommodation_id = ?";
                $deleteRatesStmt = $this->db->prepare($deleteRatesSql);
                $deleteRatesStmt->execute([$id]);

                // Delete accommodation
                $deleteSql = "DELETE FROM ACCOMMODATIONS WHERE id = ?";
                $deleteStmt = $this->db->prepare($deleteSql);
                $deleteResult = $deleteStmt->execute([$id]);

                $this->db->commit();
                return $deleteResult;
            } catch (\Exception $e) {
                $this->db->rollBack();
                throw $e;
            }
        }
    }

    public function getAllWithCurrentRates(): array
    {
        $currentYear = date('Y');

        $sql = "SELECT 
                a.*, 
                p.name as park_name
                FROM ACCOMMODATIONS a
                LEFT JOIN PARKS p ON a.park_id = p.id
                ORDER BY a.name";

        $stmt = $this->db->query($sql);
        $accommodations = $stmt->fetchAll();

        // Get current rates for each accommodation
        foreach ($accommodations as &$acc) {
            $rateSql = "SELECT season, room_type, meal_plan, room_price_per_night, 
                               includes_meals, child_rate, child_age_min, child_age_max, 
                               child_sharing_with_adults
                        FROM ACCOMMODATION_RATES 
                        WHERE accommodation_id = ? AND year = ?
                        ORDER BY season, room_type";
            $rateStmt = $this->db->prepare($rateSql);
            $rateStmt->execute([$acc['id'], $currentYear]);
            $acc['current_rates'] = $rateStmt->fetchAll();
        }

        return $accommodations;
    }

    /**
     * Create a new rate
     */
    public function createRate(array $data): int
    {
        $sql = "INSERT INTO ACCOMMODATION_RATES 
                (accommodation_id, year, season, room_type, includes_meals, meal_plan, 
                 child_rate, child_age_min, child_age_max, 
                 child_sharing_with_adults, room_price_per_night, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['accommodation_id'],
            $data['year'],
            $data['season'],
            $data['room_type'],
            $data['includes_meals'] ?? 'yes',
            $data['meal_plan'],
            $data['child_rate'] ?? null,
            $data['child_age_min'] ?? null,
            $data['child_age_max'] ?? null,
            $data['child_sharing_with_adults'] ?? null,
            $data['room_price_per_night'],
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Update an existing rate
     */
    public function updateRate(int $id, array $data): bool
    {
        $sql = "UPDATE ACCOMMODATION_RATES SET 
                year = ?,
                season = ?,
                room_type = ?,
                meal_plan = ?,
                room_price_per_night = ?,
                includes_meals = ?,
                child_rate = ?,
                child_age_min = ?,
                child_age_max = ?,
                child_sharing_with_adults = ?
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['year'],
            $data['season'],
            $data['room_type'],
            $data['meal_plan'],
            $data['room_price_per_night'],
            $data['includes_meals'] ?? 'yes',
            $data['child_rate'] ?? null,
            $data['child_age_min'] ?? null,
            $data['child_age_max'] ?? null,
            $data['child_sharing_with_adults'] ?? null,
            $id
        ]);
    }

    /**
     * Delete a specific rate
     */
    public function deleteRate(int $id): bool
    {
        $sql = "DELETE FROM ACCOMMODATION_RATES WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }


    /**
     * Get accommodations with rates filtered by room type recommendations
     */
    public function getAccommodationsWithRecommendedRates(int $year = null, int $adults = 1, int $children = 0, array $childrenAges = []): array
    {
        if ($year === null) {
            $year = date('Y');
        }

        // Get recommended room types
        $recommendations = AccommodationRecommendation::recommendRoomTypes($adults, $children, $childrenAges);
        $recommendedTypes = array_column($recommendations, 'type');

        // Build priority order for SQL
        $typePriority = [];
        foreach ($recommendations as $rec) {
            $typePriority[] = "'{$rec['type']}'";
        }

        $typePriorityStr = implode(',', $typePriority);

        $sql = "SELECT 
                a.*,
                ar.id as rate_id,
                ar.season,
                ar.room_type,
                ar.meal_plan,
                ar.room_price_per_night,
                ar.child_rate,
                ar.child_age_min,
                ar.child_age_max,
                ar.child_sharing_with_adults,
                p.name as park_name,
                CASE 
                    WHEN ar.room_type IN ($typePriorityStr) 
                    THEN FIND_IN_SET(ar.room_type, '$typePriorityStr')
                    ELSE 999 
                END as priority
            FROM ACCOMMODATIONS a
            LEFT JOIN ACCOMMODATION_RATES ar ON a.id = ar.accommodation_id AND ar.year = ?
            LEFT JOIN PARKS p ON a.park_id = p.id
            WHERE a.status = 'active'
            ORDER BY priority, a.name, ar.season";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$year]);

        $results = $stmt->fetchAll();

        // Group by accommodation
        $accommodations = [];
        foreach ($results as $row) {
            $id = $row['id'];
            if (!isset($accommodations[$id])) {
                $accommodations[$id] = [
                    'id' => $row['id'],
                    'name' => $row['name'],
                    'category' => $row['category'],
                    'park_name' => $row['park_name'],
                    'rates' => []
                ];
            }

            if ($row['rate_id']) {
                $accommodations[$id]['rates'][] = [
                    'rate_id' => $row['rate_id'],
                    'season' => $row['season'],
                    'room_type' => $row['room_type'],
                    'meal_plan' => $row['meal_plan'],
                    'price' => $row['room_price_per_night'],
                    'child_rate' => $row['child_rate'],
                    'child_age_min' => $row['child_age_min'],
                    'child_age_max' => $row['child_age_max'],
                    'child_sharing' => $row['child_sharing_with_adults'],
                    'priority' => $row['priority']
                ];
            }
        }

        return array_values($accommodations);
    }

    /**
     * Check if accommodation has child-friendly options
     */
    public function hasChildFriendlyRates(int $accommodationId): bool
    {
        $sql = "SELECT COUNT(*) as count FROM ACCOMMODATION_RATES 
            WHERE accommodation_id = ? 
            AND child_rate IS NOT NULL 
            AND child_rate != ''";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$accommodationId]);
        $result = $stmt->fetch();

        return ($result['count'] ?? 0) > 0;
    }

}