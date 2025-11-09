<?php
session_start();
include_once 'config.php';
include_once 'database.php';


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
$orderQuery = "SELECT * FROM Orders WHERE OrderID = $orderId";
$order = $db->select($orderQuery)->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = $_POST['status'];
    $updateQuery = "UPDATE Orders SET OrderStatus = '$newStatus' WHERE OrderID = $orderId";
    $result = $db->update($updateQuery);

    if ($result) {
        $_SESSION['success_message'] = "Trạng thái đơn hàng đã được cập nhật thành công.";
    } else {
        $_SESSION['error_message'] = "Có lỗi xảy ra khi cập nhật trạng thái đơn hàng.";
    }

    header("Location: view_order.php?id=$orderId");
    exit();
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật đơn hàng - Quản trị Web Văn phòng phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <div class="container mt-4">
            <h1>Cập nhật đơn hàng #<?php echo $order['OrderID']; ?></h1>
            <form action="" method="post">
                <div class="mb-3">
                    <label for="status" class="form-label">Trạng thái đơn hàng</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Chờ xác nhận" <?php echo $order['OrderStatus'] === 'Chờ xác nhận' ? 'selected' : ''; ?>>Chờ xác nhận</option>
                        <option value="Đã xác nhận" <?php echo $order['OrderStatus'] === 'Đã xác nhận' ? 'selected' : ''; ?>>Đã xác nhận</option>
                        <option value="Đang giao hàng" <?php echo $order['OrderStatus'] === 'Đang giao hàng' ? 'selected' : ''; ?>>Đang giao hàng</option>
                        <option value="Đã giao hàng" <?php echo $order['OrderStatus'] === 'Đã giao hàng' ? 'selected' : ''; ?>>Đã giao hàng</option>
                        <option value="Đã hủy" <?php echo $order['OrderStatus'] === 'Đã hủy' ? 'selected' : ''; ?>>Đã hủy</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật trạng thái</button>
                <a href="view_order.php?id=<?php echo $order['OrderID']; ?>" class="btn btn-secondary">Hủy</a>
            </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>