<?php
require_once __DIR__ . '/../inc/bootstrap.php';
$user = require_login();

$schema = settings_schema();
$current = site_settings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $errors = [];
    foreach ($schema as $group => $fields) {
        foreach ($fields as $f) {
            [$k, $label, $type] = $f;
            if ($type === 'image') {
                [$path, $err] = process_image($_FILES[$k] ?? ['error' => UPLOAD_ERR_NO_FILE], 'site', $k === 'hero_image' ? 2200 : 600, $k === 'logo');
                if ($err) {
                    $errors[] = $label . ': ' . $err;
                } elseif ($path) {
                    delete_upload($current[$k] ?? '');
                    save_setting($k, $path);
                } elseif (post('reset_' . $k) === '1') {
                    delete_upload($current[$k] ?? '');
                    $defaults = (require __DIR__ . '/../inc/defaults.php')['settings'];
                    save_setting($k, $defaults[$k]);
                }
                continue;
            }
            $v = post($k);
            if ($type === 'email' && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                $errors[] = $label . ' is not a valid email address.';
                continue;
            }
            // multi-line fields keep their line breaks
            if ($type === 'textarea') {
                $v = trim(str_replace("\r\n", "\n", (string)($_POST[$k] ?? '')));
            }
            save_setting($k, $v);
        }
    }
    if ($errors) {
        flash('error', implode(' ', $errors));
    } else {
        flash('ok', 'Settings saved. The website has been updated.');
    }
    redirect('settings.php');
}

admin_head('Site Settings', 'settings', $user);
?>
<form method="post" enctype="multipart/form-data" class="settings">
  <?= csrf_field() ?>
<?php foreach ($schema as $group => $fields): ?>
  <section class="card form-card">
    <header class="card-h"><h3><?= e($group) ?></h3></header>
    <div class="stack">
<?php foreach ($fields as $f): [$k, $label, $type, $help] = $f; $v = $current[$k] ?? ''; ?>
<?php if ($type === 'image'): ?>
      <div class="field">
        <label><?= e($label) ?></label>
        <div class="img-up">
          <div class="img-prev <?= $k === 'hero_image' ? 'wide' : '' ?>" data-preview><?php if ($v): ?><img src="../<?= e($v) ?>" alt=""><?php endif; ?></div>
          <div>
            <input type="file" name="<?= e($k) ?>" accept="image/jpeg,image/png,image/webp" data-file>
<?php if (strpos($v, 'uploads/') === 0): ?>
            <label class="check"><input type="checkbox" name="reset_<?= e($k) ?>" value="1"> Go back to the original image</label>
<?php endif; ?>
            <p class="hint"><?= e($help) ?></p>
          </div>
        </div>
      </div>
<?php elseif ($type === 'textarea'): ?>
      <div class="field">
        <label for="s_<?= e($k) ?>"><?= e($label) ?></label>
        <textarea id="s_<?= e($k) ?>" name="<?= e($k) ?>" rows="3"><?= e($v) ?></textarea>
        <?php if ($help): ?><p class="hint"><?= e($help) ?></p><?php endif; ?>
      </div>
<?php else: ?>
      <div class="field">
        <label for="s_<?= e($k) ?>"><?= e($label) ?></label>
        <input id="s_<?= e($k) ?>" name="<?= e($k) ?>" type="<?= $type === 'email' ? 'email' : 'text' ?>" value="<?= e($v) ?>">
        <?php if ($help): ?><p class="hint"><?= e($help) ?></p><?php endif; ?>
      </div>
<?php endif; ?>
<?php endforeach; ?>
    </div>
  </section>
<?php endforeach; ?>
  <div class="savebar"><button class="btn gold" type="submit"><?= icon('check') ?> Save all settings</button></div>
</form>
<?php admin_foot(); ?>
