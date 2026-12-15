<?php
require_once __DIR__ . "/../../includes/auth.php";

$admin = require_admin($pdo);

$subjects = $pdo->query("SELECT id, name FROM subject ORDER BY name ASC")->fetchAll();

$error = "";
$old = [
    "subject_id" => "",
    "title" => "",
    "level" => "O‘rta daraja",
    "description" => "",
    "duration_minutes" => "15",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["subject_id"] = $_POST["subject_id"] ?? "";
    $old["title"] = trim($_POST["title"] ?? "");
    $old["level"] = trim($_POST["level"] ?? "O‘rta daraja");
    $old["description"] = trim($_POST["description"] ?? "");
    $old["duration_minutes"] = trim($_POST["duration_minutes"] ?? "15");

    $subjectId = (int)$old["subject_id"];
    $duration = (int)$old["duration_minutes"];

    $chkSub = $pdo->prepare("SELECT id FROM subject WHERE id = :id LIMIT 1");
    $chkSub->execute(["id" => $subjectId]);

    if ($subjectId <= 0 || !$chkSub->fetch()) {
        $error = "Fan tanlang.";
    } elseif ($old["title"] === "") {
        $error = "Test nomini kiriting.";
    } elseif ($duration <= 0) {
        $error = "Davomiylik vaqti (daqiqa) 0 dan katta bo‘lishi kerak.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO tests (subject_id, title, level, description, duration_minutes)
            VALUES (:subject_id, :title, :level, :description, :duration_minutes)
        ");
        $stmt->execute([
            "subject_id" => $subjectId,
            "title" => $old["title"],
            "level" => $old["level"] !== "" ? $old["level"] : "O‘rta daraja",
            "description" => $old["description"],
            "duration_minutes" => $duration,
        ]);

        header("Location: " . base_url("admin/tests/index.php?status=created"));
        exit;
    }
}

$pageTitle = "Yangi test yaratish — Admin";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card" style="max-width: 600px; margin: 24px auto;">
    <h2>Yangi test yaratish</h2>

    <?php if (empty($subjects)): ?>
      <p class="muted" style="margin-top: 12px;">
        Avval kamida bitta fan qo‘shing: <a href="<?= htmlspecialchars(base_url("admin/subjects/create.php")) ?>">Fan qo‘shish</a>
      </p>
    <?php else: ?>
      <?php if ($error !== ""): ?>
        <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #fee2e2; color: #991b1b;">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="">
        <div style="margin-bottom: 12px;">
          <label for="subject_id">Fan</label>
          <select id="subject_id" name="subject_id" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
            <option value="">-- Fanni tanlang --</option>
            <?php foreach ($subjects as $sub): ?>
              <option value="<?= (int)$sub["id"] ?>" <?= ((string)$old["subject_id"] === (string)$sub["id"]) ? "selected" : "" ?>>
                <?= htmlspecialchars($sub["name"]) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div style="margin-bottom: 12px;">
          <label for="title">Test nomi</label>
          <input type="text" id="title" name="title" value="<?= htmlspecialchars($old["title"]) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
        </div>

        <div style="margin-bottom: 12px;">
          <label for="level">Daraja</label>
          <input type="text" id="level" name="level" value="<?= htmlspecialchars($old["level"]) ?>" placeholder="Masalan: Boshlang‘ich, O‘rta daraja, Yuqori" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
        </div>

        <div style="margin-bottom: 12px;">
          <label for="duration_minutes">Davomiyligi (daqiqa)</label>
          <input type="number" id="duration_minutes" name="duration_minutes" min="1" value="<?= htmlspecialchars($old["duration_minutes"]) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
        </div>

        <div style="margin-bottom: 16px;">
          <label for="description">Tavsif</label>
          <textarea id="description" name="description" rows="3" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;"><?= htmlspecialchars($old["description"]) ?></textarea>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
          <button type="submit" class="btn-primary">Saqlash</button>
          <a href="<?= htmlspecialchars(base_url("admin/tests/index.php")) ?>" class="btn-soft">Bekor qilish</a>
        </div>
      </form>
    <?php endif; ?>
  </section>
</main>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>