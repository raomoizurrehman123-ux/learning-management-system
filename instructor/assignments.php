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

/* =========================
   ADD ASSIGNMENT
========================= */
if (isset($_POST['add_assignment'])) {

    $title    = $_POST['title'];
    $due_date = $_POST['due_date'];

    $fileName = null;

    if (!empty($_FILES['file']['name'])) {
        $folder = "../uploads/assignments/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], $folder . $fileName);
    }

    mysqli_query($conn,"
        INSERT INTO assignments (course_id, title, due_date, file)
        VALUES ($course_id, '$title', '$due_date', '$fileName')
    ");

    $success = "Assignment added successfully";
}

/* =========================
   FETCH ASSIGNMENTS
========================= */
$assignments = mysqli_query($conn,"
    SELECT * FROM assignments
    WHERE course_id = $course_id
    ORDER BY due_date ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Assignments | <?= htmlspecialchars($course['course_name']) ?></title>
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
            <li class="nav-item"><a class="nav-link active" href="#">Assignments</a></li>
            <li class="nav-item">
                <a class="btn btn-logout btn-sm px-3" href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
        </ul>
    </div>
</div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<div class="container my-5 flex-grow-1">

<h3>Assignments</h3>
<p class="text-muted mb-4">
Course: <strong><?= htmlspecialchars($course['course_name']) ?></strong>
</p>

<?php if (isset($success)) { ?>
<div class="alert alert-success"><?= $success ?></div>
<?php } ?>

<!-- ===== ADD ASSIGNMENT FORM ===== -->
<div class="card shadow mb-4">
<div class="card-body">

<form method="post" enctype="multipart/form-data" class="row g-3">

<div class="col-md-4">
<label class="form-label">Assignment Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="col-md-3">
<label class="form-label">Due Date</label>
<input type="date" name="due_date" class="form-control" required>
</div>

<div class="col-md-3">
<label class="form-label">Assignment File</label>
<input type="file" name="file" class="form-control">
</div>

<div class="col-md-2 d-flex align-items-end">
<button name="add_assignment" class="btn btn-warning w-100">Add</button>
</div>

</form>
</div>
</div>

<!-- ===== ASSIGNMENT LIST ===== -->
<div class="card shadow">
<div class="card-body">

<?php if (mysqli_num_rows($assignments) > 0) { ?>

<div class="table-responsive">
<table class="table table-dark table-hover table-bordered text-center align-middle">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Title</th>
<th>Due Date</th>
<th>File</th>
</tr>
</thead>

<tbody>
<?php $i=1; while ($a = mysqli_fetch_assoc($assignments)) { ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($a['title']) ?></td>
<td><?= $a['due_date'] ?></td>
<td>
<?php if ($a['file']) { ?>
<a href="../uploads/assignments/<?= $a['file'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
<?php } else { ?>
<span class="text-muted">No file</span>
<?php } ?>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<?php } else { ?>
<div class="alert alert-info">No assignments added yet</div>
<?php } ?>

</div>
</div>
</div>

<footer class="footer mt-auto">&copy; <?= date("Y") ?> StudyNest. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
