<?php
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

/* ================= ADD COURSE ================= */
if (isset($_POST['add_course'])) {
    $name     = trim($_POST['course_name']);
    $dept     = (int)$_POST['department'];
    $semester = (int)$_POST['semester'];

    if ($name && $dept && $semester) {
        mysqli_query($conn,"
            INSERT INTO courses (course_name, department_id, semester_id)
            VALUES ('$name', $dept, $semester)
        ");
    }
    header("Location: courses.php");
    exit;
}

/* ================= ASSIGN COURSE ================= */
if (isset($_POST['assign_course'])) {
    $course     = (int)$_POST['course'];
    $instructor = (int)$_POST['instructor'];
    $session    = (int)$_POST['session'];

    mysqli_query($conn,"
        INSERT INTO course_assignments (course_id, instructor_id, session_id)
        VALUES ($course, $instructor, $session)
    ");
    header("Location: courses.php");
    exit;
}

/* ================= DELETE ================= */
if (isset($_GET['delete'])) {
    mysqli_query($conn,"
        DELETE FROM course_assignments WHERE id=".(int)$_GET['delete']
    );
    header("Location: courses.php");
    exit;
}

/* ================= FETCH DATA ================= */
$departments = mysqli_query($conn,"SELECT * FROM departments");
$sessions    = mysqli_query($conn,"SELECT * FROM sessions WHERE is_active=1");
$semesters   = mysqli_query($conn,"
    SELECT sm.id, sm.name, s.name AS session_name
    FROM semesters sm
    JOIN sessions s ON s.id = sm.session_id
");
$courses     = mysqli_query($conn,"
    SELECT c.id, c.course_name, sm.name AS semester
    FROM courses c
    JOIN semesters sm ON sm.id = c.semester_id
");
$instructors = mysqli_query($conn,"SELECT id, name FROM users WHERE role='instructor'");
$assigned    = mysqli_query($conn,"
    SELECT ca.id, c.course_name, u.name AS instructor, s.name AS session_name
    FROM course_assignments ca
    JOIN courses c ON c.id = ca.course_id
    JOIN users u ON u.id = ca.instructor_id
    JOIN sessions s ON s.id = ca.session_id
    ORDER BY ca.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Courses | StudyNest</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/m.css">
</head>

<body class="admin-page">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container-fluid">

    <a class="navbar-brand" href="#">
        <i class="bi bi-mortarboard-fill"></i> StudyNest
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto gap-lg-3 mt-3 mt-lg-0 align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="departments.php">Departments</a></li>
            <li class="nav-item"><a class="nav-link" href="sessions.php">Session</a></li>
            <li class="nav-item"><a class="nav-link active" href="courses.php">Courses</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications.php">Notifications</a></li>
            <li class="nav-item">
                <form action="../auth/logout.php" method="post" class="d-inline">
                    <button type="submit" class="btn btn-logout px-3">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>

</div>
</nav>

<div class="container my-4">

<h4 class="page-title mb-3">Course Management</h4>

<!-- ADD COURSE -->
<div class="card dark-card mb-4 p-4">
<h5 class="card-title mb-3">Add Course</h5>
<form method="post" class="row g-3">
    <div class="col-md-4">
        <input type="text" class="form-control" name="course_name" placeholder="Course Name" required>
    </div>
    <div class="col-md-4">
        <select name="department" class="form-select" required>
            <option value="">Select Department</option>
            <?php while($d=mysqli_fetch_assoc($departments)): ?>
            <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="col-md-4">
        <select name="semester" class="form-select" required>
            <option value="">Select Semester</option>
            <?php while($sm=mysqli_fetch_assoc($semesters)): ?>
            <option value="<?= $sm['id'] ?>"><?= $sm['name'] ?> (<?= $sm['session_name'] ?>)</option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="col-12">
        <button name="add_course" class="btn btn-add">Add Course</button>
    </div>
</form>
</div>

<!-- ASSIGN COURSE -->
<div class="card dark-card mb-4 p-4">
<h5 class="card-title mb-3">Assign Course</h5>
<form method="post" class="row g-3">
    <div class="col-md-4">
        <select name="course" class="form-select" required>
            <option value="">Select Course</option>
            <?php mysqli_data_seek($courses,0); while($c=mysqli_fetch_assoc($courses)): ?>
            <option value="<?= $c['id'] ?>"><?= $c['course_name'] ?> — <?= $c['semester'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="col-md-4">
        <select name="instructor" class="form-select" required>
            <option value="">Select Instructor</option>
            <?php while($i=mysqli_fetch_assoc($instructors)): ?>
            <option value="<?= $i['id'] ?>"><?= $i['name'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="col-md-4">
        <select name="session" class="form-select" required>
            <option value="">Select Session</option>
            <?php while($s=mysqli_fetch_assoc($sessions)): ?>
            <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="col-12">
        <button name="assign_course" class="btn btn-success">Assign Course</button>
    </div>
</form>
</div>

<!-- ASSIGNED COURSES -->
<div class="card dark-card p-4">
<h5 class="card-title mb-3">Assigned Courses</h5>
<div class="table-responsive">
<table class="table table-dark table-striped align-middle mb-0 table-hover">
<thead>
<tr>
<th>Course</th>
<th>Instructor</th>
<th>Session</th>
<th width="120">Action</th>
</tr>
</thead>
<tbody>
<?php while($a=mysqli_fetch_assoc($assigned)): ?>
<tr>
<td><?= htmlspecialchars($a['course_name']) ?></td>
<td><?= htmlspecialchars($a['instructor']) ?></td>
<td><?= htmlspecialchars($a['session_name']) ?></td>
<td>
<a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-danger"
   onclick="return confirm('Remove assignment?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div>

<footer class="footer text-center py-3">
    <p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
