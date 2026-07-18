<?php
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

/* ===== ADD / UPDATE ===== */
if (isset($_POST['save'])) {
    $id   = $_POST['id'] ?? '';
    $name = trim($_POST['name']);

    if ($name != '') {
        if ($id == '') {
            mysqli_query($conn,
                "INSERT INTO sessions (name) VALUES ('$name')"
            );
        } else {
            mysqli_query($conn,
                "UPDATE sessions SET name='$name' WHERE id=".(int)$id
            );
        }
    }
    header("Location: sessions.php");
    exit;
}

/* ===== DELETE ===== */
if (isset($_GET['delete'])) {
    mysqli_query($conn,
        "DELETE FROM sessions WHERE id=".(int)$_GET['delete']
    );
    header("Location: sessions.php");
    exit;
}

/* ===== EDIT ===== */
$edit = null;
if (isset($_GET['edit'])) {
    $res = mysqli_query($conn,
        "SELECT * FROM sessions WHERE id=".(int)$_GET['edit']
    );
    $edit = mysqli_fetch_assoc($res);
}

/* ===== FETCH ===== */
$sessions = mysqli_query($conn,
    "SELECT * FROM sessions ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sessions | StudyNest</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="../assets/css/m.css">

<style>
/* Navbar specific */
.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3E%3Cpath stroke='rgba%28255,255,255,1%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
}
</style>
</head>

<body class="bg-gray-900 text-white d-flex flex-column min-vh-100">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">

    <a class="navbar-brand" href="#">
        <i class="bi bi-mortarboard-fill"></i> StudyNest
    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto gap-lg-3 mt-3 mt-lg-0 align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="departments.php">Departments</a></li>
            <li class="nav-item"><a class="nav-link active" href="sessions.php">Session</a></li>
            <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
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

<div class="container my-5 flex-grow-1">

<!-- PAGE TITLE -->
<h4 class="fw-bold mb-4"><?= $edit ? 'Edit Session' : 'Add New Session' ?></h4>

<!-- FORM CARD -->
<div class="card dark-card mb-5 p-4">
<form method="post" class="row g-3 align-items-end">

<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<div class="col-md-6">
    <label class="form-label">Session Name</label>
    <input type="text"
           class="form-control"
           name="name"
           placeholder="e.g. 2024–2025"
           value="<?= $edit['name'] ?? '' ?>"
           required>
</div>

<div class="col-md-6 d-flex align-items-end">
    <button name="save" class="btn btn-primary w-100">
        <?= $edit ? 'Update Session' : 'Add Session' ?>
    </button>
</div>

</form>
</div>

<!-- TABLE -->
<div class="card dark-card p-4">
<table class="table table-dark table-striped align-middle mb-0">
<thead>
<tr>
<th width="80">ID</th>
<th>Session</th>
<th width="160">Action</th>
</tr>
</thead>
<tbody>
<?php while($s=mysqli_fetch_assoc($sessions)): ?>
<tr>
<td><?= $s['id'] ?></td>
<td><?= htmlspecialchars($s['name']) ?></td>
<td>
<a href="?edit=<?= $s['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this session?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>

<footer class="footer text-center py-3 bg-dark mt-auto text-white">
    <p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
