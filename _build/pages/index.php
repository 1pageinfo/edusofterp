<?php
$m = array_merge($m, [
  'title' => 'School, College & University ERP Software in India | EdusoftERP',
  'desc' => 'EdusoftERP is a cloud campus management ERP for schools, colleges, universities and coaching institutes — admissions, fees, attendance, exams, HR, transport and a parent mobile app. Trusted by 200+ institutions since 2010.',
  'nav' => 'home', 'preload' => 'assets/img/photos/hero-classroom-students.webp',
  'schema' => [[
    '@type' => 'SoftwareApplication', 'name' => 'EdusoftERP', 'applicationCategory' => 'EducationalApplication', 'operatingSystem' => 'Web, Android, iOS',
    'offers' => ['@type' => 'Offer', 'priceCurrency' => 'INR', 'price' => '0', 'description' => 'Custom quote based on institution size and modules'],
  ]],
]);
$logos = client_logos();
$t = testimonials();
?>
<section class="hs light" id="hero-slider" aria-roledescription="carousel" aria-label="EdusoftERP highlights">
  <div class="hs-bg" aria-hidden="true"><div class="hs-photos"><?= img('assets/img/photos/hero-classroom-students.webp', '', 1600, 1067, 'eager class="is-on"') ?><?= img('assets/img/photos/hero-finance-desk.webp', '', 1600, 1068, 'nolazy') ?><?= img('assets/img/photos/hero-tablet.webp', '', 1600, 1067, 'nolazy') ?><?= img('assets/img/photos/hero-classroom-desks.webp', '', 1600, 1067, 'nolazy') ?></div></div>
  <div class="wrap">
    <div class="hs-viewport" aria-live="polite">

      <!-- Slide 1: complete campus ERP -->
      <div class="hs-slide is-active" role="group" aria-roledescription="slide" aria-label="1 of 4">
        <div class="hs-copy">
          <span class="hs-kicker"><b>SINCE 2010</b> Trusted by 200+ institutions</span>
          <h1>One ERP to run your entire campus — <span class="hl-o">admission to alumni</span></h1>
          <p class="hs-lead">Admissions, fees, attendance, exams, HR, transport and parent communication in one secure cloud platform for schools, colleges, universities and coaching institutes.</p>
          <div class="btn-row">
            <a class="btn btn-accent" href="<?= u('demo-request.html') ?>">Book a Free Demo <?= i('arrow-right') ?></a>
            <a class="btn btn-outline" href="<?= u('features-of-edusofterp.html') ?>">Explore 50+ Modules</a>
          </div>
          <ul class="hs-ticks"><li><?= i('check') ?> Cloud or on-premise</li><li><?= i('check') ?> Android &amp; iOS apps</li><li><?= i('check') ?> Free data migration</li></ul>
        </div>
        <div class="hs-media">
          <?= dash_mock() ?>
          <div class="hs-float f1"><span class="ico o"><?= i('wallet') ?></span><span><b>₹4.8L collected today</b>Receipts sent automatically</span></div>
          <div class="hs-float f2"><span class="ico"><?= i('users') ?></span><span><b>1,458 students</b>One connected record</span></div>
        </div>
      </div>

      <!-- Slide 2: fees & finance -->
      <div class="hs-slide" role="group" aria-roledescription="slide" aria-label="2 of 4" aria-hidden="true">
        <div class="hs-copy">
          <span class="hs-kicker"><b>FEES</b> UPI · Cards · Net banking</span>
          <h2 class="hs-title">Collect fees online and <span class="hl-o">get paid on time</span></h2>
          <p class="hs-lead">Parents pay from the app in seconds. Receipts, ledgers and Tally update instantly, and automatic reminders cut overdue fees without a single phone call.</p>
          <div class="btn-row">
            <a class="btn btn-accent" href="<?= u('demo-request.html') ?>">See Fee Module <?= i('arrow-right') ?></a>
            <a class="btn btn-outline" href="<?= u('integrations.html') ?>">Payment Integrations</a>
          </div>
          <ul class="hs-ticks"><li><?= i('check') ?> Instalments &amp; concessions</li><li><?= i('check') ?> Auto reminders</li><li><?= i('check') ?> Tally sync</li></ul>
        </div>
        <div class="hs-media">
          <div class="ui-card">
            <div class="ui-head"><div><small>Fee collection · This week</small><b>₹18,42,500</b></div><span class="ui-chip up"><?= i('trending-up') ?> 18%</span></div>
            <div class="ui-bars" aria-hidden="true"><span style="--h:45%"></span><span style="--h:62%"></span><span style="--h:38%"></span><span style="--h:74%"></span><span style="--h:58%"></span><span style="--h:90%"></span><span style="--h:68%"></span></div>
            <div class="ui-days" aria-hidden="true"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
            <ul class="ui-list">
              <li><span class="av">AS</span><span><b>Aarav Sharma · Class VIII-B</b><small>Term 2 fee · UPI</small></span><span class="amt">₹12,500<em class="ok">Paid</em></span></li>
              <li><span class="av o">PK</span><span><b>Priya Kulkarni · Class V-A</b><small>Transport fee · Card</small></span><span class="amt">₹3,200<em class="ok">Paid</em></span></li>
              <li><span class="av">RM</span><span><b>Rohan Mehta · Class X-C</b><small>Instalment 3 due in 2 days</small></span><span class="amt">₹9,800<em class="due">Reminder sent</em></span></li>
            </ul>
            <div class="ui-foot"><span><?= i('whatsapp') ?> Receipts &amp; reminders sent on WhatsApp, SMS and email</span></div>
          </div>
        </div>
      </div>

      <!-- Slide 3: mobile apps -->
      <div class="hs-slide" role="group" aria-roledescription="slide" aria-label="3 of 4" aria-hidden="true">
        <div class="hs-copy">
          <span class="hs-kicker"><b>MOBILE APP</b> Parents · Teachers · Management</span>
          <h2 class="hs-title">Keep every parent <span class="hl-o">informed in real time</span></h2>
          <p class="hs-lead">Attendance alerts, homework, results, circulars and live bus tracking reach families instantly, while teachers mark attendance and enter marks from their phones.</p>
          <div class="btn-row">
            <a class="btn btn-accent" href="<?= u('mobile-app.html') ?>">Explore the App <?= i('arrow-right') ?></a>
            <a class="btn btn-outline" href="<?= $C['play'] ?>" target="_blank" rel="noopener"><?= i('google-play') ?> Google Play</a>
          </div>
          <ul class="hs-ticks"><li><?= i('check') ?> Android &amp; iOS</li><li><?= i('check') ?> Your school branding</li><li><?= i('check') ?> Push, SMS &amp; WhatsApp</li></ul>
        </div>
        <div class="hs-media">
          <div class="ui-card tch" aria-label="Sample teacher app attendance screen">
            <div class="ui-head"><div><small>Teacher app · Class VIII-B</small><b>Mark attendance</b></div><span class="ui-chip up">32 / 34 present</span></div>
            <ul class="tch-list">
              <li><span class="av">AS</span><span>Aarav Sharma</span><em class="p">P</em><em>A</em></li>
              <li><span class="av o">AJ</span><span>Ananya Joshi</span><em class="p">P</em><em>A</em></li>
              <li><span class="av">KP</span><span>Kabir Patel</span><em>P</em><em class="a">A</em></li>
              <li><span class="av o">MI</span><span>Meera Iyer</span><em class="p">P</em><em>A</em></li>
            </ul>
            <span class="tch-btn"><?= i('bell') ?> Submit &amp; notify parents</span>
          </div>
          <div class="phone" aria-label="Sample parent app notifications">
            <div class="phone-top"><b>EdusoftERP</b><small>Parent app</small></div>
            <div class="note"><span class="ico"><?= i('clipboard-check') ?></span><span><b>Aarav marked present</b><small>08:02 AM · Class VIII-B</small></span></div>
            <div class="note"><span class="ico o"><?= i('wallet') ?></span><span><b>Fee receipt ₹12,500</b><small>Paid via UPI</small></span></div>
            <div class="note"><span class="ico"><?= i('award') ?></span><span><b>Unit test results out</b><small>Maths 92 · Science 88</small></span></div>
            <div class="note"><span class="ico o"><?= i('bus') ?></span><span><b>Bus 4 is 5 min away</b><small>Live GPS tracking</small></span></div>
          </div>
        </div>
      </div>

      <!-- Slide 4: smart attendance & devices -->
      <div class="hs-slide" role="group" aria-roledescription="slide" aria-label="4 of 4" aria-hidden="true">
        <div class="hs-copy">
          <span class="hs-kicker"><b>SMART CAMPUS</b> RFID · Biometric · GPS</span>
          <h2 class="hs-title">Attendance that <span class="hl-o">marks itself</span></h2>
          <p class="hs-lead">RFID gates and biometric readers feed attendance straight into EdusoftERP. Parents are alerted in seconds and payroll picks up staff hours automatically.</p>
          <div class="btn-row">
            <a class="btn btn-accent" href="<?= u('devices.html') ?>">View Devices <?= i('arrow-right') ?></a>
            <a class="btn btn-outline" href="<?= u('contact-us.html') ?>">Get a Quote</a>
          </div>
          <ul class="hs-ticks"><li><?= i('check') ?> Supplied &amp; installed</li><li><?= i('check') ?> Works offline</li><li><?= i('check') ?> Linked to payroll</li></ul>
        </div>
        <div class="hs-media">
          <div class="ui-card">
            <div class="ui-head"><div><small>Today’s attendance</small><b>Students</b></div><span class="ui-chip">Live</span></div>
            <div class="att">
              <div class="ring" style="--p:96" aria-label="96 percent present"><b>96%</b><small>present</small></div>
              <ul class="att-rows">
                <li><span>Pre-primary</span><i style="--w:98%"></i><b>98%</b></li>
                <li><span>Primary</span><i style="--w:97%"></i><b>97%</b></li>
                <li><span>Secondary</span><i style="--w:95%"></i><b>95%</b></li>
                <li><span>Staff</span><i style="--w:99%"></i><b>99%</b></li>
              </ul>
            </div>
            <div class="ui-foot"><span><?= i('bell') ?> 42 absence alerts sent to parents</span></div>
          </div>
          <div class="hs-float f2 dev"><?= img('assets/img/devices/rfid-biometric.webp', 'RFID biometric attendance reader', 600, 450, 'nolazy') ?><span><b>Gate reader synced</b>2 seconds ago</span></div>
        </div>
      </div>
    </div>

    <div class="hs-trustrow"><?= proof_line() ?><?= trust_strip('', 3) ?></div>

    <div class="hs-nav" role="tablist" aria-label="Choose a slide">
      <?php foreach ([['layers', 'Complete ERP'], ['wallet', 'Online Fees'], ['smartphone', 'Mobile App'], ['fingerprint', 'Smart Attendance']] as $k => $tab): ?>
        <button class="hs-tab<?= $k ? '' : ' is-active' ?>" role="tab" aria-selected="<?= $k ? 'false' : 'true' ?>" data-go="<?= $k ?>"><?= i($tab[0]) ?><span><?= $tab[1] ?></span><em class="hs-prog"></em></button>
      <?php endforeach; ?>
      <div class="hs-arrows">
        <button class="hs-arrow" data-dir="-1" aria-label="Previous slide"><?= i('arrow-right', 'flip') ?></button>
        <button class="hs-arrow" data-dir="1" aria-label="Next slide"><?= i('arrow-right') ?></button>
      </div>
    </div>
  </div>
