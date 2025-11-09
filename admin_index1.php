<?php
session_start();
include_once 'config.php';
include_once 'database.php';
// include_once 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$db = new Database();

// Modified queries for fruit shop context
$reviewsQuery = "SELECT r.*, u.Username, p.ProductName 
                 FROM Reviews r
                 JOIN Users u ON r.UserID = u.UserID
                 JOIN Products p ON r.ProductID = p.ProductID
                 ORDER BY r.ReviewDate DESC";
$reviews = $db->select($reviewsQuery);

$productsQuery = "SELECT p.*, c.CategoryName 
                  FROM Products p
                  JOIN Categories c ON p.CategoryID = c.CategoryID";
$products = $db->select($productsQuery);

$categoriesQuery = "SELECT * FROM Categories";
$categories = $db->select($categoriesQuery);

$customersQuery = "SELECT * FROM Users WHERE Role = 'Customer'";
$customers = $db->select($customersQuery);

$ordersQuery = "SELECT o.*, u.Username 
                FROM Orders o 
                JOIN Users u ON o.UserID = u.UserID 
                ORDER BY o.OrderDate DESC";
$orders = $db->select($ordersQuery);

// Overview statistics
function safeQuery($db, $query, $default = null) {
    $result = $db->select($query);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return $default;
}

// Total revenue
$totalRevenueQuery = "SELECT SUM(TotalAmount) as TotalRevenue FROM Orders";
$totalRevenue = safeQuery($db, $totalRevenueQuery, ['TotalRevenue' => 0])['TotalRevenue'];

// New orders (last 7 days)
$newOrdersQuery = "SELECT COUNT(*) as NewOrders FROM Orders WHERE OrderDate >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
$newOrders = safeQuery($db, $newOrdersQuery, ['NewOrders' => 0])['NewOrders'];

// Best selling product
$bestSellingProductQuery = "SELECT p.ProductName, SUM(od.Quantity) as TotalSold 
                           FROM OrderDetails od
                           JOIN Products p ON od.ProductID = p.ProductID
                           GROUP BY od.ProductID
                           ORDER BY TotalSold DESC
                           LIMIT 1";
$bestSellingProduct = safeQuery($db, $bestSellingProductQuery, ['ProductName' => 'N/A', 'TotalSold' => 0]);

