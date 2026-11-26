<?php

declare(strict_types=1);
session_start();
$scriptDir = str_replace('\\\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if (preg_match('~/(agent|admin)$~', $scriptDir)) {
    $scriptDir = dirname($scriptDir);
}
define('APP_BASE_URL', rtrim($scriptDir, '/'));
date_default_timezone_set('Africa/Casablanca');
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            exit('Invalid security token. Please go back and try again.');
        }
    }
}
function agent_required(): void
{
    if (empty($_SESSION['agent_pk'])) {
        header('Location: ' . APP_BASE_URL . '/index.php');
        exit;
    }
}
function admin_required(): void
{
    if (empty($_SESSION['admin_pk'])) {
        header('Location: login.php');
        exit;
    }
}
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
