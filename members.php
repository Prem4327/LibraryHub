<?php
require __DIR__ . '/includes/lib.php';
require __DIR__ . '/includes/layout.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        flash(add_member($_POST['memberName'] ?? '', $_POST['memberPhone'] ?? ''));
        redirect('members.php');
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}

$members = db()->query(
    'SELECT m.member_id, m.name, m.phone, COUNT(i.issue_id) AS loans
       FROM members m
       LEFT JOIN issues i ON i.member_id = m.member_id AND i.return_date IS NULL
      GROUP BY m.member_id, m.name, m.phone
      ORDER BY m.member_id'
)->fetchAll();

render_header('Members', 'Register readers who can borrow books.', $error);
?>
<form method="post" action="members.php" class="form-row" autocomplete="off">
  <label>Name
    <input name="memberName" required maxlength="100" value="<?= e($_POST['memberName'] ?? '') ?>">
  </label>
  <label>Phone
    <input name="memberPhone" type="tel" inputmode="tel" maxlength="15" value="<?= e($_POST['memberPhone'] ?? '') ?>">
  </label>
  <button type="submit" class="btn">Add member</button>
</form>

<?php if (!$members): ?>
  <p class="empty">No members yet. Add the first one above.</p>
<?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Name</th><th>Phone</th><th>Books on loan</th></tr>
      </thead>
      <tbody>
        <?php foreach ($members as $member): ?>
          <tr>
            <td><?= (int) $member['member_id'] ?></td>
            <td><?= e($member['name']) ?></td>
            <td><?= e($member['phone'] ?? '-') ?></td>
            <td><?= (int) $member['loans'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php render_footer();
