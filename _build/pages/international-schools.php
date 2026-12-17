<?php
$m = array_merge($m, [
  'title' => 'ERP for International Schools – IB, Cambridge & Multi-Curriculum | EdusoftERP',
  'desc' => 'EdusoftERP for international and multi-curriculum schools: configurable assessment for IB, Cambridge and national boards, multi-currency fees, global parent communication and secure cloud hosting.',
  'nav' => 'solutions',
]);
$faqs = array_column([
  ['Does EdusoftERP support IB and Cambridge assessment?', 'EdusoftERP’s assessment engine is configurable, so criteria-based, grade-based and percentage-based schemes can be set up for each programme. We review your exact assessment and reporting requirements during the demo and confirm what is configured as standard.'],
  ['Can one school run more than one curriculum?', 'Yes. Different programmes or boards can run side by side, each with its own grading, report-card layout and timetable.'],
  ['Can fees be collected in more than one currency?', 'Fee structures can be defined per programme and category. Multi-currency collection depends on your payment gateway; we will confirm the options for your setup.'],
  ['Is the parent app available in English for overseas families?', 'Yes. The apps are in English and work anywhere with an internet connection.'],
], 1, 0);
$m['schema'] = [faq_schema($faqs)];
echo phero('ERP for <span class="hl-o">international</span> and multi-curriculum schools', 'Run IB, Cambridge and national board programmes side by side, with assessment, fees and communication configured for each.', ['Solutions' => null, 'International schools' => null],
  '<a class="btn btn-accent" href="' . u('demo-request.html') . '">Book a Demo ' . i('arrow-right') . '</a><a class="btn btn-outline-light" href="' . u('school-erp-of-edusofterp.html') . '">School ERP overview</a>');
?>
<section class="sec-sm soft"><div class="wrap"><p class="logos-title">Configured for programmes such as</p><div class="chips" style="justify-content:center">
  <?php foreach (['IB PYP · MYP · DP', 'Cambridge Primary · Lower Secondary · IGCSE · A Level', 'CBSE', 'ICSE / ISC', 'State Boards', 'Early years & Montessori'] as $c) echo '<span class="chip">' . i('check') . $c . '</span>'; ?>
</div></div></section>

<section class="sec">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Multi-curriculum</span>
      <h2>Every programme, its own rules, one platform</h2>
      <p class="lead">International schools rarely fit a single template. EdusoftERP lets each programme keep its own assessment and reporting while sharing one student record, fee ledger and parent app.</p>
      <ul class="checks" style="margin-top:22px">
        <li>Criteria-based, grade-based or percentage assessment per programme</li>
        <li>Descriptive, narrative and rubric-based report cards</li>
        <li>Separate timetables, subjects and electives by programme</li>
        <li>Student portfolios with documents and achievements</li>
      </ul>
    </div>
    <div class="ill-box"><?= prod_art('university', 'International school campus') ?></div>
  </div>
</section>

<section class="sec soft art">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Built for global families</span><h2>What international schools use most</h2></div>
    <div class="grid g3">
      <?php foreach ([
        ['globe', 'Global admissions', 'Online applications with document upload, previous-school records, entrance assessments and seat offers by email.'],
        ['rupee', 'Flexible fee structures', 'Programme-wise fees, deposits, instalments and sibling discounts, with online payment and receipts by email.'],
        ['message', 'Parent communication', 'App notifications, email and SMS, with newsletters, circulars and one-to-one messages with teachers.'],
        ['award', 'Portfolios & reports', 'Narrative comments, rubrics, criteria and achievements in report cards parents understand.'],
        ['heart-pulse', 'Pastoral & health', 'Medical notes, allergies, counselling records and incident logs with restricted access.'],
        ['shield', 'Data protection', 'Role-based access, audit trails, encrypted connections and daily backups.'],
      ] as $k => $x): ?>
        <div class="card"><span class="ico-box<?= $k % 2 ? ' o' : '' ?>"><?= i($x[0]) ?></span><h3><?= $x[1] ?></h3><p><?= $x[2] ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= photo_split('students-laptop', 'Group of students working together around a laptop', 'Global classrooms', 'Collaboration, portfolios and progress in one place', 'Students build portfolios, teachers record criteria-based assessment and families follow progress from anywhere in the world.', array (
  0 => 'Narrative and rubric-based reports',
  1 => 'Portfolios with documents and achievements',
  2 => 'Communication in English for global families',
), array (
  0 => 'globe',
  1 => 'Parents everywhere',
  2 => 'one app, any timezone',
) ) ?>
<?= role_switcher() ?>
<?= security_band() ?>
<section class="sec soft"><div class="wrap narrow"><div class="head"><span class="eyebrow">FAQs</span><h2>International school questions</h2></div><?= faq($faqs) ?></div></section>
<?= cta('See EdusoftERP configured for your programmes', 'Share your curriculum mix and report-card samples. We will demo EdusoftERP set up the way your school works.') ?>
