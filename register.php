<?php
session_start();
include_once 'config.php';
include_once 'database.php';

$db = new Database();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $db->link->real_escape_string($_POST['username']);
    $email = $db->link->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $fullName = $db->link->real_escape_string($_POST['fullname']);
    $address = $db->link->real_escape_string($_POST['address']);
    $phoneNumber = $db->link->real_escape_string($_POST['phone']);
    $role = 'Customer';
    $status = 'Active';
    
    // Validate input
    if (empty($username) || empty($email) || empty($_POST['password']) || empty($fullName)) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ.";
    } else if (strlen($_POST['password']) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự.";
    } else {
        // Check if username or email already exists
        $checkQuery = "SELECT * FROM users WHERE Username = ? OR Email = ?";
        $stmt = $db->link->prepare($checkQuery);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Tên đăng nhập hoặc email đã tồn tại.";
        } else {
            // Insert new user
            $insertQuery = "INSERT INTO users (Username, Email, Password, FullName, Address, PhoneNumber, Role, Status) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->link->prepare($insertQuery);
            $stmt->bind_param("ssssssss", $username, $email, $password, $fullName, $address, $phoneNumber, $role, $status);
            
            if ($stmt->execute()) {
                $success = "Đăng ký thành công! Vui lòng đăng nhập.";
                // Redirect after 2 seconds
                header("refresh:2;url=login.php");
            } else {
                $error = "Có lỗi xảy ra. Vui lòng thử lại sau.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký - Fruit Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes floatText {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .hero-text {
            animation: floatText 3s ease-in-out infinite;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
        }

        .form-appear {
            animation: fadeIn 0.8s ease-out forwards;
            opacity: 0;
        }

        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
        .delay-4 { animation-delay: 0.8s; }
        .delay-5 { animation-delay: 1s; }

        .overlay {
            background: linear-gradient(45deg, rgba(4, 120, 87, 0.8), rgba(6, 95, 70, 0.9));
            animation: gradientBG 15s ease infinite;
            background-size: 200% 200%;
        }

        .input-focus-effect:focus {
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
                /* New styles for address dropdown */
                #address-suggestions {
            position: absolute;
            background: rgba(0, 0, 0, 0.9);
            border: 1px solid #FFD700;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06);
            z-index: 1000;
            max-height: 250px;
            overflow-y: auto;
            width: calc(100% - 2rem); /* Accounting for parent padding */
            margin: 0 1rem;
        }

        #address-suggestions::-webkit-scrollbar {
            width: 8px;
        }

        #address-suggestions::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 0 0 8px 0;
        }

        #address-suggestions::-webkit-scrollbar-thumb {
            background: #FFD700;
            border-radius: 4px;
        }

        .suggestion-item {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
            cursor: pointer;
            color: #FFD700;
            transition: all 0.2s ease;
        }

        .suggestion-item:last-child {
            border-bottom: none;
        }

        .suggestion-item:hover {
            background: rgba(255, 215, 0, 0.1);
        }

        .suggestion-item .main-text {
            color: #FFD700;
            font-weight: 500;
        }

        .suggestion-item .secondary-text {
            color: #A0A0A0;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .highlight {
            background: rgba(255, 215, 0, 0.3);
            padding: 0 2px;
            border-radius: 2px;
        }
    </style>
</head>
<body class="bg-green-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white flex flex-col md:flex-row w-full max-w-4xl mx-auto shadow-xl rounded-xl overflow-hidden">
        <!-- Left Panel -->
        <div class="w-full md:w-1/2 h-[600px] relative">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQGipQAxJ2dhvToNPqHPUskAi1joPCzXM0BGQ&s');"></div>
            <div class="overlay absolute inset-0 flex flex-col justify-center items-center">
                <h1 class="hero-text text-5xl font-bold text-white mb-4">FRUIT SHOP</h1>
                <p class="hero-text text-white text-center text-lg px-4">Đăng ký để nhận những trái cây tươi & hữu cơ</p>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="w-full md:w-1/2 p-8 bg-green-50">
            <?php if ($error): ?>
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
                    <p><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                    <p><?php echo $success; ?></p>
                </div>
            <?php endif; ?>

            <form class="space-y-6" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="form-appear delay-1">
                    <input id="username" name="username" type="text" required 
                           class="input-focus-effect w-full px-4 py-2 border-b-2 border-green-300 bg-transparent text-green-700 placeholder-green-500 focus:outline-none focus:border-green-500 transition-all duration-300"
                           placeholder="Tên đăng nhập *">
                </div>
                
                <div class="form-appear delay-2">
                    <input id="email" name="email" type="email" required 
                           class="input-focus-effect w-full px-4 py-2 border-b-2 border-green-300 bg-transparent text-green-700 placeholder-green-500 focus:outline-none focus:border-green-500 transition-all duration-300"
                           placeholder="Email *">
                </div>

                <div class="form-appear delay-3">
                    <input id="password" name="password" type="password" required 
                           class="input-focus-effect w-full px-4 py-2 border-b-2 border-green-300 bg-transparent text-green-700 placeholder-green-500 focus:outline-none focus:border-green-500 transition-all duration-300"
                           placeholder="Mật khẩu *">
                </div>

                <div class="form-appear delay-5 relative">
                    <input id="address" name="address" type="text" 
                        class="input-focus-effect w-full px-4 py-2 border-b-2 border-green-300 bg-transparent text-green-700 placeholder-green-500 focus:outline-none focus:border-green-500 transition-all duration-300"
                        placeholder="Địa chỉ" autocomplete="off">
                    <div id="address-suggestions" class="hidden"></div>
                </div>

                <div class="form-appear delay-4">
                    <input id="fullname" name="fullname" type="text" required 
                           class="input-focus-effect w-full px-4 py-2 border-b-2 border-green-300 bg-transparent text-green-700 placeholder-green-500 focus:outline-none focus:border-green-500 transition-all duration-300"
                           placeholder="Họ và tên *">
                </div>

                <div class="form-appear delay-4">
                    <input id="phone" name="phone" type="tel" 
                           class="input-focus-effect w-full px-4 py-2 border-b-2 border-green-300 bg-transparent text-green-700 placeholder-green-500 focus:outline-none focus:border-green-500 transition-all duration-300"
                           placeholder="Số điện thoại">
                </div>



                

                <div class="form-appear delay-5">
                    <button type="submit" 
                            class="w-full py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 transition-all duration-300 transform hover:scale-105">
                        Đăng Ký Tài Khoản
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-green-700 form-appear delay-5">
                <p class="mb-2">Đã có tài khoản? <a href="login.php" class="text-green-600 hover:text-green-800 font-semibold">Đăng nhập ngay</a></p>
                <p class="mb-4">Hoặc đăng ký với</p>
                <div class="flex justify-center space-x-6 mt-4">
                    <a href="#" class="text-2xl text-green-600 hover:text-green-800 transition-all duration-300 hover:-translate-y-1">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="#" class="text-2xl text-green-600 hover:text-green-800 transition-all duration-300 hover:-translate-y-1">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="#" class="text-2xl text-green-600 hover:text-green-800 transition-all duration-300 hover:-translate-y-1">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

