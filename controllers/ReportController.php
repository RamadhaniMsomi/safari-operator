<?php
// app/Controllers/ReportController.php
namespace Controllers;

use Models\Report;
use Models\Quote;
use Models\Park;
use Models\Accommodation;
use Models\Extra;

class ReportController extends BaseController {
    private $reportModel;
    private $quoteModel;
    private $parkModel;
    private $accommodationModel;
    private $extraModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
        
        $this->reportModel = new Report();
        $this->quoteModel = new Quote();
        $this->parkModel = new Park();
        $this->accommodationModel = new Accommodation();
        $this->extraModel = new Extra();
    }
    
    public function index() {
        $currentYear = date('Y');
        $revenueByMonth = $this->reportModel->getRevenueByMonth($currentYear);
        $parkPopularity = $this->reportModel->getParkPopularity();
        $accommodationPopularity = $this->reportModel->getAccommodationPopularity();
        $extraPopularity = $this->reportModel->getExtraPopularity();
        
        $this->render('admin/reports/index', [
            'revenueByMonth' => $revenueByMonth,
            'parkPopularity' => $parkPopularity,
            'accommodationPopularity' => $accommodationPopularity,
            'extraPopularity' => $extraPopularity,
            'currentYear' => $currentYear,
            'title' => 'Reports Dashboard'
        ]);
    }
    
    public function quotes() {
        // Report specific to quotes
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-t');
        
        $quotes = $this->quoteModel->getQuotesByDateRange($dateFrom, $dateTo);
        
        $this->render('admin/reports/quotes', [
            'quotes' => $quotes,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'title' => 'Quote Reports'
        ]);
    }
    
    public function revenue() {
        $year = $_GET['year'] ?? date('Y');
        $revenueByMonth = $this->reportModel->getRevenueByMonth($year);
        $totalRevenue = array_sum(array_column($revenueByMonth, 'revenue'));
        
        $this->render('admin/reports/revenue', [
            'revenueByMonth' => $revenueByMonth,
            'totalRevenue' => $totalRevenue,
            'year' => $year,
            'title' => 'Revenue Report'
        ]);
    }
    
    public function parks() {
        $parks = $this->parkModel->getAll();
        $popularity = $this->reportModel->getParkPopularity();
        
        $this->render('admin/reports/parks', [
            'parks' => $parks,
            'popularity' => $popularity,
            'title' => 'Park Usage Report'
        ]);
    }
    
    public function accommodations() {
        $accommodations = $this->accommodationModel->getAll();
        $popularity = $this->reportModel->getAccommodationPopularity();
        
        $this->render('admin/reports/accommodations', [
            'accommodations' => $accommodations,
            'popularity' => $popularity,
            'title' => 'Accommodation Usage Report'
        ]);
    }
    
    public function export() {
        $format = $_GET['format'] ?? 'csv';
        $reportType = $_GET['type'] ?? 'quotes';
        
        switch ($reportType) {
            case 'quotes':
                $this->exportQuotes($format);
                break;
            case 'revenue':
                $this->exportRevenue($format);
                break;
            case 'parks':
                $this->exportParks($format);
                break;
            default:
                $_SESSION['error_message'] = 'Invalid report type!';
                $this->redirect('index.php?action=reports');
        }
    }
    
    private function exportQuotes(string $format) {
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-t');
        $quotes = $this->reportModel->getQuotesByDateRange($dateFrom, $dateTo);
        
        if ($format === 'csv') {
            $this->exportCsv($quotes, 'quotes_' . date('Y-m-d') . '.csv');
        } elseif ($format === 'pdf') {
            $this->render('admin/reports/export_pdf', [
                'quotes' => $quotes,
                'reportType' => 'quotes',
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo
            ]);
        }
    }
    
    private function exportCsv(array $data, string $filename) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Add CSV header
        if (!empty($data)) {
            fputcsv($output, array_keys($data[0]));
        }
        
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        
        fclose($output);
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