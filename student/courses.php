<?php
include "../auth/check.php";
include "../config/db.php";

/* ===== ROLE CHECK ===== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied");
}

$student_id = (int) $_SESSION['user']['id'];

/* ===== GET STUDENT DEPARTMENT & SEMESTER ===== */
$user_q = mysqli_query($conn, "
    SELECT department_id, semester_id
    FROM users
    WHERE id = $student_id
");
$user = mysqli_fetch_assoc($user_q);
$department_id = (int)$user['department_id'];
$semester_id   = (int)$user['semester_id'];

/* ===== FETCH STUDENT COURSES ===== */
$sql = "
    SELECT
        c.id AS course_id,
        c.course_name,
        d.name AS department,
        sem.name AS semester
    FROM courses c
    JOIN departments d ON d.id = c.department_id
    JOIN semesters sem ON sem.id = c.semester_id
    WHERE c.department_id = $department_id
      AND c.semester_id   = $semester_id
";
$result = mysqli_query($conn, $sql);
if (!$result) die("SQL Error: " . mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Courses | Student</title>
<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/o.css">

</head>
<body class="d-flex flex-column min-vh-100">

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php"><i class="bi bi-mortarboard-fill"></i> StudyNest</a>

    <!-- TOGGLER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#studentNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="studentNavbar">
        <ul class="navbar-nav ms-auto gap-lg-3 mt-3 mt-lg-0 align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link active" href="#">Courses</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications.php">Notifications</a></li>
            <li class="nav-item">
                <form action="../auth/logout.php" method="post" class="d-inline">
                    <button type="submit" class="btn btn-logout btn-sm px-3">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
</nav>

<!-- ===== CONTENT ===== -->
<div class="container">

<h3 class="fw-bold mb-4">My Active Courses</h3>

<div class="row g-4">
<?php if (mysqli_num_rows($result) > 0): ?>
    <?php $i = 0; while ($row = mysqli_fetch_assoc($result)): $i++; ?>
        <?php 
            $bgClass = "bg-course-" . (($i % 5) == 0 ? 5 : $i % 5); 
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-course <?= $bgClass ?> shadow-sm">
                <div class="card-body">
                    <h5 class="card-title course-name"><?= htmlspecialchars($row['course_name']) ?></h5>
                    <p class="mb-3"><?= htmlspecialchars($row['department']) ?> – <?= htmlspecialchars($row['semester']) ?></p>
                    <div class="course-actions d-flex flex-wrap">
                        <a href="attendance.php?course=<?= $row['course_id'] ?>" class="btn btn-sm btn-light"><i class="bi bi-journal-check"></i> Attendance</a>
                        <a href="grades.php?course=<?= $row['course_id'] ?>" class="btn btn-sm btn-light"><i class="bi bi-award"></i> Grades</a>
                        <a href="materials.php?course=<?= $row['course_id'] ?>" class="btn btn-sm btn-light"><i class="bi bi-file-earmark-text"></i> Materials</a>
                        <a href="assignments.php?course=<?= $row['course_id'] ?>" class="btn btn-sm btn-light"><i class="bi bi-pencil-square"></i> Assignments</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="col-12">
        <div class="alert alert-danger text-center fw-bold">
            No active courses found
        </div>
    </div>
<?php endif; ?>
</div>

</div>

<!-- ===== FOOTER ===== -->
<footer class="footer text-center py-3 mt-auto">
  <p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
