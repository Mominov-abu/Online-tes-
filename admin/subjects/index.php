<?php
require_once __DIR__ . "/../../includes/auth.php";

$admin = require_admin($pdo);

$subjects = $pdo->query("
    SELECT
        s.id,
        s.name,
        COUNT(DISTINCT t.id) AS tests_count,
        COUNT(DISTINCT u.id) AS users_count
    FROM subject s
    LEFT JOIN tests t ON t.subject_id = s.id
    LEFT JOIN user u ON u.subject_id = s.id
    GROUP BY s.id, s.name
    ORDER BY s.id ASC
")->fetchAll();

$status = $_GET["status"] ?? "";

$pageTitle = "Fanlar boshqaruvi — Admin";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <div>
        <h2>Fanlar ro‘yxati</h2>
        <p class="muted">Bazadagi barcha fanlar (`subject` jadvali).</p>
      </div>
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="<?= htmlspecialchars(base_url("admin/subjects/create.php")) ?>" class="btn-primary">+ Yangi fan qo‘shish</a>
        <a href="<?= htmlspecialchars(base_url("admin/index.php")) ?>" class="btn-soft">← Admin panel</a>
      </div>
    </div>

    <?php if ($status === "created"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534;">
        Yangi fan muvaffaqiyatli qo‘shildi.
      </div>
    <?php elseif ($status === "updated"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534;">
        Fan ma'lumotlari yangilandi.
      </div>
    <?php elseif ($status === "deleted"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534;">
        Fan o‘chirildi.
      </div>
    <?php elseif ($status === "error"): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #fee2e2; color: #991b1b;">
        Amalni bajarishda xatolik yuz berdi (ushbu fanga bog‘langan testlar mavjud bo‘lishi mumkin).
      </div>
    <?php endif; ?>

    <?php if (empty($subjects)): ?>
      <p class="muted" style="margin-top: 14px;">Hozircha fanlar qo‘shilmagan.</p>
    <?php else: ?>
      <div style="overflow-x: auto; margin-top: 14px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
          <thead>
            <tr style="border-bottom: 2px solid #e2e8f0;">
              <th style="padding: 10px;">ID</th>
              <th style="padding: 10px;">Fan nomi</th>
              <th style="padding: 10px;">Testlar soni</th>
              <th style="padding: 10px;">Foydalanuvchilar</th>
              <th style="padding: 10px;">Amallar</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($subjects as $sub): ?>
              <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 10px;"><?= (int)$sub["id"] ?></td>
                <td style="padding: 10px;"><strong><?= htmlspecialchars($sub["name"]) ?></strong></td>
                <td style="padding: 10px;"><?= (int)$sub["tests_count"] ?> ta</td>
                <td style="padding: 10px;"><?= (int)$sub["users_count"] ?> ta</td>
                <td style="padding: 10px; display: flex; gap: 8px; flex-wrap: wrap;">
                  <a href="<?= htmlspecialchars(base_url("admin/subjects/edit.php?id=" . (int)$sub["id"])) ?>" class="btn-soft">Tahrirlash</a>
                  <a href="<?= htmlspecialchars(base_url("admin/subjects/delete.php?id=" . (int)$sub["id"])) ?>" class="btn-soft" onclick="return confirm('Ushbu fanni o‘chirishni tasdiqlaysizmi?');">O‘chirish</a>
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