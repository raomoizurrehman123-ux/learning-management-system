<?php
include "../auth/check.php";
include "../config/db.php";

/* ===== ROLE CHECK ===== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied");
}

$student_id = (int) $_SESSION['user']['id'];

/* ===== COURSE ID CHECK ===== */
if (!isset($_GET['course'])) {
    die("Course not specified");
}

$course_id = (int) $_GET['course'];

/* ===== FETCH COURSE ===== */
$course_q = mysqli_query($conn,"
    SELECT course_name
    FROM courses
    WHERE id = $course_id
");

$course = mysqli_fetch_assoc($course_q);
if (!$course) {
    die("Invalid course");
}

/* ===== FETCH GRADES ===== */
$grades = mysqli_query($conn,"
    SELECT component, marks
    FROM grades
    WHERE student_id = $student_id
      AND course_id  = $course_id
");

/* ===== CALCULATIONS ===== */
$total = 0;
$count = 0;
mysqli_data_seek($grades,0);
while($g = mysqli_fetch_assoc($grades)){
    $total += (int)$g['marks'];
    $count++;
}

$average = ($count > 0) ? round($total / $count, 2) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Grades | Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/o.css">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php"><i class="bi bi-mortarboard-fill"></i> StudyNest</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#studentNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="studentNavbar">
        <ul class="navbar-nav ms-auto gap-lg-3 mt-3 mt-lg-0 align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
            <li class="nav-item"><a class="nav-link active" href="#">Grades</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications.php">Notifications</a></li>
            <li class="nav-item">
                <form action="../auth/logout.php" method="post" class="d-inline">
                    <button type="submit" class="btn btn-logout btn-sm px-3">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>
</nav>

<div class="container my-4">

<h4 class="mb-4">Grades – <?= htmlspecialchars($course['course_name']) ?></h4>

<!-- ===== SUMMARY CARDS ===== -->
<div class="row mb-4 g-4">
<div class="col-md-6">
<div class="card text-center bg-primary text-white">
<div class="card-body">
<h3><?= $count ?></h3>
<p>Total Components</p>
</div>
</div>
</div>
<div class="col-md-6">
<div class="card text-center bg-success text-white">
<div class="card-body">
<h3><?= $average ?></h3>
<p>Average Marks</p>
</div>
</div>
</div>
</div>

<!-- ===== GRADES TABLE ===== -->
<div class="card">
<div class="card-header fw-bold">Grade Details</div>
<div class="table-responsive">
<table class="table table-striped table-grades mb-0">
<thead>
<tr>
<th>#</th>
<th>Component</th>
<th>Marks</th>
</tr>
</thead>
<tbody>
<?php
$i=1;
mysqli_data_seek($grades,0);
if(mysqli_num_rows($grades)>0):
while($row = mysqli_fetch_assoc($grades)):
?>
<tr>
<td><?= $i++ ?></td>
<td class="text-capitalize"><?= htmlspecialchars($row['component']) ?></td>
<td><?= $row['marks'] ?></td>
</tr>
<?php endwhile; else: ?>
<tr>
<td colspan="3" class="text-center text-danger fw-bold">No grades uploaded yet</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

</div>

<!-- ===== FOOTER ===== -->
<footer class="footer text-center mt-auto">
<p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
