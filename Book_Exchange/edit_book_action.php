<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in())
    redirect('index.php');

$id = intval($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$edition = trim($_POST['edition'] ?? '');
$condition_text = trim($_POST['condition_text'] ?? '');

// Fetch existing book
$stmt = $mysqli->prepare("SELECT * FROM books WHERE id=? AND user_id=?");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    flash('error', 'Book not found.');
    redirect('dashboard.php?page=my_books');
}

$book_pic = $book['book_pic'];
if (!empty($_FILES['book_pic']['name']) && $_FILES['book_pic']['error'] === UPLOAD_ERR_OK) {
    $uploaded = upload_file($_FILES['book_pic'], 'b_');
    if ($uploaded)
        $book_pic = $uploaded;
}

$pdf_file = $book['pdf_file'];
if (!empty($_FILES['book_pdf']['name']) && $_FILES['book_pdf']['error'] === UPLOAD_ERR_OK) {
    $pdfName = uniqid('pdf_') . ".pdf";
    $pdfPath = $bookUpload . "/" . $pdfName;
    if (move_uploaded_file($_FILES['book_pdf']['tmp_name'], $pdfPath)) {
        $pdf_file = $pdfName;
    } else {
        flash('error', 'Failed to upload new PDF.');
        redirect('dashboard.php?page=edit_book&id=' . $id);
    }
}

$stmt = $mysqli->prepare("UPDATE books 
  SET title=?, author=?, edition=?, condition_text=?, book_pic=?, pdf_file=? 
  WHERE id=? AND user_id=?");
$stmt->bind_param(
    'ssssssii',
    $title,
    $author,
    $edition,
    $condition_text,
    $book_pic,
    $pdf_file,
    $id,
    $_SESSION['user_id']
);

if ($stmt->execute()) {
    flash('success', 'Book updated.');
} else {
    flash('error', 'Failed to update book.');
}
$stmt->close();

redirect('dashboard.php?page=my_books');