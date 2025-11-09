<?php

include_once 'config.php';
include_once 'database.php';

class ProductRecommender {
    private $db;
    private $userId;
    
    public function __construct($database, $userId = null) {
        $this->db = $database;
        $this->userId = $userId;
    }
    
    /**
     * Lấy đề xuất sản phẩm dựa trên lịch sử mua hàng của người dùng
     * 
     * @param int $limit Số lượng sản phẩm cần đề xuất
     * @return array Mảng chứa các sản phẩm được đề xuất
     */
    public function getPersonalizedRecommendations($limit = 4) {
        // Kiểm tra nếu user chưa đăng nhập
        if (!$this->userId) {
            return $this->getPopularProducts($limit);
        }
        
        // Lấy sản phẩm từ lịch sử mua hàng
        $purchasedProducts = $this->getPurchasedProducts();
        
        // Nếu người dùng chưa mua gì, trả về sản phẩm phổ biến
        if (empty($purchasedProducts)) {
            return $this->getPopularProducts($limit);
        }
        
        // Lấy sản phẩm liên quan từ cùng danh mục
        return $this->getRelatedProducts($purchasedProducts, $limit);
    }
    
    /**
     * Lấy danh sách các sản phẩm người dùng đã mua
     * 
     * @return array Thông tin về sản phẩm đã mua và số lượng
     */
    private function getPurchasedProducts() {
        $query = "
            SELECT p.ProductID, p.CategoryID, SUM(od.Quantity) as PurchaseCount
            FROM Orders o 
            JOIN OrderDetails od ON o.OrderID = od.OrderID
            JOIN Products p ON od.ProductID = p.ProductID
            WHERE o.UserID = ?
            GROUP BY p.ProductID
            ORDER BY PurchaseCount DESC
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        
        return $products;
    }
    
    /**
     * Lấy các sản phẩm liên quan dựa trên danh mục từ lịch sử mua hàng
     * 
     * @param array $purchasedProducts Sản phẩm đã mua
     * @param int $limit Số lượng sản phẩm muốn lấy
     * @return array Sản phẩm đề xuất
     */
    private function getRelatedProducts($purchasedProducts, $limit) {
        // Lấy danh sách các CategoryID từ sản phẩm đã mua
        $categories = array_unique(array_column($purchasedProducts, 'CategoryID'));
        
        // Lấy danh sách ProductID đã mua để loại trừ
        $purchasedProductIds = array_column($purchasedProducts, 'ProductID');
        $excludeProductsList = implode(',', $purchasedProductIds);
        
        // Nếu danh sách trống, đặt giá trị mặc định để câu query hoạt động
        if (empty($excludeProductsList)) {
            $excludeProductsList = '0';
        }
        
        // Tạo mệnh đề WHERE cho danh mục
        $categoriesList = implode(',', $categories);
        
        // Query lấy sản phẩm từ cùng danh mục nhưng chưa mua
        $query = "
            SELECT p.*, c.CategoryName 
            FROM Products p
            JOIN Categories c ON p.CategoryID = c.CategoryID
            WHERE p.CategoryID IN ($categoriesList)
            AND p.ProductID NOT IN ($excludeProductsList)
            AND p.StockQuantity > 0
            ORDER BY RAND()
            LIMIT ?
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $recommendations = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $recommendations[] = $row;
            }
        }
        
        // Nếu không đủ sản phẩm đề xuất, bổ sung bằng sản phẩm phổ biến
        if (count($recommendations) < $limit) {
            $additionalLimit = $limit - count($recommendations);
            $additionalProducts = $this->getPopularProducts($additionalLimit, $excludeProductsList);
            $recommendations = array_merge($recommendations, $additionalProducts);
        }
        
        return $recommendations;
    }
    
    /**
     * Lấy sản phẩm phổ biến nhất dựa trên số lượng bán
     * 
     * @param int $limit Số lượng sản phẩm muốn lấy
     * @param string $excludeProductsList Danh sách ID sản phẩm cần loại trừ
     * @return array Sản phẩm phổ biến
     */
    public function getPopularProducts($limit = 4, $excludeProductsList = '0') {
        $query = "
            SELECT p.*, c.CategoryName, SUM(od.Quantity) as SoldCount
            FROM Products p
            JOIN Categories c ON p.CategoryID = c.CategoryID
            LEFT JOIN OrderDetails od ON p.ProductID = od.ProductID
            WHERE p.ProductID NOT IN ($excludeProductsList)
            AND p.StockQuantity > 0
            GROUP BY p.ProductID
            ORDER BY SoldCount DESC, p.ProductName
            LIMIT ?
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        
        return $products;
    }
    
    /**
     * Lấy đề xuất dựa trên sản phẩm hiện tại đang xem
     * 
     * @param int $productId Mã sản phẩm đang xem
     * @param int $limit Số lượng sản phẩm muốn đề xuất
     * @return array Sản phẩm tương tự
     */
    public function getSimilarProducts($productId, $limit = 4) {
        // Lấy thông tin sản phẩm hiện tại
        $query = "SELECT * FROM Products WHERE ProductID = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $currentProduct = $result->fetch_assoc();
            
            // Lấy sản phẩm cùng danh mục
            $query = "
                SELECT p.*, c.CategoryName
                FROM Products p
                JOIN Categories c ON p.CategoryID = c.CategoryID
                WHERE p.CategoryID = ? 
                AND p.ProductID != ?
                AND p.StockQuantity > 0
                ORDER BY RAND()
                LIMIT ?
            ";
            
            $stmt = $this->db->prepare($query);
            $stmt->bind_param("iii", $currentProduct['CategoryID'], $productId, $limit);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $recommendations = [];
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $recommendations[] = $row;
                }
            }
            
            return $recommendations;
        }
        
        return [];
    }
}

// Cách sử dụng:
// $db = new Database();
// $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
// $recommender = new ProductRecommender($db, $userId);
// $recommendedProducts = $recommender->getPersonalizedRecommendations();

// Hàm helper để hiển thị sản phẩm đề xuất
function displayRecommendedProducts($products) {
    if (empty($products)) {
        echo '<p class="text-center">Không có sản phẩm đề xuất.</p>';
        return;
    }
    
    echo '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">';
    foreach ($products as $product) {
        $imagePath = !empty($product['ImagePath']) ? $product['ImagePath'] : 'img/product-placeholder.jpg';
        $productName = htmlspecialchars($product['ProductName']);
        $price = number_format($product['Price']) . ' VNĐ';
        $productId = $product['ProductID'];
        
        echo <<<HTML
        <div class="product-card bg-white rounded-lg shadow-md overflow-hidden">
            <div class="h-48 overflow-hidden">
                <img src="{$imagePath}" alt="{$productName}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
            </div>
            <div class="p-4">
                <h3 class="text-lg font-semibold">{$productName}</h3>
                <p class="text-green-600 font-bold mt-2">{$price}</p>
                <div class="mt-4 flex flex-col space-y-2">
                    <a href="chitiet.php?id={$productId}" class="bg-blue-500 hover:bg-blue-600 text-white text-center py-2 px-4 rounded-md transition-colors duration-300">
                        Xem chi tiết
                    </a>
                    <button onclick="addToCart({$productId})" class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-md transition-colors duration-300 flex items-center justify-center">
                        <i class="fas fa-cart-plus mr-2"></i>Thêm vào giỏ
                    </button>
                </div>
            </div>
        </div>
        HTML;
    }
    echo '</div>';
}
?> 