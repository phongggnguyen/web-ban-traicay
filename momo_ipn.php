<?php
// momo_ipn.php
include_once 'config.php';
include_once 'database.php';

$db = new Database();

// Nhận dữ liệu từ MoMo
$inputData = file_get_contents("php://input");
$ipnData = json_decode($inputData, true);

// Verify signature
$partnerCode = $ipnData["partnerCode"];
$accessKey = "klm05TvNBzhg7h7j"; // Thay bằng Access Key của bạn
$secretKey = "at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa"; // Thay bằng Secret Key của bạn
$orderId = $ipnData["orderId"];
$localMessage = $ipnData["localMessage"];
$message = $ipnData["message"];
$transId = $ipnData["transId"];
$orderInfo = $ipnData["orderInfo"];
$amount = $ipnData["amount"];
$errorCode = $ipnData["errorCode"];
$responseTime = $ipnData["responseTime"];
$requestId = $ipnData["requestId"];
$extraData = $ipnData["extraData"];
$payType = $ipnData["payType"];
$orderType = $ipnData["orderType"];

$rawHash = "accessKey=" . $accessKey . "&amount=" . $amount . "&extraData=" . $extraData . "&message=" . $message . "&orderId=" . $orderId . "&orderInfo=" . $orderInfo . "&orderType=" . $orderType . "&partnerCode=" . $partnerCode . "&payType=" . $payType . "&requestId=" . $requestId . "&responseTime=" . $responseTime . "&resultCode=" . $errorCode . "&transId=" . $transId;

$signature = hash_hmac("sha256", $rawHash, $secretKey);

if ($signature == $ipnData["signature"]) {
    if ($errorCode == 0) {
        $originalOrderId = explode("_", $orderId)[1];
        
        // Cập nhật trạng thái đơn hàng
        $updateQuery = "UPDATE Orders SET 
                       PaymentStatus = 'Completed',
                       MomoTransactionId = '" . $transId . "'
                       WHERE OrderID = " . $originalOrderId;
        
        $db->update($updateQuery);
        
        // Respond to MoMo
        $result = array();
        $result['message'] = "Confirm Success";
        $result['status'] = "success";
        
        echo json_encode($result);
    }
} else {
    // Invalid signature
    $result = array();
    $result['message'] = "Invalid signature";
    $result['status'] = "error";
    
    echo json_encode($result);
}
?>