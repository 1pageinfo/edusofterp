<?php
$m = array_merge($m, [
  'title' => 'Help Center – Guides for EdusoftERP Users | EdusoftERP',
  'desc' => 'Step-by-step guides for EdusoftERP administrators, accountants and teachers: getting started, roles, data import, admissions, fees, attendance, exams and the mobile apps.',
  'nav' => 'resources',
]);
global $C;
echo phero('How can we <span class="hl-o">help</span>?', 'Guides, answers and support for everyone who uses EdusoftERP — administrators, accountants, teachers and parents.', ['Resources' => null, 'Help Center' => null],
  '<button class="help-search" data-search type="button">' . i('search') . '<span>Search guides, modules and pages…</span><kbd>Ctrl K</kbd></button>');
$groups = [];
foreach (docs() as $s => $d) $groups[$d[3]][$s] = $d;
?>
<section class="sec art">
  <div class="wrap">
    <?php foreach ($groups as $g => $items): ?>
      <div class="head left" style="margin-bottom:24px"><span class="eyebrow"><?= $g ?></span><h2 style="font-size:1.6rem"><?= ['Basics' => 'Set up your institution', 'Modules' => 'Day-to-day modules', 'Mobile' => 'Mobile apps'][$g] ?></h2></div>
      <div class="grid g3" style="margin-bottom:48px">
        <?php foreach ($items as $s => $d): ?>
          <a class="card" href="<?= u("docs/$s.html") ?>"><span class="ico-box"><?= i($d[1]) ?></span><h3><?= $d[0] ?></h3><p><?= $d[2] ?></p><span class="link">Read guide <?= i('arrow-right') ?></span></a>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="sec soft">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Popular topics</span><h2>Quick answers</h2></div>
    <div class="grid g2">
      <?php foreach ([
        ['I forgot my password', 'Use “Forgot password” on the login page, or ask your institution’s administrator to reset it. For administrator accounts, contact EdusoftERP Support.', 'key'],
        ['A parent is not receiving alerts', 'Check that the parent’s mobile number is correct in the student profile, and that notifications are allowed for the app on their phone.', 'bell'],
        ['A fee receipt shows the wrong amount', 'Do not edit the receipt. An authorised user can cancel it with a reason and issue a corrected one; both remain in the audit trail.', 'wallet'],
        ['How do I export a report?', 'Most lists and reports have Excel and PDF export buttons. Exports respect your role’s permissions.', 'download'],
        ['How do I add a new staff member?', 'Create the staff record in HR, create a login and assign roles. See the roles guide.', 'user-plus'],
        ['Is our data backed up?', 'Yes. Cloud accounts are backed up daily. See Security & Compliance for details.', 'database'],
      ] as $q): ?>
        <div class="info"><span class="ico-box"><?= i($q[2]) ?></span><div><h3 style="font-size:1.05rem;margin-bottom:4px"><?= $q[0] ?></h3><p style="margin:0;color:var(--muted)"><?= $q[1] ?></p></div></div>
      <?php endforeach; ?>
    </div>
    <p class="center" style="margin-top:28px"><a class="link" href="<?= u('faq.html') ?>">See all frequently asked questions <?= i('arrow-right') ?></a></p>
  </div>
</section>

<section class="sec">
  <div class="wrap grid g3">
    <div class="card"><span class="ico-box"><?= i('phone') ?></span><h3>Call support</h3><p>Talk to our support team during office hours.</p><a class="link" href="tel:<?= $C['sup_tel'] ?>"><?= $C['sup_tel_txt'] ?></a></div>
    <div class="card"><span class="ico-box o"><?= i('whatsapp') ?></span><h3>WhatsApp</h3><p>Send a message with a screenshot of the issue.</p><a class="link" href="<?= $C['wa'] ?>" target="_blank" rel="noopener">Chat on WhatsApp <?= i('arrow-right') ?></a></div>
    <div class="card"><span class="ico-box"><?= i('headset') ?></span><h3>Support desk</h3><p>Support channels, hours and how to raise a ticket.</p><a class="link" href="<?= u('support.html') ?>">Go to Support <?= i('arrow-right') ?></a></div>
  </div>
</section>
<?= photo_split('tablet', 'Administrator reading a guide on a tablet', 'Learn at your pace', 'Guides for every role, on any device', 'Short, practical guides explain the concepts behind each module, so new staff can get productive quickly.', array (
  0 => 'Written for administrators, accountants and teachers',
  1 => 'Searchable from any page with Ctrl K',
  2 => 'Backed by phone, email and WhatsApp support',
), NULL, true ) ?>
<?= latest_posts(3, 'Learn more from the EdusoftERP blog') ?>
<?= cta('Still have a question?', 'Our team is happy to help — whether you are an existing customer or evaluating EdusoftERP.') ?>
