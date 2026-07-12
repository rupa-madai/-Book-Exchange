<?php
$stmt = $mysqli->prepare("SELECT * FROM books WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
?>
<section class="card">
  <h2>My Books</h2>
  <?php if ($res->num_rows === 0): ?>
    <div class="muted" style="padding:18px">No books yet — why not add your first one?</div>
    <a href="dashboard.php?page=add_book" class="btn">Add Book</a>
  <?php else: ?>
    <div class="cards-grid">
      <?php while ($b = $res->fetch_assoc()): ?>
        <div class="book-card">
          <img src="<?= $b['book_pic'] ? 'uploads/' . esc($b['book_pic']) : 'assets/img/book-placeholder.png' ?>" alt="book">
          <div class="book-info">
            <h3><?= esc($b['title']) ?></h3>
            <p class="muted"><?= esc($b['author']) ?><?= $b['edition'] ? ' — '.esc($b['edition']) : '' ?></p>
            <p class="small"><?= nl2br(esc($b['condition_text'])) ?></p>
          </div>
          <div class="card-actions btn-group">
            <a href="dashboard.php?page=edit_book&id=<?= (int)$b['id'] ?>" class="btn btn-sm">Edit</a>
            <a href="delete_book.php?id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this book?')">Delete</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>
<?php $stmt->close(); ?>