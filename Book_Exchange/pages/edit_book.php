<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in()) redirect('index.php');

$id = intval($_GET['id'] ?? 0);

// Fetch book owned by current user
$stmt = $mysqli->prepare("SELECT * FROM books WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$b) {
    flash('error', 'Book not found.');
    redirect('dashboard.php?page=my_books');
}
?>
<section class="card">
  <h2>Edit Book</h2>

  <form action="edit_book_action.php" method="post" enctype="multipart/form-data" class="form">
    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">

    <div class="form-row-2">
      <div>
        <label>Title</label>
        <input type="text" name="title" value="<?= esc($b['title']) ?>" required>
      </div>
      <div>
        <label>Author</label>
        <input type="text" name="author" value="<?= esc($b['author']) ?>" required>
      </div>
    </div>

    <div class="form-row-2">
      <div>
        <label>Edition</label>
        <input type="text" name="edition" value="<?= esc($b['edition']) ?>">
      </div>
      <div>
        <label>Replace picture</label>
        <input type="file" name="book_pic" accept="image/*">
      </div>
    </div>

    <div class="form-row-1">
      <div>
        <label>Condition / Description</label>
        <textarea name="condition_text" rows="4"><?= esc($b['condition_text']) ?></textarea>
      </div>
    </div>

    <div class="form-row-2">
      <div>
        <label>Current picture</label><br>
        <img src="<?= $b['book_pic'] ? 'uploads/' . esc($b['book_pic']) : 'assets/img/book-placeholder.png' ?>" alt="book" class="thumb">
      </div>
      <div>
        <label>Current PDF</label>
        <div class="small muted">
          <?= $b['pdf_file'] ? esc($b['pdf_file']) : 'No PDF' ?>
        </div>
        <label>Replace PDF</label>
        <input type="file" name="book_pdf" accept="application/pdf">
      </div>
    </div>

    <div class="form-actions btn-group">
      <button class="btn" type="submit">Save Changes</button>
      <a href="dashboard.php?page=my_books" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</section>