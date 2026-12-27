<?php
require_once __DIR__ . '/../inc/bootstrap.php';
$user = require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $act = post('act');

    if ($act === 'add') {
        $u = post('username');
        $em = post('email');
        $pw = (string)($_POST['password'] ?? '');
        if (!preg_match('/^[A-Za-z0-9._-]{3,40}$/', $u)) {
            flash('error', 'Username must be 3–40 characters: letters, numbers, dot, dash or underscore.');
        } elseif (!filter_var($em, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
        } elseif (($p = password_problem($pw)) !== null) {
            flash('error', $p);
        } elseif (DB::val('SELECT COUNT(*) FROM users WHERE username = ?', [$u])) {
            flash('error', 'That username is already taken.');
        } else {
            DB::insert('users', ['username' => $u, 'email' => $em, 'pass_hash' => password_hash($pw, PASSWORD_DEFAULT), 'created_at' => now()]);
            flash('ok', 'Admin “' . $u . '” created.');
        }
    }

    if ($act === 'reset') {
        $id = (int)post('id');
        $pw = (string)($_POST['password'] ?? '');
        if (($p = password_problem($pw)) !== null) {
            flash('error', $p);
        } else {
            DB::update('users', ['pass_hash' => password_hash($pw, PASSWORD_DEFAULT)], 'id = ?', [$id]);
            flash('ok', 'Password reset.');
        }
    }

    if ($act === 'delete') {
        $id = (int)post('id');
        if ($id === (int)$user['id']) {
            flash('error', 'You cannot delete the account you are signed in with.');
        } elseif ((int)DB::val('SELECT COUNT(*) FROM users') <= 1) {
            flash('error', 'At least one admin account must remain.');
        } else {
            DB::run('DELETE FROM users WHERE id = ?', [$id]);
            flash('ok', 'Admin removed.');
        }
    }
    redirect('users.php');
}

$users = DB::all('SELECT id, username, email, last_login, created_at FROM users ORDER BY id');
admin_head('Admin Users', 'users', $user);
?>
<div class="two wide">
  <section class="card flush">
    <header class="card-h pad"><h3>People who can sign in</h3></header>
    <div class="table-wrap">
      <table class="tbl-a">
        <thead><tr><th>User</th><th>Last sign-in</th><th class="act">Actions</th></tr></thead>
        <tbody>
<?php foreach ($users as $u): ?>
          <tr>
            <td><b><?= e($u['username']) ?></b><?= (int)$u['id'] === (int)$user['id'] ? ' <span class="badge s-read">You</span>' : '' ?><small><?= e($u['email']) ?></small></td>
            <td><?= $u['last_login'] ? e(date('j M Y, H:i', strtotime($u['last_login']))) : '—' ?></td>
            <td class="act">
              <form method="post" class="inline-reset" data-prompt-pw>
                <?= csrf_field() ?><input type="hidden" name="act" value="reset"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><input type="hidden" name="password" value="">
                <button class="icon-btn" type="submit" title="Reset password"><?= icon('key') ?></button>
              </form>
<?php if ((int)$u['id'] !== (int)$user['id']): ?>
              <form method="post" data-confirm="Remove this admin account?">
                <?= csrf_field() ?><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <button class="icon-btn danger" type="submit" title="Remove"><?= icon('trash') ?></button>
              </form>
<?php endif; ?>
            </td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="card form-card">
    <header class="card-h"><h3>Add an admin</h3></header>
    <form method="post" class="stack" autocomplete="off">
      <?= csrf_field() ?><input type="hidden" name="act" value="add">
      <div class="field"><label for="un">Username</label><input id="un" name="username" required></div>
      <div class="field"><label for="ue">Email</label><input id="ue" name="email" type="email" required></div>
      <div class="field"><label for="up">Password</label><input id="up" name="password" type="password" required autocomplete="new-password"><p class="hint">At least 8 characters, with letters and numbers.</p></div>
      <div class="actions"><button class="btn gold" type="submit"><?= icon('plus') ?> Create admin</button></div>
    </form>
  </section>
</div>
<?php admin_foot(); ?>
