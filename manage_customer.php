<?php
session_start();
include_once 'config.php';
include_once 'database.php';

// Kiểm tra tài khoản Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$db = new Database();

// Xóa khách hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    $action = $_POST['action'];
    $response = ['success' => false, 'message' => ''];

    if ($userId <= 0) {
        $response['message'] = 'ID người dùng không hợp lệ';
        echo json_encode($response);
        exit();
    }

    switch ($action) {
        case 'delete':
            //Kiểm tra xem khách hàng có đơn hàng chưa
            $checkOrdersQuery = "SELECT COUNT(*) as order_count FROM Orders WHERE UserID = ?";
            $stmt = $db->prepare($checkOrdersQuery);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            $orderCount = $result->fetch_assoc()['order_count'];

            if ($orderCount > 0) {
                $response['message'] = 'Không thể xóa tài khoản này vì đã có đơn hàng!';
            } else {
                // Xóa đánh giá người dùng trước
                $deleteReviewsQuery = "DELETE FROM Reviews WHERE UserID = ?";
                $stmt = $db->prepare($deleteReviewsQuery);
                $stmt->bind_param("i", $userId);
                $stmt->execute();

                // Tiếp theo xóa người dùng
                $deleteUserQuery = "DELETE FROM Users WHERE UserID = ? AND Role = 'Customer'";
                $stmt = $db->prepare($deleteUserQuery);
                $stmt->bind_param("i", $userId);
                
                if ($stmt->execute() && $stmt->affected_rows > 0) {
                    $response['success'] = true;
                    $response['message'] = 'Đã xóa tài khoản thành công!';
                } else {
                    $response['message'] = 'Không thể xóa tài khoản!';
                }
            }
            break;

        case 'toggle_lock':
            // Khóa tài khoản
            $updateQuery = "UPDATE Users SET Status = CASE 
                            WHEN Status = 'Active' THEN 'Locked'
                            WHEN Status = 'Locked' THEN 'Active'
                            ELSE Status END
                          WHERE UserID = ? AND Role = 'Customer'";
            
            $stmt = $db->prepare($updateQuery);
            $stmt->bind_param("i", $userId);
            
            if ($stmt->execute() && $stmt->affected_rows > 0) {
                // Nhận trạng thái mới
                $statusQuery = "SELECT Status FROM Users WHERE UserID = ?";
                $stmt = $db->prepare($statusQuery);
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                $newStatus = $result->fetch_assoc()['Status'];
                
                $response['success'] = true;
                $response['message'] = 'Đã ' . ($newStatus === 'Locked' ? 'khóa' : 'mở khóa') . ' tài khoản thành công!';
                $response['new_status'] = $newStatus;
            } else {
                $response['message'] = 'Không thể thay đổi trạng thái tài khoản!';
            }
            break;

        default:
            $response['message'] = 'Hành động không hợp lệ!';
            break;
    }

    echo json_encode($response);
    exit();
}
?>