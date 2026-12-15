<?php
require_once __DIR__ . "/../../includes/auth.php";

$admin = require_admin($pdo);

$results = $pdo->query("
    SELECT
        r.id,
        r.correct_count,
        r.total_count,
        r.percent,
        r.created_at,
        u.name,
        u.surname,
        u.email,
        t.title AS test_title,
        s.name AS subject_name
    FROM results r
    JOIN user u ON r.user_id = u.id
    JOIN tests t ON r.test_id = t.id
    JOIN subject s ON t.subject_id = s.id
    ORDER BY r.created_at DESC
")->fetchAll();

$pageTitle = "Barcha natijalar — Admin";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <div>
        <h2>Barcha foydalanuvchilar natijalari</h2>
        <p class="muted">Jami topshirilgan urinishlar: <?= count($results) ?> ta</p>
      </div>
      <a href="<?= htmlspecialchars(base_url("admin/index.php")) ?>" class="btn-soft">← Admin panel</a>
    </div>

    <?php if (empty($results)): ?>
      <p class="muted" style="margin-top: 14px;">Hozircha natijalar mavjud emas.</p>
    <?php else: ?>
      <div style="overflow-x: auto; margin-top: 14px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
          <thead>
            <tr style="border-bottom: 2px solid #e2e8f0;">
              <th style="padding: 10px;">#</th>
              <th style="padding: 10px;">Foydalanuvchi</th>
              <th style="padding: 10px;">Email</th>
              <th style="padding: 10px;">Fan</th>
              <th style="padding: 10px;">Test</th>
              <th style="padding: 10px;">Ball</th>
              <th style="padding: 10px;">Foiz</th>
              <th style="padding: 10px;">Vaqt</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($results as $idx => $row): ?>
              <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 10px;"><?= $idx + 1 ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($row["name"] . " " . $row["surname"]) ?></td>
                <td style="padding: 10px;" class="muted"><?= htmlspecialchars($row["email"]) ?></td>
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

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>