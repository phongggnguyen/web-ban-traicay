<?php
session_start();
include_once 'config.php';
include_once 'database.php';
// include_once 'header.php';
// Initialize database
$db = new Database();
$API_KEY = 'AIzaSyAp7k95HzV8mkULvW_joEbTd7upel1LSUo';


// Hàm tìm kiếm từ khóa trái cây trong câu hỏi
function findFruitKeywords($question) {
    // Danh sách từ khóa trái cây phổ biến
    $fruitKeywords = [
        'trái cây', 'sản phẩm', 'nho', 'cam', 'táo', 'bưởi', 'xoài', 'chuối', 
        'dứa', 'thơm', 'dưa hấu', 'ổi', 'mít', 'vải', 'nhãn', 'chôm chôm',
        'thanh long', 'cherry', 'dâu tây', 'bơ', 'kiwi', 'mãng cầu', 'na',
        'đào', 'lê', 'chanh', 'quýt', 'sapoche', 'hồng', 'măng cụt', 'trái'
    ];
    
    $question = mb_strtolower($question, 'UTF-8');
    foreach ($fruitKeywords as $keyword) {
        if (mb_stripos($question, $keyword) !== false) {
            return true;
        }
    }
    return false;
}

// Hàm truy vấn chi tiết sản phẩm với thông tin danh mục
function getProductsWithCategories() {
    global $db;
    $query = "
        SELECT p.*, c.CategoryName, c.Description AS CategoryDescription
        FROM products p
        LEFT JOIN categories c ON p.CategoryID = c.CategoryID
    ";
    
    $data = $db->select($query);
    $products = array();
    
    if ($data) {
        while ($row = $data->fetch_assoc()) {
            // Thêm thông tin bổ sung về thời gian còn lại trước khi hết hạn
            if (!empty($row['ExpiryDate'])) {
                $today = new DateTime();
                $expiry = new DateTime($row['ExpiryDate']);
                $interval = $today->diff($expiry);
                $row['DaysToExpiry'] = $interval->format('%R%a');
            }
            
            // Xử lý thông tin dinh dưỡng
            if (!empty($row['Nutrition'])) {
                $row['NutritionInfo'] = $row['Nutrition'];
            }
            
            $products[] = $row;
        }
    }
    
    return $products;
}


