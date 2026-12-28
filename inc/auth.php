<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

const ADMIN_LOGIN = 'admin';
const MAX_LOGIN_ATTEMPTS = 5;
const LOCKOUT_SECONDS = 300; // 5 daqiqa

function adminParolHash(): string
{
    $envHash = getenv('PORTAL_ADMIN_HASH');
    if (is_string($envHash) && $envHash !== '') {
        return $envHash;
    }
    return '$2y$12$p9NewcQ2Hz7/uG0M91MJAOboY7X8tU21aRnHreIBgD5EKQZa7GJWe';
}

function adminKirganmi(): bool
{
    return !empty($_SESSION['admin_kirgan']) && $_SESSION['admin_kirgan'] === true;
}

function adminTalabQilish(): void
{
    if (!adminKirganmi()) {
        header('Location: login.php');
        exit;
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfTekshir(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function loginBloklanganmi(): int
{
    $until = (int) ($_SESSION['login_lock_until'] ?? 0);
    $now = time();
    if ($until > $now) {
        return $until - $now;
    }
    return 0;
}

function loginXatoQaydEt(): void
{
    $attempts = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
    $_SESSION['login_attempts'] = $attempts;
    if ($attempts >= MAX_LOGIN_ATTEMPTS) {
        $_SESSION['login_lock_until'] = time() + LOCKOUT_SECONDS;
        $_SESSION['login_attempts'] = 0;
    }
}

function loginXatolarniTozala(): void
{
    unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
}

function adminTekshir(string $login, string $parol): bool
{
    if (!hash_equals(ADMIN_LOGIN, $login)) {
        return false;
    }
    $hash = adminParolHash();
    return password_verify($parol, $hash);
}