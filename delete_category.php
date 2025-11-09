<?php
// delete_category.php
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
    $category_id = $_GET['id'];
    
    //Kiem tra danh mục có tồn tại không
    $checkQuery = "SELECT * FROM Categories WHERE CategoryID = $category_id";
    $result = $db->select($checkQuery);
    
    if ($result && $result->num_rows > 0) {
        // Kiểm tra sản phẩm liên quan đến danh mục
        $checkProductsQuery = "SELECT COUNT(*) as product_count FROM Products WHERE CategoryID = $category_id";
        $productResult = $db->select($checkProductsQuery);
        $productCount = $productResult->fetch_assoc()['product_count'];
        
        if ($productCount > 0) {
            $_SESSION['error_message'] = "Không thể xóa thể loại này vì có sản phẩm liên quan.";
        } else {
            // Delete the category
            $deleteQuery = "DELETE FROM Categories WHERE CategoryID = $category_id";
            $deleteResult = $db->delete($deleteQuery);
            
            if ($deleteResult) {
                $_SESSION['success_message'] = "Thể loại đã được xóa thành công.";
            } else {
                $_SESSION['error_message'] = "Có lỗi xảy ra khi xóa thể loại.";
            }
        }
    } else {
        $_SESSION['error_message'] = "Không tìm thấy thể loại.";
    }
} else {
    $_SESSION['error_message'] = "ID thể loại không hợp lệ.";
}

// Redirect back to the admin panel
header("Location: admin_index.php#categories");
exit();
?>