<?php
$m = array_merge($m, [
  'title' => 'ERP for School Groups, Trusts & Chains – Multi-Campus | EdusoftERP',
  'desc' => 'Run every campus from one dashboard. EdusoftERP for school groups and education trusts: consolidated finance, standard academics and HR, campus-level control and group-wide analytics.',
  'nav' => 'solutions',
]);
$faqs = array_column([
  ['Can each campus manage its own operations?', 'Yes. Each campus has its own users, fees, timetable and records, while the group office sees consolidated data and sets group-wide policies.'],
  ['Can we have different fee structures per campus?', 'Yes. Fee structures can be standardised across the group or set per campus, and reported together.'],
  ['Can a student transfer between our campuses?', 'Yes. The student’s record, history and dues move with them without re-entry.'],
  ['Do we need separate licences for each campus?', 'Pricing for groups is based on campuses, students and modules. We share a consolidated quote — see our pricing page or contact sales.'],
], 1, 0);
$m['schema'] = [faq_schema($faqs)];
echo phero('One ERP for your entire <span class="hl-o">group of institutions</span>', 'Standardise what should be common, keep campus autonomy where it matters, and see the whole group on one dashboard.', ['Solutions' => null, 'School groups' => null],
  '<a class="btn btn-accent" href="' . u('demo-request.html') . '">Book a Group Demo ' . i('arrow-right') . '</a><a class="btn btn-outline-light" href="' . u('contact-us.html') . '">Talk to Sales</a>');
?>
<section class="sec">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Group control</span><h2>Central visibility, local autonomy</h2><p class="lead">Built for education trusts, school chains and institutions with schools, colleges and coaching centres under one management.</p></div>
    <div class="bento">
      <div class="bx c4 dark"><span class="eyebrow" style="color:#ffb27a">Group dashboard</span><h3>Every campus at a glance</h3><p>Admissions, collections, dues, attendance and staff strength by campus, compared side by side.</p>
        <div class="vis"><div class="mini-bars" style="height:110px"><i style="--h:70%"></i><i style="--h:55%"></i><i style="--h:85%"></i><i style="--h:60%"></i><i style="--h:75%"></i><i style="--h:92%"></i></div></div></div>
      <div class="bx c2 warm"><span class="eyebrow">Finance</span><h3>Consolidated accounts</h3><p>Collections and dues across campuses, with campus-wise Tally export.</p></div>
      <div class="bx c2"><span class="eyebrow">Standards</span><h3>Group-wide templates</h3><p>Common fee heads, grading, report cards and certificates.</p></div>
      <div class="bx c2"><span class="eyebrow">People</span><h3>Central HR &amp; payroll</h3><p>Staff records, transfers and payroll across the group.</p></div>
      <div class="bx c2 dark"><span class="eyebrow" style="color:#ffb27a">Access</span><h3>Campus-scoped roles</h3><p>Staff see only their campus; group leaders see all.</p></div>
    </div>
  </div>
</section>

<section class="sec soft art">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Capabilities</span><h2>Designed for multi-campus operations</h2></div>
    <div class="grid g3">
      <?php foreach ([
        ['building', 'Unlimited campuses', 'Add schools, colleges and institutes under one group with shared or separate settings.'],
        ['refresh', 'Inter-campus transfers', 'Move students and staff between campuses with full history.'],
        ['bar-chart', 'Comparative analytics', 'Compare results, attendance and collections across campuses.'],
        ['file-text', 'Standard documents', 'Group-branded receipts, certificates and report cards.'],
        ['megaphone', 'Group communication', 'Send circulars to one campus, a set of campuses or the whole group.'],
        ['key', 'Approvals', 'Group-level approval for concessions, refunds and staff changes.'],
      ] as $k => $x): ?>
        <div class="card"><span class="ico-box<?= $k % 2 ? ' o' : '' ?>"><?= i($x[0]) ?></span><h3><?= $x[1] ?></h3><p><?= $x[2] ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec">
  <div class="wrap split" style="align-items:start">
    <div><span class="eyebrow">Rollout</span><h2>Phased rollout across campuses</h2><p class="lead">Start with a pilot campus, standardise templates, then roll out campus by campus with the same proven plan.</p><p><a class="link" href="<?= u('implementation.html') ?>">How implementation works <?= i('arrow-right') ?></a></p></div>
    <?= timeline([['Phase 1', 'Group design', 'Agree group-wide standards: fee heads, grading, templates and roles.'], ['Phase 2', 'Pilot campus', 'Go live in one campus and refine the setup.'], ['Phase 3', 'Campus rollout', 'Migrate and train remaining campuses in planned waves.'], ['Phase 4', 'Group reporting', 'Switch on consolidated dashboards and approvals.']]) ?>
  </div>
</section>
<?= photo_split('campus-building', 'Large school campus building with lawns', 'Group operations', 'Many campuses, one standard of excellence', 'Standardise fees, academics and HR across your group while each principal keeps day-to-day control of their campus.', array (
  0 => 'Group-wide templates and policies',
  1 => 'Campus-wise and consolidated reports',
  2 => 'Inter-campus student and staff transfers',
), array (
  0 => 'bar-chart',
  1 => 'Group dashboard',
  2 => 'all campuses compared',
), true ) ?>
<?= security_band() ?>
<section class="sec soft"><div class="wrap narrow"><div class="head"><span class="eyebrow">FAQs</span><h2>School group questions</h2></div><?= faq($faqs) ?></div></section>
<?= cta('Run your group of institutions from one platform', 'Tell us how many campuses and students you manage. We will share a group demo and consolidated quote.') ?>
