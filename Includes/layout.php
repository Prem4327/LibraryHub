
<?php
function render_header(string $title, string $intro, ?string $error = null): void
{
    $current = basename($_SERVER['SCRIPT_NAME']);
    $pages = [
        'index.php' => 'Dashboard',
        'books.php' => 'Books',
        'members.php' => 'Members',
        'issue.php' => 'Issue a Book',
        'return.php' => 'Return a Book',
    ];
    $success = take_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Library</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="app">
    <aside class="sidebar">
      <div class="brand">
       <div class ="logo">
        
        <h1>LibraryHub</h1>
</div>
      </div>
      <nav aria-label="Main">
        <?php foreach ($pages as $file => $label): ?>
          <?php $active = $file === $current; ?>
          <a class="nav-btn<?= $active ? ' is-active' : '' ?>" href="<?= e($file) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
      </nav>
    </aside>

    <main class="content">
      <?php if ($success !== null): ?>
        <div class="notice" role="status"><?= e($success) ?></div>
      <?php endif; ?>
      <?php if ($error !== null): ?>
        <div class="notice is-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <header class="page-head">
        <h2><?= e($title) ?></h2>
        <p><?= e($intro) ?></p>
      </header>
<?php
}

function render_footer(): void
{
?>
    </main>
  </div>
</body>
</html>
<?php
}
