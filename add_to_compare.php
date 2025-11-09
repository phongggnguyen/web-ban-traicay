<?php
session_start();
include_once 'config.php';
include_once 'database.php';

$response = ['success' => false, 'message' => '', 'compareCount' => 0];

// Khởi tạo mảng compare nếu chưa tồn tại
if (!isset($_SESSION['compare'])) {
    $_SESSION['compare'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Thêm hoặc xóa sản phẩm từ danh sách so sánh
    if (isset($_POST['product_id'])) {
        $productId = (int)$_POST['product_id'];
        $action = isset($_POST['action']) ? $_POST['action'] : 'add';
        
        if ($action === 'add') {
            // Giới hạn tối đa 4 sản phẩm để so sánh
            if (count($_SESSION['compare']) >= 4 && !in_array($productId, $_SESSION['compare'])) {
                $response['message'] = 'Bạn chỉ có thể so sánh tối đa 4 sản phẩm!';
            } else if (in_array($productId, $_SESSION['compare'])) {
                $response['message'] = 'Sản phẩm đã có trong danh sách so sánh!';
                $response['success'] = true;
            } else {
                $_SESSION['compare'][] = $productId;
                $response['success'] = true;
                $response['message'] = 'Đã thêm sản phẩm vào danh sách so sánh!';
            }
        } else if ($action === 'remove') {
            $key = array_search($productId, $_SESSION['compare']);
            if ($key !== false) {
                unset($_SESSION['compare'][$key]);
                // Sắp xếp lại mảng để đảm bảo chỉ số liên tục
                $_SESSION['compare'] = array_values($_SESSION['compare']);
                $response['success'] = true;
                $response['message'] = 'Đã xóa sản phẩm khỏi danh sách so sánh!';
            }
        } else if ($action === 'clear') {
            $_SESSION['compare'] = [];
            $response['success'] = true;
            $response['message'] = 'Đã xóa tất cả sản phẩm khỏi danh sách so sánh!';
        }
        
        $response['compareCount'] = count($_SESSION['compare']);
    }
}

// Trả về kết quả dưới dạng JSON
header('Content-Type: application/json');
echo json_encode($response); 