<!-- <script>
    let timeoutId;
    const addressInput = document.getElementById('address');
    const suggestionsList = document.getElementById('address-suggestions');

    addressInput.addEventListener('input', function() {
        clearTimeout(timeoutId);
        const query = this.value.trim();
        
        if (query.length < 2) {
            suggestionsList.classList.add('hidden');
            return;
        }

        timeoutId = setTimeout(() => {
            fetchAddressSuggestions(query);
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!addressInput.contains(e.target) && !suggestionsList.contains(e.target)) {
            suggestionsList.classList.add('hidden');
        }
    });

    function fetchAddressSuggestions(query) {
        const apiKey = '<?php echo GOONG_MAPS_API_KEY; ?>';
        const url = `https://rsapi.goong.io/Place/AutoComplete?api_key=${apiKey}&input=${encodeURIComponent(query)}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                suggestionsList.innerHTML = '';
                
                if (data.predictions && data.predictions.length > 0) {
                    data.predictions.forEach(place => {
                        const div = document.createElement('div');
                        div.className = 'p-3 hover:bg-green-50 cursor-pointer border-b border-gray-100 text-green-700';
                        div.innerHTML = `
                            <div class="font-medium">${highlightMatch(place.description, query)}</div>
                            <div class="text-sm text-gray-500">${place.structured_formatting?.secondary_text || ''}</div>
                        `;
                        
                        div.addEventListener('click', () => {
                            addressInput.value = place.description;
                            suggestionsList.classList.add('hidden');
                        });
                        
                        suggestionsList.appendChild(div);
                    });
                    
                    suggestionsList.classList.remove('hidden');
                } else {
                    suggestionsList.classList.add('hidden');
                }
            })
            .catch(error => {
                console.error('Error fetching address suggestions:', error);
                suggestionsList.classList.add('hidden');
            });
    }

    function highlightMatch(text, query) {
        const regex = new RegExp(`(${query})`, 'gi');
        return text.replace(regex, '<span class="bg-green-200">$1</span>');
    }
</script> -->
<script>
    let timeoutId;
    const addressInput = document.getElementById('address');
    const suggestionsList = document.getElementById('address-suggestions');

    addressInput.addEventListener('input', function() {
        clearTimeout(timeoutId);
        const query = this.value.trim();
        
        if (query.length < 2) {
            suggestionsList.classList.add('hidden');
            return;
        }

        timeoutId = setTimeout(() => {
            fetchAddressSuggestions(query);
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!addressInput.contains(e.target) && !suggestionsList.contains(e.target)) {
            suggestionsList.classList.add('hidden');
        }
    });

    function fetchAddressSuggestions(query) {
        const apiKey = '<?php echo GOONG_MAPS_API_KEY; ?>';
        const url = `https://rsapi.goong.io/Place/AutoComplete?api_key=${apiKey}&input=${encodeURIComponent(query)}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                suggestionsList.innerHTML = '';
                
                if (data.predictions && data.predictions.length > 0) {
                    data.predictions.forEach(place => {
                        const div = document.createElement('div');
                        div.className = 'suggestion-item';
                        div.innerHTML = `
                            <div class="main-text">${highlightMatch(place.description, query)}</div>
                            <div class="secondary-text">${place.structured_formatting?.secondary_text || ''}</div>
                        `;
                        
                        div.addEventListener('click', () => {
                            addressInput.value = place.description;
                            suggestionsList.classList.add('hidden');
                        });
                        
                        suggestionsList.appendChild(div);
                    });
                    
                    suggestionsList.classList.remove('hidden');
                } else {
                    suggestionsList.classList.add('hidden');
                }
            })
            .catch(error => {
                console.error('Error fetching address suggestions:', error);
                suggestionsList.classList.add('hidden');
            });
    }

    function highlightMatch(text, query) {
        const regex = new RegExp(`(${query})`, 'gi');
        return text.replace(regex, '<span class="highlight">$1</span>');
    }
</script>

</body>
</html>