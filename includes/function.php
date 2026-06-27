<?php
/**
 * ZENTRO RESORT — Helper Functions
 */
require_once __DIR__ . '/db.php';

// ── Security ─────────────────────────────────────────────
function e(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION[CSRF_KEY])) {
        $_SESSION[CSRF_KEY] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_KEY];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(?string $token): bool {
    return !empty($token) && !empty($_SESSION[CSRF_KEY])
        && hash_equals($_SESSION[CSRF_KEY], $token);
}

function clean(?string $v): string { return trim((string)$v); }

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

// ── Auth ─────────────────────────────────────────────────
function user_logged_in(): bool { return !empty($_SESSION['user_id']); }

function current_user(): ?array {
    global $pdo;
    if (!user_logged_in()) return null;
    static $cache = null;
    if ($cache) return $cache;
    $s = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $s->execute([$_SESSION['user_id']]);
    return $cache = $s->fetch() ?: null;
}

function require_user(): void {
    if (!user_logged_in()) redirect(APP_URL . '/login.php');
}

function admin_logged_in(): bool { return !empty($_SESSION['admin_id']); }

function require_admin(): void {
    if (!admin_logged_in()) redirect(APP_URL . '/admin/login.php');
}

function hash_password(string $pwd): string {
    return password_hash($pwd . PASSWORD_PEPPER, PASSWORD_BCRYPT);
}

function verify_password(string $pwd, string $hash): bool {
    return password_verify($pwd . PASSWORD_PEPPER, $hash);
}

// ── Settings ─────────────────────────────────────────────
function setting(string $key, $default = null) {
    global $pdo;
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach ($pdo->query('SELECT key_name, value FROM settings') as $r) {
                $cache[$r['key_name']] = $r['value'];
            }
        } catch (Throwable $e) { /* settings table may not exist yet */ }
    }
    return $cache[$key] ?? $default;
}

// ── Formatting ────────────────────────────────────────────
function money($amount): string {
    return APP_CURRENCY_SYMBOL . number_format((float)$amount, 0);
}

function fmt_date(string $d): string {
    return date('d M Y', strtotime($d));
}

function nights_between(string $in, string $out): int {
    $d1 = new DateTime($in);
    $d2 = new DateTime($out);
    return max(1, (int)$d1->diff($d2)->days);
}

function slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-');
}

function gen_booking_code(): string {
    return 'ZEN' . strtoupper(bin2hex(random_bytes(4)));
}

// ── Flash messages ────────────────────────────────────────
function flash(string $key, ?string $msg = null) {
    if ($msg === null) {
        $m = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $m;
    }
    $_SESSION['flash'][$key] = $msg;
}

// ── Booking helpers ───────────────────────────────────────
function room_is_available(int $roomId, string $checkIn, string $checkOut): bool {
    global $pdo;
    $s = $pdo->prepare('SELECT total_rooms FROM rooms WHERE id = ? LIMIT 1');
    $s->execute([$roomId]);
    $r = $s->fetch();
    if (!$r) return false;

    $s2 = $pdo->prepare("
        SELECT COUNT(*) FROM bookings
        WHERE room_id = ? AND status NOT IN ('cancelled','rejected')
          AND check_in < ? AND check_out > ?
    ");
    $s2->execute([$roomId, $checkOut, $checkIn]);
    return $s2->fetchColumn() < $r['total_rooms'];
}

function calculate_total(float $price, int $nights, float $discount = 0): array {
    $subtotal = $price * $nights;
    $disc_amt = $subtotal * ($discount / 100);
    $taxable  = $subtotal - $disc_amt;
    $tax      = $taxable * (TAX_PERCENT / 100);
    return [
        'subtotal' => $subtotal,
        'discount' => $disc_amt,
        'tax'      => $tax,
        'total'    => $taxable + $tax,
    ];
}
