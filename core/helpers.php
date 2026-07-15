<?php
function config(?string $key = null, mixed $default = null): mixed {
    static $config;
    $config ??= require __DIR__ . '/../config/config.php';
    if ($key === null) return $config;
    $value = $config;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) return $default;
        $value = $value[$segment];
    }
    return $value;
}
function url(string $path = ''): string { return rtrim(config('base_url'), '/') . '/' . ltrim($path, '/'); }
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function money(float|int|string $amount): string { return config('currency') . ' ' . number_format((float)$amount, 2); }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'][] = compact('type', 'message'); }
function csrf_token(): string { if (empty($_SESSION['_token'])) $_SESSION['_token'] = bin2hex(random_bytes(32)); return $_SESSION['_token']; }
function csrf_field(): string { return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void { if (!hash_equals($_SESSION['_token'] ?? '', $_POST['_token'] ?? '')) { http_response_code(419); exit('Invalid or expired request token.'); } }
function old(string $key, string $default = ''): string { return e($_SESSION['old'][$key] ?? $default); }
function request_method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
function input(string $key, mixed $default = null): mixed { return $_POST[$key] ?? $_GET[$key] ?? $default; }
function paginate_meta(int $total, int $page, int $perPage): array { return ['total'=>$total,'page'=>$page,'per_page'=>$perPage,'pages'=>(int)ceil($total/$perPage)]; }
function generate_reference(string $prefix): string { return $prefix . '-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4))); }
