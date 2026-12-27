<?php
require_once __DIR__ . '/../inc/bootstrap.php';
$user = require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $act = post('act');
    $row = DB::one('SELECT * FROM users WHERE id = ?', [(int)$user['id']]);

    if ($act === 'profile') {
        $email = post('email');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
        } else {
            DB::update('users', ['email' => $email], 'id = ?', [(int)$user['id']]);
            flash('ok', 'Profile updated.');
        }
    }

    if ($act === 'password') {
        $cur = (string)($_POST['current'] ?? '');
        $new = (string)($_POST['new'] ?? '');
        $rep = (string)($_POST['repeat'] ?? '');
        if (!password_verify($cur, $row['pass_hash'])) {
            flash('error', 'Your current password is not correct.');
        } elseif ($new !== $rep) {
            flash('error', 'The two new passwords do not match.');
        } elseif (($p = password_problem($new)) !== null) {
            flash('error', $p);
        } else {
            DB::update('users', ['pass_hash' => password_hash($new, PASSWORD_DEFAULT)], 'id = ?', [(int)$user['id']]);
            session_regenerate_id(true);
            flash('ok', 'Password changed.');
        }
    }
    redirect('account.php');
}

admin_head('My Account', 'account', $user);
?>
<div class="two wide">
  <section class="card form-card">
    <header class="card-h"><h3>Profile</h3></header>
    <form method="post" class="stack">
      <?= csrf_field() ?><input type="hidden" name="act" value="profile">
      <div class="field"><label>Username</label><input value="<?= e($user['username']) ?>" disabled></div>
      <div class="field"><label for="em">Email</label><input id="em" name="email" type="email" value="<?= e($user['email']) ?>" required></div>
      <p class="hint">Last sign-in: <?= $user['last_login'] ? e(date('j M Y, H:i', strtotime($user['last_login']))) : '—' ?></p>
      <div class="actions"><button class="btn dark" type="submit">Save profile</button></div>
    </form>
  </section>
  <section class="card form-card">
    <header class="card-h"><h3>Change password</h3></header>
    <form method="post" class="stack" autocomplete="off">
      <?= csrf_field() ?><input type="hidden" name="act" value="password">
      <div class="field"><label for="c">Current password</label><input id="c" name="current" type="password" required autocomplete="current-password"></div>
      <div class="field"><label for="n">New password</label><input id="n" name="new" type="password" required autocomplete="new-password"><p class="hint">At least 8 characters, with letters and numbers.</p></div>
      <div class="field"><label for="r">Repeat new password</label><input id="r" name="repeat" type="password" required autocomplete="new-password"></div>
      <div class="actions"><button class="btn gold" type="submit"><?= icon('key') ?> Update password</button></div>
    </form>
  </section>
</div>
<?php admin_foot(); ?>
