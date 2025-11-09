<?php
session_start();
include_once 'config.php';
include_once 'database.php';
include_once 'header.php';

$db = new Database();

// Kiểm tra đăng nhập và vai trò người dùng
$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
$userRole = $isLoggedIn ? $_SESSION['role'] : '';

// Xử lý đăng xuất
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: sanpham.php");
    exit();
}

// Fetch categories
$categoriesQuery = "SELECT * FROM Categories";
$categories = $db->select($categoriesQuery);

// Xử lý các tham số GET
$sortOrder = isset($_GET['sort']) ? $_GET['sort'] : '';
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
$priceFilter = isset($_GET['price']) ? $_GET['price'] : '';

// Phân trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 9;
$offset = ($page - 1) * $perPage;

// Khởi tạo câu truy vấn cơ bản
$productsQuery = "SELECT p.*, c.CategoryName FROM Products p JOIN Categories c ON p.CategoryID = c.CategoryID";
$countQuery = "SELECT COUNT(*) as total FROM Products p";
$params = array();
$whereConditions = array();

// Thêm điều kiện category
if ($categoryId) {
    $whereConditions[] = "p.CategoryID = ?";
    $params[] = $categoryId;
}

// Thêm điều kiện tìm kiếm
if (!empty($searchTerm)) {
    $whereConditions[] = "(p.ProductName LIKE ? OR p.Description LIKE ?)";
    $params[] = "%$searchTerm%";
    $params[] = "%$searchTerm%";
}

// Thêm điều kiện lọc giá
if ($priceFilter) {
    switch ($priceFilter) {
        case 'under50k':
            $whereConditions[] = "p.Price < 50000";
            break;
        case '50kTo100k':
            $whereConditions[] = "p.Price BETWEEN 50000 AND 100000";
            break;
        case 'over100k':
            $whereConditions[] = "p.Price > 100000";
            break;
    }
}

// Kết hợp các điều kiện WHERE
if (!empty($whereConditions)) {
    $whereClause = " WHERE " . implode(" AND ", $whereConditions);
    $productsQuery .= $whereClause;
    $countQuery .= $whereClause;
}

// Thêm sắp xếp
if ($sortOrder == 'price_high_low') {
    $productsQuery .= " ORDER BY p.Price DESC";
} elseif ($sortOrder == 'price_low_high') {
    $productsQuery .= " ORDER BY p.Price ASC";
} else {
    $productsQuery .= " ORDER BY p.ProductID DESC";
}

// Thêm LIMIT và OFFSET cho phân trang
$productsQuery .= " LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;

// Thực thi truy vấn
$products = $db->select($productsQuery, $params);
$totalProducts = $db->select($countQuery, array_slice($params, 0, -2))->fetch_assoc()['total'];
$totalPages = ceil($totalProducts / $perPage);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trái cây tươi - Fresh Fruits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="../luanvan/css/sanpham.css">
  
