<?php
// zalopay_return.php
session_start();
include_once 'config.php';
include_once 'database.php';

class ZaloPayConfig {
    const APP_ID = "2553";
    const KEY1 = "PcY4iZIKFCIdgZvA6ueMcMHHUbRLYjPL";
    const KEY2 = "kLtgPl8HHhfvMuDHPwKfgfsY4Ydm9eIz";
}

$db = new Database();

// Mã lỗi của ZaloPay
$zaloErrorCodes = [
    "-1" => "Truy vấn thất bại, hệ thống ZaloPay gặp lỗi",
    "1" => "Thành công",
    "2" => "Giao dịch thất bại",
    "3" => "Giao dịch bị từ chối",
    "4" => "Giao dịch bị hủy",
    "5" => "Giao dịch đang được xử lý",
    "6" => "Giao dịch đã được xử lý trước đó",
    "7" => "Thông tin không hợp lệ",
    "8" => "Tài khoản không đủ tiền",
    "9" => "Giao dịch vượt quá hạn mức",
    "10" => "OTP không hợp lệ",
    "11" => "OTP hết hạn",
    "12" => "Đã vượt quá số lần nhập OTP sai",
    "13" => "Tài khoản bị tạm khóa",
    "14" => "ZaloPay chưa hỗ trợ tại quốc gia này",
    "15" => "Thông tin thẻ không hợp lệ"
];

if (isset($_GET['status']) && isset($_GET['apptransid'])) {
    // Kiểm tra trạng thái thanh toán
    $status = $_GET['status'];
    $apptransid = $_GET['apptransid'];
    
    // URL kiểm tra trạng thái
    $config = new ZaloPayConfig;
    $params = array(
        'appid' => $config::APP_ID,
        'apptransid' => $apptransid
    );
    
    $data = $params['appid'] . "|" . $params['apptransid'];
    $params['mac'] = hash_hmac('sha256', $data, $config::KEY1);
    
    try {
        // Gọi API kiểm tra trạng thái
        $context = stream_context_create(array(
            'http' => array(
                'method' => 'POST',
                'header' => 'Content-type: application/x-www-form-urlencoded',
                'content' => http_build_query($params),
                'timeout' => 30
            )
        ));
        
        $resp = @file_get_contents("https://sandbox.zalopay.com.vn/v001/tpe/getstatusbyapptransid", false, $context);
        $result = json_decode($resp, true);
        
        if ($result && isset($result['returncode'])) {
            if ($result['returncode'] == 1) {
                // Thanh toán thành công
                $updateQuery = "UPDATE Orders SET 
                            PaymentStatus = 'Completed',
                            PaymentDate = NOW()
                            WHERE ZaloPayTransId = '" . $apptransid . "'";
                $db->update($updateQuery);
                
                // Lấy order_id
                $orderQuery = "SELECT OrderID FROM Orders WHERE ZaloPayTransId = '" . $apptransid . "'";
                $order = $db->select($orderQuery)->fetch_assoc();
                
                if ($order && isset($order['OrderID'])) {
                    header("Location: camon.php?order_id=" . $order['OrderID']);
                    exit();
                } else {
                    throw new Exception("Không tìm thấy đơn hàng liên kết với giao dịch này.");
                }
            } else {
                // Thanh toán thất bại
                $errorCode = $result['returncode'];
                $errorMessage = isset($zaloErrorCodes[$errorCode]) ? $zaloErrorCodes[$errorCode] : "Lỗi không xác định (Mã: $errorCode)";
                
                $errorDetails = "Chi tiết: ";
                if (isset($result['returnmessage'])) {
                    $errorDetails .= $result['returnmessage'];
                }
                
                // Ghi log lỗi
                error_log("ZaloPay payment failed - TransID: $apptransid, Error: $errorMessage, Details: " . json_encode($result));
                
                // Lấy order_id nếu có
                $orderQuery = "SELECT OrderID FROM Orders WHERE ZaloPayTransId = '" . $apptransid . "'";
                $order = $db->select($orderQuery)->fetch_assoc();
                $orderId = ($order && isset($order['OrderID'])) ? $order['OrderID'] : 0;
                
                // Chuyển hướng về trang thanh toán với thông báo lỗi
                header("Location: thanhtoan.php?payment_error=" . urlencode($errorMessage) . 
                    "&error_details=" . urlencode($errorDetails) . 
                    "&payment_method=zalopay");
                exit();
            }
        } else {
            throw new Exception("Không nhận được phản hồi hợp lệ từ ZaloPay.");
        }
    } catch (Exception $e) {
        // Xử lý lỗi kết nối hoặc API
        $errorMessage = "Lỗi khi kiểm tra thanh toán ZaloPay";
        $errorDetails = $e->getMessage();
        
        // Ghi log lỗi
        error_log("ZaloPay API error: " . $e->getMessage() . ", TransID: $apptransid");
        
        // Chuyển hướng về trang thanh toán với thông báo lỗi
        header("Location: thanhtoan.php?payment_error=" . urlencode($errorMessage) . 
            "&error_details=" . urlencode($errorDetails) . 
            "&payment_method=zalopay");
        exit();
    }
} else {
    // Không đủ thông tin từ ZaloPay callback
    $errorMessage = "Không nhận được đủ thông tin từ ZaloPay";
    $errorDetails = "Vui lòng thử lại hoặc chọn phương thức thanh toán khác.";
    
    // Ghi log lỗi
    error_log("ZaloPay callback missing parameters: " . json_encode($_GET));
    
    // Chuyển hướng về trang thanh toán với thông báo lỗi
    header("Location: thanhtoan.php?payment_error=" . urlencode($errorMessage) . 
        "&error_details=" . urlencode($errorDetails) . 
        "&payment_method=zalopay");
    exit();
}
?>