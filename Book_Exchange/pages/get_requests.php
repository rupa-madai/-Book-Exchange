<?php
$stmt = $mysqli->prepare("
  SELECT r.*, b.title, req.firstname AS req_first, req.middlename AS req_mid, req.lastname AS req_last
  FROM requests r
  JOIN books b ON r.book_id = b.id
  JOIN users req ON r.requester_id = req.id
  WHERE b.user_id = ?
  ORDER BY r.created_at DESC
");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
?>
<section class="card">
  <h2>Requests For My Books</h2>
  <?php if ($res->num_rows === 0): ?>
    <div class="muted" style="padding:18px">No one has requested your books yet.</div>
  <?php else: ?>
    <div class="list">
      <?php while ($r = $res->fetch_assoc()): ?>
        <div class="request-row">
          <div class="meta">
            <strong><?= esc($r['title']) ?></strong>
            <div class="muted small">Requester: <?= esc($r['req_first'] . ' ' . $r['req_mid'] . ' ' . $r['req_last']) ?></div>
            <div class="muted small">Message: <?= nl2br(esc($r['message'])) ?></div>
            <div class="muted small">Status: <?= esc($r['status']) ?></div>
          </div>
          <div class="actions">
            <form action="request_action.php" method="post" class="inline">
              <input type="hidden" name="action" value="update_status">
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <select name="status">
                <option value="submitted" <?= $r['status']=='submitted' ? 'selected' : '' ?>>submitted</option>
                <option value="accepted" <?= $r['status']=='accepted' ? 'selected' : '' ?>>accepted</option>
                <option value="declined" <?= $r['status']=='declined' ? 'selected' : '' ?>>declined</option>
              </select>
              <input type="text" name="owner_message" placeholder="Message to requester" value="<?= esc($r['owner_message']) ?>">
              <button class="btn btn-sm" type="submit">Update</button>
            </form>
            <a href="request_action.php?action=delete&id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this request? This will decline it.')">Delete</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>
<?php $stmt->close(); ?>