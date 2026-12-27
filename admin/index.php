<?php
require_once __DIR__ . '/../inc/bootstrap.php';
$user = require_login();

$count = function (string $sql, array $p = []): int {
    return (int)DB::val($sql, $p);
};
$stats = [
    ['New enquiries', $count("SELECT COUNT(*) FROM enquiries WHERE status = 'new'"), 'mail', 'enquiries.php?status=new', 'gold'],
    ['All enquiries', $count('SELECT COUNT(*) FROM enquiries'), 'mail', 'enquiries.php', ''],
    ['Team members', $count('SELECT COUNT(*) FROM team WHERE active = 1'), 'users', 'crud.php?e=team', ''],
    ['Product lines', $count('SELECT COUNT(*) FROM products WHERE active = 1'), 'box', 'crud.php?e=products', ''],
    ['Credentials', $count('SELECT COUNT(*) FROM credentials WHERE active = 1'), 'shield', 'crud.php?e=credentials', ''],
];

// enquiries per day, last 14 days
$days = [];
for ($i = 13; $i >= 0; $i--) {
    $days[date('Y-m-d', strtotime("-$i day"))] = 0;
}
$since = date('Y-m-d 00:00:00', strtotime('-13 day'));
foreach (DB::all('SELECT created_at FROM enquiries WHERE created_at >= ?', [$since]) as $r) {
    $d = substr($r['created_at'], 0, 10);
    if (isset($days[$d])) {
        $days[$d]++;
    }
}
$max = max(1, max($days));
$recent = DB::all('SELECT id, name, company, country, interest, status, created_at FROM enquiries ORDER BY id DESC LIMIT 6');

$checks = [
    ['PHP version', PHP_VERSION, version_compare(PHP_VERSION, '7.4.0', '>=')],
    ['Database', DB::$driver === 'sqlite' ? 'SQLite' : 'MySQL / MariaDB', true],
    ['Uploads folder writable', is_writable(ROOT . '/uploads') ? 'Yes' : 'No — set /uploads to 755', is_writable(ROOT . '/uploads')],
    ['Image processing (GD)', function_exists('imagecreatefromstring') ? 'Available' : 'Not available', function_exists('imagecreatefromstring')],
    ['Email sending (mail)', function_exists('mail') ? 'Available' : 'Disabled by host', function_exists('mail')],
    ['Install folder removed', is_file(ROOT . '/install/index.php') ? 'No — delete /install via File Manager' : 'Yes', !is_file(ROOT . '/install/index.php')],
];

admin_head('Dashboard', 'dashboard', $user);
?>
<section class="welcome">
  <div>
    <p class="eyebrow">Welcome back</p>
    <h2><?= e($user['username']) ?></h2>
    <p>Manage enquiries, team, products and credentials for <?= e(S('company_name')) ?>. Changes go live on the website instantly.</p>
  </div>
  <div class="quick">
    <a class="btn gold" href="crud.php?e=team&amp;a=new"><?= icon('plus') ?> Add team member</a>
    <a class="btn ghost" href="crud.php?e=products&amp;a=new"><?= icon('plus') ?> Add product</a>
    <a class="btn ghost" href="../" target="_blank" rel="noopener"><?= icon('external') ?> View website</a>
  </div>
</section>

<section class="stats">
<?php foreach ($stats as $s): ?>
  <a class="stat <?= e($s[4]) ?>" href="<?= e($s[3]) ?>">
    <span class="si"><?= icon($s[2]) ?></span>
    <b><?= (int)$s[1] ?></b>
    <small><?= e($s[0]) ?></small>
  </a>
<?php endforeach; ?>
</section>

<div class="two">
  <section class="card">
    <header class="card-h"><h3>Enquiries · last 14 days</h3><a href="enquiries.php">View all →</a></header>
    <div class="bars" role="img" aria-label="Enquiries per day for the last 14 days">
<?php foreach ($days as $d => $n): ?>
      <div class="bar" title="<?= e(date('j M', strtotime($d))) ?>: <?= (int)$n ?>">
        <span class="v"><?= $n ?: '' ?></span>
        <i style="height:<?= $n ? max(8, round($n / $max * 100)) : 3 ?>%"></i>
        <em><?= e(date('j', strtotime($d))) ?></em>
      </div>
<?php endforeach; ?>
    </div>
  </section>

  <section class="card">
    <header class="card-h"><h3>System check</h3></header>
    <ul class="checks">
<?php foreach ($checks as $c): ?>
      <li class="<?= $c[2] ? 'ok' : 'warn' ?>"><span class="dot"></span><b><?= e($c[0]) ?></b><em><?= e($c[1]) ?></em></li>
<?php endforeach; ?>
    </ul>
  </section>
</div>

<section class="card">
  <header class="card-h"><h3>Latest enquiries</h3><a href="enquiries.php">Open inbox →</a></header>
<?php if (!$recent): ?>
  <p class="empty">No enquiries yet. Messages sent from the website contact form will appear here.</p>
<?php else: ?>
  <div class="table-wrap">
    <table class="tbl-a">
      <thead><tr><th>Name</th><th>Company</th><th>Country</th><th>Interested in</th><th>Received</th><th>Status</th></tr></thead>
      <tbody>
<?php foreach ($recent as $r): ?>
        <tr onclick="location='enquiries.php?id=<?= (int)$r['id'] ?>'" class="click">
          <td><b><?= e($r['name']) ?></b></td>
          <td><?= e($r['company']) ?></td>
          <td><?= e($r['country']) ?></td>
          <td><?= e($r['interest']) ?></td>
          <td><?= e(date('j M Y, H:i', strtotime($r['created_at']))) ?></td>
          <td><span class="badge s-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
</section>
<?php admin_foot(); ?>
