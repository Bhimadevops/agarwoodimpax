<?php
/**
 * One-time web installer. Creates the database tables, loads the current website
 * content and creates the first admin account. Locks itself when finished.
 */
define('ROOT', dirname(__DIR__));
require_once ROOT . '/inc/helpers.php';
require_once ROOT . '/inc/db.php';
require_once ROOT . '/inc/schema.php';
require_once ROOT . '/inc/auth.php';

if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    exit('This website needs PHP 7.4 or newer. In cPanel open “Select PHP Version” and choose 8.1 or higher.');
}
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
admin_session();

$done = false;
$errors = [];
$already = DB::installed();

$tables = ['login_attempts', 'enquiries', 'credentials', 'origins', 'products', 'team', 'users', 'settings'];

$checks = [
    ['PHP 7.4 or newer', PHP_VERSION, version_compare(PHP_VERSION, '7.4.0', '>=')],
    ['PDO database support', extension_loaded('pdo') ? 'Available' : 'Missing', extension_loaded('pdo')],
    ['MySQL driver (pdo_mysql)', extension_loaded('pdo_mysql') ? 'Available' : 'Missing', extension_loaded('pdo_mysql')],
    ['Image library (GD)', extension_loaded('gd') ? 'Available' : 'Missing — uploads still work, but images are not resized', true],
    ['inc/ folder writable', is_writable(ROOT . '/inc') ? 'Yes' : 'No — set permissions to 755 or 775', is_writable(ROOT . '/inc')],
    ['uploads/ folder writable', is_writable(ROOT . '/uploads') ? 'Yes' : 'No — set permissions to 755 or 775', is_writable(ROOT . '/uploads')],
];
$blocking = false;
foreach ($checks as $c) {
    if (!$c[2]) {
        $blocking = true;
    }
}
$hasMysql = extension_loaded('pdo_mysql');
$hasSqlite = extension_loaded('pdo_sqlite');

$in = [
    'db_type' => $hasMysql ? 'mysql' : 'sqlite',
    'db_host' => 'localhost',
    'db_name' => '',
    'db_user' => '',
    'admin_user' => 'admin',
    'admin_email' => '',
    'notify' => 'info@agarwoodimpex.in',
];

