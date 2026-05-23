<?php
require_once 'db.php';
require_once 'layout.php';

if ($_SESSION['role'] === 'Student') {
    header('Location: view_attendance.php');
    exit;
}

$msg = $msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)($_POST['student_id'] ?? 0);
    $course_id  = (int)($_POST['course_id']  ?? 0);
    $attendance = trim($_POST['attendance'] ?? '');

    if ($student_id < 1 || $course_id < 1 || $attendance === '') {
        $msg = 'All fields are required.';
        $msg_type = 'danger';
    } elseif (!is_numeric($attendance) || (float)$attendance < 0 || (float)$attendance > 100) {
        $msg = 'Attendance must be a number between 0 and 100.';
        $msg_type = 'danger';
    } else {
        $a = (float)$attendance;
        $ins = mysqli_prepare($conn,
            "INSERT INTO attendance (student_id, course_id, attendance_percentage) VALUES (?,?,?)");
        mysqli_stmt_bind_param($ins, 'iid', $student_id, $course_id, $a);
        if (mysqli_stmt_execute($ins)) {
            $msg = 'Attendance saved successfully! Check the Warning Log if it was below 75%.';
            $msg_type = 'success';
            $_POST = [];
        } else {
            $msg = 'DB Error: ' . mysqli_error($conn);
            $msg_type = 'danger';
        }
        mysqli_stmt_close($ins);
    }
}

$students = mysqli_query($conn, "SELECT student_id, name FROM student ORDER BY name");
$courses  = mysqli_query($conn, "SELECT course_id, course_name FROM course ORDER BY course_name");
page_header('Add Attendance', 'attendance');
?>

<div class="page-title">
    <h2>Add Attendance</h2>
    <span class="sub">INSERT INTO attendance — Auto-triggers warning_log if &lt; 75%</span>
</div>

<a href="view_attendance.php" class="back-link">← Back to View Attendance</a>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="form-section" style="max-width:500px;">
    <div class="form-title">Enter Attendance Details</div>
    <form method="POST" action="add_attendance.php">
        <div class="form-group">
            <label>Student <span class="req">*</span></label>
            <select name="student_id" class="form-control">
                <option value="">-- Select Student --</option>
                <?php while ($s = mysqli_fetch_assoc($students)): ?>
                    <option value="<?= $s['student_id'] ?>"
                        <?= (($_POST['student_id']??0)==$s['student_id'])?'selected':'' ?>>
                        <?= htmlspecialchars($s['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Course <span class="req">*</span></label>
            <select name="course_id" class="form-control">
                <option value="">-- Select Course --</option>
                <?php while ($c = mysqli_fetch_assoc($courses)): ?>
                    <option value="<?= $c['course_id'] ?>"
                        <?= (($_POST['course_id']??0)==$c['course_id'])?'selected':'' ?>>
                        <?= htmlspecialchars($c['course_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Attendance % (0 – 100) <span class="req">*</span></label>
            <input type="number" name="attendance" class="form-control"
                   min="0" max="100" step="0.01" placeholder="e.g. 70"
                   value="<?= htmlspecialchars($_POST['attendance'] ?? '') ?>">
        </div>
        <button type="submit" class="btn btn-primary">Save Attendance</button>
        <a href="view_attendance.php" class="btn" style="background:#e8ecf0;color:#555;margin-left:8px;">Cancel</a>
    </form>
</div>

<?php page_footer(); ?>
