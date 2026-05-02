<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query);

        if($password == $data['password']){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $data['username'];

            header("Location: index.php");
            exit;
        } else {
            echo "Password salah!";
        }
    } else {
        echo "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-modal" id="loginBox">
  <div class="login-form">
    <!-- <span id="closeLogin">&times;</span> -->
    <h2>Login</h2>

    <form action="login.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>

      <a href="#">Forgot Password?</a>

      <button type="submit" name="login">Login</button>
    </form>

  </div>
</div>
</body>
</html>