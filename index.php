<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_once __DIR__ . '/inc/render.php';
if (!DB::installed()) {
    redirect('install/');
}
header('Content-Type: text/html; charset=utf-8');
$title = S('meta_title');
$desc = S('meta_description');
$url = S('website');
$h = '';
include __DIR__ . '/inc/site_head.php';
?>
<main id="main">

<section class="hero"><div class="wrap">
  <div class="hero-copy">
    <h1>Agarwood, traced back to the tree</h1>
    <p class="lead">Chips, bakhoor and pure oudh oil for perfumers, brands and wholesale buyers. Sourced under CITES permits in Bhutan, exported from Secunderabad, India.</p>
    <div class="actions">
      <a class="btn" href="#contact">Request a quote</a>
      <a class="textlink" href="#products">See the products</a>
    </div>
  </div>
  <div class="trunk">
    <img class="rings" src="assets/trunk.webp" alt="" width="900" height="900">
    <img class="heart" src="<?= e(S('hero_image')) ?>?v=2" alt="Bottle of pure oudh oil among agarwood, set in the resin heart of a cut trunk" width="1200" height="1200" fetchpriority="high">
    <canvas class="smoke" data-smoke=".5,.5,.4,.85,2" aria-hidden="true"></canvas>
  </div>
</div></section>

<section class="tree" id="about">
  <img class="tree-photo" src="assets/forest-panbang.jpg" alt="Forest of tall trees at Panbang, Zhemgang District, Bhutan" width="1600" height="620" loading="lazy">
  <div class="wrap tree-copy">
    <h2>It starts with a wound</h2>
    <div>
      <p>Agarwood does not start out precious. When an Aquilaria tree is wounded it defends itself, slowly filling its pale wood with dark resin over years. That resin is oudh: warm, smoky, balsamic. People have burned it in temples and worn it as attar for more than 3,000 years.</p>
      <p>Agarwood Impex was founded in 2023 to source and supply it ethically. We join forestry experience with modern quality standards, so every chip and drop keeps its natural character.</p>
    </div>
  </div>
</section>

<section class="film" aria-label="Brand film"><div class="wrap">
  <div class="film-frame">
    <video id="film" muted loop playsinline preload="none" poster="assets/film-poster.jpg" width="1280" height="720" aria-label="Short film without sound: forest, resin, extraction, and our oil, chips, bakhoor and care range">
      <source src="assets/brand-film.mp4" type="video/mp4">
    </video>
    <button type="button" id="film-btn">Play film</button>
  </div>
</div></section>

<section class="section" id="products"><div class="wrap">
  <h2>What we supply</h2>
  <p class="lead">Raw wood, bakhoor and agarbathis, pure oil and a finished care range. Buy in bulk, or under your own label.</p>

  <article class="oil">
    <div class="alive oil-top"><img src="assets/oil-sizes.jpg" alt="Pure oudh oil in 3 ml, 6 ml and 12 ml bottles with the Agarwood Impex label, on agarwood" width="1280" height="720" loading="lazy"></div>
    <div class="oil-copy"><div>
      <h3>Pure oudh oil</h3>
      <p>Our supercritical CO&#8322; extract, bottled as pure attar with no carrier, filler or alcohol. Put one drop on a pulse point and it changes over 8 to 12 hours.</p>
      <dl class="sizes">
        <div><dt>3 ml</dt><dd>Discovery</dd></div>
        <div><dt>6 ml</dt><dd>Signature</dd></div>
        <div><dt>12 ml</dt><dd>Collector</dd></div>
        <div><dt>Bulk</dt><dd>For trade and own label</dd></div>
      </dl>
      </div><div>
      <p class="pick">Choose an origin to see how it smells.</p>
      <?= render_origins() ?>
    </div></div>
  </article>

  <div class="raw">
    <article class="raw-main">
      <img src="assets/chips.jpg" alt="Glass jar of agarwood chips with the Agarwood Impex label, beside a bowl of chips" width="1280" height="720" loading="lazy">
      <h3>White agarwood chips</h3>
      <p>Hand-selected light wood with dark resin veins. Burn them in a mabkhara for sweet, woody smoke without the harshness of lower grades. Available in several grades.</p>
    </article>
    <article>
      <div class="alive" data-smoke=".352,.2"><img src="assets/bakhoor.jpg" alt="Bakhoor smoking in a brass mabkhara" width="1280" height="720" loading="lazy"></div>
      <h3>Bakhoor</h3>
      <p>White agarwood chips soaked in fragrant oils such as amber, musk, rose and sandalwood. Traditionally burned to welcome guests.</p>
    </article>
    <article>
      <img src="assets/attars.jpg" alt="Four glass bottles of natural oils, from pale straw to deep amber" width="1280" height="720" loading="lazy">
      <h3>Natural fragrances</h3>
      <p>Essential oils and attars from botanicals, for aromatherapy, personal care and religious use.</p>
    </article>
  </div>
