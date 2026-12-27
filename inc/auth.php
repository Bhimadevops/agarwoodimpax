<?php
/**
 * Admin authentication: sessions, throttling, password rules.
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';

const SESSION_IDLE = 7200;      // 2 hours of inactivity
const MAX_ATTEMPTS = 6;         // failed logins per IP+window
const ATTEMPT_WINDOW = 900;     // 15 minutes

function admin_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('aipl_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => is_https(),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function send_security_headers(): void
{
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate');
}

function current_user(): ?array
{
    static $u = false;
    if ($u === false) {
        $u = null;
        if (!empty($_SESSION['uid'])) {
            $u = DB::one('SELECT id, username, email, last_login FROM users WHERE id = ?', [(int)$_SESSION['uid']]);
        }
    }
    return $u;
}

function require_login(): array
{
    send_security_headers();
    if (!DB::installed()) {
        redirect('../install/');
    }
    admin_session();
    $last = $_SESSION['last'] ?? 0;
    if (!empty($_SESSION['uid']) && $last && (time() - $last) > SESSION_IDLE) {
        $_SESSION = [];
        session_destroy();
        admin_session();
        flash('info', 'You were signed out after a period of inactivity.');
    }
    $user = current_user();
    if (!$user) {
        redirect('login.php');
    }
    $_SESSION['last'] = time();
    return $user;
}

function password_problem(string $p): ?string
{
    if (strlen($p) < 8) {
        return 'Password must be at least 8 characters long.';
    }
    if (!preg_match('/[A-Za-z]/', $p) || !preg_match('/\d/', $p)) {
        return 'Password must contain both letters and numbers.';
    }
    return null;
}

function too_many_attempts(): bool
{
    $since = date('Y-m-d H:i:s', time() - ATTEMPT_WINDOW);
    DB::run('DELETE FROM login_attempts WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
    $n = (int)DB::val('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at > ?', [client_ip(), $since]);
    return $n >= MAX_ATTEMPTS;
}

/** Returns an error message or null on success. */
function attempt_login(string $username, string $password): ?string
{
    if (too_many_attempts()) {
        return 'Too many failed attempts. Please wait 15 minutes and try again.';
    }
    $row = DB::one('SELECT * FROM users WHERE username = ?', [$username]);
    $ok = $row && password_verify($password, $row['pass_hash']);
    if (!$ok) {
        // keep timing similar whether or not the user exists
        if (!$row) {
            password_verify($password, '$2y$10$usesomesillystringforsalt.abcdefghijklmnopqrstuvwxyzABC');
        }
        DB::insert('login_attempts', ['ip' => client_ip(), 'username' => substr($username, 0, 60), 'created_at' => now()]);
        return 'Incorrect username or password.';
    }
    DB::run('DELETE FROM login_attempts WHERE ip = ?', [client_ip()]);
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$row['id'];
    $_SESSION['last'] = time();
    DB::update('users', ['last_login' => now()], 'id = ?', [(int)$row['id']]);
    if (password_needs_rehash($row['pass_hash'], PASSWORD_DEFAULT)) {
        DB::update('users', ['pass_hash' => password_hash($password, PASSWORD_DEFAULT)], 'id = ?', [(int)$row['id']]);
    }
    return null;
}
