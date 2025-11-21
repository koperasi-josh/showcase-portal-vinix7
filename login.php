<?php 
session_start();
$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : null;
unset($_SESSION['error_message']); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Showcase Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <h2>Login</h2>
        <?php if ($error_message): ?>
            <p class="error-message"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>
        
        <form action="../backend/src/login_handler.php" method="POST">
            <label for="username" style="display: none;">Username</label>
            <input type="text" id="username" name="username" placeholder="Username" required>

            <label for="password" style="display: none;">Password</label>
            <input type="password" id="password" name="password" placeholder="Password" required>

            <button type="submit" class="login-button">Login</button>
        </form>
        <a href="#">Forgot Password?</a>
    </div>
</body>
</html>