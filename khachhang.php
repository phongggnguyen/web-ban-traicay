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
$userQuery = "SELECT * FROM Users WHERE UserID = $userId";
$userResult = $db->select($userQuery);
$user = $userResult->fetch_assoc();

// Lấy lịch sử đơn hàng
$ordersQuery = "SELECT Orders.*, 
                GROUP_CONCAT(Products.ProductName SEPARATOR ', ') as ProductNames
                FROM Orders 
                LEFT JOIN OrderDetails ON Orders.OrderID = OrderDetails.OrderID
                LEFT JOIN Products ON OrderDetails.ProductID = Products.ProductID
                WHERE Orders.UserID = $userId
                GROUP BY Orders.OrderID
                ORDER BY Orders.OrderDate DESC";
$orders = $db->select($ordersQuery);

// Xử lý đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Kiểm tra mật khẩu hiện tại
    if (password_verify($currentPassword, $user['Password'])) {
        if ($newPassword === $confirmPassword) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateQuery = "UPDATE Users SET Password = '$hashedPassword' WHERE UserID = $userId";
            
            if ($db->update($updateQuery)) {
                $passwordMessage = "Mật khẩu đã được cập nhật thành công!";
                $passwordStatus = "success";
            } else {
                $passwordMessage = "Có lỗi xảy ra khi cập nhật mật khẩu!";
                $passwordStatus = "danger";
            }
        } else {
            $passwordMessage = "Mật khẩu mới không khớp!";
            $passwordStatus = "danger";
        }
    } else {
        $passwordMessage = "Mật khẩu hiện tại không đúng!";
        $passwordStatus = "danger";
    }
}

// Xử lý cập nhật thông tin cá nhân
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $fullName = $_POST['fullname'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phone'];
    $address = $_POST['address'];
    
    // Kiểm tra tính hợp lệ của dữ liệu
    $errors = [];
    
    if (empty($fullName)) {
        $errors[] = "Họ và tên không được để trống";
    }
    
    if (empty($email)) {
        $errors[] = "Email không được để trống";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ";
    }
    
    if (empty($phoneNumber)) {
        $errors[] = "Số điện thoại không được để trống";
    } elseif (!preg_match('/^[0-9]{10,11}$/', $phoneNumber)) {
        $errors[] = "Số điện thoại không hợp lệ (10-11 số)";
    }
    
    // Nếu không có lỗi, tiến hành cập nhật
    if (empty($errors)) {
        $updateQuery = "UPDATE Users SET 
                        FullName = ?, 
                        Email = ?, 
                        PhoneNumber = ?, 
                        Address = ? 
                        WHERE UserID = ?";
        $stmt = $db->prepare($updateQuery);
        
        if ($stmt) {
            $stmt->bind_param("ssssi", $fullName, $email, $phoneNumber, $address, $userId);
            
            if ($stmt->execute()) {
                $profileMessage = "Thông tin cá nhân đã được cập nhật thành công!";
                $profileStatus = "success";
                // Cập nhật lại biến $user với thông tin mới
                $user['FullName'] = $fullName;
                $user['Email'] = $email;
                $user['PhoneNumber'] = $phoneNumber;
                $user['Address'] = $address;
            } else {
                $profileMessage = "Có lỗi xảy ra khi cập nhật thông tin!";
                $profileStatus = "danger";
            }
            $stmt->close();
        } else {
            $profileMessage = "Có lỗi xảy ra khi chuẩn bị truy vấn!";
            $profileStatus = "danger";
        }
    } else {
        $profileMessage = "Vui lòng sửa các lỗi sau: " . implode(", ", $errors);
        $profileStatus = "danger";
    }
}

// Xử lý đánh giá đơn hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $orderId = $_POST['order_id'];
    $productId = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    
    // Kiểm tra xem sản phẩm có tồn tại trong đơn hàng và chưa được đánh giá cho đơn hàng này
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
            // Sản phẩm tồn tại trong đơn hàng và chưa được đánh giá cho đơn hàng này, tiến hành thêm đánh giá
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

