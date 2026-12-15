<?php
require_once __DIR__ . "/../../includes/auth.php";

$admin = require_admin($pdo);

$error = "";
$name = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");

    if ($name === "") {
        $error = "Fan nomini kiriting.";
    } else {
        $chk = $pdo->prepare("SELECT id FROM subject WHERE name = :name LIMIT 1");
        $chk->execute(["name" => $name]);
        if ($chk->fetch()) {
            $error = "Bunday nomli fan allaqachon mavjud.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO subject (name) VALUES (:name)");
            $stmt->execute(["name" => $name]);
            header("Location: " . base_url("admin/subjects/index.php?status=created"));
            exit;
        }
    }
}

$pageTitle = "Yangi fan qo‘shish — Admin";
require_once __DIR__ . "/../../includes/header.php";
?>

<main class="container main-section">
  <section class="card" style="max-width: 520px; margin: 24px auto;">
    <h2>Yangi fan qo‘shish</h2>
    <p class="muted">Masalan: Matematika, Informatika, Tarix.</p>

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
        <button type="submit" class="btn-primary">Saqlash</button>
        <a href="<?= htmlspecialchars(base_url("admin/subjects/index.php")) ?>" class="btn-soft">Bekor qilish</a>
      </div>
    </form>
  </section>
</main>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>