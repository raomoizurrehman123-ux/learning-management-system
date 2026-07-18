<?php
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'instructor') {
    die("Access denied");
}

$course_id  = (int) ($_GET['course'] ?? 0);
$student_id = (int) ($_GET['student'] ?? 0);

if (!$course_id || !$student_id) {
    die("Invalid request");
}

/* ==========================
   FETCH STUDENT
========================== */
$student_q = mysqli_query($conn, "SELECT name FROM users WHERE id = $student_id");
$student = mysqli_fetch_assoc($student_q);

/* ==========================
   ADD MARKS
========================== */
if (isset($_POST['save_marks'])) {

    $component    = mysqli_real_escape_string($conn, $_POST['component']);
    $component_no = (int) $_POST['component_no'];
    $marks        = (int) $_POST['marks'];

    mysqli_query($conn, "
        INSERT INTO grades (course_id, student_id, component, component_no, marks)
        VALUES ($course_id, $student_id, '$component', $component_no, $marks)
    ");

    $success = "Marks added successfully";
}

/* ==========================
   DELETE MARKS
========================== */
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    mysqli_query($conn, "
        DELETE FROM grades WHERE id = $delete_id
    ");

    header("Location: grade_entry.php?course=$course_id&student=$student_id");
    exit;
}

/* ==========================
   FETCH SINGLE RECORD FOR EDIT
========================== */
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];

    $edit_q = mysqli_query($conn, "
        SELECT * FROM grades WHERE id = $edit_id
    ");
    $edit_data = mysqli_fetch_assoc($edit_q);
}

/* ==========================
   UPDATE MARKS
========================== */
if (isset($_POST['update_marks'])) {

    $id           = (int) $_POST['id'];
    $component    = mysqli_real_escape_string($conn, $_POST['component']);
    $component_no = (int) $_POST['component_no'];
    $marks        = (int) $_POST['marks'];

    mysqli_query($conn, "
        UPDATE grades
        SET component='$component',
            component_no=$component_no,
            marks=$marks
        WHERE id=$id
    ");

    header("Location: grade_entry.php?course=$course_id&student=$student_id");
    exit;
}

/* ==========================
   FETCH ALL MARKS
========================== */
$marks_q = mysqli_query($conn, "
    SELECT * FROM grades
    WHERE course_id = $course_id
    AND student_id = $student_id
    ORDER BY component, component_no
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Grade Entry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/l.css">
</head>

<body class="d-flex flex-column min-vh-100">

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg">
<div class="container">
    <a class="navbar-brand text-white fw-bold" href="dashboard.php"><i class="bi bi-mortarboard-fill"></i> StudyNest</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon" style="filter:invert(1);"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center gap-3">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="courses.php">My Courses</a></li>
            <li class="nav-item"><a class="nav-link active" href="#">Grades</a></li>
            <li class="nav-item">
                <a class="btn btn-logout btn-sm px-3" href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
        </ul>
    </div>
</div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<div class="container my-5 flex-grow-1">
<div class="card">
<div class="card-body">

<h4>Grade Entry</h4>
<p><strong>Student:</strong> <?= htmlspecialchars($student['name']) ?></p>

<?php if (isset($success)) { ?>
<div class="alert alert-success"><?= $success ?></div>
<?php } ?>

<!-- ======================
     ADD / EDIT FORM
====================== -->
<form method="post" class="row g-3 mb-4">

<input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">

<div class="col-md-4">
<label>Component</label>
<select name="component" class="form-select" required>
    <?php
    $components = ['quiz','assignment','project'];
    foreach ($components as $c) {
        $selected = ($edit_data && $edit_data['component']==$c) ? 'selected' : '';
        echo "<option value='$c' $selected>".ucfirst($c)."</option>";
    }
    ?>
</select>
</div>

<div class="col-md-4">
<label>Component No</label>
<input type="number" name="component_no" class="form-control"
value="<?= $edit_data['component_no'] ?? '' ?>" required>
</div>

<div class="col-md-4">
<label>Marks</label>
<input type="number" name="marks" class="form-control"
value="<?= $edit_data['marks'] ?? '' ?>" required>
</div>

<div class="col-12">
<?php if ($edit_data) { ?>
<button name="update_marks" class="btn btn-warning"> Update Marks</button>
<a href="grade_entry.php?course=<?= $course_id ?>&student=<?= $student_id ?>"
   class="btn btn-secondary">Cancel</a>
<?php } else { ?>
<button name="save_marks" class="btn btn-success"> Save Marks</button>
<?php } ?>
</div>

</form>

<!-- ======================
     MARKS TABLE
====================== -->
<h5> Recorded Marks</h5>

<?php if (mysqli_num_rows($marks_q) > 0) { ?>

<div class="table-responsive">
<table class="table table-dark table-hover table-bordered text-center align-middle">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Component</th>
    <th>No</th>
    <th>Marks</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
<?php $i=1; while ($m = mysqli_fetch_assoc($marks_q)) { ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= ucfirst($m['component']) ?></td>
    <td><?= $m['component_no'] ?></td>
    <td><?= $m['marks'] ?></td>
    <td>
        <a href="grade_entry.php?course=<?= $course_id ?>&student=<?= $student_id ?>&edit=<?= $m['id'] ?>"
           class="btn btn-sm btn-warning">Edit</a>

        <a href="grade_entry.php?course=<?= $course_id ?>&student=<?= $student_id ?>&delete=<?= $m['id'] ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Delete this record?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<?php } else { ?>
<div class="alert alert-info">No marks added yet.</div>
<?php } ?>

</div>
</div>
</div>

<footer class="footer mt-auto">&copy; <?= date("Y") ?> StudyNest. All rights reserved.</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
