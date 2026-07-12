<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in())
    redirect('index.php');

$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$edition = trim($_POST['edition'] ?? '');
$condition_text = trim($_POST['condition_text'] ?? '');

if ($title === '' || $author === '') {
    flash('error', 'Please fill required fields.');
    redirect('dashboard.php?page=add_book');
}

// optional picture
$book_pic = null;
if (!empty($_FILES['book_pic']['name']) && $_FILES['book_pic']['error'] === UPLOAD_ERR_OK) {
    $book_pic = upload_file($_FILES['book_pic'], 'b_');
}

// required PDF
if (empty($_FILES['book_pdf']['name']) || $_FILES['book_pdf']['error'] !== UPLOAD_ERR_OK) {
    flash('error', 'PDF file is required.');
    redirect('dashboard.php?page=add_book');
}
$pdfName = uniqid('pdf_') . ".pdf";
$pdfPath = $bookUpload . "/" . $pdfName;
if (!move_uploaded_file($_FILES['book_pdf']['tmp_name'], $pdfPath)) {
    flash('error', 'Failed to upload PDF. Check folder path and permissions.');
    redirect('dashboard.php?page=add_book');
}

// insert into DB
$stmt = $mysqli->prepare("INSERT INTO books 
    (user_id, title, author, edition, condition_text, book_pic, pdf_file) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param(
    'issssss',
    $_SESSION['user_id'],
    $title,
    $author,
    $edition,
    $condition_text,
    $book_pic,
    $pdfName
);

if ($stmt->execute()) {
    flash('success', 'Book added successfully.');
} else {
    flash('error', 'Failed to add book.');
}
$stmt->close();

redirect('dashboard.php?page=my_books');