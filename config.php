<?php
session_start();
function db(): PDO {
    static $pdo;
    return $pdo ??= new PDO('mysql:host=localhost;dbname=tp_php;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function post(string $k): string { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function csrf(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', post('csrf'))) exit('Requête invalide ou trop volumineuse. Revenez en arrière et réessayez.');
}
function redirect(string $url): never { header("Location: $url"); exit; }
function page(string $title): void {
    echo '<!doctype html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($title) . '</title><link rel="stylesheet" href="../style.css"><a href="../index.php">Tous les TP</a><h1>' . e($title) . '</h1>';
}
