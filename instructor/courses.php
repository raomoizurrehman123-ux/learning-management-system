<?php
include "../auth/check.php";
include "../config/db.php";

/* ===== ROLE CHECK ===== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'instructor') {
    die("Access denied");
}

$instructor_id = (int) $_SESSION['user']['id'];

/* ===== FETCH ASSIGNED COURSES ===== */
$sql = "
    SELECT 
        c.id AS course_id,
        c.course_name,
        d.name AS department,
        sem.name AS semester,
        ses.name AS session_name
    FROM course_assignments ca
    JOIN courses c ON c.id = ca.course_id
    JOIN departments d ON d.id = c.department_id
    JOIN semesters sem ON sem.id = c.semester_id
    JOIN sessions ses ON ses.id = ca.session_id
    WHERE ca.instructor_id = $instructor_id
";

$result = mysqli_query($conn, $sql);
if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Courses | Instructor</title>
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
                <li class="nav-item"><a class="nav-link active" href="courses.php">My Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="notifications.php">Notifications</a></li>
                <li class="nav-item">
                    <a class="btn btn-logout btn-sm px-3" href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container my-5 flex-grow-1">

    <h4 class="mb-4">My Assigned Courses</h4>

    <div class="card dark-card shadow">
        <div class="table-responsive">
            <table class="table table-dark table-hover table-bordered mb-0 text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Course</th>
                        <th>Department</th>
                        <th>Semester</th>
                        <th>Session</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $i=1; while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['course_name']) ?></td>
                            <td><?= htmlspecialchars($row['department']) ?></td>
                            <td><?= htmlspecialchars($row['semester']) ?></td>
                            <td><?= htmlspecialchars($row['session_name']) ?></td>
                            <td class="d-flex gap-2 flex-wrap justify-content-center">
                                <a href="attendance.php?course_id=<?= $row['course_id'] ?>" class="btn btn-sm btn-primary">Attendance</a>
                                <a href="grades.php?course_id=<?= $row['course_id'] ?>" class="btn btn-sm btn-success">Grades</a>
                                <a href="assignments.php?course_id=<?= $row['course_id'] ?>" class="btn btn-sm btn-warning">Assignments</a>
                                <a href="materials.php?course_id=<?= $row['course_id'] ?>" class="btn btn-sm btn-info">Materials</a>
                                <a href="assignment_submissions.php?course_id=<?= $row['course_id'] ?>" class="btn btn-sm btn-dark">Submissions</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-danger fw-bold">
                                No courses assigned to you
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- FOOTER -->
<footer class="footer mt-auto">&copy; <?= date("Y") ?> StudyNest. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
