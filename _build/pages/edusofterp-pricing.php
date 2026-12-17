<?php
$faq = [
  'How is EdusoftERP priced?' => 'Pricing is based on the number of students and the modules you choose. Cloud plans are billed annually; on-premise licences are a one-time fee with an annual support contract. All prices are quoted in Indian Rupees and are subject to GST.',
  'Is there a setup or implementation fee?' => 'Implementation, configuration, data migration and training are included in most plans. Any one-time fee is shown clearly in your quotation before you sign.',
  'Can we start with a few modules and add more later?' => 'Yes. Start with the essentials and switch on additional modules at any time; you only pay for what you use.',
  'Do you offer a refund?' => 'First-time subscribers can request a refund within 7 days of their first payment, as set out in our <a href="' . u('refund-cancellation-policy.html') . '">Refund &amp; Cancellation Policy</a>.',
  'Are SMS and WhatsApp messages included?' => 'Messaging is billed on usage through your chosen gateway. We help you set up DLT-registered templates and recommend cost-effective packs.',
];
$m = array_merge($m, [
  'title' => 'EdusoftERP Pricing – School, College & University ERP Plans',
  'desc' => 'Affordable EdusoftERP plans for schools, colleges, universities and coaching institutes. Pay per student on the cloud or choose an on-premise licence. Get a free, tailored quote.',
  'nav' => 'pricing',
  'schema' => [faq_schema($faq)],
]);
echo phero('Simple, transparent pricing that <span class="hl-o">fits your institution</span>',
  'Every institution is different, so we price on your student strength and the modules you need — with no hidden charges. Request a quote and get a clear proposal within one working day.',
  ['Pricing' => null]);
$plans = [
  ['Essential', 'For small schools and pre-schools getting started', 'Per student / year', false, ['Enquiry & admission', 'Fee collection & receipts', 'Student attendance', 'Exams & report cards', 'Parent mobile app', 'SMS & email alerts', 'Email & phone support']],
  ['Professional', 'For growing schools and colleges', 'Per student / year', true, ['Everything in Essential', 'Online fee payment gateway', 'Timetable, certificates & ID cards', 'Transport, library & hostel', 'HR, staff attendance & payroll', 'Accounts with Tally integration', 'Teacher & management apps', 'Priority support & training']],
  ['Enterprise', 'For universities, groups and multi-campus institutions', 'Custom quote', false, ['Everything in Professional', 'Multi-campus & multi-branch', 'Affiliated college management', 'On-premise deployment option', 'Custom reports & workflows', 'APIs and third-party integrations', 'Dedicated account manager']],
];
?>
<section class="sec">
  <div class="wrap">
    <div class="grid g3">
      <?php foreach ($plans as $p): ?>
        <div class="plan<?= $p[3] ? ' pop' : '' ?>">
          <?= $p[3] ? '<span class="badge">Most popular</span>' : '' ?>
          <h3><?= $p[0] ?></h3><p style="color:var(--muted);margin:0"><?= $p[1] ?></p>
          <div class="price"><b>Get a quote</b><?= $p[2] ?></div>
          <ul class="checks"><?php foreach ($p[4] as $f) echo "<li>$f</li>"; ?></ul>
          <a class="btn <?= $p[3] ? 'btn-accent' : 'btn-ghost' ?>" href="<?= u('demo-request.html') ?>">Request Pricing</a>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="center form-note" style="margin-top:24px">All prices are in Indian Rupees (INR) and exclusive of GST. Payment gateway, SMS and WhatsApp charges are billed on actual usage.</p>
  </div>
</section>
<section class="sec soft">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Deployment options</span><h2>Cloud or on-premise — <span class="hl">your choice</span></h2></div>
    <div class="table-wrap"><table>
      <thead><tr><th></th><th>Cloud subscription</th><th>On-premise licence</th></tr></thead>
      <tbody>
        <tr><td>Billing</td><td>Annual, per student</td><td>One-time licence + annual support</td></tr>
        <tr><td>Hosting, security updates &amp; backups</td><td class="y">Included</td><td>Managed by your IT team</td></tr>
        <tr><td>Access from anywhere</td><td class="y">Yes</td><td>As configured on your network</td></tr>
        <tr><td>Mobile apps</td><td class="y">Included</td><td class="y">Included</td></tr>
        <tr><td>Implementation &amp; training</td><td class="y">Included</td><td class="y">Included</td></tr>
        <tr><td>Best for</td><td>Most schools, colleges and institutes</td><td>Universities and groups with their own data centre</td></tr>
      </tbody>
    </table></div>
  </div>
</section>
<section class="sec">
  <div class="wrap narrow"><div class="head"><span class="eyebrow">FAQs</span><h2>Pricing questions</h2></div><?= faq($faq) ?></div>
</section>
<section class="sec soft"><div class="wrap split" style="align-items:start"><div><span class="eyebrow">Included in every plan</span><h2>Implementation is part of the price</h2><p class="lead">Configuration, data migration, role-wise training and go-live support are included — no surprise onboarding fees.</p><p><a class="link" href="<?= u('implementation.html') ?>">How implementation works <?= i('arrow-right') ?></a></p></div><?= timeline(onboarding_steps()) ?></div></section>
<?= photo_split('accounts', 'Person reviewing accounts with a calculator', 'Transparent pricing', 'Know your total cost before you sign', 'Pricing depends on your student strength and the modules you choose. We share a written, itemised quote — including implementation, SMS and hardware if needed.', array (
  0 => 'No hidden onboarding fees',
  1 => 'Start small, add modules later',
  2 => 'Annual or multi-year plans',
), NULL, false ) ?>
<?= compare_section(false) ?>
<?= cta('Get a tailored quote in one working day') ?>
