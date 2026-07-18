<?php
session_start();
include "../config/db.php";

/* ===== CHECK REQUEST ===== */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email    = trim($_POST['email']);
$password = trim($_POST['password']);

/* ===== FETCH USER ===== */
$query = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE email = '$email'
    LIMIT 1
");

if (!$query || mysqli_num_rows($query) === 0) {
    header("Location: login.php?error=1");
    exit;
}

$user = mysqli_fetch_assoc($query);

/* ===== PLAIN TEXT PASSWORD CHECK (NO HASHING) ===== */
if ($password != $user['password']) {
    header("Location: login.php?error=1");
    exit;
}

/* ===== LOGIN SUCCESS ===== */
$_SESSION['user'] = [
    'id'   => $user['id'],
    'name' => $user['name'],
    'role' => $user['role']
];

header("Location: ../" . $user['role'] . "/dashboard.php");
exit;
