<?php
include "../auth/check.php";
include "../config/db.php";

/* ===== ROLE CHECK ===== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied");
}

$student_id = (int)$_SESSION['user']['id'];

/* ===== COURSE ID CHECK ===== */
if (!isset($_GET['course'])) {
    die("Course not specified");
}

$course_id = (int)$_GET['course'];

/* ===== FETCH COURSE NAME ===== */
$course_q = mysqli_query($conn,"
    SELECT course_name
    FROM courses
    WHERE id = $course_id
");

$course = mysqli_fetch_assoc($course_q);
if (!$course) {
    die("Invalid course");
}

/* ===== FETCH ATTENDANCE ===== */
$attendance = mysqli_query($conn,"
    SELECT date, status
    FROM attendance
    WHERE student_id = $student_id
      AND course_id  = $course_id
    ORDER BY date DESC
");

/* ===== SUMMARY ===== */
$total_classes = 0;
$present = 0;
mysqli_data_seek($attendance,0);
while($row = mysqli_fetch_assoc($attendance)){
    $total_classes++;
    if($row['status'] === 'Present'){
        $present++;
    }
}
$percentage = ($total_classes > 0)
    ? round(($present / $total_classes) * 100, 2)
    : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance | Student</title>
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
            <li class="nav-item"><a class="nav-link active" href="#">Attendance</a></li>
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

<h4 class="mb-4">Attendance – <?= htmlspecialchars($course['course_name']) ?></h4>

<!-- ===== SUMMARY CARDS ===== -->
<div class="row mb-4 g-4">
<div class="col-md-4">
<div class="card text-center bg-primary text-white">
<div class="card-body">
<h3><?= $total_classes ?></h3>
<p>Total Classes</p>
</div>
</div>
</div>
<div class="col-md-4">
<div class="card text-center bg-success text-white">
<div class="card-body">
<h3><?= $present ?></h3>
<p>Present</p>
</div>
</div>
</div>
<div class="col-md-4">
<div class="card text-center bg-warning text-white">
<div class="card-body">
<h3><?= $percentage ?>%</h3>
<p>Attendance %</p>
</div>
</div>
</div>
</div>

<!-- ===== ATTENDANCE TABLE ===== -->
<div class="card">
<div class="card-header fw-bold">Attendance Record</div>
<div class="table-responsive">
<table class="table table-striped table-attendance mb-0">
<thead>
<tr>
<th>#</th>
<th>Date</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php
$i=1;
mysqli_data_seek($attendance,0);
if(mysqli_num_rows($attendance)>0):
while($row = mysqli_fetch_assoc($attendance)):
?>
<tr>
<td><?= $i++ ?></td>
<td><?= date("d M Y", strtotime($row['date'])) ?></td>
<td>
<span class="badge <?= ($row['status']=='Present')?'badge-present':'badge-absent' ?>">
<?= $row['status'] ?>
</span>
</td>
</tr>
<?php endwhile; else: ?>
<tr>
<td colspan="3" class="text-center text-danger fw-bold">No attendance record found</td>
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
