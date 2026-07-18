<?php
include "../auth/check.php";
include "../config/db.php";

/* ===== ROLE CHECK ===== */
if ($_SESSION['user']['role'] !== 'instructor') {
    die("Access denied");
}

$instructor_id = $_SESSION['user']['id'];

/* ===== SEND NOTIFICATION ===== */
if (isset($_POST['send'])) {

    $title   = mysqli_real_escape_string($conn, $_POST['title']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "
        INSERT INTO notifications 
        (title, message, target_role, sender_id, sender_role)
        VALUES 
        ('$title', '$message', 'student', $instructor_id, 'instructor')
    ");

    $success = "Notification sent to students";
}

/* ===== FETCH RECEIVED NOTIFICATIONS ===== */
$notifications = mysqli_query($conn, "
    SELECT n.*, u.name AS sender_name
    FROM notifications n
    LEFT JOIN users u ON u.id = n.sender_id
    WHERE n.target_role IN ('instructor','all')
    ORDER BY n.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications | Instructor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/l.css">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- ===== NAVBAR ===== -->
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
            <li class="nav-item"><a class="nav-link active" href="notifications.php">Notifications</a></li>
            <li class="nav-item">
                <a class="btn btn-logout btn-sm px-3" href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
        </ul>
    </div>
</div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<div class="container my-5 flex-grow-1">

<h4 class="mb-4">Notifications</h4>

<?php if(isset($success)): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<!-- ===== SEND NOTIFICATION ===== -->
<div class="card dark-card mb-4">
<div class="card-header fw-bold">Send Notification to Students</div>
<div class="card-body">
<form method="post">
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea name="message" class="form-control" rows="4" required></textarea>
    </div>

    <button class="btn btn-primary" name="send">Send Notification</button>
</form>
</div>
</div>

<!-- ===== VIEW NOTIFICATIONS ===== -->
<div class="card dark-card">
<div class="card-header fw-bold">Received Notifications</div>

<div class="table-responsive">
<table class="table table-dark table-hover table-bordered mb-0 text-center align-middle">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Title</th>
    <th>Message</th>
    <th>From</th>
    <th>Date</th>
</tr>
</thead>

<tbody>
<?php if(mysqli_num_rows($notifications) > 0): ?>
<?php $i=1; while($n = mysqli_fetch_assoc($notifications)): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($n['title']) ?></td>
    <td><?= htmlspecialchars($n['message']) ?></td>
    <td>
        <?= ($n['sender_role'] == 'admin') 
            ? 'Admin' 
            : 'Instructor (' . htmlspecialchars($n['sender_name']) . ')' ?>
    </td>
    <td><?= $n['created_at'] ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="5" class="text-center text-danger fw-bold">No notifications</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

</div>

<!-- ===== FOOTER ===== -->
<footer class="footer mt-auto">&copy; <?= date("Y") ?> StudyNest. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
