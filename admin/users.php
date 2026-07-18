<?php
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

/* ================= FETCH USER FOR EDIT ================= */
$editUser = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
    $editUser = mysqli_fetch_assoc($res);
}

/* ================= ADD USER ================= */
if (isset($_POST['add'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role  = $_POST['role'];
    $pass  = trim($_POST['password']); // NO HASHING

    $department = ($_POST['department'] ?? '') !== '' ? (int)$_POST['department'] : "NULL";
    $semester   = ($_POST['semester'] ?? '') !== '' ? (int)$_POST['semester'] : "NULL";
    $coord      = isset($_POST['coordinator']) ? 1 : 0;

    mysqli_query($conn,"
        INSERT INTO users
        (name,email,password,role,department_id,semester_id,is_coordinator)
        VALUES
        ('$name','$email','$pass','$role',$department,$semester,$coord)
    ");

    header("Location: users.php");
    exit;
}

/* ================= UPDATE USER ================= */
if (isset($_POST['update'])) {
    $id    = (int)$_POST['id'];
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role  = $_POST['role'];

    $department = ($_POST['department'] ?? '') !== '' ? (int)$_POST['department'] : "NULL";
    $semester   = ($_POST['semester'] ?? '') !== '' ? (int)$_POST['semester'] : "NULL";
    $coord      = isset($_POST['coordinator']) ? 1 : 0;

    $passSQL = "";
    if (!empty($_POST['password'])) {
        $pass = trim($_POST['password']); // NO HASHING
        $passSQL = ", password='$pass'";
    }

    mysqli_query($conn,"
        UPDATE users SET
            name='$name',
            email='$email',
            role='$role',
            department_id=$department,
            semester_id=$semester,
            is_coordinator=$coord
            $passSQL
        WHERE id=$id
    ");

    header("Location: users.php");
    exit;
}

/* ================= DELETE USER ================= */
if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];

    $check = mysqli_query($conn,"
        SELECT COUNT(*) total
        FROM course_assignments
        WHERE instructor_id = $uid
    ");
    $row = mysqli_fetch_assoc($check);

    if ($row['total'] > 0) {
        die("Cannot delete instructor with assigned courses.");
    }

    mysqli_query($conn,"DELETE FROM users WHERE id=$uid");
    header("Location: users.php");
    exit;
}

/* ================= DATA ================= */
$users = mysqli_query($conn,"
    SELECT u.*, d.name AS dname
    FROM users u
    LEFT JOIN departments d ON u.department_id=d.id
    ORDER BY u.id DESC
");

$departments = mysqli_query($conn,"SELECT * FROM departments");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Users | StudyNest</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/m.css">
</head>

<body class="admin-page">

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">

    <a class="navbar-brand text-white fw-bold" href="dashboard.php">
        <i class="bi bi-mortarboard-fill"></i> StudyNest
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto gap-lg-3 align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link active" href="users.php">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="departments.php">Departments</a></li>
            <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
            <li class="nav-item">
                <form action="../auth/logout.php" method="post">
                    <button class="btn btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>

  </div>
</nav>

<div class="container-fluid py-4">

<h4 class="mb-3"><?= $editUser ? 'Edit User' : 'Add User' ?></h4>

<div class="card dark-card mb-4">
<div class="card-body">

<form method="post">
<?php if ($editUser): ?>
<input type="hidden" name="id" value="<?= $editUser['id'] ?>">
<?php endif; ?>

<div class="row g-3">
    <div class="col-md-6">
        <input class="form-control" name="name" placeholder="Full Name" required
               value="<?= $editUser['name'] ?? '' ?>">
    </div>

    <div class="col-md-6">
        <input class="form-control" type="email" name="email" placeholder="Email" required
               value="<?= $editUser['email'] ?? '' ?>">
    </div>

    <div class="col-md-6">
        <input class="form-control" type="password" name="password"
               placeholder="<?= $editUser ? 'Leave blank to keep password' : 'Password' ?>">
    </div>

    <div class="col-md-6">
        <select name="role" id="roleSelect" class="form-select" required>
            <option value="">Select Role</option>
            <option value="admin" <?= (($editUser['role'] ?? '')=='admin')?'selected':'' ?>>Admin</option>
            <option value="instructor" <?= (($editUser['role'] ?? '')=='instructor')?'selected':'' ?>>Instructor</option>
            <option value="student" <?= (($editUser['role'] ?? '')=='student')?'selected':'' ?>>Student</option>
        </select>
    </div>

    <div class="col-md-6" id="departmentField" hidden>
        <select name="department" class="form-select">
            <option value="">Select Department</option>
            <?php mysqli_data_seek($departments,0); while($d=mysqli_fetch_assoc($departments)): ?>
            <option value="<?= $d['id'] ?>"
                <?= (($editUser['department_id'] ?? '')==$d['id'])?'selected':'' ?>>
                <?= htmlspecialchars($d['name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-6" id="semesterField" hidden>
        <select name="semester" class="form-select">
            <option value="">Select Semester</option>
            <?php for($i=1;$i<=8;$i++): ?>
            <option value="<?= $i ?>"
                <?= (($editUser['semester_id'] ?? '')==$i)?'selected':'' ?>>
                Semester <?= $i ?>
            </option>
            <?php endfor; ?>
        </select>
    </div>

    <div class="col-md-6" id="coordField" hidden>
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="coordinator"
                <?= (($editUser['is_coordinator'] ?? 0)==1)?'checked':'' ?>>
            <label class="form-check-label">Coordinator</label>
        </div>
    </div>
</div>

<button class="btn btn-primary mt-4" name="<?= $editUser?'update':'add' ?>">
<?= $editUser?'Update User':'Add User' ?>
</button>

</form>
</div>
</div>

<div class="card dark-card">
<div class="card-header">User List</div>

<div class="table-responsive">
<table class="table table-dark table-striped table-hover mb-0">
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Department</th>
<th>Semester</th>
<th>Coordinator</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php while($u=mysqli_fetch_assoc($users)): ?>
<tr>
<td><?= htmlspecialchars($u['name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>
<td><?= ucfirst($u['role']) ?></td>
<td><?= $u['dname'] ?? '-' ?></td>
<td><?= $u['semester_id'] ?? '-' ?></td>
<td><?= ($u['is_coordinator'] ?? 0)?'Yes':'-' ?></td>
<td>
<a href="?edit=<?= $u['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger"
   onclick="return confirm('Delete user?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div>

<script>
const role = document.getElementById('roleSelect');
const dep  = document.getElementById('departmentField');
const sem  = document.getElementById('semesterField');
const coord= document.getElementById('coordField');

function toggleFields(){
    dep.hidden = true;
    sem.hidden = true;
    coord.hidden = true;

    if(role.value === 'student'){
        dep.hidden = false;
        sem.hidden = false;
    }
    if(role.value === 'instructor'){
        dep.hidden = false;
        coord.hidden = false;
    }
}
role.addEventListener('change', toggleFields);
window.onload = toggleFields;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
