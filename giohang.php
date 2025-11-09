<?php
session_start();
include_once 'config.php';
include_once 'database.php';

// Existing cart logic remains the same
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include_once 'header.php';

$db = new Database();



$productsQuery = "SELECT ProductID, ProductName, Unit FROM Products";
$productsResult = $db->select($productsQuery);
$products = [];
while ($row = $productsResult->fetch_assoc()) {
    $productName = strtolower($row['ProductName']); // Tên đầy đủ, chữ thường
    $products[$productName] = [
        'id' => $row['ProductID'],
        'unit' => $row['Unit'] ?? 'kg',
        'fullName' => $row['ProductName'] // Lưu tên gốc để hiển thị
    ];
}
echo "<script>const products = " . json_encode($products) . ";</script>";



if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Existing remove and update logic remains the same
if (isset($_POST['remove_item'])) {
    $productId = $_POST['remove_item'];
    unset($_SESSION['cart'][$productId]);
}

$updateMessage = '';
if (isset($_POST['update_quantity'])) {
    foreach ($_POST['quantity'] as $productId => $quantity) {
        $productQuery = "SELECT ProductName, StockQuantity FROM Products WHERE ProductID = $productId";
        $product = $db->select($productQuery)->fetch_assoc();
        
        if ($quantity <= 0) {
            $quantity = 1;
            $updateMessage .= "Số lượng trái cây '{$product['ProductName']}' đã được điều chỉnh về 1.<br>";
        }
        if ($quantity > $product['StockQuantity']) {
            $quantity = $product['StockQuantity'];
            $updateMessage .= "Số lượng trái cây '{$product['ProductName']}' vượt quá số lượng tồn kho. Đã tự động điều chỉnh về số lượng tối đa ({$quantity}).<br>";
        }
        
        $_SESSION['cart'][$productId] = $quantity;
    }
}

// Fetch cart items
$cartItems = array();
$total = 0;
$exceedsStock = false;
foreach ($_SESSION['cart'] as $productId => $quantity) {
    $productQuery = "SELECT * FROM Products WHERE ProductID = $productId";
    $product = $db->select($productQuery)->fetch_assoc();
    
    if ($quantity > $product['StockQuantity']) {
        $quantity = $product['StockQuantity'];
        $_SESSION['cart'][$productId] = $quantity;
        $updateMessage .= "Số lượng trái cây '{$product['ProductName']}' đã được tự động điều chỉnh về số lượng tồn kho tối đa ({$quantity}).<br>";
    }
    
    $product['Quantity'] = $quantity;
    $product['Subtotal'] = $product['Price'] * $quantity;
    $cartItems[] = $product;
    $total += $product['Subtotal'];
}

