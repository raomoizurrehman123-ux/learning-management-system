<?php
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

/* ===== SAFE COUNT FUNCTION ===== */
function getCount($conn, $sql) {
    $q = mysqli_query($conn, $sql);
    if (!$q) return 0;
    $r = mysqli_fetch_assoc($q);
    return $r['total'] ?? 0;
}

/* ===== COUNTS ===== */
$totalUsers       = getCount($conn,"SELECT COUNT(*) total FROM users");
$totalStudents    = getCount($conn,"SELECT COUNT(*) total FROM users WHERE role='student'");
$totalInstructors = getCount($conn,"SELECT COUNT(*) total FROM users WHERE role='instructor'");
$totalDepartments = getCount($conn,"SELECT COUNT(*) total FROM departments");
$totalCourses     = getCount($conn,"SELECT COUNT(*) total FROM courses");

/* ===== CHART DATA ===== */
$roles = mysqli_query($conn,"SELECT role, COUNT(*) total FROM users GROUP BY role");
$deptCourses = mysqli_query($conn,"
    SELECT d.name, COUNT(c.id) total
    FROM departments d
    LEFT JOIN courses c ON c.department_id = d.id
    GROUP BY d.id
");

/* ===== RECENT USERS ===== */
$recentUsers = mysqli_query($conn,"
    SELECT name,email,role,created_at
    FROM users
    ORDER BY id DESC
    LIMIT 6
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | StudyNest</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="../assets/css/m.css">
</head>
<body>
<!-- ===== RESPONSIVE NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid">

    <a class="navbar-brand" href="#">
        <i class="bi bi-mortarboard-fill"></i> StudyNest
    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto gap-lg-3 mt-3 mt-lg-0 align-items-lg-center">
            <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link " href="users.php">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="departments.php">Departments</a></li>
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

<h3 class="fw-bold mb-4">Welcome </h3>

<!-- ===== KPI ===== -->
<div class="row g-4 mb-5">
<div class="col-md-3">
<div class="card kpi bg-violet text-white">
<div class="card-body">
<h2><?= $totalUsers ?></h2>
<p>Total Users</p>
<i class="bi bi-people-fill"></i>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card kpi bg-indigo text-white">
<div class="card-body">
<h2><?= $totalStudents ?></h2>
<p>Students</p>
<i class="bi bi-person-badge-fill"></i>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card kpi bg-purple text-white">
<div class="card-body">
<h2><?= $totalInstructors ?></h2>
<p>Instructors</p>
<i class="bi bi-person-workspace"></i>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card kpi bg-magenta text-white">
<div class="card-body">
<h2><?= $totalCourses ?></h2>
<p>Courses</p>
<i class="bi bi-journal-text"></i>
</div>
</div>
</div>
</div>

<!-- ===== CHARTS ===== -->
<div class="row g-4 mb-5">
<div class="col-md-6">
<div class="card">
<div class="card-header">Users by Role</div>
<div class="card-body chart-box">
<canvas id="usersChart"></canvas>
</div>
</div>
</div>

<div class="col-md-6">
<div class="card">
<div class="card-header">Courses by Department</div>
<div class="card-body chart-box">
<canvas id="coursesChart"></canvas>
</div>
</div>
</div>
</div>

<!-- ===== RECENT USERS ===== -->
<div class="card">
<div class="card-header">Recent Users</div>
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Created</th>
</tr>
</thead>
<tbody>
<?php while($u=mysqli_fetch_assoc($recentUsers)): ?>
<tr>
<td><?= htmlspecialchars($u['name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>
<td><span class="badge badge-role"><?= ucfirst($u['role']) ?></span></td>
<td><?= $u['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div>
<footer class="footer text-center py-3 bg-dark text-white mt-auto">
  <p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Charts -->
<script>
new Chart(usersChart,{
    type:'doughnut',
    data:{
        labels:[<?php mysqli_data_seek($roles,0); while($r=mysqli_fetch_assoc($roles)) echo "'".$r['role']."',"; ?>],
        datasets:[{data:[<?php mysqli_data_seek($roles,0); while($r=mysqli_fetch_assoc($roles)) echo $r['total'].","; ?>],
        backgroundColor:['#8b5cf6','#131455','#813cc6']}]
    },
    options:{maintainAspectRatio:false}
});

new Chart(coursesChart,{
    type:'bar',
    data:{
        labels:[<?php mysqli_data_seek($deptCourses,0); while($d=mysqli_fetch_assoc($deptCourses)) echo "'".$d['name']."',"; ?>],
        datasets:[{data:[<?php mysqli_data_seek($deptCourses,0); while($d=mysqli_fetch_assoc($deptCourses)) echo $d['total'].","; ?>],
        backgroundColor:'#8b5cf6'}]
    },
    options:{maintainAspectRatio:false}
});
</script>

</body>
</html>
