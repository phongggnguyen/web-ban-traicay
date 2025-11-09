<?php
// Cấu hình cơ sở dữ liệu
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "web_traicay");


//Đăng nhập bằng google
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET');
define('GOOGLE_REDIRECT_URL', 'http://localhost/luanvan/login.php');

//Định vị Goong maps
define('GOONG_MAPS_API_KEY', 'YOUR_GOONG_MAPS_API_KEY');

//Thanh toán ZaloPay
define('ZALOPAY_APP_ID', 'YOUR_ZALOPAY_APP_ID');
define('ZALOPAY_KEY1', 'YOUR_ZALOPAY_KEY1');
define('ZALOPAY_KEY2', 'YOUR_ZALOPAY_KEY2');
define('ZALOPAY_ENDPOINT', 'https://sandbox.zalopay.com.vn/v001/tpe/createorder');

//Thanh toán MOMO
define('MOMO_PARTNER_CODE', 'YOUR_MOMO_PARTNER_CODE');
define('MOMO_ACCESS_KEY', 'YOUR_MOMO_ACCESS_KEY');
define('MOMO_SECRET_KEY', 'YOUR_MOMO_SECRET_KEY');

//Thanh toán VNPay
define('VNPAY_TMN_CODE', 'YOUR_VNPAY_TMN_CODE');
define('VNPAY_HASH_SECRET', 'YOUR_VNPAY_HASH_SECRET');
define('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');

?>