// Tìm kiếm sản phẩm theo từ khóa
function searchProducts($keyword) {
    global $db;
    // Use $db->link->real_escape_string instead of $db->conn->real_escape_string
    $keyword = $db->link->real_escape_string($keyword);
    $query = "
        SELECT p.*, c.CategoryName, c.Description AS CategoryDescription
        FROM products p
        LEFT JOIN categories c ON p.CategoryID = c.CategoryID
        WHERE p.ProductName LIKE '%$keyword%' 
            OR p.Description LIKE '%$keyword%'
            OR c.CategoryName LIKE '%$keyword%'
            OR p.Origin LIKE '%$keyword%'
    ";
    
    $data = $db->select($query);
    $products = array();
    
    if ($data) {
        while ($row = $data->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}
// Function to query database - cải tiến với tìm kiếm chi tiết
function queryDatabase($question) {
    global $db;
    $response = array();
    
    // Kiểm tra nếu có từ khóa liên quan đến trái cây
    if (findFruitKeywords($question)) {
        // Tìm kiếm từ khóa cụ thể trong câu hỏi
        $searchTerms = extractSearchTerms($question);
        
        if (!empty($searchTerms)) {
            // Tìm kiếm theo từ khóa cụ thể
            $products = [];
            foreach ($searchTerms as $term) {
                $foundProducts = searchProducts($term);
                if (!empty($foundProducts)) {
                    $products = array_merge($products, $foundProducts);
                }
            }
            
            // Loại bỏ các sản phẩm trùng lặp
            if (!empty($products)) {
                $uniqueProducts = [];
                $productIds = [];
                foreach ($products as $product) {
                    if (!in_array($product['ProductID'], $productIds)) {
                        $productIds[] = $product['ProductID'];
                        $uniqueProducts[] = $product;
                    }
                }
                $response['type'] = 'products';
                $response['data'] = $uniqueProducts;
                return $response;
            }
        }
        
        // Nếu không tìm thấy từ khóa cụ thể, trả về tất cả sản phẩm
        $products = getProductsWithCategories();
        if (!empty($products)) {
            $response['type'] = 'products';
            $response['data'] = $products;
        }
    } 
    else if (stripos($question, "danh mục") !== false) {
        // Lấy danh mục và số lượng sản phẩm trong mỗi danh mục
        $query = "
            SELECT c.*, COUNT(p.ProductID) as ProductCount
            FROM categories c
            LEFT JOIN products p ON c.CategoryID = p.CategoryID
            GROUP BY c.CategoryID
        ";
        
        $data = $db->select($query);
        if ($data) {
            $categories = array();
            while ($row = $data->fetch_assoc()) {
                $categories[] = $row;
            }
            $response['type'] = 'categories';
            $response['data'] = $categories;
        }
    }
    
    return $response;
}

// Trích xuất các từ khóa tìm kiếm từ câu hỏi
function extractSearchTerms($question) {
    $question = mb_strtolower($question, 'UTF-8');
    $stopwords = ['trái', 'cây', 'loại', 'về', 'thông tin', 'cho', 'biết', 'tôi', 'muốn', 'mua', 'giá', 'bao nhiêu'];
    
    // Danh sách các loại trái cây cụ thể để tìm kiếm
    $fruitTypes = [
        'nho', 'cam', 'táo', 'bưởi', 'xoài', 'chuối', 'dứa', 'thơm', 
        'dưa hấu', 'ổi', 'mít', 'vải', 'nhãn', 'chôm chôm', 'thanh long', 
        'cherry', 'dâu tây', 'bơ', 'kiwi', 'mãng cầu', 'na', 'đào', 'lê', 
        'chanh', 'quýt', 'sapoche', 'hồng', 'măng cụt'
    ];
    
    $terms = [];
    foreach ($fruitTypes as $fruit) {
        if (mb_stripos($question, $fruit) !== false) {
            $terms[] = $fruit;
        }
    }
    
    // Tìm kiếm các thuộc tính khác
    $attributes = [
        'hữu cơ' => 'organic',
        'nhập khẩu' => 'import',
        'nội địa' => 'domestic',
        'úc' => 'australia',
        'mỹ' => 'usa',
        'nhật' => 'japan',
        'hàn quốc' => 'korea',
        'việt nam' => 'vietnam'
    ];
    
    foreach ($attributes as $vn => $en) {
        if (mb_stripos($question, $vn) !== false) {
            $terms[] = $vn;
        }
    }
    
    return $terms;
}

function callGeminiAPI($question, $image, $dbData, $apiKey) {
    $url = 'https://generativelanguage.googleapis.com/v1/models/gemini-2.0-flash:generateContent';
    
    $parts = [];
    
    // Tạo prompt hệ thống phù hợp hơn
    $systemPrompt = "Bạn là nhân viên tư vấn của FreshFruits - cửa hàng trái cây nhiệt đới. ";
    
    // Thêm dữ liệu sản phẩm từ database vào prompt với định dạng rõ ràng hơn
    if (!empty($dbData)) {
        if ($dbData['type'] === 'products') {
            $systemPrompt .= "Dữ liệu sản phẩm hiện có trong cửa hàng:\n\n";
            
            foreach ($dbData['data'] as $product) {
                $systemPrompt .= "---\n";
                $systemPrompt .= "Tên sản phẩm: " . $product['ProductName'] . "\n";
                $systemPrompt .= "Danh mục: " . $product['CategoryName'] . "\n";
                $systemPrompt .= "Giá: " . number_format($product['Price'], 0, ',', '.') . " VND/" . $product['Unit'] . "\n";
                $systemPrompt .= "Xuất xứ: " . $product['Origin'] . "\n";
                
                if (!empty($product['HarvestDate'])) {
                    $systemPrompt .= "Ngày thu hoạch: " . $product['HarvestDate'] . "\n";
                }
                
                if (!empty($product['ExpiryDate'])) {
                    $systemPrompt .= "Ngày hết hạn: " . $product['ExpiryDate'] . "\n";
                }
                
                if (!empty($product['StorageConditions'])) {
                    $systemPrompt .= "Điều kiện bảo quản: " . $product['StorageConditions'] . "\n";
                }
                
                if (!empty($product['Description'])) {
                    $systemPrompt .= "Mô tả: " . $product['Description'] . "\n";
                }
                
                if (!empty($product['Nutrition'])) {
                    $systemPrompt .= "Thông tin dinh dưỡng: " . $product['Nutrition'] . "\n";
                }
                
                if (!empty($product['Certification'])) {
                    $systemPrompt .= "Chứng nhận: " . $product['Certification'] . "\n";
                }
                
                if (!empty($product['Seasonality'])) {
                    $systemPrompt .= "Mùa vụ: " . $product['Seasonality'] . "\n";
                }
                
                $systemPrompt .= "Số lượng tồn kho: " . $product['StockQuantity'] . "\n";
                $systemPrompt .= "---\n\n";
            }
            
            $systemPrompt .= "LƯU Ý QUAN TRỌNG: Nếu trong câu hỏi hoặc hình ảnh có nhắc đến BẤT KỲ loại trái cây nào, HÃY KIỂM TRA CẨN THẬN DANH SÁCH TRÊN. Nếu có trong danh sách, chỉ cung cấp thông tin từ danh sách, KHÔNG BỊA ĐẶT.\n\n";
        } else if ($dbData['type'] === 'categories') {
            $systemPrompt .= "Danh mục trái cây hiện có tại cửa hàng:\n\n";
            
            foreach ($dbData['data'] as $category) {
                $systemPrompt .= "---\n";
                $systemPrompt .= "Tên danh mục: " . $category['CategoryName'] . "\n";
                if (!empty($category['Description'])) {
                    $systemPrompt .= "Mô tả: " . $category['Description'] . "\n";
                }
                $systemPrompt .= "Số lượng sản phẩm: " . $category['ProductCount'] . "\n";
                $systemPrompt .= "---\n\n";
            }
        }
    }
    
    $systemPrompt .= "Hãy trả lời thật NGẮN GỌN và DỄ HIỂU. Luôn trả lời dựa vào database cửa hàng. KHÔNG ĐƯỢC BỊA ĐẶT THÔNG TIN.  
    Yêu cầu:
    1. Trả lời thân thiện, dùng emoji 🍎🍇🍊 khi phù hợp
    2. Nếu có thông tin về sản phẩm trong database, ƯU TIÊN ĐỀ CẬP CHÍNH XÁC đến thông tin giá cả, xuất xứ, và mùa vụ
    3. Luôn đề cập đến độ tươi ngon và nguồn gốc sản phẩm nếu có thông tin
    4. Nếu khách hỏi về sản phẩm không có trong database, thành thật nói 'Hiện tại cửa hàng không có sản phẩm này' và gợi ý để lại SĐT để được tư vấn
    5. Nếu có hình ảnh, hãy phân tích và SO SÁNH KỸ với dữ liệu cửa hàng
    6. Nếu khách hỏi về cách bảo quản hoặc giá trị dinh dưỡng, ưu tiên sử dụng thông tin từ trường StorageConditions và Nutrition";
    
    // Thêm hướng dẫn xử lý hình ảnh cụ thể nếu có tải lên ảnh
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $systemPrompt .= "\n\nHình ảnh đã được tải lên. Hãy thực hiện các bước sau:
        1. Nhận dạng loại trái cây trong hình
        2. So sánh với danh sách sản phẩm trong database (tên sản phẩm, màu sắc, hình dáng)
        3. Nếu trùng khớp, cung cấp thông tin chi tiết từ database (tên, giá, xuất xứ)
        4. Nếu không trùng khớp chính xác, hãy tìm sản phẩm tương tự nhất trong database và gợi ý
        5. Nếu hoàn toàn không có trong database, hãy trung thực trả lời 'Hiện tại cửa hàng không có loại trái cây này'";
    }
    
    $parts[] = ['text' => $systemPrompt . "\n\nCâu hỏi: " . $question];
    
    // Add image if exists
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $imageData = base64_encode(file_get_contents($image['tmp_name']));
        $mimeType = mime_content_type($image['tmp_name']);
        
        $parts[] = [
            'inlineData' => [
                'mimeType' => $mimeType,
                'data' => $imageData
            ]
        ];
    }
    
    // Cải thiện cấu hình tạo văn bản cho câu trả lời chính xác hơn
    $postData = [
        'contents' => [
            [
                'parts' => $parts
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.2, // Giảm temperature để có câu trả lời ít sáng tạo hơn, chính xác hơn
            'maxOutputTokens' => 4096,
            'topP' => 0.8,
            'topK' => 40
        ]
    ];
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url . '?key=' . $apiKey,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 30
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        $responseData = json_decode($response, true);
        $errorMessage = isset($responseData['error']['message']) 
            ? $responseData['error']['message'] 
            : 'Đã xảy ra lỗi không xác định';
        return "Lỗi ({$httpCode}): {$errorMessage}";
    }
    
    $responseData = json_decode($response, true);
    return isset($responseData['candidates'][0]['content']['parts'][0]['text'])
        ? $responseData['candidates'][0]['content']['parts'][0]['text']
        : 'Lỗi: Không thể xử lý phản hồi';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = isset($_POST['question']) ? trim($_POST['question']) : '';
    $image = isset($_FILES['image']) ? $_FILES['image'] : null;
    
    if ($question || $image) {
        // Xử lý khi có hình ảnh hoặc câu hỏi
        $dbData = [];
        
        if ($image && $image['error'] === UPLOAD_ERR_OK) {
            // Nếu có hình ảnh, lấy tất cả dữ liệu sản phẩm chi tiết
            $products = getProductsWithCategories();
            if (!empty($products)) {
                $dbData['type'] = 'products';
                $dbData['data'] = $products;
            }
        } else if (!empty($question)) {
            // Nếu chỉ có câu hỏi, thực hiện truy vấn thông minh
            $dbData = queryDatabase($question);
        }
        
        // Gọi Gemini API với câu hỏi và dữ liệu cơ sở dữ liệu
        $response = callGeminiAPI($question, $image, $dbData, $API_KEY);
        echo $response;
        exit;
    }
}


