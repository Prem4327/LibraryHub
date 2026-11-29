<?php
require __DIR__ . '/includes/lib.php';
require __DIR__ . '/includes/layout.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        flash(issue_book((int) ($_POST['issueBook'] ?? 0), (int) ($_POST['issueMember'] ?? 0)));
        redirect('issue.php');
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}

$pdo = db();
$books = $pdo->query('SELECT book_id, title FROM books WHERE available = TRUE ORDER BY title')->fetchAll();
$members = $pdo->query('SELECT member_id, name FROM members ORDER BY name')->fetchAll();

render_header('Issue a book', 'Loans run for ' . LOAN_DAYS . ' days from today.', $error);
?>
<form method="post" action="issue.php" class="form-stack" autocomplete="off">
  <label>Book
    <select name="issueBook" required>
      <?php if (!$books): ?>
        <option value="">No books are available</option>
      <?php endif; ?>
      <?php foreach ($books as $book): ?>
        <option value="<?= (int) $book['book_id'] ?>"><?= e($book['title']) ?> (ID <?= (int) $book['book_id'] ?>)</option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Member
    <select name="issueMember" required>
      <?php if (!$members): ?>
        <option value="">Add a member first</option>
      <?php endif; ?>
      <?php foreach ($members as $member): ?>
        <option value="<?= (int) $member['member_id'] ?>"><?= e($member['name']) ?> (ID <?= (int) $member['member_id'] ?>)</option>
      <?php endforeach; ?>
    </select>
  </label>

  <button type="submit" class="btn">Issue book</button>
</form>
<?php render_footer();
