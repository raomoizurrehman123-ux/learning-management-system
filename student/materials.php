<?php
include "../auth/check.php";
include "../config/db.php";

/* ===== ROLE CHECK ===== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied");
}

$student_id = (int) $_SESSION['user']['id'];

/* ===== COURSE CHECK ===== */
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

/* ===== FETCH MATERIALS ===== */
$materials = mysqli_query($conn,"
    SELECT 
        m.title,
        m.file,
        m.created_at,
        u.name AS instructor
    FROM study_material m
    LEFT JOIN users u ON u.id = m.uploaded_by
    WHERE m.course_id = $course_id
    ORDER BY m.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Study Materials | Student</title>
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
            <li class="nav-item"><a class="nav-link active" href="#">Materials</a></li>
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

<h4 class="mb-4">Study Materials – <?= htmlspecialchars($course['course_name']) ?></h4>

<div class="card">
<div class="table-responsive">
<table class="table table-striped table-materials mb-0">
<thead>
<tr>
<th>#</th>
<th>Title</th>
<th>Uploaded By</th>
<th>Date</th>
<th>File</th>
</tr>
</thead>
<tbody>
<?php
$i = 1;
if(mysqli_num_rows($materials) > 0):
while($row = mysqli_fetch_assoc($materials)):
?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= htmlspecialchars($row['instructor'] ?? 'Instructor') ?></td>
<td><?= date("d M Y", strtotime($row['created_at'])) ?></td>
<td>
<a href="../uploads/<?= urlencode($row['file']) ?>" class="btn btn-sm btn-download" download>
<i class="bi bi-download"></i> Download
</a>
</td>
</tr>
<?php endwhile; else: ?>
<tr>
<td colspan="5" class="text-center text-danger fw-bold">
No study materials uploaded yet
</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

</div>

<footer class="footer text-center mt-auto">
<p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
