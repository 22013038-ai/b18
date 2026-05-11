<?php

require __DIR__ . "/db.php";

if (!isset($conn)) {
    $conn = mysqli_connect("localhost", "root", "", "bai3");
    if (!$conn) {
        die("Kết nối cơ sở dữ liệu thất bại: " . mysqli_connect_error());
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    if (
        $full_name == "" ||
        $username == "" ||
        $email == "" ||
        $password == ""
    ) {

        die("Vui lòng nhập đầy đủ thông tin!");

    }

    if (strlen($username) < 4 || strlen($username) > 30) {

        die("Username phải từ 4 đến 30 ký tự!");

    }
    if (strlen($password) < 8) {

        die("Password tối thiểu 8 ký tự!");

    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        die("Email không đúng định dạng!");

    }
    $check_sql = "
        SELECT * FROM users
        WHERE username = ? OR email = ?
    ";

    $stmt = mysqli_prepare($conn, $check_sql);

    mysqli_stmt_bind_param($stmt, "ss", $username, $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        die("Username hoặc Email đã tồn tại!");

    }
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $insert_sql = "
        INSERT INTO users(full_name, username, email, password)
        VALUES (?, ?, ?, ?)
    ";

    $stmt = mysqli_prepare($conn, $insert_sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $full_name,
        $username,
        $email,
        $hashed_password
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<h2>Đăng ký thành công!</h2>";

        echo "<a href='login.php'>Đăng nhập</a>";

    } else {

        echo "Đăng ký thất bại!";

    }

}

?>