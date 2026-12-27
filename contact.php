<?php
/**
 * Receives the website enquiry form: saves it to the admin inbox and emails it.
 * Always answers with JSON: {"ok":true|false,"error":"..."}
 */
require_once __DIR__ . '/inc/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

function done(bool $ok, string $err = '', int $code = 200): void
{
    http_response_code($code);
    echo json_encode($err === '' ? ['ok' => $ok] : ['ok' => $ok, 'error' => $err]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    done(false, 'Method not allowed', 405);
}
// honeypot — bots fill the hidden field
if (!empty($_POST['website'])) {
    done(true);
}

$clean = function (string $k, int $max): string {
    $v = isset($_POST[$k]) && is_string($_POST[$k]) ? trim($_POST[$k]) : '';
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $v);
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
};
$name = $clean('name', 120);
$email = $clean('email', 190);
$company = $clean('company', 190);
$country = $clean('country', 120);
$interest = $clean('product', 190);
$message = $clean('message', 5000);

// header-injection guard for fields that end up in mail headers
$name = str_replace(["\r", "\n"], ' ', $name);
$email = str_replace(["\r", "\n"], '', $email);

if ($name === '' || $country === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    done(false, 'Please complete all required fields with a valid email address.', 422);
}

$saved = false;
if (DB::installed()) {
    try {
        // simple flood protection: max 5 enquiries per IP per hour
        $since = date('Y-m-d H:i:s', time() - 3600);
        $recent = (int)DB::val('SELECT COUNT(*) FROM enquiries WHERE ip = ? AND created_at > ?', [client_ip(), $since]);
        if ($recent >= 5) {
            done(false, 'Too many enquiries from your connection. Please try again later.', 429);
        }
        DB::insert('enquiries', [
            'name' => $name, 'email' => $email, 'company' => $company, 'country' => $country,
            'interest' => $interest, 'message' => $message, 'status' => 'new',
            'ip' => client_ip(), 'created_at' => now(),
        ]);
        $saved = true;
    } catch (Throwable $e) {
        $saved = false;
    }
}

// notification email
$to = S('notify_email') ?: S('email');
$mailed = false;
if ($to && filter_var($to, FILTER_VALIDATE_EMAIL) && function_exists('mail')) {
    $host = preg_replace('/^www\./i', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
    $host = preg_replace('/[^A-Za-z0-9.\-]/', '', $host);
    $from = 'noreply@' . ($host ?: 'localhost');
    $subject = 'New website enquiry: ' . ($interest ?: 'General') . ' — ' . $name;
    $subject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $body = "New enquiry from the " . S('company_name') . " website\n"
        . str_repeat('-', 48) . "\n"
        . "Name:      $name\nCompany:   $company\nEmail:     $email\nCountry:   $country\nInterest:  $interest\n\n"
        . "Requirements:\n$message\n\n"
        . str_repeat('-', 48) . "\nIP: " . client_ip() . "\n";
    $headers = "From: " . S('company_name') . " <$from>\r\n"
        . "Reply-To: $name <$email>\r\n"
        . "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nX-Mailer: PHP\r\n";
    $mailed = @mail($to, $subject, $body, $headers);
}

if ($saved || $mailed) {
    done(true);
}
done(false, 'We could not process your enquiry right now. Please email us directly.', 500);
