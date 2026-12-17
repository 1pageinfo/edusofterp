<?php
$m = array_merge($m, [
  'title' => 'Implementation, Data Migration & Training | EdusoftERP',
  'desc' => 'How EdusoftERP goes live: discovery, configuration, data migration, role-wise training and go-live support — typically within four weeks for a school.',
  'nav' => 'solutions',
]);
$faqs = array_column([
  ['How long does implementation take?', 'A typical school goes live in about four weeks. Larger colleges, universities and multi-campus groups usually take longer, depending on modules and data. We agree a written plan before starting.'],
  ['Is data migration included?', 'Yes. We import students, parents, staff and opening fee balances from your spreadsheets or previous software, and verify counts and balances with your office.'],
  ['Who needs to be involved from our side?', 'A project coordinator from your office, your accountant for fee setup, and an academic coordinator for exams. Management joins for sign-off.'],
  ['Can we go live in the middle of the academic year?', 'Yes. Many institutions switch mid-year. We carry over current balances, attendance and results so nothing is lost.'],
  ['What happens after go-live?', 'Our support team helps you through the first fee cycle and exam cycle, and remains available by phone, email and WhatsApp throughout your subscription.'],
], 1, 0);
$m['schema'] = [faq_schema($faqs)];
echo phero('From signed order to <span class="hl-o">go-live</span>, step by step', 'A proven, structured rollout that keeps your office running while you switch. Most schools go live in about four weeks.', ['Solutions' => null, 'Implementation' => null],
  '<a class="btn btn-accent" href="' . u('demo-request.html') . '">Plan your rollout ' . i('arrow-right') . '</a>');
?>
<section class="sec">
  <div class="wrap split" style="align-items:start">
    <div>
      <span class="eyebrow">The plan</span>
      <h2>A rollout your staff can keep up with</h2>
      <p class="lead">Every project follows the same proven sequence, adapted to your size and modules. You get a named implementation contact and a written plan before work starts.</p>
      <ul class="checks" style="margin-top:22px">
        <li>No downtime — your office keeps working during setup</li>
        <li>Data verified by your team before go-live</li>
        <li>Role-wise training for every user group</li>
        <li>Hands-on support through the first fee and exam cycle</li>
      </ul>
    </div>
    <?= timeline(onboarding_steps()) ?>
  </div>
</section>

<section class="sec soft art">
  <div class="wrap">
    <div class="head"><span class="eyebrow">What we need from you</span><h2>Shared responsibilities</h2></div>
    <div class="grid g3">
      <div class="aud"><span class="ico-box"><?= i('building') ?></span><h3>Your institution</h3><ul><li>Name a project coordinator</li><li>Share fee rules, exam pattern and formats</li><li>Provide data in the templates</li><li>Make staff available for training</li></ul></div>
      <div class="aud o"><span class="ico-box"><?= i('handshake') ?></span><h3>EdusoftERP team</h3><ul><li>Configure modules and formats</li><li>Clean, import and verify data</li><li>Deliver role-wise training</li><li>Support go-live and the first cycles</li></ul></div>
      <div class="aud l"><span class="ico-box"><?= i('check') ?></span><h3>Together</h3><ul><li>Agree the plan and dates</li><li>Review and sign off data</li><li>Launch the parent app</li><li>Review after the first month</li></ul></div>
    </div>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Training</span><h2>Role-wise training, not a one-size demo</h2></div>
    <div class="grid g4">
      <?php foreach ([['briefcase', 'Office staff', 'Admissions, student records, certificates and circulars.'], ['wallet', 'Accounts', 'Fee setup, collection, concessions, reports and Tally.'], ['book', 'Teachers', 'Attendance, homework, marks entry from the app.'], ['bar-chart', 'Management', 'Dashboards, approvals and reports.']] as $x): ?>
        <div class="card"><span class="ico-box"><?= i($x[0]) ?></span><h3><?= $x[1] ?></h3><p><?= $x[2] ?></p></div>
      <?php endforeach; ?>
    </div>
    <p class="center" style="margin-top:28px">Recorded guides and the <a href="<?= u('help-center.html') ?>">Help Center</a> are available for new staff at any time.</p>
  </div>
</section>

<section class="sec soft">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Data migration</span>
      <h2>Bring your history with you</h2>
      <p class="lead">Students, parents, staff, opening balances and recent results are imported from your spreadsheets or previous software.</p>
      <ol class="steps-list" style="margin-top:18px;padding-left:1.2em;display:grid;gap:8px">
        <li>Templates shared and data collected</li>
        <li>Cleaning and standardisation</li>
        <li>Test import and count checks</li>
        <li>Balance verification by your accountant</li>
        <li>Final import and sign-off</li>
      </ol>
      <p style="margin-top:18px"><a class="link" href="<?= u('docs/data-import.html') ?>">Read the data import guide <?= i('arrow-right') ?></a></p>
    </div>
    <div class="secband" style="grid-template-columns:1fr;padding:32px"><div><h3 style="color:#fff;margin-bottom:12px">Your data stays yours</h3><p>Data is shared only with your named implementation contact and used only to set up your account. You can export it at any time. See our <a href="<?= u('policy-privacy.html') ?>" style="color:#ffb27a">Privacy Policy</a>.</p></div></div>
  </div>
</section>
<section class="sec"><div class="wrap narrow"><div class="head"><span class="eyebrow">FAQs</span><h2>Implementation questions</h2></div><?= faq($faqs) ?></div></section>
<?= photo_split('training', 'Trainer leading a software training session with staff', 'Training', 'Hands-on sessions your staff will remember', 'Every department learns on its own data — accountants on real fee structures, teachers on their own classes — so the first day live feels familiar.', array (
  0 => 'Role-wise, practical sessions',
  1 => 'Recorded guides for new joiners',
  2 => 'Refresher sessions when you add modules',
), array (
  0 => 'users',
  1 => 'Role-wise training',
  2 => 'office · accounts · teachers',
) ) ?>
<?= cta('Ready to plan your go-live?', 'Tell us about your institution and preferred start date. We will share a tailored implementation plan and quote.') ?>
