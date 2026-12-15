<!-- onlinetest bazasiga ulanish -->
 <?php
$host = "localhost";
$dbname = "onlinetest";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die("Baza bilan ulanishda xatolik yuz berdi: " . htmlspecialchars($e->getMessage()));
}

/**
 * Loyiha ildiz papkasining URL manzilini qaytaradi (masalan: /Online%20test)
 */
function base_url(string $path = ""): string {
    $docRoot = isset($_SERVER["DOCUMENT_ROOT"]) ? realpath($_SERVER["DOCUMENT_ROOT"]) : false;
    $projectRoot = realpath(dirname(__DIR__));

    $base = "";
    if ($docRoot && $projectRoot && str_starts_with(str_replace("\\", "/", $projectRoot), str_replace("\\", "/", $docRoot))) {
        $rel = substr(str_replace("\\", "/", $projectRoot), strlen(str_replace("\\", "/", $docRoot)));
        $base = "/" . ltrim($rel, "/");
    }

    $cleanPath = ltrim($path, "/");
    $encodedBase = implode("/", array_map("rawurlencode", array_filter(explode("/", $base), fn($s) => $s !== "")));
    $prefix = $encodedBase !== "" ? "/" . $encodedBase : "";

    return $prefix . ($cleanPath !== "" ? "/" . $cleanPath : "");
}