?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tư vấn Trái Cây Thông Minh</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #ff6b6b;
            --secondary-color: #4ecdc4;
            --accent-color: #45b649;
            --text-color: #2d3436;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: var(--text-color);
        }

        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .header {
            text-align: center;
            padding: 2rem 0;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .header h1 {
            color: white;
            margin: 0;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .header p {
            color: white;
            opacity: 0.9;
            margin-top: 0.5rem;
        }

        .content-box {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-color);
            font-weight: 600;
        }

        textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
            resize: vertical;
            min-height: 100px;
        }

        textarea:focus {
            outline: none;
            border-color: var(--secondary-color);
        }

        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
            padding: 1rem;
            background: var(--light-bg);
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-upload:hover {
            background: #e9ecef;
        }

        .file-upload input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, var(--accent-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        #imagePreview {
            max-width: 100%;
            border-radius: 10px;
            margin-top: 1rem;
            display: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        #answer {
            background: var(--light-bg);
            padding: 1.5rem;
            border-radius: 10px;
            min-height: 100px;
            margin-top: 1.5rem;
            white-space: pre-wrap;
            border-left: 4px solid var(--accent-color);
        }

        .fruit-decoration {
            position: absolute;
            width: 40px;
            height: 40px;
            opacity: 0.1;
            pointer-events: none;
        }

        .loading {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            color: var(--primary-color);
        }

        .loading::after {
            content: "...";
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { content: "."; }
            33% { content: ".."; }
            66% { content: "..."; }
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .feature-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .feature-card i {
            font-size: 2rem;
            color: var(--accent-color);
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }

            .header h1 {
                font-size: 2rem;
            }
        }

        

        
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-apple-alt"></i> Tư vấn Trái Cây Thông Minh</h1>
            <p>Hỏi đáp về trái cây với trí tuệ nhân tạo Gemini</p>
        </div>

        <div class="features">
            <div class="feature-card">
                <i class="fas fa-camera"></i>
                <h3>Nhận diện hình ảnh</h3>
                <p>Tải lên hình ảnh trái cây để được tư vấn chi tiết</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-question-circle"></i>
                <h3>Hỏi đáp thông minh</h3>
                <p>Đặt câu hỏi về bất kỳ loại trái cây nào</p>
            </div>
            <div class="feature-card">
                <a href="index.php" style="text-decoration: none; color: var(--text-color);">
                    <i class="fas fa-home"></i>
                        <h3>Quay về trang chủ</h3>
                        <p>Trở lại trang chính để tiếp tục khám phá</p>
                </a>
            </div>
        </div>

        <div class="content-box">
            <form id="questionForm" enctype="multipart/form-data">
                <div class="input-group">
                    <label for="questionInput">Câu hỏi của bạn:</label>
                    <textarea id="questionInput" name="question" 
                        placeholder="Ví dụ: Cho tôi biết thông tin về loại trái cây này? Hoặc đây có phải là trái cây tươi không?"></textarea>
                </div>
                
                <div class="input-group">
                    <label>Tải lên hình ảnh:</label>
                    <div class="file-upload">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Kéo thả hoặc click để tải ảnh lên</p>
                        <input type="file" id="imageInput" name="image" 
                            accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImage(this)">
                    </div>
                    <img id="imagePreview" src="#" alt="Preview">
                </div>

                <button type="submit" id="submitButton" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Gửi câu hỏi
                </button>
            </form>

            <div id="answer">Hãy đặt câu hỏi hoặc tải lên hình ảnh để nhận tư vấn...</div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const submitButton = document.getElementById('submitButton');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
                
                if (input.files[0].size > 4 * 1024 * 1024) {
                    alert('File quá lớn. Vui lòng chọn file nhỏ hơn 4MB.');
                    input.value = '';
                    preview.style.display = 'none';
                    return;
                }
            } else {
                preview.style.display = 'none';
            }
        }

        document.getElementById('questionForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitButton = document.getElementById('submitButton');
            const answerElement = document.getElementById('answer');
            const formData = new FormData(e.target);
            
            const question = formData.get('question').trim();
            const image = formData.get('image');
            
            if (!question && !image.size) {
                alert('Vui lòng nhập câu hỏi hoặc tải lên hình ảnh trái cây.');
                return;
            }
            
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
            
            answerElement.innerHTML = '<div class="loading">Đang phân tích câu hỏi của bạn</div>';
            
            try {
                const response = await fetch('', {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const answer = await response.text();
                answerElement.textContent = answer;
            } catch (error) {
                console.error('Lỗi:', error);
                answerElement.innerHTML = `<div class="error">
                    <i class="fas fa-exclamation-circle"></i>
                    Đã xảy ra lỗi khi xử lý yêu cầu của bạn: ${error.message}
                </div>`;
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="fas fa-paper-plane"></i> Gửi câu hỏi';
            }
        });
    </script>


</body>
</html>