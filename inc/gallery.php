<?php
/**
 * Photo gallery: loader, renderers, and table creation for sites
 * installed before the gallery existed.
 */

/** Create and fill the gallery table if it is missing. Called from the admin panel only. */
function ensure_gallery(): void
{
    $pdo = DB::pdo();
    try {
        $pdo->query('SELECT COUNT(*) FROM gallery');
        return;
    } catch (PDOException $e) {
        // table does not exist yet
    }
    require_once __DIR__ . '/schema.php';
    create_schema($pdo, DB::$driver);
    seed_gallery($pdo);
}

/** Visible photos. Falls back to the built-in list when the table is not there yet. */
function gallery_items(): array
{
    static $items = null;
    if ($items !== null) {
        return $items;
    }
    try {
        $items = DB::all('SELECT title, caption, category, image FROM gallery WHERE active = 1 ORDER BY sort_order ASC, id ASC');
    } catch (Throwable $e) {
        $d = require __DIR__ . '/defaults.php';
        $items = array_map(function ($r) {
            return ['title' => $r[0], 'caption' => $r[1], 'category' => $r[2], 'image' => $r[3]];
        }, $d['gallery']);
    }
    $items = array_values(array_filter($items, function ($r) {
        return !empty($r['image']);
    }));
    return $items;
}

function render_gallery_filters(): string
{
    $cats = array_unique(array_column(gallery_items(), 'category'));
    if (count($cats) < 2) {
        return '';
    }
    $out = '<div class="filters" role="group" aria-label="Filter photos"><button type="button" data-cat="all" aria-pressed="true">All photos</button>';
    foreach ($cats as $c) {
        $out .= '<button type="button" data-cat="' . e($c) . '" aria-pressed="false">' . e($c) . '</button>';
    }
    return $out . '</div>';
}

function render_gallery(): string
{
    $items = gallery_items();
    if (!$items) {
        return '<p class="lead">New photos are on their way.</p>';
    }
    $out = '<div class="gal">';
    foreach ($items as $i => $g) {
        $size = is_file(ROOT . '/' . $g['image']) ? @getimagesize(ROOT . '/' . $g['image']) : false;
        $dim = $size ? ' width="' . (int)$size[0] . '" height="' . (int)$size[1] . '"' : '';
        $out .= '<figure class="shot" data-cat="' . e($g['category']) . '">'
            . '<button type="button" aria-label="' . e('View larger: ' . $g['title']) . '"><img src="' . e($g['image']) . '" alt=""' . $dim . ($i > 2 ? ' loading="lazy"' : '') . '></button>'
            . '<figcaption><h2>' . e($g['title']) . '</h2><p>' . e($g['caption']) . '</p></figcaption></figure>';
    }
    return $out . '</div>';
}
