
<?php
session_start();
header('Content-Type: application/json');

// Kiểm tra nếu có file được tải lên
if (!isset($_FILES['img_search']) || $_FILES['img_search']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Không có hình ảnh được tải lên']);
    exit;
}

// Cấu hình API Gemini
$apiKey = 'AIzaSyAp7k95HzV8mkULvW_joEbTd7upel1LSUo'; // Thay thế bằng API key của bạn
$apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';

// Chuẩn bị dữ liệu hình ảnh
$imagePath = $_FILES['img_search']['tmp_name'];
$imageData = base64_encode(file_get_contents($imagePath));

// Tạo payload cho API request
$payload = [
    'contents' => [
        [
            'parts' => [
                [
                    'text' => 'Hãy xác định loại trái cây trong hình ảnh này và chỉ trả về tên của loại trái cây đó bằng tiếng Việt. Ví dụ: "Táo", "Cam", "Xoài".'
                ],
                [
                    'inline_data' => [
                        'mime_type' => 'image/jpeg',
                        'data' => $imageData
                    ]
                ]
            ]
        ]
    ],
    'generationConfig' => [
        'temperature' => 0.4,
        'maxOutputTokens' => 100
    ]
];

// Gửi request đến API Gemini
$ch = curl_init($apiUrl . '?key=' . $apiKey);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Xử lý phản hồi từ API
if ($httpCode !== 200) {
    error_log('Gemini API Error: ' . $response);
    echo json_encode(['success' => false, 'message' => 'Lỗi khi gọi API Gemini']);
    exit;
}

$result = json_decode($response, true);

// Trích xuất tên trái cây từ phản hồi
try {
    $fruitName = trim($result['candidates'][0]['content']['parts'][0]['text']);
    
    // Ghi log để theo dõi
    error_log('Gemini nhận diện: ' . $fruitName);
    
    // Trả về kết quả
    echo json_encode([
        'success' => true, 
        'fruit_name' => $fruitName
    ]);
} catch (Exception $e) {
    error_log('Error parsing Gemini response: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Không thể phân tích kết quả từ Gemini']);
}