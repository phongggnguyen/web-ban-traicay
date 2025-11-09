<?php
// edit_category.php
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

if (isset($_GET['id'])) {
    $categoryId = $_GET['id'];
    $query = "SELECT * FROM Categories WHERE CategoryID = $categoryId";
    $result = $db->select($query);
    $category = $result->fetch_assoc();

    if (!$category) {
        header("Location: admin_index.php");
        exit();
    }
} else {
    header("Location: admin_index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $categoryName = $_POST['category_name'];
    $description = $_POST['description'];
    $imagePath = $category['ImagePath'];

    // Xử lý tải lên hình ảnh mới nếu có
    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {
        $uploadDir = 'uploads/';
        $imageName = basename($_FILES['category_image']['name']);
        $newImagePath = $uploadDir . time() . '_' . $imageName;
        
        if (move_uploaded_file($_FILES['category_image']['tmp_name'], $newImagePath)) {
            $imagePath = $newImagePath;
        } else {
            $message = "Lỗi khi tải lên hình ảnh.";
            $messageType = "danger";
        }
    }

    $updateQuery = "UPDATE Categories SET CategoryName = '$categoryName', Description = '$description', ImagePath = '$imagePath' WHERE CategoryID = $categoryId";
    $result = $db->update($updateQuery);

    if ($result) {
        $message = "Cập nhật thể loại thành công.";
        $messageType = "success";
        header("Location: admin_index.php");
        exit();
    } else {
        $message = "Đã xảy ra lỗi. Vui lòng thử lại.";
        $messageType = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa Thể Loại</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Chỉnh sửa Thể Loại</h2>
        <form action="edit_category.php?id=<?php echo $categoryId; ?>" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="category_name" class="form-label">Tên thể loại</label>
                <input type="text" class="form-control" id="category_name" name="category_name" value="<?php echo $category['CategoryName']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?php echo $category['Description']; ?></textarea>
            </div>
            <div class="mb-3">
                <label for="category_image" class="form-label">Hình ảnh</label>
                <input type="file" class="form-control" id="category_image" name="category_image" accept="image/*">
                <?php if (!empty($category['ImagePath'])): ?>
                    <img src="<?php echo $category['ImagePath']; ?>" alt="Hình ảnh thể loại" class="img-fluid mt-2" style="max-width: 150px;">
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật thể loại</button>
        </form>
        <p class="mt-3"><a href="admin_index.php">Quay lại danh sách thể loại</a></p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