</div></section>

<section class="section agar" id="agarbathi"><div class="wrap">
  <div class="agar-copy">
    <h2>Oudh agarbathis</h2>
    <p class="lead">Incense sticks made with the scent of agarwood oudh, sold under our Impex Agarawood name. Light one for puja, for meditation, or to fill a room before guests arrive.</p>
    <ul>
      <li><b>Puja</b>A warm, woody scent for daily prayer and festivals.</li>
      <li><b>Meditation</b>One stick, a quiet room, a steady line of smoke.</li>
      <li><b>Home</b>An easy way to bring oudh into the house, with no charcoal or burner.</li>
    </ul>
    <a class="btn amber" href="#contact" data-pick="Oudh Agarbathis">Ask for agarbathi prices</a>
  </div>
  <div class="agar-reel">
    <video controls playsinline preload="none" poster="assets/agarbathi-reel.jpg" width="720" height="1280" aria-label="Oudh agarbathis reel in Telugu, 55 seconds, with sound and on-screen captions">
      <source src="assets/agarbathi-reel.mp4" type="video/mp4">
    </video>
    <p>Watch the reel in Telugu</p>
  </div>
  <div class="alive agar-photo" data-smoke=".27,.2"><img src="assets/agarbathi.jpg" alt="Two green and gold Impex Agarawood Oudh Agarbathis packs beside lit incense sticks in a brass bowl" width="1280" height="720" loading="lazy"></div>
</div></section>

<section class="section care" id="care"><div class="wrap">
  <h2>The OUDH care range</h2>
  <p class="lead">Soaps, creams, sun care, lotions and shampoos that carry the scent of our oil. Made without parabens or SLS, with fragrance at IFRA-compliant levels.</p>
  <?= render_products() ?>
  <div class="care-grid care-more">
    <article class="care-item"><img src="assets/lotion-range.jpg" alt="Velvet, Musk and Vanilla body lotions" width="1280" height="720" loading="lazy"><h3>Body Lotions</h3><p>24-hour moisture, non-greasy. Velvet, Musk and Vanilla.</p><p class="note">200 ml</p></article>
    <article class="care-item"><img src="assets/shampoo-range.jpg" alt="Repair, Volume and Anti-Dandruff shampoos" width="1280" height="720" loading="lazy"><h3>Shampoos</h3><p>Sulfate-free. Repair, Volume and Anti-Dandruff.</p><p class="note">250 ml</p></article>
    <article class="care-item"><img src="assets/giftbox.jpg" alt="" width="1280" height="720" loading="lazy"><h3>Gift Sets</h3><p>Oudh oil, wood and care products in curated sets, made to be given.</p></article>
  </div>
  <div class="ranges">
    <article>
      <img src="assets/soap-range.jpg" alt="Four wrapped soap bars: sandalwood, rose, amber and charcoal" width="1280" height="720" loading="lazy">
      <h3>Four soaps, 100 g each</h3>
      <dl><div><dt>Oudh + Sandalwood</dt><dd>Creamy, woody and calm. The everyday bar.</dd></div><div><dt>Oudh + Rose</dt><dd>Soft floral warmth.</dd></div><div><dt>Oudh + Amber</dt><dd>Deep and golden. The evening bar.</dd></div><div><dt>Charcoal Oudh Detox</dt><dd>Activated charcoal draws out impurities.</dd></div></dl>
    </article>
    <article>
      <img src="assets/sun-range.jpg" alt="Three sunscreen tubes: face, body and tinted" width="1280" height="720" loading="lazy">
      <h3>Three sunscreens, SPF 50 PA++++</h3>
      <dl><div><dt>Face</dt><dd>Light and fast-absorbing. Sits cleanly under makeup.</dd></div><div><dt>Body</dt><dd>Silky cover for arms, neck and shoulders.</dd></div><div><dt>Tinted</dt><dd>A sheer, skin-evening tint with no white cast.</dd></div></dl>
    </article>
  </div>
