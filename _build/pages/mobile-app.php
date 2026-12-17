<?php
$m = array_merge($m, [
  'title' => 'EdusoftERP Mobile App for Parents, Teachers & Management',
  'desc' => 'The EdusoftERP mobile app for Android and iOS keeps parents, students, teachers and management connected — attendance, homework, fees, results, notices and live bus tracking.',
  'nav' => 'products',
]);
echo phero('Your institution, <span class="hl-o">in everyone’s pocket</span>',
  'The EdusoftERP app for Android and iOS gives management, teachers, parents and students the information they need, the moment they need it.',
  ['Products' => null, 'Mobile App' => null],
  '<a class="store" href="' . $C['play'] . '" target="_blank" rel="noopener">' . i('google-play') . '<span>GET IT ON<b>Google Play</b></span></a><a class="store" href="' . $C['appstore'] . '" target="_blank" rel="noopener">' . i('apple') . '<span>Download on the<b>App Store</b></span></a>');
?>
<section class="sec">
  <div class="wrap">
    <div class="head"><span class="eyebrow">One app, four experiences</span><h2>Designed for <span class="hl">every role</span></h2></div>
    <div class="grid g2">
      <div class="aud"><span class="ico-box"><?= i('bar-chart') ?></span><h3>Management App</h3><p>Oversee students, staff, finances and statistics from anywhere.</p><ul><li>Today’s fee collection and outstanding dues</li><li>Student and staff attendance summaries</li><li>Admissions and enquiry pipeline</li><li>Approve leave, expenses and requests</li></ul></div>
      <div class="aud o"><span class="ico-box"><?= i('users') ?></span><h3>Parent App</h3><p>Real-time visibility into your child’s school life.</p><ul><li>Attendance, in/out time and absence alerts</li><li>Homework, circulars, holidays and events</li><li>Pay fees online and download receipts</li><li>Exam schedules, results and report cards</li><li>Live school bus location</li></ul></div>
      <div class="aud l"><span class="ico-box"><?= i('graduation') ?></span><h3>Teacher App</h3><p>Classroom admin done in minutes.</p><ul><li>Mark attendance in a few taps</li><li>Enter marks and assign homework</li><li>Lesson plans and teaching updates</li><li>Message parents and classes</li></ul></div>
      <div class="aud"><span class="ico-box"><?= i('smartphone') ?></span><h3>Student App</h3><p>Everything students need in one place.</p><ul><li>Timetable and class schedule</li><li>Online tests and results</li><li>Digital ID card and library</li><li>Notices, suggestions and requests</li></ul></div>
    </div>
  </div>
</section>
<section class="sec tint">
  <div class="wrap split">
    <div><?= portal_mock() ?></div>
    <div>
      <span class="eyebrow">Why parents love it</span>
      <h2>Clear, timely communication <span class="hl">builds trust</span></h2>
      <ul class="checks" style="margin-top:20px">
        <li>No more lost diaries or missed circulars</li>
        <li>Instant alerts when a child is absent or arrives late</li>
        <li>Fee payments in seconds by UPI, card or net banking</li>
        <li>Report cards and certificates available to download</li>
        <li>Works on Android and iPhone, in a simple interface</li>
      </ul>
    </div>
  </div>
</section>
<?= photo_split('parent-phone', 'Mother and daughter looking at a smartphone together', 'For families', 'School updates parents actually read', 'Attendance, homework, results, fees and bus location arrive in one trusted app — not scattered across group chats.', array (
  0 => 'One login for all siblings',
  1 => 'Instant alerts for what needs action',
  2 => 'Pay fees in a few taps',
), array (
  0 => 'bell',
  1 => 'Homework posted',
  2 => 'Science · Class VIII-B',
), false, 'soft' ) ?>
<?= role_switcher() ?>
<?= security_band() ?>
<?= latest_posts(3, 'Getting the most from your school app') ?>
<?= cta('See the app with your institution’s branding') ?>
