<?php
/**
 * Site settings: schema used by the admin form + S() accessor used by the public site.
 */

function settings_schema(): array
{
    return [
        'Company' => [
            ['company_name', 'Company name', 'text', 'Shown in the page title, footer and search-engine data.'],
            ['brand_word', 'Large footer wordmark', 'text', 'Large amber lettering at the top of the footer, e.g. AGARWOOD IMPEX.'],
            ['tagline', 'Tagline', 'textarea', 'Footer tagline. Press Enter for a second line.'],
            ['topbar_text', 'Top bar message', 'text', 'Small text in the brown strip above the menu (hidden on phones).'],
            ['footer_about', 'Footer description', 'textarea', 'Short paragraph under the logo in the footer.'],
        ],
        'Contact' => [
            ['email', 'Public email address', 'email', 'Shown on the website.'],
            ['notify_email', 'Send enquiries to', 'email', 'Every new enquiry is emailed here as well as saved in the admin inbox.'],
            ['phone', 'Phone / WhatsApp', 'text', 'e.g. +91 78938 81688'],
            ['address', 'Registered office address', 'textarea', 'Shown in About, Contact and Footer.'],
            ['website', 'Website address', 'text', 'e.g. https://agarwoodimpex.in'],
        ],
        'Registrations' => [
            ['cin', 'CIN', 'text', 'Corporate Identification Number.'],
            ['gstin', 'GSTIN', 'text', ''],
            ['iec', 'IEC', 'text', 'Importer-Exporter Code.'],
        ],
        'Search engines (SEO)' => [
            ['meta_title', 'Page title', 'text', 'Ideal length: under 65 characters.'],
            ['meta_description', 'Page description', 'textarea', 'Ideal length: 140–160 characters. This is what Google shows under your link.'],
        ],
        'Images' => [
            ['logo', 'Logo', 'image', 'Square logo, at least 200 × 200 px. PNG with transparent background works best.'],
            ['hero_image', 'Home page hero image', 'image', 'Shown in the round heart of the cut trunk. Use an image at least 900 px tall with the subject in the middle.'],
        ],
    ];
}

/** Defaults merged with database values. Cached per request. */
function site_settings(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $defaults = (require __DIR__ . '/defaults.php')['settings'];
    $cache = $defaults;
    try {
        if (DB::installed()) {
            foreach (DB::all('SELECT k, v FROM settings') as $r) {
                if ($r['v'] !== null && $r['v'] !== '') {
                    $cache[$r['k']] = $r['v'];
                }
            }
        }
    } catch (Throwable $e) {
        // database unavailable: fall back to defaults so the site never breaks
    }
    return $cache;
}

function S(string $key): string
{
    $s = site_settings();
    return (string)($s[$key] ?? '');
}

function save_setting(string $key, string $value): void
{
    $exists = DB::val('SELECT COUNT(*) FROM settings WHERE k = ?', [$key]);
    if ($exists) {
        DB::run('UPDATE settings SET v = ? WHERE k = ?', [$value, $key]);
    } else {
        DB::run('INSERT INTO settings (k, v) VALUES (?, ?)', [$key, $value]);
    }
}
