<?php
include "../auth/check.php";
include "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    die("Access denied");
}

$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
if (!$course_id) {
    die("Invalid course");
}

/* =========================
   FETCH ASSIGNMENT SUBMISSIONS
========================= */
$sql = "
    SELECT 
        a.title AS assignment_title,
        u.name AS student_name,
        s.file,
        s.submitted_at
    FROM assignment_submissions s
    JOIN assignments a ON a.id = s.assignment_id
    JOIN users u ON u.id = s.student_id
    WHERE a.course_id = $course_id
    ORDER BY s.submitted_at DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Assignment Submissions</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/l.css">
</head>

<body class="d-flex flex-column min-vh-100">

<!-- NAVBAR -->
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
            <li class="nav-item"><a class="nav-link active" href="#">Submission</a></li>
            <li class="nav-item">
                <a class="btn btn-logout btn-sm px-3" href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
        </ul>
    </div>
</div>
</nav>

<div class="container my-5 flex-grow-1">

<h4>Student Assignment Submissions</h4>

<?php if (mysqli_num_rows($result) > 0): ?>

<div class="table-responsive">
<table class="table table-dark table-hover table-bordered text-center align-middle">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Assignment</th>
    <th>Student</th>
    <th>File</th>
    <th>Submitted At</th>
</tr>
</thead>
<tbody>
<?php $i=1; while ($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($row['assignment_title']) ?></td>
    <td><?= htmlspecialchars($row['student_name']) ?></td>
    <td>
        <a href="../uploads/<?= $row['file'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">View / Download</a>
    </td>
    <td><?= $row['submitted_at'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<?php else: ?>
<div class="alert alert-info mt-3">
No assignment submissions found for this course.
</div>
<?php endif; ?>

</div>

<footer class="footer mt-auto">&copy; <?= date("Y") ?> StudyNest. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
