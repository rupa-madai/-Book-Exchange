<?php
require_once 'config.php';
require_once 'functions.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    flash('error', 'Email and password are required.');
    redirect('index.php#auth');
}

$stmt = $mysqli->prepare("SELECT id, password_hash FROM users WHERE email=? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$u || !password_verify($password, $u['password_hash'])) {
    flash('error', 'Invalid credentials.');
    redirect('index.php#auth');
}

$_SESSION['user_id'] = $u['id'];
flash('success', 'Welcome back!');
redirect('dashboard.php');