</div></section>

<section class="section" id="process"><div class="wrap">
  <h2>From forest to flask</h2>
  <p class="lead">Every batch is coded to its farm, grade and extraction run, so you can follow it back.</p>
  <ol class="steps">
    <li><h3>Sourcing</h3><p>Plantation-grown Aquilaria from partner farms. No wild harvesting.</p></li>
    <li><h3>Maturing</h3><p>Trees are inoculated and left to form resinous heartwood.</p></li>
    <li><h3>Grading</h3><p>Resinous wood is graded, cleaned and milled.</p></li>
    <li><h3>Extraction</h3><p>Low-temperature CO&#8322; lifts out the full aroma.</p></li>
    <li><h3>Testing</h3><p>Each batch goes through GC-MS, gets its code and is sealed in glass.</p></li>
  </ol>

  <div class="lab" id="co2">
    <div class="lab-head">
      <h3>Inside CO&#8322; extraction</h3>
      <p>Supercritical CO&#8322; acts as a gentle solvent. It lifts the aroma at low temperature, then evaporates completely. We run the extraction in our own plant.</p>
    </div>
    <div class="lab-stage">
      <svg id="co2-svg" viewBox="0 0 1200 600" role="img" aria-label="Diagram: carbon dioxide leaves a tank, is pressurised, passes up through a vessel of milled agarwood, and drops the oil in a separator">
        <defs><clipPath id="co2-win"><rect x="545" y="190" width="110" height="226" rx="24"/></clipPath><clipPath id="co2-cup"><path d="M848 478h104v76a14 14 0 0 1-14 14h-76a14 14 0 0 1-14-14z"/></clipPath></defs>
        <g class="pipe"><path d="M170 400H440V520H600V70H900V150"/><path d="M948 150V70H1130"/></g>
        <g class="part" data-s="2"><rect x="62" y="170" width="116" height="290" rx="54"/><text x="120" y="328">CO&#8322;</text></g>
        <g class="part" data-s="2"><circle cx="310" cy="400" r="52"/><path class="tick" d="M276 424a42 42 0 1 1 68 0"/><path id="co2-needle" class="needle" d="M310 400V368"/><circle class="hub" cx="310" cy="400" r="6"/><text class="small" x="310" y="494">above 31 &#176;C</text><text class="small" x="310" y="522">and 74 bar</text></g>
        <g class="part" data-s="1 3"><rect x="516" y="130" width="168" height="344" rx="50"/><rect class="glass" x="545" y="190" width="110" height="226" rx="24"/><g clip-path="url(#co2-win)"><rect class="chip" data-n="0" x="546" y="400" width="26" height="10" rx="3" fill="#8a5a33" transform="rotate(-10 559 404)"/><rect class="chip" data-n="0" x="576" y="403" width="26" height="8" rx="3" fill="#c49a63" transform="rotate(-2 588 407)"/><rect class="chip" data-n="0" x="598" y="400" width="29" height="8" rx="3" fill="#a8733f" transform="rotate(-8 612 404)"/><rect class="chip" data-n="0" x="628" y="401" width="27" height="7" rx="3" fill="#59351f" transform="rotate(19 641 404)"/><rect class="chip" data-n="1" x="545" y="379" width="23" height="9" rx="3" fill="#c49a63" transform="rotate(26 557 383)"/><rect class="chip" data-n="1" x="576" y="380" width="28" height="9" rx="3" fill="#a8733f" transform="rotate(-8 590 384)"/><rect class="chip" data-n="1" x="605" y="372" width="22" height="11" rx="3" fill="#c49a63" transform="rotate(-29 617 378)"/><rect class="chip" data-n="1" x="626" y="379" width="28" height="9" rx="3" fill="#59351f" transform="rotate(-6 640 384)"/><rect class="chip" data-n="2" x="550" y="353" width="27" height="11" rx="3" fill="#6b4226" transform="rotate(32 563 359)"/><rect class="chip" data-n="2" x="579" y="354" width="29" height="11" rx="3" fill="#59351f" transform="rotate(-27 593 359)"/><rect class="chip" data-n="2" x="599" y="355" width="28" height="9" rx="3" fill="#6b4226" transform="rotate(-23 613 360)"/><rect class="chip" data-n="2" x="620" y="354" width="25" height="8" rx="3" fill="#8a5a33" transform="rotate(11 632 358)"/><rect class="chip" data-n="3" x="547" y="327" width="28" height="10" rx="3" fill="#8a5a33" transform="rotate(-16 561 332)"/><rect class="chip" data-n="3" x="575" y="332" width="26" height="9" rx="3" fill="#6b4226" transform="rotate(-10 588 337)"/><rect class="chip" data-n="3" x="602" y="334" width="21" height="9" rx="3" fill="#8a5a33" transform="rotate(-15 612 339)"/><rect class="chip" data-n="3" x="631" y="334" width="23" height="10" rx="3" fill="#6b4226" transform="rotate(-17 642 339)"/><rect class="chip" data-n="4" x="548" y="311" width="24" height="9" rx="3" fill="#59351f" transform="rotate(32 560 316)"/><rect class="chip" data-n="4" x="575" y="309" width="21" height="11" rx="3" fill="#59351f" transform="rotate(14 586 315)"/><rect class="chip" data-n="4" x="595" y="309" width="29" height="9" rx="3" fill="#6b4226" transform="rotate(17 609 313)"/><rect class="chip" data-n="4" x="625" y="308" width="24" height="9" rx="3" fill="#8a5a33" transform="rotate(-39 637 312)"/><rect class="chip" data-n="5" x="547" y="286" width="26" height="8" rx="3" fill="#6b4226" transform="rotate(-29 561 290)"/><rect class="chip" data-n="5" x="575" y="284" width="27" height="7" rx="3" fill="#8a5a33" transform="rotate(17 589 288)"/><rect class="chip" data-n="5" x="604" y="281" width="26" height="8" rx="3" fill="#59351f" transform="rotate(-10 617 285)"/><rect class="chip" data-n="5" x="623" y="283" width="24" height="9" rx="3" fill="#6b4226" transform="rotate(-15 635 288)"/><rect class="chip" data-n="6" x="551" y="258" width="30" height="10" rx="3" fill="#a8733f" transform="rotate(25 565 263)"/><rect class="chip" data-n="6" x="574" y="260" width="22" height="8" rx="3" fill="#c49a63" transform="rotate(24 585 264)"/><rect class="chip" data-n="6" x="599" y="258" width="29" height="10" rx="3" fill="#a8733f" transform="rotate(8 614 263)"/><rect class="chip" data-n="6" x="625" y="264" width="23" height="10" rx="3" fill="#59351f" transform="rotate(-26 636 269)"/><rect class="chip" data-n="7" x="549" y="237" width="25" height="8" rx="3" fill="#59351f" transform="rotate(-30 561 241)"/><rect class="chip" data-n="7" x="570" y="236" width="26" height="10" rx="3" fill="#6b4226" transform="rotate(25 583 241)"/><rect class="chip" data-n="7" x="599" y="238" width="28" height="9" rx="3" fill="#c49a63" transform="rotate(1 613 242)"/><rect class="chip" data-n="7" x="622" y="240" width="24" height="8" rx="3" fill="#c49a63" transform="rotate(-37 634 244)"/><rect class="chip" data-n="8" x="555" y="218" width="24" height="11" rx="3" fill="#a8733f" transform="rotate(39 567 223)"/><rect class="chip" data-n="8" x="568" y="214" width="27" height="11" rx="3" fill="#59351f" transform="rotate(20 581 220)"/><rect class="chip" data-n="8" x="597" y="214" width="26" height="8" rx="3" fill="#a8733f" transform="rotate(-35 610 218)"/><rect class="chip" data-n="8" x="617" y="218" width="29" height="11" rx="3" fill="#c49a63" transform="rotate(15 632 223)"/><rect id="co2-glow" x="545" y="190" width="110" height="226" fill="#e0911f" opacity="0"/></g></g>
        <g class="part" data-s="4"><path d="M776 50l48 40V50l-48 40z"/></g>
        <g class="part" data-s="4"><path d="M828 150h144v180l-56 80v22h-32v-22l-56-80z"/></g>
        <g class="part" data-s="5"><g clip-path="url(#co2-cup)"><rect id="co2-oil" x="848" y="568" width="104" height="90" fill="#e0911f"/></g><path class="cup" d="M842 470h116M848 472v82a14 14 0 0 0 14 14h76a14 14 0 0 0 14-14v-82"/></g>
        <text class="small" x="1072" y="108">CO&#8322; leaves as gas</text><text class="small" x="1030" y="530">oudh extract</text>
        <path id="co2-path" d="M170 400H440V520H600V70H900V230" fill="none"/><path id="co2-out" d="M948 220V70H1130" fill="none"/>
        <g id="co2-dots"></g>
      </svg>
      <button type="button" id="co2-play">Pause</button>
    </div>
    <ol class="lab-steps">
        <li class="on"><button type="button" data-step="1" aria-pressed="true"><span>1</span> Milled wood goes in</button><p>Graded, cleaned agarwood is milled and packed into a steel vessel.</p></li>
        <li><button type="button" data-step="2" aria-pressed="false"><span>2</span> CO&#8322; is pressurised</button><p>Above about 31 &#176;C and 74 bar it turns supercritical: dense like a liquid, free-moving like a gas.</p></li>
        <li><button type="button" data-step="3" aria-pressed="false"><span>3</span> It draws out the aroma</button><p>CO&#8322; passes through the wood at low temperature and carries the aromatic compounds with it.</p></li>
        <li><button type="button" data-step="4" aria-pressed="false"><span>4</span> The pressure drops</button><p>In the separator CO&#8322; turns back into gas and lets go of the oil.</p></li>
        <li><button type="button" data-step="5" aria-pressed="false"><span>5</span> Oudh extract remains</button><p>The gas leaves completely. What collects is pure extract, with no solvent residue.</p></li>
    </ol>
  </div>

  <div class="co2">
    <figure><div class="alive"><img src="assets/co2-plant.jpg" alt="Stainless steel extraction vessels with a glass window showing golden oil, beside a beaker of extract and a tray of milled agarwood" width="1280" height="720" loading="lazy"></div><figcaption>Illustration of a supercritical CO&#8322; plant</figcaption></figure>
    <div>
      <h3>Why we use CO&#8322; instead of heat</h3>
      <div class="table-scroll" tabindex="0" role="region" aria-label="Comparison of extraction methods">
      <table>
        <thead><tr><td></td><th scope="col">Steam distillation</th><th scope="col">Solvent extraction</th><th scope="col" class="ours">Supercritical CO&#8322;</th></tr></thead>
        <tbody>
          <tr><th scope="row">Aroma</th><td>Flatter, cooked</td><td>May drift from the plant&rsquo;s own character</td><td class="ours">Keeps sesquiterpenes and chromones</td></tr>
          <tr><th scope="row">Process</th><td>High heat over a long time</td><td>Needs extra purification</td><td class="ours">Low temperature</td></tr>
          <tr><th scope="row">Residue</th><td>None, but light notes are lost</td><td>Petroleum solvent can remain</td><td class="ours">None</td></tr>
        </tbody>
      </table>
      </div>
    </div>
  </div>
