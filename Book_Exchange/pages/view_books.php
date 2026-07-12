<?php
// Get IDs of books requested by current user
$req_check = $mysqli->prepare("SELECT book_id FROM requests WHERE requester_id = ?");
$req_check->bind_param('i', $_SESSION['user_id']);
$req_check->execute();
$req_res = $req_check->get_result();
$requested_books = [];
while ($row = $req_res->fetch_assoc()) {
  $requested_books[] = $row['book_id'];
}
$req_check->close();

$stmt = $mysqli->prepare("
  SELECT b.*, u.firstname, u.middlename, u.lastname
  FROM books b
  JOIN users u ON b.user_id = u.id
  WHERE b.user_id != ?
  ORDER BY b.created_at DESC
");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
?>
<section class="card">
  <h2>Available Books</h2>
  <?php if ($res->num_rows === 0): ?>
    <div class="muted" style="padding:18px">No books available right now. Check back later or add your own book to start
      exchanging.</div>
  <?php else: ?>
    <div class="cards-grid" id="books-grid">
      <?php while ($b = $res->fetch_assoc()): ?>
        <div class="book-card">
          <img src="<?= $b['book_pic'] ? 'uploads/' . esc($b['book_pic']) : 'assets/img/book-placeholder.png' ?>"
            alt="<?= esc($b['title']) ?> cover" class="book-cover">
          <div class="book-info">
            <h3><?= esc($b['title']) ?></h3>
            <p class="muted"><?= esc($b['author']) ?></p>
            <p class="muted small">Owner:
              <?= esc($b['firstname'] . ' ' . ($b['middlename'] ? $b['middlename'] . ' ' : '') . $b['lastname']) ?></p>
          </div>
          <div class="card-actions btn-group">
            <a href="view_book.php?id=<?= (int) $b['id'] ?>" class="btn btn-sm">View</a>
            <?php if (in_array($b['id'], $requested_books)): ?>
              <button class="btn btn-sm btn-secondary" disabled>Requested</button>
            <?php else: ?>
              <button type="button" class="btn btn-sm btn-request" data-book-id="<?= (int) $b['id'] ?>"
                data-book-title="<?= esc($b['title']) ?>">
                Request
              </button>
            <?php endif; ?>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>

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
<?php $stmt->close(); ?>