// New customers
$newCustomersQuery = "SELECT COUNT(*) as NewCustomers FROM Users WHERE Role = 'Customer'";
$newCustomers = safeQuery($db, $newCustomersQuery, ['NewCustomers' => 0])['NewCustomers'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshFruit Admin - Quản lý cửa hàng trái cây</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            background-color: #f8fff8;
            border-right: 1px solid #e0f0e0;
        }
        .dashboard-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .fruit-icon {
            font-size: 24px;
            margin-right: 10px;
        }
        .main-content {
            background-color: #ffffff;
        }
        .nav-link {
            color: #2c5282;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            margin: 0.2rem 0;
        }
        .nav-link:hover {
            background-color: #e6ffe6;
        }
        .table {
            border-radius: 8px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar p-4">
                <div class="text-center mb-4">
                    <h4>🍎 FreshFruit Admin</h4>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#dashboard">
                            <i class="fas fa-chart-line fruit-icon"></i> Tổng quan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#products">
                            <i class="fas fa-apple-alt fruit-icon"></i> Sản phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#orders">
                            <i class="fas fa-shopping-basket fruit-icon"></i> Đơn hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#customers">
                            <i class="fas fa-users fruit-icon"></i> Khách hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#categories">
                            <i class="fas fa-tags fruit-icon"></i> Danh mục
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#reviews">
                            <i class="fas fa-star fruit-icon"></i> Đánh giá
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4 main-content">
                <!-- Dashboard Overview -->
                <section id="dashboard" class="mb-4">
                    <h2 class="mb-4">Tổng quan</h2>
                    <div class="row">
                        <div class="col-md-3 mb-4">
                            <div class="card dashboard-card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Doanh thu</h5>
                                    <h3><?php echo number_format($totalRevenue, 0, ',', '.'); ?> VNĐ</h3>
                                    <small>+15% so với tháng trước</small>
                                </div>
                            </div>
                        </div>
                        <!-- Add more dashboard cards here -->
                    </div>
                </section>

                <!-- Products Section -->
                <section id="products" class="mb-4">
                    <h2 class="mb-4">Quản lý sản phẩm</h2>
                    <div class="d-flex justify-content-end mb-3">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">
                            <i class="fas fa-plus"></i> Thêm sản phẩm mới
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Danh mục</th>
                                    <th>Giá (VNĐ/kg)</th>
                                    <th>Tồn kho</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Add PHP loop for products here -->
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Orders Section -->
                <section id="orders" class="mb-4">
                    <h2 class="mb-4">Quản lý đơn hàng</h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Mã đơn</th>
                                    <th>Khách hàng</th>
                                    <th>Ngày đặt</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($orders && $orders->num_rows > 0) {
                                    while ($order = $orders->fetch_assoc()) {
                                        $statusClass = '';
                                        switch ($order['OrderStatus']) {
                                            case 'Pending': $statusClass = 'warning'; break;
                                            case 'Processing': $statusClass = 'info'; break;
                                            case 'Completed': $statusClass = 'success'; break;
                                            case 'Cancelled': $statusClass = 'danger'; break;
                                        }
                                        echo "<tr>";
                                        echo "<td>" . $order['OrderID'] . "</td>";
                                        echo "<td>" . $order['Username'] . "</td>";
                                        echo "<td>" . date('d/m/Y H:i', strtotime($order['OrderDate'])) . "</td>";
                                        echo "<td>" . number_format($order['TotalAmount'], 0, ',', '.') . " VNĐ</td>";
                                        echo "<td><span class='badge bg-{$statusClass}'>" . $order['OrderStatus'] . "</span></td>";
                                        echo "<td>
                                                <button class='btn btn-sm btn-info view-order' data-id='{$order['OrderID']}'>
                                                    <i class='fas fa-eye'></i>
                                                </button>
                                                <button class='btn btn-sm btn-warning update-status' data-id='{$order['OrderID']}'>
                                                    <i class='fas fa-edit'></i>
                                                </button>
                                            </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='text-center'>Không có đơn hàng nào</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Customers Section -->
                <section id="customers" class="mb-4">
                    <h2 class="mb-4">Quản lý khách hàng</h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tên đăng nhập</th>
                                    <th>Họ tên</th>
                                    <th>Email</th>
                                    <th>Số điện thoại</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($customers && $customers->num_rows > 0) {
                                    while ($customer = $customers->fetch_assoc()) {
                                        $statusClass = ($customer['Status'] ?? 'Active') === 'Active' ? 'success' : 'danger';
                                        echo "<tr>";
                                        echo "<td>" . $customer['UserID'] . "</td>";
                                        echo "<td>" . $customer['Username'] . "</td>";
                                        echo "<td>" . $customer['FullName'] . "</td>";
                                        echo "<td>" . $customer['Email'] . "</td>";
                                        echo "<td>" . $customer['PhoneNumber'] . "</td>";
                                        echo "<td><span class='badge bg-{$statusClass}'>" . ($customer['Status'] ?? 'Active') . "</span></td>";
                                        echo "<td>
                                                <button class='btn btn-sm btn-warning toggle-lock' data-userid='{$customer['UserID']}'>
                                                    " . (($customer['Status'] ?? 'Active') === 'Locked' ? '<i class="fas fa-lock-open"></i>' : '<i class="fas fa-lock"></i>') . "
                                                </button>
                                                <button class='btn btn-sm btn-danger delete-customer' data-userid='{$customer['UserID']}'>
                                                    <i class='fas fa-trash'></i>
                                                </button>
                                            </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>Không có khách hàng nào</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Categories Section -->
                <section id="categories" class="mb-4">
                    <h2 class="mb-4">Quản lý danh mục</h2>
                    <div class="d-flex justify-content-end mb-3">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                            <i class="fas fa-plus"></i> Thêm danh mục
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tên danh mục</th>
                                    <th>Mô tả</th>
                                    <th>Số sản phẩm</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($categories && $categories->num_rows > 0) {
                                    while ($category = $categories->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $category['CategoryID'] . "</td>";
                                        echo "<td>" . $category['CategoryName'] . "</td>";
                                        echo "<td>" . $category['Description'] . "</td>";
                                        echo "<td>" . ($category['ProductCount'] ?? '0') . "</td>";
                                        echo "<td>
                                                <button class='btn btn-sm btn-warning edit-category' data-id='{$category['CategoryID']}'>
                                                    <i class='fas fa-edit'></i>
                                                </button>
                                                <button class='btn btn-sm btn-danger delete-category' data-id='{$category['CategoryID']}'>
                                                    <i class='fas fa-trash'></i>
                                                </button>
                                            </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>Không có danh mục nào</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Reviews Section -->
                <section id="reviews" class="mb-4">
                    <h2 class="mb-4">Quản lý đánh giá</h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Sản phẩm</th>
                                    <th>Khách hàng</th>
                                    <th>Đánh giá</th>
                                    <th>Nội dung</th>
                                    <th>Ngày đánh giá</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($reviews && $reviews->num_rows > 0) {
                                    while ($review = $reviews->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $review['ReviewID'] . "</td>";
                                        echo "<td>" . $review['ProductName'] . "</td>";
                                        echo "<td>" . $review['Username'] . "</td>";
                                        echo "<td>" . str_repeat('⭐', $review['Rating']) . "</td>";
                                        echo "<td>" . $review['Comment'] . "</td>";
                                        echo "<td>" . date('d/m/Y', strtotime($review['ReviewDate'])) . "</td>";
                                        echo "<td>
                                                <button class='btn btn-sm btn-info view-review' data-id='{$review['ReviewID']}'>
                                                    <i class='fas fa-eye'></i>
                                                </button>
                                                <button class='btn btn-sm btn-danger delete-review' data-id='{$review['ReviewID']}'>
                                                    <i class='fas fa-trash'></i>
                                                </button>
                                            </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>Không có đánh giá nào</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Add other sections (Orders, Customers, Categories, Reviews) here -->

                <!-- Add Product Modal -->
                <div class="modal fade" id="addProductModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Thêm sản phẩm mới</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="addProductForm">
                                    <div class="mb-3">
                                        <label class="form-label">Tên sản phẩm</label>
                                        <input type="text" class="form-control" name="productName" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Danh mục</label>
                                        <select class="form-select" name="categoryId" required>
                                            <?php
                                            if ($categories) {
                                                while ($category = $categories->fetch_assoc()) {
                                                    echo "<option value='{$category['CategoryID']}'>{$category['CategoryName']}</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Giá (VNĐ/kg)</label>
                                        <input type="number" class="form-control" name="price" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Số lượng tồn kho</label>
                                        <input type="number" class="form-control" name="stock" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Mô tả</label>
                                        <textarea class="form-control" name="description" rows="3"></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                <button type="button" class="btn btn-primary" id="saveProduct">Lưu</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Category Modal -->
                <div class="modal fade" id="addCategoryModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Thêm danh mục mới</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="addCategoryForm">
                                    <div class="mb-3">
                                        <label class="form-label">Tên danh mục</label>
                                        <input type="text" class="form-control" name="categoryName" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Mô tả</label>
                                        <textarea class="form-control" name="description" rows="3"></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                <button type="button" class="btn btn-primary" id="saveCategory">Lưu</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Details Modal -->
                <div class="modal fade" id="orderDetailsModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Chi tiết đơn hàng</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" id="orderDetailsContent">
                                <!-- Content will be loaded dynamically -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Update Order Status Modal -->
                <div class="modal fade" id="updateStatusModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Cập nhật trạng thái đơn hàng</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="updateStatusForm">
                                    <input type="hidden" name="orderId" id="updateOrderId">
                                    <div class="mb-3">
                                        <label class="form-label">Trạng thái mới</label>
                                        <select class="form-select" name="status" required>
                                            <option value="Pending">Chờ xử lý</option>
                                            <option value="Processing">Đang xử lý</option>
                                            <option value="Completed">Hoàn thành</option>
                                            <option value="Cancelled">Đã hủy</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                <button type="button" class="btn btn-primary" id="saveStatus">Lưu</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Confirm Modal -->
                <div class="modal fade" id="confirmModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Xác nhận</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" id="confirmModalBody">
                                Bạn có chắc chắn muốn thực hiện hành động này?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                <button type="button" class="btn btn-danger" id="confirmAction">Xác nhận</button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add necessary modals and JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>