<?php
/**
 * Admin shell: sidebar, top bar, flash messages, icons.
 */

function icon(string $name): string
{
    static $paths = [
        'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-5.5 6.5-5.5s5.9 1.9 6.5 5.5"/><circle cx="17" cy="9" r="2.6"/><path d="M17.5 14.2c2.4.2 4 1.7 4.5 4.3"/>',
        'box' => '<path d="M12 3 3.5 7.5v9L12 21l8.5-4.5v-9L12 3Z"/><path d="m3.5 7.5 8.5 4.5 8.5-4.5M12 12v9"/>',
        'drop' => '<path d="M12 3s6 6.2 6 10.5A6 6 0 0 1 6 13.5C6 9.2 12 3 12 3Z"/>',
        'shield' => '<path d="M12 3 4.5 6v5.5c0 4.5 3 8 7.5 9.5 4.5-1.5 7.5-5 7.5-9.5V6L12 3Z"/><path d="m8.8 12 2.4 2.4 4.2-4.6"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 14.5a1.6 1.6 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-1.8-.3 1.6 1.6 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.6 1.6 0 0 0-1-1.5 1.6 1.6 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.6 1.6 0 0 0 .3-1.8 1.6 1.6 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.6 1.6 0 0 0 1.5-1 1.6 1.6 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.6 1.6 0 0 0 1.8.3H9a1.6 1.6 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.6 1.6 0 0 0 1 1.5 1.6 1.6 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0-.3 1.8V9a1.6 1.6 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.6 1.6 0 0 0-1.5 1Z"/>',
        'key' => '<circle cx="8" cy="15" r="4"/><path d="m11 12 9-9m-3 3 3 3m-6-3 2 2"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9"/><path d="M18 14v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'edit' => '<path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4Z"/><path d="m13.5 6.5 4 4"/>',
        'trash' => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/>',
        'up' => '<path d="m6 14 6-6 6 6"/>',
        'down' => '<path d="m6 10 6 6 6-6"/>',
        'eye' => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
        'download' => '<path d="M12 4v11m0 0 4-4m-4 4-4-4M4 20h16"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/>',
        'server' => '<rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="13" width="18" height="7" rx="2"/><path d="M7 7.5h.01M7 16.5h.01"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}

function admin_head(string $title, string $active, array $user): void
{
    $newCount = 0;
    try {
        $newCount = (int)DB::val("SELECT COUNT(*) FROM enquiries WHERE status = 'new'");
    } catch (Throwable $e) {
    }
    $nav = [
        ['group', 'Overview'],
        ['dashboard', 'Dashboard', 'index.php', 'dashboard'],
        ['enquiries', 'Enquiries', 'enquiries.php', 'mail', $newCount],
        ['group', 'Website content'],
        ['team', 'Team Members', 'crud.php?e=team', 'users'],
        ['products', 'Care Range', 'crud.php?e=products', 'box'],
        ['gallery', 'Gallery', 'crud.php?e=gallery', 'image'],
        ['origins', 'Oil Origins', 'crud.php?e=origins', 'drop'],
        ['credentials', 'Credentials', 'crud.php?e=credentials', 'shield'],
        ['settings', 'Site Settings', 'settings.php', 'settings'],
        ['group', 'Account'],
        ['users', 'Admin Users', 'users.php', 'key'],
        ['account', 'My Account', 'account.php', 'settings'],
    ];
    $logo = S('logo') ?: 'assets/logo.jpg';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · Admin · <?= e(S('company_name')) ?></title>
<link rel="icon" href="../<?= e($logo) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css?v=1">
</head>
<body class="adm">
<div class="shell">
  <aside class="side" id="side">
    <a class="brand" href="index.php">
      <img src="../<?= e($logo) ?>" alt="" width="42" height="42">
      <span><b><?= e(S('brand_word') ?: 'AGARWOOD IMPEX') ?></b><small>Admin Panel</small></span>
    </a>
    <nav>
<?php foreach ($nav as $n): ?>
<?php if ($n[0] === 'group'): ?>
      <div class="grp"><?= e($n[1]) ?></div>
<?php else: ?>
      <a href="<?= e($n[2]) ?>" class="<?= $active === $n[0] ? 'on' : '' ?>"><?= icon($n[3]) ?><span><?= e($n[1]) ?></span><?php if (!empty($n[4])): ?><em class="pill"><?= (int)$n[4] ?></em><?php endif; ?></a>
<?php endif; ?>
<?php endforeach; ?>
    </nav>
    <div class="side-foot">
      <a href="../" target="_blank" rel="noopener"><?= icon('external') ?><span>View website</span></a>
      <form method="post" action="logout.php"><?= csrf_field() ?><button type="submit"><?= icon('logout') ?><span>Sign out</span></button></form>
    </div>
  </aside>
  <div class="scrim" id="scrim"></div>
  <div class="main">
    <header class="top">
      <button class="burger" id="burger" aria-label="Menu"><?= icon('menu') ?></button>
      <h1><?= e($title) ?></h1>
      <div class="who"><span class="av"><?= e(strtoupper(substr($user['username'], 0, 1))) ?></span><span class="nm"><?= e($user['username']) ?></span></div>
    </header>
    <main class="content">
<?php foreach (flashes() as $f): ?>
      <div class="flash <?= e($f[0]) ?>" role="status"><?= icon($f[0] === 'error' ? 'trash' : 'check') ?><span><?= e($f[1]) ?></span></div>
<?php endforeach; ?>
<?php
}

function admin_foot(): void
{
    ?>
    </main>
    <footer class="foot">© <?= date('Y') ?> <?= e(S('company_name')) ?> · Admin panel</footer>
  </div>
</div>
<script src="assets/admin.js?v=1"></script>
</body>
</html>
<?php
}
