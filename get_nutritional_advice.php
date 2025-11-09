<?php
session_start();
include_once 'config.php';
include_once 'database.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập để sử dụng tính năng này']);
    exit();
}

$db = new Database();
$response = ['success' => false, 'message' => 'Thiếu thông tin đơn hàng', 'advice' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId = (int)$_POST['order_id'];
    $userId = $_SESSION['user_id'];
    
    // Kiểm tra đơn hàng thuộc về người dùng
    $orderQuery = "SELECT o.*, 
                  GROUP_CONCAT(p.ProductName SEPARATOR '|||') as ProductNames,
                  GROUP_CONCAT(p.ProductID SEPARATOR '|||') as ProductIDs,
                  GROUP_CONCAT(p.Description SEPARATOR '|||') as ProductDescriptions,
                  GROUP_CONCAT(c.CategoryName SEPARATOR '|||') as CategoryNames
                  FROM Orders o
                  LEFT JOIN OrderDetails od ON o.OrderID = od.OrderID
                  LEFT JOIN Products p ON od.ProductID = p.ProductID
                  LEFT JOIN Categories c ON p.CategoryID = c.CategoryID
                  WHERE o.OrderID = ? AND o.UserID = ?
                  GROUP BY o.OrderID";
    
    $stmt = $db->prepare($orderQuery);
    $stmt->bind_param("ii", $orderId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $order = $result->fetch_assoc();
        $products = explode('|||', $order['ProductNames']);
        $productIDs = explode('|||', $order['ProductIDs']);
        $productDescriptions = explode('|||', $order['ProductDescriptions']);
        $categories = explode('|||', $order['CategoryNames']);
        
        // Gọi hàm lấy lời khuyên dinh dưỡng
        $advice = getNutritionalAdvice($products, $productDescriptions, $categories, $productIDs, $db);
        
        $response = [
            'success' => true,
            'advice' => $advice
        ];
    } else {
        $response['message'] = 'Không tìm thấy đơn hàng';
    }
}

