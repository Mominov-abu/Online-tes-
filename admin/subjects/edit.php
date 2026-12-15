<?php
require_once __DIR__ . "/../../includes/auth.php";

$admin = require_admin($pdo);

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
    header("Location: " . base_url("admin/subjects/index.php"));
    exit;
}

$stmt = $pdo->prepare("SELECT id, name FROM subject WHERE id = :id LIMIT 1");
$stmt->execute(["id" => $id]);
$subject = $stmt->fetch();

if (!$subject) {
    header("Location: " . base_url("admin/subjects/index.php"));
    exit;
}

$error = "";
$name = $subject["name"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");

    if ($name === "") {
        $error = "Fan nomi bo‘sh bo‘lishi mumkin emas.";
    } else {
        $chk = $pdo->prepare("SELECT id FROM subject WHERE name = :name AND id != :id LIMIT 1");
        $chk->execute(["name" => $name, "id" => $id]);
        if ($chk->fetch()) {
            $error = "Boshqa fanda ham xuddi shu nom ishlatilgan.";
        } else {
            $upd = $pdo->prepare("UPDATE subject SET name = :name WHERE id = :id");
            $upd->execute(["name" => $name, "id" => $id]);
            header("Location: " . base_url("admin/subjects/index.php?status=updated"));
            exit;
        }
    }
}

$pageTitle = "Fanni tahrirlash — Admin";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card" style="max-width: 520px; margin: 24px auto;">
    <h2>Fanni tahrirlash</h2>
    <p class="muted">ID: #<?= (int)$subject["id"] ?></p>

    <?php if ($error !== ""): ?>
      <div style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #fee2e2; color: #991b1b;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div style="margin-bottom: 16px;">
        <label for="name">Fan nomi</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; margin-top: 6px;">
      </div>

      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <button type="submit" class="btn-primary">Yangilash</button>
        <a href="<?= htmlspecialchars(base_url("admin/subjects/index.php")) ?>" class="btn-soft">Bekor qilish</a>
      </div>
    </form>
  </section>
</main>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>