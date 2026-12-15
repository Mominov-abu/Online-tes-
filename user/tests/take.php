<?php
require_once __DIR__ . "/../../includes/auth.php";

$user = require_login($pdo);

$testId = isset($_GET["test_id"]) ? (int)$_GET["test_id"] : 0;
if ($testId <= 0) {
    header("Location: " . base_url("user/tests/index.php"));
    exit;
}

$testStmt = $pdo->prepare("
    SELECT t.id, t.title, t.level, t.description, t.duration_minutes, s.name AS subject_name
    FROM tests t
    JOIN subject s ON t.subject_id = s.id
    WHERE t.id = :id
    LIMIT 1
");
$testStmt->execute(["id" => $testId]);
$test = $testStmt->fetch();

if (!$test) {
    header("Location: " . base_url("user/tests/index.php"));
    exit;
}

$qStmt = $pdo->prepare("
    SELECT id, question_text, option_a, option_b, option_c, option_d
    FROM savollar
    WHERE test_id = :test_id
    ORDER BY id ASC
");
$qStmt->execute(["test_id" => $testId]);
$questions = $qStmt->fetchAll();

$pageTitle = $test["title"] . " — Test topshirish";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <div>
        <span class="muted"><?= htmlspecialchars($test["subject_name"]) ?> • <?= htmlspecialchars($test["level"]) ?></span>
        <h2 style="margin: 4px 0;"><?= htmlspecialchars($test["title"]) ?></h2>
        <p class="muted"><?= htmlspecialchars($test["description"]) ?></p>
      </div>
      <div style="text-align: right;">
        <div class="muted" style="font-size: 13px;">Qolgan vaqt</div>
        <div id="timerBox" style="font-size: 22px; font-weight: 700;">
          <?= sprintf("%02d:00", (int)$test["duration_minutes"]) ?>
        </div>
      </div>
    </div>

    <?php if (empty($questions)): ?>
      <p class="muted" style="margin-top: 16px;">Bu testga hali savollar kiritilmagan.</p>
      <a href="<?= htmlspecialchars(base_url("user/tests/index.php")) ?>" class="btn-soft" style="margin-top: 12px; display: inline-block;">Testlarga qaytish</a>
    <?php else: ?>
      <form id="testForm" method="POST" action="<?= htmlspecialchars(base_url("user/tests/result.php")) ?>" style="margin-top: 20px;">
        <input type="hidden" name="test_id" value="<?= (int)$test["id"] ?>">

        <?php foreach ($questions as $index => $q): ?>
          <?php
          $options = [
              "A" => $q["option_a"],
              "B" => $q["option_b"],
              "C" => $q["option_c"],
              "D" => $q["option_d"],
          ];
          ?>
          <div class="card" style="border: 1px solid #e2e8f0; padding: 16px; margin-bottom: 16px;">
            <h3 style="margin-bottom: 12px;">
              <?= ($index + 1) ?>. <?= htmlspecialchars($q["question_text"]) ?>
            </h3>

            <div style="display: flex; flex-direction: column; gap: 8px;">
              <?php foreach ($options as $letter => $optText): ?>
                <label style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; cursor: pointer;">
                  <input type="radio" name="answers[<?= (int)$q["id"] ?>]" value="<?= $letter ?>">
                  <span><strong><?= $letter ?>)</strong> <?= htmlspecialchars($optText) ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>

        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <button type="submit" class="btn-primary">Testni yakunlash</button>
          <a href="<?= htmlspecialchars(base_url("user/tests/index.php")) ?>" class="btn-soft">Bekor qilish</a>
        </div>
      </form>

      <script>
        (function () {
          let remainingSeconds = <?= max(1, (int)$test["duration_minutes"]) * 60 ?>;
          const timerEl = document.getElementById("timerBox");
          const formEl = document.getElementById("testForm");

          function renderTime() {
            const mins = Math.floor(remainingSeconds / 60);
            const secs = remainingSeconds % 60;
            timerEl.textContent = String(mins).padStart(2, "0") + ":" + String(secs).padStart(2, "0");
          }

          renderTime();

          const interval = setInterval(function () {
            remainingSeconds -= 1;
            if (remainingSeconds <= 0) {
              clearInterval(interval);
              renderTime();
              formEl.submit();
              return;
            }
            renderTime();
          }, 1000);
        })();
      </script>
    <?php endif; ?>
  </section>
</main>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>