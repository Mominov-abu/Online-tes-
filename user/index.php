<?php
require_once __DIR__ . "/../includes/auth.php";

$user = require_login($pdo);

$subjects = $pdo->query("SELECT id, name FROM subject ORDER BY name ASC")->fetchAll();

$tests = $pdo->query("
    SELECT
        t.id,
        t.title,
        t.level,
        t.description,
        t.duration_minutes,
        t.subject_id,
        s.name AS subject_name,
        COUNT(sv.id) AS question_count
    FROM tests t
    JOIN subject s ON t.subject_id = s.id
    LEFT JOIN savollar sv ON sv.test_id = t.id
    GROUP BY t.id, t.title, t.level, t.description, t.duration_minutes, t.subject_id, s.name
    ORDER BY t.id ASC
")->fetchAll();

$resStmt = $pdo->prepare("
    SELECT
        r.id,
        r.correct_count,
        r.total_count,
        r.percent,
        r.created_at,
        t.title AS test_title,
        s.name AS subject_name
    FROM results r
    JOIN tests t ON r.test_id = t.id
    JOIN subject s ON t.subject_id = s.id
    WHERE r.user_id = :user_id
    ORDER BY r.created_at DESC
");
$resStmt->execute(["user_id" => (int)$user["id"]]);
$myResults = $resStmt->fetchAll();

$pageTitle = "Shaxsiy kabinet — Online test";
require_once __DIR__ . "/../includes/header.php";
?>

<main class="container main-section">
  <section class="card" style="margin-bottom: 24px;">
    <h2>Xush kelibsiz, <?= htmlspecialchars($user["name"] . " " . $user["surname"]) ?>!</h2>
    <p class="muted">
      Email: <strong><?= htmlspecialchars($user["email"]) ?></strong>
      <?php if (!empty($user["subject_name"])): ?>
        • Yo‘nalish: <strong><?= htmlspecialchars($user["subject_name"]) ?></strong>
      <?php endif; ?>
    </p>
  </section>

  <section class="card" style="margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <div>
        <h2>Mavjud testlar</h2>
        <p class="muted">Boshlash uchun o‘zingizga mos testni tanlang.</p>
      </div>
      <a href="<?= htmlspecialchars(base_url("user/tests/index.php")) ?>" class="btn-soft">Barcha testlarni ko‘rish</a>
    </div>

    <?php if (empty($tests)): ?>
      <p class="muted" style="margin-top: 12px;">Hozircha testlar mavjud emas.</p>
    <?php else: ?>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-top: 16px;">
        <?php foreach ($tests as $test): ?>
          <div class="card" style="border: 1px solid #e2e8f0; padding: 16px;">
            <span class="muted" style="font-size: 13px;"><?= htmlspecialchars($test["subject_name"]) ?> • <?= htmlspecialchars($test["level"]) ?></span>
            <h3 style="margin: 6px 0;"><?= htmlspecialchars($test["title"]) ?></h3>
            <p class="muted" style="font-size: 14px; margin-bottom: 10px;"><?= htmlspecialchars($test["description"]) ?></p>
            <p style="font-size: 13px; margin-bottom: 14px;">
              Savollar: <strong><?= (int)$test["question_count"] ?> ta</strong> • Vaqt: <strong><?= (int)$test["duration_minutes"] ?> daqiqa</strong>
            </p>
            <a href="<?= htmlspecialchars(base_url("user/tests/take.php?test_id=" . (int)$test["id"])) ?>" class="btn-primary">Testni boshlash</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="card">
    <h2>Natijalarim</h2>
    <?php if (empty($myResults)): ?>
      <p class="muted" style="margin-top: 12px;">Siz hali birorta ham test topshirmagansiz.</p>
    <?php else: ?>
      <div style="overflow-x: auto; margin-top: 12px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
          <thead>
            <tr style="border-bottom: 2px solid #e2e8f0;">
              <th style="padding: 10px;">Fan</th>
              <th style="padding: 10px;">Test</th>
              <th style="padding: 10px;">To‘g‘ri javoblar</th>
              <th style="padding: 10px;">Natija (%)</th>
              <th style="padding: 10px;">Sana</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($myResults as $row): ?>
              <tr style="border-bottom: 1px solid #f1f5f9;">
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