</head>
<body>
    
    <main class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Trang chủ</a></li>
                    <li class="breadcrumb-item active">Trái cây tươi</li>
                </ol>
            </nav>

            <div class="row">
                <div class="col-lg-3">
                    <h3 class="category-title mb-3">Danh mục trái cây</h3>
                    <div class="list-group">
                        <a href="sanpham.php" class="list-group-item list-group-item-action <?php echo !$categoryId ? 'active' : ''; ?>">
                            Tất cả trái cây
                        </a>
                        <?php
                        if ($categories && $categories->num_rows > 0) {
                            while ($category = $categories->fetch_assoc()) {
                                $isActive = $categoryId == $category['CategoryID'] ? 'active' : '';
                                echo "<a href='sanpham.php?category=" . $category['CategoryID'] . 
                                     "' class='list-group-item list-group-item-action $isActive'>" . 
                                     $category['CategoryName'] . "</a>";
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex">
                            <button class="btn btn-secondary me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas">
                                <i class="fas fa-filter me-1"></i> Bộ lọc
                            </button>
                        </div>
                        <div class="d-flex">
                            <form action="" method="GET" class="d-flex">
                                <input type="text" name="search" class="form-control me-2 border-yellow-300 focus:border-yellow-500 focus:ring-yellow-500" 
                                       placeholder="Tìm kiếm trái cây" value="<?php echo htmlspecialchars($searchTerm); ?>">
                                <button type="submit" class="btn btn-outline-warning hover:bg-yellow-100 hover:border-yellow-300">
                                    <i class="fas fa-search text-yellow-600"></i>
                                </button>

                                <!-- Nút tìm kiếm bằng hình ảnh -->
                                <div class="image-search-container ms-2">
                                    <button type="button" class="btn btn-outline-warning" onclick="document.getElementById('imageInput').click()">
                                        <i class="fas fa-camera"></i>
                                    </button>
                                    <input type="file" id="imageInput" name="img_search" accept="image/*" style="display:none" onchange="submitImageSearch(this)">
                                </div>
                            </form>
                            <!-- Thêm vào ngay sau form tìm kiếm -->
                            <div id="loadingIndicator" style="display: none;" class="text-center mt-2">
                                <div class="spinner-border text-warning" role="status">
                                    <span class="visually-hidden">Đang xử lý...</span>
                                </div>
                                <span class="ms-2">Đang nhận diện trái cây...</span>
                            </div>
                        </div>
                    </div>

                    <div class="row row-cols-1 row-cols-md-3 g-4">
                        <?php
                        if ($products && $products->num_rows > 0) {
                            while ($product = $products->fetch_assoc()) {
                                echo "<div class='col'>";
                                echo "<div class='card h-100 product-card'>";
                                echo "<img src='" . ($product['ImagePath'] ? $product['ImagePath'] : '/api/placeholder/400/300') . 
                                     "' class='card-img-top' alt='" . $product['ProductName'] . "'>";
                                echo "<div class='card-body d-flex flex-column'>";
                                echo "<h5 class='card-title'>" . $product['ProductName'] . "</h5>";
                                echo "<p class='product-price'>" . number_format($product['Price'], 0, ',', '.') . "đ/kg</p>";
                                echo "<p class='card-text'><small class='text-muted'>" . $product['CategoryName'] . "</small></p>";
                                echo "<div class='product-actions'>";
                                echo "<button class='action-btn' onclick='addToCart(" . $product['ProductID'] . ")'>";
                                echo "<i class='fas fa-shopping-cart'></i>";
                                echo "</button>";
                                echo "<button class='action-btn' onclick='addToCompare(" . $product['ProductID'] . ")'>";
                                echo "<i class='fas fa-exchange-alt'></i>";
                                echo "</button>";
                                echo "<a href='chitiet.php?id=" . $product['ProductID'] . "' class='action-btn'>";
                                echo "<i class='fas fa-eye'></i>";
                                echo "</a>";
                                echo "</div>";
                                echo "</div></div></div>";
                            }
                        } else {
                            echo "<div class='col-12'><p class='text-center'>Không tìm thấy sản phẩm nào.</p></div>";
                        }
                        ?>
                    </div>

                    <!-- Pagination -->
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php
                            $queryParams = $_GET;
                            for ($i = 1; $i <= $totalPages; $i++) {
                                $queryParams['page'] = $i;
                                $queryString = http_build_query($queryParams);
                                $activeClass = $page == $i ? 'active' : '';
                                echo "<li class='page-item $activeClass'><a class='page-link' href='?$queryString'>$i</a></li>";
                            }
                            ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Filter Offcanvas -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="filterOffcanvas">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Bộ lọc sản phẩm</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <form id="filterForm" action="" method="GET">
                    <h6>Khoảng giá</h6>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="price" value="under50k" id="priceUnder50k" 
                            <?php echo $priceFilter == 'under50k' ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="priceUnder50k">
                            Dưới 50.000đ/kg
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="price" value="50kTo100k" id="price50kTo100k"
                            <?php echo $priceFilter == '50kTo100k' ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="price50kTo100k">
                            50.000đ - 100.000đ/kg
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="price" value="over100k" id="priceOver100k"
                            <?php echo $priceFilter == 'over100k' ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="priceOver100k">
                            Trên 100.000đ/kg
                        </label>
                    </div>
                    <?php
                    foreach (['search', 'sort', 'category'] as $param) {
                        if (isset($_GET[$param])) {
                            echo '<input type="hidden" name="' . $param . '" value="' . htmlspecialchars($_GET[$param]) . '">';
                        }
                    }
                    ?>
                    <button type="submit" class="btn btn-primary mt-3">Áp dụng bộ lọc</button>
                </form>
            </div>
        </div>
    </main>

    <footer class="bg-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">© 2024 Fresh Fruits - Cửa hàng trái cây tươi ngon</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        function submitImageSearch(input) {
    if (input.files && input.files[0]) {
        let formData = new FormData();
        formData.append('img_search', input.files[0]);
        
        // Hiển thị loading indicator
        const loadingIndicator = document.getElementById('loadingIndicator');
        if (loadingIndicator) {
            loadingIndicator.style.display = 'block';
        } else {
            // Tạo loading indicator nếu chưa có
            const searchContainer = input.closest('.image-search-container');
            const newIndicator = document.createElement('div');
            newIndicator.id = 'loadingIndicator';
            newIndicator.innerHTML = `
                <div class="spinner-border spinner-border-sm text-warning" role="status">
                    <span class="visually-hidden">Đang xử lý...</span>
                </div>
                <span class="ms-2">Đang nhận diện...</span>
            `;
            newIndicator.style.marginTop = '10px';
            searchContainer.appendChild(newIndicator);
        }
        
        fetch('img_search.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Chuyển hướng đến trang kết quả tìm kiếm với từ khóa từ AI
                window.location.href = 'sanpham.php?search=' + encodeURIComponent(data.fruit_name);
            } else {
                alert(data.message || 'Không thể nhận diện trái cây từ hình ảnh');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi xử lý hình ảnh');
        })
        .finally(() => {
            const indicator = document.getElementById('loadingIndicator');
            if (indicator) {
                indicator.style.display = 'none';
            }
        });
    }
}
    </script>

    <script>
        // Thêm vào giỏ hàng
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
                    // Hiển thị thông báo
                    alert('Đã thêm sản phẩm vào giỏ hàng!');
                    // Cập nhật số lượng giỏ hàng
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
        
        // Thêm vào danh sách so sánh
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
                    
                    // Hiển thị nút so sánh nếu có từ 2 sản phẩm trở lên
                    if (data.compareCount >= 2 && !document.getElementById('floating-compare-btn')) {
                        const compareBtn = document.createElement('a');
                        compareBtn.id = 'floating-compare-btn';
                        compareBtn.href = 'compare.php';
                        compareBtn.className = 'btn btn-success position-fixed';
                        compareBtn.style.bottom = '20px';
                        compareBtn.style.right = '20px';
                        compareBtn.style.zIndex = '1000';
                        compareBtn.innerHTML = '<i class="fas fa-exchange-alt me-2"></i>So sánh (' + data.compareCount + ' sản phẩm)';
                        document.body.appendChild(compareBtn);
                    } else if (data.compareCount >= 2 && document.getElementById('floating-compare-btn')) {
                        document.getElementById('floating-compare-btn').innerHTML = '<i class="fas fa-exchange-alt me-2"></i>So sánh (' + data.compareCount + ' sản phẩm)';
                    }
                } else {
                    alert(data.message || 'Có lỗi xảy ra khi thêm vào danh sách so sánh.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>

    <style>
        .product-actions {
            position: absolute;
            bottom: 10px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .product-card:hover .product-actions {
            opacity: 1;
        }
        
        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            background-color: #4CAF50;
            color: white;
            transform: translateY(-3px);
        }
    </style>

</body>
</html>