</section>

<div class="wrap stats-band">
  <div class="stats">
    <div class="stat"><b>200<span>+</span></b><small>Institutions served</small></div>
    <div class="stat"><b>15<span>+</span></b><small>Years in education ERP</small></div>
    <div class="stat"><b>50<span>+</span></b><small>Integrated modules</small></div>
    <div class="stat"><b>40<span>+</span></b><small>ERP specialists</small></div>
  </div>
</div>

<section class="sec-sm">
  <div class="wrap">
    <p class="logos-title">Trusted by schools, colleges and universities across India</p>
    <div class="marquee" aria-label="Client logos"><div class="marquee-track">
      <?php foreach (array_merge(array_slice($logos, 0, 24), array_slice($logos, 0, 24)) as $k => $id) echo img("assets/img/clients/$id.webp", $k < 24 ? 'EdusoftERP client institution logo' : '', 84, 84); ?>
    </div></div>
  </div>
</section>

<section class="sec soft">
  <div class="wrap">
    <div class="head">
      <span class="eyebrow">Our Products</span>
      <h2>Built for every kind of <span class="hl">educational institution</span></h2>
      <p class="lead">One platform, tailored to how your institution actually works.</p>
    </div>
    <div class="grid g4">
      <a class="prod" href="<?= u('school-erp-of-edusofterp.html') ?>"><div class="pimg"><?= prod_art('school', 'School ERP illustration') ?></div><div class="pbody"><span class="tag">Schools</span><h3>School ERP</h3><p>Pre-primary to Class XII — CBSE, ICSE, IB and State Board ready.</p><span class="link">Learn more <?= i('arrow-right') ?></span></div></a>
      <a class="prod" href="<?= u('college-erp-of-edusofterp.html') ?>"><div class="pimg"><?= prod_art('college', 'College ERP illustration') ?></div><div class="pbody"><span class="tag">Colleges</span><h3>College ERP</h3><p>Junior, degree, engineering, medical, law and professional colleges.</p><span class="link">Learn more <?= i('arrow-right') ?></span></div></a>
      <a class="prod" href="<?= u('university-erp-of-edusofterp.html') ?>"><div class="pimg"><?= prod_art('university', 'University ERP illustration') ?></div><div class="pbody"><span class="tag">Universities</span><h3>University ERP</h3><p>Multi-faculty, multi-campus administration with affiliation support.</p><span class="link">Learn more <?= i('arrow-right') ?></span></div></a>
      <a class="prod" href="<?= u('coaching-institute-erp.html') ?>"><div class="pimg"><?= prod_art('coaching', 'Coaching institute ERP illustration') ?></div><div class="pbody"><span class="tag o">Institutes</span><h3>Coaching Institute ERP</h3><p>Batches, test series, fee instalments and multi-branch control.</p><span class="link">Learn more <?= i('arrow-right') ?></span></div></a>
    </div>
  </div>
