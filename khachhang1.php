<?php
session_start();
include_once 'config.php';
include_once 'database.php';
include_once 'header.php';

$db = new Database();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Lấy thông tin người dùng
$userQuery = "SELECT * FROM Users WHERE UserID = ?";
$stmt = $db->prepare($userQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();

// Hàm gọi API Gemini AI để dự đoán dinh dưỡng dựa trên tên sản phẩm
// Hàm gọi API Gemini AI để dự đoán dinh dưỡng dựa trên tên sản phẩm
function callGeminiAPI($orderData) {
    $apiKey = "AIzaSyAG0p3rXroDBBL29Tf06lJ0WS_D4fLHvKQ"; // Thay bằng API key thật của bạn
    $url = 'https://generativelanguage.googleapis.com/v1/models/gemini-2.0-flash:generateContent';
    
    // Tạo prompt hệ thống phù hợp
    $systemPrompt = "Bạn là chuyên gia dinh dưỡng của FreshFruits - cửa hàng trái cây nhiệt đới. ";
    $systemPrompt .= "Hãy phân tích giá trị dinh dưỡng dựa trên đơn hàng của khách hàng và đưa ra lời khuyên dinh dưỡng. ";
    
    // Chuẩn bị danh sách sản phẩm để phân tích
    $productList = "";
    foreach ($orderData['products'] as $product) {
        $productList .= "- " . $product['product_name'] . " (Số lượng: " . $product['quantity'] . ")\n";
    }
    
    $systemPrompt .= "Danh sách sản phẩm trong đơn hàng #" . $orderData['order_id'] . ":\n" . $productList . "\n";
    
    $systemPrompt .= "Yêu cầu:
    1. Phân tích giá trị dinh dưỡng của các loại trái cây trên
    2. Đánh giá mức độ cân đối dinh dưỡng
    3. Xác định các chất dinh dưỡng có thể dư thừa
    4. Xác định các chất dinh dưỡng có thể thiếu hụt
    5. Đưa ra lời khuyên về việc bổ sung trái cây khác (nếu cần thiết)
    
    Trả về kết quả dưới dạng JSON với định dạng như sau:
    {
        \"summary\": \"Tóm tắt ngắn về dinh dưỡng trong đơn hàng\",
        \"nutrition_analysis\": {
            \"excess\": [\"các chất có thể dư thừa\"],
            \"deficient\": [\"các chất có thể thiếu hụt\"]
        }
    }";
    
    $parts = [['text' => $systemPrompt]];
    
    // Cấu hình request
    $postData = [
        'contents' => [
            [
                'parts' => $parts
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.2,
            'maxOutputTokens' => 2048,
            'topP' => 0.8,
            'topK' => 40
        ]
    ];
    
    // Thiết lập và thực hiện curl request
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url . '?key=' . $apiKey,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 30
    ]);
    
    $response = curl_exec($ch);
    $err = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Xử lý lỗi curl
    if ($err) {
        error_log("cURL Error: " . $err);
        return ['summary' => "Lỗi kết nối: " . $err, 'nutrition_analysis' => []];
    }
    
    // Xử lý lỗi HTTP
    if ($httpCode !== 200) {
        error_log("API call failed with HTTP code: $httpCode, Response: $response");
        $responseData = json_decode($response, true);
        $errorMessage = isset($responseData['error']['message']) 
            ? $responseData['error']['message'] 
            : 'Đã xảy ra lỗi không xác định';
        return ['summary' => "Lỗi khi gọi API (HTTP $httpCode): $errorMessage", 'nutrition_analysis' => []];
    }
    
    // Xử lý kết quả thành công
    try {
        $responseData = json_decode($response, true);
        if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
            $responseText = $responseData['candidates'][0]['content']['parts'][0]['text'];
            
            // Tìm và trích xuất JSON từ phản hồi
            if (preg_match('/\{.*\}/s', $responseText, $matches)) {
                $jsonStr = $matches[0];
                $result = json_decode($jsonStr, true);
                if ($result) {
                    return $result;
                }
            }
            
            // Nếu không thể phân tích JSON, tạo cấu trúc cơ bản
            return [
                'summary' => $responseText,
                'nutrition_analysis' => [
                    'excess' => [],
                    'deficient' => []
                ]
            ];
        }
    } catch (Exception $e) {
        error_log("JSON parsing error: " . $e->getMessage());
    }
    
    return ['summary' => "Không thể phân tích phản hồi từ API.", 'nutrition_analysis' => []];
}


