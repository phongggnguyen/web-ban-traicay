<?php
// vnpay_payment.php
                                // Ngân hàng: NCB
                                // Số thẻ: 9704198526191432198
                                // Tên chủ thẻ: NGUYEN VAN A
                                // Ngày phát hành: 07/15
                                // Mật khẩu OTP: 123456

session_start();
include_once 'config.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Thông tin cấu hình VNPay
$vnp_TmnCode = "B57XPDAQ"; // Mã website tại VNPay 
$vnp_HashSecret = "KD0HGE1UOV2OXULXCV7UKC69XFHR3DDQ"; // Chuỗi bí mật
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
$vnp_Returnurl = "http://localhost/luanvan/vnpay_return.php";


// Thông tin thanh toán
$vnp_TxnRef = time() . "_" . $_SESSION['order_id']; // Mã đơn hàng
$vnp_OrderInfo = 'Thanh toan don hang #' . $_SESSION['order_id'];
$vnp_OrderType = 'billpayment';
$vnp_Amount = $_SESSION['total_amount'] * 100; // Nhân với 100 vì VNPay yêu cầu số tiền x100
$vnp_Locale = 'vn';
$vnp_IpAddr = $_SERVER['REMOTE_ADDR'];

$inputData = array(
    "vnp_Version" => "2.1.0",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount,
    "vnp_Command" => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode" => "VND",
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_Locale" => $vnp_Locale,
    "vnp_OrderInfo" => $vnp_OrderInfo,
    "vnp_OrderType" => $vnp_OrderType,
    "vnp_ReturnUrl" => $vnp_Returnurl,
    "vnp_TxnRef" => $vnp_TxnRef
);

ksort($inputData);
$query = "";
$i = 0;
$hashdata = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashdata .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
    $query .= urlencode($key) . "=" . urlencode($value) . '&';
}

$vnp_Url = $vnp_Url . "?" . $query;
if (isset($vnp_HashSecret)) {
    $vnpSecureHash =   hash_hmac('sha512', $hashdata, $vnp_HashSecret);
    $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
}

header('Location: ' . $vnp_Url);
die();
?>