// Trong phần hiển thị lịch sử đơn hàng, thay đổi câu truy vấn để lấy thông tin chi tiết sản phẩm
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
                                
                                <?php if (isset($profileMessage)): ?>
                                    <div class="alert alert-<?php echo $profileStatus; ?> fade show">
                                        <i class="fas fa-<?php echo $profileStatus == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                                        <?php echo $profileMessage; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="">
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-user me-2"></i>Họ và tên</label>
                                        <input type="text" class="form-control" name="fullname" value="<?php echo htmlspecialchars($user['FullName']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-phone me-2"></i>Số điện thoại</label>
                                        <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($user['PhoneNumber']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-map-marker-alt me-2"></i>Địa chỉ</label>
                                        <input type="text" class="form-control" name="address" value="<?php echo htmlspecialchars($user['Address']); ?>" required>
                                    </div>
                                    <button type="submit" name="update_profile" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Cập nhật thông tin
                                    </button>
                                </form>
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
                                <th><i class="fas fa-brain me-2"></i>Lời khuyên</th>
                                <th><i class="fas fa-cogs me-2"></i>Hành động</th>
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
                                            <button type="button" class="btn btn-sm btn-info" onclick="getAdvice(<?php echo $order['OrderID']; ?>)">
                                                <i class="fas fa-lightbulb me-1"></i>Xem lời khuyên
                                            </button>
                                        </td>
                                        <td>
                                            <?php if ($order['OrderStatus'] == 'Đã giao hàng'): ?>
                                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal<?php echo $order['OrderID']; ?>">
                                                    <i class="fas fa-star me-1"></i>Đánh giá
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                    <!-- Modal lời khuyên dinh dưỡng -->
                                    <div class="modal fade" id="adviceModal<?php echo $order['OrderID']; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-lightbulb me-2"></i>Lời khuyên dinh dưỡng - Đơn hàng #<?php echo $order['OrderID']; ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="flex-shrink-0">
                                                            <i class="fas fa-robot fa-2x text-primary me-3"></i>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <div id="advice-loading-<?php echo $order['OrderID']; ?>" class="text-center py-4">
                                                                <div class="spinner-border text-primary" role="status">
                                                                    <span class="visually-hidden">Đang tải...</span>
                                                                </div>
                                                                <p class="mt-2 text-muted">Đang phân tích dinh dưỡng...</p>
                                                            </div>
                                                            <div id="advice-content-<?php echo $order['OrderID']; ?>" class="d-none">
                                                                <!-- Nội dung lời khuyên sẽ được thêm vào đây bằng JavaScript -->
                                                            </div>
                                                            <div id="advice-error-<?php echo $order['OrderID']; ?>" class="d-none alert alert-danger">
                                                                Không thể tải lời khuyên dinh dưỡng. Vui lòng thử lại sau.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal đánh giá -->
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
                                                                    name="comment" rows="3" required 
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
                                    <td colspan="6" class="text-center py-4">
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

        // Hàm lấy lời khuyên dinh dưỡng khi click vào nút "Xem lời khuyên"
        function getAdvice(orderId) {
            // Hiển thị modal
            const modal = new bootstrap.Modal(document.getElementById('adviceModal' + orderId));
            modal.show();
            
            // Hiển thị trạng thái loading
            document.getElementById('advice-loading-' + orderId).classList.remove('d-none');
            document.getElementById('advice-content-' + orderId).classList.add('d-none');
            document.getElementById('advice-error-' + orderId).classList.add('d-none');
            
            // Gửi yêu cầu AJAX để lấy lời khuyên
            fetch('get_nutritional_advice.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'order_id=' + orderId
            })
            .then(response => response.json())
            .then(data => {
                // Ẩn loading
                document.getElementById('advice-loading-' + orderId).classList.add('d-none');
                
                if (data.success) {
                    // Hiển thị lời khuyên
                    const adviceContentEl = document.getElementById('advice-content-' + orderId);
                    adviceContentEl.innerHTML = data.advice;
                    adviceContentEl.classList.remove('d-none');
                } else {
                    // Hiển thị lỗi
                    document.getElementById('advice-error-' + orderId).classList.remove('d-none');
                    console.error('Error fetching advice:', data.message);
                }
            })
            .catch(error => {
                // Ẩn loading và hiển thị lỗi
                document.getElementById('advice-loading-' + orderId).classList.add('d-none');
                document.getElementById('advice-error-' + orderId).classList.remove('d-none');
                console.error('Error:', error);
            });
        }
    </script>
</body>
</html>