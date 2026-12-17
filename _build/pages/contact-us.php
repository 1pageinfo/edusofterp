<?php
$m = array_merge($m, [
  'title' => 'Contact EdusoftERP – Sales, Support & Office Address in Mumbai',
  'desc' => 'Contact EdusoftERP for demos, pricing, licences, renewals and support. Call +91 98707 86783, email info@edusofterp.com, or visit our office in Andheri East, Mumbai.',
  'nav' => 'contact',
]);
echo phero('We’re here to <span class="hl-o">help</span>',
  'Whether you are exploring EdusoftERP for the first time or are a valued customer, reach the right team below.',
  ['Contact Us' => null]);
$desks = [
  ['user-plus', 'New enquiries & demos', 'Questions about products, pricing or a demo.', $C['sales']],
  ['layers', 'Licences & plans', 'Add users or modules, or change your plan.', $C['upgrade']],
  ['refresh', 'Renewals', 'Renew your subscription or check your plan.', $C['renewal']],
  ['x', 'Cancellations', 'Cancel or downgrade a subscription.', $C['cancel']],
];
?>
<section class="sec-sm soft">
  <div class="wrap grid g4">
    <?php foreach ($desks as $k => $d) echo '<div class="card"><span class="ico-box' . ($k % 2 ? ' o' : '') . '">' . i($d[0]) . '</span><h3>' . $d[1] . '</h3><p>' . $d[2] . '</p><p style="margin-top:10px"><a href="mailto:' . $d[3] . '">' . $d[3] . '</a></p></div>'; ?>
  </div>
</section>
<section class="sec">
  <div class="wrap split" style="align-items:start">
    <div>
      <span class="eyebrow">Get in touch</span>
      <h2>Talk to our team</h2>
      <div class="info-list" style="margin-top:24px">
        <div class="info"><span class="ico-box"><?= i('building') ?></span><div><h3>Corporate office</h3><p><?= $C['corp_addr'] ?></p><p><a href="tel:<?= $C['sales_tel'] ?>"><?= $C['sales_tel_txt'] ?></a></p></div></div>
        <div class="info"><span class="ico-box o"><?= i('map-pin') ?></span><div><h3>Registered office</h3><p><?= $C['reg_addr'] ?></p><p><a href="tel:<?= $C['reg_tel'] ?>"><?= $C['reg_tel_txt'] ?></a></p></div></div>
        <div class="info"><span class="ico-box"><?= i('mail') ?></span><div><h3>Email</h3><p><a href="mailto:<?= $C['email'] ?>"><?= $C['email'] ?></a></p></div></div>
        <div class="info"><span class="ico-box o"><?= i('whatsapp') ?></span><div><h3>WhatsApp</h3><p><a href="<?= $C['wa'] ?>" target="_blank" rel="noopener">Chat with us on WhatsApp</a></p></div></div>
        <div class="info"><span class="ico-box"><?= i('clock') ?></span><div><h3>Office hours</h3><p>Monday to Saturday, 10:00 am – 7:00 pm IST</p></div></div>
      </div>
    </div>
    <div class="form-card"><h3>Send us a message</h3><?= enquiry_form('Website enquiry', 'c', false) ?></div>
  </div>
</section>
<section class="sec-sm" style="padding-top:0">
  <div class="wrap">
    <iframe title="EdusoftERP corporate office on Google Maps" src="https://www.google.com/maps?q=Elecon+Arcade+Marol+Andheri+East+Mumbai+400059&amp;output=embed" width="100%" height="380" style="border:0;border-radius:22px;display:block" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</section>
<section class="sec soft"><div class="wrap"><div class="head"><span class="eyebrow">Self-service</span><h2>Find answers in the Help Center</h2><p class="lead">Guides for administrators, accountants and teachers, available any time.</p></div><div class="grid g4"><?php foreach (array_slice(docs(), 0, 8, true) as $s => $d): ?><a class="card" href="<?= u("docs/$s.html") ?>"><span class="ico-box"><?= i($d[1]) ?></span><h3><?= $d[0] ?></h3><p><?= $d[2] ?></p></a><?php endforeach; ?></div><p class="center" style="margin-top:28px"><a class="btn btn-outline" href="<?= u('help-center.html') ?>">Open the Help Center <?= i('arrow-right') ?></a></p></div></section>
