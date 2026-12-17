<?php
$m = array_merge($m, [
  'title' => 'Features & Modules of EdusoftERP – Complete Campus Management',
  'desc' => 'Explore 50+ EdusoftERP modules: admission, attendance, timetable, exams, report cards, fees, accounts, HR, payroll, transport, hostel, library, communication, mobile apps and integrations.',
  'nav' => 'products',
]);
echo phero('Every module your institution needs, <span class="hl-o">in one platform</span>',
  'EdusoftERP gives clerks, teachers, principals and management their own secure login to a single, connected system. Choose the modules you need today and add more as you grow.',
  ['Features' => null],
  '<a class="btn btn-accent" href="' . u('demo-request.html') . '">See it in a Live Demo ' . i('arrow-right') . '</a>');
$groups = feature_groups();
?>
<section class="sec-sm soft">
  <div class="wrap">
    <div class="chips" style="justify-content:center">
      <?php foreach ($groups as $id => $g) echo '<a class="chip" href="#' . $id . '">' . i($g[0]) . $g[1] . '</a>'; ?>
      <a class="chip" href="#platform"><?= i('cloud') ?>Platform &amp; Security</a>
    </div>
  </div>
</section>
<section class="sec">
  <div class="wrap">
    <?php $k = 0; foreach ($groups as $id => $g): ?>
      <div class="feat-group" id="<?= $id ?>">
        <header><span class="ico-box solid<?= $k++ % 2 ? ' o' : '' ?>"><?= i($g[0]) ?></span><div><h2><?= $g[1] ?></h2><p><?= $g[2] ?></p></div></header>
        <div class="grid g3">
          <?php foreach ($g[3] as $f) echo '<div class="mini"><span class="ico-box">' . i($f[0]) . '</span><div><h3>' . $f[1] . '</h3><p>' . $f[2] . '</p></div></div>'; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<section class="sec soft" id="platform">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Platform</span><h2>Built on a <span class="hl">secure, modern</span> foundation</h2></div>
    <div class="grid g4">
      <?php foreach ([
        ['cloud', 'Cloud or On-premise', 'Hosted securely in the cloud, or installed on your own server.'],
        ['smartphone', 'Android & iOS Apps', 'Dedicated apps for management, teachers, parents and students.'],
        ['shield', 'Data Security', 'Encryption, secure login and role-based access to every screen.'],
        ['users', 'Multi-user & Multi-branch', 'Unlimited simultaneous users and branch-wise data.'],
        ['sliders', 'Customisable', 'Fee heads, report formats, certificates and workflows adapted to you.'],
        ['bell', 'Smart Notifications', 'Automatic SMS, email, WhatsApp and app alerts.'],
        ['layers', 'Integration APIs', 'Connect payment gateways, Tally, biometric and third-party tools.'],
        ['bar-chart', 'Reports & Analytics', 'Hundreds of ready reports and live dashboards.'],
      ] as $k => $f) echo '<div class="card"><span class="ico-box' . ($k % 2 ? ' o' : '') . '">' . i($f[0]) . '</span><h3>' . $f[1] . '</h3><p>' . $f[2] . '</p></div>'; ?>
    </div>
  </div>
</section>
<?= photo_split('student-desk', 'Young student smiling at a desk with a laptop', 'Every module, one record', 'Designed around the student, not the software', 'Each module writes to one student profile, so a teacher, an accountant and a parent all see the same accurate information.', array (
  0 => 'Admission details flow into fees and exams',
  1 => 'Marks and attendance feed report cards',
  2 => 'Parents see it all in the app',
), array (
  0 => 'layers',
  1 => '50+ modules',
  2 => 'one connected database',
) ) ?>
<?= solutions_tabs() ?>
<?= compare_section(false) ?>
<?= cta('Want to see these modules working together?') ?>
