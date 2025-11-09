<?php
// edit_product.php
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
    $productId = $_GET['id'];
    $query = "SELECT * FROM Products WHERE ProductID = $productId";
    $result = $db->select($query);
    $product = $result->fetch_assoc();

    if (!$product) {
        header("Location: admin_index.php#products");
        exit();
    }
} else {
    header("Location: admin_index.php#products");
    exit();
}

// Lấy danh sách thể loại cho dropdown
$categoriesQuery = "SELECT CategoryID, CategoryName FROM Categories";
$categories = $db->select($categoriesQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $productName = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stockQuantity = $_POST['stock_quantity'];
    $categoryId = $_POST['category_id'];
    
    // Xử lý cập nhật hình ảnh
    $imagePath = $product['ImagePath']; // Giữ nguyên đường dẫn hình ảnh cũ nếu không có hình mới
    
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($_FILES["product_image"]["name"]);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Kiểm tra file tải lên có phải hình ảnh không
        $check = getimagesize($_FILES["product_image"]["tmp_name"]);
        if($check !== false) {
            // Xóa hình ảnh cũ nếu tồn tại
            if (!empty($product['ImagePath']) && file_exists($product['ImagePath'])) {
                unlink($product['ImagePath']);
            }
            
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
        $updateQuery = "UPDATE Products SET 
                        ProductName = '$productName', 
                        Description = '$description', 
                        Price = $price, 
                        StockQuantity = $stockQuantity, 
                        CategoryID = $categoryId,
                        ImagePath = '$imagePath'
                        WHERE ProductID = $productId";
        
        $result = $db->update($updateQuery);

        if ($result) {
            $message = "Cập nhật sản phẩm thành công.";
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
    <title>Sửa Sản Phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Sửa Sản Phẩm</h2>
        <form action="edit_product.php?id=<?php echo $productId; ?>" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="product_name" class="form-label">Tên sản phẩm</label>
                <input type="text" class="form-control" id="product_name" name="product_name" value="<?php echo $product['ProductName']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?php echo $product['Description']; ?></textarea>
            </div>
            <div class="mb-3">
               
                <?php if (!empty($product['ImagePath'])) : ?>
                <div class="mb-2">
                    <p>Hình ảnh sản phẩm:</p>
                    <img src="<?php echo $product['ImagePath']; ?>" alt="<?php echo $product['ProductName']; ?>" style="max-width: 200px; max-height: 200px;">
                </div>
                <?php endif; ?>
                <input type="file" class="form-control" id="product_image" name="product_image" accept="image/*">
                <!-- <small class="form-text text-muted">Để trống nếu không muốn thay đổi hình ảnh.</small> -->
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Giá</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo $product['Price']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="stock_quantity" class="form-label">Số lượng trong kho</label>
                <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" value="<?php echo $product['StockQuantity']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Thể loại</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <?php
                    if ($categories && $categories->num_rows > 0) {
                        while ($category = $categories->fetch_assoc()) {
                            $selected = ($category['CategoryID'] == $product['CategoryID']) ? 'selected' : '';
                            echo "<option value='" . $category['CategoryID'] . "' $selected>" . $category['CategoryName'] . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="admin_index.php#products" class="btn btn-secondary">Hủy</a>
        </form>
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