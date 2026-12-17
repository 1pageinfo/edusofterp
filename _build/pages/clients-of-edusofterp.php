<?php
$m = array_merge($m, [
  'title' => 'Our Clients – Schools, Colleges & Universities Using EdusoftERP',
  'desc' => 'More than 200 schools, colleges, universities and institutes across India run on EdusoftERP campus management software. See some of the institutions we serve.',
  'nav' => 'clients',
]);
echo phero('Trusted by <span class="hl-o">200+ institutions</span>',
  'Schools, colleges, universities and institutes across India rely on EdusoftERP every day. Here are some of them.',
  ['Clients' => null, 'Our Clients' => null]);
?>
<section class="sec">
  <div class="wrap">
    <div class="logo-grid">
      <?php foreach (client_logos() as $id) echo '<figure>' . img("assets/img/clients/$id.webp", 'EdusoftERP client institution logo', 150, 150) . '</figure>'; ?>
    </div>
  </div>
</section>
<section class="sec soft">
  <div class="wrap">
    <div class="head"><span class="eyebrow">In their words</span><h2>What our clients say</h2></div>
    <div class="grid g3"><?php $t = testimonials(); foreach ([$t[0], $t[4], $t[8]] as $x) echo tcard($x); ?></div>
    <p class="center" style="margin-top:32px"><a class="btn btn-brand" href="<?= u('testimonials.html') ?>">Read all testimonials <?= i('arrow-right') ?></a></p>
  </div>
</section>
<?= photo_split('lecture-hall', 'Students attending a lecture in a modern classroom', 'Our clients', 'Trusted by institutions of every size', 'From single-campus schools to multi-faculty institutions, our clients use EdusoftERP every day to run admissions, fees, exams and communication.', array (
  0 => 'Schools, colleges, universities and institutes',
  1 => 'Across states and boards',
  2 => 'Many with us for over a decade',
), NULL, true ) ?>
<?= solutions_tabs() ?>
<?= cta('Become our next success story') ?>
