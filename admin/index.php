<!-- admin bosh sahifa (umumiy statistika) -->
 <?php
require_once __DIR__ . "/../includes/auth.php";

$admin = require_admin($pdo);

$subjectsCount = (int)$pdo->query("SELECT COUNT(*) FROM subject")->fetchColumn();
$testsCount = (int)$pdo->query("SELECT COUNT(*) FROM tests")->fetchColumn();
$questionsCount = (int)$pdo->query("SELECT COUNT(*) FROM savollar")->fetchColumn();
$usersCount = (int)$pdo->query("SELECT COUNT(*) FROM user")->fetchColumn();
$resultsCount = (int)$pdo->query("SELECT COUNT(*) FROM results")->fetchColumn();

$recentResults = $pdo->query("
    SELECT
        r.id,
        r.correct_count,
        r.total_count,
        r.percent,
        r.created_at,
        u.name,
        u.surname,
        t.title AS test_title,
        s.name AS subject_name
    FROM results r
    JOIN user u ON r.user_id = u.id
    JOIN tests t ON r.test_id = t.id
    JOIN subject s ON t.subject_id = s.id
    ORDER BY r.created_at DESC
    LIMIT 10
")->fetchAll();

$pageTitle = "Admin panel — Online test";
require_once __DIR__ . "/../includes/header.php";
?>

<main class="container main-section">
  <section class="card" style="margin-bottom: 24px;">
    <h2>Admin boshqaruv paneli</h2>
    <p class="muted">Fanlar, testlar, savollar va foydalanuvchilar natijalarini shu yerdan boshqaring.</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin: 18px 0;">
      <div class="card" style="border: 1px solid #e2e8f0; padding: 14px;">
        <div class="muted" style="font-size: 13px;">Fanlar</div>
        <div style="font-size: 24px; font-weight: 700;"><?= $subjectsCount ?></div>
      </div>
      <div class="card" style="border: 1px solid #e2e8f0; padding: 14px;">
        <div class="muted" style="font-size: 13px;">Testlar</div>
        <div style="font-size: 24px; font-weight: 700;"><?= $testsCount ?></div>
      </div>
      <div class="card" style="border: 1px solid #e2e8f0; padding: 14px;">
        <div class="muted" style="font-size: 13px;">Savollar</div>
        <div style="font-size: 24px; font-weight: 700;"><?= $questionsCount ?></div>
      </div>
      <div class="card" style="border: 1px solid #e2e8f0; padding: 14px;">
        <div class="muted" style="font-size: 13px;">Foydalanuvchilar</div>
        <div style="font-size: 24px; font-weight: 700;"><?= $usersCount ?></div>
      </div>
      <div class="card" style="border: 1px solid #e2e8f0; padding: 14px;">
        <div class="muted" style="font-size: 13px;">Topshirilgan testlar</div>
        <div style="font-size: 24px; font-weight: 700;"><?= $resultsCount ?></div>
      </div>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
      <a href="<?= htmlspecialchars(base_url("admin/subjects/index.php")) ?>" class="btn-primary">Fanlarni boshqarish</a>
      <a href="<?= htmlspecialchars(base_url("admin/tests/index.php")) ?>" class="btn-primary">Testlarni boshqarish</a>
      <a href="<?= htmlspecialchars(base_url("admin/savollar/index.php")) ?>" class="btn-primary">Savollarni boshqarish</a>
      <a href="<?= htmlspecialchars(base_url("admin/subjects/results.php")) ?>" class="btn-soft">Barcha natijalar</a>
    </div>
  </section>

  <section class="card">
    <h3>So‘nggi topshirilgan testlar</h3>
    <?php if (empty($recentResults)): ?>
      <p class="muted" style="margin-top: 12px;">Hali hech kim test topshirmagan.</p>
    <?php else: ?>
      <div style="overflow-x: auto; margin-top: 12px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
          <thead>
            <tr style="border-bottom: 2px solid #e2e8f0;">
              <th style="padding: 10px;">Foydalanuvchi</th>
              <th style="padding: 10px;">Fan</th>
              <th style="padding: 10px;">Test</th>
              <th style="padding: 10px;">Natija</th>
              <th style="padding: 10px;">Foiz</th>
              <th style="padding: 10px;">Sana</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentResults as $row): ?>
              <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 10px;"><?= htmlspecialchars($row["name"] . " " . $row["surname"]) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($row["subject_name"]) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($row["test_title"]) ?></td>
                <td style="padding: 10px;"><?= (int)$row["correct_count"] ?> / <?= (int)$row["total_count"] ?></td>
                <td style="padding: 10px;"><strong><?= (int)$row["percent"] ?>%</strong></td>
                <td style="padding: 10px;" class="muted"><?= htmlspecialchars($row["created_at"]) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>