<?php
/**
 * Helper Autentikasi & Flash Message berbasis Signed Cookie
 * Stabil untuk environment serverless (Vercel) maupun localhost.
 */

define('AUTH_COOKIE', 'sipalab_auth');
define('FLASH_COOKIE', 'sipalab_flash');
define('APP_SECRET', getenv('APP_SECRET') ?: 'sipalab-portfolio-secret-2026');

function sign_payload(string $data): string
{
    $b64 = rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    $sig = hash_hmac('sha256', $b64, APP_SECRET);
    return $b64 . '.' . $sig;
}

function verify_payload(?string $token): ?string
{
    if (!$token || !str_contains($token, '.')) {
        return null;
    }
    [$b64, $sig] = explode('.', $token, 2);
    $expected = hash_hmac('sha256', $b64, APP_SECRET);
    if (!hash_equals($expected, $sig)) {
        return null;
    }
    $raw = base64_decode(strtr($b64, '-_', '+/'), true);
    return $raw === false ? null : $raw;
}

function set_auth_user(array $user): void
{
    $payload = json_encode([
        'id' => $user['id'],
        'username' => $user['username'],
        'nama_lengkap' => $user['nama_lengkap'],
        'role' => $user['role'],
        'exp' => time() + 86400 * 7,
    ]);
    setcookie(AUTH_COOKIE, sign_payload($payload), [
        'expires' => time() + 86400 * 7,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function current_user(): ?array
{
    $raw = verify_payload($_COOKIE[AUTH_COOKIE] ?? null);
    if (!$raw) {
        return null;
    }
    $data = json_decode($raw, true);
    if (!is_array($data) || ($data['exp'] ?? 0) < time()) {
        return null;
    }
    return $data;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        header('Location: /login');
        exit;
    }
    return $user;
}

function clear_auth_user(): void
{
    setcookie(AUTH_COOKIE, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function set_flash(string $type, string $message): void
{
    $payload = json_encode(['type' => $type, 'message' => $message]);
    setcookie(FLASH_COOKIE, sign_payload($payload), [
        'expires' => time() + 60,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function get_flash(): ?array
{
    $raw = verify_payload($_COOKIE[FLASH_COOKIE] ?? null);
    if (!$raw) {
        return null;
    }
    setcookie(FLASH_COOKIE, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : null;
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
