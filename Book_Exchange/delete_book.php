<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in()) redirect('index.php');

$id = intval($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("DELETE FROM books WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
if ($stmt->execute()) {
    flash('success', 'Book deleted.');
} else {
    flash('error', 'Delete failed.');
}
$stmt->close();
redirect('dashboard.php?page=my_books');