<?php
require_once __DIR__ . '/../inc/bootstrap.php';
$user = require_login();

const STATUSES = ['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'];

/* ---------- actions ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int)post('id');
    $act = post('act');
    if ($act === 'status' && isset(STATUSES[post('status')])) {
        DB::update('enquiries', ['status' => post('status')], 'id = ?', [$id]);
        flash('ok', 'Status updated.');
        redirect('enquiries.php?id=' . $id);
    }
    if ($act === 'delete') {
        DB::run('DELETE FROM enquiries WHERE id = ?', [$id]);
        flash('ok', 'Enquiry deleted.');
        redirect('enquiries.php');
    }
    if ($act === 'bulk') {
        $ids = array_filter(array_map('intval', (array)($_POST['ids'] ?? [])));
        $do = post('bulk');
        if ($ids) {
            $in = implode(',', array_fill(0, count($ids), '?'));
            if ($do === 'delete') {
                DB::run("DELETE FROM enquiries WHERE id IN ($in)", array_values($ids));
                flash('ok', count($ids) . ' enquiries deleted.');
            } elseif (isset(STATUSES[$do])) {
                DB::run("UPDATE enquiries SET status = ? WHERE id IN ($in)", array_merge([$do], array_values($ids)));
                flash('ok', count($ids) . ' enquiries marked as ' . strtolower(STATUSES[$do]) . '.');
            }
        }
        redirect('enquiries.php' . (get('status') ? '?status=' . urlencode(get('status')) : ''));
    }
}

/* ---------- filters ---------- */
$status = get('status');
$q = get('q');
$where = [];
$params = [];
if (isset(STATUSES[$status])) {
    $where[] = 'status = ?';
    $params[] = $status;
}
if ($q !== '') {
    $where[] = '(name LIKE ? OR email LIKE ? OR company LIKE ? OR country LIKE ? OR message LIKE ?)';
    for ($i = 0; $i < 5; $i++) {
        $params[] = '%' . $q . '%';
    }
}
$W = $where ? ' WHERE ' . implode(' AND ', $where) : '';

/* ---------- CSV export ---------- */
if (get('export') === '1') {
    $rows = DB::all('SELECT id, created_at, name, email, company, country, interest, message, status, ip FROM enquiries' . $W . ' ORDER BY id DESC', $params);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', 'Received', 'Name', 'Email', 'Company', 'Country', 'Interested in', 'Message', 'Status', 'IP']);
    foreach ($rows as $r) {
        // guard against spreadsheet formula injection
        foreach ($r as $k => $v) {
            if (is_string($v) && $v !== '' && strpbrk($v[0], "=+-@\t\r") !== false) {
                $r[$k] = "'" . $v;
            }
        }
        fputcsv($out, array_values($r));
    }
    fclose($out);
    exit;
}