if (!$already && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    foreach ($in as $k => $v) {
        $in[$k] = post($k, (string)$v);
    }
    $dbPass = (string)($_POST['db_pass'] ?? '');
    $pw = (string)($_POST['admin_pass'] ?? '');
    $pw2 = (string)($_POST['admin_pass2'] ?? '');

    if (!preg_match('/^[A-Za-z0-9._-]{3,40}$/', $in['admin_user'])) {
        $errors[] = 'Admin username must be 3–40 characters (letters, numbers, dot, dash, underscore).';
    }
    if (!filter_var($in['admin_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid admin email address.';
    }
    if ($in['notify'] !== '' && !filter_var($in['notify'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'The “send enquiries to” email address is not valid.';
    }
    if ($pw !== $pw2) {
        $errors[] = 'The two admin passwords do not match.';
    } elseif (($p = password_problem($pw)) !== null) {
        $errors[] = $p;
    }

    $driver = $in['db_type'] === 'sqlite' ? 'sqlite' : 'mysql';
    $cfg = ['driver' => $driver];
    if ($driver === 'mysql') {
        if (!$hasMysql) {
            $errors[] = 'MySQL support (pdo_mysql) is not enabled on this server.';
        }
        if ($in['db_name'] === '' || $in['db_user'] === '') {
            $errors[] = 'Enter the MySQL database name and username.';
        }
        $cfg += ['host' => $in['db_host'] ?: 'localhost', 'name' => $in['db_name'], 'user' => $in['db_user'], 'pass' => $dbPass];
    } else {
        if (!$hasSqlite) {
            $errors[] = 'SQLite support (pdo_sqlite) is not enabled on this server.';
        }
        if (!is_dir(ROOT . '/data') && !@mkdir(ROOT . '/data', 0755, true)) {
            $errors[] = 'Could not create the /data folder.';
        } elseif (!is_writable(ROOT . '/data')) {
            $errors[] = 'The /data folder is not writable. Set its permissions to 755 or 775.';
        }
        $cfg['sqlite'] = ROOT . '/data/site-' . bin2hex(random_bytes(6)) . '.sqlite';
    }

    if (!$errors) {
        try {
            $pdo = DB::connect($cfg);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // refuse to touch a database that already holds a site unless told to
            $exists = false;
            try {
                $exists = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
            } catch (Throwable $e) {
                $exists = false;
            }
            if ($exists && empty($_POST['replace'])) {
                $errors[] = 'This database already contains an installed copy of the site. Tick “Replace existing tables” to start fresh (all data in those tables will be deleted).';
            } else {
                if ($exists) {
                    foreach ($tables as $t) {
                        $pdo->exec('DROP TABLE IF EXISTS ' . $t);
                    }
                }
                create_schema($pdo, $driver);
                $pdo->beginTransaction();
                seed_content($pdo);
                $st = $pdo->prepare('INSERT INTO users (username, email, pass_hash, created_at) VALUES (?,?,?,?)');
                $st->execute([$in['admin_user'], $in['admin_email'], password_hash($pw, PASSWORD_DEFAULT), now()]);
                if ($in['notify'] !== '') {
                    $pdo->prepare('UPDATE settings SET v = ? WHERE k = ?')->execute([$in['notify'], 'notify_email']);
                }
                $pdo->commit();

                $php = "<?php\n// Generated by the installer on " . date('Y-m-d H:i') . ". Keep this file private.\nreturn " . var_export($cfg, true) . ";\n";
                if (@file_put_contents(ROOT . '/inc/config.php', $php, LOCK_EX) === false) {
                    throw new RuntimeException('Could not write inc/config.php. Set the permissions of the /inc folder to 755 or 775 and try again.');
                }
                @chmod(ROOT . '/inc/config.php', 0640);
                $done = true;
                // try to disable this installer so nobody can run it again
                @rename(__FILE__, __DIR__ . '/index.php.disabled');
                @file_put_contents(__DIR__ . '/.htaccess', "Require all denied\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n");
            }
        } catch (Throwable $e) {
            $msg = $e->getMessage();
            if (stripos($msg, 'Access denied') !== false) {
                $msg = 'The database refused the username or password. In cPanel the database name and user usually carry your account prefix, e.g. “cpuser_agarwood”. Also make sure the user has been added to the database with ALL PRIVILEGES.';
            } elseif (stripos($msg, 'Unknown database') !== false) {
                $msg = 'That database does not exist. Create it in cPanel → MySQL® Databases first, then enter its exact name here.';
            } elseif (stripos($msg, 'getaddrinfo') !== false || stripos($msg, 'Connection refused') !== false) {
                $msg = 'Could not reach the database server. On cPanel the host is almost always “localhost”.';
            }
            $errors[] = $msg;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Install · Agarwood Impex</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../admin/assets/admin.css?v=1">
<style>
.inst{max-width:760px;margin:0 auto;padding:40px 20px 80px}
.inst .head{text-align:center;margin-bottom:26px;color:#fff}
.inst .head img{border-radius:50%;border:1px solid rgba(242,211,140,.4);padding:3px}
.inst .head h1{font-size:2.2rem;margin:14px 0 4px;letter-spacing:.06em}
.inst .head p{margin:0;color:#bba98c}
.inst .card{background:#fffdf9}
.inst .row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.radio{display:flex;gap:12px;flex-wrap:wrap}
.radio label{flex:1;min-width:220px;border:1px solid #dccfb9;border-radius:12px;padding:14px 16px;cursor:pointer;display:flex;gap:12px;align-items:flex-start;background:#fff;font-weight:500;margin:0!important}
.radio input[type=radio]{margin-top:4px;width:auto!important;flex:none}
.radio label:has(input:checked){border-color:var(--gold2);box-shadow:0 0 0 3px rgba(201,154,75,.18)}
.radio small{display:block;color:var(--muted);font-weight:400}
.big{font-size:3rem;text-align:center}
.steps{counter-reset:s;list-style:none;padding:0;margin:20px 0}
.steps li{counter-increment:s;padding:14px 16px 14px 56px;position:relative;border:1px solid var(--line);border-radius:12px;margin-bottom:10px;background:#fff}
.steps li::before{content:counter(s);position:absolute;left:14px;top:12px;width:30px;height:30px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(135deg,var(--gold1),var(--gold2));color:#1a0e12;font-weight:700}
@media(max-width:600px){.inst .row{grid-template-columns:1fr}}
</style>
</head>
<body class="adm" style="background:#0b0608">
<div class="inst">
  <div class="head">
    <img src="../assets/logo.jpg" alt="" width="64" height="64">
    <h1>Website setup</h1>
    <p>Agarwood Impex Private Limited · takes about one minute</p>
  </div>

<?php if ($done): ?>
  <section class="card">
    <div class="big">✅</div>
    <h2 style="text-align:center;font-size:2rem;margin-bottom:6px">Installation complete</h2>
    <p style="text-align:center;color:var(--muted)">Your website and admin panel are ready.</p>
    <ol class="steps">
      <li><b>Sign in</b> to the admin panel with the username and password you just created.</li>
      <li><b>Delete the <code>/install</code> folder</b> in cPanel File Manager (it has been locked automatically, but removing it is best practice).</li>
      <li>Open <b>Site Settings</b> and check the phone, email and address shown on the website.</li>
    </ol>
    <div class="actions" style="justify-content:center">
      <a class="btn gold" href="../admin/login.php">Open admin panel →</a>
      <a class="btn ghost" href="../">View website</a>
    </div>
  </section>

<?php elseif ($already): ?>
  <section class="card">
    <h2 style="font-size:1.8rem">Already installed</h2>
    <p>This website has already been set up, so the installer is locked. If you need to reinstall, delete <code>inc/config.php</code> via File Manager and reload this page.</p>
    <div class="actions"><a class="btn gold" href="../admin/login.php">Open admin panel</a><a class="btn ghost" href="../">View website</a></div>
  </section>

<?php else: ?>
<?php foreach ($errors as $er): ?>
  <div class="flash error" role="alert"><span><?= e($er) ?></span></div>
<?php endforeach; ?>

  <section class="card">
    <header class="card-h"><h3>1 · Server check</h3></header>
    <ul class="checks">
<?php foreach ($checks as $c): ?>
      <li class="<?= $c[2] ? 'ok' : 'warn' ?>"><span class="dot"></span><b><?= e($c[0]) ?></b><em><?= e($c[1]) ?></em></li>
<?php endforeach; ?>
    </ul>
  </section>

  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <section class="card">
      <header class="card-h"><h3>2 · Database</h3></header>
      <div class="stack">
        <div class="radio">
          <label><input type="radio" name="db_type" value="mysql" <?= $in['db_type'] === 'mysql' ? 'checked' : '' ?> <?= $hasMysql ? '' : 'disabled' ?>><span>MySQL / MariaDB<small>Recommended on cPanel. Create the database first.</small></span></label>
          <label><input type="radio" name="db_type" value="sqlite" <?= $in['db_type'] === 'sqlite' ? 'checked' : '' ?> <?= $hasSqlite ? '' : 'disabled' ?>><span>SQLite file<small>No setup needed. Fine for small sites.</small></span></label>
        </div>
        <div id="mysqlBox" class="stack">
          <p class="hint" style="margin:0">In cPanel → <b>MySQL® Databases</b>: create a database, create a user, then add the user to the database with <b>ALL PRIVILEGES</b>.</p>
          <div class="row">
            <div class="field"><label for="h">Database host</label><input id="h" name="db_host" value="<?= e($in['db_host']) ?>"></div>
            <div class="field"><label for="dn">Database name</label><input id="dn" name="db_name" value="<?= e($in['db_name']) ?>" placeholder="cpuser_agarwood"></div>
          </div>
          <div class="row">
            <div class="field"><label for="du">Database user</label><input id="du" name="db_user" value="<?= e($in['db_user']) ?>" placeholder="cpuser_admin" autocomplete="off"></div>
            <div class="field"><label for="dp">Database password</label><input id="dp" name="db_pass" type="password" autocomplete="new-password"></div>
          </div>
        </div>
      </div>
    </section>

    <section class="card">
      <header class="card-h"><h3>3 · Admin account</h3></header>
      <div class="stack">
        <div class="row">
          <div class="field"><label for="au">Username</label><input id="au" name="admin_user" value="<?= e($in['admin_user']) ?>" required></div>
          <div class="field"><label for="ae">Your email</label><input id="ae" name="admin_email" type="email" value="<?= e($in['admin_email']) ?>" required></div>
        </div>
        <div class="row">
          <div class="field"><label for="ap">Password</label><input id="ap" name="admin_pass" type="password" required autocomplete="new-password"><p class="hint">8+ characters, letters and numbers.</p></div>
          <div class="field"><label for="ap2">Repeat password</label><input id="ap2" name="admin_pass2" type="password" required autocomplete="new-password"></div>
        </div>
        <div class="field"><label for="nt">Email new enquiries to</label><input id="nt" name="notify" type="email" value="<?= e($in['notify']) ?>"><p class="hint">Website enquiries are saved in the admin inbox and also emailed here.</p></div>
        <label class="check"><input type="checkbox" name="replace" value="1"> Replace existing tables if this database was used before (deletes their data)</label>
      </div>
    </section>

    <div class="actions"><button class="btn gold" type="submit" <?= $blocking ? 'disabled' : '' ?>>Install website →</button></div>
<?php if ($blocking): ?><p class="hint" style="color:#e9b3b3">Fix the red items in the server check first.</p><?php endif; ?>
  </form>
  <script>
  (function(){
    var box=document.getElementById('mysqlBox');
    function sync(){var m=document.querySelector('input[name=db_type]:checked');box.style.display=(m&&m.value==='mysql')?'':'none'}
    Array.prototype.forEach.call(document.querySelectorAll('input[name=db_type]'),function(r){r.addEventListener('change',sync)});sync();
  })();
  </script>
<?php endif; ?>
</div>
</body>
</html>