</section>

<?= photo_mosaic() ?>
<?= bento() ?>

<section class="sec">
  <div class="wrap">
    <div class="head">
      <span class="eyebrow">Features &amp; Modules</span>
      <h2>Everything your institution needs, <span class="hl">already connected</span></h2>
      <p class="lead">Start with the modules you need today and switch on more as you grow. Every module shares one database, so data is entered once and used everywhere.</p>
    </div>
    <div class="mods">
      <?php foreach (['user-plus' => 'Online Admission', 'wallet' => 'Fee Collection', 'clipboard-check' => 'Student Attendance', 'award' => 'Exam & Report Cards', 'clock' => 'Timetable', 'monitor' => 'Online Exams', 'rupee' => 'Accounts & Tally', 'credit-card' => 'HR & Payroll', 'bus' => 'Transport & GPS', 'book' => 'Library', 'building' => 'Hostel', 'file-text' => 'Certificates', 'id-card' => 'ID Cards', 'door' => 'Visitor Management', 'package' => 'Inventory & Assets', 'bell' => 'SMS, Email & App Alerts'] as $ic => $n): ?>
        <div class="mod"><?= i($ic) ?> <?= $n ?></div>
      <?php endforeach; ?>
    </div>
    <p class="center" style="margin-top:32px"><a class="btn btn-brand" href="<?= u('features-of-edusofterp.html') ?>">See all 50+ modules <?= i('arrow-right') ?></a></p>
  </div>