// Lấy danh sách sản phẩm của shop (chỉ lấy tên để gợi ý mua thêm)
$shopProductsQuery = "SELECT ProductID, ProductName FROM Products";
$shopProductsResult = $db->select($shopProductsQuery);
$shopProducts = [];
while ($row = $shopProductsResult->fetch_assoc()) {
    $shopProducts[$row['ProductID']] = [
        'name' => $row['ProductName']
    ];
}

// Lấy lịch sử đơn hàng (không cần cột Nutrition)
$ordersQuery = "SELECT o.*, 
                GROUP_CONCAT(p.ProductName SEPARATOR '|||') as ProductNames,
                GROUP_CONCAT(p.ProductID SEPARATOR '|||') as ProductIDs,
                GROUP_CONCAT(od.Quantity SEPARATOR '|||') as Quantities
                FROM Orders o
                LEFT JOIN OrderDetails od ON o.OrderID = od.OrderID
                LEFT JOIN Products p ON od.ProductID = p.ProductID
                WHERE o.UserID = ?
                GROUP BY o.OrderID
                ORDER BY o.OrderDate DESC";

$stmt = $db->prepare($ordersQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$orders = $stmt->get_result();

// Xử lý phân tích dinh dưỡng bằng API Gemini
$nutritionSummaries = [];
while ($order = $orders->fetch_assoc()) {
    $productNames = explode('|||', $order['ProductNames']);
    $productIds = explode('|||', $order['ProductIDs']);
    $quantities = explode('|||', $order['Quantities']);

    $orderData = [];
    foreach ($productNames as $index => $name) {
        $orderData[] = [
            'product_name' => $name,
            'quantity' => $quantities[$index]
        ];
    }

    // Gọi API Gemini để dự đoán dinh dưỡng
    $apiResponse = callGeminiAPI([
        'order_id' => $order['OrderID'],
        'products' => $orderData
    ]);

    $summary = $apiResponse['summary'] ?? "Không thể tóm tắt đơn hàng.";
    $nutritionAnalysis = $apiResponse['nutrition_analysis'] ?? [];

    // Đưa ra lời khuyên dựa trên kết quả từ API
    $advice = "";
    if (!empty($nutritionAnalysis)) {
        $excess = $nutritionAnalysis['excess'] ?? [];
        $deficient = $nutritionAnalysis['deficient'] ?? [];

        if (!empty($excess)) {
            $advice .= "Bạn có thể đã dư thừa: " . implode(", ", $excess) . ". ";
        }
        if (!empty($deficient)) {
            $advice .= "Bạn có thể đang thiếu: " . implode(", ", $deficient) . ". ";
            // Gợi ý sản phẩm từ cửa hàng dựa trên chất dinh dưỡng thiếu
            foreach ($deficient as $nutrient) {
                foreach ($shopProducts as $productId => $product) {
                    $productNameLower = strtolower($product['name']);
                    if (strpos($productNameLower, 'chuối') !== false && in_array('kali', $deficient)) {
                        $advice .= "Gợi ý: Mua '{$product['name']}' để bổ sung kali. ";
                    } elseif (strpos($productNameLower, 'cam') !== false && in_array('vitamin c', $deficient)) {
                        $advice .= "Gợi ý: Mua '{$product['name']}' để bổ sung vitamin C. ";
                    } elseif (strpos($productNameLower, 'táo') !== false && in_array('chất xơ', $deficient)) {
                        $advice .= "Gợi ý: Mua '{$product['name']}' để bổ sung chất xơ. ";
                    } elseif (strpos($productNameLower, 'dưa hấu') !== false && in_array('vitamin a', $deficient)) {
                        $advice .= "Gợi ý: Mua '{$product['name']}' để bổ sung vitamin A. ";
                    } elseif (strpos($productNameLower, 'dưa lưới') !== false && in_array('vitamin a', $deficient)) {
                        $advice .= "Gợi ý: Mua '{$product['name']}' để bổ sung vitamin A. ";
                    }
                }
            }
        }
    } else {
        $advice = "Không có lời khuyên cụ thể do không phân tích được dinh dưỡng.";
    }

    $nutritionSummaries[$order['OrderID']] = [
        'summary' => $summary,
        'advice' => $advice
    ];
}
$orders->data_seek(0);

// Xử lý đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    if (password_verify($currentPassword, $user['Password'])) {
        if ($newPassword === $confirmPassword) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateQuery = "UPDATE Users SET Password = ? WHERE UserID = ?";
            $stmt = $db->prepare($updateQuery);
            $stmt->bind_param("si", $hashedPassword, $userId);
            
            if ($stmt->execute()) {
                $passwordMessage = "Mật khẩu đã được cập nhật thành công!";
                $passwordStatus = "success";
            } else {
                $passwordMessage = "Có lỗi xảy ra khi cập nhật mật khẩu!";
                $passwordStatus = "danger";
            }
            $stmt->close();
        } else {
            $passwordMessage = "Mật khẩu mới không khớp!";
            $passwordStatus = "danger";
        }
    } else {
        $passwordMessage = "Mật khẩu hiện tại không đúng!";
        $passwordStatus = "danger";
    }
}

