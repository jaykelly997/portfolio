<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/db.php';
function academy_csrf_token(): string {
    if (empty($_SESSION['academy_csrf'])) $_SESSION['academy_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['academy_csrf'];
}
function academy_verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['academy_csrf'] ?? '', $token)) {
        http_response_code(419); exit('Your session token expired. Please go back, refresh the page and try again.');
    }
}
function require_admin(): void {
    if (empty($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
        header('Location: ../login.php?next=admin'); exit;
    }
}
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
