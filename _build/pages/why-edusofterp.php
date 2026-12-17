<?php
$m = array_merge($m, [
  'title' => 'Why EdusoftERP – The Integrated ERP Built for Indian Education | EdusoftERP',
  'desc' => 'Why 200+ institutions choose EdusoftERP: one connected student record, configurable to your board and fee rules, mobile apps for every role, local support since 2010 and privacy by design.',
  'nav' => 'solutions',
]);
$faqs = array_column([
  ['How is EdusoftERP different from a generic ERP?', 'EdusoftERP is built only for education. Concepts such as academic years, sections, fee instalments, report cards, transfer certificates and parent apps are part of the product, not custom add-ons.'],
  ['Can EdusoftERP match our exact fee and exam rules?', 'Yes. Fee heads, instalments, concessions, late fees, grading scales and report-card layouts are configured to your institution during implementation.'],
  ['Do we need our own servers?', 'No. Most institutions use our cloud hosting. On-premise deployment is available for institutions that require it.'],
  ['What if we already use another software?', 'We migrate your data from spreadsheets or your previous software as part of implementation, and verify it with your office before go-live.'],
], 1, 0);
$m['schema'] = [faq_schema($faqs)];
echo phero('Why institutions choose <span class="hl-o">EdusoftERP</span>', 'Since 2010, we have built one thing: software that helps Indian schools, colleges and universities run better. Here is what makes the difference.', ['Solutions' => null, 'Why EdusoftERP' => null],
  '<a class="btn btn-accent" href="' . u('demo-request.html') . '">Book a Free Demo ' . i('arrow-right') . '</a><a class="btn btn-outline-light" href="' . u('implementation.html') . '">How implementation works</a>');
?>
<section class="sec">
  <div class="wrap">
    <?= metrics([['200<span>+</span>', 'Institutions using EdusoftERP across India'], ['15<span>+</span>', 'Years focused only on education software'], ['50<span>+</span>', 'Modules on one connected platform'], ['4', 'Weeks for a typical school to go live']]) ?>
  </div>
</section>

<section class="sec soft art">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Six reasons</span><h2>What sets EdusoftERP apart</h2></div>
    <div class="grid g3">
      <?php foreach ([
        ['layers', 'One connected record', 'Admissions, fees, attendance, exams, transport, library and HR share one student and staff record. Data is entered once and is consistent everywhere.'],
        ['sliders', 'Configured, not compromised', 'Your boards, fee rules, grading and certificate formats are configured to match how you work — without custom code that breaks on updates.'],
        ['smartphone', 'Apps people actually use', 'Simple parent, teacher, student and management apps on Android and iOS, in your institution’s branding.'],
        ['handshake', 'Implementation included', 'Configuration, data migration and role-wise training are part of every project, with a named implementation contact.'],
        ['headset', 'Local, responsive support', 'A support team in Mumbai that understands Indian institutions, reachable by phone, email and WhatsApp.'],
        ['shield', 'Privacy by design', 'Role-based access, audit trails, encrypted connections and daily backups, with processes aligned to the DPDP Act 2023.'],
      ] as $k => $x): ?>
        <div class="card"><span class="ico-box<?= $k % 2 ? ' o' : '' ?>"><?= i($x[0]) ?></span><h3><?= $x[1] ?></h3><p><?= $x[2] ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Compare</span><h2>EdusoftERP vs. registers, spreadsheets and point apps</h2><p class="lead">Most institutions start with a mix of paper, Excel and a few disconnected apps. Here is what changes.</p></div>
    <?= compare_table() ?>
  </div>
</section>

<?= role_switcher() ?>

<section class="sec soft">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Return on investment</span>
      <h2>Where the time and money come back</h2>
      <p class="lead">The benefits of an ERP are practical and measurable. These are the areas institutions typically see change first.</p>
      <ul class="checks" style="margin-top:22px">
        <li><span><b>Fee collection</b> — online payment and automatic reminders reduce overdue fees and counter queues.</span></li>
        <li><span><b>Office workload</b> — certificates, ID cards and reports in one click instead of manual preparation.</span></li>
        <li><span><b>Teacher time</b> — attendance in under a minute and report cards that calculate themselves.</span></li>
        <li><span><b>Parent trust</b> — instant, accurate updates reduce phone calls and complaints.</span></li>
        <li><span><b>Leadership visibility</b> — live dashboards instead of waiting for month-end reports.</span></li>
      </ul>
    </div>
    <div class="ph-frame"><?= photo('library', 'Student studying in a library') ?><div class="ph-stat"><span class="ico-box o"><?= i('zap') ?></span><span><b>Hours saved</b><small>every week, in every office</small></span></div></div>
  </div>
</section>

<?= security_band() ?>
<?= trust_section() ?>
<?= testimonial_strip() ?>
<section class="sec soft"><div class="wrap narrow"><div class="head"><span class="eyebrow">FAQs</span><h2>Questions about choosing EdusoftERP</h2></div><?= faq($faqs) ?></div></section>
<?= cta() ?>
