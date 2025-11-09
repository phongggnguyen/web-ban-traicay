<?php
// vnpay_ipn.php
include_once 'config.php';
include_once 'database.php';

$db = new Database();
$vnp_HashSecret = "KD0HGE1UOV2OXULXCV7UKC69XFHR3DDQ"; // Chuỗi bí mật

$inputData = array();
$returnData = array();

foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}

$vnp_SecureHash = $inputData['vnp_SecureHash'];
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
$vnpTranId = $inputData['vnp_TransactionNo'];
$vnp_BankCode = $inputData['vnp_BankCode'];
$vnp_Amount = $inputData['vnp_Amount']/100;
$orderId = explode("_", $inputData['vnp_TxnRef'])[1];
$vnp_ResponseCode = $inputData['vnp_ResponseCode'];

$returnData['RspCode'] = '99';
$returnData['Message'] = 'Unknow error';

if ($secureHash == $vnp_SecureHash) {
    // Lấy thông tin đơn hàng từ CSDL
    $orderQuery = "SELECT * FROM Orders WHERE OrderID = " . $orderId;
    $order = $db->select($orderQuery)->fetch_assoc();
    
    if ($order != null) {
        if($order["PaymentStatus"] != 'Completed') {
            if ($inputData['vnp_ResponseCode'] == '00') {
                // Cập nhật trạng thái đơn hàng
                $updateQuery = "UPDATE Orders SET 
                               PaymentStatus = 'Completed',
                               VNPayTransactionId = '" . $vnpTranId . "',
                               PaymentDate = '" . date('Y-m-d H:i:s') . "'
                               WHERE OrderID = " . $orderId;
                
                $db->update($updateQuery);
                
                $returnData['RspCode'] = '00';
                $returnData['Message'] = 'Confirm Success';
            } else {
                $returnData['RspCode'] = '00';
                $returnData['Message'] = 'Confirm Success';
            }
        } else {
            $returnData['RspCode'] = '02';
            $returnData['Message'] = 'Order already confirmed';
        }
    } else {
        $returnData['RspCode'] = '01';
        $returnData['Message'] = 'Order not found';
    }
} else {
    $returnData['RspCode'] = '97';
    $returnData['Message'] = 'Invalid signature';
}

echo json_encode($returnData);
?>