<?php
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'instructor') {
    die("Access denied");
}

$instructor_id = $_SESSION['user']['id'];

if (!isset($_GET['course_id'])) {
    die("Course not selected");
}

$course_id = (int)$_GET['course_id'];

/* ===============================
   VERIFY COURSE BELONGS TO INSTRUCTOR
================================ */
$courseCheck = mysqli_query($conn,"
    SELECT c.course_name
    FROM course_assignments ca
    JOIN courses c ON ca.course_id = c.id
    WHERE ca.instructor_id = $instructor_id
      AND ca.course_id = $course_id
");

$course = mysqli_fetch_assoc($courseCheck);
if (!$course) {
    die("Unauthorized course access");
}

/* ==========================
   SAVE ATTENDANCE
========================== */
if (isset($_POST['save_attendance'])) {

    $date = date('Y-m-d');

    foreach ($_POST['status'] as $student_id => $status) {
        mysqli_query($conn,"
            INSERT INTO attendance (course_id, student_id, date, status)
            VALUES ($course_id, $student_id, '$date', '$status')
        ");
    }

    $success = "Attendance saved successfully";
}

/* ==========================
   FETCH STUDENTS (COURSE-WISE)
========================== */
$students = mysqli_query($conn,"
    SELECT u.id, u.name
    FROM users u
    JOIN courses c
      ON c.department_id = u.department_id
     AND c.semester_id   = u.semester_id
    WHERE u.role = 'student'
      AND c.id = $course_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance | <?= htmlspecialchars($course['course_name']) ?></title>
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
            <li class="nav-item"><a class="nav-link active" href="#">Attendance</a></li>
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

<h3 class="mb-2">Mark Attendance</h3>
<p class="text-muted mb-4">
Course: <strong><?= htmlspecialchars($course['course_name']) ?></strong>
</p>

<?php if (isset($success)) { ?>
<div class="alert alert-success"><?= $success ?></div>
<?php } ?>

<?php if (mysqli_num_rows($students) > 0) { ?>

<form method="post">

<div class="table-responsive">
<table class="table table-dark table-hover table-bordered align-middle">
<thead class="table-dark">
<tr>
<th>Student Name</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php while ($s = mysqli_fetch_assoc($students)) { ?>
<tr>
<td><?= htmlspecialchars($s['name']) ?></td>
<td>
<select name="status[<?= $s['id'] ?>]" class="form-select form-select-sm w-50">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<button class="btn btn-primary mt-3" name="save_attendance">
Save Attendance
</button>

</form>

<?php } else { ?>

<div class="alert alert-warning mt-3">
No students found for this course
</div>

<?php } ?>

</div>
</div>

</div>

<!-- ===== FOOTER ===== -->
<footer class="footer mt-auto">&copy; <?= date("Y") ?> StudyNest. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