// Hàm lấy lời khuyên dinh dưỡng
function getNutritionalAdvice($products, $descriptions, $categories, $productIDs, $db) {
    // Đảm bảo có sản phẩm để phân tích
    if (empty($products)) {
        return "Không có thông tin sản phẩm để phân tích.";
    }
    
    // Tạo danh sách chi tiết sản phẩm để gửi đến API
    $productDetails = [];
    for($i = 0; $i < count($products); $i++) {
        $productDetails[] = [
            'name' => $products[$i],
            'description' => isset($descriptions[$i]) ? $descriptions[$i] : '',
            'category' => isset($categories[$i]) ? $categories[$i] : ''
        ];
    }
    
    // Phân tích danh mục sản phẩm để tìm xu hướng
    $categoryCount = array_count_values($categories);
    $primaryCategory = !empty($categoryCount) ? array_search(max($categoryCount), $categoryCount) : '';
    
    // API key cho Gemini
    $API_KEY = 'AIzaSyAp7k95HzV8mkULvW_joEbTd7upel1LSUo';
    
    // Xây dựng prompt chi tiết cho Gemini API
    $prompt = "Hãy phân tích giá trị dinh dưỡng cho đơn hàng có các loại trái cây sau dựa trên danh mục và mô tả chi tiết:\n\n";
    
    foreach($productDetails as $product) {
        $prompt .= "- " . $product['name'] . " (Danh mục: " . $product['category'] . ")\n";
        // Thêm vài từ khóa từ mô tả nếu có
        if(!empty($product['description'])) {
            // Trích xuất 10-15 từ đầu tiên
            $shortDesc = implode(' ', array_slice(explode(' ', $product['description']), 0, 15));
            $prompt .= "  Mô tả: " . $shortDesc . "...\n";
        }
    }
    
    $prompt .= "\nDựa trên thông tin trên, hãy:
1. Xác định 3-4 chất dinh dưỡng chính có trong đơn hàng này (vitamin, khoáng chất, chất xơ...).
2. Dựa vào loại trái cây và danh mục (" . $primaryCategory . "), phân tích và xác định một loại dưỡng chất quan trọng còn thiếu mà khách hàng nên bổ sung.
3. Lý giải tại sao khách hàng cần bổ sung dưỡng chất này, và tác dụng của nó.

Trả lời ngắn gọn như ví dụ sau:
\"Đơn hàng của bạn giàu vitamin C, chất xơ và kali. Tuy nhiên, còn thiếu: vitamin E là chất chống oxy hóa quan trọng giúp bảo vệ tế bào khỏi tác hại của gốc tự do, hỗ trợ hệ miễn dịch và làm đẹp da.\"

Phần còn thiếu phải phù hợp với bối cảnh các trái cây đã mua, không được trả lời giống nhau cho mọi đơn hàng.";
    
    // Chuẩn bị dữ liệu cho API request
    $postData = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.7, // Tăng temperature để đa dạng hóa phản hồi
            'maxOutputTokens' => 250,
            'topP' => 0.9,
            'topK' => 40
        ]
    ];
    
    // Gọi Gemini API
    $url = 'https://generativelanguage.googleapis.com/v1/models/gemini-2.0-flash:generateContent?key=' . $API_KEY;
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 15
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Xử lý phản hồi từ API
    if ($httpCode === 200) {
        $responseData = json_decode($response, true);
        if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
            $nutritionalAdvice = $responseData['candidates'][0]['content']['parts'][0]['text'];
            
            // Xác định chất dinh dưỡng còn thiếu từ phản hồi
            preg_match('/còn thiếu:?\s*(.*?)(\.|$)/is', $nutritionalAdvice, $matches);
            $missingNutrient = isset($matches[1]) ? trim($matches[1]) : '';
            
            // Tìm từ khóa dinh dưỡng để tìm kiếm sản phẩm phù hợp
            $foundKeyword = '';
            $keywords = ['vitamin A', 'vitamin B', 'vitamin C', 'vitamin D', 'vitamin E', 'kali', 'canxi', 'sắt', 'kẽm', 'magie', 'omega', 'protein', 'chất xơ', 'chất chống oxy hóa', 'axit folic'];
            
            foreach ($keywords as $keyword) {
                if (stripos($missingNutrient, $keyword) !== false) {
                    $foundKeyword = $keyword;
                    break;
                }
            }
            
            // Nếu không tìm thấy từ khóa cụ thể, tìm kiếm theo danh mục
            if (empty($foundKeyword)) {
                // Xác định danh mục đối lập với danh mục chính
                $oppositeCategories = [];
                if (!empty($primaryCategory)) {
                    if (stripos($primaryCategory, 'trái cây') !== false) {
                        $oppositeCategories[] = 'hạt';
                        $oppositeCategories[] = 'ngũ cốc';
                    } else if (stripos($primaryCategory, 'hạt') !== false) {
                        $oppositeCategories[] = 'trái cây';
                        $oppositeCategories[] = 'rau';
                    }
                }
                
                // Truy vấn sản phẩm từ danh mục đối lập
                if (!empty($oppositeCategories)) {
                    $categoryConditions = [];
                    foreach ($oppositeCategories as $cat) {
                        $categoryConditions[] = "c.CategoryName LIKE '%" . $db->escapeString($cat) . "%'";
                    }
                    
                    $recommendationQuery = "SELECT p.ProductName, p.ProductID FROM Products p
                                          JOIN Categories c ON p.CategoryID = c.CategoryID
                                          WHERE (" . implode(' OR ', $categoryConditions) . ")
                                          AND p.ProductID NOT IN (" . implode(',', array_map('intval', $productIDs)) . ")
                                          ORDER BY RAND() LIMIT 2";
                } else {
                    // Fallback to basic search if no opposite category found
                    $recommendationQuery = "SELECT ProductName, ProductID FROM Products 
                                          WHERE ProductID NOT IN (" . implode(',', array_map('intval', $productIDs)) . ")
                                          ORDER BY RAND() LIMIT 2";
                }
            } else {
                // Tìm kiếm sản phẩm dựa trên từ khóa dinh dưỡng
                $recommendationQuery = "SELECT ProductName, ProductID FROM Products 
                                      WHERE (Description LIKE '%" . $db->escapeString($foundKeyword) . "%' 
                                      OR ProductName LIKE '%" . $db->escapeString($foundKeyword) . "%')
                                      AND ProductID NOT IN (" . implode(',', array_map('intval', $productIDs)) . ")
                                      LIMIT 2";
            }
            
            // Thực hiện truy vấn
            $recommendationResult = $db->select($recommendationQuery);
            $recommendations = [];
            
            if ($recommendationResult && $recommendationResult->num_rows > 0) {
                while ($row = $recommendationResult->fetch_assoc()) {
                    $recommendations[] = "<a href='chitiet.php?id={$row['ProductID']}' class='text-decoration-none'>{$row['ProductName']}</a>";
                }
                
                if (!empty($recommendations)) {
                    $nutritionalAdvice .= "<br><br><strong>Gợi ý:</strong> Bạn có thể bổ sung thêm " . implode(" hoặc ", $recommendations);
                }
            }
            
            return $nutritionalAdvice;
        }
    }
    
    // Trả về thông báo mặc định nếu có lỗi, kèm theo thông tin về sản phẩm
    $defaultAdvice = "Đơn hàng của bạn ";
    
    if (!empty($products)) {
        if (count($products) == 1) {
            $defaultAdvice .= "với " . $products[0];
        } else {
            $defaultAdvice .= "bao gồm " . implode(", ", array_slice($products, 0, -1)) . " và " . end($products);
        }
        
        $defaultAdvice .= " cung cấp nhiều vitamin và chất xơ. Tuy nhiên, để cân bằng dinh dưỡng, bạn nên bổ sung thêm ";
        
        // Gợi ý dựa trên danh mục
        if (!empty($primaryCategory)) {
            if (stripos($primaryCategory, 'trái cây') !== false) {
                $defaultAdvice .= "các thực phẩm giàu protein và omega-3.";
            } else if (stripos($primaryCategory, 'hạt') !== false) {
                $defaultAdvice .= "các loại trái cây chứa vitamin C.";
            } else {
                $defaultAdvice .= "các thực phẩm giàu chất chống oxy hóa.";
            }
        } else {
            $defaultAdvice .= "các thực phẩm giàu chất chống oxy hóa.";
        }
    } else {
        $defaultAdvice .= "không có chi tiết sản phẩm.";
    }
    
    return $defaultAdvice;
}

// Trả về kết quả dưới dạng JSON
header('Content-Type: application/json');
echo json_encode($response); 