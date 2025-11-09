<?php
// logout.php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng xuất</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Đăng xuất</h2>
        <div class="alert alert-success">Bạn đã đăng xuất thành công.</div>
        <a href="login.php" class="btn btn-primary">Đăng nhập lại</a>
    </div>
</body>
</html>