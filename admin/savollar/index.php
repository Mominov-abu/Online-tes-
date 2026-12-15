<?php
require_once __DIR__ . "/../../includes/auth.php";

$admin = require_admin($pdo);

$testsList = $pdo->query("
    SELECT t.id, t.title, s.name AS subject_name
    FROM tests t
    JOIN subject s ON t.subject_id = s.id
    ORDER BY t.id DESC
")->fetchAll();

$filterTestId = isset($_GET["test_id"]) && $_GET["test_id"] !== "" ? (int)$_GET["test_id"] : 0;

$sql = "
    SELECT
        sv.id,
        sv.test_id,
        sv.question_text,
        sv.option_a,
        sv.option_b,
        sv.option_c,
        sv.option_d,
        sv.correct_option,
        t.title AS test_title,
        s.name AS subject_name
    FROM savollar sv
    JOIN tests t ON sv.test_id = t.id
    JOIN subject s ON t.subject_id = s.id
";
$params = [];

if ($filterTestId > 0) {
    $sql .= " WHERE sv.test_id = :test_id";
    $params["test_id"] = $filterTestId;
}

$sql .= " ORDER BY sv.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$questions = $stmt->fetchAll();

$status = $_GET["status"] ?? "";

$pageTitle = "Savollar boshqaruvi — Admin";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <div>
        <h2>Savollar ro‘yxati</h2>
        <p class="muted">Bazadagi barcha test savollari (`savollar` jadvali).</p>
      </div>
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="<?= htmlspecialchars(base_url("admin/savollar/create.php" . ($filterTestId > 0 ? "?test_id=" . $filterTestId : ""))) ?>" class="btn-primary">+ Yangi savol qo‘shish</a>
        <a href="<?= htmlspecialchars(base_url("admin/index.php")) ?>" class="btn-soft">← Admin panel</a>
      </div>
    </div>

    <form method="GET" action="" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin: 14px 0;">
      <label for="test_id">Test bo‘yicha filtr:</label>
      <select id="test_id" name="test_id" onchange="this.form.submit()" style="padding: 8px 12px; border-radius: 8px; border: 1px solid #cbd5e1;">
        <option value="">Barcha testlar</option>
        <?php foreach ($testsList as $item): ?>
          <option value="<?= (int)$item["id"] ?>" <?= $filterTestId === (int)$item["id"] ? "selected" : "" ?>>
            <?= htmlspecialchars($item["subject_name"] . " — " . $item["title"]) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </form>

    <?php if ($status === "created"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534;">
        Yangi savol muvaffaqiyatli qo‘shildi.
      </div>
    <?php elseif ($status === "updated"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534;">
        Savol yangilandi.
      </div>
    <?php elseif ($status === "deleted"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534;">
        Savol o‘chirildi.
      </div>
    <?php elseif ($status === "error"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #fee2e2; color: #991b1b;">
        Amalni bajarishda xatolik yuz berdi.
      </div>
    <?php endif; ?>

    <?php if (empty($questions)): ?>
      <p class="muted" style="margin-top: 14px;">Savollar topilmadi.</p>
    <?php else: ?>
      <div style="overflow-x: auto; margin-top: 14px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
          <thead>
            <tr style="border-bottom: 2px solid #e2e8f0;">
              <th style="padding: 10px;">ID</th>
              <th style="padding: 10px;">Test</th>
              <th style="padding: 10px;">Savol matni</th>
              <th style="padding: 10px;">Variantlar</th>
              <th style="padding: 10px;">To‘g‘ri</th>
              <th style="padding: 10px;">Amallar</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($questions as $q): ?>
              <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 10px;"><?= (int)$q["id"] ?></td>
                <td style="padding: 10px;">
                  <strong><?= htmlspecialchars($q["test_title"]) ?></strong>
                  <div class="muted" style="font-size: 13px;"><?= htmlspecialchars($q["subject_name"]) ?></div>
                </td>
                <td style="padding: 10px; max-width: 300px;"><?= htmlspecialchars($q["question_text"]) ?></td>
                <td style="padding: 10px; font-size: 13px;">
                  <div><strong>A:</strong> <?= htmlspecialchars($q["option_a"]) ?></div>
                  <div><strong>B:</strong> <?= htmlspecialchars($q["option_b"]) ?></div>
                  <div><strong>C:</strong> <?= htmlspecialchars($q["option_c"]) ?></div>
                  <div><strong>D:</strong> <?= htmlspecialchars($q["option_d"]) ?></div>
                </td>
                <td style="padding: 10px;"><strong><?= htmlspecialchars($q["correct_option"]) ?></strong></td>
                <td style="padding: 10px; display: flex; gap: 8px; flex-wrap: wrap;">
                  <a href="<?= htmlspecialchars(base_url("admin/savollar/edit.php?id=" . (int)$q["id"])) ?>" class="btn-soft">Tahrirlash</a>
                  <a href="<?= htmlspecialchars(base_url("admin/savollar/delete.php?id=" . (int)$q["id"])) ?>" class="btn-soft" onclick="return confirm('Ushbu savolni o‘chirishni tasdiqlaysizmi?');">O‘chirish</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>