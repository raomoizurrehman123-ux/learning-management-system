<?php 
session_start();
if (isset($_SESSION['user'])) {
    header("Location: ../".$_SESSION['user']['role']."/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StudyNest | Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/10.css">
</head>

<body class="login-page">

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand fw-bold" href="/final/index.php">StudyNest</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto gap-3">
            <li class="nav-item">
                <a class="nav-link" href="/final/index.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/final/index.php#features">Features</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/final/about.php">About</a>
            </li>
        </ul>
    </div>
</nav>

<!-- ===== LOGIN FORM ===== -->
<div class="container-fluid login-wrapper">
    <div class="glass-login">

        <h2 class="brand-title text-center mb-1">StudyNest</h2>
        <p class="text-muted text-center mb-4">Learn Smart. Test Fair</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center">
                Invalid email or password
            </div>
        <?php endif; ?>

        <form method="post" action="login_action.php">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                       placeholder="student@studynest.com" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="********" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>
        </form>

    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer text-center">
    <div class="container">
        <p class="mb-1">© <?php echo date("Y"); ?> StudyNest LMS</p>
        <small>Designed for Academic Learning & Management</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
