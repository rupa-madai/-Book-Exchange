<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in()) redirect('index.php');

$book_id = intval($_GET['book_id'] ?? 0);

// Ensure there is an accepted request for this book by current user
$stmt = $mysqli->prepare("
  SELECT r.id, b.pdf_file
  FROM requests r
  JOIN books b ON r.book_id = b.id
  WHERE r.book_id = ? AND r.requester_id = ? AND r.status = 'accepted'
  LIMIT 1
");
$stmt->bind_param('ii', $book_id, $_SESSION['user_id']);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row || empty($row['pdf_file'])) {
    flash('error', 'You do not have access to this PDF.');
    redirect('dashboard.php?page=my_requests');
}

$file = __DIR__ . '/uploads/books/' . $row['pdf_file'];
if (!is_file($file)) {
    flash('error', 'PDF file not found.');
    redirect('dashboard.php?page=my_requests');
}

// Stream download
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($row['pdf_file']) . '"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;