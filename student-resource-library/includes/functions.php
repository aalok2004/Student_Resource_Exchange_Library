<?php
require_once __DIR__ . '/db.php';
 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 
/* ---------- Output and navigation helpers ---------- */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
 
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
 
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}
 
function get_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}
 
/* ---------- Authentication helpers ---------- */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}
 
function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    static $user = null;
    if ($user === null) {
        $stmt = db()->prepare('SELECT id, name, enrollment_no, email, branch, semester, points FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
    }
    return $user;
}
 
function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}
 
/* ---------- CSRF protection for every POST form ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
 
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
 
function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(400);
        die('Invalid request token. Go back, refresh the page and try again.');
    }
}
 
/* ---------- Small utilities ---------- */
function add_points(int $userId, int $points): void
{
    db()->prepare('UPDATE users SET points = points + ? WHERE id = ?')->execute([$points, $userId]);
}
 
function time_ago(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return 'just now';
    if ($diff < 3600)   return floor($diff / 60) . ' min ago';
    if ($diff < 86400)  return floor($diff / 3600) . ' hr ago';
    if ($diff < 604800) return floor($diff / 86400) . ' day(s) ago';
    return date('d M Y', strtotime($datetime));
}
 
function stars(float $avg): string
{
    $full = (int)round($avg);
    return str_repeat('★', $full) . str_repeat('☆', 5 - $full);
}
 
function plural(int $n, string $word): string
{
    return $n . ' ' . $word . ($n === 1 ? '' : 's');
}
 
function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $out = strtoupper(substr($parts[0], 0, 1));
    if (count($parts) > 1) {
        $out .= strtoupper(substr(end($parts), 0, 1));
    }
    return $out;
}
 
// Base query used by the home page and the browse page (adds average rating)
function resource_select(): string
{
    return 'SELECT r.*, u.name AS uploader,
                   COALESCE(AVG(rt.rating), 0) AS avg_rating,
                   COUNT(rt.id) AS rating_count
            FROM resources r
            JOIN users u ON u.id = r.user_id
            LEFT JOIN ratings rt ON rt.resource_id = r.id';
}
