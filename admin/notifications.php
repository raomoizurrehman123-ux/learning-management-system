<?php
session_start();
include "../config/db.php";

/* ================= AUTH ================= */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

$admin_id = $_SESSION['user']['id'];

/* ================= SEND NOTIFICATION ================= */
if (isset($_POST['send'])) {
    $target_role = $_POST['target_role']; // student | instructor | all
    $title   = mysqli_real_escape_string($conn, $_POST['title']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "
        INSERT INTO notifications 
        (title, message, target_role, sender_id, sender_role)
        VALUES 
        ('$title', '$message', '$target_role', $admin_id, 'admin')
    ");

    $success = "Notification sent successfully!";
}

/* ================= FETCH NOTIFICATIONS ================= */
$notifications = mysqli_query($conn, "
    SELECT n.*, u.name AS sender_name
    FROM notifications n
    LEFT JOIN users u ON u.id = n.sender_id
    ORDER BY n.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications | StudyNest</title>

<!-- Bootstrap 5 & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="../assets/css/m.css">

</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">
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
            <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
            <li class="nav-item"><a class="nav-link active" href="notifications.php">Notifications</a></li>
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

<h3 class="fw-bold mb-4">Notification Management</h3>

<!-- SUCCESS MESSAGE -->
<?php if (!empty($success)): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<!-- ===== SEND NOTIFICATION CARD ===== -->
<div class="dark-card mb-5 p-4">
<h5 class="fw-semibold mb-4">Send Notification</h5>

<form method="post" class="row g-3">

<div class="col-md-6">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" placeholder="Enter notification title" required>
</div>

<div class="col-md-6">
    <label class="form-label">Target Audience</label>
    <select name="target_role" class="form-select" required>
        <option value="all">All Users</option>
        <option value="instructor">Only Instructors</option>
        <option value="student">Only Students</option>
    </select>
</div>

<div class="col-12">
    <label class="form-label">Message</label>
    <textarea name="message" class="form-control" rows="4" placeholder="Write your notification message..." required></textarea>
</div>

<div class="col-12">
    <button name="send" class="btn btn-add px-4 py-2">
        <i class="bi bi-send-fill"></i> Send Notification
    </button>
</div>

</form>
</div>

<!-- ===== SENT NOTIFICATIONS CARD ===== -->
<div class="dark-card p-4">
<h5 class="fw-semibold mb-4">Sent Notifications</h5>

<div class="table-responsive">
<table class="table table-dark table-striped align-middle mb-0">
<thead>
<tr>
    <th>Title</th>
    <th>Target</th>
    <th>Sender</th>
    <th>Date</th>
</tr>
</thead>
<tbody>
<?php if (mysqli_num_rows($notifications) > 0): ?>
<?php while($n = mysqli_fetch_assoc($notifications)): ?>
<tr>
<td><?= htmlspecialchars($n['title']) ?></td>
<td><?= ucfirst($n['target_role']) ?></td>
<td><?= ($n['sender_role'] === 'admin') ? 'Admin' : 'Instructor (' . htmlspecialchars($n['sender_name']) . ')' ?></td>
<td><?= $n['created_at'] ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="4" class="text-center">No notifications found</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

</div>

<footer class="footer text-center mt-5">
    <p>&copy; <?= date("Y") ?> StudyNest. All rights reserved.</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
