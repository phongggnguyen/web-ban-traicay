<?php
session_start();
include_once 'config.php';
include_once 'database.php';
include_once 'header.php';

// Kiểm tra xem có phải tài khoản Admin không
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

class Category {
    private $db;
    private $table = "categories";

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $query = "SELECT * FROM {$this->table}";
        return $this->db->select($query);
    }
}

class ArticleAdmin {
    private $db;
    private $table = "tintuc";
    private $upload_dir = "uploads/articles/";

    public function __construct() {
        $this->db = new Database();
        if (!file_exists($this->upload_dir)) {
            mkdir($this->upload_dir, 0777, true);
        }
    }

    public function handleImageUpload($file) {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowed_types)) {
            return false;
        }

        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $upload_path = $this->upload_dir . $new_filename;

        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            return $upload_path;
        }
        return false;
    }

    public function addArticle($data, $file = null) {
        $tieude = $this->db->escapeString($data['tieude']);
        $noidung = $this->db->escapeString($data['noidung']);
        $categoryId = (int)$data['CategoryID'];
        $tin_noi_bat = isset($data['tin_noi_bat']) ? 1 : 0;
        
        $hinh_anh = '';
        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $upload_result = $this->handleImageUpload($file);
            if ($upload_result) {
                $hinh_anh = $this->db->escapeString($upload_result);
            }
        }
        
        $query = "INSERT INTO {$this->table} (tieude, noidung, hinh_anh, CategoryID, tin_noi_bat, ngay_dang) 
                 VALUES ('$tieude', '$noidung', '$hinh_anh', $categoryId, $tin_noi_bat, NOW())";
        return $this->db->insert($query);
    }

    public function updateArticle($id, $data, $file = null) {
        $tieude = $this->db->escapeString($data['tieude']);
        $noidung = $this->db->escapeString($data['noidung']);
        $categoryId = (int)$data['CategoryID'];
        $tin_noi_bat = isset($data['tin_noi_bat']) ? 1 : 0;
        
        $image_query = '';
        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $old_article = $this->getArticleById($id);
            if ($old_article && !empty($old_article['hinh_anh']) && file_exists($old_article['hinh_anh'])) {
                unlink($old_article['hinh_anh']);
            }
            
            $upload_result = $this->handleImageUpload($file);
            if ($upload_result) {
                $hinh_anh = $this->db->escapeString($upload_result);
                $image_query = ", hinh_anh = '$hinh_anh'";
            }
        }
        
        $query = "UPDATE {$this->table} 
                 SET tieude = '$tieude', 
                     noidung = '$noidung', 
                     CategoryID = $categoryId, 
                     tin_noi_bat = $tin_noi_bat" 
                     . $image_query . 
                 " WHERE id_tintuc = " . (int)$id;
        return $this->db->update($query);
    }

    public function deleteArticle($id) {
        $article = $this->getArticleById($id);
        if ($article && !empty($article['hinh_anh']) && file_exists($article['hinh_anh'])) {
            unlink($article['hinh_anh']);
        }
        
        $query = "DELETE FROM {$this->table} WHERE id_tintuc = " . (int)$id;
        return $this->db->delete($query);
    }

    public function getArticleById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id_tintuc = " . (int)$id;
        $result = $this->db->select($query);
        return $result ? $result->fetch_assoc() : null;
    }

    public function getAllArticles($page = 1, $perPage = 5) {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT t.*, c.CategoryName 
                 FROM {$this->table} t
                 LEFT JOIN categories c ON t.CategoryID = c.CategoryID
                 ORDER BY t.ngay_dang DESC
                 LIMIT $offset, $perPage";
        return $this->db->select($query);
    }
    
    public function getTotalArticles() {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->db->select($query);
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    
    public function getPagination($currentPage, $totalPages, $urlPattern = '?page=%d') {
        $html = '<div class="pagination mt-4">';
        $html .= '<ul class="pagination justify-content-center">';
        
        // Previous button
        if ($currentPage > 1) {
            $html .= sprintf('<li class="page-item"><a class="page-link" href="' . $urlPattern . '">&laquo;</a></li>', $currentPage - 1);
        } else {
            $html .= '<li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>';
        }
        
        // Page numbers
        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i == $currentPage) {
                $html .= sprintf('<li class="page-item active"><a class="page-link" href="#">%d</a></li>', $i);
            } else {
                $html .= sprintf('<li class="page-item"><a class="page-link" href="' . $urlPattern . '">%d</a></li>', $i, $i);
            }
        }
        
        // Next button
        if ($currentPage < $totalPages) {
            $html .= sprintf('<li class="page-item"><a class="page-link" href="' . $urlPattern . '">&raquo;</a></li>', $currentPage + 1);
        } else {
            $html .= '<li class="page-item disabled"><a class="page-link" href="#">&raquo;</a></li>';
        }
        
        $html .= '</ul>';
        $html .= '</div>';
        
        return $html;
    }
}


