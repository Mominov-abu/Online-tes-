<!-- ro'yxatdan o'tish (user jadvali) -->
 <?php
require_once __DIR__ . "/../includes/auth.php";

if (is_logged_in()) {
    header("Location: " . base_url("user/index.php"));
    exit;
}

$subjects = $pdo->query("SELECT id, name FROM subject ORDER BY name ASC")->fetchAll();

$errors = [];
$old = [
    "name" => "",
    "surname" => "",
    "email" => "",
    "tel_number" => "",
    "subject_id" => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["name"] = trim($_POST["name"] ?? "");
    $old["surname"] = trim($_POST["surname"] ?? "");
    $old["email"] = trim($_POST["email"] ?? "");
    $old["tel_number"] = trim($_POST["tel_number"] ?? "");
    $old["subject_id"] = $_POST["subject_id"] ?? "";
    $password = $_POST["password"] ?? "";
    $passwordConfirm = $_POST["password_confirm"] ?? "";

    if ($old["name"] === "") {
        $errors[] = "Ismni kiriting.";
    }
    if ($old["surname"] === "") {
        $errors[] = "Familiyani kiriting.";
    }
    if ($old["email"] === "" || !filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "To‘g‘ri email manzil kiriting.";
    }
    if (mb_strlen($password) < 4) {
        $errors[] = "Parol kamida 4 belgidan iborat bo‘lishi kerak.";
    }
    if ($password !== $passwordConfirm) {
        $errors[] = "Parollar bir xil emas.";
    }

    $subjectId = null;
    if ($old["subject_id"] !== "") {
        $chk = $pdo->prepare("SELECT id FROM subject WHERE id = :id");
        $chk->execute(["id" => (int)$old["subject_id"]]);
        if ($chk->fetch()) {
            $subjectId = (int)$old["subject_id"];
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM user WHERE email = :email LIMIT 1");
        $stmt->execute(["email" => $old["email"]]);
        if ($stmt->fetch()) {
            $errors[] = "Bu email bilan allaqachon ro‘yxatdan o‘tilgan.";
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $insert = $pdo->prepare("
            INSERT INTO user (name, surname, subject_id, password, email, tel_number)
            VALUES (:name, :surname, :subject_id, :password, :email, :tel_number)
        ");
        $insert->execute([
            "name" => $old["name"],
            "surname" => $old["surname"],
            "subject_id" => $subjectId,
            "password" => $hash,
            "email" => $old["email"],
            "tel_number" => $old["tel_number"] !== "" ? $old["tel_number"] : null,
        ]);

        $_SESSION["user_id"] = (int)$pdo->lastInsertId();
        header("Location: " . base_url("user/index.php"));
        exit;
    }
}

$pageTitle = "Ro‘yxatdan o‘tish — Online test";
require_once __DIR__ . "/../includes/header.php";
?>

<main class="container main-section">
  <section class="card" style="max-width: 520px; margin: 32px auto;">
    <h2>Ro‘yxatdan o‘tish</h2>
    <p class="muted">Yangi akkaunt yarating va testlarni ishlashni boshlang.</p>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error" style="margin: 14px 0; padding: 12px; border-radius: 8px; background: #fee2e2; color: #991b1b;">
        <ul style="margin: 0; padding-left: 18px;">
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group" style="margin-bottom: 12px;">
        <label for="name">Ism</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($old["name"]) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1;">
      </div>

      <div class="form-group" style="margin-bottom: 12px;">
        <label for="surname">Familiya</label>
        <input type="text" id="surname" name="surname" value="<?= htmlspecialchars($old["surname"]) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1;">
      </div>

      <div class="form-group" style="margin-bottom: 12px;">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($old["email"]) ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1;">
      </div>

      <div class="form-group" style="margin-bottom: 12px;">
        <label for="tel_number">Telefon raqam (ixtiyoriy)</label>
        <input type="text" id="tel_number" name="tel_number" placeholder="+998901234567" value="<?= htmlspecialchars($old["tel_number"]) ?>" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1;">
      </div>

      <div class="form-group" style="margin-bottom: 12px;">
        <label for="subject_id">Asosiy fan (ixtiyoriy)</label>
        <select id="subject_id" name="subject_id" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1;">
          <option value="">-- Fanni tanlang --</option>
          <?php foreach ($subjects as $sub): ?>
            <option value="<?= (int)$sub["id"] ?>" <?= ((string)$old["subject_id"] === (string)$sub["id"]) ? "selected" : "" ?>>
              <?= htmlspecialchars($sub["name"]) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group" style="margin-bottom: 12px;">
        <label for="password">Parol</label>
        <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1;">
      </div>

      <div class="form-group" style="margin-bottom: 16px;">
        <label for="password_confirm">Parolni tasdiqlang</label>
        <input type="password" id="password_confirm" name="password_confirm" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1;">
      </div>

      <button type="submit" class="btn-primary" style="width: 100%;">Ro‘yxatdan o‘tish</button>
    </form>

    <p class="muted" style="margin-top: 14px; text-align: center;">
      Akkauntingiz bormi? <a href="<?= htmlspecialchars(base_url("auth/login.php")) ?>">Kirish</a>
    </p>
  </section>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>