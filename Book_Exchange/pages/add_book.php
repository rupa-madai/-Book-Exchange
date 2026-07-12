<section class="card">
  <h2>Add Book</h2>
  <form action="add_book.php" method="post" enctype="multipart/form-data" class="form">
    <div class="form-row-2">
      <div>
        <label>Title</label>
        <input type="text" name="title" required>
      </div>
      <div>
        <label>Author</label>
        <input type="text" name="author" required>
      </div>
    </div>

    <div class="form-row-2">
      <div>
        <label>Edition</label>
        <input type="text" name="edition">
      </div>
      <div>
        <label>Book picture (optional)</label>
        <input type="file" name="book_pic" accept="image/*">
      </div>
    </div>

    <div class="form-row-2">
      <div>
        <label>Condition / Description</label>
        <textarea name="condition_text" rows="4"></textarea>
      </div>
      <div>
        <label>Book PDF (required)</label>
        <input type="file" name="book_pdf" accept="application/pdf" required>
      </div>
    </div>

    <div class="form-actions btn-group">
      <button class="btn" type="submit">Add Book</button>
      <a href="dashboard.php?page=my_books" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</section>