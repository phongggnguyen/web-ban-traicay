<?php
session_start();
include_once 'config.php';
include_once 'database.php';

// Set content type to JSON
header('Content-Type: application/json');

// Prepare response array
$response = [
    'success' => false,
    'message' => '',
    'cart_count' => 0
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input
    if (!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
        $response['message'] = 'Thiếu thông tin sản phẩm hoặc số lượng';
        echo json_encode($response);
        exit;
    }
    
    $productId = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    if ($productId <= 0 || $quantity <= 0) {
        $response['message'] = 'Thông tin sản phẩm hoặc số lượng không hợp lệ';
        echo json_encode($response);
        exit;
    }
    
    // Kiểm tra sản phẩm có tồn tại không
    $db = new Database();
    $query = "SELECT * FROM Products WHERE ProductID = ? AND StockQuantity >= ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("ii", $productId, $quantity);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $response['message'] = 'Sản phẩm không tồn tại hoặc không đủ số lượng';
        echo json_encode($response);
        exit;
    }
    
    // Logic thêm vào giỏ hàng
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
    
    // Tính tổng số sản phẩm trong giỏ hàng
    $total_items = 0;
    foreach ($_SESSION['cart'] as $qty) {
        $total_items += $qty;
    }
    
    // Trả về kết quả thành công
    $response['success'] = true;
    $response['message'] = 'Đã thêm sản phẩm vào giỏ hàng';
    $response['cart_count'] = $total_items;
    
} else {
    $response['message'] = 'Phương thức không hợp lệ, chỉ hỗ trợ POST';
}

echo json_encode($response);
?>