<?php
// vnpay_return.php
session_start();
include_once 'config.php';
include_once 'database.php';

$db = new Database();

$vnp_HashSecret = "KD0HGE1UOV2OXULXCV7UKC69XFHR3DDQ"; // Chuỗi bí mật

$vnp_SecureHash = $_GET['vnp_SecureHash'];
$inputData = array();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}
unset($inputData['vnp_SecureHash']);
ksort($inputData);
$i = 0;
$hashData = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

// Lấy order_id gốc từ vnp_TxnRef nếu có
$originalOrderId = isset($_GET['vnp_TxnRef']) ? explode("_", $_GET['vnp_TxnRef'])[1] : 0;

// Định nghĩa các mã lỗi của VNPay
$vnpayErrorCodes = [
    '01' => 'Giao dịch đã tồn tại',
    '02' => 'Merchant không hợp lệ',
    '03' => 'Dữ liệu gửi sang không đúng định dạng',
    '04' => 'Khởi tạo GD không thành công do Website đang bị tạm khóa',
    '05' => 'Giao dịch không thành công do: Quý khách nhập sai mật khẩu thanh toán quá số lần quy định',
    '06' => 'Giao dịch không thành công do Quý khách nhập sai mật khẩu xác thực giao dịch (OTP)',
    '07' => 'Trừ tiền thành công. Giao dịch bị nghi ngờ (liên quan tới lừa đảo, giao dịch bất thường)',
    '09' => 'Giao dịch không thành công do: Thẻ/Tài khoản của khách hàng chưa đăng ký dịch vụ InternetBanking',
    '10' => 'Giao dịch không thành công do: Khách hàng xác thực thông tin thẻ/tài khoản không đúng quá 3 lần',
    '11' => 'Giao dịch không thành công do: Đã hết hạn chờ thanh toán',
    '12' => 'Giao dịch không thành công do: Thẻ bị khóa',
    '13' => 'Giao dịch không thành công do Quý khách nhập sai mật khẩu xác thực giao dịch (OTP)',
    '24' => 'Giao dịch không thành công do: Khách hàng hủy giao dịch',
    '51' => 'Giao dịch không thành công do: Tài khoản của quý khách không đủ số dư để thực hiện giao dịch',
    '65' => 'Giao dịch không thành công do: Tài khoản của Quý khách đã vượt quá hạn mức giao dịch trong ngày',
    '75' => 'Ngân hàng thanh toán đang bảo trì',
    '79' => 'Giao dịch không thành công do: KH nhập sai mật khẩu thanh toán nhiều lần',
    '99' => 'Các lỗi khác'
];

if ($secureHash == $vnp_SecureHash) {
    if ($_GET['vnp_ResponseCode'] == '00') {
        // Cập nhật trạng thái đơn hàng
        $updateQuery = "UPDATE Orders SET 
                       PaymentStatus = 'Completed',
                       VNPayTransactionId = '" . $_GET['vnp_TransactionNo'] . "',
                       PaymentDate = '" . date('Y-m-d H:i:s') . "'
                       WHERE OrderID = " . $originalOrderId;
        
        $db->update($updateQuery);
        
        // Chuyển hướng đến trang cảm ơn
        header("Location: camon.php?order_id=" . $originalOrderId);
        exit();
    } else {
        // Thanh toán không thành công
        $errorCode = $_GET['vnp_ResponseCode'];
        $errorMessage = isset($vnpayErrorCodes[$errorCode]) ? $vnpayErrorCodes[$errorCode] : "Lỗi không xác định (Mã: $errorCode)";
        
        $errorDetails = "Giao dịch thất bại, vui lòng liên hệ ngân hàng hoặc FreshFruit để được hỗ trợ.";
        if (isset($_GET['vnp_TransactionStatus'])) {
            $errorDetails .= " Trạng thái giao dịch: " . $_GET['vnp_TransactionStatus'];
        }
        
        // Ghi log lỗi
        error_log("VNPay payment failed - Order: $originalOrderId, Error: $errorMessage, Details: " . json_encode($_GET));
        
        // Chuyển hướng về trang thanh toán với thông báo lỗi
        header("Location: thanhtoan.php?payment_error=" . urlencode($errorMessage) . 
               "&error_details=" . urlencode($errorDetails) . 
               "&payment_method=vnpay");
        exit();
    }
} else {
    // Chữ ký không hợp lệ
    $errorMessage = "Lỗi bảo mật: Chữ ký không hợp lệ";
    $errorDetails = "Thông tin giao dịch không chính xác hoặc đã bị thay đổi. Vui lòng thử lại hoặc liên hệ FreshFruit.";
    
    // Ghi log lỗi
    error_log("VNPay invalid signature - Order: $originalOrderId, Hash received: $vnp_SecureHash, Hash calculated: $secureHash");
    
    // Chuyển hướng về trang thanh toán với thông báo lỗi
    header("Location: thanhtoan.php?payment_error=" . urlencode($errorMessage) . 
           "&error_details=" . urlencode($errorDetails) . 
           "&payment_method=vnpay");
    exit();
}
?>