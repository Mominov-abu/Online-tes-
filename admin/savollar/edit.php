<?php
require_once __DIR__ . "/../../includes/auth.php";

$admin = require_admin($pdo);

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
    header("Location: " . base_url("admin/savollar/index.php"));
    exit;
}

$stmt = $pdo->prepare("
    SELECT id, test_id, question_text, option_a, option_b, option_c, option_d, correct_option
    FROM savollar
    WHERE id = :id
    LIMIT 1
");
$stmt->execute(["id" => $id]);
$question = $stmt->fetch();

if (!$question) {
    header("Location: " . base_url("admin/savollar/index.php"));
    exit;
}

$tests = $pdo->query("
    SELECT t.id, t.title, s.name AS subject_name
    FROM tests t
    JOIN subject s ON t.subject_id = s.id
    ORDER BY t.id DESC
")->fetchAll();

$error = "";
$old = [
    "test_id" => (string)$question["test_id"],
    "question_text" => $question["question_text"],
    "option_a" => $question["option_a"],
    "option_b" => $question["option_b"],
    "option_c" => $question["option_c"],
    "option_d" => $question["option_d"],
    "correct_option" => strtoupper((string)$question["correct_option"]),
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["test_id"] = $_POST["test_id"] ?? "";
    $old["question_text"] = trim($_POST["question_text"] ?? "");
    $old["option_a"] = trim($_POST["option_a"] ?? "");
    $old["option_b"] = trim($_POST["option_b"] ?? "");
    $old["option_c"] = trim($_POST["option_c"] ?? "");
    $old["option_d"] = trim($_POST["option_d"] ?? "");
    $old["correct_option"] = strtoupper(trim($_POST["correct_option"] ?? "A"));

    $testId = (int)$old["test_id"];
    $validOptions = ["A", "B", "C", "D"];

    $chkTest = $pdo->prepare("SELECT id FROM tests WHERE id = :id LIMIT 1");
    $chkTest->execute(["id" => $testId]);

    if ($testId <= 0 || !$chkTest->fetch()) {
        $error = "Testni tanlang.";
    } elseif ($old["question_text"] === "") {
        $error = "Savol matnini kiriting.";
    } elseif ($old["option_a"] === "" || $old["option_b"] === "" || $old["option_c"] === "" || $old["option_d"] === "") {
        $error = "Barcha 4 ta variantni (A, B, C, D) to‘ldiring.";
    } elseif (!in_array($old["correct_option"], $validOptions, true)) {
        $error = "To‘g‘ri javob faqat A, B, C yoki D bo‘lishi kerak.";
    } else {
        $upd = $pdo->prepare("
            UPDATE savollar
            SET test_id = :test_id,
                question_text = :question_text,
                option_a = :option_a,
                option_b = :option_b,
                option_c = :option_c,
                option_d = :option_d,
                correct_option = :correct_option
            WHERE id = :id
        ");
        $upd->execute([
            "test_id" => $testId,
            "question_text" => $old["question_text"],
            "option_a" => $old["option_a"],
            "option_b" => $old["option_b"],
            "option_c" => $old["option_c"],
            "option_d" => $old["option_d"],
            "correct_option" => $old["correct_option"],
            "id" => $id,
        ]);

        header("Location: " . base_url("admin/savollar/index.php?test_id=" . $testId . "&status=updated"));
        exit;
    }
}

$pageTitle = "Savolni tahrirlash — Admin";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card" style="max-width: 660px; margin: 24px auto;">
    <h2>Savolni tahrirlash</h2>

    <?php if ($error !== ""): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #fee2e2; color: #991b1b;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div style="margin-bottom: 12px;">
        <label for="test_id">Test</label>
        <select id="test_id" name="test_id" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
          <?php foreach ($tests as $t): ?>
            <option value="<?= (int)$t["id"] ?>" <?= ((string)$old["test_id"] === (string)$t["id"]) ? "selected" : "" ?>>
              <?= htmlspecialchars($t["subject_name"] . " — " . $t["title"]) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="margin-bottom: 12px;">
        <label for="question_text">Savol matni</label>
        <textarea id="question_text" name="question_text" rows="3" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;"><?= htmlspecialchars($old["question_text"]) ?></textarea>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 12px; margin-bottom: 12px;">
        <div>
          <label for="option_a">A variant</label>
          <input type="text" id="option_a" name="option_a" value="<?= htmlspecialchars($old["option_a"]) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
        </div>
        <div>
          <label for="option_b">B variant</label>
          <input type="text" id="option_b" name="option_b" value="<?= htmlspecialchars($old["option_b"]) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
        </div>
        <div>
          <label for="option_c">C variant</label>
          <input type="text" id="option_c" name="option_c" value="<?= htmlspecialchars($old["option_c"]) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
        </div>
        <div>
          <label for="option_d">D variant</label>
          <input type="text" id="option_d" name="option_d" value="<?= htmlspecialchars($old["option_d"]) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
        </div>
      </div>

      <div style="margin-bottom: 16px;">
        <label for="correct_option">To‘g‘ri javob</label>
        <select id="correct_option" name="correct_option" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
          <?php foreach (["A", "B", "C", "D"] as $opt): ?>
            <option value="<?= $opt ?>" <?= $old["correct_option"] === $opt ? "selected" : "" ?>><?= $opt ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <button type="submit" class="btn-primary">Yangilash</button>
        <a href="<?= htmlspecialchars(base_url("admin/savollar/index.php")) ?>" class="btn-soft">Bekor qilish</a>
      </div>
    </form>
  </section>
</main>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>