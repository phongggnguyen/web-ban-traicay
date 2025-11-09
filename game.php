<?php
// game.php
session_start();
if (!isset($_SESSION['has_played_game'])) {
    $_SESSION['has_played_game'] = false;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory Game</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .game-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 1rem;
        }
        .game-board {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 1fr);
            gap: 10px;
            margin: 20px 0;
        }
        .card {
            aspect-ratio: 1.5; /* Điều chỉnh tỷ lệ thẻ để phù hợp với layout 4x2 */
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .card.flipped {
            background: #007bff;
            color: white;
            transform: rotateY(180deg);
        }
        .info-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 1.2rem;
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h2 class="text-center mb-3">Memory Game</h2>
        <p class="text-center">Ghép đúng các cặp thẻ để nhận giảm giá 10%!</p>
        
        <div class="info-bar">
            <div>Lượt: <span id="moves">0</span></div>
            <div>Thời gian: <span id="timer">30</span>s</div>
        </div>
        
        <div class="game-board" id="gameBoard"></div>
        
        <div id="result" class="text-center mt-3"></div>
    </div>

    <script>
        // Giảm số lượng emoji xuống 4 cặp
        const emojis = ['🎨', '📚', '✏️', '📐'];
        let cards = [...emojis, ...emojis];
        let flippedCards = [];
        let matchedPairs = 0;
        let moves = 0;
        let timeLeft = 30;
        let timer;
        let gameEnded = false;

        // Shuffle cards
        cards.sort(() => Math.random() - 0.5);

        // Create game board
        const gameBoard = document.getElementById('gameBoard');
        cards.forEach((emoji, index) => {
            const card = document.createElement('div');
            card.className = 'card';
            card.dataset.index = index;
            card.dataset.emoji = emoji;
            card.textContent = '?';
            card.addEventListener('click', handleCardClick);
            gameBoard.appendChild(card);
        });

        function handleCardClick(e) {
            if (gameEnded || flippedCards.length >= 2) return;
            
            const card = e.target;
            if (card.classList.contains('flipped')) return;

            // Flip card
            card.classList.add('flipped');
            card.textContent = card.dataset.emoji;
            flippedCards.push(card);

            if (flippedCards.length === 2) {
                moves++;
                document.getElementById('moves').textContent = moves;

                if (flippedCards[0].dataset.emoji === flippedCards[1].dataset.emoji) {
                    matchedPairs++;
                    flippedCards = [];

                    if (matchedPairs === emojis.length) {
                        endGame(true);
                    }
                } else {
                    setTimeout(() => {
                        flippedCards.forEach(card => {
                            card.classList.remove('flipped');
                            card.textContent = '?';
                        });
                        flippedCards = [];
                    }, 1000);
                }
            }
        }

        function startTimer() {
            timer = setInterval(() => {
                timeLeft--;
                document.getElementById('timer').textContent = timeLeft;
                if (timeLeft <= 0) {
                    endGame(false);
                }
            }, 1000);
        }

        function endGame(won) {
            gameEnded = true;
            clearInterval(timer);
            const resultDiv = document.getElementById('result');
            
            if (won) {
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <h4>🎉 Chúc mừng!</h4>
                        <p>Bạn đã thắng và nhận được giảm giá 10%!</p>
                        <button onclick="returnToCheckout(true)" class="btn btn-primary mt-2">
                            Quay lại trang thanh toán
                        </button>
                    </div>
                `;
            } else {
                resultDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <h4>😢 Rất tiếc!</h4>
                        <p>Bạn không thắng. Hãy thử lại lần sau nhé!</p>
                        <button onclick="returnToCheckout(false)" class="btn btn-primary mt-2">
                            Quay lại trang thanh toán
                        </button>
                    </div>
                `;
            }
        }

        function returnToCheckout(won) {
            window.location.href = `thanhtoan.php?game_result=${won ? 'win' : 'lose'}`;
        }

        // Start the game
        startTimer();
    </script>
</body>
</html>