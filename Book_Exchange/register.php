<?php
require_once 'config.php';
require_once 'functions.php';

$firstname = trim($_POST['firstname'] ?? '');
$middlename = trim($_POST['middlename'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$gender = $_POST['gender'] ?? 'Other';
$email = trim($_POST['email'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($firstname==='' || $lastname==='' || $email==='' || strlen($password) < 6 || $password !== $confirm) {
    flash('error', 'Please fill all required fields and ensure passwords match (min 6).');
    redirect('index.php#auth');
}

$stmt = $mysqli->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$exists = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ($exists) {
    flash('error', 'Email already registered.');
    redirect('index.php#auth');
}

$profile_pic = null;
if (!empty($_FILES['profile_pic']['name'])) {
    $uploaded = upload_file($_FILES['profile_pic'], 'u_');
    if ($uploaded) $profile_pic = $uploaded;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT INTO users (firstname, middlename, lastname, gender, email, contact, password_hash, profile_pic) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param('ssssssss', $firstname, $middlename, $lastname, $gender, $email, $contact, $hash, $profile_pic);
if ($stmt->execute()) {
    flash('success', 'Registration successful. Please log in.');
} else {
    flash('error', 'Registration failed.');
}
$stmt->close();
redirect('index.php#auth');