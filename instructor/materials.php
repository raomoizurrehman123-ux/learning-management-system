<?php
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'instructor') {
    die("Access denied");
}

$instructor_id = (int) $_SESSION['user']['id'];

/* =========================
   FETCH ASSIGNED COURSES
========================= */
$courses = mysqli_query($conn, "
    SELECT c.id, c.course_name
    FROM course_assignments ca
    JOIN courses c ON ca.course_id = c.id
    WHERE ca.instructor_id = $instructor_id
");

/* =========================
   UPLOAD STUDY MATERIAL
========================= */
if (isset($_POST['upload'])) {

    $course_id = (int) $_POST['course_id'];
    $title     = mysqli_real_escape_string($conn, $_POST['title']);

    $file = $_FILES['file']['name'];
    $tmp  = $_FILES['file']['tmp_name'];

    $folder = "../uploads/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $newFile = time() . "_" . basename($file);
    move_uploaded_file($tmp, $folder . $newFile);

    mysqli_query($conn, "
        INSERT INTO study_material (course_id, title, file, uploaded_by)
        VALUES ($course_id, '$title', '$newFile', $instructor_id)
    ");

    $success = "Study material uploaded successfully";
}

/* =========================
   FETCH MATERIALS (COURSE-WISE)
========================= */
$materials = null;
$course_id = null;

if (isset($_GET['course_id']) && is_numeric($_GET['course_id'])) {
    $course_id = (int) $_GET['course_id'];

    $materials = mysqli_query($conn, "
        SELECT *
        FROM study_material
        WHERE course_id = $course_id
        ORDER BY created_at DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Study Material | Instructor</title>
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
            <li class="nav-item"><a class="nav-link active" href="#">Materials</a></li>
            <li class="nav-item">
                <a class="btn btn-logout btn-sm px-3" href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
        </ul>
    </div>
</div>
</nav>

<div class="container my-5 flex-grow-1">

<h3>Study Material</h3>

<?php if (isset($success)) { ?>
<div class="alert alert-success"><?= $success ?></div>
<?php } ?>

<?php if (!$course_id) { ?>
<h5 class="mb-3">Your Courses</h5>
<div class="row">
<?php while ($c = mysqli_fetch_assoc($courses)) { ?>
<div class="col-md-4 mb-3">
    <div class="card border-info h-100">
        <div class="card-body text-center">
            <h5 class="card-title"><?= htmlspecialchars($c['course_name']) ?></h5>
            <a href="materials.php?course_id=<?= $c['id'] ?>" class="btn btn-info mt-3">View Materials</a>
        </div>
    </div>
</div>
<?php } ?>
</div>

<?php } else { ?>

<!-- UPLOAD FORM -->
<form method="post" enctype="multipart/form-data" class="row g-3 mb-4">
<input type="hidden" name="course_id" value="<?= $course_id ?>">

<div class="col-md-5">
<label class="form-label">Material Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="col-md-5">
<label class="form-label">Upload File</label>
<input type="file" name="file" class="form-control" required>
</div>

<div class="col-md-2 d-flex align-items-end">
<button name="upload" class="btn btn-info w-100">Upload</button>
</div>
</form>

<!-- MATERIAL LIST -->
<?php if ($materials && mysqli_num_rows($materials) > 0) { ?>
<div class="table-responsive">
<table class="table table-dark table-hover table-bordered text-center align-middle">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Title</th>
<th>File</th>
<th>Uploaded</th>
</tr>
</thead>
<tbody>
<?php $i=1; while ($m = mysqli_fetch_assoc($materials)) { ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($m['title']) ?></td>
<td>
<a href="../uploads/<?= $m['file'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">View / Download</a>
</td>
<td><?= $m['created_at'] ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php } else { ?>
<div class="alert alert-info">No study material uploaded for this course</div>
<?php } ?>

<?php } ?>

</div>

<footer class="footer mt-auto">&copy; <?= date("Y") ?> StudyNest. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
