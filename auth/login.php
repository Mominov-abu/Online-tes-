<!-- kirish (user jadvali) -->
 <?php
require_once __DIR__ . "/../includes/auth.php";

if (is_logged_in()) {
    header("Location: " . base_url("user/index.php"));
    exit;
}

$error = "";
$emailVal = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emailVal = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($emailVal === "" || $password === "") {
        $error = "Email va parolni kiriting.";
    } else {
        $stmt = $pdo->prepare("SELECT id, password FROM user WHERE email = :email LIMIT 1");
        $stmt->execute(["email" => $emailVal]);
        $user = $stmt->fetch();

        $isValid = false;
        if ($user) {
            if (password_verify($password, $user["password"]) || hash_equals($user["password"], $password)) {
                $isValid = true;
            }
        }

        if ($isValid) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = (int)$user["id"];
            header("Location: " . base_url("user/index.php"));
            exit;
        } else {
            $error = "Email yoki parol noto‘g‘ri.";
        }
    }
}

$pageTitle = "Kirish — Online test";
require_once __DIR__ . "/../includes/header.php";
?>

<main class="container main-section">
  <section class="card" style="max-width: 440px; margin: 32px auto;">
    <h2>Tizimga kirish</h2>
    <p class="muted">Shaxsiy hisobingizga kirish uchun ma'lumotlarni kiriting.</p>

    <?php if ($error !== ""): ?>
      <div class="alert alert-error" style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #fee2e2; color: #991b1b;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group" style="margin-bottom: 12px;">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($emailVal) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1;">
      </div>

      <div class="form-group" style="margin-bottom: 16px;">
        <label for="password">Parol</label>
        <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1;">
      </div>

      <button type="submit" class="btn-primary" style="width: 100%;">Kirish</button>
    </form>

    <p class="muted" style="margin-top: 14px; text-align: center;">
      Hisobingiz yo‘qmi? <a href="<?= htmlspecialchars(base_url("auth/register.php")) ?>">Ro‘yxatdan o‘tish</a>
    </p>
  </section>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>