<?php
namespace Includes;

class Validator {
    public static function validateEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    public static function validateRequired(array $fields, array $data): array {
        $errors = [];
        
        foreach ($fields as $field) {
            if (empty($data[$field])) {
                $errors[$field] = "This field is required";
            }
        }
        
        return $errors;
    }
    
    public static function validateNumeric(array $fields, array $data): array {
        $errors = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field]) && !is_numeric($data[$field])) {
                $errors[$field] = "Must be a number";
            }
        }
        
        return $errors;
    }
    
    public static function validateMin(array $fields, array $data, int $min): array {
        $errors = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field]) && $data[$field] < $min) {
                $errors[$field] = "Must be at least $min";
            }
        }
        
        return $errors;
    }
    
    public static function validateMax(array $fields, array $data, int $max): array {
        $errors = [];
        
        foreach ($fields as $field) {
            if (isset($data[$field]) && $data[$field] > $max) {
                $errors[$field] = "Must be at most $max";
            }
        }
        
        return $errors;
    }
    
    public static function validateDate(string $date, string $format = 'Y-m-d'): bool {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    public static function sanitizeInput(string $input): string {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    public static function sanitizeArray(array $array): array {
        $sanitized = [];
        
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = self::sanitizeArray($value);
            } else {
                $sanitized[$key] = self::sanitizeInput($value);
            }
        }
        
        return $sanitized;
    }
    
    public static function validateQuoteData(array $data): array {
        $errors = [];
        
        // Required fields
        $required = ['client_name', 'number_of_people', 'number_of_days', 'number_of_nights', 'number_of_vehicles'];
        $errors = array_merge($errors, self::validateRequired($required, $data));
        
        // Numeric fields
        $numeric = ['number_of_people', 'number_of_days', 'number_of_nights', 'number_of_vehicles', 'profit_percentage'];
        $errors = array_merge($errors, self::validateNumeric($numeric, $data));
        
        // Minimum values
        $minErrors = self::validateMin(['number_of_people', 'number_of_days', 'number_of_vehicles'], $data, 1);
        $errors = array_merge($errors, $minErrors);
        
        $minErrors = self::validateMin(['number_of_nights'], $data, 0);
        $errors = array_merge($errors, $minErrors);
        
        // Validate days array
        if (isset($data['number_of_days']) && isset($data['days'])) {
            $expectedDays = (int)$data['number_of_days'];
            $actualDays = count($data['days']);
            
            if ($expectedDays !== $actualDays) {
                $errors['days'] = "Number of days doesn't match itinerary";
            }
        }
        
        return $errors;
    }
    
    public static function validatePricingData(array $data): array {
        $errors = [];
        
        // Required fields based on action
        $action = $data['action'] ?? '';
        
        switch ($action) {
            case 'update_park_fee':
                $required = ['park_id', 'fee_type', 'amount', 'year'];
                break;
            case 'update_crater_fee':
                $required = ['park_id', 'fee_per_vehicle', 'year'];
                break;
            case 'update_vehicle_cost':
                $required = ['cost_per_vehicle_per_day', 'year'];
                break;
            case 'update_staff_cost':
                $required = ['role', 'cost_per_day', 'year'];
                break;
            case 'add_extra':
                $required = ['name', 'category', 'charge_basis', 'price'];
                break;
            default:
                $required = [];
        }
        
        $errors = array_merge($errors, self::validateRequired($required, $data));
        
        // Validate numeric fields
        if (isset($data['amount'])) {
            if (!is_numeric($data['amount']) || $data['amount'] < 0) {
                $errors['amount'] = "Amount must be a positive number";
            }
        }
        
        if (isset($data['price'])) {
            if (!is_numeric($data['price']) || $data['price'] < 0) {
                $errors['price'] = "Price must be a positive number";
            }
        }
        
        return $errors;
    }
}