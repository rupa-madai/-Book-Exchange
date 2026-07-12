<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in())
  redirect('index.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
  flash('error', 'Invalid book id.');
  redirect('dashboard.php?page=view_books');
}

$stmt = $mysqli->prepare("SELECT b.*, u.firstname, u.middlename, u.lastname, u.email, u.contact, u.profile_pic FROM books b JOIN users u ON b.user_id = u.id WHERE b.id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$b) {
  flash('error', 'Book not found.');
  redirect('dashboard.php?page=view_books');
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>View Book</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <div class="container small" style="padding:20px">
    <div class="form-actions btn-group" style="justify-content:flex-start">
      <a href="dashboard.php?page=view_books" class="btn btn-outline">Back</a>
    </div>

    <?php
    if (!empty($_SESSION['error'])) {
      echo '<div class="alert alert-error" id="dash-flash">' . esc($_SESSION['error']) . '</div>';
      unset($_SESSION['error']);
    }
    if (!empty($_SESSION['success'])) {
      echo '<div class="alert alert-success" id="dash-flash">' . esc($_SESSION['success']) . '</div>';
      unset($_SESSION['success']);
    }
    ?>

    <div class="card">
      <div class="book-detail">
        <img src="<?= $b['book_pic'] ? 'uploads/' . esc($b['book_pic']) : 'assets/img/book-placeholder.png' ?>"
          alt="book" class="detail-cover">
        <div class="detail-info">
          <h2><?= esc($b['title']) ?></h2>
          <p class="muted"><?= esc($b['author']) ?><?= $b['edition'] ? ' — ' . esc($b['edition']) : '' ?></p>
          <p><?= nl2br(esc($b['condition_text'])) ?></p>
          <div class="actions" style="margin-top:16px; display:flex; gap:10px; flex-wrap:wrap;">
            <?php
            // Check download permission
            $can_download = ($b['user_id'] == $_SESSION['user_id']);
            if (!$can_download) {
              // Check if user has an accepted request
              $req_stmt = $mysqli->prepare("SELECT id FROM requests WHERE book_id=? AND requester_id=? AND status='accepted' LIMIT 1");
              $req_stmt->bind_param('ii', $id, $_SESSION['user_id']);
              $req_stmt->execute();
              if ($req_stmt->get_result()->num_rows > 0) {
                $can_download = true;
              }
              $req_stmt->close();
            }
            ?>

            <?php if ($can_download && !empty($b['pdf_file'])): ?>
              <a href="uploads/books/<?= esc($b['pdf_file']) ?>" target="_blank" class="btn">Download PDF</a>
            <?php elseif (!empty($b['pdf_file'])): ?>
              <button class="btn btn-secondary" disabled style="opacity:0.6; cursor:not-allowed"
                title="Request must be accepted by owner to download">PDF Available (Request to Access)</button>
            <?php endif; ?>
            <?php if ($b['user_id'] != $_SESSION['user_id']): ?>
              <?php
              // Check if already requested
              $req_stmt = $mysqli->prepare("SELECT id, status FROM requests WHERE book_id=? AND requester_id=? LIMIT 1");
              $req_stmt->bind_param('ii', $id, $_SESSION['user_id']);
              $req_stmt->execute();
              $existing_req = $req_stmt->get_result()->fetch_assoc();
              $req_stmt->close();
              ?>
              <?php if ($existing_req): ?>
                <button type="button" class="btn btn-secondary" disabled>Requested
                  (<?= ucfirst($existing_req['status']) ?>)</button>
              <?php else: ?>
                <button type="button" class="btn btn-secondary btn-request" data-book-id="<?= $b['id'] ?>"
                  data-book-title="<?= esc($b['title']) ?>">Request This Book</button>
              <?php endif; ?>
            <?php endif; ?>
          </div>
          <hr>
          <h4>Owner</h4>
          <div class="owner">
            <img src="<?= $b['profile_pic'] ? 'uploads/' . esc($b['profile_pic']) : 'assets/img/avatar.png' ?>"
              class="avatar small">
            <div>
              <div><?= esc($b['firstname'] . ' ' . ($b['middlename'] ? $b['middlename'] . ' ' : '') . $b['lastname']) ?>
              </div>
              <div class="muted small">Email: <?= esc($b['email']) ?></div>
              <div class="muted small">Contact: <?= esc($b['contact']) ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div id="request-modal" class="modal hidden" aria-hidden="true" role="dialog" aria-labelledby="req-title-heading">
    <div class="modal-content">
      <h3 id="req-title-heading">Request Book: <span id="req-title"></span></h3>
      <form action="request_action.php" method="post" class="form">
        <input type="hidden" name="action" value="create">
        <input type="hidden" name="book_id" id="req-book-id">
        <div class="form-row-1">
          <div>
            <label for="req-message">Message</label>
            <textarea id="req-message" name="message" rows="4" required></textarea>
          </div>
        </div>
        <div class="form-actions btn-group">
          <button class="btn" type="submit">Send Request</button>
          <button type="button" class="btn btn-outline" id="req-cancel">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const flash = document.getElementById('dash-flash');
      if (flash) setTimeout(() => flash.remove(), 3500);
    });
  </script>
</body>

</html>