$canCheckout = !empty($cartItems);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng Trái Cây</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .cart-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 30px;
        }
        .cart-header {
            color: #2ecc71;
            margin-bottom: 25px;
        }
        .product-image {
            border-radius: 10px;
            object-fit: cover;
        }
        .cart-table {
            vertical-align: middle;
        }
        .cart-table td {
            vertical-align: middle;
            padding: 15px;
        }
        .btn-update {
            background-color: #3498db;
            color: white;
        }
        .btn-checkout {
            background-color: #2ecc71;
            color: white;
        }
        .btn-update:hover, .btn-checkout:hover {
            opacity: 0.9;
        }
        .quantity-input {
            max-width: 100px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="cart-container">
            <h1 class="cart-header text-center"><i class="fas fa-shopping-basket me-2"></i>Giỏ Hàng Trái Cây</h1>

            <?php if (!empty($updateMessage)): ?>
                <div class="alert alert-warning" role="alert">
                    <?php echo $updateMessage; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($cartItems)): ?>
                <div class="alert alert-info text-center" role="alert">
                    Giỏ hàng của bạn đang trống. 
                    <a href="sanpham.php" class="btn btn-success mt-2">
                        <i class="fas fa-fruit me-1"></i>Tiếp tục mua sắm
                    </a>
                </div>
            <?php else: ?>
                <!-- <form action="" method="post">
                    <div class="table-responsive">
                        <table class="table cart-table">
                            <thead>
                                <tr>
                                    <th>Trái Cây</th>
                                    <th>Đơn Giá</th>
                                    <th>Số Lượng</th>
                                    <th>Tổng Tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo $item['ImagePath']; ?>" 
                                                 alt="<?php echo $item['ProductName']; ?>" 
                                                 width="80" 
                                                 class="product-image me-3">
                                            <?php echo $item['ProductName']; ?>
                                        </td>
                                        <td><?php echo number_format($item['Price'], 0, ',', '.'); ?>đ</td>
                                        <td>
                                            <input type="number" 
                                                   name="quantity[<?php echo $item['ProductID']; ?>]" 
                                                   value="<?php echo $item['Quantity']; ?>" 
                                                   min="1" 
                                                   max="<?php echo $item['StockQuantity']; ?>" 
                                                   class="form-control quantity-input">
                                            <small class="text-muted">Tồn kho: <?php echo $item['StockQuantity']; ?></small>
                                        </td>
                                        <td><?php echo number_format($item['Subtotal'], 0, ',', '.'); ?>đ</td>
                                        <td>
                                            <button type="submit" 
                                                    name="remove_item" 
                                                    value="<?php echo $item['ProductID']; ?>" 
                                                    class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tổng Thanh Toán:</strong></td>
                                    <td><strong><?php echo number_format($total, 0, ',', '.'); ?>đ</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="sanpham.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Tiếp Tục Mua Sắm
                        </a>
                        <div>
                            <button type="submit" name="update_quantity" class="btn btn-update me-2">
                                <i class="fas fa-sync me-1"></i>Cập Nhật Giỏ Hàng
                            </button>
                            <a href="thanhtoan.php" class="btn btn-checkout">
                                <i class="fas fa-credit-card me-1"></i>Thanh Toán Ngay
                            </a>
                        </div>
                    </div>
                </form> -->
                <form action="" method="post">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Tổng</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo $item['ImagePath']; ?>" alt="<?php echo $item['ProductName']; ?>" width="50" class="me-3">
                                        <?php echo $item['ProductName']; ?>
                                    </td>
                                    <td><?php echo number_format($item['Price'], 0, ',', '.'); ?>đ</td>
                                    <td>
                                        <input type="number" name="quantity[<?php echo $item['ProductID']; ?>]" 
                                               value="<?php echo $item['Quantity']; ?>" 
                                               min="1" 
                                               max="<?php echo $item['StockQuantity']; ?>" 
                                               class="form-control" 
                                               style="width: 80px;">
                                        <small class="text-muted">Tồn kho: <?php echo $item['StockQuantity']; ?></small>
                                    </td>
                                    <td><?php echo number_format($item['Subtotal'], 0, ',', '.'); ?>đ</td>
                                    <td>
                                        <button type="submit" name="remove_item" value="<?php echo $item['ProductID']; ?>" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                                <td><strong><?php echo number_format($total, 0, ',', '.'); ?>đ</strong></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="d-flex justify-content-between mt-4">
                        <div>
                            <a href="sanpham.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Tiếp Tục Mua Sắm
                            </a>
                        </div>
                        <div class="voice-order-section">
                            <button id="startVoiceBtn" class="btn btn-primary">
                                <i class="fas fa-microphone"></i> Đặt hàng bằng giọng nói
                            </button>
                            <p id="voiceResult" class="mt-2 text-muted">Kết quả: <span>Chưa nhận diện</span></p>
                        </div>
                        <div>
                            <button type="submit" name="update_quantity" class="btn btn-update me-2">
                                <i class="fas fa-sync me-1"></i>Cập Nhật Giỏ Hàng
                            </button>
                            <a href="thanhtoan.php" class="btn btn-checkout">
                                <i class="fas fa-credit-card me-1"></i>Thanh Toán Ngay
                            </a>
                        </div>

                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('input[type="number"]').forEach(function(input) {
            input.addEventListener('change', function() {
                var max = parseInt(this.getAttribute('max'));
                var min = parseInt(this.getAttribute('min'));
                var value = parseInt(this.value);
                
                if (value > max) {
                    this.value = max;
                    alert('Số lượng đã được tự động điều chỉnh về số lượng tồn kho tối đa (' + max + ').');
                }
                if (value < min) {
                    this.value = min;
                    alert('Số lượng tối thiểu là 1.');
                }
            });
        });
    </script>

    <script>
        const startVoiceBtn = document.getElementById('startVoiceBtn');
        const voiceResult = document.getElementById('voiceResult').querySelector('span');

        // Kiểm tra trình duyệt hỗ trợ Web Speech API
        if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            const recognition = new SpeechRecognition();

            recognition.lang = 'vi-VN'; // Ngôn ngữ tiếng Việt
            recognition.interimResults = false; // Chỉ lấy kết quả cuối cùng
            recognition.maxAlternatives = 1;

            startVoiceBtn.addEventListener('click', () => {
                recognition.start();
                startVoiceBtn.disabled = true;
                startVoiceBtn.textContent = 'Đang nghe...';
                voiceResult.textContent = 'Đang nhận diện...';
            });

            recognition.onresult = (event) => {
                const transcript = event.results[0][0].transcript.toLowerCase();
                voiceResult.textContent = transcript;
                processVoiceCommand(transcript); // Xử lý câu lệnh
            };

            recognition.onend = () => {
                startVoiceBtn.disabled = false;
                startVoiceBtn.textContent = 'Đặt hàng bằng giọng nói';
            };

            recognition.onerror = (event) => {
                voiceResult.textContent = 'Lỗi: ' + event.error;
                startVoiceBtn.disabled = false;
                startVoiceBtn.textContent = 'Đặt hàng bằng giọng nói';
            };
        } else {
            startVoiceBtn.disabled = true;
            voiceResult.textContent = 'Trình duyệt không hỗ trợ giọng nói';
        }

        // Hàm xử lý câu lệnh (sẽ định nghĩa ở bước sau)
        function processVoiceCommand(command) {
            // Mẫu câu lệnh: "Thêm [số lượng] [đơn vị] [tên sản phẩm] vào giỏ hàng"
            const regex = /thêm\s+(\d+)\s*(kg|ký|g|gram)?\s+(.+)\s+vào giỏ hàng/i;
            const match = command.match(regex);

            if (match) {
                const quantity = parseInt(match[1]); // Số lượng
                const inputUnit = match[2] ? match[2].toLowerCase() : 'kg'; // Đơn vị từ giọng nói
                let productName = match[3].trim().toLowerCase(); // Tên sản phẩm

                // Tìm tất cả sản phẩm khớp
                let matchedProducts = [];
                for (const name in products) {
                    if (name.includes(productName)) { // Kiểm tra tên đầy đủ chứa từ khóa
                        matchedProducts.push({
                            id: products[name].id,
                            unit: products[name].unit,
                            fullName: products[name].fullName
                        });
                    }
                }

                if (matchedProducts.length === 0) {
                    voiceResult.textContent = `Không tìm thấy sản phẩm: ${productName}`;
                } else if (matchedProducts.length === 1) {
                    // Chỉ có 1 sản phẩm khớp
                    const product = matchedProducts[0];
                    const normalizedUnit = inputUnit === 'ký' ? 'kg' : inputUnit === 'gram' ? 'g' : inputUnit;
                    if (normalizedUnit !== product.unit) {
                        voiceResult.textContent = `Sản phẩm ${product.fullName} chỉ bán theo ${product.unit}, không phải ${normalizedUnit}`;
                        return;
                    }

                    // Gửi yêu cầu thêm sản phẩm
                    fetch('add_to_cart.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `product_id=${product.id}&quantity=${quantity}`
                    })
                    .then(response => response.text())
                    .then(data => {
                        voiceResult.textContent = `Đã thêm ${quantity}${product.unit} ${product.fullName} vào giỏ hàng`;
                        location.reload();
                    })
                    .catch(error => {
                        voiceResult.textContent = 'Lỗi khi thêm sản phẩm: ' + error;
                    });
                } else {
                    // Nhiều sản phẩm khớp → Hiển thị danh sách để xác nhận
                    let optionsHtml = 'Có nhiều sản phẩm khớp. Vui lòng chọn:<br><ul>';
                    matchedProducts.forEach((product, index) => {
                        optionsHtml += `<li><button onclick="confirmProduct(${product.id}, ${quantity}, '${product.unit}')">${product.fullName} (${product.unit})</button></li>`;
                    });
                    optionsHtml += '</ul>';
                    voiceResult.innerHTML = optionsHtml;
                }
            } else {
                voiceResult.textContent = 'Câu lệnh không hợp lệ. Ví dụ: "Thêm 2kg (kilogram) chuối vào giỏ hàng"';
            }
        }

        // Hàm xác nhận sản phẩm khi có nhiều lựa chọn
        function confirmProduct(productId, quantity, unit) {
            fetch('add_to_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}&quantity=${quantity}`
            })
            .then(response => response.text())
            .then(data => {
                voiceResult.textContent = `Đã thêm ${quantity}${unit} vào giỏ hàng`;
                location.reload();
            })
            .catch(error => {
                voiceResult.textContent = 'Lỗi khi thêm sản phẩm: ' + error;
            });
        }
    </script>

</body>
</html>