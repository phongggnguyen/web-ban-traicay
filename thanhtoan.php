<?php
session_start();
include_once 'config.php';
include_once 'database.php';
// include_once 'header.php';
require_once 'GoogleSheetsManager.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$db = new Database();

// Khởi tạo Google Sheets Manager
$sheetsManager = new GoogleSheetsManager(
    'order-ggsheet-a9c71412086c.json',
    '1AdKSMp-AFbKGhysRO7Ve9AjO1LWfcUurmZTur79zIFc'   //id của google sheet
);


function sendThankYouEmail($userEmail) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'phongb2014773@student.ctu.edu.vn';
        $mail->Password = 'qhlh ubav fygz mkzq';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('phongb2014773@student.ctu.edu.vn', 'phongb2014773');
        $mail->addAddress($userEmail);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Cảm ơn bạn đã thanh toán';
        $mail->Body = '
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
                    .email-container { max-width: 600px; margin: auto; background: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
                    .header { background: #4CAF50; color: white; text-align: center; padding: 15px; border-radius: 8px 8px 0 0; }
                    .header h1 { margin: 0; font-size: 24px; }
                    .content { padding: 20px; text-align: center; }
                    .content h2 { color: #333; }
                    .content p { font-size: 16px; color: #666; }
                    .cta-button { display: inline-block; background: #4CAF50; color: white; padding: 12px 20px; border-radius: 5px; text-decoration: none; font-size: 16px; margin-top: 20px; }
                    .footer { text-align: center; padding: 10px; font-size: 14px; color: #777; }
                </style>
            </head>
            <body>
                <div class="email-container">
                    <div class="header">
                        <h1>Cảm ơn bạn đã thanh toán!</h1>
                    </div>
                    <div class="content">
                        <h2>Đơn hàng của bạn đã được xác nhận</h2>
                        <p>Chúng tôi rất vui thông báo rằng chúng tôi đã nhận được thanh toán của bạn.</p>
                        <p>Đơn hàng của bạn đang được xử lý và sẽ sớm được giao đến bạn.</p>
                        <a href="https://yourstore.com/tracking" class="cta-button">Theo dõi đơn hàng</a>
                    </div>
                    <div class="footer">
                        <p>Trân trọng, <br> Team của chúng tôi</p>
                    </div>
                </div>
            </body>
            </html>
        ';

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: " . $mail->ErrorInfo);
        return false;
    }
}

// Function to calculate distance using Haversine formula
function haversine($lat1, $lon1, $lat2, $lon2) {
    $R = 6371; // Earth's radius in kilometers
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * 
         sin($dLon / 2) * sin($dLon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    return $R * $c;
}

// Function to get discount percentage based on distance
function getDiscount($distance) {
    if ($distance < 5) return 1;
    if ($distance < 10) return 5;
    if ($distance < 20) return 10;
    return 15;
}

// Store coordinates (Đại học Cần Thơ)
$storeLat = 10.0290;
$storeLon = 105.7707;

// Get user's address coordinates from database
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userQuery = "SELECT * FROM Users WHERE UserID = $userId";
    $user = $db->select($userQuery)->fetch_assoc();
    
    // Use Goong Maps API to get coordinates from user's address
    $address = urlencode($user['Address']);
    $apiKey = GOONG_MAPS_API_KEY; // From config.php
    $geocodeUrl = "https://rsapi.goong.io/geocode?address={$address}&api_key={$apiKey}";
    
    // Add error handling around API call
    $userLat = $userLon = 0;
    $locationDiscount = 0;

    try {
        // Use cURL instead of file_get_contents for better error handling
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $geocodeUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if ($httpCode == 200) {
            $data = json_decode($response, true);
            
            if (isset($data['results'][0]['geometry']['location'])) {
                $location = $data['results'][0]['geometry']['location'];
                $userLat = $location['lat'];
                $userLon = $location['lng'];
                
                // Calculate distance and discount
                $distance = haversine($userLat, $userLon, $storeLat, $storeLon);
                $locationDiscount = getDiscount($distance);
            }
        } else {
            // Log the error
            error_log("Goong Maps API error: HTTP code $httpCode, Response: $response");
            // Use a default discount to avoid breaking the checkout
            $locationDiscount = 0;
        }
        
        curl_close($ch);
    } catch (Exception $e) {
        error_log("Exception when calling Goong Maps API: " . $e->getMessage());
        $locationDiscount = 0;
    }
}

// Calculate final amount with all discounts
$total = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $productQuery = "SELECT * FROM Products WHERE ProductID = $productId";
        $product = $db->select($productQuery)->fetch_assoc();
        $total += $product['Price'] * $quantity;
    }
} else {
    $_SESSION['cart'] = array(); // Khởi tạo giỏ hàng trống nếu chưa có
}

$final_total = $total;

// Áp dụng giảm giá theo khoảng cách (luôn áp dụng nếu có)
if (isset($locationDiscount) && $locationDiscount > 0) {
    $locationDiscountAmount = ($total * $locationDiscount) / 100;
    $final_total -= $locationDiscountAmount;
}

// Áp dụng giảm giá game nếu có
if (isset($_SESSION['game_discount'])) {
    $gameDiscountAmount = $total * $_SESSION['game_discount'];
    $final_total -= $gameDiscountAmount;
}

// Kiểm tra lỗi thanh toán từ tham số URL
$paymentError = '';
$paymentErrorDetails = '';
$lastPaymentMethod = '';

if (isset($_GET['payment_error']) && !empty($_GET['payment_error'])) {
    $paymentError = htmlspecialchars($_GET['payment_error']);
    
    if (isset($_GET['error_details'])) {
        $paymentErrorDetails = htmlspecialchars($_GET['error_details']);
    }
    
    if (isset($_GET['payment_method'])) {
        $lastPaymentMethod = htmlspecialchars($_GET['payment_method']);
    }
    
    // Lưu lại thông tin thanh toán thất bại để hiển thị
    $_SESSION['payment_error'] = [
        'message' => $paymentError,
        'details' => $paymentErrorDetails,
        'method' => $lastPaymentMethod
    ];
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy thông tin người dùng
$userId = $_SESSION['user_id'];
$userQuery = "SELECT * FROM Users WHERE UserID = $userId";
$user = $db->select($userQuery)->fetch_assoc();

// Lấy thông tin giỏ hàng
$cartItems = array();
$total = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $productQuery = "SELECT * FROM Products WHERE ProductID = $productId";
        $product = $db->select($productQuery)->fetch_assoc();
        $product['Quantity'] = $quantity;
        $product['Subtotal'] = $product['Price'] * $quantity;
        $cartItems[] = $product;
        $total += $product['Subtotal'];
    }
}

// Kiểm tra kết quả game
if (isset($_GET['game_result'])) {
    $_SESSION['has_played_game'] = true;
    if ($_GET['game_result'] === 'win') {
        $_SESSION['game_discount'] = 0.1; // Giảm giá 10%
    }
}

// Tính toán giá sau khi giảm
$final_total = $total;

// Áp dụng giảm giá theo khoảng cách (luôn áp dụng nếu có)
if (isset($locationDiscount) && $locationDiscount > 0) {
    $locationDiscountAmount = ($total * $locationDiscount) / 100;
    $final_total -= $locationDiscountAmount;
}

// Áp dụng giảm giá game nếu có
if (isset($_SESSION['game_discount'])) {
    $gameDiscountAmount = $total * $_SESSION['game_discount'];
    $final_total -= $gameDiscountAmount;
}

// Lấy phương thức thanh toán
$paymentQuery = "SELECT * FROM PaymentMethods";
$paymentMethods = $db->select($paymentQuery);

// Xử lý đặt hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Lấy thông tin từ form
        $fullName = $_POST['fullName'];
        $address = $_POST['address'];
        $phoneNumber = $_POST['phoneNumber'];
        $email = $_POST['email'];
        $paymentMethod = $_POST['paymentMethod'];
        
        // Bắt đầu transaction
        $db->getConnection()->begin_transaction();

        // Tạo đơn hàng mới
        $orderQuery = "INSERT INTO Orders (UserID, TotalAmount, ShippingAddress, PhoneNumber, Email, PaymentMethod) 
                      VALUES ($userId, $final_total, '$address', '$phoneNumber', '$email', '$paymentMethod')";
        
        $orderResult = $db->insert($orderQuery);
        
        if ($orderResult) {
            $orderId = $db->getConnection()->insert_id;

            // Chuẩn bị dữ liệu đơn hàng
            $orderData = [
                'order_id' => $orderId,
                'date' => date('Y-m-d H:i:s'),
                'customer_name' => $fullName,
                'email' => $email,
                'phone' => $phoneNumber,
                'address' => $address,
                'total_amount' => $final_total,
                'payment_method' => $paymentMethod,
                'status' => 'Mới',
                'products_summary' => $sheetsManager->formatProductsSummary($cartItems)
            ];
            
            // Lưu vào Google Sheets
            $sheetsResult = $sheetsManager->saveOrder($orderData);
            
            if (!$sheetsResult) {
                error_log("Failed to save order to Google Sheets: Order ID " . $orderId);
            }
            
            // Thêm chi tiết đơn hàng
            foreach ($cartItems as $item) {
                $productId = $item['ProductID'];
                $quantity = $item['Quantity'];
                $unitPrice = $item['Price'];
                $subtotal = $item['Subtotal'];
                
                $orderDetailQuery = "INSERT INTO OrderDetails (OrderID, ProductID, Quantity, UnitPrice, Subtotal) 
                                   VALUES ($orderId, $productId, $quantity, $unitPrice, $subtotal)";
                
                $orderDetailResult = $db->insert($orderDetailQuery);
                
                if (!$orderDetailResult) {
                    throw new Exception("Lỗi khi thêm chi tiết đơn hàng");
                }
                
                // Cập nhật số lượng sản phẩm
                $updateInventoryQuery = "UPDATE Products 
                                       SET StockQuantity = StockQuantity - $quantity 
                                       WHERE ProductID = $productId 
                                       AND StockQuantity >= $quantity";
                
                $inventoryResult = $db->update($updateInventoryQuery);
                
                if (!$inventoryResult) {
                    throw new Exception("Lỗi khi cập nhật số lượng sản phẩm");
                }
            }
            
            $db->getConnection()->commit();
            
            // Send thank you email
            $emailResult = sendThankYouEmail($email);
            if (!$emailResult) {
                error_log("Failed to send thank you email to: " . $email);
            }
            
            unset($_SESSION['cart']);

            if ($paymentMethod === 'zalopay') {
                $_SESSION['total_amount'] = $final_total;
                $_SESSION['order_id'] = $orderId;
                header("Location: zalopay_payment.php");
                exit();
            } elseif ($paymentMethod === 'momoAtm') {
                $_SESSION['total_amount'] = $final_total;
                $_SESSION['order_id'] = $orderId;
                header("Location: momo_payment.php");
                exit();
            } elseif ($paymentMethod === 'vnpay') {
                $_SESSION['total_amount'] = $final_total;
                $_SESSION['order_id'] = $orderId;
                header("Location: vnpay_payment.php");
                exit();
            } else {
                header("Location: camon.php?order_id=" . $orderId);
                exit();
            }
        }
    } catch (Exception $e) {
        $db->getConnection()->rollback();
        $_SESSION['error'] = "Đã xảy ra lỗi trong quá trình đặt hàng: " . $e->getMessage();
        header("Location: thanhtoan.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - Văn phòng phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-color: #22c55e;
            --secondary-color: #16a34a;
        }
        
        .payment-method-card {
            border: 2px solid #e5e7eb;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .payment-method-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .payment-method-card.selected {
            border-color: var(--primary-color);
            background-color: #f0fdf4;
        }

        .payment-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background-color: #f3f4f6;
        }

        .selected .payment-icon {
            background-color: var(--primary-color);
            color: white;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .cart-item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .floating-help {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            background-color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .floating-help:hover {
            transform: scale(1.1);
        }
    </style>
</head>

<body class="bg-gray-50">
    <main class="py-8">
        <div class="container">
            <?php if (!isset($_SESSION['has_played_game'])): ?>
                <div class="text-center mb-4">
                    <a href="game.php" class="btn btn-success animate__animated animate__pulse animate__infinite">
                        Chơi game để nhận giảm giá 10%!
                    </a>
                </div>
            <?php endif; ?>

            <!-- Hiển thị lỗi thanh toán nếu có -->
            <?php if (isset($_SESSION['payment_error']) || isset($_GET['payment_error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <h5 class="alert-heading">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Thanh toán không thành công!
                    </h5>
                    <p>
                        <?php 
                        if (isset($_GET['payment_error'])) {
                            echo htmlspecialchars($_GET['payment_error']);
                        } elseif (isset($_SESSION['payment_error']['message'])) {
                            echo htmlspecialchars($_SESSION['payment_error']['message']);
                        } else {
                            echo "Đã xảy ra lỗi trong quá trình thanh toán.";
                        }
                        ?>
                    </p>
                    <?php if (!empty($_SESSION['payment_error']['details']) || !empty($_GET['error_details'])): ?>
                        <hr>
                        <p class="mb-0">
                            <strong>Chi tiết lỗi:</strong> 
                            <?php 
                            if (isset($_GET['error_details'])) {
                                echo htmlspecialchars($_GET['error_details']);
                            } else {
                                echo htmlspecialchars($_SESSION['payment_error']['details']); 
                            }
                            ?>
                        </p>
                    <?php endif; ?>
                    <p class="mt-2">Vui lòng thử lại hoặc chọn phương thức thanh toán khác.</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['payment_error']); // Xóa thông báo lỗi sau khi hiển thị ?>
            <?php endif; ?>

            <form action="" method="post">
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
                            <h5 class="text-xl font-bold text-green-600 mb-4">Thông tin giao hàng</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label font-medium">Họ tên</label>
                                    <input type="text" class="form-control" name="fullName" value="<?php echo $user['FullName']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label font-medium">Số điện thoại</label>
                                    <input type="tel" class="form-control" name="phoneNumber" value="<?php echo $user['PhoneNumber']; ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label font-medium">Email</label>
                                    <input type="email" class="form-control" name="email" value="<?php echo $user['Email']; ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label font-medium">Địa chỉ</label>
                                    <input type="text" class="form-control" name="address" value="<?php echo $user['Address']; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h5 class="text-xl font-bold text-green-600 mb-4">Phương thức thanh toán</h5>
                            <div class="payment-method-card selected">
                                <div class="payment-icon">
                                    <i class="fas fa-money-bill-wave fa-lg"></i>
                                </div>
                                <div class="flex-grow">
                                    <input type="radio" name="paymentMethod" value="cod" checked class="d-none payment-radio">
                                    <div class="font-medium">Thanh toán khi nhận hàng (COD)</div>
                                    <div class="text-gray-500">Thanh toán bằng tiền mặt khi nhận hàng</div>
                                </div>
                            </div>
                            <div class="payment-method-card">
                                <div class="payment-icon">
                                    <i class="fas fa-wallet fa-lg"></i>
                                </div>
                                <div class="flex-grow">
                                    <input type="radio" name="paymentMethod" value="zalopay" class="d-none payment-radio">
                                    <div class="font-medium">Thanh toán ZaloPay</div>
                                    <div class="text-gray-500">Thanh toán qua ví ZaloPay</div>
                                </div>
                            </div>


                            <div class="payment-method-card">
                                <div class="payment-icon">
                                    <i class="fas fa-wallet fa-lg"></i>
                                </div>
                                <div class="flex-grow">
                                    <input type="radio" name="paymentMethod" value="momoAtm" class="d-none payment-radio">
                                    <div class="font-medium">Thanh toán MoMo ATM</div>
                                    <div class="text-gray-500">Thanh toán qua ví MoMo</div>
                                </div>
                            </div>
                            <div class="payment-method-card">
                                <div class="payment-icon">
                                    <i class="fas fa-credit-card fa-lg"></i>
                                </div>
                                <div class="flex-grow">
                                    <input type="radio" name="paymentMethod" value="vnpay" class="d-none payment-radio">
                                    <div class="font-medium">Thanh toán qua VNPay</div>
                                    <div class="text-gray-500">Thanh toán bằng thẻ ATM/Visa/Master/JCB</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                            <h5 class="text-xl font-bold text-green-600 mb-4">Đơn hàng của bạn</h5>
                            
                            <div class="space-y-4">
                                <?php foreach ($cartItems as $item): ?>
                                    <div class="cart-item">
                                        <img src="<?php echo $item['ImagePath']; ?>" alt="<?php echo $item['ProductName']; ?>" class="cart-item-image">
                                        <div class="flex-grow">
                                            <div class="font-medium"><?php echo $item['ProductName']; ?></div>
                                            <div class="text-gray-500"><?php echo $item['Quantity']; ?> x <?php echo number_format($item['Price'], 0, ',', '.'); ?>đ</div>
                                        </div>
                                        <div class="font-medium"><?php echo number_format($item['Subtotal'], 0, ',', '.'); ?>đ</div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="mt-4 pt-4 border-t space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tạm tính:</span>
                                    <span><?php echo number_format($total, 0, ',', '.'); ?>đ</span>
                                </div>

                                <?php if (isset($locationDiscount) && $locationDiscount > 0): ?>
                                    <div class="flex justify-between text-green-600">
                                        <span>Giảm giá theo khoảng cách (<?php echo $locationDiscount; ?>%):</span>
                                        <span>-<?php echo number_format($locationDiscountAmount, 0, ',', '.'); ?>đ</span>
                                    </div>
                                    <div class="flex justify-between text-sm text-gray-500">
                                        <span>Khoảng cách từ cửa hàng:</span>
                                        <span><?php echo number_format($distance, 2); ?> km</span>
                                    </div>
                                <?php endif; ?>

                                <?php if (isset($_SESSION['game_discount']) && $_SESSION['game_discount'] > 0): ?>
                                    <div class="flex justify-between text-green-600">
                                        <span>Giảm giá game (10%):</span>
                                        <span>-<?php echo number_format($gameDiscountAmount, 0, ',', '.'); ?>đ</span>
                                    </div>
                                <?php endif; ?>



                                <div class="flex justify-between font-bold text-lg pt-2">
                                    <span>Tổng cộng:</span>
                                    <span class="text-green-600"><?php echo number_format($final_total, 0, ',', '.'); ?>đ</span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100 mt-4 py-3 text-lg position-relative overflow-hidden animate__animated animate__pulse animate__infinite">
                                <span>Đặt hàng ngay</span>
                                <i class="fas fa-arrow-right ms-2"></i>
                            </button>

                            <div class="mt-4 text-center text-gray-500 text-sm">
                                <p class="mb-2"><i class="fas fa-shield-alt me-1"></i> Thanh toán an toàn& bảo mật</p>
                                <p><i class="fas fa-sync me-1"></i> Đổi trả miễn phí trong 24h</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <!-- Floating Help Button -->
    <div class="floating-help" onclick="toggleChatbox()">
        <i class="fas fa-comments"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Chatbox
        function toggleChatbox() {
            const chatbox = document.getElementById('chatbox');
            if (chatbox) {
                chatbox.classList.toggle('hidden');
            }
        }

        // Payment Method Selection
        const paymentCards = document.querySelectorAll('.payment-method-card');
        const paymentRadios = document.querySelectorAll('.payment-radio');

        paymentCards.forEach((card, index) => {
            card.addEventListener('click', () => {
                // Remove selected class from all cards
                paymentCards.forEach(c => c.classList.remove('selected'));
                // Add selected class to clicked card
                card.classList.add('selected');
                // Check the corresponding radio button
                paymentRadios[index].checked = true;
            });
        });

        // Chọn lại phương thức thanh toán trước đó nếu có lỗi thanh toán
        <?php if (!empty($lastPaymentMethod)): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const methodToSelect = "<?php echo $lastPaymentMethod; ?>";
            const radioToSelect = document.querySelector(`input[value="${methodToSelect}"]`);
            
            if (radioToSelect) {
                radioToSelect.checked = true;
                
                // Tìm card tương ứng và đánh dấu là đã chọn
                const cardIndex = Array.from(paymentRadios).findIndex(radio => radio.value === methodToSelect);
                if (cardIndex >= 0) {
                    // Bỏ selected class từ tất cả các cards
                    paymentCards.forEach(c => c.classList.remove('selected'));
                    // Thêm selected class vào card đã chọn trước đó
                    paymentCards[cardIndex].classList.add('selected');
                    
                    // Cuộn đến phương thức thanh toán
                    paymentCards[cardIndex].scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
        <?php endif; ?>

        // Form Validation with Sweet Alert
        document.querySelector('form').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Vui lòng điền đầy đủ thông tin bắt buộc');
            }
        });

        // Remove validation styling on input
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('is-invalid');
            });
        });

        // Format currency
        function formatCurrency(number) {
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(number);
        }
    </script>
</body>
</html>