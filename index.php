<?php
require_once __DIR__ . "/includes/auth.php";

$loggedUser = current_user($pdo);
$subjects = $pdo->query("SELECT id, name FROM subject ORDER BY name ASC")->fetchAll();

$selectedSubject = isset($_GET["subject_id"]) && $_GET["subject_id"] !== "" ? (int)$_GET["subject_id"] : 0;
$searchQuery = trim($_GET["q"] ?? "");

$sql = "
    SELECT
        t.id,
        t.title,
        t.level,
        t.description,
        t.duration_minutes,
        t.subject_id,
        s.name AS subject_name,
        COUNT(sv.id) AS question_count
    FROM tests t
    JOIN subject s ON t.subject_id = s.id
    LEFT JOIN savollar sv ON sv.test_id = t.id
    WHERE 1 = 1
";
$params = [];

if ($selectedSubject > 0) {
    $sql .= " AND t.subject_id = :subject_id";
    $params["subject_id"] = $selectedSubject;
}

if ($searchQuery !== "") {
    $sql .= " AND (t.title LIKE :q OR t.description LIKE :q OR s.name LIKE :q)";
    $params["q"] = "%" . $searchQuery . "%";
}

$sql .= " GROUP BY t.id, t.title, t.level, t.description, t.duration_minutes, t.subject_id, s.name ORDER BY t.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tests = $stmt->fetchAll();

$completedCount = 0;
$avgPercent = 0;
$myResults = [];

