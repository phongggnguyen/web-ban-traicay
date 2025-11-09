<?php
session_start();
include_once 'config.php';
include_once 'database.php';
include_once 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$db = new Database();

// Existing overview statistics functions
function safeQuery($db, $query, $default = null) {
    $result = $db->select($query);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return $default;
}

// Pagination function
function getPagination($total, $perPage, $currentPage, $sectionId) {
    $totalPages = ceil($total / $perPage);
    
    $html = '';
    if ($totalPages > 1) {
        $html .= '<nav aria-label="Phân trang">';
        $html .= '<ul class="pagination justify-content-center">';
        
        // Previous button
        $html .= '<li class="page-item ' . (($currentPage <= 1) ? 'disabled' : '') . '">';
        $html .= '<a class="page-link" href="?page=' . ($currentPage-1) . '&section=' . $sectionId . '#' . $sectionId . '" aria-label="Previous">';
        $html .= '<span aria-hidden="true">&laquo;</span></a></li>';
        
        // Calculate range of page numbers to display
        $startPage = max(1, $currentPage - 2);
        $endPage = min($totalPages, $currentPage + 2);
        
        // Always show first page
        if ($startPage > 1) {
            $html .= '<li class="page-item"><a class="page-link" href="?page=1&section=' . $sectionId . '#' . $sectionId . '">1</a></li>';
            if ($startPage > 2) {
                $html .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            }
        }
        
        // Display page numbers
        for ($i = $startPage; $i <= $endPage; $i++) {
            $html .= '<li class="page-item ' . (($currentPage == $i) ? 'active' : '') . '">';
            $html .= '<a class="page-link" href="?page=' . $i . '&section=' . $sectionId . '#' . $sectionId . '">' . $i . '</a>';
            $html .= '</li>';
        }
        
        // Always show last page
        if ($endPage < $totalPages) {
            if ($endPage < $totalPages - 1) {
                $html .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            }
            $html .= '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . '&section=' . $sectionId . '#' . $sectionId . '">' . $totalPages . '</a></li>';
        }
        
        // Next button
        $html .= '<li class="page-item ' . (($currentPage >= $totalPages) ? 'disabled' : '') . '">';
        $html .= '<a class="page-link" href="?page=' . ($currentPage+1) . '&section=' . $sectionId . '#' . $sectionId . '" aria-label="Next">';
        $html .= '<span aria-hidden="true">&raquo;</span></a></li>';
        
        $html .= '</ul></nav>';
    }
    
    return $html;
}

$totalRevenueQuery = "SELECT SUM(TotalAmount) as TotalRevenue FROM Orders";
$totalRevenue = safeQuery($db, $totalRevenueQuery, ['TotalRevenue' => 0])['TotalRevenue'];

$newOrdersQuery = "SELECT COUNT(*) as NewOrders FROM Orders WHERE OrderDate >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
$newOrders = safeQuery($db, $newOrdersQuery, ['NewOrders' => 0])['NewOrders'];

$bestSellingProductQuery = "SELECT p.ProductName, SUM(od.Quantity) as TotalSold 
                           FROM OrderDetails od
                           JOIN Products p ON od.ProductID = p.ProductID
                           GROUP BY od.ProductID
                           ORDER BY TotalSold DESC
                           LIMIT 1";
$bestSellingProduct = safeQuery($db, $bestSellingProductQuery, ['ProductName' => 'N/A', 'TotalSold' => 0]);

