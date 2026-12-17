<?php
$m = array_merge($m, [
  'title' => 'Integrations – Payment Gateway, SMS, WhatsApp, Tally, Biometric & GPS | EdusoftERP',
  'desc' => 'EdusoftERP integrates with payment gateways, SMS, WhatsApp and email gateways, Tally, biometric and RFID devices and GPS trackers so data flows without re-typing.',
  'nav' => 'products',
]);
echo phero('Integrations that keep your <span class="hl-o">data flowing</span>',
  'EdusoftERP connects to the payment, messaging, accounting and campus hardware you rely on — so nobody has to enter the same information twice.',
  ['Products' => null, 'Integrations' => null]);
?>
<section class="sec">
  <div class="wrap">
    <div class="grid g4">
      <?php foreach (integrations() as $k => $x) echo '<div class="card"><span class="ico-box' . ($k % 2 ? ' o' : '') . '">' . i($x[0]) . '</span><h3>' . $x[1] . '</h3><p>' . $x[2] . '</p></div>'; ?>
    </div>
  </div>
</section>
<section class="sec soft">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Open by design</span>
      <h2>Need to connect another system?</h2>
      <p class="lead">EdusoftERP provides web APIs for exchanging data with other software — learning management systems, government portals, websites and custom applications.</p>
      <ul class="checks" style="margin:24px 0">
        <li>Secure, authenticated API access</li>
        <li>Student, staff, attendance and fee data</li>
        <li>Website admission forms that feed straight into the enquiry module</li>
        <li>Help from our technical team during setup</li>
      </ul>
      <a class="btn btn-brand" href="<?= u('contact-us.html') ?>">Talk to our technical team <?= i('arrow-right') ?></a>
    </div>
    <div class="grid g2">
      <a class="card hov" href="<?= u('devices.html') ?>"><span class="ico-box solid"><?= i('fingerprint') ?></span><h3>Supported devices</h3><p>RFID, biometric, UHF and GPS hardware we supply and integrate.</p></a>
      <a class="card hov" href="<?= u('security-compliance.html') ?>"><span class="ico-box solid o"><?= i('shield') ?></span><h3>Security</h3><p>How we protect data shared between systems.</p></a>
    </div>
  </div>
</section>
<?= photo_split('finance-desk', 'Office desk with financial charts and a phone', 'Finance, connected', 'Payments and accounts that reconcile themselves', 'Online payments post to the fee ledger instantly, and collections export to Tally — no re-typing, no month-end surprises.', array (
  0 => 'UPI, cards and net banking via your gateway',
  1 => 'Settlement reports with transaction IDs',
  2 => 'Tally export for your auditor',
), array (
  0 => 'rupee',
  1 => 'Receipt sent',
  2 => 'UPI · ₹12,500',
) ) ?>
<?= bento() ?>
<?= security_band() ?>
<?= cta() ?>
