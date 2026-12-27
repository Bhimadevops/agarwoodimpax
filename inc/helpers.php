<?php
/**
 * Small shared helpers (PHP 7.4+ compatible).
 */

if (!defined('ROOT')) {
    define('ROOT', dirname(__DIR__));
}

function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    return (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function post(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function get(string $key, string $default = ''): string
{
    $v = $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function lines_of(string $s): array
{
    $out = [];
    foreach (preg_split('/\r\n|\r|\n/', $s) as $line) {
        $line = trim($line);
        if ($line !== '') {
            $out[] = $line;
        }
    }
    return $out;
}

function tel_href(string $phone): string
{
    return preg_replace('/[^\d+]/', '', $phone);
}

function limit_text(string $s, int $n): string
{
    if (function_exists('mb_strlen') && mb_strlen($s, 'UTF-8') > $n) {
        return rtrim(mb_substr($s, 0, $n - 1, 'UTF-8')) . '…';
    }
    return $s;
}

/** Break a person's name into two balanced lines for the team cards. */
function name_break(string $name): string
{
    $words = preg_split('/\s+/', trim($name));
    if (count($words) < 2) {
        return e($name);
    }
    $best = 1;
    $bestDiff = PHP_INT_MAX;
    for ($i = 1; $i < count($words); $i++) {
        $l = strlen(implode(' ', array_slice($words, 0, $i)));
        $r = strlen(implode(' ', array_slice($words, $i)));
        $d = abs($l - $r);
        if ($d < $bestDiff) {
            $bestDiff = $d;
            $best = $i;
        }
    }
    return e(implode(' ', array_slice($words, 0, $best))) . '<br>' . e(implode(' ', array_slice($words, $best)));
}

/* ---------- sessions / flash / CSRF ---------- */

function flash(string $type, string $msg): void
{
    $_SESSION['flash'][] = [$type, $msg];
}

function flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_t" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $t = $_POST['_t'] ?? '';
    if (!is_string($t) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $t)) {
        http_response_code(400);
        exit('Your security token has expired. Please go back, refresh the page and try again.');
    }
}

/* ---------- uploads ---------- */

/**
 * Validate, resize and store an uploaded image.
 * Returns [relativePath|null, errorMessage|null]. [null,null] means "no file sent".
 */
function process_image(array $f, string $subdir, int $maxW = 1600, bool $allowPng = false): array
{
    $err = $f['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($err !== UPLOAD_ERR_OK) {
        return [null, 'The upload failed (error code ' . (int)$err . '). The file may be larger than the server limit.'];
    }
    if (($f['size'] ?? 0) > 8 * 1024 * 1024) {
        return [null, 'The image is larger than 8 MB. Please upload a smaller file.'];
    }
    $info = @getimagesize($f['tmp_name']);
    if (!$info) {
        return [null, 'That file is not a valid image.'];
    }
    $mime = $info['mime'] ?? '';
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
        return [null, 'Only JPG, PNG or WebP images are allowed.'];
    }
    $dir = ROOT . '/uploads/' . $subdir;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    if (!is_dir($dir) || !is_writable($dir)) {
        return [null, 'The uploads folder is not writable. Set permissions of /uploads to 755 (or 775) in cPanel.'];
    }
    $base = bin2hex(random_bytes(8));

    if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
        $src = @imagecreatefromstring((string)file_get_contents($f['tmp_name']));
        if (!$src) {
            return [null, 'The image could not be processed. Try saving it again as JPG or PNG.'];
        }
        // honour phone-camera orientation
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $ex = @exif_read_data($f['tmp_name']);
            $o = $ex['Orientation'] ?? 1;
            $angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
            if ($angle) {
                $rot = @imagerotate($src, $angle, 0);
                if ($rot) {
                    $src = $rot;
                }
            }
        }
        $w = imagesx($src);
        $h = imagesy($src);
        if ($w > $maxW) {
            $nh = (int)round($h * ($maxW / $w));
            $dst = imagecreatetruecolor($maxW, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxW, $nh, $w, $h);
            $src = $dst;
            $w = $maxW;
            $h = $nh;
        }
        if ($allowPng && $mime === 'image/png') {
            imagesavealpha($src, true);
            $rel = 'uploads/' . $subdir . '/' . $base . '.png';
            imagepng($src, ROOT . '/' . $rel, 6);
        } else {
            $flat = imagecreatetruecolor($w, $h);
            imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
            imagecopy($flat, $src, 0, 0, 0, 0, $w, $h);
            $rel = 'uploads/' . $subdir . '/' . $base . '.jpg';
            imagejpeg($flat, ROOT . '/' . $rel, 88);
        }
        return [$rel, null];
    }

    $rel = 'uploads/' . $subdir . '/' . $base . '.' . $allowed[$mime];
    if (!move_uploaded_file($f['tmp_name'], ROOT . '/' . $rel)) {
        return [null, 'The image could not be saved.'];
    }
    return [$rel, null];
}

/** Delete a previously uploaded file (only inside /uploads — never the bundled /assets). */
function delete_upload(?string $rel): void
{
    if (!$rel || strpos($rel, 'uploads/') !== 0 || strpos($rel, '..') !== false) {
        return;
    }
    $p = ROOT . '/' . $rel;
    if (is_file($p)) {
        @unlink($p);
    }
}
