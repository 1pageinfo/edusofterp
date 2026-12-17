<?php
$m = array_merge($m, [
  'title' => 'Book a Free Demo of EdusoftERP',
  'desc' => 'Book a free, personalised demo of EdusoftERP school, college and university ERP. See admissions, fees, attendance, exams and the mobile app working for your institution.',
  'nav' => '',
]);
echo phero('Book your <span class="hl-o">free, personalised</span> demo',
  'Spend 30–45 minutes with an EdusoftERP expert, online or at your campus, and see exactly how the platform would work for your institution.',
  ['Book a Demo' => null]);
?>
<section class="sec">
  <div class="wrap split" style="align-items:start">
    <div>
      <span class="eyebrow">What to expect</span>
      <h2>A demo built around <span class="hl">your institution</span></h2>
      <ul class="checks" style="margin:20px 0 32px">
        <li>A walkthrough of the modules that matter to you</li>
        <li>Live examples of fee collection, attendance and report cards</li>
        <li>A look at the parent, teacher and management apps</li>
        <li>Answers on data migration, training and timelines</li>
        <li>A clear, no-obligation quotation</li>
      </ul>
      <div class="info-list">
        <div class="info"><span class="ico-box"><?= i('phone') ?></span><div><h3>Prefer to call?</h3><p><a href="tel:<?= $C['sales_tel'] ?>"><?= $C['sales_tel_txt'] ?></a> · Mon–Sat, 10 am – 7 pm</p></div></div>
        <div class="info"><span class="ico-box o"><?= i('monitor') ?></span><div><h3>Explore on your own</h3><p>Existing users can <a href="<?= $C['login'] ?>" rel="noopener">log in here</a>.</p></div></div>
      </div>
    </div>
    <div class="form-card"><h3>Request a demo</h3><?= enquiry_form('Demo request', 'd') ?></div>
  </div>
</section>
<section class="sec soft"><div class="wrap split" style="align-items:start"><div><span class="eyebrow">What happens next</span><h2>From your demo to go-live</h2><p class="lead">A clear, no-pressure process. You decide at every step.</p></div><?= timeline([['Within 1 working day', 'We call you back', 'A product specialist confirms your requirements and a convenient time.'], ['Demo day', 'Personalised 30–45 minute demo', 'Online or at your campus, built around your fee rules, exams and workflows.'], ['After the demo', 'Tailored proposal', 'Module list, implementation plan and transparent pricing in writing.'], ['On approval', 'Implementation begins', 'Configuration, data migration and training — most schools go live in about four weeks.']]) ?></div></section>
<?= photo_split('classroom-desks', 'Students working at desks in a school classroom', 'Your demo', 'See EdusoftERP with your own scenarios', 'Tell us your board, fee structure and biggest pain points. Your demo will focus on exactly those — not a generic slideshow.', array (
  0 => 'Online or at your campus',
  1 => '30–45 minutes, no obligation',
  2 => 'Bring your accountant and a teacher',
), array (
  0 => 'play',
  1 => 'Personalised demo',
  2 => 'built around your institution',
) ) ?>
<?= testimonial_strip('Institutions that saw the demo and switched') ?>
