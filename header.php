<?php

include_once 'config.php';
include_once 'database.php';


$db = new Database();

//Kiểm tra tài khoản Khóa
if (isset($_SESSION['user_id'])) {
    $db = new Database();
    $query = "SELECT Status FROM Users WHERE UserID = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($user['Status'] === 'Locked') {
            // Xóa session và chuyển hướng về trang đăng nhập
            session_destroy();
            header("Location: login.php?error=account_locked");
            exit();
        }
    }
}

// Kiểm tra đăng nhập và vai trò người dùng
$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
$userRole = $isLoggedIn ? $_SESSION['role'] : '';

// Xử lý đăng xuất
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: sanpham.php");
    exit();
}

// Fetch categories
$categoriesQuery = "SELECT * FROM Categories";
$categories = $db->select($categoriesQuery);

// Handle sorting
$sortOrder = isset($_GET['sort']) ? $_GET['sort'] : '';
$productsQuery = "SELECT * FROM Products";

if ($sortOrder == 'price_high_low') {
    $productsQuery .= " ORDER BY Price DESC";
} elseif ($sortOrder == 'price_low_high') {
    $productsQuery .= " ORDER BY Price ASC";
} else {
    $productsQuery .= " ORDER BY ProductID DESC";
}

$productsQuery .= " LIMIT 8";
$products = $db->select($productsQuery);

// Get cart item count
$cartItemCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $quantity) {
        $cartItemCount += $quantity;
    }
}
?>  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="../luanvan/css/index.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Top Header -->
    <div class="top-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex gap-4">
                        <span><i class="fas fa-phone-alt me-2"></i>0123.456.789</span>
                        <span><i class="fas fa-envelope me-2"></i>support@freshfruits.com</span>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="me-4"><i class="fas fa-truck me-2"></i>Theo dõi đơn hàng</a>
                    <a href="#"><i class="fas fa-map-marker-alt me-2"></i>Tìm cửa hàng</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="index.php" style="text-decoration: none; color: green;" class="text-2xl font-bold text-green-600 flex items-center">
                    <i class="fas fa-apple-alt mr-2"></i>
                    <span>Fresh Fruits</span>
                </a>
    
                <!-- Navigation Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="nav-link hover:text-green-600">Trang chủ</a>
                    <a href="sanpham.php" class="nav-link hover:text-green-600">Sản phẩm</a>
                    
                    <a href="tintuc.php" class="nav-link hover:text-green-600">Tin tức</a>
                    <a href="#" class="nav-link hover:text-green-600">Liên hệ</a>
                    <a href="gemini.php" class="nav-link hover:text-green-600">Trợ lý AI</a>
                </div>
    
                <!-- User Actions -->
                <div class="flex items-center space-x-6">
                    
                    <!-- Giỏ hàng -->
                    <div class="nav-item me-3">
                        <a href="giohang.php" class="nav-link position-relative">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">
                                    <?php echo array_sum($_SESSION['cart']); ?>
                                </span>
                            <?php else: ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">
                                    0
                                </span>
                            <?php endif; ?>
                        </a>
                    </div>
                    
                    <!-- So sánh sản phẩm -->
                    <div class="nav-item me-3">
                        <a href="compare.php" class="nav-link position-relative">
                            <i class="fas fa-exchange-alt"></i>
                            <?php if (isset($_SESSION['compare']) && count($_SESSION['compare']) > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" id="compare-count">
                                    <?php echo count($_SESSION['compare']); ?>
                                </span>
                            <?php else: ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" id="compare-count">
                                    0
                                </span>
                            <?php endif; ?>
                        </a>
                    </div>

                    <?php if ($isLoggedIn): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-dark dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($username); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="khachhang.php"><i class="fas fa-id-card me-2"></i>Hồ sơ</a></li>
                                <?php if ($userRole == 'Admin'): ?>
                                    <li><a class="dropdown-item" href="admin_index.php"><i class="fas fa-tachometer-alt me-2"></i>Quản trị</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="?logout=1"><i class="fas fa-sign-out-alt me-2"></i>Đăng xuất</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-secondary me-2">Đăng nhập</a>
                    <?php endif; ?>
                    <!-- Mobile Menu Button -->
                    <!-- <button class="md:hidden hover:text-green-600">
                        <i class="fas fa-bars"></i>
                    </button> -->
                </div>
            </div>
        </nav>
    </header>