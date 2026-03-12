<?php
namespace Models;

use Config\Database;

class Report {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getRevenueByMonth(int $year): array {
        $sql = "SELECT 
                MONTH(created_at) as month,
                COUNT(*) as quote_count,
                SUM(total_cost) as total_revenue,
                AVG(total_cost) as average_revenue
                FROM QUOTES
                WHERE YEAR(created_at) = ?
                GROUP BY MONTH(created_at)
                ORDER BY month";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$year]);
        return $stmt->fetchAll();
    }
    
    public function getRevenueByYear(): array {
        $sql = "SELECT 
                YEAR(created_at) as year,
                COUNT(*) as quote_count,
                SUM(total_cost) as total_revenue,
                AVG(total_cost) as average_revenue
                FROM QUOTES
                GROUP BY YEAR(created_at)
                ORDER BY year DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getParkPopularity(): array {
        $sql = "SELECT 
                p.name as park_name,
                COUNT(qdp.id) as visit_count,
                COUNT(DISTINCT q.quote_id) as quote_count
                FROM QUOTE_DAY_PARKS qdp
                JOIN PARKS p ON qdp.park_id = p.id
                JOIN QUOTE_DAYS qd ON qdp.quote_day_id = qd.id
                JOIN (SELECT DISTINCT quote_id FROM QUOTE_DAYS) q ON qd.quote_id = q.quote_id
                WHERE qdp.park_role = 'primary'
                GROUP BY p.id
                ORDER BY visit_count DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getAccommodationPopularity(): array {
        $sql = "SELECT 
                a.name as accommodation_name,
                a.category,
                COUNT(qa.id) as booking_count,
                SUM(qa.nights) as total_nights,
                AVG(qa.rate_used) as average_rate
                FROM QUOTE_ACCOMMODATIONS qa
                JOIN ACCOMMODATIONS a ON qa.accommodation_id = a.id
                GROUP BY a.id
                ORDER BY booking_count DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getExtraPopularity(): array {
        $sql = "SELECT 
                e.name as extra_name,
                e.category,
                e.charge_basis,
                COUNT(qe.id) as usage_count,
                SUM(qe.quantity) as total_quantity,
                SUM(qe.price_used * qe.quantity) as total_revenue
                FROM QUOTE_EXTRAS qe
                JOIN EXTRAS e ON qe.extra_id = e.id
                GROUP BY e.id
                ORDER BY usage_count DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getProfitMarginAnalysis(): array {
        $sql = "SELECT 
                DATE(created_at) as quote_date,
                client_name,
                total_cost,
                selling_price_per_person,
                number_of_people,
                profit_percentage,
                (selling_price_per_person * number_of_people - total_cost) as total_profit
                FROM QUOTES
                ORDER BY created_at DESC
                LIMIT 50";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getSeasonalTrends(): array {
        $sql = "SELECT 
                MONTH(created_at) as month,
                COUNT(*) as quote_count,
                AVG(number_of_days) as avg_duration,
                AVG(number_of_people) as avg_group_size,
                AVG(total_cost) as avg_revenue
                FROM QUOTES
                GROUP BY MONTH(created_at)
                ORDER BY month";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getVehicleUtilization(): array {
        $sql = "SELECT 
                number_of_vehicles,
                COUNT(*) as quote_count,
                AVG(number_of_days) as avg_duration,
                AVG(total_cost) as avg_revenue
                FROM QUOTES
                GROUP BY number_of_vehicles
                ORDER BY number_of_vehicles";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getDailyQuotesCount(string $date): array {
        $sql = "SELECT 
                HOUR(created_at) as hour,
                COUNT(*) as quote_count
                FROM QUOTES
                WHERE DATE(created_at) = ?
                GROUP BY HOUR(created_at)
                ORDER BY hour";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$date]);
        return $stmt->fetchAll();
    }
    
    public function getTopClients(int $limit = 10): array {
        $sql = "SELECT 
                client_name,
                COUNT(*) as quote_count,
                SUM(total_cost) as total_spent,
                MAX(created_at) as last_quote
                FROM QUOTES
                GROUP BY client_name
                HAVING quote_count > 1
                ORDER BY total_spent DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}