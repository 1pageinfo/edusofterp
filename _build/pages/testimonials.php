<?php
$m = array_merge($m, [
  'title' => 'Client Testimonials & Appreciation Letters | EdusoftERP',
  'desc' => 'Read what principals, chairmen and trustees say about EdusoftERP school, college and pre-school management software, and see their appreciation letters.',
  'nav' => 'clients',
]);
echo phero('What our clients <span class="hl-o">say about us</span>',
  'Real feedback from principals, chairmen and trustees of the schools and colleges that use EdusoftERP every day.',
  ['Clients' => null, 'Testimonials' => null]);
?>
<section class="sec">
  <div class="wrap">
    <div class="grid g3"><?php foreach (testimonials() as $x) echo tcard($x); ?></div>
  </div>
</section>
<section class="sec soft">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Appreciation letters</span><h2>Recognition from our clients</h2><p class="lead">Letters received from institutions using EdusoftERP. Select a letter to view it in full.</p></div>
    <div class="letters">
      <?php foreach (['adarsh' => 'Adarsh Vidya Mandir High School', 'holy-angel' => 'Holy Angel High School', 'royal-academy' => 'Royal Academy High School', 'st-anthony' => 'St. Anthony School', 'victories' => 'Victories Kids Pre-School'] as $f => $n)
        echo '<a href="' . u("assets/img/letters/$f.webp") . '" target="_blank">' . img("assets/img/letters/$f.webp", "Appreciation letter from $n", 900, 1267) . '<span>' . $n . '</span></a>'; ?>
    </div>
  </div>
</section>
<?= cta() ?>
