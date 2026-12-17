<?php
$groups = [
  'Product' => [
    'What is EdusoftERP?' => 'EdusoftERP is a complete campus management system (education ERP) that brings admissions, attendance, academics, examinations, fees, accounts, HR, transport, hostel, library and communication into one platform, with mobile apps for management, teachers, parents and students.',
    'Who is EdusoftERP for?' => 'Pre-schools, K-12 schools, junior and degree colleges, professional colleges, universities and coaching or training institutes.',
    'Do we have to buy every module?' => 'No. Choose the modules you need now and add more later.',
    'Can EdusoftERP be customised for our institution?' => 'Yes. Fee structures, report-card formats, certificates, roles and workflows are configured for you, and custom reports can be developed on request.',
    'Is there a mobile app?' => 'Yes — on Android and iOS, with dedicated views for management, teachers, parents and students. See the <a href="' . u('mobile-app.html') . '">mobile app page</a>.',
  ],
  'Implementation & support' => [
    'How long does implementation take?' => 'A typical school goes live in two to four weeks, depending on modules and data readiness. Larger colleges and universities are rolled out in planned phases.',
    'Will you migrate our existing data?' => 'Yes. We import student, staff, fee and academic data from Excel or your previous software.',
    'Do you train our staff?' => 'Yes. Training for every department is included, on-site or online, and refresher sessions are available.',
    'How do we get support?' => 'By phone, email, WhatsApp or a support ticket. See <a href="' . u('support.html') . '">Help &amp; Support</a>.',
  ],
  'Security & data' => [
    'Where is our data stored?' => 'On secure cloud servers with encryption, access controls and daily backups — or on your own server if you choose on-premise deployment.',
    'Who owns the data?' => 'Your institution does. We process it only to provide the service, and you can export it at any time. See our <a href="' . u('policy-privacy.html') . '">Privacy Policy</a>.',
    'How do you protect children’s data?' => 'Student data is processed only for the institution’s educational and administrative purposes, under the institution’s instructions and in line with the Digital Personal Data Protection Act, 2023. We never use it for advertising.',
  ],
  'Pricing & billing' => [
    'How much does EdusoftERP cost?' => 'Pricing depends on student strength and modules. See <a href="' . u('edusofterp-pricing.html') . '">Pricing</a> or request a quote.',
    'Which payment methods do you accept?' => 'Bank transfer (NEFT/RTGS/IMPS), UPI, cheque and online payment. GST invoices are issued for every payment.',
    'What is your refund policy?' => 'First-time subscribers may request a refund within 7 days of the first payment. See the <a href="' . u('refund-cancellation-policy.html') . '">Refund &amp; Cancellation Policy</a>.',
  ],
];
$all = array_merge(...array_values($groups));
$m = array_merge($m, [
  'title' => 'Frequently Asked Questions | EdusoftERP',
  'desc' => 'Answers to common questions about EdusoftERP: modules, mobile apps, implementation, data migration, training, security, pricing and refunds.',
  'nav' => 'resources',
  'schema' => [faq_schema($all)],
]);
echo phero('Frequently asked <span class="hl-o">questions</span>', 'Can’t find your answer? <a href="' . u('contact-us.html') . '" style="color:#fff;text-decoration:underline">Contact our team</a>.', ['Resources' => null, 'FAQs' => null]);
?>
<section class="sec">
  <div class="wrap narrow">
    <?php foreach ($groups as $g => $items): ?>
      <h2 style="font-size:1.35rem;margin:40px 0 16px"><?= $g ?></h2>
      <?= faq($items) ?>
    <?php endforeach; ?>
  </div>
</section>
<?= cta() ?>
