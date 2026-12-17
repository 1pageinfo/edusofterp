<?php
$m = array_merge($m, [
  'title' => 'About EdusoftERP – Education ERP Experts Since 2010',
  'desc' => 'EdusoftERP, a product of Robonic Infotech, Mumbai, has built campus management software for schools, colleges and universities since 2010. Meet our founder, vision and team.',
  'nav' => 'about',
]);
echo phero('We help institutions spend less time on administration and <span class="hl-o">more on education</span>',
  'EdusoftERP — “A Next Level Technocognos” — is a complete campus management platform built in Mumbai and trusted by more than 200 institutions.',
  ['About Us' => null]);
?>
<section class="sec">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Who we are</span>
      <h2>Education technology built on <span class="hl">15+ years</span> of listening to institutions</h2>
      <p>EdusoftERP is a cloud-based campus management system for schools, colleges, universities and training institutes. It brings admissions, attendance, academics, examinations, finance, HR, transport and communication into one secure system, with mobile apps for everyone on campus.</p>
      <p>Since 2010 we have worked side by side with principals, administrators and teachers. Much of EdusoftERP was shaped by their requests, which is why it fits the way Indian institutions actually work, from fee concessions to board-specific report cards.</p>
      <p>We have never relied on outside investors, so our priorities stay with our customers: dependable software, honest pricing and support that picks up the phone. EdusoftERP is a product of <a href="<?= $C['company_url'] ?>" target="_blank" rel="noopener">Robonic Infotech</a>, Mumbai.</p>
      <div class="vm">
        <div class="card"><span class="ico-box"><?= i('eye') ?></span><h3>Our vision</h3><p>To transform educational management through innovative, user-friendly technology that helps every institution deliver a brighter academic future.</p></div>
        <div class="card"><span class="ico-box o"><?= i('zap') ?></span><h3>Our mission</h3><p>To deliver dependable campus management solutions that streamline operations, raise productivity and support educational excellence.</p></div>
      </div>
    </div>
    <div><?= dash_mock(true) ?></div>
  </div>
</section>
<section class="sec-sm">
  <div class="wrap"><div class="stats">
    <div class="stat"><b>200<span>+</span></b><small>Institutions served</small></div>
    <div class="stat"><b>70<span>+</span></b><small>Active projects</small></div>
    <div class="stat"><b><?= $C['since'] ?></b><small>Serving education since</small></div>
    <div class="stat"><b>40<span>+</span></b><small>Technical professionals</small></div>
  </div></div>
</section>
<section class="sec tint">
  <div class="wrap split">
    <div class="center"><?= img('assets/img/people/founder.webp', 'Mr. Purna Chandra Muni, Founder & CEO of EdusoftERP', 520, 650, 'class="founder" style="margin:0 auto"') ?></div>
    <div>
      <span class="eyebrow">Message from the founder</span>
      <h2>“Technology should make running an institution <span class="hl">simpler</span>, not harder.”</h2>
      <p>At EdusoftERP, our goal has always been to build technology that helps educational institutions operate smarter, faster and more efficiently. Over more than a decade we have kept innovating to meet the changing needs of schools, colleges and universities.</p>
      <p>Our team of 40+ technically qualified professionals is committed to robust ERP solutions and exceptional support. Our R&amp;D team continually adds features and improvements, so our clients get reliable technology and long-term value. We stand with our clients at every stage of their digital journey.</p>
      <div class="sig"><b>Mr. Purna Chandra Muni</b><small>Founder &amp; CEO, EdusoftERP</small></div>
    </div>
  </div>
</section>
<section class="sec">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Why institutions choose us</span><h2>What makes EdusoftERP different</h2></div>
    <div class="grid g4">
      <div class="card"><span class="ico-box"><?= i('layers') ?></span><h3>All-in-one</h3><p>Academics, finance, HR and communication in a single integrated system.</p></div>
      <div class="card"><span class="ico-box o"><?= i('shield') ?></span><h3>Secure</h3><p>Encrypted data, role-based access and daily off-site backups.</p></div>
      <div class="card"><span class="ico-box"><?= i('headset') ?></span><h3>Real support</h3><p>Onboarding, staff training and a support team that knows your setup.</p></div>
      <div class="card"><span class="ico-box o"><?= i('sliders') ?></span><h3>Made for you</h3><p>Formats, fee rules and workflows configured to your institution.</p></div>
    </div>
  </div>
</section>
<section class="sec soft">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Our clients</span><h2>Loved by institutions across India</h2></div>
    <div class="grid g3"><?php $t = testimonials(); foreach ([$t[1], $t[3], $t[7]] as $x) echo tcard($x); ?></div>
  </div>
</section>
<?= photo_split('campus-walk', 'Students walking through a green university campus', 'Our story', 'Built alongside the institutions we serve', 'Since 2010 we have worked inside schools, colleges and universities across India. Every module in EdusoftERP began as a real problem an office, a teacher or a parent asked us to solve.', array (
  0 => 'Product decisions shaped by principals and administrators',
  1 => 'Implementation and support teams based in Mumbai',
  2 => 'Continuous updates at no extra cost during your subscription',
), array (
  0 => 'handshake',
  1 => 'Since 2010',
  2 => 'Mumbai, India',
), false, 'soft' ) ?>
<?= trust_section() ?>
<?= security_band() ?>
<?= testimonial_strip() ?>
<?= cta('Join 200+ institutions that run on EdusoftERP') ?>
