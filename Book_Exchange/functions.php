<?php
function esc($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function flash($type, $msg) {
    $_SESSION[$type] = $msg;
}

function get_user($id) {
    global $mysqli;
    $stmt = $mysqli->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $u;
}

/**
 * Upload image file to /uploads with optional prefix.
 * Returns stored filename or null on failure.
 */
function upload_file($file, $prefix = '') {
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) return null;
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeExt = strtolower($ext);
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (!in_array($safeExt, $allowed)) return null;

    $name = uniqid($prefix) . '.' . $safeExt;
    $dest = __DIR__ . '/uploads/' . $name;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $name;
    }
    return null;
}