<?php
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'instructor') {
    die("Access denied");
}

$instructor_id = (int) $_SESSION['user']['id'];

/* ==========================
   FETCH ASSIGNED COURSES
========================== */
$courses = mysqli_query($conn, "
    SELECT c.id, c.course_name
    FROM course_assignments ca
    JOIN courses c ON ca.course_id = c.id
    WHERE ca.instructor_id = $instructor_id
");

/* ==========================
   FETCH STUDENTS (COURSE-WISE)
========================== */
$students  = null;
$course_id = null;
if (isset($_GET['course_id']) && is_numeric($_GET['course_id'])) {

    $course_id = (int) $_GET['course_id'];
    $students = mysqli_query($conn, "
        SELECT u.id, u.name
        FROM users u
        JOIN courses c ON c.id = $course_id
        WHERE u.role = 'student'
        AND u.semester_id = c.semester_id
    ");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Grades | Instructor</title>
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

<div class="container my-5 flex-grow-1">
<div class="card">
<div class="card-body">

<h4 class="mb-4">Grade Management</h4>

<!-- ======================
     COURSE LIST (BUTTONS)
====================== -->
<?php if (!$course_id) { ?>
<h6 class="mb-3">Your Courses</h6>
<div class="row">
<?php while ($c = mysqli_fetch_assoc($courses)) { ?>
    <div class="col-md-4 mb-3">
        <div class="card h-100 text-center">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($c['course_name']) ?></h5>
                <a href="grades.php?course_id=<?= $c['id'] ?>" class="btn btn-success mt-3">
                   Manage Grades
                </a>
            </div>
        </div>
    </div>
<?php } ?>
</div>
<?php } else { ?>
<!-- ======================
     STUDENT LIST
====================== -->
<?php if ($students && mysqli_num_rows($students) > 0): ?>

<div class="table-responsive">
<table class="table table-dark table-hover table-bordered text-center align-middle">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Student Name</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php $i=1; while ($s = mysqli_fetch_assoc($students)) { ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td>
        <a href="grade_entry.php?course=<?= $course_id ?>&student=<?= $s['id'] ?>" class="btn btn-success btn-sm">
           Add / Update Grade
        </a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<?php else: ?>
<div class="alert alert-warning">No students found for this course.</div>
<?php endif; ?>

<?php } ?>

</div>
</div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer mt-auto">&copy; <?= date("Y") ?> StudyNest. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
