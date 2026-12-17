<?php
$m = array_merge($m, [
  'title' => 'Our Presence – EdusoftERP Clients Across India',
  'desc' => 'EdusoftERP serves schools, colleges and universities across Maharashtra, Gujarat, Odisha, Madhya Pradesh, Uttar Pradesh, Bihar, West Bengal and more, with remote and on-site support.',
  'nav' => 'clients',
]);
echo phero('Serving institutions <span class="hl-o">across India</span>',
  'Headquartered in Mumbai, EdusoftERP supports institutions in many states through on-site visits, remote assistance and local partners.',
  ['Clients' => null, 'Our Presence' => null]);
$states = ['Maharashtra (HQ – Mumbai)', 'Gujarat', 'Odisha', 'Madhya Pradesh', 'Uttar Pradesh', 'Bihar', 'Jharkhand', 'West Bengal', 'Assam', 'Arunachal Pradesh', 'Punjab', 'Dadra & Nagar Haveli and Daman & Diu'];
?>
<section class="sec">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Where we work</span><h2>States with EdusoftERP clients</h2></div>
    <div class="state-list"><?php foreach ($states as $s) echo '<div class="state">' . i('map-pin') . $s . '</div>'; ?></div>
  </div>
</section>
<section class="sec soft">
  <div class="wrap">
    <div class="grid g3">
      <div class="card"><span class="ico-box"><?= i('building') ?></span><h3>Head office, Mumbai</h3><p><?= $C['corp_addr'] ?></p></div>
      <div class="card"><span class="ico-box o"><?= i('headset') ?></span><h3>Remote support everywhere</h3><p>Training, configuration and troubleshooting delivered online to any location in India and abroad.</p></div>
      <div class="card"><span class="ico-box"><?= i('handshake') ?></span><h3>Partners near you</h3><p>Our partner network helps with on-site implementation. <a href="<?= u('become-a-partner.html') ?>">Become a partner</a>.</p></div>
    </div>
  </div>
</section>
<?= cta('Your state not listed? We would love to work with you.', 'EdusoftERP is cloud-based, so we can implement and support institutions anywhere in India and overseas.') ?>
