<?php
session_start();
include_once 'config.php';
include_once 'database.php';

class ArticleDetail {
    private $db;
    private $table = "tintuc";

    public function __construct() {
        $this->db = new Database();
    }

    // Lấy chi tiết bài viết
    public function getArticleById($id) {
        $query = "SELECT t.*, c.CategoryName 
                 FROM {$this->table} t
                 LEFT JOIN categories c ON t.CategoryID = c.CategoryID
                 WHERE t.id_tintuc = " . (int)$id;
        $result = $this->db->select($query);
        return $result ? $result->fetch_assoc() : null;
    }

    // Cập nhật lượt xem
    public function updateViews($id) {
        $query = "UPDATE {$this->table} 
                 SET luot_xem = luot_xem + 1 
                 WHERE id_tintuc = " . (int)$id;
        return $this->db->update($query);
    }

    // Lấy các bài viết liên quan
    public function getRelatedArticles($categoryId, $currentId) {
        $query = "SELECT t.*, c.CategoryName 
                 FROM {$this->table} t
                 LEFT JOIN categories c ON t.CategoryID = c.CategoryID
                 WHERE t.CategoryID = " . (int)$categoryId . "
                 AND t.id_tintuc != " . (int)$currentId . "
                 ORDER BY t.ngay_dang DESC 
                 LIMIT 5";
        return $this->db->select($query);
    }

    // Lấy bài viết trước
    public function getPreviousArticle($id) {
        $query = "SELECT id_tintuc, tieude 
                 FROM {$this->table} 
                 WHERE id_tintuc < " . (int)$id . "
                 ORDER BY id_tintuc DESC 
                 LIMIT 1";
        $result = $this->db->select($query);
        return $result ? $result->fetch_assoc() : null;
    }

    // Lấy bài viết sau
    public function getNextArticle($id) {
        $query = "SELECT id_tintuc, tieude 
                 FROM {$this->table} 
                 WHERE id_tintuc > " . (int)$id . "
                 ORDER BY id_tintuc ASC 
                 LIMIT 1";
        $result = $this->db->select($query);
        return $result ? $result->fetch_assoc() : null;
    }
}

// Kiểm tra ID bài viết
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: tintuc.php');
    exit();
}

$articleId = (int)$_GET['id'];
$articleDetail = new ArticleDetail();
$article = $articleDetail->getArticleById($articleId);

// Nếu không tìm thấy bài viết
if (!$article) {
    header('Location: tintuc.php');
    exit();
}

// Cập nhật lượt xem
$articleDetail->updateViews($articleId);

// Lấy bài viết liên quan
$relatedArticles = $articleDetail->getRelatedArticles($article['CategoryID'], $articleId);

// Lấy bài viết trước và sau
$previousArticle = $articleDetail->getPreviousArticle($articleId);
$nextArticle = $articleDetail->getNextArticle($articleId);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['tieude']); ?> - Cửa Hàng Trái Cây</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .article-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .article-main {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .article-header {
            margin-bottom: 20px;
        }

        .article-title {
            font-size: 2em;
            color: #333;
            margin-bottom: 10px;
        }

        .article-meta {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 15px;
        }

        .article-meta span {
            margin-right: 15px;
        }

        .article-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .article-content {
            line-height: 1.8;
            color: #333;
        }

        .article-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .nav-link {
            color: #4CAF50;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-link:hover {
            text-decoration: underline;
        }

        .sidebar {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .related-articles {
            list-style: none;
            padding: 0;
        }

        .related-articles li {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .related-articles a {
            color: #333;
            text-decoration: none;
            display: block;
            font-weight: 500;
        }

        .related-articles a:hover {
            color: #4CAF50;
        }

        .related-meta {
            color: #666;
            font-size: 0.8em;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .article-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include_once 'header.php'; ?>

    <div class="article-container">
        <main class="article-main">
            <article>
                <header class="article-header">
                    <h1 class="article-title"><?php echo htmlspecialchars($article['tieude']); ?></h1>
                    <div class="article-meta">
                        <span><i class="far fa-calendar"></i> <?php echo date('d/m/Y', strtotime($article['ngay_dang'])); ?></span>
                        <span><i class="far fa-folder"></i> <?php echo htmlspecialchars($article['CategoryName']); ?></span>
                        <span><i class="far fa-eye"></i> <?php echo number_format($article['luot_xem']); ?> lượt xem</span>
                    </div>
                </header>

                <?php if ($article['hinh_anh']): ?>
                    <img src="<?php echo htmlspecialchars($article['hinh_anh']); ?>" 
                         alt="<?php echo htmlspecialchars($article['tieude']); ?>" 
                         class="article-image">
                <?php endif; ?>

                <div class="article-content">
                    <?php echo $article['noidung']; ?>
                </div>

                <nav class="article-navigation">
                    <?php if ($previousArticle): ?>
                        <a href="?id=<?php echo $previousArticle['id_tintuc']; ?>" class="nav-link">
                            <i class="fas fa-chevron-left"></i>
                            <?php echo htmlspecialchars($previousArticle['tieude']); ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($nextArticle): ?>
                        <a href="?id=<?php echo $nextArticle['id_tintuc']; ?>" class="nav-link">
                            <?php echo htmlspecialchars($nextArticle['tieude']); ?>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </nav>
            </article>
        </main>

        <aside class="sidebar">
            <h2>Bài viết liên quan</h2>
            <?php if ($relatedArticles): ?>
                <ul class="related-articles">
                    <?php while ($related = $relatedArticles->fetch_assoc()): ?>
                        <li>
                            <a href="?id=<?php echo $related['id_tintuc']; ?>">
                                <?php echo htmlspecialchars($related['tieude']); ?>
                            </a>
                            <div class="related-meta">
                                <span><i class="far fa-calendar"></i> <?php echo date('d/m/Y', strtotime($related['ngay_dang'])); ?></span>
                                <span><i class="far fa-eye"></i> <?php echo number_format($related['luot_xem']); ?></span>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>Không có bài viết liên quan.</p>
            <?php endif; ?>
        </aside>
    </div>

    <!-- <?php include_once 'footer.php'; ?> -->
</body>
</html>