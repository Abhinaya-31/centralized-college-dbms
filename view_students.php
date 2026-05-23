<?php
require_once 'db.php';
require_once 'layout.php';

$search = trim($_GET['search'] ?? '');

if (isset($_GET['delete']) && $_SESSION['role'] !== 'Student') {
    $del = mysqli_prepare($conn, "DELETE FROM student WHERE student_id = ?");
    mysqli_stmt_bind_param($del, 'i', $_GET['delete']);
    mysqli_stmt_execute($del);
    header('Location: view_students.php');
    exit;
}

if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = mysqli_prepare($conn,
        "SELECT s.student_id, s.name, s.gender, s.year, s.phone, d.dept_name
         FROM student s JOIN department d ON d.dept_id = s.dept_id
         WHERE s.name LIKE ? ORDER BY s.student_id");
    mysqli_stmt_bind_param($stmt, 's', $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn,
        "SELECT s.student_id, s.name, s.gender, s.year, s.phone, d.dept_name
         FROM student s JOIN department d ON d.dept_id = s.dept_id
         ORDER BY s.student_id");
}

$count = mysqli_num_rows($result);
page_header('Student Records', 'students');
?>

<div class="page-title">
    <h2>Student Records</h2>
    <span class="sub">JOIN: Student + Department</span>
</div>

<div class="card">
    <!-- TOP BAR -->
    <div class="tbl-topbar">
        <span class="tbl-info">
            All Students
            <span>— <?= $count ?> record(s)<?= $search ? ' for "<strong>' . htmlspecialchars($search) . '</strong>"' : '' ?></span>
        </span>
        <?php if ($_SESSION['role'] !== 'Student'): ?>
            <a href="add_student.php" class="btn btn-primary">+ Add Student</a>
        <?php endif; ?>
    </div>

    <!-- SEARCH -->
    <div class="search-row">
        <form method="GET" action="view_students.php" style="display:flex;gap:8px;align-items:center;">
            <input type="text" name="search" class="form-control" style="width:240px;"
                   placeholder="Search by student name..."
                   value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary" style="padding:7px 18px;">Search</button>
            <?php if ($search): ?>
                <a href="view_students.php" style="font-size:12.5px;color:#c04040;text-decoration:none;margin-left:4px;">✕ Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- TABLE -->
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Year</th>
                    <th>Phone</th>
                    <th>Department</th>
                    <?php if ($_SESSION['role'] !== 'Student'): ?><th>Action</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php if ($count === 0): ?>
                <tr><td colspan="6" style="text-align:center;padding:28px;color:#9aacbe;">No records found.</td></tr>
            <?php else: ?>
                <?php while ($r = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $r['student_id'] ?></td>
                    <td><?= htmlspecialchars($r['name']) ?></td>
                    <td><?= $r['gender'] ?></td>
                    <td>Year <?= $r['year'] ?></td>
                    <td><?= htmlspecialchars($r['phone']) ?></td>
                    <td><?= htmlspecialchars($r['dept_name']) ?></td>
                    <?php if ($_SESSION['role'] !== 'Student'): ?>
                    <td>
                        <a href="view_students.php?delete=<?= $r['student_id'] ?>" 
                           onclick="return confirm('Are you sure? This demonstrates ON DELETE CASCADE. Deleting this student will wipe ALL their marks, attendance, and enrollments permanently.');"
                           class="btn-sm btn-cancel-sm" style="background:#c04040;color:#fff;border-radius:4px;padding:5px 10px;text-decoration:none;">Delete</a>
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
