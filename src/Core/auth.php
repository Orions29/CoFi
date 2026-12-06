<?php
// Helper autentikasi, otorisasi, dan CSRF sederhana.

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function cofi_current_user_role(): string
{
    if (empty($_SESSION['is_logged_in'])) {
        return 'guest';
    }

    return (($_SESSION['user_role'] ?? 'user') === 'admin') ? 'admin' : 'user';
}

function cofi_is_admin(): bool
{
    return cofi_current_user_role() === 'admin';
}

function cofi_require_admin(): void
{
    if (cofi_is_admin()) {
        return;
    }

    $_SESSION['alert'][] = [
        'type' => 'Akses Ditolak',
        'message' => 'Halaman ini hanya bisa diakses oleh admin.'
    ];

    header('Location: ' . (cofi_current_user_role() === 'guest' ? '/login' : '/dashboard'));
    exit();
}

function cofi_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function cofi_verify_csrf(): bool
{
    $posted = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    return is_string($posted)
        && $posted !== ''
        && is_string($sessionToken)
        && $sessionToken !== ''
        && hash_equals($sessionToken, $posted);
}

function cofi_require_csrf(string $redirectTo = '/'): void
{
    if (cofi_verify_csrf()) {
        return;
    }

    $_SESSION['alert'][] = [
        'type' => 'Invalid Token',
        'message' => 'Token keamanan tidak valid atau sudah kedaluwarsa. Silakan coba lagi.'
    ];

    header('Location: ' . $redirectTo);
    exit();
}
