<?php
require_once __DIR__ . '/../inc/bootstrap.php';
$user = require_login();

$entities = require __DIR__ . '/../inc/entities.php';
$key = get('e');
if (!isset($entities[$key])) {
    redirect('index.php');
}
if ($key === 'gallery') {
    require_once __DIR__ . '/../inc/gallery.php';
    ensure_gallery();
}
$E = $entities[$key];
$T = $E['table'];
$action = get('a', 'list');
$id = (int)get('id');
$base = 'crud.php?e=' . urlencode($key);

/** Re-number sort_order 10,20,30… in current order. */
function renumber(string $table, string $order): array
{
    $rows = DB::all("SELECT id FROM $table ORDER BY $order");
    $i = 0;
    foreach ($rows as $r) {
        DB::run("UPDATE $table SET sort_order = ? WHERE id = ?", [(++$i) * 10, (int)$r['id']]);
    }
    return array_map(function ($r) { return (int)$r['id']; }, $rows);
}

/* ---------- POST handlers ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $act = post('act');
    $pid = (int)post('id');

    if ($act === 'delete') {
        $row = DB::one("SELECT * FROM $T WHERE id = ?", [$pid]);
        if ($row) {
            foreach ($E['fields'] as $f) {
                if ($f[2] === 'image') {
                    delete_upload($row[$f[0]] ?? null);
                }
            }
            DB::run("DELETE FROM $T WHERE id = ?", [$pid]);
            flash('ok', ucfirst($E['singular']) . ' deleted.');
        }
        redirect($base);
    }

    if ($act === 'toggle') {
        DB::run("UPDATE $T SET active = CASE WHEN active = 1 THEN 0 ELSE 1 END WHERE id = ?", [$pid]);
        redirect($base);
    }

    if ($act === 'move') {
        $ids = renumber($T, $E['order']);
        $pos = array_search($pid, $ids, true);
        $dir = post('dir') === 'up' ? -1 : 1;
        if ($pos !== false && isset($ids[$pos + $dir])) {
            $a = $ids[$pos];
            $b = $ids[$pos + $dir];
            $sa = (int)DB::val("SELECT sort_order FROM $T WHERE id = ?", [$a]);
            $sb = (int)DB::val("SELECT sort_order FROM $T WHERE id = ?", [$b]);
            DB::run("UPDATE $T SET sort_order = ? WHERE id = ?", [$sb, $a]);
            DB::run("UPDATE $T SET sort_order = ? WHERE id = ?", [$sa, $b]);
        }
        redirect($base);
    }

    if ($act === 'save') {
        $existing = $pid ? DB::one("SELECT * FROM $T WHERE id = ?", [$pid]) : null;
        if ($pid && !$existing) {
            flash('error', 'That record no longer exists.');
            redirect($base);
        }
        $data = [];
        $errors = [];
        $newUploads = [];
        foreach ($E['fields'] as $f) {
            [$col, $label, $type, $o] = $f;
            if ($type === 'bool') {
                $data[$col] = isset($_POST[$col]) ? 1 : 0;
            } elseif ($type === 'image') {
                [$path, $err] = process_image($_FILES[$col] ?? ['error' => UPLOAD_ERR_NO_FILE], $o['dir'] ?? 'misc', $o['width'] ?? 1400);
                if ($err) {
                    $errors[] = $label . ': ' . $err;
                } elseif ($path) {
                    $data[$col] = $path;
                    $newUploads[] = $path;
                } elseif ($existing && post('remove_' . $col) === '1') {
                    $data[$col] = '';
                }
            } elseif ($type === 'select') {
                $v = post($col);
                $data[$col] = isset($o['choices'][$v]) ? $v : array_key_first($o['choices']);
            } else {
                $v = post($col);
                if (!empty($o['required']) && $v === '') {
                    $errors[] = $label . ' is required.';
                }
                $data[$col] = $v;
            }
        }
        if ($errors) {
            foreach ($newUploads as $p) {
                delete_upload($p);
            }
            $_SESSION['old'] = $_POST;
            flash('error', implode(' ', $errors));
            redirect($base . '&a=' . ($pid ? 'edit&id=' . $pid : 'new'));
        }
        if ($existing) {
            foreach ($E['fields'] as $f) {
                if ($f[2] === 'image' && array_key_exists($f[0], $data) && ($existing[$f[0]] ?? '') !== $data[$f[0]]) {
                    delete_upload($existing[$f[0]] ?? null);
                }
            }
            DB::update($T, $data, 'id = ?', [$pid]);
            flash('ok', ucfirst($E['singular']) . ' updated.');
        } else {
            $max = (int)DB::val("SELECT COALESCE(MAX(sort_order), 0) FROM $T");
            $data['sort_order'] = $max + 10;
            $data['created_at'] = now();
            DB::insert($T, $data);
            flash('ok', ucfirst($E['singular']) . ' added.');
        }
        redirect($base);
    }
    redirect($base);
}

/* ---------- form ---------- */
if ($action === 'new' || $action === 'edit') {
    $row = null;
    if ($action === 'edit') {
        $row = DB::one("SELECT * FROM $T WHERE id = ?", [$id]);
        if (!$row) {
            flash('error', 'That record no longer exists.');
            redirect($base);
        }
    }
    $old = $_SESSION['old'] ?? null;
    unset($_SESSION['old']);
    $val = function (string $col, $default = '') use ($row, $old) {
        if ($old !== null && array_key_exists($col, $old)) {
            return $old[$col];
        }
        return $row[$col] ?? $default;
    };

    admin_head(($row ? 'Edit ' : 'Add ') . $E['singular'], $key, $user);
    ?>
<p class="crumb"><a href="<?= e($base) ?>">← <?= e($E['title']) ?></a></p>
<section class="card form-card">
  <form method="post" enctype="multipart/form-data" class="stack">
    <?= csrf_field() ?>
    <input type="hidden" name="act" value="save">
    <input type="hidden" name="id" value="<?= (int)($row['id'] ?? 0) ?>">
<?php foreach ($E['fields'] as $f): [$col, $label, $type, $o] = $f; ?>
<?php if ($type === 'bool'): ?>
    <label class="switch"><input type="checkbox" name="<?= e($col) ?>" value="1" <?= ($old !== null ? isset($old[$col]) : (!$row || !empty($row[$col]))) ? 'checked' : '' ?>><i></i><span><?= e($label) ?></span></label>
<?php elseif ($type === 'image'): $cur = $row[$col] ?? ''; ?>
    <div class="field">
      <label><?= e($label) ?></label>
      <div class="img-up">
        <div class="img-prev" data-preview><?php if ($cur): ?><img src="../<?= e($cur) ?>" alt=""><?php else: ?><span><?= icon('image') ?></span><?php endif; ?></div>
        <div>
          <input type="file" name="<?= e($col) ?>" accept="image/jpeg,image/png,image/webp" data-file>
<?php if ($cur && $row): ?>
          <label class="check"><input type="checkbox" name="remove_<?= e($col) ?>" value="1"> Remove current image</label>
<?php endif; ?>
          <?php if (!empty($o['help'])): ?><p class="hint"><?= e($o['help']) ?></p><?php endif; ?>
        </div>
      </div>
    </div>
<?php elseif ($type === 'select'): ?>
    <div class="field">
      <label for="f_<?= e($col) ?>"><?= e($label) ?></label>
      <select id="f_<?= e($col) ?>" name="<?= e($col) ?>">
<?php foreach ($o['choices'] as $k => $v): ?>
        <option value="<?= e($k) ?>" <?= (string)$val($col, 'in') === (string)$k ? 'selected' : '' ?>><?= e($v) ?></option>
<?php endforeach; ?>
      </select>
      <?php if (!empty($o['help'])): ?><p class="hint"><?= e($o['help']) ?></p><?php endif; ?>
    </div>
<?php elseif ($type === 'textarea'): ?>
    <div class="field">
      <label for="f_<?= e($col) ?>"><?= e($label) ?></label>
      <textarea id="f_<?= e($col) ?>" name="<?= e($col) ?>" rows="<?= (int)($o['rows'] ?? 4) ?>" placeholder="<?= e($o['placeholder'] ?? '') ?>"><?= e($val($col)) ?></textarea>
      <?php if (!empty($o['help'])): ?><p class="hint"><?= e($o['help']) ?></p><?php endif; ?>
    </div>
<?php else: ?>
    <div class="field">
      <label for="f_<?= e($col) ?>"><?= e($label) ?><?= !empty($o['required']) ? ' <i class="req">*</i>' : '' ?></label>
      <input id="f_<?= e($col) ?>" name="<?= e($col) ?>" value="<?= e($val($col)) ?>" placeholder="<?= e($o['placeholder'] ?? '') ?>" <?= !empty($o['required']) ? 'required' : '' ?>>
      <?php if (!empty($o['help'])): ?><p class="hint"><?= e($o['help']) ?></p><?php endif; ?>
    </div>
<?php endif; ?>
<?php endforeach; ?>
    <div class="actions">
      <button class="btn gold" type="submit"><?= icon('check') ?> <?= $row ? 'Save changes' : 'Add ' . e($E['singular']) ?></button>
      <a class="btn ghost" href="<?= e($base) ?>">Cancel</a>
    </div>
  </form>
</section>
<?php
    admin_foot();
    exit;
}

