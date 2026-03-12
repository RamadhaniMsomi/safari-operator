<?php
namespace Includes;

class Helpers {
    public static function formatCurrency(float $amount): string {
        return '$' . number_format($amount, 2);
    }
    
    public static function formatDate(string $date, string $format = 'M d, Y'): string {
        return date($format, strtotime($date));
    }
    
    public static function getSeasonFromDate(string $date): string {
        $month = date('n', strtotime($date));
        
        // Tanzania safari seasons
        if ($month >= 6 && $month <= 10) {
            return 'high'; // Dry season
        } elseif ($month == 12 || $month == 1) {
            return 'peak'; // Christmas/New Year
        } else {
            return 'low'; // Wet season
        }
    }
    
    public static function calculateNights(array $itinerary): int {
        // Based on safari logic - nights might be different from days
        // For now, return days - 1 or custom logic
        $days = count($itinerary);
        return max(0, $days - 1); // Simple logic
    }
    
    public static function getParkCategories(): array {
        return [
            'national_park' => 'National Park',
            'conservation_area' => 'Conservation Area',
            'game_reserve' => 'Game Reserve'
        ];
    }
    
    public static function getAccommodationCategories(): array {
        return [
            'budget' => 'Budget',
            'mid' => 'Mid-range',
            'luxury' => 'Luxury',
            'tented_camp' => 'Tented Camp',
            'lodge' => 'Lodge'
        ];
    }
    
    public static function getExtraCategories(): array {
        return [
            'activity' => 'Activity',
            'consumable' => 'Consumable',
            'equipment' => 'Equipment',
            'service' => 'Service'
        ];
    }
    
    public static function getChargeBasisOptions(): array {
        return [
            'per_person' => 'Per Person',
            'per_day' => 'Per Day',
            'per_person_per_day' => 'Per Person Per Day',
            'one_time' => 'One Time',
            'per_vehicle' => 'Per Vehicle',
            'per_room' => 'Per Room'
        ];
    }
    
    public static function generateQuoteNumber(): string {
        $prefix = 'SAF';
        $year = date('y');
        $month = date('m');
        $random = strtoupper(substr(md5(microtime()), 0, 6));
        
        return $prefix . $year . $month . $random;
    }
    
    public static function calculateAgeGroupCost(array $ageGroups, float $adultRate): array {
        // Standard safari age groups
        $costs = [
            'adult' => $adultRate,
            'child' => $adultRate * 0.75, // 75% of adult rate
            'infant' => $adultRate * 0.25  // 25% of adult rate
        ];
        
        $total = 0;
        foreach ($ageGroups as $group => $count) {
            if (isset($costs[$group])) {
                $total += $costs[$group] * $count;
            }
        }
        
        return [
            'breakdown' => $costs,
            'total' => $total
        ];
    }
    
    public static function getTanzanianParks(): array {
        return [
            'Serengeti National Park',
            'Ngorongoro Conservation Area',
            'Tarangire National Park',
            'Lake Manyara National Park',
            'Arusha National Park',
            'Kilimanjaro National Park',
            'Selous Game Reserve',
            'Ruaha National Park',
            'Mikumi National Park',
            'Katavi National Park',
            'Gombe Stream National Park',
            'Mahale Mountains National Park',
            'Rubondo Island National Park',
            'Udzungwa Mountains National Park',
            'Saadani National Park'
        ];
    }
    
    public static function getSafariActivities(): array {
        return [
            'balloon_safari' => 'Hot Air Balloon Safari',
            'walking_safari' => 'Walking Safari',
            'night_game_drive' => 'Night Game Drive',
            'bird_watching' => 'Bird Watching',
            'cultural_tour' => 'Cultural Tour',
            'fishing' => 'Fishing',
            'beach_excursion' => 'Beach Excursion',
            'mountain_climbing' => 'Mountain Climbing'
        ];
    }
    
    public static function sendEmailNotification(string $to, string $subject, string $body): bool {
        // Simple email function - in production use PHPMailer or similar
        $headers = "From: safari@pricing.com\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        return mail($to, $subject, $body, $headers);
    }
    
    public static function generatePDF(array $quoteData): string {
        // This would generate a PDF in production
        // For now, return HTML that can be printed
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Quote #<?php echo $quoteData['id']; ?></title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .details { margin-bottom: 20px; }
                .cost-breakdown { width: 100%; border-collapse: collapse; }
                .cost-breakdown th, .cost-breakdown td { border: 1px solid #ddd; padding: 8px; }
                .cost-breakdown th { background-color: #f2f2f2; }
                .total { font-weight: bold; background-color: #e8f4f8; }
                .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Safari Quote</h1>
                <p>Quote #: SAF<?php echo str_pad($quoteData['id'], 6, '0', STR_PAD_LEFT); ?></p>
                <p>Date: <?php echo date('F j, Y', strtotime($quoteData['created_at'])); ?></p>
            </div>
            
            <div class="details">
                <h3>Client Details</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($quoteData['client_name']); ?></p>
                <p><strong>People:</strong> <?php echo $quoteData['number_of_people']; ?></p>
                <p><strong>Days:</strong> <?php echo $quoteData['number_of_days']; ?></p>
                <p><strong>Nights:</strong> <?php echo $quoteData['number_of_nights']; ?></p>
                <p><strong>Vehicles:</strong> <?php echo $quoteData['number_of_vehicles']; ?></p>
            </div>
            
            <h3>Cost Breakdown</h3>
            <table class="cost-breakdown">
                <tr>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
                <tr>
                    <td>Park Fees</td>
                    <td>$<?php echo number_format($quoteData['total_cost'] * 0.3, 2); ?></td>
                </tr>
                <tr>
                    <td>Accommodation</td>
                    <td>$<?php echo number_format($quoteData['total_cost'] * 0.4, 2); ?></td>
                </tr>
                <tr>
                    <td>Vehicle & Staff</td>
                    <td>$<?php echo number_format($quoteData['total_cost'] * 0.2, 2); ?></td>
                </tr>
                <tr>
                    <td>Extras</td>
                    <td>$<?php echo number_format($quoteData['total_cost'] * 0.1, 2); ?></td>
                </tr>
                <tr class="total">
                    <td><strong>Total Trip Cost</strong></td>
                    <td><strong>$<?php echo number_format($quoteData['total_cost'], 2); ?></strong></td>
                </tr>
                <tr>
                    <td>Cost Per Person</td>
                    <td>$<?php echo number_format($quoteData['total_cost'] / $quoteData['number_of_people'], 2); ?></td>
                </tr>
                <tr class="total">
                    <td><strong>Selling Price Per Person</strong></td>
                    <td><strong>$<?php echo number_format($quoteData['selling_price_per_person'], 2); ?></strong></td>
                </tr>
            </table>
            
            <div class="footer">
                <p>Thank you for choosing our safari services!</p>
                <p>This quote is valid for 30 days from the date of issue.</p>
                <p>Generated by Safari Pricing System</p>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
}