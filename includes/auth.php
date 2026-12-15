<!-- session va kirish nazorati -->
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/db.php";

function is_logged_in(): bool {
    return !empty($_SESSION["user_id"]);
}

function current_user(PDO $pdo): ?array {
    if (!is_logged_in()) {
        return null;
    }

    static $cachedUser = null;
    if ($cachedUser !== null) {
        return $cachedUser;
    }

    $stmt = $pdo->prepare("
        SELECT u.id, u.name, u.surname, u.email, u.tel_number, u.subject_id, u.create_time, s.name AS subject_name
        FROM user u
        LEFT JOIN subject s ON u.subject_id = s.id
        WHERE u.id = :id
        LIMIT 1
    ");
    $stmt->execute(["id" => (int)$_SESSION["user_id"]]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION = [];
        return null;
    }

    $cachedUser = $user;
    return $cachedUser;
}

function require_login(PDO $pdo): array {
    $user = current_user($pdo);
    if (!$user) {
        header("Location: " . base_url("auth/login.php"));
        exit;
    }
    return $user;
}