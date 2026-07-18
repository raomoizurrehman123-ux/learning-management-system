<?php
include "../auth/check.php";
include "../config/db.php";

/* ===== ROLE CHECK ===== */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied");
}

/* ===== FETCH NOTIFICATIONS ===== */
$result = mysqli_query($conn, "
    SELECT n.*, u.name AS sender_name
    FROM notifications n
    LEFT JOIN users u ON n.sender_id = u.id
    WHERE n.target_role = 'student' OR n.target_role = 'all'
    ORDER BY n.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications | Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/m.css">
<style>
/* ===== BODY ===== */
body {
    background-color: #0f172a;
    color: #e2e8f0;
    font-family: 'Segoe UI', sans-serif;
}

/* ===== NAVBAR ===== */
.navbar { background-color: #1e293b; }
.navbar-brand { color: #38bdf8 !important; font-weight: 600; }
.nav-link { color: #e2e8f0 !important; }
.nav-link.active { color: #38bdf8 !important; font-weight: 600; }

/* ===== CARD STYLES ===== */
.card-notif {
    color: #fff;
    border: none;
    border-radius: 0.75rem;
    transition: transform 0.2s, box-shadow 0.2s;
}
.card-notif:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.5);
}
.card-title { font-weight: 700; }
.card-subtitle .badge {
    font-size: 0.85rem;
}
.badge-admin { background-color: #dc3545; }      
.badge-instructor { background-color: #6366f1; }
.card-text { margin-top: 0.5rem; }

/* ===== ROTATING CARD COLORS ===== */
.bg-course-1 { background-color: #8b5cf6; }
.bg-course-2 { background-color: #6366f1; }
.bg-course-3 { background-color: #c084fc; color: #000; }
.bg-course-4 { background-color: #ec4899; }
.bg-course-5 { background-color: #f97316; }

/* ===== CONTAINER ===== */
.container { padding-top: 2rem; padding-bottom: 2rem; }

/* ===== FOOTER ===== */
.footer { background-color: #1e293b; color: #e2e8f0; }
</style>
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
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
            <li class="nav-item"><a class="nav-link active" href="notifications.php">Notifications</a></li>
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
<div class="container">
    <h3 class="fw-bold mb-4">Notifications</h3>

    <?php if (mysqli_num_rows($result) == 0) { ?>
        <div class="alert alert-danger text-center fw-bold">
            No notifications available
        </div>
    <?php } ?>

    <div class="row g-4">
        <?php $i = 0; while ($row = mysqli_fetch_assoc($result)): $i++; ?>
            <?php 
                $bgClass = "bg-course-" . (($i % 5) == 0 ? 5 : $i % 5); 
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-notif <?= $bgClass ?> shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted">
                            From: 
                            <?php if ($row['sender_role'] == 'admin') {
                                echo "<span class='badge badge-admin'>Admin</span>";
                            } else {
                                echo "<span class='badge badge-instructor'>Instructor</span> ";
                                echo "<small>(" . htmlspecialchars($row['sender_name']) . ")</small>";
                            } ?>
                        </h6>
                        <p class="card-text"><?= nl2br(htmlspecialchars($row['message'])) ?></p>
                        <small class="text-muted">
                            <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?>
                        </small>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer text-center py-3 mt-auto">
    <p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