class AIContentGenerator {
    private $API_KEY = 'AIzaSyAp7k95HzV8mkULvW_joEbTd7upel1LSUo';
    
    public function generateContent($topic = '', $imageFile = null) {
        // Validate that at least one input is provided
        if (empty($topic) && !$imageFile) {
            return null;
        }

        $parts = [];
        
        $prompt = "Bạn là một nhà báo chuyên nghiệp viết cho trang tin tức về trái cây và thực phẩm sạch. Hãy viết một bài báo hoàn chỉnh bằng tiếng Việt với các yêu cầu sau:";
        
        // If image is provided
        if ($imageFile) {
            try {
                $imageData = base64_encode(file_get_contents($imageFile['tmp_name']));
                $mimeType = $imageFile['type'];
                
                if (in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
                    $parts[] = [
                        'inlineData' => [
                            'mimeType' => $mimeType,
                            'data' => $imageData
                        ]
                    ];
                    $prompt .= "1. Dựa trên hình ảnh được cung cấp, viết một bài báo chi tiết.\n";
                }
            } catch (Exception $e) {
                error_log("Error processing image: " . $e->getMessage());
            }
        }
        
        // If topic is provided
        if (!empty($topic)) {
            $prompt .= $imageFile ? "2" : "1";
            $prompt .= ". Chủ đề bài viết: " . $topic . "\n";
        }

        // Additional requirements for professional news article formatting
        $prompt .= "\nYêu cầu quan trọng về định dạng và nội dung bài viết:\n";
        $prompt .= "1. Viết một tiêu đề ngắn gọn, hấp dẫn, thu hút người đọc (không sử dụng markdown ##).\n";
        $prompt .= "2. Viết một đoạn mở đầu ngắn gọn, khoảng 2-3 câu, giới thiệu tổng quan về chủ đề.\n";
        $prompt .= "3. Chia nội dung thành 3-5 đoạn văn ngắn, mỗi đoạn không quá 4-5 câu, tập trung vào một ý chính.\n";
        $prompt .= "4. Sử dụng ngôn ngữ đơn giản, dễ hiểu nhưng vẫn chuyên nghiệp, tránh từ ngữ quá học thuật.\n";
        $prompt .= "5. Đưa các thông tin dinh dưỡng, lợi ích sức khỏe của trái cây một cách chính xác và thu hút.\n";
        $prompt .= "6. Kết thúc bài viết bằng một đoạn ngắn tổng kết hoặc lời khuyên cho người đọc.\n";
        $prompt .= "7. Tổng độ dài bài viết khoảng 400-600 từ.\n";
        $prompt .= "8. KHÔNG sử dụng markdown, định dạng HTML phức tạp hay các ký hiệu đặc biệt như **bold** hay *italic*.\n";
        $prompt .= "9. KHÔNG viết tiêu đề với định dạng ## hay bất kỳ đánh dấu đặc biệt nào.\n";
        // $prompt .= "10. Sử dụng ký tự xuống dòng (\\n) để tạo khoảng cách giữa các đoạn văn.\n";
        
        // Add text prompt to parts
        $parts[] = ['text' => $prompt];
        
        $postData = [
            'contents' => [
                [
                    'parts' => $parts
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 4096,
                'topP' => 0.9,
                'topK' => 40
            ]
        ];
        
        return $this->callGeminiAPI($postData);
    }
    
    private function callGeminiAPI($postData) {
        $url = 'https://generativelanguage.googleapis.com/v1/models/gemini-2.0-flash:generateContent';
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url . '?key=' . $this->API_KEY,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            return null;
        }
        
        $responseData = json_decode($response, true);
        return isset($responseData['candidates'][0]['content']['parts'][0]['text']) 
            ? $responseData['candidates'][0]['content']['parts'][0]['text'] 
            : null;
    }
    
