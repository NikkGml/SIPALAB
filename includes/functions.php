<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

define('SIPALAB_AUTH_COOKIE', 'sipalab_auth');
define('SIPALAB_FLASH_COOKIE', 'sipalab_flash');
define('SIPALAB_SECRET', getenv('APP_SECRET') ?: 'sipalab-nahida-secret-2026');

function sipalabSign(string $data): string
{
    $b64 = rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    return $b64 . '.' . hash_hmac('sha256', $b64, SIPALAB_SECRET);
}

function sipalabVerify(?string $token): ?array
{
    if (!$token || !str_contains($token, '.')) {
        return null;
    }
    [$b64, $sig] = explode('.', $token, 2);
    if (!hash_equals(hash_hmac('sha256', $b64, SIPALAB_SECRET), $sig)) {
        return null;
    }
    $raw = base64_decode(strtr($b64, '-_', '+/'), true);
    $data = $raw !== false ? json_decode($raw, true) : null;
    return is_array($data) ? $data : null;
}

function syncSessionFromCookie(): void
{
    if (!empty($_SESSION['user_id'])) {
        return;
    }
    $data = sipalabVerify($_COOKIE[SIPALAB_AUTH_COOKIE] ?? null);
    if ($data && ($data['exp'] ?? 0) >= time()) {
        $_SESSION['user_id'] = (int)$data['user_id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];
    }
}

function setAuthSession(array $user): void
{
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['role'] = $user['role'];

    $payload = json_encode([
        'user_id' => (int)$user['id'],
        'username' => $user['username'],
        'nama_lengkap' => $user['nama_lengkap'],
        'role' => $user['role'],
        'exp' => time() + 86400 * 7,
    ]);
    setcookie(SIPALAB_AUTH_COOKIE, sipalabSign($payload), [
        'expires' => time() + 86400 * 7,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function clearAuthSession(): void
{
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        @session_destroy();
    }
    setcookie(SIPALAB_AUTH_COOKIE, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

syncSessionFromCookie();

function requireLogin()
{
    syncSessionFromCookie();
    if (empty($_SESSION['user_id'])) {
        header('Location: /login.php');
        exit;
    }
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function setFlash($type, $message)
{
    $flash = ['type' => $type, 'message' => $message];
    $_SESSION['flash'] = $flash;
    setcookie(SIPALAB_FLASH_COOKIE, sipalabSign(json_encode($flash)), [
        'expires' => time() + 60,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function getFlash()
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    if (!$flash) {
        $flash = sipalabVerify($_COOKIE[SIPALAB_FLASH_COOKIE] ?? null);
    }
    if (!empty($_COOKIE[SIPALAB_FLASH_COOKIE])) {
        setcookie(SIPALAB_FLASH_COOKIE, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    return $flash;
}