</div></section>

<section class="section source" id="sourcing"><div class="wrap">
  <div class="source-top">
    <h2>Rare wood with its papers in order</h2>
    <p>Aquilaria is listed in CITES Appendix II, so legal trade needs government paperwork at both ends. This is the route our 2023 Bhutan consignment took.</p>
  </div>
  <div class="source-grid">
    <ol class="chain">
      <li><h3>Approved removal from private land</h3><p>Trees on privately registered land are approved for removal through Bhutan&rsquo;s online G2C system. The approved quantity is marked and sold to the producer.</p></li>
      <li><h3>Forest field verification</h3><p>Range and Beat Offices inspect the trees and measure the volume. The Forest Division confirms the distillery is licensed and reports to the Department of Forests &amp; Park Services.</p></li>
      <li><h3>Biodiversity undertaking</h3><p>A Letter of Undertaking is lodged with the National Biodiversity Centre under the Biodiversity Act of Bhutan, 2022.</p></li>
      <li><h3>CITES export permit</h3><p>Bhutan&rsquo;s CITES Management Authority issues the permit, with Agarwood Impex named as importer.</p></li>
    </ol>
    <aside class="permit">
      <h3>CITES permit 2023-7</h3>
      <dl class="rows">
        <div><dt>Species</dt><dd><i>Aquilaria malaccensis</i></dd></div>
        <div><dt>Specimen</dt><dd>Dried wooden chips</dd></div>
        <div><dt>Quantity</dt><dd>3,500 kg</dd></div>
        <div><dt>Origin</dt><dd>Bhutan</dd></div>
        <div><dt>Issued</dt><dd>14 April 2023, Thimphu</dd></div>
        <div><dt>Authority</dt><dd>CITES Management Authority, Royal Government of Bhutan</dd></div>
        <div><dt>Importer</dt><dd>Agarwood Impex Private Limited</dd></div>
      </dl>
      <p>Qualified buyers can ask for the documents behind any consignment.</p>
    </aside>
  </div>

  <div class="photos">
    <figure><img src="assets/founder-trees.jpg" alt="Sankaraiah Pallam standing among tall trees in Zhemgang District" width="1000" height="1029" loading="lazy"><figcaption>Our founder with the trees in Zhemgang, September 2026</figcaption></figure>
    <figure><img src="assets/trees-zhemgang.jpg" alt="Slender tree trunks on a hillside" width="1100" height="1082" loading="lazy"><figcaption>Hillside stand, Zhemgang District</figcaption></figure>
    <figure><img src="assets/founder-bridge.jpg" alt="Sankaraiah Pallam on a suspension bridge over a river" width="1000" height="1307" loading="lazy"><figcaption>Crossing the river on a sourcing visit</figcaption></figure>
  </div>
  <p class="more"><a class="textlink" href="gallery.php">See all photos and what they show</a></p>

  <div class="venture">
    <div>
      <h3>Norbushing Impex, our venture in Bhutan</h3>
      <p>We own half of Norbushing Impex Private Limited, with a Bhutanese partner holding the other half. The Royal Government of Bhutan has approved it as a foreign direct investment project to make wood chips, incense sticks, wood wax and essential oils from white agarwood.</p>
      <p>In the Gulf, our founder also chairs Natural Oud for Agarwood &amp; Incense Trading Co. L.L.C. in Dubai.</p>
    </div>
    <dl class="rows">
      <div><dt>Location</dt><dd>Nganglam, Pemagatshel Dzongkhag</dd></div>
      <div><dt>Incorporated</dt><dd>16 January 2026</dd></div>
      <div><dt>FDI approval</dt><dd>FDI/2026/188, 23 April 2026</dd></div>
      <div><dt>License</dt><dd>F6000012</dd></div>
      <div><dt>Project cost</dt><dd>Nu. 50 million</dd></div>
    </dl>
  </div>
