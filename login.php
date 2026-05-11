<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body>

<h1>ĐĂNG NHẬP</h1>

<form action="process_login.php" method="POST">

    <p>
        Username:
        <input type="text" name="username">
    </p>

    <p>
        Password:
        <input type="password" name="password">
    </p>

    <button type="submit">
        Đăng nhập
    </button>

</form>

<p>
    <a href="register.php">
        Đăng ký tài khoản
    </a>
</p>

</body>
</html>