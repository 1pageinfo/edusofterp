<?php
$m = array_merge($m, [
  'title' => 'Blog – Guides on School, College & University ERP | EdusoftERP',
  'desc' => 'Practical guides for education leaders: choosing an ERP, online fee collection, attendance automation, DPDP Act compliance, NAAC, report cards, parent engagement and data migration.',
  'nav' => 'resources',
]);
$ps = posts();
uasort($ps, fn($a, $b) => strcmp($b[2], $a[2]));
$cats = array_count_values(array_column($ps, 1));
$first = array_key_first($ps);
echo phero('The EdusoftERP <span class="hl-o">Blog</span>', 'Practical, vendor-neutral guidance for principals, administrators and trustees running schools, colleges, universities and institutes in India.', ['Resources' => null, 'Blog' => null],
  '<a class="btn btn-accent" href="' . u('help-center.html') . '">Visit the Help Center ' . i('arrow-right') . '</a>');
?>
<section class="sec">
  <div class="wrap">
    <div class="chips filter" data-filter-group role="group" aria-label="Filter articles by topic" style="margin-bottom:32px">
      <button class="chip" data-filter="all" aria-pressed="true"><?= i('layers') ?>All topics (<?= count($ps) ?>)</button>
      <?php foreach ($cats as $c => $n): ?>
        <button class="chip" data-filter="<?= e(strtolower(str_replace(' ', '-', $c))) ?>" aria-pressed="false"><?= e($c) ?> (<?= $n ?>)</button>
      <?php endforeach; ?>
    </div>
    <div class="grid g3">
      <?php foreach ($ps as $s => $p) echo post_card($s, $p, $s === $first); ?>
    </div>
  </div>
</section>

<section class="sec soft">
  <div class="wrap grid g3">
    <a class="card" href="<?= u('help-center.html') ?>"><span class="ico-box"><?= i('book') ?></span><h3>Help Center</h3><p>Step-by-step guides for admissions, fees, attendance, exams and the mobile app.</p><span class="link">Browse guides <?= i('arrow-right') ?></span></a>
    <a class="card" href="<?= u('faq.html') ?>"><span class="ico-box o"><?= i('info') ?></span><h3>Frequently asked questions</h3><p>Pricing, hosting, data security, implementation and support, answered.</p><span class="link">Read the FAQs <?= i('arrow-right') ?></span></a>
    <a class="card" href="<?= u('assets/edusoftERP-brochure.pdf') ?>" target="_blank" rel="noopener"><span class="ico-box"><?= i('download') ?></span><h3>Product brochure</h3><p>A complete overview of EdusoftERP modules to share with your management team.</p><span class="link">Download PDF <?= i('arrow-right') ?></span></a>
  </div>
</section>
<?= cta() ?>
