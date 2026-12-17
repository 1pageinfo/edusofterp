<?php
$m = array_merge($m, [
  'title' => 'RFID, Biometric & GPS Devices for Schools and Colleges | EdusoftERP',
  'desc' => 'RFID biometric attendance readers, walk-through UHF readers, guard tour devices, GPS vehicle trackers and RFID cards for schools and colleges — fully integrated with EdusoftERP.',
  'nav' => 'products', 'image' => 'assets/img/devices/rfid-biometric.webp',
]);
echo phero('Campus devices that <span class="hl-o">plug straight into</span> your ERP',
  'Attendance, security and transport hardware supplied, installed and integrated by EdusoftERP — so data lands in the right module automatically.',
  ['Products' => null, 'Devices' => null],
  '<a class="btn btn-accent" href="' . u('contact-us.html') . '">Get a Device Quote ' . i('arrow-right') . '</a>');
$dev = [
  ['rfid-biometric', 'RFID Biometric Time & Attendance Reader', 'Fingerprint and RFID attendance for students and staff.', ['Easy to operate, with password-protected settings', 'Stores records in memory when the network is down', 'IP/HTTP communication with accurate data export', 'USB and SMS-based configuration']],
  ['walkin-rfid', 'Wireless Walk-in RFID Reader', 'Hands-free attendance as students walk through the gate.', ['Supports 860–960 MHz UHF RFID cards', 'Path width up to 3 feet', 'GPRS / Wi-Fi and USB communication', 'Low power consumption']],
  ['uhf-reader', 'Wireless UHF Time & Attendance Reader', 'Standalone IN/OUT attendance with long-range UHF cards.', ['Records IN and OUT status', 'Stores data locally when offline', 'Optimised for low server load', 'HTTP/URL communication with reporting']],
  ['guard-tour', 'Wireless Guard Tour Monitoring Device', 'Guard Tour Monitoring System (GTMS) for campus security.', ['Tracks security guards’ duty rounds', 'Monitors facilities and checkpoints', 'Reports missed or late rounds', 'Cost-effective for schools and colleges']],
  ['gps-tracking', 'GPS Vehicle Tracking Device', 'Real-time location of school buses and vehicles.', ['Precise location from GPS satellites', 'Stores data in memory when offline', 'SMS-based location retrieval', 'Live tracking for parents in the app']],
  ['rfid-cards', 'Active & Passive RFID Cards', 'Student and staff cards that work with our readers.', ['RFID 125 kHz (clamshell / thin)', 'MIFARE 13.56 MHz', 'UHF 860–960 MHz', 'ISO/IEC 14443-3 Type A compliant']],
];
?>
<section class="sec">
  <div class="wrap stack">
    <?php foreach ($dev as $d): ?>
      <article class="dev">
        <?= img("assets/img/devices/{$d[0]}.webp", $d[1], 600, 450) ?>
        <div><h3><?= $d[1] ?></h3><p><?= $d[2] ?></p><ul class="checks cols"><?php foreach ($d[3] as $x) echo "<li>$x</li>"; ?></ul></div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<section class="sec soft">
  <div class="wrap">
    <div class="head"><span class="eyebrow">End-to-end service</span><h2>We handle installation and support</h2></div>
    <div class="grid g3">
      <div class="card"><span class="ico-box"><?= i('package') ?></span><h3>Supply</h3><p>Devices and cards sized to your campus and student strength.</p></div>
      <div class="card"><span class="ico-box o"><?= i('sliders') ?></span><h3>Installation &amp; integration</h3><p>On-site installation and configuration with your EdusoftERP modules.</p></div>
      <div class="card"><span class="ico-box"><?= i('headset') ?></span><h3>Technical assistance</h3><p>Call <a href="tel:<?= $C['sup_tel'] ?>"><?= $C['sup_tel_txt'] ?></a> for installation or device support.</p></div>
    </div>
  </div>
</section>
<?= photo_split('school-bus', 'Yellow school bus parked on a street', 'Safer transport', 'GPS and RFID that parents trust', 'Live bus location, boarding alerts and route history help your transport team run on time — and give parents peace of mind.', array (
  0 => 'Live tracking in the parent app',
  1 => 'Boarding and drop alerts with RFID',
  2 => 'Speed, route and halt reports',
), array (
  0 => 'navigation',
  1 => 'Bus 4 is 5 min away',
  2 => 'Stop: Green Park',
), false, 'soft' ) ?>
<?= testimonial_strip() ?>
<?= latest_posts(3, 'Guides on attendance and transport') ?>
<?= cta('Need devices for your campus?', 'Tell us your student strength and gates, and we will recommend the right hardware with a quote.') ?>