/* ---------- list ---------- */
$rows = DB::all("SELECT * FROM $T ORDER BY " . $E['order']);
$groups = ['in' => 'India', 'bt' => 'Bhutan', 'ot' => 'International'];
admin_head($E['title'], $key, $user);
?>
<div class="toolbar">
  <p class="intro"><?= e($E['intro']) ?></p>
  <a class="btn gold" href="<?= e($base) ?>&amp;a=new"><?= icon('plus') ?> Add <?= e($E['singular']) ?></a>
</div>
<section class="card flush">
<?php if (!$rows): ?>
  <p class="empty">Nothing here yet. Click “Add <?= e($E['singular']) ?>” to create the first one.</p>
<?php else: ?>
  <div class="table-wrap">
    <table class="tbl-a items">
      <thead><tr><th class="ord">Order</th>
<?php foreach ($E['list'] as $c): ?><th class="<?= $c[2] === 'thumb' ? 'thumb' : '' ?>"><?= e($c[1]) ?></th><?php endforeach; ?>
        <th class="act">Actions</th></tr></thead>
      <tbody>
<?php foreach ($rows as $i => $r): ?>
        <tr class="<?= empty($r['active']) ? 'off' : '' ?>">
          <td class="ord">
            <form method="post" class="mv"><?= csrf_field() ?><input type="hidden" name="act" value="move"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button name="dir" value="up" title="Move up" <?= $i === 0 ? 'disabled' : '' ?>><?= icon('up') ?></button>
              <button name="dir" value="down" title="Move down" <?= $i === count($rows) - 1 ? 'disabled' : '' ?>><?= icon('down') ?></button>
            </form>
          </td>
