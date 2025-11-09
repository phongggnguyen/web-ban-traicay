<?php
require __DIR__ . '/vendor/autoload.php';

class GoogleSheetsManager {
    private $client;
    private $service;
    private $spreadsheetId;
    
    public function __construct($credentialsPath, $spreadsheetId) {
        $this->spreadsheetId = $spreadsheetId;
        
        // Khởi tạo Google Client
        $this->client = new Google_Client();
        $this->client->setAuthConfig($credentialsPath);
        $this->client->setScopes([Google_Service_Sheets::SPREADSHEETS]);
        
        // Khởi tạo Sheets Service
        $this->service = new Google_Service_Sheets($this->client);
    }
    
    public function saveOrder($orderData) {
        try {
            // Chuẩn bị dữ liệu để ghi
            $values = [
                [
                    $orderData['order_id'],
                    $orderData['date'],
                    $orderData['customer_name'],
                    $orderData['email'],
                    $orderData['phone'],
                    $orderData['address'],
                    $orderData['total_amount'],
                    $orderData['payment_method'],
                    $orderData['status'],
                    $orderData['products_summary']
                ]
            ];
            
            $body = new Google_Service_Sheets_ValueRange([
                'values' => $values
            ]);
            
            // Append dữ liệu vào sheet
            $result = $this->service->spreadsheets_values->append(
                $this->spreadsheetId,
                'Orders!A:J', // Thay đổi range tùy theo cấu trúc sheet
                $body,
                ['valueInputOption' => 'RAW']
            );
            
            return true;
        } catch (Exception $e) {
            error_log('Google Sheets Error: ' . $e->getMessage());
            return false;
        }
    }
    
    public function formatProductsSummary($cartItems) {
        $summary = '';
        foreach ($cartItems as $item) {
            $summary .= sprintf(
                "%s (x%d), ",
                $item['ProductName'],
                $item['Quantity']
            );
        }
        return rtrim($summary, ', ');
    }
}