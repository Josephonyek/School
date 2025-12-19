<?php 
session_start(); 
include 'db.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit();
}

$msg = '';

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'register') {
        $username = trim($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        try {
            $stmt->execute([$username, $password]);
            $msg = "<p style='color:green;'>Registered successfully! Now login.</p>";
        } catch (Exception $e) {
            $msg = "<p style='color:red;'>Username already taken!</p>";
        }
    }

    if ($_POST['action'] == 'login') {
        $username = trim($_POST['username']);
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($_POST['password'], $user['password'])) {
            if ($user['status'] == 'suspended') {
                $msg = "<p style='color:red;'>Your account is suspended!</p>";
            } else {
                $_SESSION['user'] = $user;
                header('Location: dashboard.php');
                exit();
            }
        } else {
            $msg = "<p style='color:red;'>Wrong username or password!</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School LMS</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        h1, h2 { text-align: center; }
        form { background: #f0f0f0; padding: 20px; margin: 20px 0; border-radius: 8px; }
        input, textarea, button { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Welcome to School Website</h1>

    <h2>Student Registration</h2>
    <form method="post">
        <input type="hidden" name="action" value="register">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

    <h2>Login (Students & Admin)</h2>
    <form method="post">
        <input type="hidden" name="action" value="login">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php echo $msg; ?>
    <p><strong>Admin Login:</strong> Username: <code>admin</code> | Password: <code>admin123</code></p>
</body>
</html>