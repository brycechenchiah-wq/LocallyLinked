<?php
// shared header for all pages
$pageTitle = $pageTitle ?? 'LocallyLinked';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>LocallyLinked - <?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(appRoot()) ?>/style.css">
</head>
<body>
  <header>
    <h1><?= htmlspecialchars($pageTitle) ?></h1>
    <?php if (($pageTitle ?? '') === 'LocallyLinked'): ?>
    <div class="logo">LL</div>
    <?php endif; ?>
  </header>

  <?php if ($flash): ?>
  <div class="flash flash-<?= htmlspecialchars($flash['type']) ?>">
    <?= htmlspecialchars($flash['message']) ?>
  </div>
  <?php endif; ?>

  <main>
