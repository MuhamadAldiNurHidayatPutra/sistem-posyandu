<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="config/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
    <body>

        <header>
            <div class="logo"> <i class="fas fa-baby-carriage"></i> Posyandu</div>
        </header>

        <div class="input">
            <h2>Login Posyandu</h2>
            <form action="proseslogin.php" method="POST">
                <label>Username:</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
                
                <label>Password:</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
                        
                <button type="submit">Login</button>
            </form>
        </div>
        
        <script>
            window.onload = function() {
                alert("Selamat datang kembali!");
            };
        </script>

    </body>
</html>
