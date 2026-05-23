<?php
require_once 'db.php';
require_once 'layout.php';

$result = mysqli_query($conn,
    "SELECT c.course_id, c.course_name, c.credits, f.faculty_name, d.dept_name
     FROM course c
     JOIN faculty    f ON f.faculty_id = c.faculty_id
     JOIN department d ON d.dept_id    = c.dept_id
     ORDER BY c.course_id");

page_header('Courses', 'courses');
?>

<div class="page-title">
    <h2>Courses</h2>
    <span class="sub">JOIN: Course + Faculty + Department</span>
</div>

<div class="card">
    <div class="tbl-topbar">
        <span class="tbl-info">All Courses <span>— <?= mysqli_num_rows($result) ?> record(s)</span></span>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Course Name</th>
                    <th>Credits</th>
                    <th>Faculty</th>
                    <th>Department</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="5" style="text-align:center;padding:28px;color:#9aacbe;">No courses found.</td></tr>
            <?php else: ?>
                <?php while ($r = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $r['course_id'] ?></td>
                    <td><?= htmlspecialchars($r['course_name']) ?></td>
                    <td><?= $r['credits'] ?> credits</td>
                    <td><?= htmlspecialchars($r['faculty_name']) ?></td>
                    <td><?= htmlspecialchars($r['dept_name']) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php page_footer(); ?>
