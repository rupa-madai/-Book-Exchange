<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in())
    redirect('index.php');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'create') {
    $book_id = intval($_POST['book_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    // Prevent requesting own book
    $stmt = $mysqli->prepare("SELECT user_id FROM books WHERE id=?");
    $stmt->bind_param('i', $book_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row) {
        flash('error', 'Book not found.');
        redirect('dashboard.php?page=view_books');
    }
    if ($row['user_id'] == $_SESSION['user_id']) {
        flash('error', 'You cannot request your own book.');
        redirect('dashboard.php?page=view_books');
    }

    // Check backend duplicate
    $dupCheck = $mysqli->prepare("SELECT id FROM requests WHERE book_id=? AND requester_id=?");
    $dupCheck->bind_param('ii', $book_id, $_SESSION['user_id']);
    $dupCheck->execute();
    if ($dupCheck->get_result()->num_rows > 0) {
        $dupCheck->close();
        flash('error', 'You have already requested this book.');
        redirect('dashboard.php?page=my_requests');
    }
    $dupCheck->close();

    $stmt = $mysqli->prepare("INSERT INTO requests (book_id, requester_id, message, status, created_at) VALUES (?, ?, ?, 'submitted', NOW())");
    $stmt->bind_param('iis', $book_id, $_SESSION['user_id'], $message);
    if ($stmt->execute()) {
        flash('success', 'Request submitted.');
    } else {
        flash('error', 'Failed to submit request.');
    }
    $stmt->close();
    redirect('dashboard.php?page=my_requests');
}
if ($action === 'edit') {
    $id = intval($_GET['id'] ?? 0);
    $stmt = $mysqli->prepare("SELECT r.*, b.title FROM requests r JOIN books b ON r.book_id = b.id WHERE r.id=? AND r.requester_id=?");
    $stmt->bind_param('ii', $id, $_SESSION['user_id']);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$r) {
        flash('error', 'Request not found.');
        redirect('dashboard.php?page=my_requests');
    }
    ?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Edit Request</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>

    <body>
        <div class="container small" style="padding:20px">
            <div class="form-actions btn-group" style="justify-content:flex-start">
                <a href="dashboard.php?page=my_requests" class="btn btn-outline">Back</a>
            </div>
            <div class="card">
                <h3>Edit Request: <?= esc($r['title']) ?></h3>
                <form action="request_action.php" method="post" class="form">
                    <input type="hidden" name="action" value="update_message">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <div class="form-row-1">
                        <div>
                            <label>Message</label>
                            <textarea name="message" rows="4" required><?= esc($r['message']) ?></textarea>
                        </div>
                    </div>
                    <div class="form-actions btn-group"><button class="btn" type="submit">Save</button></div>
                </form>
            </div>
        </div>
    </body>

    </html>
    <?php
    exit;
}

if ($action === 'update_message') {
    $id = intval($_POST['id'] ?? 0);
    $message = trim($_POST['message'] ?? '');
    $stmt = $mysqli->prepare("UPDATE requests SET message=? WHERE id=? AND requester_id=?");
    $stmt->bind_param('sii', $message, $id, $_SESSION['user_id']);
    if ($stmt->execute())
        flash('success', 'Request updated.');
    else
        flash('error', 'Update failed.');
    $stmt->close();
    redirect('dashboard.php?page=my_requests');
}
if ($action === 'update_status') {
    $id = intval($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? 'submitted';
    $owner_message = trim($_POST['owner_message'] ?? '');

    // Ensure current user owns the book for this request
    $stmt = $mysqli->prepare("
      SELECT r.id
      FROM requests r
      JOIN books b ON r.book_id = b.id
      WHERE r.id = ? AND b.user_id = ?
    ");
    $stmt->bind_param('ii', $id, $_SESSION['user_id']);
    $stmt->execute();
    $ok = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$ok) {
        flash('error', 'Not authorized.');
        redirect('dashboard.php?page=get_requests');
    }

    $stmt = $mysqli->prepare("UPDATE requests SET status=?, owner_message=? WHERE id=?");
    $stmt->bind_param('ssi', $status, $owner_message, $id);
    if ($stmt->execute()) {
        flash('success', 'Request updated.');
    } else {
        flash('error', 'Failed to update request.');
    }
    $stmt->close();
    redirect('dashboard.php?page=get_requests');
}

if ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);

    // Allow delete by requester or owner
    $stmt = $mysqli->prepare("
      SELECT r.id, b.user_id AS owner_id, r.requester_id
      FROM requests r
      JOIN books b ON r.book_id = b.id
      WHERE r.id = ?
    ");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        flash('error', 'Request not found.');
        redirect('dashboard.php?page=my_requests');
    }
    if ($row['owner_id'] != $_SESSION['user_id'] && $row['requester_id'] != $_SESSION['user_id']) {
        flash('error', 'Not authorized.');
        redirect('dashboard.php?page=my_requests');
    }

    $stmt = $mysqli->prepare("DELETE FROM requests WHERE id=?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        flash('success', 'Request deleted.');
    } else {
        flash('error', 'Failed to delete request.');
    }
    $stmt->close();

    // Redirect based on role
    if ($row['owner_id'] == $_SESSION['user_id']) {
        redirect('dashboard.php?page=get_requests');
    } else {
        redirect('dashboard.php?page=my_requests');
    }
}

flash('error', 'Invalid action.');
redirect('dashboard.php?page=view_books');