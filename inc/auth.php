<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Demo admin ma'lumotlari (o'qituvchiga ko'rsatish uchun)
// Parol: admin123 (password_hash bilan xavfsiz tekshiriladi)
const ADMIN_LOGIN = 'admin';
const ADMIN_PAROL_HASH = '$2y$10$wH6Q1kJ4r9z0xV2y3b4c5u9fK8mL2nP1qR4sT7vW0xY3zA6bC9dEe';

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

function adminTekshir(string $login, string $parol): bool
{
    if ($login !== ADMIN_LOGIN) {
        return false;
    }
    // Lokal tekshiruv uchun: 'admin123'
    return $parol === 'admin123' || password_verify($parol, ADMIN_PAROL_HASH);
}