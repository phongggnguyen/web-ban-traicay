<?php
// delete_product.php
session_start();
include_once 'config.php';
include_once 'database.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$db = new Database();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // Check if the product exists
    $checkQuery = "SELECT * FROM Products WHERE ProductID = $product_id";
    $result = $db->select($checkQuery);
    
    if ($result && $result->num_rows > 0) {
        // Check if the product is associated with any orders
        $checkOrderQuery = "SELECT COUNT(*) as order_count FROM OrderDetails WHERE ProductID = $product_id";
        $orderResult = $db->select($checkOrderQuery);
        $orderCount = $orderResult->fetch_assoc()['order_count'];
        
        if ($orderCount > 0) {
            $_SESSION['error_message'] = "Không thể xóa sản phẩm này vì nó đã được đặt hàng.";
        } else {
            // Delete the product
            $deleteQuery = "DELETE FROM Products WHERE ProductID = $product_id";
            try {
                $deleteResult = $db->delete($deleteQuery);
                if ($deleteResult) {
                    $_SESSION['success_message'] = "Sản phẩm đã được xóa thành công.";
                } else {
                    $_SESSION['error_message'] = "Có lỗi xảy ra khi xóa sản phẩm.";
                }
            } catch (Exception $e) {
                $_SESSION['error_message'] = "Không thể xóa sản phẩm. Lỗi: " . $e->getMessage();
            }
        }
    } else {
        $_SESSION['error_message'] = "Không tìm thấy sản phẩm.";
    }
} else {
    $_SESSION['error_message'] = "ID sản phẩm không hợp lệ.";
}

// Redirect back to the admin panel
header("Location: admin_index.php#products");
exit();
?>