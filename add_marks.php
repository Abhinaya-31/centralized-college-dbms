<?php
require_once 'db.php';
require_once 'layout.php';

if ($_SESSION['role'] === 'Student') {
    header('Location: view_marks.php');
    exit;
}

$msg = $msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)($_POST['student_id'] ?? 0);
    $course_id  = (int)($_POST['course_id']  ?? 0);
    $marks      = trim($_POST['marks'] ?? '');

    if ($student_id < 1 || $course_id < 1 || $marks === '') {
        $msg = 'All fields are required.';
        $msg_type = 'danger';
    } elseif (!is_numeric($marks) || (float)$marks < 0 || (float)$marks > 100) {
        $msg = 'Marks must be a number between 0 and 100.';
        $msg_type = 'danger';
    } else {
        $m = (float)$marks;
        $ins = mysqli_prepare($conn,
            "INSERT INTO marks (student_id, course_id, marks) VALUES (?,?,?)");
        mysqli_stmt_bind_param($ins, 'iid', $student_id, $course_id, $m);
        if (mysqli_stmt_execute($ins)) {
            $msg = 'Marks saved successfully!';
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
page_header('Add Marks', 'marks');
?>

<div class="page-title">
    <h2>Add Marks</h2>
    <span class="sub">INSERT INTO marks — Create Operation</span>
</div>

<a href="view_marks.php" class="back-link">← Back to View Marks</a>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="form-section" style="max-width:500px;">
    <div class="form-title">Enter Exam Marks</div>
    <form method="POST" action="add_marks.php">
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
            <label>Marks (0 – 100) <span class="req">*</span></label>
            <input type="number" name="marks" class="form-control"
                   min="0" max="100" step="0.01" placeholder="e.g. 85"
                   value="<?= htmlspecialchars($_POST['marks'] ?? '') ?>">
        </div>
        <button type="submit" class="btn btn-primary">Save Marks</button>
        <a href="view_marks.php" class="btn" style="background:#e8ecf0;color:#555;margin-left:8px;">Cancel</a>
    </form>
</div>

<?php page_footer(); ?>
