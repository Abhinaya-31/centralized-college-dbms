<?php
/**
 * layout.php  –  shared header / footer
 * Usage:
 *   require_once 'layout.php';
 *   page_header('Page Title', 'nav-key');
 *   ...content...
 *   page_footer();
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['user_id']) && $current_page !== 'setup.php' && $current_page !== 'login.php') {
    header('Location: login.php');
    exit;
}

function page_header(string $title, string $active = 'home'): void {
    $nav = [
        'home'       => ['Home',       'index.php'],
        'students'   => ['Students',   'view_students.php'],
        'courses'    => ['Courses',    'view_courses.php'],
        'enrollment' => ['Enrollment', 'enroll.php'],
        'marks'      => ['Marks',      'view_marks.php'],
        'attendance' => ['Attendance', 'view_attendance.php'],
        'faculty'    => ['Faculty',    'view_faculty.php'],
        'performance'=> ['Performance','performance.php'],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($title) ?> – College DB</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="logo">🏫</div>
    <div>
        <h1>Centralized College Database System</h1>
        <p>Academic Records &amp; Management Portal</p>
    </div>
</header>

<nav class="site-nav">
    <div style="flex:1;">
        <?php foreach ($nav as $key => [$label, $href]): ?>
            <a href="<?= $href ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>
    <?php if (isset($_SESSION['username'])): ?>
        <div style="color:#8bb8d4; font-size:13px; padding-right:15px;">
            Logged in as <strong style="color:#fff;text-transform:capitalize;"><?= htmlspecialchars($_SESSION['username']) ?></strong>
            (<?= htmlspecialchars($_SESSION['role']) ?>)
        </div>
        <a href="logout.php" style="background:#c04040; color:#fff; border-radius:4px; padding:6px 12px; margin-right:10px;">Logout</a>
    <?php endif; ?>
</nav>

<main class="main-content">
    <?php
}

function page_footer(): void {
    ?>
</main>
<footer class="site-footer">
    Centralized College Database Management System &mdash; Academic Project &nbsp;|&nbsp; PHP &middot; MySQL &middot; HTML/CSS
</footer>
</body>
</html>
    <?php
}
?>
