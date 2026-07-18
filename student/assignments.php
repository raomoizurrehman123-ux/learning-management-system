<?php
include "../auth/check.php";
include "../config/db.php";

/* ===== ROLE CHECK ===== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied");
}

$student_id = (int) $_SESSION['user']['id'];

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
if (!$course) die("Invalid course");

/* ===== HANDLE UPLOAD ===== */
if (isset($_POST['submit_assignment'])) {
    $assignment_id = (int) $_POST['assignment_id'];

    if (!empty($_FILES['file']['name'])) {
        $file = time() . "_" . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], "../uploads/" . $file);

        mysqli_query($conn,"
            INSERT INTO assignment_submissions (assignment_id, student_id, file)
            VALUES ($assignment_id, $student_id, '$file')
            ON DUPLICATE KEY UPDATE file='$file', submitted_at=NOW()
        ");
    }
}

/* ===== FETCH ASSIGNMENTS ===== */
$assignments = mysqli_query($conn,"
    SELECT 
        a.id,
        a.title,
        a.due_date,
        a.file AS instructor_file,
        s.file AS student_file,
        s.submitted_at
    FROM assignments a
    LEFT JOIN assignment_submissions s 
        ON s.assignment_id = a.id
        AND s.student_id = $student_id
    WHERE a.course_id = $course_id
    ORDER BY a.due_date ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assignments | Student</title>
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
<li class="nav-item"><a class="nav-link active" href="#">Assignments</a></li>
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

<h4 class="mb-4">Assignments – <?= htmlspecialchars($course['course_name']) ?></h4>

<div class="card">
<div class="table-responsive">
<table class="table table-striped table-assignments mb-0">
<thead>
<tr>
<th>#</th>
<th>Title</th>
<th>Due Date</th>
<th>Assignment</th>
<th>Your Submission</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($row=mysqli_fetch_assoc($assignments)): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= date("d M Y", strtotime($row['due_date'])) ?></td>
<td>
<?php if ($row['instructor_file']): ?>
<a href="../uploads/<?= urlencode($row['instructor_file']) ?>" class="btn btn-sm btn-download" download>
<i class="bi bi-download"></i> Download
</a>
<?php else: ?>
<span class="text-muted">No file</span>
<?php endif; ?>
</td>
<td>
<?php if ($row['student_file']): ?>
<span class="badge bg-success">Submitted</span><br>
<small><?= date("d M Y", strtotime($row['submitted_at'])) ?></small>
<?php else: ?>
<span class="badge bg-secondary">Not submitted</span>
<?php endif; ?>
</td>
<td>
<form method="post" enctype="multipart/form-data" class="d-flex gap-1">
<input type="hidden" name="assignment_id" value="<?= $row['id'] ?>">
<input type="file" name="file" class="form-control form-control-sm" required>
<button name="submit_assignment" class="btn btn-sm btn-upload">
Upload
</button>
</form>
</td>
</tr>
<?php endwhile; ?>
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