    public function parseArticleContent($aiResponse) {
        if (!$aiResponse) {
            return null;
        }
        
        // Split content by lines
        $lines = explode("\n", $aiResponse);
        $title = '';
        $contentLines = [];
        $processedContent = '';
        
        // Extract title from first non-empty line
        foreach ($lines as $index => $line) {
            $trimmedLine = trim($line);
            if (!empty($trimmedLine)) {
                // Remove any markdown formatting from title
                $title = preg_replace('/^#+\s+|\*\*|\*/', '', $trimmedLine);
                unset($lines[$index]);
                break;
            }
        }
        
        // Process remaining content
        $paragraphs = [];
        $currentParagraph = '';
        
        foreach ($lines as $line) {
            $trimmedLine = trim($line);
            
            // Skip empty lines unless they're paragraph separators
            if (empty($trimmedLine)) {
                if (!empty($currentParagraph)) {
                    $paragraphs[] = $currentParagraph;
                    $currentParagraph = '';
                }
                continue;
            }
            
            // Remove any markdown formatting
            $cleanLine = preg_replace('/^\s*#+\s+|\*\*|\*/', '', $trimmedLine);
            
            // Add to current paragraph
            if (empty($currentParagraph)) {
                $currentParagraph = $cleanLine;
            } else {
                $currentParagraph .= ' ' . $cleanLine;
            }
        }
        
        // Add the last paragraph if not empty
        if (!empty($currentParagraph)) {
            $paragraphs[] = $currentParagraph;
        }
        
        // Format paragraphs with proper HTML
        foreach ($paragraphs as $paragraph) {
            if (!empty($paragraph)) {
                $processedContent .= "<p>" . $paragraph . "</p>\n\n";
            }
        }
        
        // If no title was found, generate a default one
        if (empty($title)) {
            $title = "Bài viết về trái cây tươi ngon - " . date("d/m/Y");
        }
        
        return [
            'tieude' => $title,
            'noidung' => $processedContent
        ];
    }
}

