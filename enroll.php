<?php
require_once 'db.php';
require_once 'layout.php';

if ($_SESSION['role'] === 'Student') {
    header('Location: view_students.php');
    exit;
}

$msg = $msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)($_POST['student_id'] ?? 0);
    $course_id  = (int)($_POST['course_id']  ?? 0);

    if ($student_id < 1 || $course_id < 1) {
        $msg = 'Please select both a student and a course.';
        $msg_type = 'danger';
    } else {
        // Duplicate check
        $chk = mysqli_prepare($conn,
            "SELECT enrollment_id FROM enrollment WHERE student_id=? AND course_id=?");
        mysqli_stmt_bind_param($chk, 'ii', $student_id, $course_id);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);

        if (mysqli_stmt_num_rows($chk) > 0) {
            $msg = 'This student is already enrolled in that course.';
            $msg_type = 'warning';
        } else {
            $ins = mysqli_prepare($conn, "CALL sp_enroll_student(?, ?)");
            mysqli_stmt_bind_param($ins, 'ii', $student_id, $course_id);
            if (mysqli_stmt_execute($ins)) {
                $msg = 'Student enrolled successfully!';
                $msg_type = 'success';
                $_POST = [];
            } else {
                $msg = 'DB Error: ' . mysqli_error($conn);
                $msg_type = 'danger';
            }
            mysqli_stmt_close($ins);
        }
        mysqli_stmt_close($chk);
    }
}

$students   = mysqli_query($conn, "SELECT student_id, name FROM student ORDER BY name");
$courses    = mysqli_query($conn, "SELECT course_id, course_name FROM course ORDER BY course_name");
$enrollments = mysqli_query($conn,
    "SELECT e.enrollment_id, s.name AS student_name, c.course_name
     FROM enrollment e
     JOIN student s ON s.student_id = e.student_id
     JOIN course  c ON c.course_id  = e.course_id
     ORDER BY e.enrollment_id");

page_header('Enroll Student', 'enrollment');
?>

<div class="page-title">
    <h2>Enroll Student in Course</h2>
    <span class="sub">Many-to-Many Relationship</span>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="two-col">

    <!-- LEFT: FORM -->
    <div class="form-section">
        <div class="form-title">New Enrollment</div>
        <form method="POST" action="enroll.php">
            <div class="form-group">
                <label>Select Student <span class="req">*</span></label>
                <select name="student_id" class="form-control">
                    <option value="">-- Choose Student --</option>
                    <?php while ($s = mysqli_fetch_assoc($students)): ?>
                        <option value="<?= $s['student_id'] ?>"
                            <?= (($_POST['student_id']??0)==$s['student_id'])?'selected':'' ?>>
                            <?= htmlspecialchars($s['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Select Course <span class="req">*</span></label>
                <select name="course_id" class="form-control">
                    <option value="">-- Choose Course --</option>
                    <?php while ($c = mysqli_fetch_assoc($courses)): ?>
                        <option value="<?= $c['course_id'] ?>"
                            <?= (($_POST['course_id']??0)==$c['course_id'])?'selected':'' ?>>
                            <?= htmlspecialchars($c['course_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Enroll Student</button>
        </form>
    </div>

    <!-- RIGHT: CURRENT ENROLLMENTS -->
    <div class="card" style="margin-bottom:0;">
        <div class="tbl-topbar">
            <span class="tbl-info">Current Enrollments</span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Course Name</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $cnt = mysqli_num_rows($enrollments);
                if ($cnt === 0): ?>
                    <tr><td colspan="3" style="text-align:center;padding:22px;color:#9aacbe;">No enrollments yet.</td></tr>
                <?php else: ?>
                    <?php $i=1; while ($e = mysqli_fetch_assoc($enrollments)): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($e['student_name']) ?></td>
                        <td><?= htmlspecialchars($e['course_name']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>



<?php page_footer(); ?>
