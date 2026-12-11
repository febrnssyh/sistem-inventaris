<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escapes HTML output safely.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Computes the root-relative URL prefix so links work whether served at
 * http://localhost:8000/ or http://localhost/WakiyoMart/.
 */
function app_base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $appRoot = realpath(dirname(__DIR__)) ?: '';

    if ($docRoot !== '' && $appRoot !== '' && str_starts_with($appRoot, $docRoot)) {
        $relative = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
        $base = rtrim($relative, '/');
    } else {
        $base = '';
    }

    return $base;
}

function app_url(string $path = ''): string
{
    $cleanPath = '/' . ltrim($path, '/');
    return app_base_url() . $cleanPath;
}

function redirect_to(string $path): never
{
    header('Location: ' . app_url($path));
    exit();
}

function is_logged_in(): bool
{
    return !empty($_SESSION['username']) && !empty($_SESSION['role']);
}

function current_username(): string
{
    return (string) ($_SESSION['username'] ?? '');
}

function current_role(): string
{
    return (string) ($_SESSION['role'] ?? '');
}

function user_initials(string $name): string
{
    $trimmed = trim($name);
    if ($trimmed === '') {
        return 'WM';
    }
    $parts = preg_split('/\s+/', $trimmed) ?: [$trimmed];
    if (count($parts) >= 2) {
        return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
    }
    return strtoupper(substr($trimmed, 0, 2));
}

function require_auth(?string $requiredRole = null): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        redirect_to('/Login/loginScreen.php');
    }

    if ($requiredRole !== null && current_role() !== $requiredRole) {
        if (current_role() === 'Administrator') {
            redirect_to('/Admin/index.php');
        }
        redirect_to('/Member/index.php');
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function format_rupiah(int|float $amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function format_indonesian_date(?int $timestamp = null): string
{
    $ts = $timestamp ?? time();
    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $dayName = $days[(int) date('w', $ts)];
    $dayNum = date('j', $ts);
    $monthName = $months[(int) date('n', $ts)];
    $year = date('Y', $ts);
    return "{$dayName}, {$dayNum} {$monthName} {$year}";
}
