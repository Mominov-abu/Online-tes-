<?php
require_once __DIR__ . "/../../includes/auth.php";

$user = require_login($pdo);

$subjects = $pdo->query("SELECT id, name FROM subject ORDER BY name ASC")->fetchAll();
$selectedSubject = isset($_GET["subject_id"]) && $_GET["subject_id"] !== "" ? (int)$_GET["subject_id"] : 0;

if ($selectedSubject > 0) {
    $stmt = $pdo->prepare("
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
        WHERE t.subject_id = :subject_id
        GROUP BY t.id, t.title, t.level, t.description, t.duration_minutes, t.subject_id, s.name
        ORDER BY t.id ASC
    ");
    $stmt->execute(["subject_id" => $selectedSubject]);
    $tests = $stmt->fetchAll();
} else {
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
}

$pageTitle = "Testlar ro‘yxati — Online test";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <div>
        <h2>Testlar</h2>
        <p class="muted">Fanni tanlang va testni boshlang.</p>
      </div>
      <a href="<?= htmlspecialchars(base_url("user/index.php")) ?>" class="btn-soft">Kabinetga qaytish</a>
    </div>

    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin: 16px 0;">
      <a href="<?= htmlspecialchars(base_url("user/tests/index.php")) ?>" class="<?= $selectedSubject === 0 ? "btn-primary" : "btn-soft" ?>">Barchasi</a>
      <?php foreach ($subjects as $sub): ?>
        <a href="<?= htmlspecialchars(base_url("user/tests/index.php?subject_id=" . (int)$sub["id"])) ?>" class="<?= $selectedSubject === (int)$sub["id"] ? "btn-primary" : "btn-soft" ?>">
          <?= htmlspecialchars($sub["name"]) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($tests)): ?>
      <p class="muted">Ushbu tanlov bo‘yicha testlar topilmadi.</p>
    <?php else: ?>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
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
</main>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>