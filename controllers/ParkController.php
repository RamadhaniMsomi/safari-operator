<?php
namespace Controllers;

use Models\Park;
use Models\ParkFee;
use Models\CraterFee;
use Includes\Auth;
use Includes\Validator;

class ParkController {
    private $auth;
    private $parkModel;
    private $parkFeeModel;
    private $craterFeeModel;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->auth->requireLogin();
        
        $this->parkModel = new Park();
        $this->parkFeeModel = new ParkFee();
        $this->craterFeeModel = new CraterFee();
    }
    
    public function index() {
        $parks = $this->parkModel->getAll();
        $this->render('parks/index', [
            'parks' => $parks,
            'title' => 'Manage Parks'
        ]);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }
        
        $this->render('parks/create', [
            'title' => 'Add New Park'
        ]);
    }
    
    public function store() {
    // Validate and sanitize input
    $data = Validator::sanitizeArray($_POST);
    
    // Validate required park fields
    $errors = Validator::validateRequired(['name', 'has_transit', 'has_crater', 'entry_fee'], $data);
    
    // Validate conditional fees
    if ($data['has_transit'] === 'yes' && empty($data['transit_fee'])) {
        $errors['transit_fee'] = 'Transit fee is required when park has transit route';
    }
    
    if ($data['has_crater'] === 'yes' && empty($data['crater_fee'])) {
        $errors['crater_fee'] = 'Crater fee is required when park has crater';
    }
    
    if (!empty($errors)) {
        $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', array_values($errors));
        $this->redirect('index.php?action=create_park');
        return;
    }
    
    try {
        // Start database transaction for atomic operation
        $db = \Config\Database::getInstance();
        $db->beginTransaction();
        
        // 1. Create the park
        $parkId = $this->parkModel->create([
            'name' => $data['name'],
            'has_transit' => $data['has_transit'],
            'has_crater' => $data['has_crater'],
            'description' => $data['description'] ?? ''
        ]);
        
        $currentYear = date('Y');
        
        // 2. Create entry fee (always required)
        $this->parkFeeModel->create([
            'park_id' => $parkId,
            'fee_type' => 'entry',
            'amount' => $data['entry_fee'],
            'effective_year' => $currentYear
        ]);
        
        // 3. Create transit fee if applicable
        if ($data['has_transit'] === 'yes' && !empty($data['transit_fee'])) {
            $this->parkFeeModel->create([
                'park_id' => $parkId,
                'fee_type' => 'transit',
                'amount' => $data['transit_fee'],
                'effective_year' => $currentYear
            ]);
        }
        
        // 4. Create crater fee if applicable
        if ($data['has_crater'] === 'yes') {
            $this->craterFeeModel->create([
                'park_id' => $parkId,
                'fee_per_vehicle' => $data['crater_fee'] ?? 295.00,
                'effective_year' => $currentYear
            ]);
        }
        
        // Commit transaction
        $db->commit();
        
        $_SESSION['success_message'] = 'Park and fees created successfully!';
        $this->redirect('index.php?action=manage_parks');
        
    } catch (\Exception $e) {
        // Rollback on error
        if (isset($db)) {
            $db->rollBack();
        }
        $_SESSION['error_message'] = 'Error creating park: ' . $e->getMessage();
        $this->redirect('index.php?action=create_park');
    }
}   
    
    public function edit(int $id) {
        $park = $this->parkModel->getById($id);
        
        if (!$park) {
            $_SESSION['error_message'] = 'Park not found!';
            $this->redirect('index.php?action=manage_parks');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update($id);
            return;
        }
        
        $this->render('parks/edit', [
            'park' => $park,
            'title' => 'Edit Park'
        ]);
    }
    
    public function update(int $id) {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['name', 'has_transit', 'has_crater', 'status'], $data);
        
        if (!empty($errors)) {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', array_values($errors));
            $this->redirect("index.php?action=edit_park&id=$id");
            return;
        }
        
        try {
            // Get current park data
            $currentPark = $this->parkModel->getById($id);
            
            // Update the park
            $success = $this->parkModel->update($id, [
                'name' => $data['name'],
                'has_transit' => $data['has_transit'],
                'has_crater' => $data['has_crater'],
                'status' => $data['status'],
                'description' => $data['description'] ?? ''
            ]);
            
            if ($success) {
                // If crater status changed from no to yes, create default crater fee
                if ($currentPark['has_crater'] === 'no' && $data['has_crater'] === 'yes') {
                    $this->craterFeeModel->create([
                        'park_id' => $id,
                        'fee_per_vehicle' => 295.00,
                        'effective_year' => date('Y')
                    ]);
                }
                
                $_SESSION['success_message'] = 'Park updated successfully!';
            } else {
                $_SESSION['error_message'] = 'Failed to update park!';
            }
            
            $this->redirect('index.php?action=manage_parks');
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error updating park: ' . $e->getMessage();
            $this->redirect("index.php?action=edit_park&id=$id");
        }
    }
    
    public function delete(int $id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error_message'] = 'Invalid request method!';
            $this->redirect('index.php?action=manage_parks');
            return;
        }
        
        try {
            // Check if park is used in any quotes
            $db = \Config\Database::getInstance();
            $checkSql = "SELECT COUNT(*) as count FROM QUOTE_DAY_PARKS qdp 
                        JOIN QUOTE_DAYS qd ON qdp.quote_day_id = qd.id 
                        WHERE qdp.park_id = ?";
            $checkStmt = $db->prepare($checkSql);
            $checkStmt->execute([$id]);
            $result = $checkStmt->fetch();
            
            if ($result && $result['count'] > 0) {
                // Park is used in quotes, can't delete, only deactivate
                $this->parkModel->update($id, ['status' => 'inactive']);
                $_SESSION['success_message'] = 'Park deactivated successfully (it is being used in quotes).';
            } else {
                // Park is not used, can delete
                $success = $this->parkModel->delete($id);
                
                if ($success) {
                    $_SESSION['success_message'] = 'Park deleted successfully!';
                } else {
                    $_SESSION['error_message'] = 'Failed to delete park!';
                }
            }
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error deleting park: ' . $e->getMessage();
        }
        
        $this->redirect('index.php?action=manage_parks');
    }
    
    public function view(int $id) {
        $park = $this->parkModel->getById($id);
        
        if (!$park) {
            $_SESSION['error_message'] = 'Park not found!';
            $this->redirect('index.php?action=manage_parks');
            return;
        }
        
        // Get park fees
        $entryFee = $this->parkFeeModel->getCurrentFee($id, 'entry');
        $transitFee = $this->parkFeeModel->getCurrentFee($id, 'transit');
        
        // Get crater fee if applicable
        $craterFee = null;
        if ($park['has_crater'] === 'yes') {
            $craterFee = $this->craterFeeModel->getCurrentFee($id);
        }
        
        // Get fee history
        $feeHistory = $this->parkFeeModel->getAllFeesForPark($id);
        
        // Get crater fee history
        $craterFeeHistory = [];
        if ($park['has_crater'] === 'yes') {
            $craterFeeHistory = $this->craterFeeModel->getFeeHistory($id);
        }
        
        $this->render('parks/view', [
            'park' => $park,
            'entryFee' => $entryFee,
            'transitFee' => $transitFee,
            'craterFee' => $craterFee,
            'feeHistory' => $feeHistory,
            'craterFeeHistory' => $craterFeeHistory,
            'title' => 'Park Details: ' . $park['name']
        ]);
    }



    
    
    public function manageFees(int $parkId) {
        // $this->auth->requireAdmin();
        
        $park = $this->parkModel->getById($parkId);
        
        if (!$park) {
            $_SESSION['error_message'] = 'Park not found!';
            $this->redirect('index.php?action=manage_parks');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->updateParkFee($parkId);
            return;
        }
        
        $currentYear = date('Y');
        $entryFee = $this->parkFeeModel->getCurrentFee($parkId, 'entry');
        $transitFee = $this->parkFeeModel->getCurrentFee($parkId, 'transit');
        $feeHistory = $this->parkFeeModel->getAllFeesForPark($parkId);
        
        $this->render('parks/manage_fees', [
            'park' => $park,
            'entryFee' => $entryFee,
            'transitFee' => $transitFee,
            'feeHistory' => $feeHistory,
            'currentYear' => $currentYear,
            'title' => 'Manage Fees: ' . $park['name']
        ]);
    }
    
    private function updateParkFee(int $parkId) {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['fee_type', 'amount', 'year'], $data);
        
        if (!empty($errors)) {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', array_values($errors));
            $this->redirect("index.php?action=manage_park_fees&id=$parkId");
            return;
        }
        
        try {
            // Deactivate old fees for the same type and year
            $this->parkFeeModel->deactivateOldFees($parkId, $data['fee_type'], $data['year']);
            
            // Create new fee
            $this->parkFeeModel->create([
                'park_id' => $parkId,
                'fee_type' => $data['fee_type'],
                'amount' => $data['amount'],
                'effective_year' => $data['year']
            ]);
            
            $_SESSION['success_message'] = 'Park fee updated successfully!';
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error updating park fee: ' . $e->getMessage();
        }
        
        $this->redirect("index.php?action=manage_park_fees&id=$parkId");
    }
    
    public function manageCraterFee(int $parkId) {
        $this->auth->requireAdmin();
        
        $park = $this->parkModel->getById($parkId);
        
        if (!$park) {
            $_SESSION['error_message'] = 'Park not found!';
            $this->redirect('index.php?action=parks');
            return;
        }
        
        if ($park['has_crater'] !== 'yes') {
            $_SESSION['error_message'] = 'This park does not have a crater!';
            $this->redirect('index.php?action=view_park&id=' . $parkId);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->updateCraterFee($parkId);
            return;
        }
        
        $currentYear = date('Y');
        $currentFee = $this->craterFeeModel->getCurrentFee($parkId);
        $feeHistory = $this->craterFeeModel->getFeeHistory($parkId);
        
        $this->render('parks/manage_crater_fee', [
            'park' => $park,
            'currentFee' => $currentFee,
            'feeHistory' => $feeHistory,
            'currentYear' => $currentYear,
            'title' => 'Manage Crater Fee: ' . $park['name']
        ]);
    }
    
    private function updateCraterFee(int $parkId) {
        $data = Validator::sanitizeArray($_POST);
        
        $errors = Validator::validateRequired(['fee_per_vehicle', 'year'], $data);
        
        if (!empty($errors)) {
            $_SESSION['error_message'] = 'Validation failed: ' . implode(', ', array_values($errors));
            $this->redirect("index.php?action=manage_crater_fee&id=$parkId");
            return;
        }
        
        try {
            // Create new crater fee (old ones remain for historical purposes)
            $this->craterFeeModel->create([
                'park_id' => $parkId,
                'fee_per_vehicle' => $data['fee_per_vehicle'],
                'effective_year' => $data['year']
            ]);
            
            $_SESSION['success_message'] = 'Crater fee updated successfully!';
            
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'Error updating crater fee: ' . $e->getMessage();
        }
        
        $this->redirect("index.php?action=manage_crater_fee&id=$parkId");
    }
    
    public function search() {
        $keyword = $_GET['q'] ?? '';
        
        if (empty($keyword)) {
            $this->redirect('index.php?action=parks');
            return;
        }
        
        $parks = $this->parkModel->search($keyword);
        
        $this->render('parks/search', [
            'parks' => $parks,
            'keyword' => $keyword,
            'title' => 'Search Parks: ' . $keyword
        ]);
    }
    
    public function apiSearch() {
        header('Content-Type: application/json');
        
        $keyword = $_GET['q'] ?? '';
        $results = [];
        
        if (!empty($keyword)) {
            $results = $this->parkModel->search($keyword);
        }
        
        echo json_encode($results);
        exit;
    }
    
    public function apiGetPark(int $id) {
    header('Content-Type: application/json');

    $park = $this->parkModel->getById($id);
    if (!$park) {
        echo json_encode([
            'success' => false,
            'message' => 'Park not found'
        ]);
        exit;
    }

    $park['entry_fee'] = $this->parkFeeModel->getCurrentFee($id, 'entry') ?: null;
    $park['transit_fee'] = $this->parkFeeModel->getCurrentFee($id, 'transit') ?: null;

    if (!empty($park['has_crater']) && $park['has_crater'] === 'yes') {
        $park['crater_fee'] = $this->craterFeeModel->getCurrentFee($id) ?: null;
    }

    echo json_encode([
        'success' => true,
        'data' => $park
    ]);
    exit;
}


