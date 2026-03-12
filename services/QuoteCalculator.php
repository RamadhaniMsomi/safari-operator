<?php
// Services/QuoteCalculator.php
namespace Services;

use Models\ParkFee;
use Models\CraterFee;
use Models\Accommodation;
use Models\Extra;
use Models\VehicleCost;
use Models\StaffCost;
use Models\Park;
require_once __DIR__ . "/../includes/Logger.php";

class QuoteCalculator
{
    private $parkFeeModel;
    private $craterFeeModel;
    private $accommodationModel;
    private $vehicleCostModel;
    private $extraModel;
    private $staffCostModel;
    private $parkModel;

    public function __construct()
    {
        $this->parkFeeModel = new ParkFee();
        $this->craterFeeModel = new CraterFee();
        $this->accommodationModel = new Accommodation();
        $this->vehicleCostModel = new VehicleCost();
        $this->extraModel = new Extra();
        $this->staffCostModel = new StaffCost();
        $this->parkModel = new Park();
    }

    public function calculate(array $data, int $adultsCount = null, int $childrenCount = null, array $childrenAges = []): array
    {
        try {
            // Validate input data
            if (!isset($data['number_of_people']) || $data['number_of_people'] <= 0) {
                throw new \InvalidArgumentException("Number of people is required and must be positive");
            }
            
            $people = (int) $data['number_of_people'];
            
            // If adults/children counts not provided, assume all are adults
            if ($adultsCount === null) {
                $adultsCount = $people;
                $childrenCount = 0;
            }
            
            // Validate that adults + children equals total people
            if ($adultsCount + $childrenCount !== $people) {
                \Logger::warning("People count mismatch", [
                    'total' => $people,
                    'adults' => $adultsCount,
                    'children' => $childrenCount
                ]);
                $adultsCount = $people - $childrenCount;
            }
            
            $totalTripDays = (int) ($data['total_trip_days'] ?? $data['number_of_days'] ?? 1);
            $activityDays = (int) ($data['number_of_days'] ?? 1);
            $vehicles = (int) $data['number_of_vehicles'];
            $profitPercentage = (float) $data['profit_percentage'];
            $year = (int) ($data['rate_year'] ?? date('Y'));
            
            \Logger::info("QuoteCalculator starting", [
                'people' => $people,
                'adults' => $adultsCount,
                'children' => $childrenCount,
                'children_ages' => $childrenAges,
                'trip_days' => $totalTripDays,
                'activity_days' => $activityDays,
                'vehicles' => $vehicles,
                'year' => $year
            ]);
           
            // Initialize detailed breakdown arrays
            $parkFeesDetails = [];
            $accommodationDetails = [];
            $vehicleDetails = [];
            $staffDetails = [];
            $extraDetails = [];
            
            // Calculate Park Fees
            $totalParkFees = 0;
            $totalCraterFees = 0;

            if (isset($data['days']) && is_array($data['days'])) {
                foreach ($data['days'] as $dayIndex => $day) {
                    $dayDetails = ['day' => $dayIndex + 1, 'parks' => []];
                    
                    // Primary Park Entry Fee
                    if (!empty($day['primary_park_id'])) {
                        // Get park details for name
                        $park = $this->parkModel->getById($day['primary_park_id']);
                        $parkName = $park ? $park['name'] : 'Unknown Park';
                        
                        // Get the active entry fee for this park and year
                        $fee = $this->parkFeeModel->getCurrentFee($day['primary_park_id'], 'entry', $year);
                        
                        if ($fee !== null) {
                            $entrySubtotal = $fee * $people;
                            $totalParkFees += $entrySubtotal;
                            
                            $dayDetails['parks'][] = [
                                'name' => $parkName,
                                'type' => 'primary',
                                'fee_per_person' => $fee,
                                'people' => $people,
                                'subtotal' => $entrySubtotal
                            ];

                            // Crater Fee - check if park has crater and user selected it
                            $hasCrater = $park && $park['has_crater'] === 'yes';
                            if ($hasCrater && isset($day['include_crater']) && $day['include_crater'] == '1') {
                                // Get crater fee amount - this might be from CraterFee model or a special fee type
                                $craterFee = $this->craterFeeModel->getCurrentFee($day['primary_park_id']);
                                
                                if ($craterFee !== null) {
                                    $craterSubtotal = $craterFee * $vehicles;
                                    $totalCraterFees += $craterSubtotal;
                                    
                                    $dayDetails['parks'][] = [
                                        'name' => $parkName,
                                        'type' => 'crater',
                                        'fee_per_vehicle' => $craterFee,
                                        'vehicles' => $vehicles,
                                        'subtotal' => $craterSubtotal
                                    ];
                                }
                            }
                        } else {
                            \Logger::warning("No active entry fee found", [
                                'park_id' => $day['primary_park_id'],
                                'year' => $year
                            ]);
                        }
                    }

                    // Transit Park Fees
                    if (!empty($day['transit_parks']) && is_array($day['transit_parks'])) {
                        foreach ($day['transit_parks'] as $transitId) {
                            // Get park details for name
                            $park = $this->parkModel->getById($transitId);
                            $parkName = $park ? $park['name'] : 'Unknown Park';
                            
                            // Get the active transit fee for this park and year
                            $tFee = $this->parkFeeModel->getCurrentFee($transitId, 'transit', $year);
                            
                            if ($tFee !== null) {
                                $transitSubtotal = $tFee * $people;
                                $totalParkFees += $transitSubtotal;
                                
                                $dayDetails['parks'][] = [
                                    'name' => $parkName,
                                    'type' => 'transit',
                                    'fee_per_person' => $tFee,
                                    'people' => $people,
                                    'subtotal' => $transitSubtotal
                                ];
                            } else {
                                \Logger::warning("No active transit fee found", [
                                    'park_id' => $transitId,
                                    'year' => $year
                                ]);
                            }
                        }
                    }
                    
                    if (!empty($dayDetails['parks'])) {
                        $parkFeesDetails[] = $dayDetails;
                    }
                }
            }

            // Calculate Vehicle Costs
            $totalVehicleCost = 0;
            if (isset($data['vehicles']) && is_array($data['vehicles'])) {
                foreach ($data['vehicles'] as $vehicleData) {
                    if (empty($vehicleData['vehicle_id'])) continue;
                    
                    $vehicleId = $vehicleData['vehicle_id'];
                    $quantity = (int) ($vehicleData['quantity'] ?? 1);
                    $pricePerDay = (float) ($vehicleData['price_per_day'] ?? 0);
                    
                    if ($pricePerDay == 0) {
                        $vehicleDetails = $this->vehicleCostModel->getById($vehicleId);
                        $pricePerDay = $vehicleDetails ? (float)($vehicleDetails['rate_per_day'] ?? 0) : 0;
                        $vehicleName = $vehicleDetails ? $vehicleDetails['name'] : 'Unknown Vehicle';
                    } else {
                        $vehicleName = 'Selected Vehicle';
                    }
                    
                    $vehicleSubtotal = $pricePerDay * $quantity * $totalTripDays;
                    $totalVehicleCost += $vehicleSubtotal;
                    
                    $vehicleDetails[] = [
                        'name' => $vehicleName,
                        'quantity' => $quantity,
                        'rate_per_day' => $pricePerDay,
                        'days' => $totalTripDays,
                        'subtotal' => $vehicleSubtotal
                    ];
                }
            }

            // Calculate Staff Costs
            $totalStaffCost = 0;
            if (isset($data['staff']) && is_array($data['staff'])) {
                foreach ($data['staff'] as $staffData) {
                    if (empty($staffData['staff_id'])) continue;
                    
                    $staffId = $staffData['staff_id'];
                    $quantity = (int) ($staffData['quantity'] ?? 1);
                    $costPerDay = (float) ($staffData['cost_per_day'] ?? 0);
                    
                    if ($costPerDay == 0) {
                        $staffDetails = $this->staffCostModel->getById($staffId);
                        $costPerDay = $staffDetails ? (float)($staffDetails['cost_per_day'] ?? 0) : 0;
                        $staffName = $staffDetails ? $staffDetails['name'] : 'Unknown Staff';
                    } else {
                        $staffName = 'Selected Staff';
                    }
                    
                    $staffSubtotal = $costPerDay * $quantity * $totalTripDays;
                    $totalStaffCost += $staffSubtotal;
                    
                    $staffDetails[] = [
                        'name' => $staffName,
                        'quantity' => $quantity,
                        'rate_per_day' => $costPerDay,
                        'days' => $totalTripDays,
                        'subtotal' => $staffSubtotal
                    ];
                }
            }

            // Calculate Accommodation Costs with Children Logic
            $accommodationCost = 0;
            
            if (!empty($data['accommodations']) && is_array($data['accommodations'])) {
                foreach ($data['accommodations'] as $index => $acc) {
                    if (empty($acc['accommodation_id'])) continue;
                    
                    $accommodationId = (int) $acc['accommodation_id'];
                    $nights = (int) ($acc['nights'] ?? 1);
                    $season = $acc['season'] ?? 'high';
                    $mealPlan = $acc['meal_plan'] ?? 'BB';
                    $roomType = $acc['room_type'];
                    // Get accommodation details
                    $accommodation = $this->accommodationModel->getById($accommodationId);
                    $accommodationName = $accommodation ? $accommodation['name'] : 'Unknown Accommodation';
                    
                    // Get the specific rate
                    $rate = $this->accommodationModel->getRoomRate(
                        $accommodationId, 
                        $season, 
                        $roomType,
                        $mealPlan, 
                        $year
                    );
                    
                    if (!$rate) {
                        \Logger::warning("No rate found for accommodation", [
                            'accommodation_id' => $accommodationId,
                            'year' => $year,
                            'season' => $season,
                            'meal_plan' => $mealPlan
                        ]);
                        continue;
                    }
                    
                    $adultPrice = (float) ($rate['room_price_per_night'] ?? 0);
                    
                    if ($adultPrice <= 0) {
                        \Logger::warning("Invalid adult price", [
                            'accommodation_id' => $accommodationId,
                            'price' => $adultPrice
                        ]);
                        continue;
                    }
                    
                    // Calculate adult cost
                    $adultCost = $adultPrice * $adultsCount * $nights;
                    
                    // Calculate child cost
                    $childCost = 0;
                    $childPricing = [];
                    
                    if ($childrenCount > 0 && !empty($childrenAges)) {
                        foreach ($childrenAges as $childAge) {
                            $childAge = (int) $childAge;
                            
                            $childPrice = $this->accommodationModel->calculateChildPrice(
                                $adultPrice, 
                                $rate, 
                                $childAge
                            );
                            
                            $childSharing = $rate['child_sharing_with_adults'] ?? 'yes';
                            
                            if ($childSharing === 'yes') {
                                $childCost += $childPrice * $nights;
                            } else {
                                $childCost += $adultPrice * $nights;
                            }
                            
                            $childPricing[] = [
                                'age' => $childAge,
                                'price_per_night' => $childPrice,
                                'sharing' => $childSharing
                            ];
                        }
                    }
                    
                    $accommodationTotal = $adultCost + $childCost;
                    $accommodationCost += $accommodationTotal;
                    
                    $accommodationDetails[] = [
                        'name' => $accommodationName,
                        'nights' => $nights,
                        'season' => $season,
                        'meal_plan' => $mealPlan,
                        'adult_rate' => $adultPrice,
                        'adult_count' => $adultsCount,
                        'adult_cost' => $adultCost,
                        'child_count' => $childrenCount,
                        'child_pricing' => $childPricing,
                        'child_cost' => $childCost,
                        'total' => $accommodationTotal
                    ];
                }
            }

            // Calculate Extra Costs
            $extraCost = 0;
            if (!empty($data['extras']) && is_array($data['extras'])) {
                foreach ($data['extras'] as $ex) {
                    if (empty($ex['extra_id'])) continue;
                    
                    $extra = $this->extraModel->getById($ex['extra_id']);
                    if (!$extra) continue;
                    
                    $qty = (int) ($ex['quantity'] ?? 1);
                    $price = (float) ($extra['price'] ?? 0);
                    $chargeBasis = $extra['charge_basis'] ?? 'one_time';
                    
                    switch ($chargeBasis) {
                        case 'per_person':
                            $extraSubtotal = $price * $people * $qty;
                            $calculation = "$price × $people people × $qty";
                            break;
                        case 'per_adult':
                            $extraSubtotal = $price * $adultsCount * $qty;
                            $calculation = "$price × $adultsCount adults × $qty";
                            break;
                        case 'per_child':
                            $extraSubtotal = $price * $childrenCount * $qty;
                            $calculation = "$price × $childrenCount children × $qty";
                            break;
                        case 'per_vehicle':
                            $extraSubtotal = $price * $vehicles * $qty;
                            $calculation = "$price × $vehicles vehicles × $qty";
                            break;
                        case 'per_day':
                            $extraSubtotal = $price * $totalTripDays * $qty;
                            $calculation = "$price × $totalTripDays days × $qty";
                            break;
                        case 'one_time':
                        default:
                            $extraSubtotal = $price * $qty;
                            $calculation = "$price × $qty";
                    }
                    
                    $extraCost += $extraSubtotal;
                    
                    $extraDetails[] = [
                        'name' => $extra['name'],
                        'quantity' => $qty,
                        'price' => $price,
                        'charge_basis' => $chargeBasis,
                        'calculation' => $calculation,
                        'subtotal' => $extraSubtotal
                    ];
                }
            }

            // Calculate Total Net Cost
            $totalNetCost = $totalParkFees + $totalCraterFees + $accommodationCost + 
                           $extraCost + $totalVehicleCost + $totalStaffCost;

            // Calculate Selling Price
            if ($adultsCount <= 0) {
                throw new \InvalidArgumentException("Number of adults must be greater than 0");
            }
            
            $sellingPricePerAdult = ($totalNetCost / $adultsCount) * (1 + ($profitPercentage / 100));
            $sellingPricePerPersonBlended = $people > 0 ? ($totalNetCost / $people) * (1 + ($profitPercentage / 100)) : 0;

            // Prepare complete response
            $result = [
                'success' => true,
                'total_cost' => $totalNetCost,
                'selling_price_per_person' => $sellingPricePerPersonBlended,
                'selling_price_per_adult' => $sellingPricePerAdult,
                'adults_count' => $adultsCount,
                'children_count' => $childrenCount,
                'total_people' => $people,
                'total_days' => $totalTripDays,
                'profit_percentage' => $profitPercentage,
                'breakdown' => [
                    'park_fees' => [
                        'total' => $totalParkFees,
                        'details' => $parkFeesDetails
                    ],
                    'crater_fees' => [
                        'total' => $totalCraterFees,
                        'details' => $parkFeesDetails // Crater fees are included in park details
                    ],
                    'accommodation' => [
                        'total' => $accommodationCost,
                        'details' => $accommodationDetails
                    ],
                    'vehicles' => [
                        'total' => $totalVehicleCost,
                        'details' => $vehicleDetails
                    ],
                    'staff' => [
                        'total' => $totalStaffCost,
                        'details' => $staffDetails
                    ],
                    'extras' => [
                        'total' => $extraCost,
                        'details' => $extraDetails
                    ]
                ],
                'input_data' => $data // Keep original input for saving later
            ];

            \Logger::info("Quote calculation complete", [
                'total_cost' => $totalNetCost,
                'breakdown' => $result['breakdown']
            ]);

            return $result;
            
        } catch (\Throwable $e) {
            \Logger::exception($e, [
                'data' => $data,
                'adults' => $adultsCount,
                'children' => $childrenCount
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}