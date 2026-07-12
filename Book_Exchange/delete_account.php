<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in()) redirect('index.php');

$confirm = $_POST['confirm_password'] ?? '';
$user = get_user($_SESSION['user_id']);
if (!password_verify($confirm, $user['password_hash'])) {
    flash('error', 'Password verification failed.');
    redirect('dashboard.php?page=profile');
}

$stmt = $mysqli->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$stmt->close();

session_destroy();
session_start();
flash('success', 'Account deleted.');
redirect('index.php');