$articleAdmin = new ArticleAdmin();
$categoryObj = new Category();
$aiGenerator = new AIContentGenerator();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'generate_ai_content':
                $topic = isset($_POST['ai_topic']) ? trim($_POST['ai_topic']) : '';
                $imageFile = isset($_FILES['ai_image']) && $_FILES['ai_image']['error'] !== UPLOAD_ERR_NO_FILE ? $_FILES['ai_image'] : null;
                
                if (empty($topic) && !$imageFile) {
                    $message = 'Vui lòng cung cấp ít nhất một trong hai: chủ đề hoặc hình ảnh!';
                    break;
                }

                $aiContent = $aiGenerator->generateContent($topic, $imageFile);
                $parsedContent = $aiGenerator->parseArticleContent($aiContent);
                
                if ($parsedContent) {
                    $articleData = [
                        'tieude' => $parsedContent['tieude'],
                        'noidung' => $parsedContent['noidung'],
                        'CategoryID' => $_POST['CategoryID'],
                        'tin_noi_bat' => isset($_POST['tin_noi_bat']) ? 1 : 0
                    ];

                    if ($imageFile) {
                        // Use the uploaded image for the article if provided
                        $articleData['hinh_anh'] = $imageFile;
                    }
            
                    
                    if ($articleAdmin->addArticle($articleData, $imageFile)) {
                        $message = 'Tạo bài viết AI thành công!';
                    } else {
                        $message = 'Có lỗi khi tạo bài viết AI!';
                    }
                } else {
                    $message = 'Không thể tạo nội dung AI!';
                }
                break;

            case 'add':
                if ($articleAdmin->addArticle($_POST, $_FILES['hinh_anh'])) {
                    $message = 'Thêm bài viết thành công!';
                } else {
                    $message = 'Có lỗi xảy ra!';
                }
                break;

            case 'update':
                if ($articleAdmin->updateArticle($_POST['id_tintuc'], $_POST, $_FILES['hinh_anh'])) {
                    $message = 'Cập nhật bài viết thành công!';
                } else {
                    $message = 'Có lỗi xảy ra!';
                }
                break;

            case 'delete':
                if ($articleAdmin->deleteArticle($_POST['id_tintuc'])) {
                    $message = 'Xóa bài viết thành công!';
                } else {
                    $message = 'Có lỗi xảy ra!';
                }
                break;
        }
    }
}

// Pagination parameters
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;
$perPage = 5;

// Get total articles count
$totalArticles = $articleAdmin->getTotalArticles();
$totalPages = ceil($totalArticles / $perPage);

// Get articles for current page
$articles = $articleAdmin->getAllArticles($currentPage, $perPage);
$categories = $categoryObj->getAll();

$editArticle = null;
if (isset($_GET['edit'])) {
    $editArticle = $articleAdmin->getArticleById($_GET['edit']);
}
?>

