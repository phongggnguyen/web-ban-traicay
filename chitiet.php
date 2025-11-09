<?php
session_start();
include_once 'config.php';
include_once 'database.php';
include_once 'header.php';
include_once 'product_recommendations.php';

$db = new Database();

//Lấy sản phẩm theo id
$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Khởi tạo biến
$product = null;
$error = null;
$addToCartError = null;
$addToCartSuccess = null;

if ($productId > 0) {
    // Lấy thông tin chi tiết sản phẩm
    $productQuery = "SELECT p.*, c.CategoryName 
                     FROM Products p
                     LEFT JOIN Categories c ON p.CategoryID = c.CategoryID
                     WHERE p.ProductID = $productId";
    $result = $db->select($productQuery);

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        $error = "Không tìm thấy sản phẩm.";
    }
} else {
    $error = "ID sản phẩm không hợp lệ.";
}

// Số lượng trong giỏ hàng
$cartItemCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $quantity) {
        $cartItemCount += $quantity;
    }
}

//Lấy sản phẩm liên quan
$relatedProducts = array();
if ($product) {
    $relatedProductsQuery = "SELECT * FROM Products 
                             WHERE CategoryID = {$product['CategoryID']} 
                             AND ProductID != $productId 
                             LIMIT 4";
    $relatedProductsResult = $db->select($relatedProductsQuery);
    if ($relatedProductsResult) {
        while ($row = $relatedProductsResult->fetch_assoc()) {
            $relatedProducts[] = $row;
        }
    }
}

// kiểm tra tài khoản khi thêm giỏ hàng
if (isset($_POST['add_to_cart']) && $product) {
    if (!isset($_SESSION['user_id'])) {
        $addToCartError = "Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.";
    } else {
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        // Kiểm tra xem số lượng yêu cầu có sẵn không
        $availableQuantity = $product['StockQuantity'];
        $currentCartQuantity = isset($_SESSION['cart'][$productId]) ? $_SESSION['cart'][$productId] : 0;
        
        if (($currentCartQuantity + $quantity) <= $availableQuantity) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = array();
            }
            
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = $quantity;
            }
            
            $addToCartSuccess = "Sản phẩm đã được thêm vào giỏ hàng!";
        } else {
            $addToCartError = "Số lượng yêu cầu vượt quá số lượng tồn kho. Số lượng tồn kho hiện tại: " . ($availableQuantity - $currentCartQuantity);
        }
    }
}

// Tính toán số lượng tối đa có thể thêm vào giỏ hàng
$maxAddableQuantity = $product ? $product['StockQuantity'] - (isset($_SESSION['cart'][$productId]) ? $_SESSION['cart'][$productId] : 0) : 0;

// Lấy đánh giá cho sản phẩm
$reviewsQuery = "SELECT r.*, u.Username 
                 FROM Reviews r
                 JOIN Users u ON r.UserID = u.UserID
                 WHERE r.ProductID = $productId
                 ORDER BY r.ReviewDate DESC";
$reviewsResult = $db->select($reviewsQuery);

