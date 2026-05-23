<?php
require_once 'db.php';
require_once 'layout.php';

$result = mysqli_query($conn,
    "SELECT * FROM vw_student_performance ORDER BY avg_marks DESC");

$overall = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT ROUND(AVG(avg_marks),2) AS o_marks, ROUND(AVG(avg_attendance),2) AS o_att
     FROM vw_student_performance"));

page_header('Performance Dashboard', 'performance');
?>

<div class="page-title">
    <h2>Performance Dashboard</h2>
    <span class="sub">SQL View: vw_student_performance — GROUP BY + AVG aggregates</span>
</div>

<!-- OVERALL STRIP -->
<div class="agg-strip" style="margin-bottom:20px;">
    <div class="agg-item">
        <div class="a-label">Overall Avg Marks</div>
        <div class="a-value"><?= $overall['o_marks'] ?? 'N/A' ?></div>
        <div class="a-sub">AVG across all students</div>
    </div>
    <div class="agg-item">
        <div class="a-label">Overall Avg Attendance</div>
        <div class="a-value"><?= ($overall['o_att'] ?? 'N/A') . ($overall['o_att'] ? '%' : '') ?></div>
        <div class="a-sub">AVG across all students</div>
    </div>
    <div class="agg-item">
        <div class="a-label">Total Students</div>
        <div class="a-value"><?= mysqli_num_rows($result) ?></div>
        <div class="a-sub">in performance view</div>
    </div>
</div>

<!-- VIEW DEFINITION -->
<div class="alert alert-info" style="margin-bottom:18px;">
    <strong>SQL View Definition:</strong>
    <code style="font-size:12px;">
    CREATE VIEW vw_student_performance AS
    SELECT s.student_id, s.name, d.dept_name, ROUND(AVG(m.marks),2) AS avg_marks,
    ROUND(AVG(a.attendance_percentage),2) AS avg_attendance
    FROM student s LEFT JOIN marks m ON … LEFT JOIN attendance a ON … LEFT JOIN department d ON …
    GROUP BY s.student_id, s.name, d.dept_name
    </code>
</div>

<!-- PERFORMANCE TABLE -->
<div class="card">
    <div class="tbl-topbar">
        <span class="tbl-info">Student Performance <span>— from vw_student_performance</span></span>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Student Name</th>
                    <th>Department</th>
                    <th>Avg Marks</th>
                    <th>Avg Attendance</th>
                    <th>Marks Bar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="7" style="text-align:center;padding:28px;color:#9aacbe;">No data available.</td></tr>
            <?php else: ?>
            <?php
            mysqli_data_seek($result, 0);
            $rank = 1;
            while ($r = mysqli_fetch_assoc($result)):
                $am = (float)($r['avg_marks'] ?? 0);
                $aa = (float)($r['avg_attendance'] ?? 0);
                $status = ($am >= 75 && $aa >= 75) ? 'Good'
                        : (($am >= 50 || $aa >= 60)  ? 'Average'
                        : 'Needs Improvement');
                $sclass = $status==='Good' ? 'badge-ok'
                        : ($status==='Average' ? 'badge-average' : 'badge-danger');
                $rank_icons = ['','🥇','🥈','🥉'];
                $rank_class = ['','rank-gold','rank-silver','rank-bronze'];
            ?>
            <tr>
                <td class="<?= ($rank<=3 ? $rank_class[$rank] : '') ?>">
                    <?= $rank <= 3 ? $rank_icons[$rank] : $rank ?>
                </td>
                <td><?= htmlspecialchars($r['student_name']) ?></td>
                <td><?= htmlspecialchars($r['dept_name'] ?? '—') ?></td>
                <td style="font-weight:600;color:#1c3d5a;"><?= $r['avg_marks'] ?? 'N/A' ?></td>
                <td style="font-weight:600;color:<?= $aa<75?'#d05020':'#2a7a4a' ?>;">
                    <?= $r['avg_attendance'] !== null ? $r['avg_attendance'].'%' : 'N/A' ?>
                </td>
                <td>
                    <div class="pbar-wrap">
                        <div class="pbar" style="width:90px;">
                            <div class="pbar-fill <?= $am>=75?'pbar-ok':'pbar-warn' ?>"
                                 style="width:<?= min($am,100) ?>%;"></div>
                        </div>
                        <span style="font-size:11.5px;color:#7a90a8;"><?= $am ?>%</span>
                    </div>
                </td>
                <td><span class="badge <?= $sclass ?>"><?= $status ?></span></td>
            </tr>
            <?php $rank++; endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php page_footer(); ?>
