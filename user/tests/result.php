<?php
require_once __DIR__ . "/../../includes/auth.php";

$user = require_login($pdo);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . base_url("user/tests/index.php"));
    exit;
}

$testId = isset($_POST["test_id"]) ? (int)$_POST["test_id"] : 0;
$submittedAnswers = isset($_POST["answers"]) && is_array($_POST["answers"]) ? $_POST["answers"] : [];

$testStmt = $pdo->prepare("
    SELECT t.id, t.title, t.level, s.name AS subject_name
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
    SELECT id, question_text, option_a, option_b, option_c, option_d, correct_option
    FROM savollar
    WHERE test_id = :test_id
    ORDER BY id ASC
");
$qStmt->execute(["test_id" => $testId]);
$questions = $qStmt->fetchAll();

$totalCount = count($questions);
$correctCount = 0;
$details = [];

foreach ($questions as $q) {
    $qid = (int)$q["id"];
    $correctOpt = strtoupper(trim((string)$q["correct_option"]));
    $userOpt = isset($submittedAnswers[$qid]) ? strtoupper(trim((string)$submittedAnswers[$qid])) : "";
    $isCorrect = ($userOpt !== "" && $userOpt === $correctOpt);

    if ($isCorrect) {
        $correctCount++;
    }

    $details[] = [
        "question_text" => $q["question_text"],
        "user_opt" => $userOpt !== "" ? $userOpt : "Belgilanmagan",
        "correct_opt" => $correctOpt,
        "is_correct" => $isCorrect,
    ];
}

$percent = $totalCount > 0 ? (int)round(($correctCount / $totalCount) * 100) : 0;

if ($totalCount > 0) {
    $ins = $pdo->prepare("
        INSERT INTO results (user_id, test_id, correct_count, total_count, percent)
        VALUES (:user_id, :test_id, :correct_count, :total_count, :percent)
    ");
    $ins->execute([
        "user_id" => (int)$user["id"],
        "test_id" => $testId,
        "correct_count" => $correctCount,
        "total_count" => $totalCount,
        "percent" => $percent,
    ]);
}

$pageTitle = "Test natijasi — Online test";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card" style="margin-bottom: 24px;">
    <h2>Test yakunlandi!</h2>
    <p class="muted"><?= htmlspecialchars($test["subject_name"]) ?> • <?= htmlspecialchars($test["title"]) ?></p>

    <div style="display: flex; gap: 24px; flex-wrap: wrap; margin: 18px 0;">
      <div>
        <div class="muted" style="font-size: 13px;">To‘g‘ri javoblar</div>
        <div style="font-size: 24px; font-weight: 700;"><?= $correctCount ?> / <?= $totalCount ?></div>
      </div>
      <div>
        <div class="muted" style="font-size: 13px;">Natija</div>
        <div style="font-size: 24px; font-weight: 700;"><?= $percent ?>%</div>
      </div>
    </div>

    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
      <a href="<?= htmlspecialchars(base_url("user/tests/take.php?test_id=" . $testId)) ?>" class="btn-primary">Qayta ishlash</a>
      <a href="<?= htmlspecialchars(base_url("user/index.php")) ?>" class="btn-soft">Shaxsiy kabinet</a>
    </div>
  </section>

  <?php if (!empty($details)): ?>
    <section class="card">
      <h3>Savollar tahlili</h3>
      <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 12px;">
        <?php foreach ($details as $idx => $item): ?>
          <div style="padding: 12px; border-radius: 8px; border: 1px solid <?= $item["is_correct"] ? "#86efac" : "#fca5a5" ?>; background: <?= $item["is_correct"] ? "#f0fdf4" : "#fef2f2" ?>;">
            <div style="font-weight: 600;"><?= ($idx + 1) ?>. <?= htmlspecialchars($item["question_text"]) ?></div>
            <div style="font-size: 14px; margin-top: 6px;">
              Sizning javobingiz: <strong><?= htmlspecialchars($item["user_opt"]) ?></strong> •
              To‘g‘ri javob: <strong><?= htmlspecialchars($item["correct_opt"]) ?></strong>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>