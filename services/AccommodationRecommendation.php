<?php
namespace Services;

class AccommodationRecommendation
{
    /**
     * Recommend room types based on passenger composition
     * 
     * @param int $adults Number of adults
     * @param int $children Number of children
     * @param array $childrenAges Array of child ages
     * @return array Recommended room types with priority
     */
    public static function recommendRoomTypes(int $adults, int $children = 0, array $childrenAges = []): array
    {
        $totalPax = $adults + $children;
        $recommendations = [];
        
        // CASE 1: Single adult, no children
        if ($adults === 1 && $children === 0) {
            $recommendations = [
                ['type' => 'single', 'priority' => 1, 'description' => 'Single Room (1 adult)'],
                ['type' => 'double', 'priority' => 2, 'description' => 'Double Room (can be used as single)']
            ];
        }
        
        // CASE 2: Even number of adults, no children
        elseif ($adults % 2 === 0 && $adults > 0 && $children === 0) {
            $doubleRooms = $adults / 2;
            $recommendations = [
                ['type' => 'double', 'priority' => 1, 'description' => "Double Rooms ({$doubleRooms} rooms for {$adults} adults)"],
                ['type' => 'twin', 'priority' => 2, 'description' => 'Twin Rooms (alternative)']
            ];
        }
        
        // CASE 3: One adult with children
        elseif ($adults === 1 && $children >= 1) {
            // Check if children can share based on age
            $canShare = self::canChildrenShare($childrenAges);
            
            if ($canShare) {
                $recommendations = [
                    ['type' => 'double', 'priority' => 1, 'description' => 'Double Room (1 adult + children sharing)'],
                    ['type' => 'triple', 'priority' => 2, 'description' => 'Triple Room (if children need own beds)']
                ];
            } else {
                $recommendations = [
                    ['type' => 'triple', 'priority' => 1, 'description' => 'Triple Room (children need own beds)'],
                    ['type' => 'double+single', 'priority' => 2, 'description' => 'Double + Single Room combination']
                ];
            }
        }
        
        // CASE 4: Odd number of adults (>1), no children
        elseif ($adults % 2 === 1 && $adults > 1 && $children === 0) {
            $doubleRooms = floor($adults / 2);
            $recommendations = [
                ['type' => 'double+single', 'priority' => 1, 'description' => "{$doubleRooms} Double Room(s) + 1 Single Room"],
                ['type' => 'triple', 'priority' => 2, 'description' => 'Triple Room (if available)']
            ];
        }
        
        // CASE 5: Multiple adults with children
        elseif ($adults > 1 && $children >= 1) {
            $canShare = self::canChildrenShare($childrenAges);
            $totalRooms = ceil($totalPax / 2); // Estimate
            
            if ($canShare) {
                $recommendations = [
                    ['type' => 'double', 'priority' => 1, 'description' => "Double Rooms (children sharing with adults)"],
                    ['type' => 'family', 'priority' => 2, 'description' => 'Family Rooms (if available)']
                ];
            } else {
                $recommendations = [
                    ['type' => 'triple', 'priority' => 1, 'description' => 'Triple Rooms (children need own beds)'],
                    ['type' => 'double+single', 'priority' => 2, 'description' => 'Double + Single combination']
                ];
            }
        }
        
        // CASE 6: Default fallback
        else {
            $recommendations = [
                ['type' => 'double', 'priority' => 1, 'description' => 'Double Room'],
                ['type' => 'single', 'priority' => 2, 'description' => 'Single Room'],
                ['type' => 'triple', 'priority' => 3, 'description' => 'Triple Room']
            ];
        }
        
        return $recommendations;
    }
    
    /**
     * Check if children can share rooms with adults based on ages
     * Typically children under 12 can share, older可能需要 own room
     */
    private static function canChildrenShare(array $childrenAges): bool
    {
        if (empty($childrenAges)) {
            return true;
        }
        
        foreach ($childrenAges as $age) {
            if ($age > 12) { // Configurable threshold
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Calculate room configuration based on pax
     */
    public static function calculateRoomConfiguration(int $adults, int $children = 0, array $childrenAges = []): array
    {
        $config = [
            'total_pax' => $adults + $children,
            'adults' => $adults,
            'children' => $children,
            'rooms_needed' => 0,
            'room_types' => [],
            'sharing_allowed' => self::canChildrenShare($childrenAges)
        ];
        
        // Calculate rooms needed
        if ($adults === 1 && $children === 0) {
            $config['rooms_needed'] = 1;
            $config['room_types'] = ['single'];
        }
        elseif ($adults === 1 && $children >= 1) {
            if ($config['sharing_allowed']) {
                $config['rooms_needed'] = 1;
                $config['room_types'] = ['double'];
            } else {
                $config['rooms_needed'] = 1 + ceil($children / 2);
                $config['room_types'] = ['double', 'single'];
            }
        }
        elseif ($adults % 2 === 0 && $children === 0) {
            $config['rooms_needed'] = $adults / 2;
            $config['room_types'] = ['double' => $adults / 2];
        }
        elseif ($adults % 2 === 1 && $adults > 1 && $children === 0) {
            $config['rooms_needed'] = floor($adults / 2) + 1;
            $config['room_types'] = [
                'double' => floor($adults / 2),
                'single' => 1
            ];
        }
        elseif ($adults > 0 && $children > 0) {
            // Complex calculation - simplified for now
            $config['rooms_needed'] = ceil(($adults + $children) / 2);
            $config['room_types'] = ['mixed'];
        }
        
        return $config;
    }
}