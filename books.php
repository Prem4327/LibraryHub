<?php
require __DIR__ . '/includes/lib.php';
require __DIR__ . '/includes/layout.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        flash(add_book($_POST['bookTitle'] ?? '', $_POST['bookAuthor'] ?? ''));
        redirect('books.php');
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}

$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';
$stmt = db()->prepare(
    'SELECT book_id, title, author, available FROM books
      WHERE title LIKE ? OR author LIKE ?
      ORDER BY book_id'
);
$stmt->execute([$like, $like]);
$books = $stmt->fetchAll();

render_header('Books', 'Add titles to the shelf and search what you have.', $error);
?>
<form method="post" action="books.php" class="form-row" autocomplete="off">
  <label>Book name
    <input name="bookTitle" required maxlength="150" value="<?= e($_POST['bookTitle'] ?? '') ?>">
  </label>
  <label>Author
    <input name="bookAuthor" required maxlength="100" value="<?= e($_POST['bookAuthor'] ?? '') ?>">
  </label>
  <button type="submit" class="btn">Add book</button>
</form>

<form method="get" action="books.php" class="toolbar">
  <label>Search
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Title or author">
  </label>
</form>

<?php if (!$books): ?>
  <p class="empty"><?= $q !== '' ? 'No books match your search.' : 'No books yet. Add the first one above.' ?></p>
<?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Title</th><th>Author</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php foreach ($books as $book): ?>
          <tr>
            <td><?= (int) $book['book_id'] ?></td>
            <td><?= e($book['title']) ?></td>
            <td><?= e($book['author']) ?></td>
            <td>
              <?php if ((int) $book['available'] === 1): ?>
                <span class="tag is-ok">Available</span>
              <?php else: ?>
                <span class="tag">Issued</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php render_footer();