<?php foreach ($E['list'] as $c): [$col, , $kind] = $c; ?>
<?php if ($kind === 'thumb'): ?>
          <td class="thumb"><?php if (!empty($r[$col])): ?><img src="../<?= e($r[$col]) ?>" alt=""><?php else: ?><span class="noimg"><?= icon('image') ?></span><?php endif; ?></td>
<?php elseif ($kind === 'bool'): ?>
          <td>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button class="chip <?= !empty($r[$col]) ? 'on' : 'off' ?>" type="submit" title="Click to toggle"><?= !empty($r[$col]) ? 'Visible' : 'Hidden' ?></button>
            </form>
          </td>
<?php elseif ($kind === 'group'): ?>
          <td><span class="badge g-<?= e($r[$col]) ?>"><?= e($groups[$r[$col]] ?? $r[$col]) ?></span></td>
<?php elseif ($kind === 'title'): ?>
          <td><a class="rowlink" href="<?= e($base) ?>&amp;a=edit&amp;id=<?= (int)$r['id'] ?>"><b><?= e($r[$col]) ?></b></a></td>
<?php else: ?>
          <td><?= e(limit_text((string)$r[$col], 70)) ?></td>
<?php endif; ?>
<?php endforeach; ?>
          <td class="act">
            <a class="icon-btn" href="<?= e($base) ?>&amp;a=edit&amp;id=<?= (int)$r['id'] ?>" title="Edit"><?= icon('edit') ?></a>
            <form method="post" data-confirm="Delete this <?= e($E['singular']) ?>? This cannot be undone."><?= csrf_field() ?><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button class="icon-btn danger" type="submit" title="Delete"><?= icon('trash') ?></button>
            </form>
          </td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
</section>
<?php admin_foot(); ?>
