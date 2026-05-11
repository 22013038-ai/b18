<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
</head>
<body>

<h1>ĐĂNG KÝ TÀI KHOẢN</h1>

<form action="process_register.php" method="POST">

    <p>
        Họ tên:
        <input type="text" name="full_name">
    </p>

    <p>
        Username:
        <input type="text" name="username">
    </p>

    <p>
        Email:
        <input type="email" name="email">
    </p>

    <p>
        Password:
        <input type="password" name="password">
    </p>

    <button type="submit">
        Đăng ký
    </button>

</form>

<p>
    <a href="login.php">
        Đăng nhập
    </a>
</p>

</body>
</html>