</section>

<?= solutions_tabs() ?>

<section class="sec tint">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Why EdusoftERP</span>
      <h2>Less paperwork. Fewer errors. <span class="hl-o">More time for teaching.</span></h2>
      <p class="lead">Institutions move to EdusoftERP to stop juggling registers, spreadsheets and disconnected apps.</p>
      <div class="grid g2" style="margin-top:28px">
        <div class="mini"><span class="ico-box"><?= i('cloud') ?></span><div><h3>Access anywhere</h3><p>Secure cloud access, 24×7, from any device.</p></div></div>
        <div class="mini"><span class="ico-box o"><?= i('zap') ?></span><div><h3>Save hours daily</h3><p>Automate attendance, fees, reports and reminders.</p></div></div>
        <div class="mini"><span class="ico-box o"><?= i('check') ?></span><div><h3>Accurate records</h3><p>Data entered once, so marks and fees always match.</p></div></div>
        <div class="mini"><span class="ico-box"><?= i('shield') ?></span><div><h3>Secure by design</h3><p>Encryption, role-based access and daily backups.</p></div></div>
      </div>
    </div>
    <div><?= portal_mock() ?></div>
  </div>
</section>

<?= role_switcher() ?>

<section class="sec soft">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Integrations</span>
      <h2>Works with the tools and devices <span class="hl">you already use</span></h2>
      <p class="lead">Connect payments, messaging, accounting and campus hardware so information flows without re-typing.</p>
      <div class="chips" style="margin:24px 0 28px">
        <?php foreach (integrations() as $x) echo '<span class="chip">' . i($x[0]) . $x[1] . '</span>'; ?>
      </div>
      <a class="link" href="<?= u('integrations.html') ?>">How integrations work <?= i('arrow-right') ?></a>
    </div>
    <div class="grid g2">
      <a class="card hov" href="<?= u('devices.html') ?>"><span class="ico-box solid"><?= i('fingerprint') ?></span><h3>RFID &amp; Biometric</h3><p>Touch-free attendance for students and staff.</p></a>
      <a class="card hov" href="<?= u('devices.html') ?>"><span class="ico-box solid o"><?= i('navigation') ?></span><h3>GPS Bus Tracking</h3><p>Live vehicle location for parents and transport.</p></a>
      <a class="card hov" href="<?= u('integrations.html') ?>"><span class="ico-box solid o"><?= i('credit-card') ?></span><h3>Online Fee Payment</h3><p>UPI, cards and net banking, reconciled automatically.</p></a>
      <a class="card hov" href="<?= u('integrations.html') ?>"><span class="ico-box solid"><?= i('rupee') ?></span><h3>Tally Sync</h3><p>Accounts stay in step with your auditor.</p></a>
    </div>
  </div>
