<?php

$server = 'localhost'; // Tham số thứ 1 là máy chủ my sql
$username = 'root'; // tham số thứ 2 là tài khoản quản trị csdl
$password = ''; // tham số thứ 3 là mật khẩu quản trị csdl
$database = 'pj1(1)'; // tham số thứ 4 là csdl cần kết nối
$connect = mysqli_connect('localhost', 'root', '', 'pj1(1)');

if (isset($_POST['sbm'])) {
    $category_name = $_POST['category_name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO categories (category_name,description) VALUES ('$category_name','$description')";
    mysqli_query($connect, $sql);
    header('location: ?page=categories');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm danh mục</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Thêm Danh Mục</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Tên Danh Mục:</label>
            <input type="text" class="form-control" name="category_name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả:</label>
            <input type="text" class="form-control" name="description" required>
        </div>
        <button name="sbm" type="submit" class="btn btn-primary w-100">Thêm danh mục</button>
    </form>
</div>
</body>
</html>