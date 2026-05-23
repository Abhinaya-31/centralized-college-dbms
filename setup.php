<?php
/**
 * setup.php  –  Run ONCE to create everything
 * Visit: http://localhost/college_db/setup.php
 */
$host = "localhost"; $port = 3306;
$user = "root";      $password = "";

$conn = mysqli_connect($host, $user, $password, "", $port);
if (!$conn) die("Cannot connect to MySQL: " . mysqli_connect_error());

$log  = [];
$errs = [];

function run(mysqli $c, string $sql, array &$log, array &$errs): void {
    // flush any pending results
    while (mysqli_more_results($c)) mysqli_next_result($c);
    if (mysqli_query($c, $sql)) {
        $log[] = htmlspecialchars(substr(trim($sql), 0, 90)) . (strlen(trim($sql)) > 90 ? '…' : '');
    } else {
        $errs[] = mysqli_error($c) . '<br><small>' . htmlspecialchars(substr(trim($sql), 0, 120)) . '</small>';
    }
}

// 1. Create & select DB
run($conn, "CREATE DATABASE IF NOT EXISTS college_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci", $log, $errs);
run($conn, "USE college_db", $log, $errs);

// 2. Drop tables in FK-safe order
foreach (['warning_log','attendance','marks','enrollment','course','faculty','student','department','users'] as $t)
    run($conn, "DROP TABLE IF EXISTS `$t`", $log, $errs);

// 3. Create tables
run($conn, "CREATE TABLE department (
    dept_id   INT AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR(100) NOT NULL UNIQUE,
    dept_code VARCHAR(10)  NOT NULL UNIQUE
)", $log, $errs);

run($conn, "CREATE TABLE users (
    user_id  INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     ENUM('Admin', 'Student', 'Faculty') NOT NULL DEFAULT 'Student'
)", $log, $errs);

run($conn, "CREATE TABLE student (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    gender     ENUM('Male','Female','Other') NOT NULL,
    year       TINYINT NOT NULL CHECK (year BETWEEN 1 AND 6),
    phone      VARCHAR(15) NOT NULL UNIQUE,
    dept_id    INT NOT NULL,
    FOREIGN KEY (dept_id) REFERENCES department(dept_id)
)", $log, $errs);

run($conn, "CREATE TABLE faculty (
    faculty_id   INT AUTO_INCREMENT PRIMARY KEY,
    faculty_name VARCHAR(100) NOT NULL,
    email        VARCHAR(100) NOT NULL UNIQUE,
    dept_id      INT NOT NULL,
    FOREIGN KEY (dept_id) REFERENCES department(dept_id)
)", $log, $errs);

run($conn, "CREATE TABLE course (
    course_id   INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL,
    credits     TINYINT NOT NULL CHECK (credits BETWEEN 1 AND 6),
    dept_id     INT NOT NULL,
    faculty_id  INT NOT NULL,
    FOREIGN KEY (dept_id)    REFERENCES department(dept_id),
    FOREIGN KEY (faculty_id) REFERENCES faculty(faculty_id)
)", $log, $errs);