/* ---------- single enquiry ---------- */
$id = (int)get('id');
if ($id) {
    $row = DB::one('SELECT * FROM enquiries WHERE id = ?', [$id]);
    if (!$row) {
        flash('error', 'That enquiry no longer exists.');
        redirect('enquiries.php');
    }
    if ($row['status'] === 'new') {
        DB::update('enquiries', ['status' => 'read'], 'id = ?', [$id]);
        $row['status'] = 'read';
    }
    $prev = DB::val('SELECT id FROM enquiries WHERE id < ? ORDER BY id DESC LIMIT 1', [$id]);
    $next = DB::val('SELECT id FROM enquiries WHERE id > ? ORDER BY id ASC LIMIT 1', [$id]);
    $subject = rawurlencode('Re: Your enquiry to ' . S('company_name'));
    admin_head('Enquiry #' . $id, 'enquiries', $user);
    ?>
<p class="crumb"><a href="enquiries.php">← All enquiries</a></p>
<div class="two wide">
  <section class="card">
    <header class="card-h"><h3><?= e($row['name']) ?></h3><span class="badge s-<?= e($row['status']) ?>"><?= e(STATUSES[$row['status']] ?? $row['status']) ?></span></header>
    <dl class="kv">
      <div><dt>Email</dt><dd><a href="mailto:<?= e($row['email']) ?>"><?= e($row['email']) ?></a></dd></div>
      <div><dt>Company</dt><dd><?= e($row['company'] ?: '—') ?></dd></div>
      <div><dt>Country</dt><dd><?= e($row['country'] ?: '—') ?></dd></div>
      <div><dt>Interested in</dt><dd><?= e($row['interest'] ?: '—') ?></dd></div>
      <div><dt>Received</dt><dd><?= e(date('j F Y, H:i', strtotime($row['created_at']))) ?></dd></div>
    </dl>
    <h4 class="sub">Requirements</h4>
    <div class="msg-box"><?= nl2br(e($row['message'])) ?></div>
    <div class="actions">
      <a class="btn gold" href="mailto:<?= e($row['email']) ?>?subject=<?= $subject ?>"><?= icon('mail') ?> Reply by email</a>
      <?php if ($prev): ?><a class="btn ghost" href="?id=<?= (int)$prev ?>">← Older</a><?php endif; ?>
      <?php if ($next): ?><a class="btn ghost" href="?id=<?= (int)$next ?>">Newer →</a><?php endif; ?>
    </div>
  </section>
  <section class="card">
    <header class="card-h"><h3>Manage</h3></header>
    <form method="post" class="stack">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="act" value="status">
      <label for="st">Status</label>
      <select id="st" name="status">
<?php foreach (STATUSES as $k => $v): ?>
        <option value="<?= e($k) ?>" <?= $row['status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option>
<?php endforeach; ?>
      </select>
      <button class="btn dark" type="submit">Save status</button>
    </form>
    <hr>
    <form method="post" data-confirm="Delete this enquiry permanently?">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="act" value="delete">
      <button class="btn danger" type="submit"><?= icon('trash') ?> Delete enquiry</button>
    </form>
    <p class="hint">Visitor IP: <?= e($row['ip']) ?></p>
  </section>
</div>
<?php
    admin_foot();
    exit;
}

/* ---------- list ---------- */
$perPage = 20;
$page = max(1, (int)get('p', '1'));
$total = (int)DB::val('SELECT COUNT(*) FROM enquiries' . $W, $params);
$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;
$rows = DB::all('SELECT id, name, email, company, country, interest, status, created_at FROM enquiries' . $W . ' ORDER BY id DESC LIMIT ' . $perPage . ' OFFSET ' . $offset, $params);
$counts = [];
foreach (DB::all('SELECT status, COUNT(*) AS n FROM enquiries GROUP BY status') as $r) {
    $counts[$r['status']] = (int)$r['n'];
}
$all = array_sum($counts);
$qs = function (array $extra = []) use ($status, $q) {
    $a = array_filter(['status' => $status, 'q' => $q], function ($v) { return $v !== ''; });
    return http_build_query(array_merge($a, $extra));
};

admin_head('Enquiries', 'enquiries', $user);
?>
<div class="toolbar">
  <nav class="tabs">
    <a href="enquiries.php" class="<?= $status === '' ? 'on' : '' ?>">All <em><?= $all ?></em></a>
<?php foreach (STATUSES as $k => $v): ?>
    <a href="enquiries.php?status=<?= e($k) ?>" class="<?= $status === $k ? 'on' : '' ?>"><?= e($v) ?> <em><?= (int)($counts[$k] ?? 0) ?></em></a>
<?php endforeach; ?>
  </nav>
  <form class="search" method="get">
    <?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
    <?= icon('search') ?><input name="q" value="<?= e($q) ?>" placeholder="Search name, email, company…">
  </form>
  <a class="btn ghost" href="enquiries.php?<?= e($qs(['export' => 1])) ?>"><?= icon('download') ?> Export CSV</a>
</div>

<section class="card flush">
<?php if (!$rows): ?>
  <p class="empty">No enquiries found<?= $q || $status ? ' for this filter' : ' yet. Messages from the website contact form will appear here' ?>.</p>
<?php else: ?>
  <form method="post" id="bulk">
    <?= csrf_field() ?><input type="hidden" name="act" value="bulk">
    <div class="table-wrap">
      <table class="tbl-a">
        <thead><tr>
          <th class="chk"><input type="checkbox" data-check-all aria-label="Select all"></th>
          <th>Name</th><th>Company</th><th>Country</th><th>Interested in</th><th>Received</th><th>Status</th>
        </tr></thead>
        <tbody>
<?php foreach ($rows as $r): ?>
          <tr class="<?= $r['status'] === 'new' ? 'unread' : '' ?>">
            <td class="chk"><input type="checkbox" name="ids[]" value="<?= (int)$r['id'] ?>"></td>
            <td><a class="rowlink" href="?id=<?= (int)$r['id'] ?>"><b><?= e($r['name']) ?></b><small><?= e($r['email']) ?></small></a></td>
            <td><?= e($r['company']) ?></td>
            <td><?= e($r['country']) ?></td>
            <td><?= e($r['interest']) ?></td>
            <td><?= e(date('j M Y, H:i', strtotime($r['created_at']))) ?></td>
            <td><span class="badge s-<?= e($r['status']) ?>"><?= e(STATUSES[$r['status']] ?? $r['status']) ?></span></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="bulkbar">
      <select name="bulk" aria-label="Bulk action">
        <option value="">With selected…</option>
        <option value="read">Mark as read</option>
        <option value="replied">Mark as replied</option>
        <option value="archived">Archive</option>
        <option value="delete">Delete</option>
      </select>
      <button class="btn dark" type="submit" data-bulk>Apply</button>
      <span class="pageinfo"><?= $total ?> total</span>
    </div>
  </form>
<?php if ($pages > 1): ?>
  <nav class="pager">
<?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?<?= e($qs(['p' => $i])) ?>" class="<?= $i === $page ? 'on' : '' ?>"><?= $i ?></a>
<?php endfor; ?>
  </nav>
<?php endif; ?>
<?php endif; ?>
</section>
<?php admin_foot(); ?>