// Tính trung bình số sao
$avgRatingQuery = "SELECT AVG(Rating) as AvgRating FROM Reviews WHERE ProductID = $productId";
$avgRatingResult = $db->select($avgRatingQuery);
$avgRating = 0;
if ($avgRatingResult && $avgRatingResult->num_rows > 0) {
    $avgRatingRow = $avgRatingResult->fetch_assoc();
    $avgRating = round($avgRatingRow['AvgRating'], 1);
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? $product['ProductName'] : 'Chi tiết sản phẩm'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        :root {
            --primary-green: #4CAF50;
            --light-green: #E8F5E9;
            --accent-orange: #FFB74D;
            --light-gray: #f5f5f5;
            --dark-text: #333333;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark-text);
            background-color: #ffffff;
        }

        /* Header and Navigation */
        .breadcrumb {
            background: var(--light-green);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .breadcrumb-item a {
            color: var(--primary-green);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--dark-text);
        }

        /* Product Section */
        .product-image-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .product-image-container img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease;
        }

        .product-image-container:hover img {
            transform: scale(1.02);
        }

        .product-info h1 {
            color: var(--dark-text);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .product-price {
            color: var(--primary-green);
            font-size: 2rem;
            font-weight: bold;
            margin: 1rem 0;
        }

        .stock-info {
            background: var(--light-green);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            display: inline-block;
            margin: 1rem 0;
        }

        /* Add to Cart Form */
        .quantity-input {
            max-width: 100px;
            border: 2px solid var(--primary-green);
            border-radius: 6px;
            padding: 0.5rem;
        }

        .add-to-cart-btn {
            background-color: var(--primary-green);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .add-to-cart-btn:hover {
            background-color: #388E3C;
            transform: translateY(-2px);
        }

        /* Related Products */
        .related-products-title {
            color: var(--dark-text);
            font-size: 1.8rem;
            margin: 3rem 0 2rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid var(--light-green);
        }

        .product-card {
            border: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .product-card img {
            border-radius: 12px 12px 0 0;
            object-fit: cover;
            height: 200px;
        }

        .product-card .card-body {
            padding: 1.5rem;
        }

        /* Reviews Section */
        .reviews-section {
            background: var(--light-gray);
            padding: 2rem;
            border-radius: 12px;
            margin-top: 3rem;
        }

        .review-card {
            background: white;
            border: none;
            border-radius: 8px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .review-card .card-body {
            padding: 1.5rem;
        }

        .star-rating {
            color: var(--accent-orange);
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem 1.5rem;
        }

        .alert-success {
            background-color: var(--light-green);
            color: var(--primary-green);
        }

        .alert-danger {
            background-color: #FFEBEE;
            color: #D32F2F;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .product-info h1 {
                font-size: 2rem;
            }

            .product-price {
                font-size: 1.5rem;
            }

            .reviews-section {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <main class="py-5">
        <div class="container">
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error; ?>
                </div>
                <a href="sanpham.php" class="btn btn-primary">Quay lại trang sản phẩm</a>
            <?php elseif ($product): ?>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                        <li class="breadcrumb-item"><a href="sanpham.php">Trái cây tươi</a></li>
                        <li class="breadcrumb-item"><a href="#"><?php echo $product['CategoryName']; ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $product['ProductName']; ?></li>
                    </ol>
                </nav>

                <?php if ($addToCartSuccess): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $addToCartSuccess; ?>
                    </div>
                <?php endif; ?>

                <?php if ($addToCartError): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $addToCartError; ?>
                        <?php if (!isset($_SESSION['user_id'])): ?>
                            <br>
                            <a href="login.php" class="btn btn-primary btn-sm mt-2">Đăng nhập ngay</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="product-image-container">
                            <img src="<?php echo $product['ImagePath']; ?>" alt="<?php echo $product['ProductName']; ?>" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-md-6 product-info">
                        <h1><?php echo $product['ProductName']; ?></h1>
                        <p class="text-muted"><?php echo $product['CategoryName']; ?></p>
                        <div class="product-price"><?php echo number_format($product['Price'], 0, ',', '.'); ?>đ</div>
                        <p class="product-description"><?php echo $product['Description']; ?></p>
                        <div class="stock-info">
                            <i class="fas fa-box-open me-2"></i>
                            Số lượng còn lại: <?php echo $product['StockQuantity']; ?>
                        </div>
                        
                        <div class="product-actions mt-4">
                            <div class="quantity mb-3">
                                <label for="quantity" class="form-label fw-bold">Số lượng:</label>
                                <div class="input-group" style="width: 130px;">
                                    <button class="btn btn-outline-secondary" type="button" onclick="decrementQuantity()">-</button>
                                    <input type="number" class="form-control text-center" id="quantity" name="quantity" value="1" min="1" max="99">
                                    <button class="btn btn-outline-secondary" type="button" onclick="incrementQuantity()">+</button>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-block">
                                <button class="btn btn-primary btn-lg" onclick="addToCart(<?php echo $productId; ?>)">
                                    <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ hàng
                                </button>
                                <button class="btn btn-outline-primary btn-lg ms-md-2" onclick="addToCompare(<?php echo $productId; ?>)">
                                    <i class="fas fa-exchange-alt me-2"></i>So sánh
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($relatedProducts)): ?>
                    <h3 class="related-products-title">Sản phẩm liên quan</h3>
                    <div class="row row-cols-1 row-cols-md-4 g-4">
                        <?php foreach ($relatedProducts as $relatedProduct): ?>
                            <div class="col">
                                <div class="card h-100 product-card">
                                    <img src="<?php echo $relatedProduct['ImagePath']; ?>" class="card-img-top" alt="<?php echo $relatedProduct['ProductName']; ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo $relatedProduct['ProductName']; ?></h5>
                                        <p class="card-text fw-bold text-success"><?php echo number_format($relatedProduct['Price'], 0, ',', '.'); ?>đ</p>
                                        <a href="chitiet.php?id=<?php echo $relatedProduct['ProductID']; ?>" class="btn btn-outline-success w-100">Xem chi tiết</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="reviews-section">
                    <h3 class="mb-4">Đánh giá sản phẩm</h3>
                    <div class="mb-4">
                        <span class="h4"><?php echo $avgRating; ?></span>
                        <span class="star-rating ms-2">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $avgRating) {
                                    echo '<i class="fas fa-star"></i>';
                                } elseif ($i - 0.5 <= $avgRating) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                        </span>
                        <span class="text-muted ms-2">(<?php echo $reviewsResult ? $reviewsResult->num_rows : 0; ?> đánh giá)</span>
                    </div>

                    <?php if ($reviewsResult && $reviewsResult->num_rows > 0): ?>
                        <?php while ($review = $reviewsResult->fetch_assoc()): ?>
                            <div class="review-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-user-circle me-2"></i>
                                            <?php echo htmlspecialchars($review['Username']); ?>
                                        </h5>
                                        <span class="star-rating">
                                            <?php
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= $review['Rating']) {
                                                    echo '<i class="fas fa-star"></i>';
                                                } else {
                                                    echo '<i class="far fa-star"></i>';
                                                }
                                            }
                                            ?>
                                        </span>
                                    </div>
                                    <p class="card-text"><?php echo htmlspecialchars($review['Comment']); ?></p>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>
                                            Đánh giá vào: <?php echo date('d/m/Y', strtotime($review['ReviewDate'])); ?>
                                        </small>
                                    </p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted">Chưa có đánh giá nào cho sản phẩm này.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Phần đề xuất sản phẩm -->
    <!-- <section class="recommendations py-8 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6 text-green-700 relative inline-block">
                <span class="relative z-10">Sản phẩm tương tự</span>
                <span class="absolute bottom-0 left-0 w-full h-2 bg-green-200 -z-1"></span>
            </h2>
            
            <?php
            // Lấy sản phẩm tương tự
            $recommender = new ProductRecommender($db);
            $similarProducts = $recommender->getSimilarProducts($productId, 4);
            
            // Hiển thị sản phẩm tương tự
            displayRecommendedProducts($similarProducts);
            ?>
        </div>
    </section> -->

    <section class="recommendations py-8">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6 text-green-700 relative inline-block">
                <span class="relative z-10">Gợi ý cho bạn</span>
                <span class="absolute bottom-0 left-0 w-full h-2 bg-green-200 -z-1"></span>
            </h2>
            
            <div class="row row-cols-1 row-cols-md-4 g-4">
                <?php
                // Lấy đề xuất cá nhân hóa dựa trên lịch sử mua hàng
                $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
                $recommender = new ProductRecommender($db, $userId);
                $personalizedProducts = $recommender->getPersonalizedRecommendations(4);
                
                foreach ($personalizedProducts as $product): ?>
                    <div class="col">
                        <div class="card h-100 product-card">
                            <img src="<?php echo $product['ImagePath']; ?>" class="card-img-top" alt="<?php echo $product['ProductName']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $product['ProductName']; ?></h5>
                                <p class="card-text fw-bold text-success"><?php echo number_format($product['Price'], 0, ',', '.'); ?>đ</p>
                                <a href="chitiet.php?id=<?php echo $product['ProductID']; ?>" class="btn btn-outline-success w-100">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Hàm tăng giảm số lượng
        function incrementQuantity() {
            var input = document.getElementById('quantity');
            var value = parseInt(input.value, 10);
            if (value < 99) {
                input.value = value + 1;
            }
        }

        function decrementQuantity() {
            var input = document.getElementById('quantity');
            var value = parseInt(input.value, 10);
            if (value > 1) {
                input.value = value - 1;
            }
        }

        // Hàm thêm vào giỏ hàng
        function addToCart(productId) {
            var quantity = document.getElementById('quantity').value;
            
            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&quantity=' + quantity
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Đã thêm sản phẩm vào giỏ hàng!');
                    // Cập nhật số lượng giỏ hàng
                    if (document.getElementById('cart-count')) {
                        const currentCount = parseInt(document.getElementById('cart-count').innerText);
                        document.getElementById('cart-count').innerText = parseInt(currentCount) + parseInt(quantity);
                    }
                } else {
                    alert(data.message || 'Có lỗi xảy ra khi thêm vào giỏ hàng.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra khi thêm vào giỏ hàng.');
            });
        }
        
        // Hàm thêm vào danh sách so sánh
        function addToCompare(productId) {
            fetch('add_to_compare.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&action=add'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    // Cập nhật số lượng so sánh
                    if (document.getElementById('compare-count')) {
                        document.getElementById('compare-count').innerText = data.compareCount;
                    }
                    
                    // Hiển thị nút chuyển đến trang so sánh nếu chưa có
                    if (data.compareCount > 1 && !document.getElementById('go-to-compare')) {
                        const compareBtn = document.createElement('a');
                        compareBtn.id = 'go-to-compare';
                        compareBtn.href = 'compare.php';
                        compareBtn.className = 'btn btn-success mt-2';
                        compareBtn.innerHTML = '<i class="fas fa-exchange-alt me-2"></i>Đi đến trang so sánh';
                        document.querySelector('.product-actions').appendChild(compareBtn);
                    }
                } else {
                    alert(data.message || 'Có lỗi xảy ra khi thêm vào danh sách so sánh.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra khi thêm vào danh sách so sánh.');
            });
        }
    </script>
</body>
</html>