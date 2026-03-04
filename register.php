<?php
require 'sql/konek.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

        
    $checkQuery = "SELECT * FROM users WHERE username='$username'";
    $checkResult = mysqli_query($konek, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        $error = "Username sudah ada, silakan pilih username lain.";
    } else {
        
        $insertQuery = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if (mysqli_query($konek, $insertQuery)) {
            header("Location: login.php");     exit();
        } else {
            $error = "Gagal registrasi, coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style_css/loginstyle.css">
</head>
<body>
    <div class="login-container">
        <h2>Register</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form action="register.php" method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Register</button>
        </form>
        <p>Sudah punya akun? <a href="../login.php">Login</a></p>
    </div>
</body>
</html>
