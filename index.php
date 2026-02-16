<?php
session_start();
if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PAUD Al-Barokah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">

<div class="login-box">
    <div class="login-logo">
        <div class="login-logo-icon">🏫</div>
    </div>
    <h2>PAUD AL-BAROKAH KLARI</h2>

    <?php if(isset($_GET['error'])): ?>
    <div class="alert alert-danger">
        Username atau Password salah!
    </div>
    <?php endif; ?>

    <form action="auth/proses_login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>