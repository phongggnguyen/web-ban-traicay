<?php
session_start();
include_once 'config.php';
include_once 'database.php';
require_once 'vendor/autoload.php';

$db = new Database();
$error = '';
$success = '';




// Khởi tạo Google Client
function getGoogleClient() {
    $client = new Google_Client();
    $client->setClientId(GOOGLE_CLIENT_ID);
    $client->setClientSecret(GOOGLE_CLIENT_SECRET);
    $client->setRedirectUri(GOOGLE_REDIRECT_URL);
    $client->addScope("email");
    $client->addScope("profile");
    return $client;
}

$client = getGoogleClient();
$googleLoginUrl = $client->createAuthUrl();

// Xử lý Google Login
if (isset($_GET['code'])) {
    $client = getGoogleClient();
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    
    if(!isset($token['error'])) {
        $client->setAccessToken($token['access_token']);
        
        // Get user profile
        $google_oauth = new Google_Service_Oauth2($client);
        $google_account_info = $google_oauth->userinfo->get();
        
        $email = $google_account_info->email;
        $name = $google_account_info->name;
        
        // Kiểm tra user trong database
        $query = "SELECT * FROM users WHERE Email = ?";
        $stmt = $db->link->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // User đã tồn tại
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['UserID'];
            $_SESSION['username'] = $user['Username'];
            $_SESSION['role'] = $user['Role'];
            
            header("Location: index.php");
        } else {
            // Tạo user mới
            $username = explode('@', $email)[0];
            $password = password_hash(uniqid(), PASSWORD_DEFAULT);
            $role = 'User';
            $status = 'Active';
            
            $insertQuery = "INSERT INTO users (Username, Email, Password, FullName, Role, Status) 
                           VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $db->link->prepare($insertQuery);
            $stmt->bind_param("ssssss", $username, $email, $password, $name, $role, $status);
            
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $db->link->insert_id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;
                
                header("Location: index.php");
            }
        }
    }
}

// Create admin account if it doesn't exist
function createAdminIfNotExists($db) {
    $checkAdmin = "SELECT * FROM users WHERE Username = 'admin'";
    $result = $db->link->query($checkAdmin);
    
    if ($result->num_rows == 0) {
        $username = 'admin';
        $email = 'admin@gmail.com';
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $fullName = 'Administrator';
        $role = 'Admin';
        $status = 'Active';
        
        $insertAdmin = "INSERT INTO users (Username, Email, Password, FullName, Role, Status) 
                       VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db->link->prepare($insertAdmin);
        $stmt->bind_param("ssssss", $username, $email, $password, $fullName, $role, $status);
        $stmt->execute();
    }
}

// Create admin account
createAdminIfNotExists($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $db->link->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Vui lòng điền đầy đủ thông tin đăng nhập.";
    } else {
        $query = "SELECT * FROM users WHERE (Username = ? OR Email = ?) AND Status = 'Active'";
        $stmt = $db->link->prepare($query);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['Password'])) {
                $_SESSION['user_id'] = $user['UserID'];
                $_SESSION['username'] = $user['Username'];
                $_SESSION['role'] = $user['Role'];
                
                $success = "Đăng nhập thành công!";
                // Redirect based on role
                if ($user['Role'] == 'Admin') {
                    header("refresh:1;url=admin_index.php");
                } else {
                    header("refresh:1;url=index.php");
                }
            } else {
                $error = "Mật khẩu không đúng.";
            }
        } else {
            $error = "Tài khoản không tồn tại hoặc đã bị khóa.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Fruit Shop</title>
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

        .overlay {
            background: linear-gradient(45deg, rgba(4, 120, 87, 0.8), rgba(6, 95, 70, 0.9));
            animation: gradientBG 15s ease infinite;
            background-size: 200% 200%;
        }

        .input-focus-effect:focus {
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .social-icon {
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            transform: translateY(-5px);
            color: #047857;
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
                <p class="hero-text text-white text-center text-lg px-4">Fresh & Organic Fruits For Your Health</p>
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
                           placeholder="Tên đăng nhập hoặc Email">
                </div>

                <div class="form-appear delay-2">
                    <input id="password" name="password" type="password" required 
                           class="input-focus-effect w-full px-4 py-2 border-b-2 border-green-300 bg-transparent text-green-700 placeholder-green-500 focus:outline-none focus:border-green-500 transition-all duration-300"
                           placeholder="Mật khẩu">
                </div>

                <div class="form-appear delay-3 flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox" 
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-green-700">
                            Ghi nhớ đăng nhập
                        </label>
                    </div>
                    <a href="forgot-password.php" class="text-sm text-green-600 hover:text-green-800">
                        Quên mật khẩu?
                    </a>
                </div>

                <div class="form-appear delay-4">
                    <button type="submit" 
                            class="w-full py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 transition-all duration-300 transform hover:scale-105">
                        Đăng Nhập
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-green-700 form-appear delay-4">
                <p class="mb-2">Chưa có tài khoản? <a href="register.php" class="text-green-600 hover:text-green-800 font-semibold">Đăng ký ngay</a></p>
                <p class="mb-4">Hoặc đăng nhập với</p>
                <div class="flex justify-center space-x-6 mt-4">
                    <a href="#" class="social-icon text-2xl"><i class="fab fa-facebook"></i></a>
                    <a href="<?php echo $googleLoginUrl; ?>" class="social-icon text-2xl">
                    <i class="fab fa-google"></i>
                </a>
                    <a href="#" class="social-icon text-2xl"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>