</div></section>

<section class="section" id="certificates"><div class="wrap">
  <h2>Registrations you can check</h2>
  <p class="lead">Each one is issued by a government authority.</p>
  <?= render_cred_filters() ?>
  <?= render_credentials() ?>
  <p class="verify">Check our IEC at <a class="textlink" href="https://dgft.gov.in" target="_blank" rel="noopener">dgft.gov.in</a> under Services, View Any IEC Details. Check the company at <a class="textlink" href="https://www.mca.gov.in" target="_blank" rel="noopener">mca.gov.in</a>.</p>
</div></section>

<section class="section team" id="team"><div class="wrap">
  <h2>The people you will deal with</h2>
  <?= render_team() ?>
</div></section>

<section class="section contact" id="contact"><div class="wrap contact-grid">
  <div>
    <h2>Tell us what you need</h2>
    <p class="lead">We work with buyers in the Gulf, India, South-East Asia, the UK, the US and the EU. Pick how you want to work with us, or go straight to the form.</p>
    <ul class="ways">
      <li><button type="button" data-interest="Pure Oudh Oil (bulk)" aria-pressed="true"><b>Bulk oil</b>Pure CO&#8322; oudh oil, graded and batch-tested.</button></li>
      <li><button type="button" data-interest="Own-label care products" aria-pressed="false"><b>Own label</b>Finished products made to your brand, formula and pack.</button></li>
      <li><button type="button" data-interest="Distribution / Retail partnership" aria-pressed="false"><b>Distribution and retail</b>A ready-to-shelf range for stores, spas and gifting.</button></li>
    </ul>
    <div class="reach">
      <p><a href="mailto:<?= e(S('email')) ?>"><?= e(S('email')) ?></a></p>
      <p><a href="tel:<?= e(tel_href(S('phone'))) ?>"><?= e(S('phone')) ?></a> or <a href="https://wa.me/<?= e(ltrim(tel_href(S('phone')), '+')) ?>" target="_blank" rel="noopener">message us on WhatsApp</a></p>
      <p><?= nl2br(e(S('address'))) ?></p>
    </div>
  </div>

  <form id="inq" novalidate data-email="<?= e(S('email')) ?>">
    <h3>Request a quote</h3>
    <div><label for="n">Full name</label><input id="n" name="name" required autocomplete="name" aria-describedby="n-err"><span class="err" id="n-err"></span></div>
    <div><label for="c">Company <small>(optional)</small></label><input id="c" name="company" autocomplete="organization"></div>
    <div><label for="e">Email</label><input id="e" name="email" type="email" required autocomplete="email" aria-describedby="e-err"><span class="err" id="e-err"></span></div>
    <div><label for="k">Country</label><input id="k" name="country" required autocomplete="country-name" aria-describedby="k-err"><span class="err" id="k-err"></span></div>
    <div class="full"><label for="p">Interested in</label>
      <select id="p" name="product">
        <option>Pure Oudh Oil (bulk)</option><option>White Agarwood Chips</option><option>Bakhoor</option><option>Oudh Agarbathis</option><option>Natural Fragrances</option><option>Own-label care products</option><option>Distribution / Retail partnership</option><option>Other</option>
      </select></div>
    <div class="full"><label for="m">Quantity, grade and destination</label><textarea id="m" name="message" required aria-describedby="m-err"></textarea><span class="err" id="m-err"></span></div>
    <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
    <div class="full"><button class="btn amber" id="send" type="submit">Send enquiry</button></div>
    <div id="msg" role="status"></div>
  </form>
</div></section>
</main>

<?php include __DIR__ . '/inc/site_foot.php'; ?>
