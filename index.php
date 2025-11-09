<?php
session_start();
include_once 'config.php';
include_once 'database.php';
include_once 'header.php';
include_once 'product_recommendations.php';


$db = new Database();

// Get cart item count
$cartItemCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $quantity) {
        $cartItemCount += $quantity;
    }
}

//Sản phẩm nổi bật(lấy sản phẩm mới nhất)
$featuredProductsQuery = "SELECT * FROM Products ORDER BY ProductID DESC LIMIT 4";
$featuredProducts = $db->select($featuredProductsQuery);

// Fetch categories
$categoriesQuery = "SELECT * FROM Categories LIMIT 3";
$categories = $db->select($categoriesQuery);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Fruits - Trái Cây Tươi Ngon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="../luanvan/css/index.css">
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body>

    <!-- Hero Carousel -->
    <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="../luanvan/img/img1.jpg" class="d-block w-100" alt="Fresh Fruits">
                <div class="carousel-caption text-center">
                    <h2 class="animate__animated animate__fadeInDown">Trái Cây Tươi Ngon</h2>
                    <p class="animate__animated animate__fadeInUp mb-4">Tận hưởng hương vị tự nhiên từ những trái cây tươi ngon nhất</p>
                    <a href="sanpham.php" class="btn btn-primary animate__animated animate__fadeInUp">Mua ngay</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="../luanvan/img/img2.jpg" class="d-block w-100" alt="Organic Fruits">
                <div class="carousel-caption text-center">
                    <h2 class="animate__animated animate__fadeInDown">100% Organic</h2>
                    <p class="animate__animated animate__fadeInUp mb-4">Trái cây hữu cơ, đảm bảo sức khỏe cho gia đình bạn</p>
                    <a href="sanpham.php" class="btn btn-primary animate__animated animate__fadeInUp">Khám phá ngay</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="../luanvan/img/img4.jpg" class="d-block w-100" alt="Organic Fruits">
                <div class="carousel-caption text-center">
                    <h2 class="animate__animated animate__fadeInDown">100% Organic</h2>
                    <p class="animate__animated animate__fadeInUp mb-4">Trái cây hữu cơ, đảm bảo sức khỏe cho gia đình bạn</p>
                    <a href="#" class="btn btn-primary animate__animated animate__fadeInUp">Khám phá ngay</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    
    <!-- san pham noi bat -->
    <section class="bg-gray-100">
        <div class="max-w-7xl mx-auto p-4">
            <h1 class="section-title">Sản phẩm nổi bật</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php
                if ($featuredProducts && $featuredProducts->num_rows > 0) {
                    while ($product = $featuredProducts->fetch_assoc()) {
                        ?>
                        <div class="product-card rounded-lg shadow-lg">
                            <img src="<?php echo !empty($product['ImagePath']) ? $product['ImagePath'] : 'img/product-placeholder.jpg'; ?>" 
                                alt="<?php echo $product['ProductName']; ?>" 
                                class="w-full h-full object-cover absolute inset-0"/>
                            <div class="card-content absolute inset-0 flex flex-col justify-end p-6">
                                <span class="category-tag bg-green-500 text-white px-3 py-1 rounded-full text-sm inline-block mb-2 w-fit">
                                    <?php echo number_format($product['Price']) . ' VNĐ'; ?>
                                </span>
                                <div class="text-content">
                                    <h2 class="text-3xl font-bold text-white mb-2"><?php echo $product['ProductName']; ?></h2>
                                    <p class="text-gray-200"><?php echo $product['Description']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-4">Danh Mục Mới</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4 justify-content-center">
                <?php
                if ($categories && $categories->num_rows > 0) {
                    while ($category = $categories->fetch_assoc()) {
                        $imagePath = !empty($category['ImagePath']) ? $category['ImagePath'] : 'img/default.jpg'; // Ảnh mặc định nếu không có ảnh
                ?>
                    <div class="col">
                        <div class="category-card h-100">
                            <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                                alt="<?php echo htmlspecialchars($category['CategoryName']); ?>" 
                                class="category-image w-100 h-100 object-fit-cover">
                            <div class="category-overlay d-flex flex-column align-items-center justify-content-center">
                                <h3 class="text-white mb-3"><?php echo htmlspecialchars($category['CategoryName']); ?></h3>
                                <a href="sanpham.php?category=<?php echo $category['CategoryID']; ?>" class="btn btn-outline-light">Xem thêm</a>
                            </div>
                        </div>
                    </div>
                <?php
                    }
                } else {
                    echo '<div class="col-12 text-center">Không có danh mục nào.</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <style>
        .categories-section {
            background-color: #f8f9fa;
            padding: 60px 0;
        }
        .category-card {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            height: 250px;
        }
        .category-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .category-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .category-card:hover .category-image {
            transform: scale(1.05);
        }
        .category-card:hover .category-overlay {
            opacity: 1;
        }
        .btn-outline-light {
            border: 2px solid #fff;
            color: #fff;
            background: transparent;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }
        .btn-outline-light:hover {
            background: #fff;
            color: #4CAF50;
        }
    </style>

    <!-- Sản phẩm đề xuất cho bạn -->
    <section class="personalized-recommendations bg-gray-50 py-8">
        <div class="container mx-auto px-4">
            <?php if (isset($_SESSION['user_id'])): ?>
            <h2 class="section-title">Gợi ý dành riêng cho bạn</h2>
            <p class="text-center text-gray-600 mb-8">Dựa trên lịch sử mua hàng của bạn</p>
            <?php else: ?>
            <h2 class="section-title">Sản phẩm phổ biến</h2>
            <p class="text-center text-gray-600 mb-8">Những sản phẩm được ưa chuộng nhất</p>
            <?php endif; ?>
            
            <?php
            // Khởi tạo đối tượng đề xuất sản phẩm
            $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            $recommender = new ProductRecommender($db, $userId);
            
            // Lấy danh sách sản phẩm đề xuất
            $recommendedProducts = $recommender->getPersonalizedRecommendations(8);
            
            // Hiển thị sản phẩm đề xuất
            displayRecommendedProducts($recommendedProducts);
            ?>
        </div>
    </section>

        <!-- About Section -->
        <section class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="mb-4">Về Fresh Fruits</h2>
                    <p class="mb-4">Fresh Fruits tự hào là địa chỉ cung cấp trái cây tươi ngon hàng đầu, với quy trình tuyển chọn nghiêm ngặt và cam kết mang đến cho khách hàng những sản phẩm chất lượng nhất.</p>
                    <div class="row mb-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>100% Trái cây tươi</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Giao hàng nhanh chóng</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Nguồn gốc rõ ràng</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Giá cả hợp lý</span>
                            </div>
                        </div>
                    </div>
                    <a href="#" class="btn btn-primary">Tìm hiểu thêm</a>
                </div>
                <div class="col-md-6">
                    <div class="about-image">
                        <img src="img/img1.jpg" alt="About Fresh Fruits" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>  
    </section>
        

    <script>
        // Thêm hàm addToCart để xử lý thêm vào giỏ hàng từ phần đề xuất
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
                        // Hiện thông báo thành công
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
    </script>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <h4 class="footer-title">Fresh Fruits</h4>
                    <p>Chuyên cung cấp các loại trái cây tươi ngon, chất lượng cao với giá cả phải chăng.</p>
                    <div class="social-links mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-3">
                    <h4 class="footer-title">Liên kết nhanh</h4>
                    <ul class="footer-links">
                        <li><a href="#">Trang chủ</a></li>
                        <li><a href="#">Sản phẩm</a></li>
                        <li><a href="#">Khuyến mãi</a></li>
                        <li><a href="#">Tin tức</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h4 class="footer-title">Hỗ trợ khách hàng</h4>
                    <ul class="footer-links">
                        <li><a href="#">Hướng dẫn mua hàng</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                        <li><a href="#">Chính sách bảo mật</a></li>
                        <li><a href="#">Điều khoản dịch vụ</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h4 class="footer-title">Liên hệ</h4>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i>123 Đường ABC, Quận XYZ, TP.HCM</li>
                        <li><i class="fas fa-phone-alt me-2"></i>0123.456.789</li>
                        <li><i class="fas fa-envelope me-2"></i>support@freshfruits.com</li>
                    </ul>
                </div>
            </div>
            <div class="text-center mt-5 pt-4 border-top border-secondary">
                <p>&copy; 2025 Fresh Fruits. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add animation on scroll
        function revealOnScroll() {
            var reveals = document.querySelectorAll('.animate__animated');
            reveals.forEach(reveal => {
                var windowHeight = window.innerHeight;
                var elementTop = reveal.getBoundingClientRect().top;
                if (elementTop < windowHeight - 100) {
                    reveal.classList.add('animate__fadeIn');
                }
            });
        }

        window.addEventListener('scroll', revealOnScroll);
    </script>
</body>
</html>