<?php
// momo_return.php
session_start();
include_once 'config.php';
include_once 'database.php';

$db = new Database();

// Mã lỗi của MoMo
$momoErrorCodes = [
    '1' => 'Giao dịch thất bại',
    '2' => 'Giao dịch bị từ chối bởi người dùng',
    '3' => 'Số tiền không hợp lệ',
    '4' => 'Thông tin thanh toán không hợp lệ',
    '5' => 'Tài khoản MoMo không đủ tiền',
    '6' => 'Giao dịch đã tồn tại',
    '7' => 'Hết hạn giao dịch',
    '8' => 'Lỗi hệ thống MoMo',
    '9' => 'Giao dịch bị hủy',
    '10' => 'Đơn hàng không hợp lệ',
    '11' => 'Vượt quá hạn mức thanh toán',
    '12' => 'Lỗi xác thực giao dịch'
];

if (isset($_GET['resultCode'])) {
    // Lấy order_id gốc từ orderId
    $orderId = isset($_GET['orderId']) ? $_GET['orderId'] : '';
    $originalOrderId = !empty($orderId) ? explode("_", $orderId)[1] : 0;
    
    if ($_GET['resultCode'] == 0) {
        // Thanh toán thành công
        // Cập nhật trạng thái đơn hàng
        $updateQuery = "UPDATE Orders SET 
                       PaymentStatus = 'Completed',
                       MomoTransactionId = '" . $_GET['transId'] . "',
                       PaymentDate = '" . date('Y-m-d H:i:s') . "'
                       WHERE OrderID = " . $originalOrderId;
        
        $db->update($updateQuery);
        
        header("Location: camon.php?order_id=" . $originalOrderId);
        exit();
    } else {
        // Thanh toán thất bại
        $errorCode = $_GET['resultCode'];
        $errorMessage = isset($_GET['message']) ? $_GET['message'] : "Lỗi không xác định";
        
        if (isset($momoErrorCodes[$errorCode])) {
            $errorMessage = $momoErrorCodes[$errorCode] . ": " . $errorMessage;
        }
        
        $errorDetails = "Mã lỗi: " . $errorCode;
        if (isset($_GET['transId'])) {
            $errorDetails .= ", ID giao dịch MoMo: " . $_GET['transId'];
        }
        
        // Ghi log lỗi
        error_log("MoMo payment failed - Order: $originalOrderId, Error: $errorMessage, Details: " . json_encode($_GET));
        
        // Chuyển hướng về trang thanh toán với thông báo lỗi
        header("Location: thanhtoan.php?payment_error=" . urlencode($errorMessage) . 
               "&error_details=" . urlencode($errorDetails) . 
               "&payment_method=momoAtm");
        exit();
    }
} else {
    // Không nhận được thông tin từ MoMo
    $errorMessage = "Không nhận được phản hồi từ MoMo";
    $errorDetails = "Giao dịch bị gián đoạn hoặc hủy bỏ. Vui lòng thử lại hoặc chọn phương thức thanh toán khác.";
    
    // Ghi log lỗi
    error_log("MoMo payment failed - No response data received: " . json_encode($_GET));
    
    // Chuyển hướng về trang thanh toán với thông báo lỗi
    header("Location: thanhtoan.php?payment_error=" . urlencode($errorMessage) . 
           "&error_details=" . urlencode($errorDetails) . 
           "&payment_method=momoAtm");
    exit();
}
?>