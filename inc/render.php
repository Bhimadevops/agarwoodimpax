<?php
/**
 * Public-site content loaders and HTML renderers.
 * Every loader falls back to the built-in defaults, so the website keeps
 * working even if the database is temporarily unavailable.
 */

function content(): array
{
    static $c = null;
    if ($c !== null) {
        return $c;
    }
    $d = require __DIR__ . '/defaults.php';
    $c = [
        'team' => array_map(function ($r) {
            return ['name' => $r[0], 'designation' => $r[1], 'bio' => $r[2], 'photo' => $r[3]];
        }, $d['team']),
        'products' => array_map(function ($r) {
            return ['title' => $r[0], 'description' => $r[1], 'bullets' => $r[2], 'note' => $r[3], 'image' => $r[4]];
        }, $d['products']),
        'origins' => array_map(function ($r) {
            return ['name' => $r[0], 'description' => $r[1]];
        }, $d['origins']),
        'credentials' => array_map(function ($r) {
            return ['issuer' => $r[0], 'title' => $r[1], 'grp' => $r[2], 'details' => $r[3]];
        }, $d['credentials']),
    ];
    if (DB::installed()) {
        try {
            foreach (['team', 'products', 'origins', 'credentials'] as $t) {
                $rows = DB::all("SELECT * FROM $t WHERE active = 1 ORDER BY sort_order ASC, id ASC");
                $c[$t] = $rows;
            }
        } catch (Throwable $e) {
            // keep defaults
        }
    }
    return $c;
}

function render_team(): string
{
    $out = '<div class="crew">';
    foreach (content()['team'] as $m) {
        $out .= '<article class="member"><div class="ph">';
        if (!empty($m['photo'])) {
            $out .= '<img src="' . e($m['photo']) . '" alt="" width="640" height="800" loading="lazy">';
        } else {
            $initial = mb_strtoupper(mb_substr(preg_replace('/^((Mr|Mrs|Ms|Dr|Prof)\.?\s+)+/i', '', trim($m['name'])), 0, 1, 'UTF-8'), 'UTF-8');
            $out .= '<span aria-hidden="true">' . e($initial) . '</span>';
        }
        $out .= '</div><h3>' . e($m['name']) . '</h3><p class="role">' . e($m['designation']) . '</p>';
        if (!empty($m['bio'])) {
            $out .= '<p class="bio">' . e($m['bio']) . '</p>';
        }
        $out .= '</article>';
    }
    return $out . '</div>';
}

function render_products(): string
{
    $out = '<div class="care-grid">';
    foreach (content()['products'] as $p) {
        $out .= '<article class="care-item">';
        if (!empty($p['image'])) {
            $out .= '<img src="' . e($p['image']) . '" alt="" width="1200" height="1000" loading="lazy">';
        }
        $out .= '<h3>' . e($p['title']) . '</h3>';
        if (!empty($p['description'])) {
            $out .= '<p>' . e($p['description']) . '</p>';
        }
        $bul = lines_of((string)$p['bullets']);
        if ($bul) {
            $out .= '<ul>';
            foreach ($bul as $b) {
                $out .= '<li>' . e($b) . '</li>';
            }
            $out .= '</ul>';
        }
        if (!empty($p['note'])) {
            $out .= '<p class="note">' . e($p['note']) . '</p>';
        }
        $out .= '</article>';
    }
    return $out . '</div>';
}

function render_origins(): string
{
    $o = array_values(content()['origins']);
    if (!$o) {
        return '';
    }
    $out = '<div class="origins"><div role="tablist" aria-label="Oil origin">';
    foreach ($o as $i => $r) {
        $out .= '<button type="button" role="tab" id="o-' . $i . '" aria-controls="o-desc" tabindex="' . ($i === 0 ? '0' : '-1') . '" aria-selected="' . ($i === 0 ? 'true' : 'false') . '" data-desc="' . e($r['description']) . '">' . e($r['name']) . '</button>';
    }
    return $out . '</div><div class="profile" id="o-desc" role="tabpanel" aria-labelledby="o-0">' . e($o[0]['description']) . '</div></div>';
}

/** Absolute URL for a site-relative path (link previews need one). */
function site_url(string $path): string
{
    return rtrim(S('website'), '/') . '/' . ltrim($path, '/');
}

function render_credentials(): string
{
    $out = '<div class="cred-grid">';
    foreach (content()['credentials'] as $c) {
        $out .= '<div class="cred" data-g="' . e($c['grp']) . '"><div><h3>' . e($c['title']) . '</h3><span class="t">' . e($c['issuer']) . '</span></div><dl>';
        foreach (lines_of((string)$c['details']) as $line) {
            $parts = explode('|', $line, 2);
            if (count($parts) === 2) {
                $out .= '<div><dt>' . e(trim($parts[0])) . '</dt><dd>' . e(trim($parts[1])) . '</dd></div>';
            } else {
                $out .= '<div><dd>' . e($line) . '</dd></div>';
            }
        }
        $out .= '</dl></div>';
    }
    return $out . '</div>';
}

function render_cred_filters(): string
{
    $labels = ['in' => 'India', 'bt' => 'Bhutan', 'ot' => 'International'];
    $present = [];
    foreach (content()['credentials'] as $c) {
        $present[$c['grp']] = true;
    }
    $out = '<div class="filters" role="group" aria-label="Filter credentials"><button data-f="all" aria-pressed="true">All</button>';
    foreach ($labels as $k => $l) {
        if (isset($present[$k])) {
            $out .= '<button data-f="' . e($k) . '" aria-pressed="false">' . e($l) . '</button>';
        }
    }
    return $out . '</div>';
}

function org_jsonld(): string
{
    $addr = S('address');
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => S('company_name'),
        'url' => S('website'),
        'logo' => site_url(S('logo')),
        'email' => S('email'),
        'telephone' => tel_href(S('phone')),
        'foundingDate' => '2023-04-12',
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => $addr, 'addressCountry' => 'IN'],
    ];
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
}
