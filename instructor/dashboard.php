<?php 
include "../auth/check.php";
include "../config/db.php";

if ($_SESSION['user']['role'] !== 'instructor') {
    die("Access denied");
}

$instructor_id = (int)$_SESSION['user']['id'];

function getCount($conn,$sql){
    $q = mysqli_query($conn,$sql);
    if(!$q) return 0;
    $r = mysqli_fetch_assoc($q);
    return $r['total'] ?? 0;
}

// KPI counts
$total_courses = getCount($conn,"SELECT COUNT(DISTINCT course_id) total FROM (
    SELECT id AS course_id FROM courses WHERE instructor_id=$instructor_id
    UNION
    SELECT course_id FROM course_assignments WHERE instructor_id=$instructor_id
) x");

$total_materials = getCount($conn,"SELECT COUNT(*) total FROM study_material WHERE uploaded_by=$instructor_id");

$total_notifications = getCount($conn,"SELECT COUNT(*) total FROM notifications WHERE target_role IN ('instructor','all')");

// Materials per course for charts
$materials = mysqli_query($conn,"SELECT c.course_name, COUNT(m.id) total
FROM (
    SELECT id AS course_id FROM courses WHERE instructor_id=$instructor_id
    UNION
    SELECT course_id FROM course_assignments WHERE instructor_id=$instructor_id
) mycourses
JOIN courses c ON c.id = mycourses.course_id
LEFT JOIN study_material m ON m.course_id = c.id
GROUP BY c.id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Instructor Dashboard | StudyNest</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="courses.php">My Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="notifications.php">Notifications</a></li>
        <li class="nav-item">
          <form action="../auth/logout.php" method="post" class="d-inline">
            <button type="submit" class="btn btn-logout btn-sm px-3"><i class="bi bi-box-arrow-right"></i> Logout</button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- MAIN -->
<div class="container my-5 flex-grow-1">
  <h3 class="fw-bold mb-4">Welcome</h3>

  <!-- KPI CARDS -->
  <div class="row g-4 mb-5">
    <div class="col-md-3">
      <div class="card dark-card text-center bg-courses">
        <div class="card-body">
          <h2><?= $total_courses ?></h2>
          <p>Assigned Courses</p>
          <i class="bi bi-journal-text fs-1"></i>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card dark-card text-center bg-materials">
        <div class="card-body">
          <h2><?= $total_materials ?></h2>
          <p>Materials</p>
          <i class="bi bi-file-earmark-text fs-1"></i>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card dark-card text-center bg-notifications">
        <div class="card-body">
          <h2><?= $total_notifications ?></h2>
          <p>Notifications</p>
          <i class="bi bi-bell fs-1"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- CHARTS -->
  <div class="row g-4 mb-5">
    <div class="col-md-6">
      <div class="card dark-card">
        <div class="card-header">Materials per Course</div>
        <div class="card-body chart-box">
          <canvas id="materialsChart"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card dark-card">
        <div class="card-header">Overview</div>
        <div class="card-body chart-box">
          <canvas id="overviewChart"></canvas>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- FOOTER -->
<footer class="footer mt-auto">&copy; <?= date("Y") ?> StudyNest. All rights reserved.</footer>

<!-- CHART JS -->
<script>
const materialsData = {
  labels: [<?php mysqli_data_seek($materials,0); while($r=mysqli_fetch_assoc($materials)) echo "'".$r['course_name']."',"; ?>],
  datasets:[{ label:'Materials', data:[<?php mysqli_data_seek($materials,0); while($r=mysqli_fetch_assoc($materials)) echo $r['total'].","; ?>], backgroundColor:'#8b5cf6' }]
};
new Chart(document.getElementById('materialsChart'), { type:'bar', data:materialsData, options:{ maintainAspectRatio:false } });

const overviewData = {
  labels:['Courses','Materials','Notifications'],
  datasets:[{ data:[<?= $total_courses ?>,<?= $total_materials ?>,<?= $total_notifications ?>], backgroundColor:['#b028d9','#0575b1','#09c180'] }]
};
new Chart(document.getElementById('overviewChart'), { type:'doughnut', data:overviewData, options:{ maintainAspectRatio:false } });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
