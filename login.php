<?php
session_start();
require_once 'db.php';

// If already logged in, redirect to index
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uname = trim($_POST['username'] ?? '');
    $upass = trim($_POST['password'] ?? '');

    if ($uname && $upass) {
        $stmt = mysqli_prepare($conn, "SELECT user_id, username, role FROM users WHERE username = ? AND password = ?");
        mysqli_stmt_bind_param($stmt, 'ss', $uname, $upass);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($res)) {
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role']      = $user['role'];
            header('Location: index.php');
            exit;
        } else {
            $msg = 'Invalid username or password.';
        }
        mysqli_stmt_close($stmt);
    } else {
        $msg = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login – College DB</title>
<link rel="stylesheet" href="style.css">
<style>
    body { background: #f8fafc; align-items: center; justify-content: center; display: flex; min-height: 100vh; }
    .login-box {
        background: #ffffff; padding: 40px; border-radius: 12px; width: 420px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
    }
    .login-box h2 { color: #0f172a; margin-bottom: 26px; text-align: center; font-size: 22px; font-weight: 700; letter-spacing: -0.02em; }
</style>
</head>
<body>

<div class="login-box">
    <h2>Centralized College DB</h2>
    
    <?php if ($msg): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    
    <div class="alert alert-info" style="font-size:13px; align-items: flex-start; padding: 16px;">
        <div style="line-height:1.6;">
            <strong style="color:#1e40af; display:block; margin-bottom:4px;">Demo Accounts:</strong>
            Admin: <code>admin</code> / <code>admin123</code><br>
            Student: <code>student</code> / <code>student123</code><br>
            Faculty: <code>faculty</code> / <code>faculty123</code>
        </div>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group" style="margin-bottom:24px;">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:10px;">Login</button>
    </form>
    
    <div style="text-align:center; margin-top:20px; font-size:12px;">
        <a href="setup.php" style="color:#7a90a8; text-decoration:none;">Initialize Database (setup.php)</a>
    </div>
</div>

</body>
</html>
