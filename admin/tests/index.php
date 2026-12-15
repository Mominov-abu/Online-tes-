<?php
require_once __DIR__ . "/../../includes/auth.php";

$admin = require_admin($pdo);

$tests = $pdo->query("
    SELECT
        t.id,
        t.title,
        t.level,
        t.description,
        t.duration_minutes,
        t.subject_id,
        s.name AS subject_name,
        COUNT(sv.id) AS questions_count
    FROM tests t
    JOIN subject s ON t.subject_id = s.id
    LEFT JOIN savollar sv ON sv.test_id = t.id
    GROUP BY t.id, t.title, t.level, t.description, t.duration_minutes, t.subject_id, s.name
    ORDER BY t.id DESC
")->fetchAll();

$status = $_GET["status"] ?? "";

$pageTitle = "Testlar boshqaruvi — Admin";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <div>
        <h2>Testlar ro‘yxati</h2>
        <p class="muted">Bazadagi barcha testlar (`tests` jadvali).</p>
      </div>
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="<?= htmlspecialchars(base_url("admin/tests/create.php")) ?>" class="btn-primary">+ Yangi test yaratish</a>
        <a href="<?= htmlspecialchars(base_url("admin/savollar/index.php")) ?>" class="btn-soft">Savollar bo‘limi</a>
        <a href="<?= htmlspecialchars(base_url("admin/index.php")) ?>" class="btn-soft">← Admin panel</a>
      </div>
    </div>

    <?php if ($status === "created"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534;">
        Yangi test muvaffaqiyatli yaratildi.
      </div>
    <?php elseif ($status === "updated"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534;">
        Test ma'lumotlari yangilandi.
      </div>
    <?php elseif ($status === "deleted"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534;">
        Test o‘chirildi.
      </div>
    <?php elseif ($status === "error"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #fee2e2; color: #991b1b;">
        Testni o‘chirishda xatolik yuz berdi.
      </div>
    <?php endif; ?>

    <?php if (empty($tests)): ?>
      <p class="muted" style="margin-top: 14px;">Hozircha testlar mavjud emas.</p>
    <?php else: ?>
      <div style="overflow-x: auto; margin-top: 14px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
          <thead>
            <tr style="border-bottom: 2px solid #e2e8f0;">
              <th style="padding: 10px;">ID</th>
              <th style="padding: 10px;">Fan</th>
              <th style="padding: 10px;">Test nomi</th>
              <th style="padding: 10px;">Daraja</th>
              <th style="padding: 10px;">Vaqt</th>
              <th style="padding: 10px;">Savollar</th>
              <th style="padding: 10px;">Amallar</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($tests as $t): ?>
              <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 10px;"><?= (int)$t["id"] ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($t["subject_name"]) ?></td>
                <td style="padding: 10px;">
                  <strong><?= htmlspecialchars($t["title"]) ?></strong>
                  <div class="muted" style="font-size: 13px;"><?= htmlspecialchars($t["description"]) ?></div>
                </td>
                <td style="padding: 10px;"><?= htmlspecialchars($t["level"]) ?></td>
                <td style="padding: 10px;"><?= (int)$t["duration_minutes"] ?> daq</td>
                <td style="padding: 10px;"><?= (int)$t["questions_count"] ?> ta</td>
                <td style="padding: 10px; display: flex; gap: 8px; flex-wrap: wrap;">
                  <a href="<?= htmlspecialchars(base_url("admin/savollar/create.php?test_id=" . (int)$t["id"])) ?>" class="btn-soft">+ Savol</a>
                  <a href="<?= htmlspecialchars(base_url("admin/tests/edit.php?id=" . (int)$t["id"])) ?>" class="btn-soft">Tahrirlash</a>
                  <a href="<?= htmlspecialchars(base_url("admin/tests/delete.php?id=" . (int)$t["id"])) ?>" class="btn-soft" onclick="return confirm('Ushbu testni o‘chirishni tasdiqlaysizmi?');">O‘chirish</a>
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