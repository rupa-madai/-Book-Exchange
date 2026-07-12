<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in()) redirect('index.php');

$user = get_user($_SESSION['user_id']);

if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_new_password'] ?? '';
    if ($new === '' || strlen($new) < 6 || $new !== $confirm) {
        flash('error', 'Password must be at least 6 characters and match confirmation.');
        redirect('dashboard.php?page=profile');
    }
    if (!password_verify($current, $user['password_hash'])) {
        flash('error', 'Current password is incorrect.');
        redirect('dashboard.php?page=profile');
    }
    $hash = password_hash($new, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("UPDATE users SET password_hash=? WHERE id=?");
    $stmt->bind_param('si', $hash, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();
    flash('success', 'Password updated.');
    redirect('dashboard.php?page=profile');
}

$firstname = trim($_POST['firstname'] ?? $user['firstname']);
$middlename = trim($_POST['middlename'] ?? $user['middlename']);
$lastname = trim($_POST['lastname'] ?? $user['lastname']);
$gender = $_POST['gender'] ?? $user['gender'];
$contact = trim($_POST['contact'] ?? $user['contact']);

$profile_pic = $user['profile_pic'];
if (!empty($_FILES['profile_pic']['name'])) {
    $uploaded = upload_file($_FILES['profile_pic'], 'u_');
    if ($uploaded) $profile_pic = $uploaded;
}

$stmt = $mysqli->prepare("UPDATE users SET firstname=?, middlename=?, lastname=?, gender=?, contact=?, profile_pic=? WHERE id=?");
$stmt->bind_param('ssssssi', $firstname, $middlename, $lastname, $gender, $contact, $profile_pic, $_SESSION['user_id']);
if ($stmt->execute()) {
    flash('success', 'Profile updated.');
} else {
    flash('error', 'Update failed.');
}
$stmt->close();
redirect('dashboard.php?page=profile');