public function apiGetFeeHistory() {
    header('Content-Type: application/json');
    
    $parkId = $_GET['id'] ?? 0;
    $feeType = $_GET['fee_type'] ?? 'entry';
    
    $history = [];
    if ($feeType === 'crater') {
        $history = $this->craterFeeModel->getFeeHistory($parkId);
    } else {
        $history = $this->parkFeeModel->getFeeHistory($parkId, $feeType);
    }
    
    echo json_encode([
        'success' => true,
        'data' => $history
    ]);
    exit;
}

    
    public function stats() {
        $this->auth->requireAdmin();
        
        $parks = $this->parkModel->getAll();
        
        // Calculate statistics
        $totalParks = count($parks);
        $activeParks = count(array_filter($parks, fn($p) => $p['status'] === 'active'));
        $transitParks = count(array_filter($parks, fn($p) => $p['has_transit'] === 'yes'));
        $craterParks = count(array_filter($parks, fn($p) => $p['has_crater'] === 'yes'));
        
        // Get most popular parks (based on usage in quotes)
        $db = \Config\Database::getInstance();
        $popularSql = "SELECT 
                      p.name,
                      p.has_transit,
                      p.has_crater,
                      COUNT(qdp.id) as usage_count
                      FROM PARKS p
                      LEFT JOIN QUOTE_DAY_PARKS qdp ON p.id = qdp.park_id
                      WHERE p.status = 'active'
                      GROUP BY p.id, p.name, p.has_transit, p.has_crater
                      ORDER BY usage_count DESC
                      LIMIT 10";
        $popularStmt = $db->query($popularSql);
        $popularParks = $popularStmt->fetchAll();
        
        $this->render('parks/stats', [
            'totalParks' => $totalParks,
            'activeParks' => $activeParks,
            'transitParks' => $transitParks,
            'craterParks' => $craterParks,
            'popularParks' => $popularParks,
            'title' => 'Park Statistics'
        ]);
    }
    
    public function export() {
        $this->auth->requireAdmin();
        
        $format = $_GET['format'] ?? 'csv';
        $parks = $this->parkModel->getAll();
        
        switch ($format) {
            case 'csv':
                $this->exportCsv($parks);
                break;
            case 'json':
                $this->exportJson($parks);
                break;
            case 'pdf':
                // PDF export would require a library like TCPDF or Dompdf
                // For now, redirect to print view
                $this->render('parks/export_pdf', [
                    'parks' => $parks,
                    'title' => 'Parks Export'
                ]);
                break;
            default:
                $_SESSION['error_message'] = 'Invalid export format!';
                $this->redirect('index.php?action=parks');
        }
    }
    
    private function exportCsv(array $parks) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="parks_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // CSV header
        fputcsv($output, [
            'ID', 'Name', 'Has Transit', 'Has Crater', 'Status', 
            'Entry Fee', 'Transit Fee', 'Crater Fee', 'Created At'
        ]);
        
        foreach ($parks as $park) {
            $entryFee = $this->parkFeeModel->getCurrentFee($park['id'], 'entry');
            $transitFee = $this->parkFeeModel->getCurrentFee($park['id'], 'transit');
            $craterFee = $park['has_crater'] === 'yes' ? 
                $this->craterFeeModel->getCurrentFee($park['id']) : null;
            
            fputcsv($output, [
                $park['id'],
                $park['name'],
                $park['has_transit'],
                $park['has_crater'],
                $park['status'],
                $entryFee ?: 'N/A',
                $transitFee ?: 'N/A',
                $craterFee ?: 'N/A',
                $park['created_at']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    private function exportJson(array $parks) {
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="parks_' . date('Y-m-d') . '.json"');
        
        $exportData = [];
        foreach ($parks as $park) {
            $entryFee = $this->parkFeeModel->getCurrentFee($park['id'], 'entry');
            $transitFee = $this->parkFeeModel->getCurrentFee($park['id'], 'transit');
            $craterFee = $park['has_crater'] === 'yes' ? 
                $this->craterFeeModel->getCurrentFee($park['id']) : null;
            
            $exportData[] = [
                'id' => $park['id'],
                'name' => $park['name'],
                'has_transit' => $park['has_transit'],
                'has_crater' => $park['has_crater'],
                'status' => $park['status'],
                'entry_fee' => $entryFee,
                'transit_fee' => $transitFee,
                'crater_fee' => $craterFee,
                'created_at' => $park['created_at']
            ];
        }
        
        echo json_encode($exportData, JSON_PRETTY_PRINT);
        exit;
    }
    
    private function render(string $view, array $data = []) {
        extract($data);
        require APP_ROOT . "/views/$view.php";
    }
    
    private function redirect(string $url) {
        header("Location: $url");
        exit;
    }
}