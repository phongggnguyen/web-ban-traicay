<?php
// add_product.php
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
    $productName = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stockQuantity = $_POST['stock_quantity'];
    $categoryID = $_POST['category_id'];

    // Kiểm tra sản phẩm có tồn tại chưa
    $checkQuery = "SELECT * FROM Products WHERE ProductName = '$productName'";
    $checkResult = $db->select($checkQuery);

    if ($checkResult && $checkResult->num_rows > 0) {
        $message = "Tên sản phẩm đã tồn tại.";
        $messageType = "danger";
    } else {
        $imagePath = '';
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $targetDir = "uploads/";
            $targetFile = $targetDir . basename($_FILES["product_image"]["name"]);
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

            // Kiểm tra file tải lên có phải hình ảnh không
            $check = getimagesize($_FILES["product_image"]["tmp_name"]);
            if($check !== false) {
                if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $targetFile)) {
                    $imagePath = $targetFile;
                } else {
                    $message = "Xảy ra lỗi khi tải lên hình ảnh.";
                    $messageType = "danger";
                }
            } else {
                $message = "File không phải là hình ảnh.";
                $messageType = "danger";
            }
        }

        if (empty($message)) {
            $insertQuery = "INSERT INTO Products (ProductName, Description, ImagePath, Price, StockQuantity, CategoryID) 
                            VALUES ('$productName', '$description', '$imagePath', $price, $stockQuantity, $categoryID)";
            
            $result = $db->insert($insertQuery);

            if ($result) {
                $message = "Thêm sản phẩm thành công.";
                $messageType = "success";
                header("Location: admin_index.php");
                exit();
            } else {
                $message = "Đã xảy ra lỗi. Vui lòng thử lại.";
                $messageType = "danger";
            }
        }
    }
}

// Lấy danh sách thả xuống của danh mục
$categoriesQuery = "SELECT CategoryID, CategoryName FROM Categories";
$categories = $db->select($categoriesQuery);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Sản Phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Thêm Sản Phẩm</h2>
        <form action="add_product.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="product_name" class="form-label">Tên sản phẩm</label>
                <input type="text" class="form-control" id="product_name" name="product_name" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="product_image" class="form-label">Hình ảnh sản phẩm</label>
                <input type="file" class="form-control" id="product_image" name="product_image" accept="image/*">
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Giá</label>
                <input type="number" min=0 class="form-control" id="price" name="price" step="0.01" required>
            </div>
            <div class="mb-3">
                <label for="stock_quantity" class="form-label">Số lượng trong kho</label>
                <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" required>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Thể loại</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <option value="">Chọn thể loại</option>
                    <?php
                    if ($categories && $categories->num_rows > 0) {
                        while ($category = $categories->fetch_assoc()) {
                            echo "<option value='" . $category['CategoryID'] . "'>" . $category['CategoryName'] . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
        </form>
        <p class="mt-3"><a href="admin_index.php">Quay lại danh sách sản phẩm</a></p>
    </div>

    <!-- Toast container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Thông báo</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <?php echo $message; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show toast if there's a message
        <?php if (!empty($message)) : ?>
        document.addEventListener('DOMContentLoaded', function() {
            var toastEl = document.getElementById('liveToast');
            var toast = new bootstrap.Toast(toastEl);
            toastEl.classList.add('bg-<?php echo $messageType; ?>');
            toastEl.classList.add('text-white');
            toast.show();
        });
        <?php endif; ?>
    </script>
</body>
</html>