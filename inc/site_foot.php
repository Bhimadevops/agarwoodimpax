<?php
/** Public page footer. Expects $h, see site_head.php. */
?>
<footer><div class="wrap">
  <div class="foot">
    <div>
      <img class="foot-logo" src="assets/logo.png" alt="" width="400" height="400" loading="lazy">
      <div class="word"><?= e(S('brand_word')) ?></div>
      <p><?= nl2br(e(S('tagline'))) ?></p>
      <p><?= e(S('footer_about')) ?></p>
    </div>
    <nav aria-label="Footer"><h3>Explore</h3><ul>
      <li><a href="<?= $h ?>#products">Products</a></li><li><a href="<?= $h ?>#agarbathi">Agarbathis</a></li><li><a href="<?= $h ?>#care">Care range</a></li><li><a href="<?= $h ?>#process">Process</a></li><li><a href="<?= $h ?>#sourcing">Sourcing</a></li><li><a href="<?= $h ?>#certificates">Certificates</a></li><li><a href="<?= $h ?>#team">Team</a></li><li><a href="gallery.php">Gallery</a></li>
    </ul></nav>
    <div><h3>Registered office</h3>
      <p><?= nl2br(e(S('address'))) ?></p>
      <p><a href="mailto:<?= e(S('email')) ?>"><?= e(S('email')) ?></a><br><a href="tel:<?= e(tel_href(S('phone'))) ?>"><?= e(S('phone')) ?></a></p>
    </div>
  </div>
  <div class="legal"><span>&copy; <?= date('Y') ?> <?= e(S('company_name')) ?></span><span>CIN <?= e(S('cin')) ?></span><span>GSTIN <?= e(S('gstin')) ?></span><span>IEC <?= e(S('iec')) ?></span><button type="button" id="still" aria-pressed="false">Pause animations</button></div>
</div></footer>

<script src="assets/site.js?v=4"></script>
<script src="assets/motion.js?v=4"></script>
</body>
</html>
