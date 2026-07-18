<?php 
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

/* ================= ADD / UPDATE ================= */
if (isset($_POST['save'])) {
    $id   = $_POST['id'] ?? '';
    $name = trim($_POST['name']);

    if ($name != '') {
        if ($id == '') {
            mysqli_query($conn,
                "INSERT INTO departments (name) VALUES ('$name')"
            );
        } else {
            mysqli_query($conn,
                "UPDATE departments SET name='$name' WHERE id=".(int)$id
            );
        }
    }
    header("Location: departments.php");
    exit;
}

/* ================= DELETE ================= */
if (isset($_GET['delete'])) {
    mysqli_query($conn,
        "DELETE FROM departments WHERE id=".(int)$_GET['delete']
    );
    header("Location: departments.php");
    exit;
}

/* ================= EDIT FETCH ================= */
$edit = null;
if (isset($_GET['edit'])) {
    $res = mysqli_query($conn,
        "SELECT * FROM departments WHERE id=".(int)$_GET['edit']
    );
    $edit = mysqli_fetch_assoc($res);
}

/* ================= FETCH ALL ================= */
$departments = mysqli_query($conn,
    "SELECT * FROM departments ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Departments | StudyNest</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="../assets/css/m.css">

<style>
/* Flex layout to push footer to bottom */
html, body {
    height: 100%;
    margin: 0;
}

body {
    display: flex;
    flex-direction: column;
}

.container {
    flex: 1 0 auto; /* Grow and take available space */
}

.footer {
    flex-shrink: 0; /* Footer stays at bottom */
}
</style>
</head>

<body class="bg-gray-900 text-white">

<!-- ===== RESPONSIVE NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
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
            <li class="nav-item"><a class="nav-link active" href="departments.php">Departments</a></li>
            <li class="nav-item"><a class="nav-link" href="sessions.php">Session</a></li>
            <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications.php">Notifications</a></li>
            <li class="nav-item">
                <form action="../auth/logout.php" method="post" class="d-inline">
                    <button type="submit" class="btn btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>

</div>
</nav>

<div class="container my-5">

<h3 class="fw-bold mb-4"><?= $edit ? 'Edit Department' : 'Add Department' ?></h3>

<!-- ===== FORM CARD ===== -->
<div class="card dark-card mb-5">
<div class="card-body">
<form method="post" class="row g-3">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <div class="col-md-8">
        <input type="text"
               class="form-control"
               name="name"
               placeholder="Department Name"
               value="<?= htmlspecialchars($edit['name'] ?? '') ?>"
               required>
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <button name="save" class="btn btn-primary mt-4">
            <?= $edit ? 'Update Department' : 'Add Department' ?>
        </button>
    </div>
</form>
</div>
</div>

<!-- ===== TABLE ===== -->
<div class="card dark-card">
<div class="card-header">Department List</div>

<div class="table-responsive">
<table class="table table-hover table-dark mb-0 align-middle">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php while($d = mysqli_fetch_assoc($departments)): ?>
<tr>
<td><?= $d['id'] ?></td>
<td><?= htmlspecialchars($d['name']) ?></td>
<td>
<a href="?edit=<?= $d['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="?delete=<?= $d['id'] ?>"
   class="btn btn-sm btn-danger"
   onclick="return confirm('Delete department?')">
Delete
</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div>

<!-- ===== FOOTER ===== -->
<footer class="footer text-center text-white bg-dark py-3">
  <p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