<style>
    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
    }
    .form-group input[type="text"],
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        color: white;
    }
    .btn-primary { background: #4CAF50; }
    .btn-danger { background: #f44336; }
    .message {
        padding: 10px;
        margin: 10px 0;
        border-radius: 4px;
        background: #4CAF50;
        color: white;
    }
    .ai-content-generator {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #dee2e6;
    }
    .ai-content-generator h3 {
        color: #2c3e50;
        margin-bottom: 15px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: left;
    }
    th { background: #f5f5f5; }
    .loading {
        display: inline-block;
        position: relative;
        width: 80px;
        height: 80px;
    }
    .loading:after {
        content: " ";
        display: block;
        border-radius: 50%;
        width: 0;
        height: 0;
        margin: 8px;
        box-sizing: border-box;
        border: 32px solid #4CAF50;
        border-color: #4CAF50 transparent #4CAF50 transparent;
        animation: loading 1.2s infinite;
    }
    @keyframes loading {
        0% { transform: rotate(0); }
        100% { transform: rotate(360deg); }
    }
</style>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Tin Tức - Admin</title>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
</head>
<body>
    <div class="admin-container">
        <h1>Quản lý Tin Tức</h1>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="ai-content-generator">
            <h3><i class="fas fa-robot"></i> Tạo bài viết tự động với AI</h3>
            <form method="POST" id="aiForm" enctype="multipart/form-data">
                <input type="hidden" name="action" value="generate_ai_content">
                
                <div class="form-group">
                    <label>Chủ đề bài viết:</label>
                    <input type="text" name="ai_topic" >
                </div>

                <div class="form-group">
                    <label>Hình ảnh (tùy chọn):</label>
                    <input type="file" name="ai_image" required accept="image/*">
                    <small>Cho phép: JPG, PNG, GIF, WEBP</small>
                </div>

                <div class="form-group">
                    <label>Danh mục:</label>
                    <select name="CategoryID" required>
                        <?php while ($category = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $category['CategoryID']; ?>">
                                <?php echo htmlspecialchars($category['CategoryName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="tin_noi_bat" value="1">
                        Đánh dấu là tin nổi bật
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" id="generateButton">
                    <i class="fas fa-magic"></i> Tạo bài viết với AI
                </button>
            </form>
        </div>

        <div class="manual-content-editor">
            <h3><i class="fas fa-edit"></i> <?php echo $editArticle ? 'Sửa bài viết' : 'Thêm bài viết mới'; ?></h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?php echo $editArticle ? 'update' : 'add'; ?>">
                <?php if ($editArticle): ?>
                    <input type="hidden" name="id_tintuc" value="<?php echo $editArticle['id_tintuc']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Tiêu đề:</label>
                    <input type="text" name="tieude" required 
                           value="<?php echo $editArticle ? htmlspecialchars($editArticle['tieude']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>Nội dung:</label>
                    <textarea name="noidung" id="editor"><?php echo $editArticle ? $editArticle['noidung'] : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Hình ảnh:</label>
                    <?php if ($editArticle && !empty($editArticle['hinh_anh'])): ?>
                        <div class="current-image">
                            <img src="<?php echo htmlspecialchars($editArticle['hinh_anh']); ?>" style="max-width: 200px;">
                            <p>Ảnh hiện tại</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="hinh_anh" accept="image/*" <?php echo $editArticle ? '' : 'required'; ?>>
                    <small>Cho phép: JPG, PNG, GIF, WEBP</small>
                </div>

                <div class="form-group">
                    <label>Danh mục:</label>
                    <select name="CategoryID" required>
                        <?php 
                        // Reset pointer to beginning of result set
                        $categories->data_seek(0);
                        while ($category = $categories->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $category['CategoryID']; ?>"
                                <?php echo ($editArticle && $editArticle['CategoryID'] == $category['CategoryID']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['CategoryName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="tin_noi_bat" value="1"
                               <?php echo ($editArticle && $editArticle['tin_noi_bat'] == 1) ? 'checked' : ''; ?>>
                        Tin nổi bật
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?php echo $editArticle ? '<i class="fas fa-save"></i> Cập nhật' : '<i class="fas fa-plus"></i> Thêm bài viết'; ?>
                </button>
            </form>
        </div>

        <div class="article-list">
            <h2><i class="fas fa-newspaper"></i> Danh sách bài viết</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tiêu đề</th>
                        <th>Danh mục</th>
                        <th>Ngày đăng</th>
                        <th>Nổi bật</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($articles): while ($article = $articles->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $article['id_tintuc']; ?></td>
                            <td><?php echo htmlspecialchars($article['tieude']); ?></td>
                            <td><?php echo htmlspecialchars($article['CategoryName']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($article['ngay_dang'])); ?></td>
                            <td><?php echo $article['tin_noi_bat'] ? '<i class="fas fa-star text-warning"></i>' : '<i class="far fa-star"></i>'; ?></td>
                            <td>
                                <a href="?edit=<?php echo $article['id_tintuc']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_tintuc" value="<?php echo $article['id_tintuc']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            onclick="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
            
            <!-- Pagination Controls -->
            <?php echo $articleAdmin->getPagination($currentPage, $totalPages, '?page=%d'); ?>
        </div>
    </div>

    <script>
        // Khởi tạo CKEditor
        CKEDITOR.replace('editor');

        // Xử lý form AI với file upload
        document.getElementById('aiForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const generateButton = document.getElementById('generateButton');
            const originalButtonText = generateButton.innerHTML;
            
            generateButton.disabled = true;
            generateButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang tạo bài viết...';
            
            const formData = new FormData(this);
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                location.reload();
            })
            .catch(error => {
                alert('Có lỗi xảy ra khi tạo bài viết: ' + error);
            })
            .finally(() => {
                generateButton.disabled = false;
                generateButton.innerHTML = originalButtonText;
            });
        });
    </script>
</body>
</html>