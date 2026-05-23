<?php
$host     = "localhost";
$port     = 3306;
$user     = "root";
$password = "";
$database = "college_db";

$conn = mysqli_connect($host, $user, $password, $database, $port);

if (!$conn) {
    die("
    <div style='font-family:Segoe UI,sans-serif;padding:30px;background:#fbeaea;border-left:5px solid #c04040;margin:20px;border-radius:4px;'>
        <strong style='color:#900;font-size:16px;'>Database Connection Failed</strong><br><br>
        <span style='color:#700;'>Error: " . mysqli_connect_error() . "</span><br><br>
        <small style='color:#555;'>
            Steps to fix:<br>
            1. Make sure XAMPP / WAMP is running (Apache + MySQL)<br>
            2. Visit <a href='setup.php'>setup.php</a> to create the database first<br>
            3. Check credentials in db.php (user: root, password: Abhi@2007)
        </small>
    </div>");
}

mysqli_set_charset($conn, "utf8mb4");
?>
