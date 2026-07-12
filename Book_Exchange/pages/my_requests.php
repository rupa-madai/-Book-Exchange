<?php
$stmt = $mysqli->prepare("
  SELECT r.*, b.title, b.pdf_file, u.firstname, u.middlename, u.lastname
  FROM requests r
  JOIN books b ON r.book_id = b.id
  JOIN users u ON b.user_id = u.id
  WHERE r.requester_id = ?
  ORDER BY r.created_at DESC
");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
?>
<section class="card">
  <h2>My Requests</h2>
  <?php if ($res->num_rows === 0): ?>
    <div class="muted" style="padding:18px">You have not requested any books yet.</div>
  <?php else: ?>
    <div class="list">
      <?php while ($r = $res->fetch_assoc()): ?>
  <div class="request-row">
    <div class="meta">
      <strong><?= esc($r['title']) ?></strong>
      <div class="muted small">Owner: <?= esc($r['firstname'].' '.$r['middlename'].' '.$r['lastname']) ?></div>
      <div class="muted small">Status: <?= esc($r['status']) ?></div>
      <div class="muted small">My Message: <?= nl2br(esc($r['message'])) ?></div>
      <?php if (!empty($r['owner_message'])): ?>
        <div class="small">Owner’s response: <?= nl2br(esc($r['owner_message'])) ?></div>
      <?php endif; ?>

      <?php if ($r['status'] === 'accepted' && !empty($r['pdf_file'])): ?>
        <div class="small btn-group">
          <a href="download.php?book_id=<?= (int)$r['book_id'] ?>" class="btn btn-sm btn-success">Download PDF</a>
        </div>
      <?php endif; ?>
    </div>
    <div class="actions btn-group">
      <a href="request_action.php?action=edit&id=<?= (int)$r['id'] ?>" class="btn btn-sm">Edit</a>
      <a href="request_action.php?action=delete&id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this request?')">Delete</a>
    </div>
  </div>
<?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>
<?php $stmt->close(); ?>