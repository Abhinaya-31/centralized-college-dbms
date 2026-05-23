<?php
require_once 'db.php';
require_once 'layout.php';

$total_students = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM student"))[0] ?? 0;
$total_courses  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM course"))[0]  ?? 0;
$total_faculty  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM faculty"))[0]  ?? 0;
$total_enroll   = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM enrollment"))[0] ?? 0;

page_header('Dashboard', 'home');
?>

<div class="page-title">
    <h2>Dashboard</h2>
    <span class="sub">Overview of all modules</span>
</div>

<!-- STAT CARDS -->
<div class="stats-row">
    <div class="stat-card">
        <span class="num"><?= $total_students ?></span>
        <span class="lbl">Total Students</span>
    </div>
    <div class="stat-card">
        <span class="num"><?= $total_courses ?></span>
        <span class="lbl">Courses</span>
    </div>
    <div class="stat-card">
        <span class="num"><?= $total_faculty ?></span>
        <span class="lbl">Faculty Members</span>
    </div>
    <div class="stat-card">
        <span class="num"><?= $total_enroll ?></span>
        <span class="lbl">Enrollments</span>
    </div>
</div>

<!-- MODULE CARDS -->
<div class="module-grid">
    <a href="add_student.php" class="module-card">
        <div class="mc-icon ic-blue">➕</div>
        <div class="mc-text"><h3>Add Student</h3><p>Register a new student</p></div>
    </a>
    <a href="view_students.php" class="module-card">
        <div class="mc-icon ic-purple">👥</div>
        <div class="mc-text"><h3>View Students</h3><p>Browse all student records</p></div>
    </a>
    <a href="view_courses.php" class="module-card">
        <div class="mc-icon ic-green">📚</div>
        <div class="mc-text"><h3>View Courses</h3><p>Courses with faculty info</p></div>
    </a>
    <a href="enroll.php" class="module-card">
        <div class="mc-icon ic-orange">📋</div>
        <div class="mc-text"><h3>Enroll Student</h3><p>M:N relationship demo</p></div>
    </a>
    <a href="add_marks.php" class="module-card">
        <div class="mc-icon ic-teal">✏️</div>
        <div class="mc-text"><h3>Add Marks</h3><p>Enter exam marks</p></div>
    </a>
    <a href="view_marks.php" class="module-card">
        <div class="mc-icon ic-indigo">📊</div>
        <div class="mc-text"><h3>View Marks</h3><p>View and update marks</p></div>
    </a>
    <a href="view_attendance.php" class="module-card">
        <div class="mc-icon ic-yellow">🗓️</div>
        <div class="mc-text"><h3>View Attendance</h3><p>Warnings for &lt;75%</p></div>
    </a>
    <a href="view_faculty.php" class="module-card">
        <div class="mc-icon ic-red">👨‍🏫</div>
        <div class="mc-text"><h3>View Faculty</h3><p>Faculty &amp; departments</p></div>
    </a>
</div>

<a href="performance.php" class="module-card" style="margin-bottom:18px;">
    <div class="mc-icon ic-green">🏆</div>
    <div class="mc-text"><h3>Performance Dashboard</h3><p>Avg marks &amp; attendance — SQL View: vw_student_performance</p></div>
</a>

<div class="concepts-bar">
    <strong>DBMS Concepts Demonstrated:</strong>
    Primary Key &middot; Foreign Key &middot; Referential Integrity &middot; JOIN Operations &middot;
    Many-to-Many (Enrollment) &middot; NOT NULL / UNIQUE / CHECK Constraints &middot; CRUD Operations
    &middot; AVG / MAX Aggregates &middot; SQL View &middot; AFTER INSERT Trigger &middot; Prepared Statements
</div>

<?php page_footer(); ?>
