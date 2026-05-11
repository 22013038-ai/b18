<?php

session_start();
if (!isset($_SESSION["login"])) {

    header("Location: login.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>
</head>
<body>

<h1>ĐĂNG NHẬP THÀNH CÔNG</h1>

<p>
    Xin chào:
    <?php echo $_SESSION["full_name"]; ?>
</p>

<p>
    Username:
    <?php echo $_SESSION["username"]; ?>
</p>

<a href="logout.php">
    Đăng xuất
</a>

</body>
</html>