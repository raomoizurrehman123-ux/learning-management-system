<?php
include "../auth/check.php";
include "../config/db.php";

/* ===== ROLE CHECK ===== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied");
}

$student_id = (int)$_SESSION['user']['id'];

/* ===== FETCH STUDENT INFO ===== */
$user_q = mysqli_query($conn,"
    SELECT department_id, semester_id
    FROM users
    WHERE id = $student_id
");
$user = mysqli_fetch_assoc($user_q);

if (!$user || !$user['department_id'] || !$user['semester_id']) {
    die("Department or Semester not assigned.");
}

$department_id = (int)$user['department_id'];
$semester_id   = (int)$user['semester_id'];

/* ===== SAFE COUNT FUNCTION ===== */
function getCount($conn, $sql){
    $q = mysqli_query($conn, $sql);
    if(!$q) return 0;
    $r = mysqli_fetch_assoc($q);
    return $r['total'] ?? 0;
}

/* ===== COUNTS ===== */
$total_courses = getCount($conn,"SELECT COUNT(*) total FROM courses WHERE department_id=$department_id AND semester_id=$semester_id");
$total_materials = getCount($conn,"SELECT COUNT(m.id) total FROM study_material m JOIN courses c ON c.id=m.course_id WHERE c.department_id=$department_id AND c.semester_id=$semester_id");
$total_notifications = getCount($conn,"SELECT COUNT(*) total FROM notifications WHERE target_role IN ('student','all')");

/* ===== COURSE DATA ===== */
$courses = mysqli_query($conn,"
    SELECT c.course_name, COUNT(m.id) AS materials
    FROM courses c
    LEFT JOIN study_material m ON m.course_id = c.id
    WHERE c.department_id = $department_id AND c.semester_id=$semester_id
    GROUP BY c.id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard | StudyNest</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications.php">Notifications</a></li>
            <li class="nav-item">
                <form action="../auth/logout.php" method="post" class="d-inline">
                    <button type="submit" class="btn btn-logout btn-sm px-3">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
</nav>

<!-- ===== CONTENT ===== -->
<div class="container my-5">
<h3 class="fw-bold mb-4">Welcome</h3>

<!-- KPI CARDS -->
<div class="row g-4 mb-5">
<div class="col-md-4"><div class="card kpi bg-primary text-white"><h2><?= $total_courses ?></h2><p>Courses</p><i class="bi bi-journal-text"></i></div></div>
<div class="col-md-4"><div class="card kpi bg-success text-white"><h2><?= $total_materials ?></h2><p>Materials</p><i class="bi bi-file-earmark-text"></i></div></div>
<div class="col-md-4"><div class="card kpi bg-warning text-white"><h2><?= $total_notifications ?></h2><p>Notifications</p><i class="bi bi-bell"></i></div></div>
</div>

<!-- CHARTS -->
<div class="row g-4 mb-5">
<div class="col-md-6">
<div class="card">
<div class="card-header">Materials per Course</div>
<div class="card-body chart-box">
<canvas id="materialsChart"></canvas>
</div>
</div>
</div>

<div class="col-md-6">
<div class="card">
<div class="card-header">Summary</div>
<div class="card-body chart-box">
<canvas id="summaryChart"></canvas>
</div>
</div>
</div>
</div>

<!-- RECENT COURSES TABLE -->
<div class="card mb-5">
<div class="card-header">Course Summary</div>
<div class="table-responsive">
<table class="table table-hover table-summary mb-0">
<thead>
<tr><th>#</th><th>Course</th><th>Materials</th></tr>
</thead>
<tbody>
<?php $i=1; mysqli_data_seek($courses,0); while($r=mysqli_fetch_assoc($courses)): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($r['course_name']) ?></td>
<td><?= $r['materials'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer text-center mt-auto">
<p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ===== CHART DATA ===== */
const labels = [<?php mysqli_data_seek($courses,0); while($r=mysqli_fetch_assoc($courses)){ echo "'".$r['course_name']."',"; } ?>];
const values = [<?php mysqli_data_seek($courses,0); while($r=mysqli_fetch_assoc($courses)){ echo $r['materials'].","; } ?>];

/* BAR CHART */
new Chart(document.getElementById('materialsChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{ label: 'Materials', data: values, backgroundColor:'#38bdf8' }]
    },
    options: { maintainAspectRatio:false }
});

/* SUMMARY DOUGHNUT */
new Chart(document.getElementById('summaryChart'), {
    type:'doughnut',
    data: {
        labels:['Courses','Materials','Notifications'],
        datasets:[{
            data:[<?= $total_courses ?>,<?= $total_materials ?>,<?= $total_notifications ?>],
            backgroundColor:['#8b5cf6','#6366f1','#ec4899']
        }]
    },
    options:{ maintainAspectRatio:false }
});
</script>
</body>
</html>
