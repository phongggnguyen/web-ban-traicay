<?php
session_start();
include_once 'config.php';
include_once 'database.php';
// include_once 'header.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$db = new Database();

if (!isset($_GET['id'])) {
    header("Location: admin_index.php#orders");
    exit();
}

$orderId = $_GET['id'];

// Fetch order details
$orderQuery = "SELECT o.*, u.Username, u.Email, u.PhoneNumber 
               FROM Orders o 
               JOIN Users u ON o.UserID = u.UserID 
               WHERE o.OrderID = $orderId";
$order = $db->select($orderQuery)->fetch_assoc();

// Fetch order items
$orderItemsQuery = "SELECT od.*, p.ProductName 
                    FROM OrderDetails od 
                    JOIN Products p ON od.ProductID = p.ProductID 
                    WHERE od.OrderID = $orderId";
$orderItems = $db->select($orderItemsQuery);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng - Quản trị Web Văn phòng phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <div class="container mt-4">
        <h1>Chi tiết đơn hàng #<?php echo $order['OrderID']; ?></h1>
        <div class="row">
            <div class="col-md-6">
                <h3>Thông tin khách hàng</h3>
                <p><strong>Tên:</strong> <?php echo $order['Username']; ?></p>
                <p><strong>Email:</strong> <?php echo $order['Email']; ?></p>
                <p><strong>Số điện thoại:</strong> <?php echo $order['PhoneNumber']; ?></p>
                <p><strong>Địa chỉ giao hàng:</strong> <?php echo $order['ShippingAddress']; ?></p>
            </div>
            <div class="col-md-6">
                <h3>Thông tin đơn hàng</h3>
                <p><strong>Ngày đặt hàng:</strong> <?php echo $order['OrderDate']; ?></p>
                <p><strong>Tổng tiền:</strong> <?php echo number_format($order['TotalAmount'], 0, ',', '.'); ?> VNĐ</p>
                <p><strong>Phương thức thanh toán:</strong> <?php echo $order['PaymentMethod']; ?></p>
                <p><strong>Trạng thái:</strong> <?php echo $order['OrderStatus']; ?></p>
            </div>
        </div>
        <h3 class="mt-4">Chi tiết sản phẩm</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($item = $orderItems->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $item['ProductName'] . "</td>";
                    echo "<td>" . $item['Quantity'] . "</td>";
                    echo "<td>" . number_format($item['UnitPrice'], 0, ',', '.') . " VNĐ</td>";
                    echo "<td>" . number_format($item['Subtotal'], 0, ',', '.') . " VNĐ</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        <div class="mt-4">
            <a href="admin_index.php#orders" class="btn btn-secondary">Quay lại danh sách đơn hàng</a>
            <a href="update_order.php?id=<?php echo $order['OrderID']; ?>" class="btn btn-primary">Cập nhật đơn hàng</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>