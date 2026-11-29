<?php
require __DIR__ . '/includes/lib.php';
require __DIR__ . '/includes/layout.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        flash(return_book((int) ($_POST['returnBook'] ?? 0)));
        redirect('return.php');
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}

$books = db()->query(
    'SELECT b.book_id, b.title, m.name
       FROM books b
       JOIN issues i ON i.book_id = b.book_id AND i.return_date IS NULL
       JOIN members m ON m.member_id = i.member_id
      ORDER BY b.title'
)->fetchAll();

render_header('Return a book', 'Late returns are fined Rs. ' . FINE_PER_DAY . ' for each day overdue.', $error);
?>
<form method="post" action="return.php" class="form-stack" autocomplete="off">
  <label>Book on loan
    <select name="returnBook" required>
      <?php if (!$books): ?>
        <option value="">No books are on loan</option>
      <?php endif; ?>
      <?php foreach ($books as $book): ?>
        <option value="<?= (int) $book['book_id'] ?>"><?= e($book['title']) ?> (with <?= e($book['name']) ?>)</option>
      <?php endforeach; ?>
    </select>
  </label>

  <button type="submit" class="btn">Return book</button>
</form>
<?php render_footer();
