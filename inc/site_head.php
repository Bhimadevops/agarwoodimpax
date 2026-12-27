<?php
/** Public page header. Expects $title, $desc, $url and $h ('' on the home page, 'index.php' elsewhere). */
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($url) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e(site_url(S('hero_image'))) ?>">
<meta name="theme-color" content="#33190f">
<link rel="icon" href="<?= e(S('logo')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Eczar:wght@500;600&family=Hind:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/site.css?v=6">
<script type="application/ld+json">
<?= org_jsonld() ?>
</script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

<div class="topbar"><div class="wrap">
  <span><?= e(S('topbar_text')) ?></span>
  <div><a href="mailto:<?= e(S('email')) ?>"><?= e(S('email')) ?></a><a href="tel:<?= e(tel_href(S('phone'))) ?>"><?= e(S('phone')) ?></a></div>
</div></div>

<header class="site-head"><div class="wrap">
  <a class="brand" href="<?= $h ?: '#main' ?>">
    <img src="<?= e(S('logo')) ?>" alt="" width="50" height="50">
    <span>Agarwood Impex<small>Private Limited</small></span>
  </a>
  <button class="burger" id="burger" aria-expanded="false" aria-controls="menu">Menu</button>
  <nav class="menu" id="menu" aria-label="Main">
    <a href="<?= $h ?>#products">Products</a>
    <a href="<?= $h ?>#process">Process</a>
    <a href="<?= $h ?>#sourcing">Sourcing</a>
    <a href="<?= $h ?>#certificates">Certificates</a>
    <a href="gallery.php">Gallery</a>
    <a href="<?= $h ?>#team">Team</a>
    <a href="<?= $h ?>#contact" class="btn">Request a quote</a>
  </nav>
</div></header>

