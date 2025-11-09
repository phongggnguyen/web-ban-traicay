<?php
session_start();
include_once 'config.php';
include_once 'database.php';
include_once 'header.php';

$db = new Database();

// Lấy danh sách sản phẩm để so sánh từ session
$compareProducts = [];
if (isset($_SESSION['compare']) && !empty($_SESSION['compare'])) {
    $productIds = implode(',', $_SESSION['compare']);
    $query = "SELECT p.*, c.CategoryName 
              FROM Products p 
              LEFT JOIN Categories c ON p.CategoryID = c.CategoryID 
              WHERE p.ProductID IN ($productIds)";
    $result = $db->select($query);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $compareProducts[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>So sánh sản phẩm - Fresh Fruits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .compare-container {
            padding: 40px 0;
        }
        .compare-header {
            margin-bottom: 30px;
            text-align: center;
        }
        .compare-header h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        .compare-table {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        .compare-table th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
        }
        .compare-table td {
            padding: 15px;
            border-top: 1px solid #e0e0e0;
        }
        .product-image {
            text-align: center;
            padding: 20px;
        }
        .product-image img {
            max-width: 150px;
            max-height: 150px;
            object-fit: contain;
        }
        .product-title {
            font-weight: 600;
            font-size: 1.2rem;
            margin: 10px 0;
        }
        .product-price {
            color: #e74c3c;
            font-weight: 600;
            font-size: 1.25rem;
            margin: 10px 0;
        }
        .product-category,
        .product-description,
        .product-origin {
            margin: 5px 0;
        }
        .btn-remove {
            color: #e74c3c;
            background: none;
            border: none;
            padding: 5px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-remove:hover {
            text-decoration: underline;
        }
        .empty-compare {
            text-align: center;
            padding: 40px 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .empty-compare i {
            font-size: 3rem;
            color: #bdc3c7;
            margin-bottom: 20px;
        }
        .empty-compare p {
            font-size: 1.2rem;
            color: #7f8c8d;
            margin-bottom: 20px;
        }
        .highlight-diff {
            background-color: rgba(255, 243, 205, 0.5);
        }
        .btn-clear-all {
            margin-bottom: 20px;
        }
        @media (max-width: 767px) {
            .compare-container {
                padding: 20px 0;
            }
            .compare-header h1 {
                font-size: 1.8rem;
            }
            .compare-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container compare-container">
        <div class="compare-header">
            <h1><i class="fas fa-exchange-alt me-3"></i>So sánh sản phẩm</h1>
            <p class="text-muted">So sánh các thuộc tính của sản phẩm để tìm lựa chọn tốt nhất cho bạn</p>
        </div>

        <?php if (empty($compareProducts)): ?>
            <div class="empty-compare">
                <i class="fas fa-exclamation-circle"></i>
                <p>Danh sách so sánh trống</p>
                <a href="sanpham.php" class="btn btn-primary">Tiếp tục mua sắm</a>
            </div>
        <?php else: ?>
            <button class="btn btn-outline-danger btn-clear-all" onclick="clearCompare()">
                <i class="fas fa-trash-alt me-2"></i>Xóa tất cả
            </button>
            <div class="table-responsive compare-table">
                <table class="table table-bordered m-0">
                    <thead>
                        <tr>
                            <th></th>
                            <?php foreach ($compareProducts as $product): ?>
                                <th class="product-header">
                                    <div class="product-image">
                                        <img src="<?php echo htmlspecialchars($product['ImagePath']); ?>" alt="<?php echo htmlspecialchars($product['ProductName']); ?>">
                                    </div>
                                    <div class="product-title"><?php echo htmlspecialchars($product['ProductName']); ?></div>
                                    <div class="product-price"><?php echo number_format($product['Price'], 0, ',', '.'); ?> ₫</div>
                                    <button class="btn-remove" onclick="removeFromCompare(<?php echo $product['ProductID']; ?>)">
                                        <i class="fas fa-times me-1"></i>Xóa
                                    </button>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Danh mục -->
                        <tr>
                            <td class="fw-bold">Danh mục</td>
                            <?php 
                            $categories = array_column($compareProducts, 'CategoryName');
                            $allSame = count(array_unique($categories)) === 1;
                            foreach ($compareProducts as $product): 
                            ?>
                                <td class="<?php echo !$allSame ? 'highlight-diff' : ''; ?>">
                                    <?php echo htmlspecialchars($product['CategoryName']); ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        
                        <!-- Xuất xứ -->
                        <!-- <tr>
                            <td class="fw-bold">Xuất xứ</td>
                            <?php 
                            $origins = array_column($compareProducts, 'Origin');
                            $allSame = count(array_unique($origins)) === 1;
                            foreach ($compareProducts as $product): 
                            ?>
                                <td class="<?php echo !$allSame ? 'highlight-diff' : ''; ?>">
                                    <?php echo htmlspecialchars($product['Origin'] ?? 'Không có thông tin'); ?>
                                </td>
                            <?php endforeach; ?>
                        </tr> -->
                        
                        <!-- Mô tả -->
                        <tr>
                            <td class="fw-bold">Mô tả</td>
                            <?php foreach ($compareProducts as $product): ?>
                                <td>
                                    <div class="product-description">
                                        <?php echo nl2br(htmlspecialchars($product['Description'])); ?>
                                    </div>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        
                        <!-- Tình trạng kho -->
                        <tr>
                            <td class="fw-bold">Tình trạng</td>
                            <?php 
                            $inStockStates = [];
                            foreach ($compareProducts as $product) {
                                $inStockStates[] = $product['StockQuantity'] > 0;
                            }
                            $allSame = count(array_unique($inStockStates)) === 1;
                            
                            foreach ($compareProducts as $product): 
                            ?>
                                <td class="<?php echo !$allSame ? 'highlight-diff' : ''; ?>">
                                    <?php if (isset($product['StockQuantity']) && $product['StockQuantity'] > 0): ?>
                                        <span class="text-success"><i class="fas fa-check-circle me-1"></i>Còn hàng</span>
                                    <?php else: ?>
                                        <span class="text-danger"><i class="fas fa-times-circle me-1"></i>Hết hàng</span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        
                        <!-- Thao tác -->
                        <tr>
                            <td class="fw-bold">Thao tác</td>
                            <?php foreach ($compareProducts as $product): ?>
                                <td>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary" onclick="addToCart(<?php echo $product['ProductID']; ?>)">
                                            <i class="fas fa-shopping-cart me-1"></i>Thêm vào giỏ
                                        </button>
                                        <a href="chitiet.php?id=<?php echo $product['ProductID']; ?>" class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>Xem chi tiết
                                        </a>
                                    </div>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Xử lý thêm vào giỏ hàng
        function addToCart(productId) {
            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&quantity=1'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Đã thêm sản phẩm vào giỏ hàng!');
                    // Cập nhật số lượng giỏ hàng nếu cần
                    if (document.getElementById('cart-count')) {
                        const currentCount = parseInt(document.getElementById('cart-count').innerText);
                        document.getElementById('cart-count').innerText = currentCount + 1;
                    }
                } else {
                    alert(data.message || 'Có lỗi xảy ra khi thêm vào giỏ hàng.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // Xóa một sản phẩm khỏi danh sách so sánh
        function removeFromCompare(productId) {
            fetch('add_to_compare.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&action=remove'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Cập nhật giao diện
                    window.location.reload();
                } else {
                    alert(data.message || 'Có lỗi xảy ra khi xóa sản phẩm.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // Xóa tất cả sản phẩm khỏi danh sách so sánh
        function clearCompare() {
            if (confirm('Bạn có chắc muốn xóa tất cả sản phẩm khỏi danh sách so sánh?')) {
                fetch('add_to_compare.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=clear'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Cập nhật giao diện
                        window.location.reload();
                    } else {
                        alert(data.message || 'Có lỗi xảy ra khi xóa sản phẩm.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        }
    </script>

    <!-- Footer -->
    <!-- <?php include_once 'footer.php'; ?> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 