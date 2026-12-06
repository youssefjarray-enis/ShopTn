<?php
function config(string $key = '') {
    static $c = null;
    $c ??= require ROOT . '/config/config.php';
    return $key === '' ? $c : ($c[$key] ?? null);
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($v): string { return number_format((float)$v, 3, ',', ' ') . ' ' . config('currency'); }
function url(string $r, array $q = []): string {
    return 'index.php?' . http_build_query(['r' => $r] + $q);
}
function csrf_token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function cart_count(): int { return array_sum($_SESSION['cart'] ?? []); }
function flash(?string $type = null, ?string $msg = null): ?array {
    if ($type !== null) { $_SESSION['flash'] = [$type, $msg]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function old(string $k, $default = '') { return e($_POST[$k] ?? $default); }
