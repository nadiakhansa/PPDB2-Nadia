<?php require_once 'config/init.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pendaftar</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Login Pendaftar</h2>
        <?php 
        if(isset($_GET['success'])) {
            echo '<p class="message success">' . htmlspecialchars($_GET['success']) . '</p>';
        }
        if(isset($_GET['error'])) {
            echo '<p class="message error">' . htmlspecialchars($_GET['error']) . '</p>';
        }
        ?>
        <div class="card">
            <form action="proses_login.php" method="POST">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Login</button>
            </form>
        </div>
        <p style="text-align: center; margin-top: 20px;"><a href="index.php">Kembali ke Halaman Utama</a></p>
    </div>
</body>
</html>