$newCustomersQuery = "SELECT COUNT(*) as NewCustomers FROM Users WHERE Role = 'Customer'";
$newCustomers = safeQuery($db, $newCustomersQuery, ['NewCustomers' => 0])['NewCustomers'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshFruit Admin - Quản lý cửa hàng trái cây</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #e8f5e9;
            --accent-orange: #fff3e0;
            --light-gray: #f5f5f5;
        }
        
        .sidebar {
            background-color: var(--primary-green);
            min-height: 100vh;
        }
        
        .sidebar .nav-link {
            color: #2e7d32;
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 8px;
        }
        
        .sidebar .nav-link:hover {
            background-color: #c8e6c9;
        }
        
        .stats-card {
            background-color: white;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-color: #a5d6a7;
        }
        
        .table-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .action-button {
            background-color: var(--accent-orange);
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            color: #f57c00;
        }
        
        .main-content {
            background-color: #f8faf8;
            min-height: 100vh;
            padding: 20px;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85em;
        }
        
        .brand-title {
            color: #2e7d32;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar p-3">
            <h3 class="brand-title mb-4">🍎 FreshFruit Admin</h3>
            <div class="nav flex-column">
                <a class="nav-link" href="#overview"><i class="bi bi-house-door me-2"></i>Tổng quan</a>
                <a class="nav-link" href="admin_tintuc.php"><i class="bi bi-newspaper me-2"></i>Tin Tức</a>
                <a class="nav-link" href="#customers"><i class="bi bi-people me-2"></i>Khách hàng</a>
                <a class="nav-link" href="#products"><i class="bi bi-box-seam me-2"></i>Sản phẩm</a>
                <a class="nav-link" href="#categories"><i class="bi bi-folder me-2"></i>Danh mục</a>
                <a class="nav-link" href="#orders"><i class="bi bi-cart3 me-2"></i>Đơn hàng</a>          
                <a class="nav-link" href="#reviews"><i class="bi bi-star me-2"></i>Đánh giá</a>
                <a class="nav-link" href="#reports"><i class="bi bi-graph-up me-2"></i>Báo cáo</a>
                <a class="nav-link" href="#settings"><i class="bi bi-gear me-2"></i>Cài đặt</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 main-content">
            <!-- Stats Cards -->
            <div id="overview" class="row mb-4">
                <div class="col-12 mb-3">
                    <h4>Tổng quan theo tháng</h4>
                </div>
                
                <?php
                // Get current month and year
                $currentMonth = date('m');
                $currentYear = date('Y');
                $selectedMonth = isset($_GET['month']) ? $_GET['month'] : $currentMonth;
                $selectedYear = isset($_GET['year']) ? $_GET['year'] : $currentYear;
                
                // Format date strings for queries
                $startDate = "$selectedYear-$selectedMonth-01";
                $endDate = date('Y-m-t', strtotime($startDate)); // Last day of the selected month
                
                // Monthly revenue query
                $monthlyRevenueQuery = "SELECT IFNULL(SUM(TotalAmount), 0) as MonthlyRevenue 
                                    FROM Orders 
                                    WHERE OrderDate BETWEEN '$startDate' AND '$endDate'";
                $monthlyRevenue = safeQuery($db, $monthlyRevenueQuery, ['MonthlyRevenue' => 0])['MonthlyRevenue'];
                
                // Previous month revenue (for comparison)
                $prevMonth = $selectedMonth == 1 ? 12 : $selectedMonth - 1;
                $prevYear = $selectedMonth == 1 ? $selectedYear - 1 : $selectedYear;
                $prevStartDate = "$prevYear-$prevMonth-01";
                $prevEndDate = date('Y-m-t', strtotime($prevStartDate));
                
                $prevMonthRevenueQuery = "SELECT IFNULL(SUM(TotalAmount), 0) as PrevMonthlyRevenue 
                                        FROM Orders 
                                        WHERE OrderDate BETWEEN '$prevStartDate' AND '$prevEndDate'";
                $prevMonthRevenue = safeQuery($db, $prevMonthRevenueQuery, ['PrevMonthlyRevenue' => 0])['PrevMonthlyRevenue'];
                
                // Calculate percentage change
                $revenuePercentChange = $prevMonthRevenue > 0 ? 
                                    round((($monthlyRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100, 1) : 0;
                
                // Monthly orders count
                $monthlyOrdersQuery = "SELECT COUNT(*) as MonthlyOrders 
                                    FROM Orders 
                                    WHERE OrderDate BETWEEN '$startDate' AND '$endDate'";
                $monthlyOrders = safeQuery($db, $monthlyOrdersQuery, ['MonthlyOrders' => 0])['MonthlyOrders'];
                
                // Previous month orders (for comparison)
                $prevMonthOrdersQuery = "SELECT COUNT(*) as PrevMonthlyOrders 
                                    FROM Orders 
                                    WHERE OrderDate BETWEEN '$prevStartDate' AND '$prevEndDate'";
                $prevMonthOrders = safeQuery($db, $prevMonthOrdersQuery, ['PrevMonthlyOrders' => 0])['PrevMonthlyOrders'];
                
                // Calculate percentage change
                $ordersPercentChange = $prevMonthOrders > 0 ? 
                                    round((($monthlyOrders - $prevMonthOrders) / $prevMonthOrders) * 100, 1) : 0;
                
                // New customers in the month
                $newCustomersQuery = "SELECT COUNT(*) as MonthlyNewCustomers 
                                    FROM Users 
                                    WHERE Role = 'Customer' AND 
                                        RegisterDate BETWEEN '$startDate' AND '$endDate'";
                $newCustomers = safeQuery($db, $newCustomersQuery, ['MonthlyNewCustomers' => 0])['MonthlyNewCustomers'];
                
                // Previous month new customers
                $prevNewCustomersQuery = "SELECT COUNT(*) as PrevMonthlyNewCustomers 
                                        FROM Users 
                                        WHERE Role = 'Customer' AND 
                                            RegisterDate BETWEEN '$prevStartDate' AND '$prevEndDate'";
                $prevNewCustomers = safeQuery($db, $prevNewCustomersQuery, ['PrevMonthlyNewCustomers' => 0])['PrevMonthlyNewCustomers'];
                
                // Calculate percentage change
                $customersPercentChange = $prevNewCustomers > 0 ? 
                                    round((($newCustomers - $prevNewCustomers) / $prevNewCustomers) * 100, 1) : 0;
                
                // Average order value
                $avgOrderValueQuery = "SELECT IFNULL(AVG(TotalAmount), 0) as AvgOrderValue 
                                    FROM Orders 
                                    WHERE OrderDate BETWEEN '$startDate' AND '$endDate'";
                $avgOrderValue = safeQuery($db, $avgOrderValueQuery, ['AvgOrderValue' => 0])['AvgOrderValue'];
                
                // Top selling products in the month
                $topProductsQuery = "SELECT p.ProductName, SUM(od.Quantity) as TotalQuantity
                                FROM OrderDetails od
                                JOIN Orders o ON od.OrderID = o.OrderID
                                JOIN Products p ON od.ProductID = p.ProductID
                                WHERE o.OrderDate BETWEEN '$startDate' AND '$endDate'
                                GROUP BY od.ProductID
                                ORDER BY TotalQuantity DESC
                                LIMIT 1";
                $topProduct = safeQuery($db, $topProductsQuery, ['ProductName' => 'N/A', 'TotalQuantity' => 0]);
                
                // Conversion month names to Vietnamese
                $monthNames = [
                    1 => 'Tháng 1', 2 => 'Tháng 2', 3 => 'Tháng 3', 4 => 'Tháng 4', 
                    5 => 'Tháng 5', 6 => 'Tháng 6', 7 => 'Tháng 7', 8 => 'Tháng 8',
                    9 => 'Tháng 9', 10 => 'Tháng 10', 11 => 'Tháng 11', 12 => 'Tháng 12'
                ];
                
                // Calculate completed order percentage
                $completedOrdersQuery = "SELECT COUNT(*) as CompletedOrders 
                                    FROM Orders 
                                    WHERE OrderStatus = 'Đã giao hàng' AND 
                                            OrderDate BETWEEN '$startDate' AND '$endDate'";
                $completedOrders = safeQuery($db, $completedOrdersQuery, ['CompletedOrders' => 0])['CompletedOrders'];
                
                $completionRate = $monthlyOrders > 0 ? round(($completedOrders / $monthlyOrders) * 100, 1) : 0;
                ?>
                
                <!-- Month selector -->
                <div class="col-12 mb-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <form method="get" class="d-flex align-items-center">
                                <div class="me-3">
                                    <label for="monthSelect" class="form-label mb-0 me-2">Chọn tháng:</label>
                                    <select id="monthSelect" name="month" class="form-select form-select-sm d-inline-block w-auto">
                                        <?php foreach($monthNames as $num => $name): ?>
                                            <option value="<?php echo $num; ?>" <?php echo $selectedMonth == $num ? 'selected' : ''; ?>>
                                                <?php echo $name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="me-3">
                                    <label for="yearSelect" class="form-label mb-0 me-2">Năm:</label>
                                    <select id="yearSelect" name="year" class="form-select form-select-sm d-inline-block w-auto">
                                        <?php 
                                        $startYear = 2023; // Earliest year in your database
                                        for($year = $currentYear; $year >= $startYear; $year--): 
                                        ?>
                                            <option value="<?php echo $year; ?>" <?php echo $selectedYear == $year ? 'selected' : ''; ?>>
                                                <?php echo $year; ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn btn-sm btn-success">Xem</button>
                                
                                <?php if($selectedMonth != $currentMonth || $selectedYear != $currentYear): ?>
                                    <a href="?month=<?php echo $currentMonth; ?>&year=<?php echo $currentYear; ?>" class="btn btn-sm btn-outline-secondary ms-2">
                                        Quay lại tháng hiện tại
                                    </a>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Monthly Revenue Card -->
                <div class="col-md-3 mb-4">
                    <div class="stats-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Doanh thu tháng <?php echo $selectedMonth; ?>/<?php echo $selectedYear; ?></h6>
                                <h3><?php echo number_format($monthlyRevenue, 0, ',', '.'); ?> VNĐ</h3>
                                <small class="<?php echo $revenuePercentChange >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $revenuePercentChange >= 0 ? '+' : ''; ?><?php echo $revenuePercentChange; ?>% so với tháng trước
                                </small>
                            </div>
                            <i class="bi bi-currency-dollar fs-1 text-success"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Monthly Orders Card -->
                <div class="col-md-3 mb-4">
                    <div class="stats-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Tổng đơn hàng</h6>
                                <h3><?php echo $monthlyOrders; ?></h3>
                                <small class="<?php echo $ordersPercentChange >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $ordersPercentChange >= 0 ? '+' : ''; ?><?php echo $ordersPercentChange; ?>% so với tháng trước
                                </small>
                            </div>
                            <i class="bi bi-cart-check fs-1 text-primary"></i>
                        </div>
                    </div>
                </div>
                
                <!-- New Customers Card -->
                <div class="col-md-3 mb-4">
                    <div class="stats-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Khách hàng mới</h6>
                                <h3><?php echo $newCustomers; ?></h3>
                                <small class="<?php echo $customersPercentChange >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $customersPercentChange >= 0 ? '+' : ''; ?><?php echo $customersPercentChange; ?>% so với tháng trước
                                </small>
                            </div>
                            <i class="bi bi-people fs-1 text-info"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Completion Rate Card -->
                <div class="col-md-3 mb-4">
                    <div class="stats-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Tỷ lệ hoàn thành</h6>
                                <h3><?php echo $completionRate; ?>%</h3>
                                <small>Đơn hàng đã giao thành công</small>
                            </div>
                            <i class="bi bi-check-circle fs-1 text-success"></i>
                        </div>
                    </div>
                </div>

                <!-- Average Order Value Card -->
                <div class="col-md-3 mb-4">
                    <div class="stats-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Giá trị đơn hàng trung bình</h6>
                                <h3><?php echo number_format($avgOrderValue, 0, ',', '.'); ?> VNĐ</h3>
                                <small>Trung bình giá trị mỗi đơn</small>
                            </div>
                            <i class="bi bi-receipt fs-1 text-warning"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Top Product Card -->
                <div class="col-md-3 mb-4">
                    <div class="stats-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Sản phẩm bán chạy nhất</h6>
                                <h3><?php echo htmlspecialchars($topProduct['ProductName']); ?></h3>
                                <small>Đã bán: <?php echo number_format($topProduct['TotalQuantity'], 0, ',', '.'); ?> kg</small>
                            </div>
                            <i class="bi bi-award fs-1 text-danger"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Inventory Status Card -->
                <?php
                // Count low stock products
                $lowStockQuery = "SELECT COUNT(*) as LowStockCount FROM Products WHERE StockQuantity < 10";
                $lowStockCount = safeQuery($db, $lowStockQuery, ['LowStockCount' => 0])['LowStockCount'];
                ?>
                <div class="col-md-3 mb-4">
                    <div class="stats-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Cảnh báo tồn kho</h6>
                                <h3><?php echo $lowStockCount; ?> sản phẩm</h3>
                                <small class="<?php echo $lowStockCount > 0 ? 'text-warning' : 'text-success'; ?>">
                                    <?php echo $lowStockCount > 0 ? 'Sắp hết hàng' : 'Kho hàng đầy đủ'; ?>
                                </small>
                            </div>
                            <i class="bi bi-exclamation-triangle fs-1 <?php echo $lowStockCount > 0 ? 'text-warning' : 'text-success'; ?>"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Customer Satisfaction Card -->
                <?php
                // Calculate average rating
                $avgRatingQuery = "SELECT AVG(r.Rating) as AvgRating, COUNT(r.ReviewID) as ReviewCount
                                FROM Reviews r
                                JOIN Orders o ON r.OrderID = o.OrderID
                                WHERE o.OrderDate BETWEEN '$startDate' AND '$endDate'";
                $ratingData = safeQuery($db, $avgRatingQuery, ['AvgRating' => 0, 'ReviewCount' => 0]);
                $avgRating = round($ratingData['AvgRating'], 1);
                $reviewCount = $ratingData['ReviewCount'];
                ?>
                <div class="col-md-3 mb-4">
                    <div class="stats-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Đánh giá trung bình</h6>
                                <h3><?php echo $avgRating; ?>/5 <small>(<?php echo $reviewCount; ?> đánh giá)</small></h3>
                                <small>Mức độ hài lòng của khách hàng</small>
                            </div>
                            <i class="bi bi-star-half fs-1 text-warning"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Monthly Data Chart -->
                <div class="col-12">
                    <div class="card stats-card p-3">
                        <h5>Thống kê 6 tháng gần nhất</h5>
                        <div class="chart-container" style="position: relative; height:300px;">
                            <canvas id="monthlyStatsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customers Section -->
                <!-- Customers Management -->
                <section id="customers" class="mt-4">
                    <h2>Quản lý khách hàng</h2>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên</th>
                                <th>Email</th>
                                <th>Họ và tên</th>
                                <th>Địa chỉ</th>
                                <th>Số điện thoại</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Pagination setup for customers
                            $customersPerPage = 10;
                            $currentSection = isset($_GET['section']) ? $_GET['section'] : '';
                            $page = (isset($_GET['page']) && isset($_GET['section']) && $_GET['section'] === 'customers') ? (int)$_GET['page'] : 1;
                            $offset = ($page - 1) * $customersPerPage;
                            
                            // Count total customers for pagination
                            $totalCustomersQuery = "SELECT COUNT(*) as total FROM Users WHERE Role = 'Customer'";
                            $totalCustomersResult = $db->select($totalCustomersQuery);
                            $totalCustomers = $totalCustomersResult->fetch_assoc()['total'];
                            
                            // Get paginated customers
                            $paginatedCustomersQuery = "SELECT * FROM Users 
                                                       WHERE Role = 'Customer'
                                                       ORDER BY RegisterDate DESC
                                                       LIMIT $offset, $customersPerPage";
                            $paginatedCustomers = $db->select($paginatedCustomersQuery);
                            
                            if ($paginatedCustomers && $paginatedCustomers->num_rows > 0) {
                                while ($customer = $paginatedCustomers->fetch_assoc()) {
                                    $status = isset($customer['Status']) ? $customer['Status'] : 'Active';
                                    $statusClass = $status === 'Locked' ? 'text-danger' : 'text-success';
                                    echo "<tr>";
                                    echo "<td>" . $customer['UserID'] . "</td>";
                                    echo "<td>" . $customer['Username'] . "</td>";
                                    echo "<td>" . $customer['Email'] . "</td>";
                                    echo "<td>" . $customer['FullName'] . "</td>";
                                    echo "<td>" . $customer['Address'] . "</td>";
                                    echo "<td>" . $customer['PhoneNumber'] . "</td>";
                                    echo "<td class='" . $statusClass . "'>" . $status . "</td>";
                                    echo "<td>
                                            <button class='btn btn-sm btn-warning toggle-lock' data-userid='" . $customer['UserID'] . "'>
                                                " . ($status === 'Locked' ? 'Mở khóa' : 'Khóa') . "
                                            </button>
                                            <button class='btn btn-sm btn-danger delete-customer' data-userid='" . $customer['UserID'] . "'>
                                                Xóa
                                            </button>
                                        </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>Không có khách hàng nào.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    
                    <!-- Pagination Controls for Customers -->
                    <?php echo getPagination($totalCustomers, $customersPerPage, $page, 'customers'); ?>
                </section>
                <!-- Thêm Modal xác nhận -->
                <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="confirmModalLabel">Xác nhận</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" id="confirmModalBody">
                                Bạn có chắc chắn muốn thực hiện hành động này?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                <button type="button" class="btn btn-primary" id="confirmAction">Xác nhận</button>
                            </div>
                        </div>
                    </div>
                </div>

            
                <!-- Products Table -->
            <div id="products" class="table-container mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>Quản lý sản phẩm</h5>
                    <a href="add_product.php" class="btn  btn-success"> <i class="bi bi-plus"></i>Thêm sản phẩm</a>

                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Danh mục</th>
                            <th>Giá</th>
                            <th>Tồn kho</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Pagination setup for products
                        $productsPerPage = 10;
                        $currentSection = isset($_GET['section']) ? $_GET['section'] : '';
                        $page = (isset($_GET['page']) && isset($_GET['section']) && $_GET['section'] === 'products') ? (int)$_GET['page'] : 1;
                        $offset = ($page - 1) * $productsPerPage;
                        
                        // Count total products for pagination
                        $totalProductsQuery = "SELECT COUNT(*) as total FROM Products";
                        $totalProductsResult = $db->select($totalProductsQuery);
                        $totalProducts = $totalProductsResult->fetch_assoc()['total'];
                        
                        // Get paginated products
                        $paginatedProductsQuery = "SELECT p.*, c.CategoryName 
                                              FROM Products p
                                              JOIN Categories c ON p.CategoryID = c.CategoryID
                                              ORDER BY p.ProductID DESC
                                              LIMIT $offset, $productsPerPage";
                        $paginatedProducts = $db->select($paginatedProductsQuery);
                        
                        if ($paginatedProducts && $paginatedProducts->num_rows > 0) {
                            while ($product = $paginatedProducts->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($product['ProductName']) . "</td>";
                                echo "<td>" . htmlspecialchars($product['CategoryName']) . "</td>";
                                echo "<td>" . number_format($product['Price'], 0, ',', '.') . "đ/kg</td>";
                                echo "<td>" . htmlspecialchars($product['StockQuantity']) . "kg</td>";
                                echo "<td><span class='status-badge bg-" . ($product['StockQuantity'] > 0 ? 'success' : 'danger') . " text-white'>" . 
                                     ($product['StockQuantity'] > 0 ? 'Còn hàng' : 'Hết hàng') . "</span></td>";
                                echo "<td>
                                        <a href='edit_product.php?id=" . $product['ProductID'] . "' class='action-button me-2' > <i class='bi bi-pencil'></i> </a>
                                        <a href='delete_product.php?id=" . $product['ProductID'] . "' class='action-button' onclick='return confirm(\"Bạn có chắc chắn muốn xóa sản phẩm này?\")'> <i class='bi bi-trash'></i> </a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Không có sản phẩm nào.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                
                <!-- Pagination Controls for Products -->
                <?php echo getPagination($totalProducts, $productsPerPage, $page, 'products'); ?>
            </div>


            <!-- Categories Section -->
            <div id="categories" class="table-container mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>Danh mục sản phẩm</h5>        
                        <a href="add_category.php" class="btn  btn-success"> <i class="bi bi-plus"></i>Thêm danh mục</a>          
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mã danh mục</th>
                            <th>Tên danh mục</th>
                            <th>Số sản phẩm</th>
                            <th>Mô tả</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Pagination setup for categories
                        $categoriesPerPage = 10;
                        $currentSection = isset($_GET['section']) ? $_GET['section'] : '';
                        $page = (isset($_GET['page']) && isset($_GET['section']) && $_GET['section'] === 'categories') ? (int)$_GET['page'] : 1;
                        $offset = ($page - 1) * $categoriesPerPage;
                        
                        // Count total categories for pagination
                        $totalCategoriesQuery = "SELECT COUNT(*) as total FROM Categories";
                        $totalCategoriesResult = $db->select($totalCategoriesQuery);
                        $totalCategories = $totalCategoriesResult->fetch_assoc()['total'];
                        
                        // Get paginated categories with product count
                        $paginatedCategoriesQuery = "SELECT c.*, 
                                                    (SELECT COUNT(*) FROM Products p WHERE p.CategoryID = c.CategoryID) as ProductCount 
                                                    FROM Categories c
                                                    ORDER BY c.CategoryID DESC
                                                    LIMIT $offset, $categoriesPerPage";
                        $paginatedCategories = $db->select($paginatedCategoriesQuery);
                        
                        if ($paginatedCategories && $paginatedCategories->num_rows > 0) {
                            while ($category = $paginatedCategories->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>DM" . htmlspecialchars($category['CategoryID']) . "</td>";
                                echo "<td>" . htmlspecialchars($category['CategoryName']) . "</td>";
                                echo "<td><span class='badge bg-primary'>" . $category['ProductCount'] . "</span></td>";
                                echo "<td>" . htmlspecialchars($category['Description']) . "</td>";
                                echo "<td>
                                        <a href='edit_category.php?id=" . $category['CategoryID'] . "' class='action-button me-2'><i class='bi bi-pencil'></i></a>
                                        <a href='delete_category.php?id=" . $category['CategoryID'] . "'class='action-button' onclick='return confirm(\"Bạn có chắc chắn muốn xóa thể loại này?\")'><i class='bi bi-trash'></i></a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Không có danh mục nào.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                
                <!-- Pagination Controls for Categories -->
                <?php echo getPagination($totalCategories, $categoriesPerPage, $page, 'categories'); ?>
            </div>

            <!-- Orders Table -->
            <div id="orders" class="table-container mb-4">
                <h5 class="mb-3">Đơn hàng gần đây</h5>
                
                <?php
                // Pagination setup
                $ordersPerPage = 10;
                $currentSection = isset($_GET['section']) ? $_GET['section'] : '';
                $page = (isset($_GET['page']) && isset($_GET['section']) && $_GET['section'] === 'orders') ? (int)$_GET['page'] : 1;
                $offset = ($page - 1) * $ordersPerPage;
                
                // Count total orders for pagination
                $totalOrdersQuery = "SELECT COUNT(*) as total FROM Orders";
                $totalOrdersResult = $db->select($totalOrdersQuery);
                $totalOrders = $totalOrdersResult->fetch_assoc()['total'];
                
                // Get paginated orders
                $paginatedOrdersQuery = "SELECT o.*, u.Username 
                                        FROM Orders o 
                                        JOIN Users u ON o.UserID = u.UserID 
                                        ORDER BY o.OrderDate DESC
                                        LIMIT $offset, $ordersPerPage";
                $paginatedOrders = $db->select($paginatedOrdersQuery);
                ?>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày đặt</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($paginatedOrders && $paginatedOrders->num_rows > 0) {
                            while ($order = $paginatedOrders->fetch_assoc()) {
                                $statusClass = '';
                                switch ($order['OrderStatus']) {
                                    case 'Đã giao hàng': $statusClass = 'success text-white'; break;
                                    case 'Đã hủy': $statusClass = 'danger text-white'; break;
                                    default: $statusClass = 'secondary text-white';
                                }
                                echo "<tr>";
                                echo "<td>#" . htmlspecialchars($order['OrderID']) . "</td>";
                                echo "<td>" . htmlspecialchars($order['Username']) . "</td>";
                                echo "<td>" . number_format($order['TotalAmount'], 0, ',', '.') . "đ</td>";
                                echo "<td><span class='status-badge bg-{$statusClass}'>" . htmlspecialchars($order['OrderStatus']) . "</span></td>";
                                echo "<td>" . date('d/m/Y', strtotime($order['OrderDate'])) . "</td>";
                                echo "<td>
                                        <a href='view_order.php?id=" . $order['OrderID'] . "' class='action-button'> <i class='bi bi-eye'></i></a>
                                        <a href='update_order.php?id=" . $order['OrderID'] . "' class='action-button'><i class='bi bi-pencil'></i></a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Không có đơn hàng nào.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                
                <!-- Pagination Controls for Orders -->
                <?php echo getPagination($totalOrders, $ordersPerPage, $page, 'orders'); ?>
            </div>

            <!-- Reviews Section -->
            <div id="reviews" class="table-container mb-4">
                <h5 class="mb-3">Đánh giá từ khách hàng</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Khách hàng</th>
                            <th>Sản phẩm</th>
                            <th>Đánh giá</th>
                            <th>Nội dung</th>
                            <th>Ngày đánh giá</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Pagination setup for reviews
                        $reviewsPerPage = 10;
                        $currentSection = isset($_GET['section']) ? $_GET['section'] : '';
                        $page = (isset($_GET['page']) && isset($_GET['section']) && $_GET['section'] === 'reviews') ? (int)$_GET['page'] : 1;
                        $offset = ($page - 1) * $reviewsPerPage;
                        
                        // Count total reviews for pagination
                        $totalReviewsQuery = "SELECT COUNT(*) as total FROM Reviews";
                        $totalReviewsResult = $db->select($totalReviewsQuery);
                        $totalReviews = $totalReviewsResult->fetch_assoc()['total'];
                        
                        // Get paginated reviews
                        $paginatedReviewsQuery = "SELECT r.*, u.Username, p.ProductName 
                                             FROM Reviews r
                                             JOIN Users u ON r.UserID = u.UserID
                                             JOIN Products p ON r.ProductID = p.ProductID
                                             ORDER BY r.ReviewDate DESC
                                             LIMIT $offset, $reviewsPerPage";
                        $paginatedReviews = $db->select($paginatedReviewsQuery);
                        
                        if ($paginatedReviews && $paginatedReviews->num_rows > 0) {
                            while ($review = $paginatedReviews->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($review['Username']) . "</td>";
                                echo "<td>" . htmlspecialchars($review['ProductName']) . "</td>";
                                echo "<td>" . str_repeat('<i class="bi bi-star-fill text-warning"></i>', $review['Rating']) . "</td>";
                                echo "<td>" . htmlspecialchars($review['Comment']) . "</td>";
                                echo "<td>" . date('d/m/Y', strtotime($review['ReviewDate'])) . "</td>";
                                echo "<td>
                                    <button class='action-button delete-review' data-id='" . $review['ReviewID'] . "'> <i class='bi bi-trash'></i> </button>
                                    
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Không có đánh giá nào.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                
                <!-- Pagination Controls for Reviews -->
                <?php echo getPagination($totalReviews, $reviewsPerPage, $page, 'reviews'); ?>
            </div>

            <!-- Reports Section -->
            <div id="reports" class="row mb-4">
                <div class="col-12 mb-4">
                    <div class="table-container">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Báo cáo thống kê</h5>
                            <div class="btn-group">
                                <button class="btn btn-outline-success active">Hôm nay</button>
                                <button class="btn btn-outline-success">Tuần này</button>
                                <button class="btn btn-outline-success">Tháng này</button>
                                <button class="btn btn-outline-success">Năm nay</button>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="mb-3">Doanh thu theo danh mục</h6>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Danh mục</th>
                                            <th>Doanh thu</th>
                                            <th>Tăng trưởng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Example of category revenue query
                                        $categoryRevenueQuery = "SELECT c.CategoryName, SUM(od.Quantity * p.Price) as CategoryRevenue 
                                                                FROM Categories c
                                                                JOIN Products p ON c.CategoryID = p.CategoryID
                                                                JOIN OrderDetails od ON p.ProductID = od.ProductID
                                                                GROUP BY c.CategoryID
                                                                ORDER BY CategoryRevenue DESC
                                                                LIMIT 5";
                                        $categoryRevenues = $db->select($categoryRevenueQuery);
                                        
                                        if ($categoryRevenues && $categoryRevenues->num_rows > 0) {
                                            while ($category = $categoryRevenues->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . htmlspecialchars($category['CategoryName']) . "</td>";
                                                echo "<td>" . number_format($category['CategoryRevenue'], 0, ',', '.') . "đ</td>";
                                                echo "<td><span class='text-success'>+12%</span></td>";
                                                echo "</tr>";
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-3">Sản phẩm bán chạy</h6>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Sản phẩm</th>
                                            <th>Số lượng</th>
                                            <th>Doanh thu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Example of best-selling products query
                                        $bestSellingQuery = "SELECT p.ProductName, SUM(od.Quantity) as TotalSold, 
                                                            SUM(od.Quantity * p.Price) as TotalRevenue 
                                                            FROM Products p
                                                            JOIN OrderDetails od ON p.ProductID = od.ProductID
                                                            GROUP BY p.ProductID
                                                            ORDER BY TotalSold DESC
                                                            LIMIT 5";
                                        $bestSellers = $db->select($bestSellingQuery);
                                        
                                        if ($bestSellers && $bestSellers->num_rows > 0) {
                                            while ($product = $bestSellers->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . htmlspecialchars($product['ProductName']) . "</td>";
                                                echo "<td>" . number_format($product['TotalSold'], 0, ',', '.') . "kg</td>";
                                                echo "<td>" . number_format($product['TotalRevenue'], 0, ',', '.') . "đ</td>";
                                                echo "</tr>";
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div id="settings" class="row mb-4">
                <div class="col-md-6">
                    <div class="table-container">
                        <h5 class="mb-3">Thông tin cửa hàng</h5>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Tên cửa hàng</label>
                                <input type="text" class="form-control" name="shopName">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text" class="form-control" name="address">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Số điện thoại</label>
                                <input type="tel" class="form-control" name="phone">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                            <button type="submit" class="btn btn-success">Lưu thay đổi</button>
                        </form>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="table-container">
                        <h5 class="mb-3">Cài đặt thông báo</h5>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="orderNotif">
                            <label class="form-check-label" for="orderNotif">Thông báo đơn hàng mới</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="stockNotif">
                            <label class="form-check-label" for="stockNotif">Thông báo hết hàng</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="reviewNotif">
                            <label class="form-check-label" for="reviewNotif">Thông báo đánh giá mới</label>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Khóa tài khoản  -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    let currentAction = null;
    let currentUserId = null;

    // Xử lý sự kiện xóa
    document.querySelectorAll('.delete-customer').forEach(button => {
        button.addEventListener('click', function() {
            currentUserId = this.dataset.userid;
            currentAction = 'delete';
            document.getElementById('confirmModalBody').textContent = 'Bạn có chắc chắn muốn xóa tài khoản này?';
            confirmModal.show();
        });
    });

    // Xử lý sự kiện khóa/mở khóa
    document.querySelectorAll('.toggle-lock').forEach(button => {
        button.addEventListener('click', function() {
            currentUserId = this.dataset.userid;
            currentAction = 'toggle_lock';
            const isLocked = this.textContent.trim() === 'Mở khóa';
            document.getElementById('confirmModalBody').textContent = 
                `Bạn có chắc chắn muốn ${isLocked ? 'mở khóa' : 'khóa'} tài khoản này?`;
            confirmModal.show();
        });
    });

    // Xử lý sự kiện xác nhận
    document.getElementById('confirmAction').addEventListener('click', function() {
        if (!currentUserId || !currentAction) return;

        const formData = new FormData();
        formData.append('user_id', currentUserId);
        formData.append('action', currentAction);

        fetch('manage_customer.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (currentAction === 'delete') {
                    // Xóa dòng khỏi bảng
                    const row = document.querySelector(`[data-userid="${currentUserId}"]`).closest('tr');
                    row.remove();
                } else if (currentAction === 'toggle_lock') {
                    // Cập nhật nút và trạng thái
                    const button = document.querySelector(`[data-userid="${currentUserId}"].toggle-lock`);
                    const statusCell = button.closest('tr').querySelector('td:nth-last-child(2)');
                    
                    if (data.new_status === 'Locked') {
                        button.textContent = 'Mở khóa';
                        statusCell.className = 'text-danger';
                        statusCell.textContent = 'Locked';
                    } else {
                        button.textContent = 'Khóa';
                        statusCell.className = 'text-success';
                        statusCell.textContent = 'Active';
                    }
                }
            }
            alert(data.message);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Đã có lỗi xảy ra!');
        })
        .finally(() => {
            confirmModal.hide();
            currentUserId = null;
            currentAction = null;
        });
    });
});
</script>

<!-- reviews - xóa đánh giá -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // View review details
        const viewButtons = document.querySelectorAll('.view-review');
        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const reviewId = this.getAttribute('data-id');
                fetch(`get_review_details.php?id=${reviewId}`)
                    .then(response => response.json())
                    .then(data => {
                        const modalBody = document.getElementById('reviewModalBody');
                        modalBody.innerHTML = `
                            <p><strong>Khách hàng:</strong> ${data.Username}</p>
                            <p><strong>Sản phẩm:</strong> ${data.ProductName}</p>
                            <p><strong>Đánh giá:</strong> ${data.Rating}/5</p>
                            <p><strong>Nội dung:</strong> ${data.Comment}</p>
                            <p><strong>Ngày đánh giá:</strong> ${data.ReviewDate}</p>
                        `;
                        const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));
                        reviewModal.show();
                    });
            });
        });

        // Delete review
        const deleteButtons = document.querySelectorAll('.delete-review');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Bạn có chắc chắn muốn xóa đánh giá này?')) {
                    const reviewId = this.getAttribute('data-id');
                    fetch(`delete_review.php?id=${reviewId}`, { method: 'DELETE' })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.closest('tr').remove();
                                alert('Đánh giá đã được xóa thành công.');
                            } else {
                                alert('Có lỗi xảy ra khi xóa đánh giá.');
                            }
                        });
                }
            });
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
            // Get data for past 6 months chart
            <?php
            // Get data for last 6 months
            $sixMonthsData = [];
            $labels = [];
            
            for ($i = 5; $i >= 0; $i--) {
                $month = date('m', strtotime("-$i months"));
                $year = date('Y', strtotime("-$i months"));
                
                $monthStartDate = "$year-$month-01";
                $monthEndDate = date('Y-m-t', strtotime($monthStartDate));
                
                // Revenue
                $revQuery = "SELECT IFNULL(SUM(TotalAmount), 0) as Revenue 
                            FROM Orders 
                            WHERE OrderDate BETWEEN '$monthStartDate' AND '$monthEndDate'";
                $revenue = safeQuery($db, $revQuery, ['Revenue' => 0])['Revenue'];
                
                // Orders
                $ordersQuery = "SELECT COUNT(*) as Orders 
                            FROM Orders 
                            WHERE OrderDate BETWEEN '$monthStartDate' AND '$monthEndDate'";
                $orders = safeQuery($db, $ordersQuery, ['Orders' => 0])['Orders'];
                
                // New users
                $usersQuery = "SELECT COUNT(*) as NewUsers 
                            FROM Users 
                            WHERE Role = 'Customer' AND RegisterDate BETWEEN '$monthStartDate' AND '$monthEndDate'";
                $users = safeQuery($db, $usersQuery, ['NewUsers' => 0])['NewUsers'];
                
                $sixMonthsData[] = [
                    'month' => $monthNames[(int)$month],
                    'revenue' => $revenue,
                    'orders' => $orders,
                    'users' => $users
                ];
                
                $labels[] = $monthNames[(int)$month];
            }
            ?>
        
        // Chart data
        const chartData = <?php echo json_encode($sixMonthsData); ?>;
        const labels = <?php echo json_encode($labels); ?>;
        
        // Format revenue for display
        const revenueData = chartData.map(item => item.revenue);
        const ordersData = chartData.map(item => item.orders);
        const usersData = chartData.map(item => item.users);
        
        // Create chart
        const ctx = document.getElementById('monthlyStatsChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Doanh thu (VNĐ)',
                        data: revenueData,
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        yAxisID: 'y',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Đơn hàng',
                        data: ordersData,
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        yAxisID: 'y1',
                        tension: 0.3
                    },
                    {
                        label: 'Khách hàng mới',
                        data: usersData,
                        borderColor: '#17a2b8',
                        backgroundColor: 'rgba(23, 162, 184, 0.1)',
                        yAxisID: 'y1',
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Doanh thu (VNĐ)'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Số lượng'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                }
            }
        });
        
        // Month and year change event
        document.getElementById('monthSelect').addEventListener('change', function() {
            document.getElementById('yearSelect').form.submit();
        });
        
        document.getElementById('yearSelect').addEventListener('change', function() {
            this.form.submit();
        });
    });
</script>

</body>
</html>