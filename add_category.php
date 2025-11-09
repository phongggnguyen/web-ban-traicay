<?php
// add_category.php
session_start();
include_once 'config.php';
include_once 'database.php';

$db = new Database();

// Kiểm tra đăng nhập có phải tài khoản Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $categoryName = $_POST['category_name'];
    $description = $_POST['description'];
    $imagePath = '';

    // Xử lý tải lên hình ảnh
    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {
        $uploadDir = 'uploads/';
        $imageName = basename($_FILES['category_image']['name']);
        $imagePath = $uploadDir . time() . '_' . $imageName;

        if (!move_uploaded_file($_FILES['category_image']['tmp_name'], $imagePath)) {
            $message = "Lỗi khi tải lên hình ảnh.";
            $messageType = "danger";
        }
    }

    // Kiểm tra danh mục có tồn tại chưa
    $checkQuery = "SELECT * FROM Categories WHERE CategoryName = '$categoryName'";
    $checkResult = $db->select($checkQuery);

    if ($checkResult && $checkResult->num_rows > 0) {
        $message = "Tên thể loại đã tồn tại.";
        $messageType = "danger";
    } else {
        $insertQuery = "INSERT INTO Categories (CategoryName, Description, ImagePath) VALUES ('$categoryName', '$description', '$imagePath')";
        
        $result = $db->insert($insertQuery);

        if ($result) {
            $message = "Thêm thể loại thành công.";
            $messageType = "success";
            header("Location: admin_index.php");
            exit();
        } else {
            $message = "Đã xảy ra lỗi. Vui lòng thử lại.";
            $messageType = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Thể Loại</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Thêm Thể Loại</h2>
        <form action="add_category.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="category_name" class="form-label">Tên thể loại</label>
                <input type="text" class="form-control" id="category_name" name="category_name" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="category_image" class="form-label">Hình ảnh</label>
                <input type="file" class="form-control" id="category_image" name="category_image" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Thêm thể loại</button>
        </form>
        <p class="mt-3"><a href="admin_index.php">Quay lại danh sách thể loại</a></p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
