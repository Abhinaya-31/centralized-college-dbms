<?php
require_once 'db.php';
require_once 'layout.php';

if ($_SESSION['role'] === 'Student') {
    header('Location: view_students.php');
    exit;
}

$msg = $msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']   ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $year   = (int)($_POST['year']  ?? 0);
    $phone  = trim($_POST['phone']  ?? '');
    $dept   = (int)($_POST['dept_id'] ?? 0);

    if (!$name || !$gender || $year < 1 || !$phone || $dept < 1) {
        $msg = 'All fields are required.';
        $msg_type = 'danger';
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $msg = 'Phone must be exactly 10 digits.';
        $msg_type = 'danger';
    } else {
        // Unique phone check
        $chk = mysqli_prepare($conn, "SELECT student_id FROM student WHERE phone=?");
        mysqli_stmt_bind_param($chk, 's', $phone);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) > 0) {
            $msg = 'A student with this phone number already exists.';
            $msg_type = 'danger';
        } else {
            $ins = mysqli_prepare($conn,
                "INSERT INTO student (name, gender, year, phone, dept_id) VALUES (?,?,?,?,?)");
            mysqli_stmt_bind_param($ins, 'ssisi', $name, $gender, $year, $phone, $dept);
            if (mysqli_stmt_execute($ins)) {
                $msg = "Student \"" . htmlspecialchars($name) . "\" added successfully!";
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

$depts = mysqli_query($conn, "SELECT dept_id, dept_name FROM department ORDER BY dept_name");
page_header('Add Student', 'students');
?>

<div class="page-title">
    <h2>Add Student</h2>
    <span class="sub">INSERT INTO student — Create Operation</span>
</div>

<a href="view_students.php" class="back-link">← Back to Student Records</a>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= $msg ?></div>
<?php endif; ?>

<div class="form-section" style="max-width:520px;">
    <div class="form-title">New Student Registration</div>
    <form method="POST" action="add_student.php">
        <div class="form-group">
            <label>Full Name <span class="req">*</span></label>
            <input type="text" name="name" class="form-control"
                   placeholder="e.g. Rahul Sharma"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Gender <span class="req">*</span></label>
            <select name="gender" class="form-control">
                <option value="">-- Select Gender --</option>
                <?php foreach (['Male','Female','Other'] as $g): ?>
                    <option value="<?= $g ?>" <?= (($_POST['gender']??'')===$g)?'selected':'' ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Year of Study <span class="req">*</span></label>
            <select name="year" class="form-control">
                <option value="">-- Select Year --</option>
                <?php for ($y=1;$y<=4;$y++): ?>
                    <option value="<?= $y ?>" <?= (($_POST['year']??0)==$y)?'selected':'' ?>>Year <?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Phone Number <span class="req">*</span></label>
            <input type="text" name="phone" class="form-control"
                   placeholder="10-digit number e.g. 9876543210"
                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Department <span class="req">*</span></label>
            <select name="dept_id" class="form-control">
                <option value="">-- Select Department --</option>
                <?php while ($d = mysqli_fetch_assoc($depts)): ?>
                    <option value="<?= $d['dept_id'] ?>"
                        <?= (($_POST['dept_id']??0)==$d['dept_id'])?'selected':'' ?>>
                        <?= htmlspecialchars($d['dept_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Student</button>
        <a href="view_students.php" class="btn" style="background:#e8ecf0;color:#555;margin-left:8px;">Cancel</a>
    </form>
</div>

<?php page_footer(); ?>
