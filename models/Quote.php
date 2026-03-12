<?php
// Models/Quote.php
namespace Models;

use Config\Database;

class Quote
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

   public function create(array $data): int
{
    $sql = "INSERT INTO QUOTES 
            (client_name, number_of_people, number_of_adults, number_of_children, 
             number_of_days, number_of_nights, number_of_vehicles, 
             profit_percentage, total_cost, accommodation_total, park_fees_total, 
             crater_fees_total, vehicle_total, staff_total, extras_total,
             selling_price_per_person, created_by, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        $data['client_name'],
        $data['number_of_people'],
        $data['number_of_adults'] ?? $data['number_of_people'],
        $data['number_of_children'] ?? 0,
        $data['number_of_days'],
        $data['number_of_nights'],
        $data['number_of_vehicles'],
        $data['profit_percentage'],
        $data['total_cost'],
        $data['accommodation_total'] ?? 0,
        $data['park_fees_total'] ?? 0,
        $data['crater_fees_total'] ?? 0,
        $data['vehicle_total'] ?? 0,
        $data['staff_total'] ?? 0,
        $data['extras_total'] ?? 0,
        $data['selling_price_per_person'],
        $data['created_by']
    ]);

    return $this->db->lastInsertId();
}



   public function saveChildrenAges(int $quoteId, array $childrenAges): bool
{
    if (empty($childrenAges)) {
        return true;
    }
    
    try {
        // Begin transaction
        $this->db->beginTransaction();
        
        // First, delete any existing children ages for this quote (to avoid duplicates)
        $deleteSql = "DELETE FROM QUOTE_CHILDREN WHERE quote_id = ?";
        $deleteStmt = $this->db->prepare($deleteSql);
        $deleteStmt->execute([$quoteId]);
        
        // Prepare insert statement
        $insertSql = "INSERT INTO QUOTE_CHILDREN (quote_id, age) VALUES (?, ?)";
        $insertStmt = $this->db->prepare($insertSql);
        
        // Insert each child age
        foreach ($childrenAges as $age) {
            // Validate age is a number and within reasonable range (0-17)
            $age = (int)$age;
            if ($age >= 0 && $age <= 17) {
                $insertStmt->execute([$quoteId, $age]);
            }
        }
        
        // Commit transaction
        $this->db->commit();
        
        \Logger::info("Children ages saved successfully", [
            'quote_id' => $quoteId,
            'ages' => $childrenAges
        ]);
        
        return true;
        
    } catch (\PDOException $e) {
        // Rollback transaction on error
        $this->db->rollBack();
        
        \Logger::error("Failed to save children ages", [
            'quote_id' => $quoteId,
            'ages' => $childrenAges,
            'error' => $e->getMessage()
        ]);
        
        return false;
    }
}
    /**
     * Get children ages for a quote
     */
    public function getChildrenAges(int $quoteId): array
    {
        $sql = "SELECT age FROM QUOTE_CHILDREN WHERE quote_id = ? ORDER BY id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$quoteId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function createQuoteDays(int $quoteId, int $numDays): array
    {
        $dayIds = [];
        $sql = "INSERT INTO QUOTE_DAYS (quote_id, day_number) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);

        for ($i = 1; $i <= $numDays; $i++) {
            $stmt->execute([$quoteId, $i]);
            $dayIds[$i - 1] = $this->db->lastInsertId();
        }

        return $dayIds;
    }

    public function addParkToDay(int $quoteDayId, int $parkId, string $type, string $feeType, float $feeAmount, int $includeCrater = 0): bool
    {
        $sql = "INSERT INTO QUOTE_DAY_PARKS 
                (quote_day_id, park_id, park_type, fee_type, fee_amount, include_crater)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quoteDayId, $parkId, $type, $feeType, $feeAmount, $includeCrater]);
    }

    public function addVehicle(int $quoteId, string $vehicleName, int $quantity): bool
    {
        $sql = "INSERT INTO QUOTE_VEHICLES (quote_id, vehicle_name, quantity) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quoteId, $vehicleName, $quantity]);
    }

    public function addStaff(int $quoteId, string $staffName): bool
    {
        $sql = "INSERT INTO QUOTE_STAFF (quote_id, staff_name) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quoteId, $staffName]);
    }

   public function getAllWithCreator(): array
{
    $sql = "SELECT q.*, u.name as created_by_name 
            FROM QUOTES q
            LEFT JOIN USERS u ON q.created_by = u.id
            ORDER BY q.created_at DESC";
    
    try {
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    } catch (\PDOException $e) {
        \Logger::error("Error in getAllWithCreator", ['error' => $e->getMessage()]);
        
        // Fallback: get quotes without creator name
        $sql = "SELECT * FROM QUOTES ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        $quotes = $stmt->fetchAll();
        
        // Add a placeholder for created_by_name
        foreach ($quotes as &$quote) {
            $quote['created_by_name'] = 'Unknown';
        }
        
        return $quotes;
    }
}

   public function getQuoteDetails(int $id): array
{
    // Get main quote info - FIXED: using u.name instead of u.username
    $sql = "SELECT q.*, u.name as created_by_name 
            FROM QUOTES q
            LEFT JOIN USERS u ON q.created_by = u.id
            WHERE q.id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    $quote = $stmt->fetch();

    if (!$quote) {
        return [];
    }

    // Get children ages
    $quote['children_ages'] = $this->getChildrenAges($id);

    // Get days
    $sql = "SELECT * FROM QUOTE_DAYS WHERE quote_id = ? ORDER BY day_number";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    $quote['days'] = $stmt->fetchAll();

    // Get parks for each day
    foreach ($quote['days'] as &$day) {
        $sql = "SELECT qdp.*, p.name as park_name 
                FROM QUOTE_DAY_PARKS qdp
                JOIN PARKS p ON qdp.park_id = p.id
                WHERE qdp.quote_day_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$day['id']]);
        $day['parks'] = $stmt->fetchAll();
    }

    // Get vehicles
    $sql = "SELECT * FROM QUOTE_VEHICLES WHERE quote_id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    $quote['vehicles'] = $stmt->fetchAll();

    // Get staff
    $sql = "SELECT * FROM QUOTE_STAFF WHERE quote_id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    $quote['staff'] = $stmt->fetchAll();

    // Get accommodations
    $sql = "SELECT qa.*, a.name as accommodation_name 
            FROM QUOTE_ACCOMMODATIONS qa
            JOIN ACCOMMODATIONS a ON qa.accommodation_id = a.id
            WHERE qa.quote_id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    $quote['accommodations'] = $stmt->fetchAll();

    // Get extras
    $sql = "SELECT qe.*, e.name as extra_name 
            FROM QUOTE_EXTRAS qe
            JOIN EXTRAS e ON qe.extra_id = e.id
            WHERE qe.quote_id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    $quote['extras'] = $stmt->fetchAll();

    return $quote;
}

    public function addAccommodation(int $quoteId, array $accommodationData): bool
{
    $sql = "INSERT INTO QUOTE_ACCOMMODATIONS 
            (quote_id, accommodation_id, season, meal_plan, nights, rate_used) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        $quoteId,
        $accommodationData['accommodation_id'],
        $accommodationData['season'] ?? 'high',
        $accommodationData['meal_plan'] ?? 'BB',
        $accommodationData['nights'] ?? 1,
        $accommodationData['rate_per_night'] ?? 0
    ]);
}

/**
 * Save extra to quote
 */
public function addExtra(int $quoteId, int $extraId, int $quantity = 1): bool
{
    $sql = "INSERT INTO QUOTE_EXTRAS (quote_id, extra_id, quantity) VALUES (?, ?, ?)";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$quoteId, $extraId, $quantity]);
}


public function deleteQuote($id){
    try {
        
        $sql = "DELETE FROM QUOTE_ACCOMMODATION WHERE quote_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $sql = "DELETE FROM QUOTE_VEHICLES WHERE quote_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $sql = "DELETE FROM QUOTE_STAFF WHERE quote_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $sql = "DELETE FROM QUOTE_EXTRAS WHERE quote_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        
        $sql = "DELETE FROM QUOTE_CHILDREN WHERE quote_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        
        $sql = "DELETE FROM QUOTE_DAYS WHERE quote_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

    } catch (\Throwable $th) {
        //throw $th;
    }
}

/**
 * Get database connection
 */
public function getDb()
{
    return $this->db;
}
}