<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cảm ơn bạn đã đặt hàng!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body {
            background-color: #f0f8ff;
            font-family: 'Arial', sans-serif;
        }
        .thank-you-container {
            max-width: 600px;
            margin: 50px auto;
            text-align: center;
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .thank-you-icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 20px;
        }
        .thank-you-title {
            font-size: 36px;
            color: #333;
            margin-bottom: 20px;
        }
        .thank-you-message {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }
        .btn-custom {
            transition: all 0.3s ease;
            margin: 10px;
            padding: 10px 20px;
            font-size: 18px;
        }
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #f0f;
            animation: fall 5s ease-in infinite;
        }
        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <div class="thank-you-container animate__animated animate__fadeIn">
        <div class="thank-you-icon animate__animated animate__bounceIn animate__delay-1s">
            🎉
        </div>
        <h1 class="thank-you-title animate__animated animate__slideInDown">Cảm ơn bạn đã đặt hàng!</h1>
        <p class="thank-you-message animate__animated animate__fadeIn animate__delay-2s">
            Đơn hàng của bạn đã được xác nhận và đang được xử lý. 
            Chúng tôi sẽ gửi email xác nhận cùng với thông tin chi tiết đơn hàng cho bạn trong thời gian sớm nhất.
        </p>
        <div class="animate__animated animate__fadeIn animate__delay-3s">
            <a href="index.php" class="btn btn-primary btn-custom">Quay về trang chủ</a>
            <a href="khachhang.php?tab=orders#orders" class="btn btn-success btn-custom">Xem đơn hàng</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function createConfetti() {
            const colors = ['#ff0000', '#00ff00', '#0000ff', '#ffff00', '#ff00ff', '#00ffff'];
            for (let i = 0; i < 100; i++) {
                const confetti = document.createElement('div');
                confetti.classList.add('confetti');
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.animationDuration = (Math.random() * 3 + 2) + 's';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                document.body.appendChild(confetti);

                setTimeout(() => {
                    confetti.remove();
                }, 5000);
            }
        }

        window.addEventListener('load', createConfetti);
    </script>
</body>
</html>