<?php
require_once __DIR__ . "/../../includes/auth.php";

$admin = require_admin($pdo);

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
    header("Location: " . base_url("admin/savollar/index.php"));
    exit;
}

try {
    $del = $pdo->prepare("DELETE FROM savollar WHERE id = :id");
    $del->execute(["id" => $id]);
    header("Location: " . base_url("admin/savollar/index.php?status=deleted"));
    exit;
} catch (PDOException $e) {
    header("Location: " . base_url("admin/savollar/index.php?status=error"));
    exit;
}