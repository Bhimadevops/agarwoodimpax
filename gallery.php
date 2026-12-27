<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_once __DIR__ . '/inc/render.php';
require_once __DIR__ . '/inc/gallery.php';
if (!DB::installed()) {
    redirect('install/');
}
header('Content-Type: text/html; charset=utf-8');
$title = 'Gallery | ' . S('company_name');
$desc = 'Photos from our sourcing visits in Zhemgang District, Bhutan, and pictures of our agarwood, oudh oil and care range, each with a short explanation.';
$url = site_url('gallery.php');
$h = 'index.php';
include __DIR__ . '/inc/site_head.php';
?>
<main id="main">
<section class="gal-top"><div class="wrap">
  <div>
  <h1>The forest, the people, the products</h1>
  <p class="lead">Forest and river photos are from our own visits to Bhutan. Product pictures are styled to show each item, and final packs may look different. Choose any picture to see it larger.</p>
  <?= render_gallery_filters() ?>
  </div>
  <img src="assets/founder-river.jpg" alt="Founder Sankaraiah Pallam by the river at Bioka, Bhutan" width="1600" height="800">
</div></section>
<section class="gal-body"><div class="wrap">
  <?= render_gallery() ?>
</div></section>
<section class="gal-ask"><div class="wrap">
  <h2>Want photos of a specific grade or batch?</h2>
  <a class="btn amber" href="index.php#contact">Request a quote</a>
</div></section>
</main>
<dialog class="viewer" id="viewer" aria-labelledby="v-title">
  <img id="v-img" src="data:," alt="">
  <div class="viewer-text">
    <h2 id="v-title"></h2>
    <p id="v-cap"></p>
    <div class="viewer-nav">
      <button type="button" id="v-prev">Previous</button>
      <button type="button" id="v-next">Next</button>
      <button type="button" id="v-close">Close</button>
    </div>
  </div>
</dialog>
<script src="assets/gallery.js?v=1" defer></script>
<?php include __DIR__ . '/inc/site_foot.php'; ?>