run($conn, "CREATE TABLE enrollment (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id    INT NOT NULL,
    course_id     INT NOT NULL,
    enrolled_on   DATE NOT NULL DEFAULT (CURDATE()),
    UNIQUE KEY uq_enroll (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES student(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES course(course_id)   ON DELETE CASCADE
)", $log, $errs);

run($conn, "CREATE TABLE marks (
    marks_id   INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id  INT NOT NULL,
    marks      DECIMAL(5,2) NOT NULL CHECK (marks >= 0 AND marks <= 100),
    FOREIGN KEY (student_id) REFERENCES student(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES course(course_id)   ON DELETE CASCADE
)", $log, $errs);

run($conn, "CREATE TABLE attendance (
    attendance_id         INT AUTO_INCREMENT PRIMARY KEY,
    student_id            INT NOT NULL,
    course_id             INT NOT NULL,
    attendance_percentage DECIMAL(5,2) NOT NULL CHECK (attendance_percentage >= 0 AND attendance_percentage <= 100),
    FOREIGN KEY (student_id) REFERENCES student(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES course(course_id)   ON DELETE CASCADE
)", $log, $errs);

run($conn, "CREATE TABLE warning_log (
    log_id        INT AUTO_INCREMENT PRIMARY KEY,
    student_id    INT NOT NULL,
    course_id     INT NOT NULL,
    attendance_pct DECIMAL(5,2),
    logged_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES student(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES course(course_id)   ON DELETE CASCADE
)", $log, $errs);

// 3b. Simple Stored Procedure
run($conn, "DROP PROCEDURE IF EXISTS sp_enroll_student", $log, $errs);
run($conn, "CREATE PROCEDURE sp_enroll_student(IN p_student_id INT, IN p_course_id INT)
BEGIN
    INSERT INTO enrollment (student_id, course_id, enrolled_on) VALUES (p_student_id, p_course_id, CURDATE());
END", $log, $errs);

// 4. Trigger
run($conn, "DROP TRIGGER IF EXISTS trg_attendance_warning", $log, $errs);
run($conn, "CREATE TRIGGER trg_attendance_warning
AFTER INSERT ON attendance
FOR EACH ROW
BEGIN
    IF NEW.attendance_percentage < 75 THEN
        INSERT INTO warning_log (student_id, course_id, attendance_pct)
        VALUES (NEW.student_id, NEW.course_id, NEW.attendance_percentage);
    END IF;
END", $log, $errs);

// 5. SQL View
run($conn, "DROP VIEW IF EXISTS vw_student_performance", $log, $errs);
run($conn, "CREATE VIEW vw_student_performance AS
SELECT
    s.student_id,
    s.name      AS student_name,
    d.dept_name,
    ROUND(AVG(m.marks), 2)                    AS avg_marks,
    ROUND(AVG(a.attendance_percentage), 2)    AS avg_attendance
FROM student s
LEFT JOIN marks      m ON m.student_id = s.student_id
LEFT JOIN attendance a ON a.student_id = s.student_id
LEFT JOIN department d ON d.dept_id    = s.dept_id
GROUP BY s.student_id, s.name, d.dept_name", $log, $errs);

// 6. Sample data
run($conn, "INSERT INTO department (dept_name, dept_code) VALUES
    ('Computer Science','CS'),
    ('Electronics','ECE'),
    ('Mechanical Engineering','MECH'),
    ('Civil Engineering','CIVIL')", $log, $errs);

run($conn, "INSERT INTO users (username, password, role) VALUES
    ('admin', 'admin123', 'Admin'),
    ('faculty', 'faculty123', 'Faculty'),
    ('student', 'student123', 'Student')", $log, $errs);

run($conn, "INSERT INTO faculty (faculty_name, email, dept_id) VALUES
    ('Dr. Ravi Kumar',   'ravi.kumar@college.edu',   1),
    ('Prof. Sunita Rao', 'sunita.rao@college.edu',   1),
    ('Dr. Mohan Reddy',  'mohan.reddy@college.edu',  2)", $log, $errs);

run($conn, "INSERT INTO student (name, gender, year, phone, dept_id) VALUES
    ('Arjun Sharma', 'Male',   2, '9876543210', 1),
    ('Priya Nair',   'Female', 3, '9876543211', 1),
    ('Rohit Verma',  'Male',   1, '9876543212', 2),
    ('Sneha Rao',    'Female', 4, '9876543213', 2),
    ('Kiran Mehta',  'Male',   2, '9876543214', 3)", $log, $errs);

run($conn, "INSERT INTO course (course_name, credits, dept_id, faculty_id) VALUES
    ('Data Structures',    4, 1, 2),
    ('Database Management',3, 1, 1),
    ('Circuit Theory',     3, 2, 3),
    ('Thermodynamics',     3, 3, 1)", $log, $errs);

run($conn, "INSERT INTO enrollment (student_id, course_id, enrolled_on) VALUES
    (1,1,'2024-07-01'),(1,2,'2024-07-01'),
    (2,1,'2024-07-01'),(3,3,'2024-07-01'),
    (4,3,'2024-07-01'),(5,1,'2024-07-01')", $log, $errs);

run($conn, "INSERT INTO marks (student_id, course_id, marks) VALUES
    (1,1,82.0),(1,2,76.0),
    (2,1,91.0),(2,2,67.5),
    (3,3,54.0),(4,3,88.0),
    (5,1,72.0),(5,2,60.0)", $log, $errs);

run($conn, "INSERT INTO attendance (student_id, course_id, attendance_percentage) VALUES
    (1,1,85.0),(1,2,72.0),
    (2,1,90.0),(2,2,65.0),
    (3,3,55.0),(4,3,92.0),
    (5,1,78.0),(5,2,60.0)", $log, $errs);

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Database Setup</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="logo">🏫</div>
    <div><h1>Centralized College Database System</h1><p>Setup Utility</p></div>
</header>
<main class="main-content">
    <div class="page-title"><h2>Database Setup</h2><span class="sub">Creates all tables, trigger, view &amp; sample data</span></div>

    <?php if ($errs): ?>
        <div class="alert alert-danger">
            <strong>⚠ Errors occurred:</strong><br>
            <?= implode('<br>', $errs) ?>
        </div>
    <?php endif; ?>

    <?php if (!$errs): ?>
        <div class="alert alert-success">
            ✅ <strong>Setup completed successfully!</strong>
            All tables, trigger (trg_attendance_warning), view (vw_student_performance), and sample data are ready.<br><br>
            <a href="index.php" class="btn btn-primary" style="margin-top:8px;">→ Go to Dashboard</a>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="tbl-topbar"><span class="tbl-info">Executed Queries</span></div>
        <div style="padding:16px;font-family:monospace;font-size:12px;line-height:1.8;">
            <?php foreach ($log as $l): ?>
                <div style="color:#2a7a4a;">✔ <?= $l ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<footer class="site-footer">Centralized College Database Management System — Academic Project | PHP · MySQL · HTML/CSS</footer>
</body>
</html>
