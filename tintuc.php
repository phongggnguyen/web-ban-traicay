<?php
session_start();
include_once 'config.php';
include_once 'database.php';
include_once 'header.php';

class Article {
    private $db;
    private $table = "tintuc";

    public function __construct() {
        $this->db = new Database();
    }

    // Lấy tin tức nổi bật
    public function getFeatured() {
        $query = "SELECT t.*, c.CategoryName 
                 FROM {$this->table} t
                 LEFT JOIN categories c ON t.CategoryID = c.CategoryID
                 WHERE t.tin_noi_bat = 1 
                 ORDER BY t.ngay_dang DESC LIMIT 5";
        return $this->db->select($query);
    }

    // Lấy tin tức mới nhất với phân trang
    public function getLatest($page = 1, $per_page = 9) {
        $start = ($page - 1) * $per_page;
        $query = "SELECT t.*, c.CategoryName 
                 FROM {$this->table} t
                 LEFT JOIN categories c ON t.CategoryID = c.CategoryID
                 ORDER BY t.ngay_dang DESC 
                 LIMIT ?, ?";
        return $this->db->select($query, [$start, $per_page]);
    }

    // Lấy tổng số tin tức
    public function getTotalCount() {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->db->select($query);
        if($result) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }
        return 0;
    }

    // Tìm kiếm tin tức
    public function search($keyword) {
        $keyword = $this->db->escapeString($keyword);
        $query = "SELECT t.*, c.CategoryName 
                 FROM {$this->table} t
                 LEFT JOIN categories c ON t.CategoryID = c.CategoryID
                 WHERE t.tieude LIKE '%$keyword%' 
                 OR t.noidung LIKE '%$keyword%'
                 ORDER BY t.ngay_dang DESC";
        return $this->db->select($query);
    }

    // Lấy tin tức phổ biến
    public function getPopular() {
        $query = "SELECT * FROM {$this->table} 
                 ORDER BY luot_xem DESC 
                 LIMIT 5";
        return $this->db->select($query);
    }

    // Lấy tin tức theo danh mục
    public function getByCategory($categoryId) {
        $query = "SELECT t.*, c.CategoryName 
                 FROM {$this->table} t
                 LEFT JOIN categories c ON t.CategoryID = c.CategoryID
                 WHERE t.CategoryID = ?
                 ORDER BY t.ngay_dang DESC";
        return $this->db->select($query, [$categoryId]);
    }
}

class Category {
    private $db;
    private $table = "categories";

    public function __construct() {
        $this->db = new Database();
    }

    // Lấy tất cả danh mục
    public function getAll() {
        $query = "SELECT * FROM {$this->table}";
        return $this->db->select($query);
    }
}

// Khởi tạo đối tượng
$articleObj = new Article();
$categoryObj = new Category();

// Xử lý phân trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 9;
$total_articles = $articleObj->getTotalCount();
$total_pages = ceil($total_articles / $per_page);

// Xử lý tìm kiếm
$search_keyword = isset($_GET['search']) ? $_GET['search'] : '';
$articles = $search_keyword ? $articleObj->search($search_keyword) : $articleObj->getLatest($page, $per_page);

// Lấy dữ liệu
$featured_articles = $articleObj->getFeatured();
$categories = $categoryObj->getAll();
$popular_articles = $articleObj->getPopular();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin Tức - Cửa Hàng Trái Cây</title>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    
    <style>
        .news-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .news-card {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .news-card:hover {
            transform: translateY(-5px);
        }

        .news-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .news-content {
            padding: 15px;
        }

        .news-title {
            font-size: 1.2em;
            margin-bottom: 10px;
            color: #333;
        }

        .news-meta {
            display: flex;
            justify-content: space-between;
            color: #666;
            font-size: 0.9em;
        }

        .search-box {
            margin: 20px 0;
            display: flex;
            gap: 10px;
        }

        .search-box input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .search-box button {
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .pagination a {
            padding: 8px 15px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .pagination a:hover {
            background: #45a049;
        }

        .sidebar {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .category-list {
            list-style: none;
            padding: 0;
        }

        .category-list li {
            margin-bottom: 10px;
        }

        .category-list a {
            color: #333;
            text-decoration: none;
        }

        .category-list a:hover {
            color: #4CAF50;
        }
    </style>
</head>
<body>
    


    <div class="news-container">
        <!-- Thanh tìm kiếm -->
        <div class="search-box">
            <form action="" method="GET">
                <input type="text" name="search" placeholder="Tìm kiếm tin tức..." value="<?php echo htmlspecialchars($search_keyword); ?>">
                <button type="submit"><i class="fas fa-search"></i> Tìm kiếm</button>
            </form>
        </div>

        <div class="content-wrapper">
            <!-- Tin tức chính -->
            <div class="news-grid">
                <?php
                if($articles) {
                    while($article = $articles->fetch_assoc()) {
                        ?>
                        <article class="news-card">
                            <img src="<?php echo $article['hinh_anh'] ? $article['hinh_anh'] : 'assets/images/default-news.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($article['tieude']); ?>">
                            <div class="news-content">
                                <h3 class="news-title">
                                    <a href="tintuc_chitiet.php?id=<?php echo $article['id_tintuc']; ?>">
                                        <?php echo htmlspecialchars($article['tieude']); ?>
                                    </a>
                                </h3>
                                <p><?php echo substr(strip_tags($article['noidung']), 0, 150).'...'; ?></p>
                                <div class="news-meta">
                                    <span><i class="far fa-clock"></i> <?php echo date('d/m/Y', strtotime($article['ngay_dang'])); ?></span>
                                    <span><i class="far fa-eye"></i> <?php echo $article['luot_xem']; ?> lượt xem</span>
                                </div>
                            </div>
                        </article>
                        <?php
                    }
                } else {
                    echo '<p class="no-results">Không tìm thấy bài viết nào.</p>';
                }
                ?>
            </div>

            <!-- Phân trang -->
            <?php if(!$search_keyword && $total_pages > 1): ?>
            <div class="pagination">
                <?php if($page > 1): ?>
                    <a href="?page=<?php echo ($page-1); ?>">Trước</a>
                <?php endif; ?>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" <?php echo ($page == $i) ? 'class="active"' : ''; ?>><?php echo $i; ?></a>
                <?php endfor; ?>
                
                <?php if($page < $total_pages): ?>
                    <a href="?page=<?php echo ($page+1); ?>">Sau</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

   
    
    <script src="assets/js/script.js"></script>
</body>
</html>