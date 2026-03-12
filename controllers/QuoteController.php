<?php
// Controllers/QuoteController.php
namespace Controllers;

use Services\QuoteCalculator;
use Models\Quote;
use Models\Park;
use Models\ParkFee;
use Models\Accommodation;
use Models\Extra;
use Models\VehicleCost;
use Models\StaffCost;
require_once __DIR__ . "/../includes/Logger.php";

class QuoteController
{
    private $quoteCalculator;
    private $quoteModel;
    private $parkModel;
    private $parkFeeModel;
    private $accommodationModel;
    private $extraModel;
    private $vehicleModel;
    private $staffModel;

    public function __construct()
    {
        $this->quoteCalculator = new QuoteCalculator();
        $this->quoteModel = new Quote();
        $this->parkModel = new Park();
        $this->parkFeeModel = new ParkFee();
        $this->accommodationModel = new Accommodation();
        $this->extraModel = new Extra();
        $this->vehicleModel = new VehicleCost();
        $this->staffModel = new StaffCost();
    }

    public function create()
    {
        try {
            $this->checkAuth();
            $parks = $this->parkModel->getWithCurrentFees();
            
            $adults = $_SESSION['temp_adults'] ?? 1;
            $children = $_SESSION['temp_children'] ?? 0;
            $childrenAges = $_SESSION['temp_children_ages'] ?? [];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Instead of saving directly, show preview
                $this->previewQuote();
            } else {

                $accommodations = $this->accommodationModel->getAllWithCurrentRates();

                // Also get child-friendly flag for each
                foreach ($accommodations as &$acc) {
                    $acc['has_child_rates'] = $this->accommodationModel->hasChildFriendlyRates($acc['id']);
                }
                $this->render('quotes/create', [
                    'parks' => $parks,
                    'accommodations' => $accommodations,
                    'extras' => $this->extraModel->getAllActive(),
                    'vehicles' => $this->vehicleModel->getAll(),
                    'staff' => $this->staffModel->getAll()
                ]);
            }
        } catch (\Throwable $e) {
            \Logger::exception($e, ['action' => 'create']);
            throw $e;
        }
    }

    /**
     * Preview the calculated quote without saving
     */
    private function previewQuote()
    {
        try {
            // Validate required fields
            $this->validateQuoteInput($_POST);

            // Log the incoming request data
            \Logger::info("Starting quote preview", [
                'post_data' => $_POST,
                'user_id' => $_SESSION['user_id']
            ]);

            // Calculate adults and children counts
            $totalPeople = (int) $_POST['number_of_people'];

            if ($totalPeople <= 0) {
                throw new \InvalidArgumentException("Number of people must be greater than 0");
            }

            $hasChildren = isset($_POST['has_children']) && $_POST['has_children'] === 'yes';

            if ($hasChildren) {
                $adultsCount = isset($_POST['adults_count']) ? (int) $_POST['adults_count'] : $totalPeople;
                $childrenCount = isset($_POST['children_count']) ? (int) $_POST['children_count'] : 0;

                if ($adultsCount + $childrenCount !== $totalPeople) {
                    throw new \InvalidArgumentException("Adults + Children must equal total people");
                }
            } else {
                $adultsCount = $totalPeople;
                $childrenCount = 0;
            }

            // Get children ages if any
            $childrenAges = [];
            if ($childrenCount > 0 && isset($_POST['children_ages']) && is_array($_POST['children_ages'])) {
                $childrenAges = array_filter($_POST['children_ages'], function ($age) {
                    return $age !== '' && is_numeric($age);
                });

                if (count($childrenAges) !== $childrenCount) {
                    throw new \InvalidArgumentException("Please provide ages for all children");
                }
            }

            // Calculate the quote
            \Logger::info("Starting quote calculation for preview");
            $calculation = $this->quoteCalculator->calculate($_POST, $adultsCount, $childrenCount, $childrenAges);

            if (!isset($calculation['success']) || !$calculation['success']) {
                throw new \RuntimeException($calculation['error'] ?? "Quote calculation failed");
            }

            // Store calculation in session for later saving
            $_SESSION['pending_quote'] = [
                'calculation' => $calculation,
                'input_data' => $_POST,
                'adults_count' => $adultsCount,
                'children_count' => $childrenCount,
                'children_ages' => $childrenAges,
                'timestamp' => time()
            ];

            \Logger::info("Quote preview generated", [
                'total_cost' => $calculation['total_cost']
            ]);

            // Show preview page
            $this->render('quotes/preview', [
                'calculation' => $calculation,
                'input_data' => $_POST
            ]);

        } catch (\Throwable $e) {
            \Logger::exception($e, ['post_data' => $_POST]);
            $this->render('quotes/create', [
                'error' => $e->getMessage(),
                'parks' => $this->parkModel->getWithCurrentFees(),
                'accommodations' => $this->accommodationModel->getAllWithCurrentRates(),
                'extras' => $this->extraModel->getAllActive(),
                'vehicles' => $this->vehicleModel->getAll(),
                'staff' => $this->staffModel->getAll()
            ]);
        }
    }

    /**
     * Save the pending quote to database
     */
    public function save()
    {
        try {
            $this->checkAuth();

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?action=create_quote');
                exit;
            }

            // Check if we have a pending quote in session
            if (!isset($_SESSION['pending_quote'])) {
                throw new \RuntimeException("No pending quote found. Please calculate again.");
            }

            $pending = $_SESSION['pending_quote'];
            $calculation = $pending['calculation'];
            $inputData = $pending['input_data'];
            $adultsCount = $pending['adults_count'];
            $childrenCount = $pending['children_count'];
            $childrenAges = $pending['children_ages'];

            \Logger::info("Saving quote to database", [
                'total_cost' => $calculation['total_cost']
            ]);

            // Prepare quote data for database
            $quoteData = [
                'client_name' => $inputData['client_name'] ?? 'Guest',
                'number_of_people' => (int) $inputData['number_of_people'],
                'number_of_adults' => $adultsCount,
                'number_of_children' => $childrenCount,
                'number_of_days' => (int) $inputData['number_of_days'],
                'number_of_nights' => (int) $inputData['number_of_nights'],
                'number_of_vehicles' => (int) $inputData['number_of_vehicles'],
                'profit_percentage' => (float) $inputData['profit_percentage'],
                'total_cost' => $calculation['total_cost'],
                'accommodation_total' => $calculation['breakdown']['accommodation']['total'] ?? 0,
                'park_fees_total' => ($calculation['breakdown']['park_fees']['total'] ?? 0) + ($calculation['breakdown']['crater_fees']['total'] ?? 0),
                'crater_fees_total' => $calculation['breakdown']['crater_fees']['total'] ?? 0,
                'vehicle_total' => $calculation['breakdown']['vehicles']['total'] ?? 0,
                'staff_total' => $calculation['breakdown']['staff']['total'] ?? 0,
                'extras_total' => $calculation['breakdown']['extras']['total'] ?? 0,
                'selling_price_per_person' => $calculation['selling_price_per_person'],
                'created_by' => $_SESSION['user_id']
            ];

            // Create quote record
            $quoteId = $this->quoteModel->create($quoteData);

            if (!$quoteId) {
                throw new \RuntimeException("Failed to create quote record");
            }

            // Save children ages if needed
            if (!empty($childrenAges) && $childrenCount > 0) {
                $this->quoteModel->saveChildrenAges($quoteId, $childrenAges);
            }

            // Create day placeholders
            $dayIds = $this->quoteModel->createQuoteDays($quoteId, (int) $inputData['number_of_days']);

            // Save Parks
            if (isset($inputData['days']) && is_array($inputData['days'])) {
                foreach ($inputData['days'] as $index => $dayData) {
                    if (!isset($dayIds[$index]))
                        continue;
                    $quoteDayId = $dayIds[$index];

                    // Save Primary Park
                    if (!empty($dayData['primary_park_id'])) {
                        $fee = $this->parkFeeModel->getCurrentFee($dayData['primary_park_id'], 'entry');
                        $includeCrater = isset($dayData['include_crater']) ? 1 : 0;

                        $sql = "INSERT INTO QUOTE_DAY_PARKS 
                                (quote_day_id, park_id, park_role, fee_type_used, fee_amount_used, include_crater) 
                                VALUES (?, ?, ?, ?, ?, ?)";
                        $stmt = $this->quoteModel->getDb()->prepare($sql);
                        $stmt->execute([
                            $quoteDayId,
                            $dayData['primary_park_id'],
                            'primary',
                            'entry',
                            $fee ?? 0,
                            $includeCrater
                        ]);
                    }

                    // Save Transit Parks
                    if (!empty($dayData['transit_parks']) && is_array($dayData['transit_parks'])) {
                        foreach ($dayData['transit_parks'] as $transitId) {
                            $tFee = $this->parkFeeModel->getCurrentFee($transitId, 'transit');

                            $sql = "INSERT INTO QUOTE_DAY_PARKS 
                                    (quote_day_id, park_id, park_role, fee_type_used, fee_amount_used, include_crater) 
                                    VALUES (?, ?, ?, ?, ?, ?)";
                            $stmt = $this->quoteModel->getDb()->prepare($sql);
                            $stmt->execute([
                                $quoteDayId,
                                $transitId,
                                'transit',
                                'transit',
                                $tFee ?? 0,
                                0
                            ]);
                        }
                    }
                }
            }

            // Save Vehicles
            if (isset($inputData['vehicles']) && is_array($inputData['vehicles'])) {
                foreach ($inputData['vehicles'] as $vehicleData) {
                    if (empty($vehicleData['vehicle_id']))
                        continue;

                    $vehicle = $this->vehicleModel->getById($vehicleData['vehicle_id']);
                    $vehicleName = $vehicle ? $vehicle['name'] : 'Unknown Vehicle';

                    $this->quoteModel->addVehicle(
                        $quoteId,
                        $vehicleName,
                        (int) ($vehicleData['quantity'] ?? 1)
                    );
                }
            }

            // Save Staff
            if (isset($inputData['staff']) && is_array($inputData['staff'])) {
                foreach ($inputData['staff'] as $staffData) {
                    if (empty($staffData['staff_id']))
                        continue;

                    $staff = $this->staffModel->getById($staffData['staff_id']);
                    $staffName = $staff ? $staff['name'] : 'Unknown Staff';
                    $quantity = (int) ($staffData['quantity'] ?? 1);

                    for ($i = 0; $i < $quantity; $i++) {
                        $this->quoteModel->addStaff($quoteId, $staffName);
                    }
                }
            }

            // Save Accommodations
            if (isset($inputData['accommodations']) && is_array($inputData['accommodations'])) {
                foreach ($inputData['accommodations'] as $accData) {
                    if (empty($accData['accommodation_id']))
                        continue;

                    // Get the rate used from calculation details
                    $rateUsed = 0;
                    foreach ($calculation['breakdown']['accommodation']['details'] as $detail) {
                        if ($detail['name'] === $this->accommodationModel->getById($accData['accommodation_id'])['name']) {
                            $rateUsed = $detail['adult_rate'];
                            break;
                        }
                    }

                    $sql = "INSERT INTO QUOTE_ACCOMMODATIONS 
                            (quote_id, accommodation_id, season, meal_plan, nights, rate_used) 
                            VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = $this->quoteModel->getDb()->prepare($sql);
                    $stmt->execute([
                        $quoteId,
                        $accData['accommodation_id'],
                        $accData['season'] ?? 'high',
                        $accData['meal_plan'] ?? 'BB',
                        $accData['nights'] ?? 1,
                        $rateUsed
                    ]);
                }
            }

            // Save Extras
            if (isset($inputData['extras']) && is_array($inputData['extras'])) {
                foreach ($inputData['extras'] as $extData) {
                    if (empty($extData['extra_id']))
                        continue;

                    $this->quoteModel->addExtra(
                        $quoteId,
                        $extData['extra_id'],
                        $extData['quantity'] ?? 1
                    );
                }
            }

            // Clear the pending quote from session
            unset($_SESSION['pending_quote']);

            \Logger::info("Quote saved successfully", [
                'quote_id' => $quoteId
            ]);

            // Redirect to view page
            header("Location: index.php?action=view_quote&id=$quoteId");
            exit;

        } catch (\Throwable $e) {
            \Logger::exception($e);
            die("Error saving quote: " . $e->getMessage());
        }
    }

    public function list()
    {
        try {
            $this->checkAuth();
            $quotes = $this->quoteModel->getAllWithCreator();

            $this->render('quotes/list', [
                'quotes' => $quotes,
                'title' => 'Quotes List'
            ]);

        } catch (\Throwable $e) {
            \Logger::exception($e);
            die("Error loading quotes: " . $e->getMessage());
        }
    }

    public function delete(){
        try {
            $this->checkAuth();
            $quote = $this->quoteModel->deleteQuote($id);
        } catch (\Throwable $e) {
            //throw $th;
        }
    }

    public function view(int $id)
    {
        try {
            $this->checkAuth();

            if ($id <= 0) {
                throw new \InvalidArgumentException("Invalid quote ID");
            }

            $details = $this->quoteModel->getQuoteDetails($id);

            if (empty($details)) {
                \Logger::error("Quote not found in database", ['quote_id' => $id]);
                die("Quote not found.");
            }

            $this->render('quotes/view', ['details' => $details]);
        } catch (\Throwable $e) {
            \Logger::exception($e);
            die("View Error: " . $e->getMessage());
        }
    }

    private function validateQuoteInput(array $data): void
    {
        $required = ['client_name', 'number_of_people', 'number_of_days', 'profit_percentage'];

        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Missing required field: $field");
            }
        }

        if (!is_numeric($data['number_of_people']) || $data['number_of_people'] <= 0) {
            throw new \InvalidArgumentException("Number of people must be a positive number");
        }

        if (!is_numeric($data['number_of_days']) || $data['number_of_days'] <= 0) {
            throw new \InvalidArgumentException("Number of days must be a positive number");
        }
    }

    private function checkAuth()
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    private function render(string $view, array $data = [])
    {
        extract($data);
        require APP_ROOT . "/views/$view.php";
    }
}