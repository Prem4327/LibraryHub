<?php
require __DIR__ . '/includes/lib.php';
require __DIR__ . '/includes/layout.php';

$pdo = db();
$counts = $pdo->query(
    'SELECT
        (SELECT COUNT(*) FROM books) AS books,
        (SELECT COUNT(*) FROM books WHERE available = TRUE) AS available,
        (SELECT COUNT(*) FROM issues WHERE return_date IS NULL) AS on_loan,
        (SELECT COUNT(*) FROM members) AS members'
)->fetch();

$today = today();
$overdueStmt = $pdo->prepare('SELECT COUNT(*) FROM issues WHERE return_date IS NULL AND due_date < ?');
$overdueStmt->execute([$today]);
$overdue = (int) $overdueStmt->fetchColumn();

$loans = $pdo->query(
    'SELECT b.title, m.name, i.issue_date, i.due_date
       FROM issues i
       JOIN books b ON b.book_id = i.book_id
       JOIN members m ON m.member_id = i.member_id
      WHERE i.return_date IS NULL
      ORDER BY i.due_date'
)->fetchAll();

render_header('Dashboard', '');
?>
<dl class="stats">
  <div><dt>Books</dt><dd><?= (int) $counts['books'] ?></dd></div>
  <div><dt>Available</dt><dd><?= (int) $counts['available'] ?></dd></div>
  <div><dt>On loan</dt><dd><?= (int) $counts['on_loan'] ?></dd></div>
  <div class="<?= $overdue > 0 ? 'is-alert' : '' ?>"><dt>Overdue</dt><dd><?= $overdue ?></dd></div>
  <div><dt>Members</dt><dd><?= (int) $counts['members'] ?></dd></div>
</dl>

<h3>Books on loan</h3>
<?php if (!$loans): ?>
  <p class="empty">Nothing is on loan right now.</p>
<?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Book</th><th>Member</th><th>Issued</th><th>Due</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php foreach ($loans as $loan): ?>
          <?php $isOverdue = $loan['due_date'] < $today; ?>
          <tr>
            <td><?= e($loan['title']) ?></td>
            <td><?= e($loan['name']) ?></td>
            <td><?= e($loan['issue_date']) ?></td>
            <td><?= e($loan['due_date']) ?></td>
            <td><span class="tag<?= $isOverdue ? ' is-overdue' : '' ?>"><?= $isOverdue ? 'Overdue' : 'On time' ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php render_footer();