</section>

<?= compare_section(false) ?>

<section class="sec soft">
  <div class="wrap">
    <div class="head">
      <span class="eyebrow">How it works</span>
      <h2>Go live in weeks, <span class="hl">not months</span></h2>
    </div>
    <div class="steps">
      <div class="step"><h3>Free demo</h3><p>We understand your processes and show you EdusoftERP on real scenarios.</p></div>
      <div class="step"><h3>Configuration</h3><p>Fee structures, classes, exams and roles are set up to match your institution.</p></div>
      <div class="step"><h3>Data migration</h3><p>We import your existing student, staff and fee data from Excel or old software.</p></div>
      <div class="step"><h3>Training &amp; go-live</h3><p>On-site or online training for every department, with ongoing support.</p></div>
    </div>
    <p class="center" style="margin-top:32px"><a class="link" href="<?= u('implementation.html') ?>">See the full implementation plan <?= i('arrow-right') ?></a></p>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="head">
      <span class="eyebrow">Testimonials</span>
      <h2>What our clients say</h2>
    </div>
    <div class="grid g3">
      <?php foreach ([$t[0], $t[2], $t[6]] as $x) echo tcard($x); ?>
    </div>
    <p class="center" style="margin-top:32px"><a class="link" href="<?= u('testimonials.html') ?>">Read more client stories <?= i('arrow-right') ?></a></p>
  </div>
</section>

<?= trust_section() ?>
<?= security_band() ?>
<?= latest_posts(3, 'Guides and insights for education leaders') ?>

<section class="sec">
  <div class="wrap narrow">
    <div class="head"><span class="eyebrow">FAQs</span><h2>Common questions</h2></div>
    <?php $fq = [
      'Who can use EdusoftERP?' => 'Pre-schools, K-12 schools (CBSE, ICSE, IB and State Boards), junior and degree colleges, engineering, medical and law colleges, universities, and coaching or training institutes.',
      'Is EdusoftERP cloud-based or installed on our server?' => 'Both. Most institutions choose our secure cloud hosting so there is nothing to install, but EdusoftERP can also be deployed on your own server.',
      'Can you move our existing data into EdusoftERP?' => 'Yes. Our team migrates student, staff, fee and academic data from Excel or your previous software as part of onboarding.',
      'How much does EdusoftERP cost?' => 'Pricing depends on the number of students and the modules you choose. <a href="' . u('edusofterp-pricing.html') . '">See our pricing plans</a> or request a tailored quote.',
    ]; echo faq($fq); $m['schema'][] = faq_schema($fq); ?>
  </div>
</section>

<?= cta('Ready to modernise your institution?') ?>
