<?php

session_start();

require_once __DIR__ . "/db.php";
if (!isset($conn) || !$conn) {
    $conn = mysqli_connect('localhost', 'root', '', 'bai17');
    if (!$conn) {
        die("Lỗi kết nối cơ sở dữ liệu: " . mysqli_connect_error());
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username == "" || $password == "") {

        die("Không được để trống dữ liệu!");

    }

    $sql = "SELECT * FROM users WHERE username = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $username);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user["password"])) {

            $_SESSION["login"] = true;
            $_SESSION["username"] = $user["username"];
            $_SESSION["full_name"] = $user["full_name"];

            header("Location: home.php");
            exit();

        } else {

            echo "Sai mật khẩu!";

        }

    } else {

        echo "Username không tồn tại!";

    }

}

?>