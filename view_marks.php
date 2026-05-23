<?php
require_once 'db.php';
require_once 'layout.php';

$msg = $msg_type = '';

// Handle UPDATE (inline edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_marks']) && $_SESSION['role'] !== 'Student') {
    $marks_id  = (int)($_POST['marks_id']  ?? 0);
    $new_marks = trim($_POST['new_marks'] ?? '');

    if (!is_numeric($new_marks) || (float)$new_marks < 0 || (float)$new_marks > 100) {
        $msg = 'Marks must be between 0 and 100.';
        $msg_type = 'danger';
    } else {
        $m = (float)$new_marks;
        $upd = mysqli_prepare($conn, "UPDATE marks SET marks=? WHERE marks_id=?");
        mysqli_stmt_bind_param($upd, 'di', $m, $marks_id);
        if (mysqli_stmt_execute($upd)) {
            $msg = 'Marks updated successfully in the database!';
            $msg_type = 'success';
        } else {
            $msg = 'DB Error: ' . mysqli_error($conn);
            $msg_type = 'danger';
        }
        mysqli_stmt_close($upd);
    }
}

// Aggregates
$agg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT ROUND(AVG(marks),2) AS avg_m, ROUND(MAX(marks),2) AS max_m FROM marks"));
$top = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT s.name, m.marks, c.course_name
     FROM marks m JOIN student s ON s.student_id=m.student_id JOIN course c ON c.course_id=m.course_id
     ORDER BY m.marks DESC LIMIT 1"));

// All marks with JOIN
$result = mysqli_query($conn,
    "SELECT m.marks_id, s.name AS sname, c.course_name, m.marks
     FROM marks m
     JOIN student s ON s.student_id = m.student_id
     JOIN course  c ON c.course_id  = m.course_id
     ORDER BY m.marks_id");

$edit_id = (int)($_GET['edit'] ?? 0);
page_header('View Marks', 'marks');
?>

<div class="page-title">
    <h2>Marks</h2>
    <span class="sub">JOIN: Student + Course + Marks | AVG, MAX Aggregates | UPDATE Operation</span>
</div>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- AGGREGATE STRIP -->
<div class="agg-strip">
    <div class="agg-item">
        <div class="a-label">Average Marks (All)</div>
        <div class="a-value"><?= $agg['avg_m'] ?? 'N/A' ?></div>
        <div class="a-sub">SELECT AVG(marks) FROM marks</div>
    </div>
    <div class="agg-item">
        <div class="a-label">Highest Marks</div>
        <div class="a-value"><?= $agg['max_m'] ?? 'N/A' ?></div>
        <div class="a-sub">SELECT MAX(marks) FROM marks</div>
    </div>
    <?php if ($top): ?>
    <div class="agg-item">
        <div class="a-label">Top Student</div>
        <div class="a-value" style="font-size:18px;"><?= htmlspecialchars($top['name']) ?></div>
        <div class="a-sub"><?= htmlspecialchars($top['course_name']) ?> — <?= $top['marks'] ?></div>
    </div>
    <?php endif; ?>
    <div class="agg-item" style="display:flex;align-items:center;justify-content:flex-end;">
        <?php if ($_SESSION['role'] !== 'Student'): ?>
            <a href="add_marks.php" class="btn btn-primary">+ Add Marks</a>
        <?php endif; ?>
    </div>
</div>

<!-- MARKS TABLE -->
<div class="card">
    <div class="tbl-topbar">
        <span class="tbl-info">All Marks Records <span>— <?= mysqli_num_rows($result) ?> record(s)</span></span>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Marks</th>
                    <th>Grade</th>
                    <?php if ($_SESSION['role'] !== 'Student'): ?><th>Action</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="6" style="text-align:center;padding:28px;color:#9aacbe;">No marks found.</td></tr>
            <?php else: ?>
            <?php while ($r = mysqli_fetch_assoc($result)):
                $m = (float)$r['marks'];
                $grade = $m>=90?'A+':($m>=80?'A':($m>=70?'B':($m>=60?'C':($m>=50?'D':'F'))));
                $bclass= $m>=75?'badge-ok':($m>=50?'badge-average':'badge-danger');
            ?>
            <tr>
                <td><?= $r['marks_id'] ?></td>
                <td><?= htmlspecialchars($r['sname']) ?></td>
                <td><?= htmlspecialchars($r['course_name']) ?></td>
                <td>
                    <?php if ($edit_id === (int)$r['marks_id']): ?>
                        <form method="POST" action="view_marks.php" style="display:inline;white-space:nowrap;">
                            <input type="hidden" name="marks_id"     value="<?= $r['marks_id'] ?>">
                            <input type="hidden" name="update_marks" value="1">
                            <input type="number" name="new_marks" class="inline-input"
                                   min="0" max="100" step="0.01" value="<?= $r['marks'] ?>" required>
                            <button type="submit" class="btn-sm btn-save-sm" style="margin-left:4px;">Save</button>
                            <a href="view_marks.php" class="btn-sm btn-cancel-sm" style="margin-left:3px;text-decoration:none;padding:4px 10px;">Cancel</a>
                        </form>
                    <?php else: ?>
                        <span class="badge <?= $bclass ?>"><?= $r['marks'] ?></span>
                    <?php endif; ?>
                </td>
                <td><span class="badge <?= $bclass ?>"><?= $grade ?></span></td>
                <?php if ($_SESSION['role'] !== 'Student'): ?>
                <td>
                    <?php if ($edit_id !== (int)$r['marks_id']): ?>
                        <a href="view_marks.php?edit=<?= $r['marks_id'] ?>" class="btn-sm btn-edit-sm">Edit</a>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php page_footer(); ?>