if ($loggedUser) {
    $resStmt = $pdo->prepare("
        SELECT
            r.id,
            r.correct_count,
            r.total_count,
            r.percent,
            r.created_at,
            t.title AS test_title,
            s.name AS subject_name
        FROM results r
        JOIN tests t ON r.test_id = t.id
        JOIN subject s ON t.subject_id = s.id
        WHERE r.user_id = :user_id
        ORDER BY r.created_at DESC
    ");
    $resStmt->execute(["user_id" => (int)$loggedUser["id"]]);
    $myResults = $resStmt->fetchAll();

    $completedCount = count($myResults);
    if ($completedCount > 0) {
        $sumPercent = array_sum(array_map(fn($r) => (int)$r["percent"], $myResults));
        $avgPercent = (int)round($sumPercent / $completedCount);
    }
}

$weeklyTarget = 5;
$weeklyDone = min($completedCount, $weeklyTarget);
$weeklyPercent = (int)round(($weeklyDone / $weeklyTarget) * 100);
$weeklyLeft = max(0, $weeklyTarget - $weeklyDone);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online test.</title>
  <link rel="stylesheet" href="<?= htmlspecialchars(base_url("style.css")) ?>">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <a href="<?= htmlspecialchars(base_url("index.php")) ?>" class="logo">Online test<span>.</span></a>

      <nav class="nav">
        <a href="#tests" class="active">Testlar</a>
        <a href="#results">Natijalarim</a>
        <a href="#guide">Yo‘riqnoma</a>
      </nav>

      <div class="topbar-right">
        <a href="#help" class="help-text">Yordam markazi</a>
        <?php if ($loggedUser): ?>
          <a href="<?= htmlspecialchars(base_url("user/index.php")) ?>" class="btn-soft">Shaxsiy kabinet</a>
        <?php else: ?>
          <a href="<?= htmlspecialchars(base_url("auth/login.php")) ?>" class="btn-soft">Kirish</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main class="container main-section" id="dashboardView">
    <section class="hero-grid">
      <div class="hero-card">
        <span class="eyebrow">SIZNING O‘QUV MAYDONINGIZ</span>
        <h1>Katta maqsadlar kichik qadamlardan boshlanadi.</h1>
        <p class="hero-subtitle">Fan tanlang, bilimingizni sinang va o‘sishingizni kuzatib boring.</p>

        <div class="hero-stats">
          <div class="stat-item">
            <strong><?= $completedCount ?></strong>
            <span>topshirilgan test</span>
          </div>
          <div class="stat-item">
            <strong><?= $avgPercent ?>%</strong>
            <span>o‘rtacha natija</span>
          </div>
          <div class="stat-item">
            <strong><?= count($tests) ?></strong>
            <span>mavjud test</span>
          </div>
        </div>
      </div>

      <div class="goal-card">
        <span class="goal-label">HAFTALIK MAQSAD</span>
        <h2>Har kuni bir qadam oldinga.</h2>
        <p class="goal-text">Bu hafta <?= $weeklyTarget ?> ta testdan <?= $weeklyDone ?> tasini yakunladingiz.</p>

        <div class="progress-meta">
          <span><?= $weeklyDone ?> / <?= $weeklyTarget ?> ta test</span>
          <span><?= $weeklyPercent ?>%</span>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" style="width: <?= $weeklyPercent ?>%;"></div>
        </div>
        <p class="goal-foot">
          <?= $weeklyLeft > 0 ? "Yana " . $weeklyLeft . " ta test — maqsadga yetasiz." : "Haftalik maqsad bajarildi!" ?>
        </p>
      </div>
    </section>

    <section class="tests-section" id="tests">
      <div class="section-header">
        <div>
          <h2>O‘zingizga mos testni tanlang</h2>
          <p class="muted">Bilimingizni mustahkamlash uchun yangi imkoniyat.</p>
        </div>

        <form method="GET" action="<?= htmlspecialchars(base_url("index.php")) ?>" class="search-form">
          <?php if ($selectedSubject > 0): ?>
            <input type="hidden" name="subject_id" value="<?= $selectedSubject ?>">
          <?php endif; ?>
          <input type="text" name="q" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Fan yoki test nomini qidiring...">
          <button type="submit" class="btn-soft">Qidirish</button>
        </form>
      </div>

      <div class="filter-bar">
        <a href="<?= htmlspecialchars(base_url("index.php")) ?>" class="filter-pill <?= $selectedSubject === 0 ? "active" : "" ?>">Barcha fanlar</a>
        <?php foreach ($subjects as $sub): ?>
          <a href="<?= htmlspecialchars(base_url("index.php?subject_id=" . (int)$sub["id"])) ?>" class="filter-pill <?= $selectedSubject === (int)$sub["id"] ? "active" : "" ?>">
            <?= htmlspecialchars($sub["name"]) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if (empty($tests)): ?>
        <div class="card">
          <p class="muted">Mos testlar topilmadi.</p>
        </div>
      <?php else: ?>
        <div class="tests-grid">
          <?php foreach ($tests as $test): ?>
            <div class="test-card">
              <div class="test-card-top">
                <span class="badge"><?= htmlspecialchars($test["subject_name"]) ?></span>
                <span class="level"><?= htmlspecialchars($test["level"]) ?></span>
              </div>
              <h3><?= htmlspecialchars($test["title"]) ?></h3>
              <p class="muted"><?= htmlspecialchars($test["description"]) ?></p>
              <div class="test-meta">
                <span><?= (int)$test["question_count"] ?> ta savol</span>
                <span><?= (int)$test["duration_minutes"] ?> daqiqa</span>
              </div>
              <a href="<?= htmlspecialchars(base_url("user/tests/take.php?test_id=" . (int)$test["id"])) ?>" class="btn-primary">Testni boshlash →</a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="card" id="results" style="margin-top: 28px;">
      <h2>Natijalarim</h2>
      <?php if (!$loggedUser): ?>
        <p class="muted">Natijalaringizni ko‘rish uchun <a href="<?= htmlspecialchars(base_url("auth/login.php")) ?>">tizimga kiring</a>.</p>
      <?php elseif (empty($myResults)): ?>
        <p class="muted">Siz hali test topshirmagansiz.</p>
      <?php else: ?>
        <div style="overflow-x: auto; margin-top: 12px;">
          <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
              <tr style="border-bottom: 2px solid #e2e8f0;">
                <th style="padding: 10px;">Fan</th>
                <th style="padding: 10px;">Test</th>
                <th style="padding: 10px;">To‘g‘ri javoblar</th>
                <th style="padding: 10px;">Natija</th>
                <th style="padding: 10px;">Sana</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($myResults as $row): ?>
                <tr style="border-bottom: 1px solid #f1f5f9;">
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

    <section class="card" id="guide" style="margin-top: 24px;">
      <h2>Yo‘riqnoma</h2>
      <p class="muted">1. Fan yoki testni tanlang. 2. Ajratilgan vaqt ichida savollarga javob bering. 3. Yakunlagach natijangiz avtomatik saqlanadi.</p>
    </section>

    <section class="card" id="help" style="margin-top: 24px;">
      <h2>Yordam markazi</h2>
      <p class="muted">Savol yoki muammo tug‘ilsa, shaxsiy kabinet orqali natijalaringizni tekshirishingiz yoki qayta urinib ko‘rishingiz mumkin.</p>
    </section>
  </main>
</body>
</html>