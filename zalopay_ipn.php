<?php
// zalopay_ipn.php
include_once 'config.php';
include_once 'database.php';

class ZaloPayConfig {
    const APP_ID = "2553";
    const KEY1 = "PcY4iZIKFCIdgZvA6ueMcMHHUbRLYjPL";
    const KEY2 = "kLtgPl8HHhfvMuDHPwKfgfsY4Ydm9eIz";
}

$db = new Database();

// Nhận data từ ZaloPay
$data = file_get_contents('php://input');
$result = json_decode($data, true);

// Kiểm tra chữ ký
$checksum = hash_hmac('sha256', $result['data'], ZaloPayConfig::KEY2);
if ($checksum != $result['mac']) {
    echo json_encode(array('returncode' => -1, 'returnmessage' => 'mac not equal'));
    exit();
}

$dataJson = json_decode($result['data'], true);
$apptransid = $dataJson['apptransid'];
$status = $dataJson['status'];

if ($status == 1) { // Thanh toán thành công
    // Cập nhật trạng thái đơn hàng
    $updateQuery = "UPDATE Orders SET 
                   PaymentStatus = 'Completed',
                   PaymentDate = NOW()
                   WHERE ZaloPayTransId = '" . $apptransid . "'";
    $db->update($updateQuery);
    
    echo json_encode(array('returncode' => 1, 'returnmessage' => 'success'));
} else {
    // Thanh toán thất bại hoặc đang xử lý
    $updateQuery = "UPDATE Orders SET 
                   PaymentStatus = 'Failed'
                   WHERE ZaloPayTransId = '" . $apptransid . "'";
    $db->update($updateQuery);
    
    echo json_encode(array('returncode' => 0, 'returnmessage' => 'failed'));
}
?>