// Xử lý đánh giá đơn hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $orderId = $_POST['order_id'];
    $productId = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    
    $checkProductQuery = "SELECT od.* FROM OrderDetails od
                         LEFT JOIN Reviews r ON r.UserID = ? AND r.ProductID = od.ProductID AND r.OrderID = od.OrderID
                         WHERE od.OrderID = ? AND od.ProductID = ? AND r.ReviewID IS NULL";
    $stmt = $db->prepare($checkProductQuery);

    if ($stmt === false) {
        $reviewMessage = "Lỗi chuẩn bị truy vấn: " . $db->link->error;
        $reviewStatus = "danger";
    } else {
        $stmt->bind_param("iii", $userId, $orderId, $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $reviewQuery = "INSERT INTO Reviews (UserID, ProductID, OrderID, Rating, Comment) VALUES (?, ?, ?, ?, ?)";
            $stmt = $db->prepare($reviewQuery);
            
            if ($stmt === false) {
                $reviewMessage = "Lỗi chuẩn bị truy vấn chèn: " . $db->link->error;
                $reviewStatus = "danger";
            } else {
                $stmt->bind_param("iiiis", $userId, $productId, $orderId, $rating, $comment);
                
                if ($stmt->execute()) {
                    $reviewMessage = "Đánh giá của bạn đã được gửi thành công!";
                    $reviewStatus = "success";
                } else {
                    $reviewMessage = "Có lỗi xảy ra khi gửi đánh giá: " . $stmt->error;
                    $reviewStatus = "danger";
                }
            }
        } else {
            $reviewMessage = "Sản phẩm không tồn tại trong đơn hàng này hoặc đã được đánh giá trước đó!";
            $reviewStatus = "danger";
        }
        
        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Khách Hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .star-rating {
            display: inline-block;
            font-size: 0;
            position: relative;
        }
        .star-rating input {
            display: none;
        }
        .star-rating label {
            float: right;
            padding: 0 2px;
            font-size: 24px;
            color: #ccc;
            cursor: pointer;
        }
        .star-rating label:before {
            content: '\2605';
        }
        .star-rating input:checked ~ label {
            color: #f90;
        }
        .star-rating:not(:checked) > label:hover,
        .star-rating:not(:checked) > label:hover ~ label {
            color: #fc0;
        }

        
    </style>
</head>
<body>
    <div class="container dashboard-container py-5">
        <h1><i class="fas fa-user-circle me-2"></i>Trang Khách Hàng</h1>

        <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                    <i class="fas fa-user me-2"></i>Thông tin cá nhân
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                    <i class="fas fa-shopping-bag me-2"></i>Đơn hàng
                </button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <!-- Tab Thông tin cá nhân -->
            <div class="tab-pane fade show active" id="profile" role="tabpanel">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="card shadow-sm rounded-3 mb-4">
                            <div class="card-body">
                                <h2 class="h4 mb-4"><i class="fas fa-user-circle me-2"></i>Thông tin cá nhân</h2>
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-user me-2"></i>Họ và tên</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['FullName']); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['Email']); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-phone me-2"></i>Số điện thoại</label>
                                    <input type="tel" class="form-control" value="<?php echo htmlspecialchars($user['PhoneNumber']); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label"><i class="fas fa-map-marker-alt me-2"></i>Địa chỉ</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['Address']); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Form đổi mật khẩu -->
                        <div class="card shadow-sm rounded-3">
                            <div class="card-body">
                                <h3 class="h4 mb-4"><i class="fas fa-key me-2"></i>Thay đổi mật khẩu</h3>
                                <?php if (isset($passwordMessage)): ?>
                                    <div class="alert alert-<?php echo $passwordStatus; ?> fade show">
                                        <i class="fas fa-<?php echo $passwordStatus == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                                        <?php echo $passwordMessage; ?>
                                    </div>
                                <?php endif; ?>
                                <form method="POST" action="">
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">
                                            <i class="fas fa-lock me-2"></i>Mật khẩu hiện tại
                                        </label>
                                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">
                                            <i class="fas fa-key me-2"></i>Mật khẩu mới
                                        </label>
                                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">
                                            <i class="fas fa-check-circle me-2"></i>Xác nhận mật khẩu mới
                                        </label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    </div>
                                    <button type="submit" name="change_password" class="btn btn-primary">
                                        <i class="fas fa-sync-alt me-2"></i>Đổi mật khẩu
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Đơn hàng -->
            <div class="tab-pane fade" id="orders" role="tabpanel">
                <h2 class="h4 mb-4"><i class="fas fa-shopping-bag me-2"></i>Lịch sử mua hàng</h2>
                <?php if (isset($reviewMessage)): ?>
                    <div class="alert alert-<?php echo $reviewStatus; ?> fade show">
                        <i class="fas fa-<?php echo $reviewStatus == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                        <?php echo $reviewMessage; ?>
                    </div>
                <?php endif; ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag me-2"></i>Mã đơn hàng</th>
                                <th><i class="fas fa-box me-2"></i>Sản phẩm</th>
                                <th><i class="fas fa-calendar me-2"></i>Ngày mua</th>
                                <th><i class="fas fa-money-bill-wave me-2"></i>Tổng tiền</th>
                                <th><i class="fas fa-info-circle me-2"></i>Trạng thái</th>
                                <th><i class="fas fa-cogs me-2"></i>Hành động</th>
                                <th><i class="fas fa-apple-alt me-2"></i>Dinh dưỡng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($orders && $orders->num_rows > 0): ?>
                                <?php while ($order = $orders->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $order['OrderID']; ?></td>
                                        <td>
                                            <?php 
                                            $products = explode('|||', $order['ProductNames']);
                                            foreach ($products as $product) {
                                                echo "<div class='mb-1'><i class='fas fa-circle me-2 small'></i>" . htmlspecialchars($product) . "</div>";
                                            }
                                            ?>
                                        </td>
                                        <td><i class="far fa-calendar-alt me-2"></i><?php echo date('d/m/Y', strtotime($order['OrderDate'])); ?></td>
                                        <td><i class="fas fa-tags me-2"></i><?php echo number_format($order['TotalAmount'], 0, ',', '.'); ?>đ</td>
                                        <td>
                                            <?php
                                            $statusIcon = '';
                                            $statusClass = '';
                                            switch ($order['OrderStatus']) {
                                                case 'Chờ xác nhận':
                                                    $statusIcon = 'clock';
                                                    $statusClass = 'bg-warning text-dark';
                                                    break;
                                                case 'Đã xác nhận':
                                                    $statusIcon = 'check-circle';
                                                    $statusClass = 'bg-info';
                                                    break;
                                                case 'Đang giao hàng':
                                                    $statusIcon = 'shipping-fast';
                                                    $statusClass = 'bg-primary';
                                                    break;
                                                case 'Đã giao hàng':
                                                    $statusIcon = 'check-double';
                                                    $statusClass = 'bg-success';
                                                    break;
                                                case 'Đã hủy':
                                                    $statusIcon = 'times-circle';
                                                    $statusClass = 'bg-danger';
                                                    break;
                                                default:
                                                    $statusIcon = 'question-circle';
                                                    $statusClass = 'bg-secondary';
                                            }
                                            ?>
                                            <span class="badge <?php echo $statusClass; ?>">
                                                <i class="fas fa-<?php echo $statusIcon; ?> me-1"></i>
                                                <?php echo $order['OrderStatus']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($order['OrderStatus'] == 'Đã giao hàng'): ?>
                                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal<?php echo $order['OrderID']; ?>">
                                                    <i class="fas fa-star me-1"></i>Đánh giá
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#nutritionModal<?php echo $order['OrderID']; ?>">
                                                <i class="fas fa-info-circle me-1"></i>Xem
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal dinh dưỡng -->
                                    <div class="modal fade" id="nutritionModal<?php echo $order['OrderID']; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-apple-alt me-2"></i>Dinh dưỡng đơn hàng #<?php echo $order['OrderID']; ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Tóm tắt:</strong> <?php echo htmlspecialchars($nutritionSummaries[$order['OrderID']]['summary']); ?></p>
                                                    <p><strong>Lời khuyên:</strong> <?php echo htmlspecialchars($nutritionSummaries[$order['OrderID']]['advice']); ?></p>
                                                    <?php if (strpos($nutritionSummaries[$order['OrderID']]['summary'], 'Lỗi') !== false): ?>
                                                        <p class="text-danger">Vui lòng kiểm tra lại API hoặc dữ liệu.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal đánh giá (giữ nguyên) -->
                                    <div class="modal fade" id="reviewModal<?php echo $order['OrderID']; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-star me-2"></i>Đánh giá đơn hàng #<?php echo $order['OrderID']; ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form method="POST" action="">
                                                        <input type="hidden" name="order_id" value="<?php echo $order['OrderID']; ?>">
                                                        <div class="mb-3">
                                                            <label for="product<?php echo $order['OrderID']; ?>" class="form-label">
                                                                <i class="fas fa-box me-2"></i>Chọn sản phẩm
                                                            </label>
                                                            <select class="form-select" id="product<?php echo $order['OrderID']; ?>" name="product_id" required>
                                                                <?php
                                                                $productNames = explode('|||', $order['ProductNames']);
                                                                $productIDs = explode('|||', $order['ProductIDs']);
                                                                $quantities = explode('|||', $order['Quantities']);
                                                                foreach ($productNames as $index => $name) {
                                                                    echo "<option value='{$productIDs[$index]}'>{$name} (SL: {$quantities[$index]})</option>";
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="mb-4">
                                                            <label class="form-label d-block">
                                                                <i class="fas fa-star me-2"></i>Đánh giá sản phẩm
                                                            </label>
                                                            <div class="star-rating">
                                                                <?php for($i = 5; $i >= 1; $i--): ?>
                                                                    <input type="radio" id="star<?php echo $i . $order['OrderID']; ?>" 
                                                                        name="rating" value="<?php echo $i; ?>" required />
                                                                    <label for="star<?php echo $i . $order['OrderID']; ?>"></label>
                                                                <?php endfor; ?>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="comment<?php echo $order['OrderID']; ?>" class="form-label">
                                                                <i class="fas fa-comment me-2"></i>Nhận xét của bạn
                                                            </label>
                                                            <textarea class="form-control" id="comment<?php echo $order['OrderID']; ?>" 
                                                                    name="comment" rows="3" 
                                                                    placeholder="Hãy chia sẻ trải nghiệm của bạn về sản phẩm..."></textarea>
                                                        </div>
                                                        <button type="submit" name="submit_review" class="btn btn-primary">
                                                            <i class="fas fa-paper-plane me-2"></i>Gửi đánh giá
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-shopping-cart fa-3x mb-3 text-muted"></i>
                                        <p class="text-muted mb-0">Chưa có đơn hàng nào</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        //Chuyển hướng từ trang camon
        document.addEventListener('DOMContentLoaded', function() {
            // Get the 'tab' parameter from the URL
            const urlParams = new URLSearchParams(window.location.search);
            const tabParam = urlParams.get('tab');

            // If the 'tab' parameter is 'orders', switch to the orders tab
            if (tabParam === 'orders') {
                const ordersTab = document.querySelector('#orders-tab');
                const ordersTabInstance = new bootstrap.Tab(ordersTab);
                ordersTabInstance.show();

                // Scroll to the orders section
                const ordersSection = document.querySelector('#orders');
                if (ordersSection) {
                    ordersSection.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    </script>
</body>
</html>