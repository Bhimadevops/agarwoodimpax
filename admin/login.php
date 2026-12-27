<?php
require_once __DIR__ . '/../inc/bootstrap.php';
send_security_headers();
if (!DB::installed()) {
    redirect('../install/');
}
admin_session();
if (current_user()) {
    redirect('index.php');
}

$error = null;
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $username = post('username');
    $error = attempt_login($username, (string)($_POST['password'] ?? ''));
    if ($error === null) {
        redirect('index.php');
    }
}
$logo = S('logo') ?: 'assets/logo.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Sign in · <?= e(S('company_name')) ?></title>
<link rel="icon" href="../<?= e($logo) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css?v=1">
</head>
<body class="adm login-page">
<div class="login-bg"></div>
<main class="login-card">
  <div class="login-brand">
    <img src="../<?= e($logo) ?>" alt="" width="64" height="64">
    <h1><?= e(S('brand_word') ?: 'AGARWOOD IMPEX') ?></h1>
    <p>Admin Panel</p>
  </div>
<?php foreach (flashes() as $f): ?>
  <div class="flash <?= e($f[0]) ?>"><span><?= e($f[1]) ?></span></div>
<?php endforeach; ?>
<?php if ($error): ?>
  <div class="flash error" role="alert"><span><?= e($error) ?></span></div>
<?php endif; ?>
  <form method="post" autocomplete="on">
    <?= csrf_field() ?>
    <label for="u">Username</label>
    <input id="u" name="username" value="<?= e($username) ?>" required autofocus autocomplete="username">
    <label for="p">Password</label>
    <div class="pw"><input id="p" name="password" type="password" required autocomplete="current-password"><button type="button" class="show" data-toggle-pw aria-label="Show password"><?= icon('eye') ?></button></div>
    <button class="btn gold" type="submit">Sign in</button>
  </form>
  <a class="back" href="../">← Back to website</a>
</main>
<script src="assets/admin.js?v=1"></script>
</body>
</html>
