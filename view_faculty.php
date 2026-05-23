<?php
require_once 'db.php';
require_once 'layout.php';

$result = mysqli_query($conn,
    "SELECT f.faculty_id, f.faculty_name, f.email, d.dept_name
     FROM faculty f JOIN department d ON d.dept_id = f.dept_id
     ORDER BY f.faculty_id");

page_header('Faculty', 'faculty');
?>

<div class="page-title">
    <h2>Faculty Records</h2>
    <span class="sub">JOIN: Faculty + Department</span>
</div>

<div class="card">
    <div class="tbl-topbar">
        <span class="tbl-info">All Faculty <span>— <?= mysqli_num_rows($result) ?> record(s)</span></span>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Faculty Name</th>
                    <th>Email</th>
                    <th>Department</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="4" style="text-align:center;padding:28px;color:#9aacbe;">No faculty records.</td></tr>
            <?php else: ?>
            <?php while ($r = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $r['faculty_id'] ?></td>
                <td><?= htmlspecialchars($r['faculty_name']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['dept_name']) ?></td>
            </tr>
            <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php page_footer(); ?>
