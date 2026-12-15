<?php
if (!isset($pageTitle)) {
    $pageTitle = "Online test";
}
$loggedUser = isset($pdo) ? current_user($pdo) : null;
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(base_url("style.css")) ?>">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <a href="<?= htmlspecialchars(base_url($loggedUser ? "user/index.php" : "auth/login.php")) ?>" class="logo">Online test<span>.</span></a>

      <?php if ($loggedUser): ?>
        <nav class="nav">
          <a href="<?= htmlspecialchars(base_url("user/index.php")) ?>">Shaxsiy kabinet</a>
          <a href="<?= htmlspecialchars(base_url("user/tests/index.php")) ?>">Testlar</a>
        </nav>
      <?php endif; ?>

      <div class="topbar-right">
        <?php if ($loggedUser): ?>
          <span class="help-text"><?= htmlspecialchars($loggedUser["name"] . " " . $loggedUser["surname"]) ?></span>
          <a href="<?= htmlspecialchars(base_url("auth/logout.php")) ?>" class="btn-soft">Chiqish</a>
        <?php else: ?>
          <a href="<?= htmlspecialchars(base_url("auth/register.php")) ?>" class="help-text">Ro‘yxatdan o‘tish</a>
          <a href="<?= htmlspecialchars(base_url("auth/login.php")) ?>" class="btn-soft">Kirish</a>
        <?php endif; ?>
      </div>
    </div>
  </header>