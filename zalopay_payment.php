<?php
// zalopay_payment.php
session_start();
include_once 'config.php';
include_once 'database.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Thêm debug để xác định vấn đề
// echo "Order ID: " . $_SESSION['order_id'] . "<br>";
// echo "Amount: " . $_SESSION['total_amount'] . "<br>";

class ZaloPayConfig {
    const APP_ID = "2553"; // Test appid
    const KEY1 = "PcY4iZIKFCIdgZvA6ueMcMHHUbRLYjPL"; // Test key1
    const KEY2 = "kLtgPl8HHhfvMuDHPwKfgfsY4Ydm9eIz"; // Test key2
    const ENDPOINT = "https://sandbox.zalopay.com.vn/v001/tpe/createorder";
}

function getCurrentTimeString() {
    return date('YmdHis');
}

function getAppTransId() {
    return date('ymd') . '_' . uniqid();
}

// Tạo chuỗi MAC
function computeHmac($data, $key) {
    return hash_hmac('sha256', $data, $key);
}

// Tạo đơn hàng ZaloPay
$config = new ZaloPayConfig;
$order_id = $_SESSION['order_id'];
$amount = $_SESSION['total_amount'];

$embeddata = array(
    'merchantinfo' => 'Thanh toán đơn hàng',
    'order_id' => $order_id
);

$items = array(array(
    'itemid' => 'ID' . $order_id,
    'itemname' => 'Đơn hàng #' . $order_id,
    'itemprice' => $amount,
    'itemquantity' => 1
));

$appid = ZaloPayConfig::APP_ID;
$apptransid = getAppTransId(); // mã giao dịch có định dạng yyMMdd_xxxx
$apptime = getCurrentTimeString(); // thời gian tạo giao dịch
$appuser = "demo"; // Optional
$description = "Thanh toan don hang #" . $order_id;
$returnurl = "http://localhost/luanvan/zalopay_return.php"; // Sửa đường dẫn URL
$bankcode = "zalopayapp";

$data = $appid . "|" . $apptransid . "|" . $appuser . "|" . $amount . "|" . $apptime . "|" . $embeddata . "|" . $items;
$mac = computeHmac($data, ZaloPayConfig::KEY1);

$order = array(
    'appid' => $appid,
    'apptransid' => $apptransid,
    'appuser' => $appuser,
    'apptime' => $apptime,
    'amount' => $amount,
    'description' => $description,
    'bankcode' => $bankcode,
    'returnurl' => $returnurl,
    'embeddata' => json_encode($embeddata),
    'item' => json_encode($items),
    'mac' => $mac
);

// Thêm debug để xem dữ liệu gửi đi
// echo "<pre>Order data: ";
// print_r($order);
// echo "</pre>";

// Gọi API tạo đơn hàng
$context = stream_context_create(array(
    'http' => array(
        'method' => 'POST',
        'header' => 'Content-type: application/x-www-form-urlencoded',
        'content' => http_build_query($order)
    )
));

$resp = file_get_contents(ZaloPayConfig::ENDPOINT, false, $context);
$result = json_decode($resp, true);

// Thêm debug để xem kết quả từ ZaloPay
// echo "<pre>API Response: ";
// print_r($result);
// echo "</pre>";

if ($result['returncode'] == 1) {
    // Lưu thông tin vào database
    $db = new Database();
    $updateQuery = "UPDATE Orders SET 
                    ZaloPayTransId = '" . $apptransid . "',
                    PaymentStatus = 'Pending'
                    WHERE OrderID = " . $order_id;
    $db->update($updateQuery);
    
    // Chuyển hướng đến trang thanh toán ZaloPay
    header('Location: ' . $result['orderurl']);
    exit();
} else {
    $_SESSION['error'] = "Lỗi khi tạo thanh toán: " . $result['returnmessage'];
    header("Location: thanhtoan.php");
    exit();
}
?>