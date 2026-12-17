<?php
$m = array_merge($m, [
  'title' => 'Help & Support – Training, Tickets & Technical Assistance | EdusoftERP',
  'desc' => 'EdusoftERP customer support: new-user orientation, video tutorials, training, installation and technical assistance, and how to raise a support ticket.',
  'nav' => 'resources',
]);
echo phero('Help &amp; <span class="hl-o">support</span>',
  'From your first login to your tenth year with us, our support team is here to keep your institution running smoothly.',
  ['Resources' => null, 'Help & Support' => null],
  '<a class="btn btn-accent" href="#ticket">Raise a Support Request ' . i('arrow-right') . '</a><a class="btn btn-outline-light" href="tel:' . $C['sup_tel'] . '">' . i('phone') . ' ' . $C['sup_tel_txt'] . '</a>');
?>
<section class="sec">
  <div class="wrap grid g3">
    <div class="card"><span class="ico-box"><?= i('user-plus') ?></span><h3>New-user orientation</h3><p>Guided onboarding for every department so your staff are confident from day one.</p></div>
    <div class="card"><span class="ico-box o"><?= i('play') ?></span><h3>Video tutorials</h3><p>Step-by-step videos inside the software and on our <a href="<?= $C['social']['youtube'] ?>" target="_blank" rel="noopener">YouTube channel</a>.</p></div>
    <div class="card"><span class="ico-box"><?= i('graduation') ?></span><h3>Staff training</h3><p>On-site or online training sessions for new staff or new modules.</p></div>
    <div class="card"><span class="ico-box o"><?= i('fingerprint') ?></span><h3>Installation &amp; devices</h3><p>Help with biometric, RFID and GPS devices. Call <a href="tel:<?= $C['sup_tel'] ?>"><?= $C['sup_tel_txt'] ?></a>.</p></div>
    <div class="card"><span class="ico-box"><?= i('ticket') ?></span><h3>Support tickets</h3><p>Raise a request from the software or below, and track it until it is resolved.</p></div>
    <div class="card"><span class="ico-box o"><?= i('file-text') ?></span><h3>Guides &amp; articles</h3><p>Read practical tips on our <a href="<?= u('blogs.html') ?>">blog</a> and <a href="<?= u('faq.html') ?>">FAQs</a>.</p></div>
  </div>
</section>
<section class="sec soft">
  <div class="wrap split" style="align-items:start">
    <div>
      <span class="eyebrow">Service hours</span>
      <h2>How we handle your request</h2>
      <div class="table-wrap" style="margin-top:20px"><table>
        <thead><tr><th>Priority</th><th>Example</th><th>First response</th></tr></thead>
        <tbody>
          <tr><td><b>Critical</b></td><td>Software unavailable for all users</td><td>Within 2 working hours</td></tr>
          <tr><td><b>High</b></td><td>A key module (e.g. fees) not working</td><td>Within 4 working hours</td></tr>
          <tr><td><b>Normal</b></td><td>How-to questions, minor issues</td><td>Within 1 working day</td></tr>
          <tr><td><b>Request</b></td><td>New report or customisation</td><td>Reviewed within 3 working days</td></tr>
        </tbody>
      </table></div>
      <p class="form-note">Support hours: Monday to Saturday, 10:00 am – 7:00 pm IST, excluding public holidays. Response times are targets; your service agreement may specify different levels.</p>
    </div>
    <div class="form-card" id="ticket">
      <h3>Raise a support request</h3>
      <form class="form-grid" data-wa="Support request">
        <div><label for="sn">Your name <span class="req">*</span></label><input id="sn" name="name" required autocomplete="name"></div>
        <div><label for="sp">Mobile number <span class="req">*</span></label><input id="sp" name="phone" type="tel" required autocomplete="tel"></div>
        <div class="full"><label for="si">Institution name <span class="req">*</span></label><input id="si" name="institution" required></div>
        <div><label for="sm">Module</label><select id="sm" name="module"><option>Admission</option><option>Fees</option><option>Attendance</option><option>Examination</option><option>HR & Payroll</option><option>Transport</option><option>Mobile app</option><option>Devices</option><option>Other</option></select></div>
        <div><label for="sr">Priority</label><select id="sr" name="priority"><option>Normal</option><option>High</option><option>Critical</option><option>Request</option></select></div>
        <div class="full"><label for="sd">Describe the issue <span class="req">*</span></label><textarea id="sd" name="message" required></textarea></div>
        <div class="full"><button class="btn btn-accent" type="submit">Submit Request <?= i('arrow-right') ?></button><p class="form-ok" role="status">Thank you! Please press “Send” in WhatsApp — our support team will pick it up.</p></div>
      </form>
    </div>
  </div>
</section>
<section class="sec"><div class="wrap"><div class="head"><span class="eyebrow">Self-service</span><h2>Find answers in the Help Center</h2><p class="lead">Guides for administrators, accountants and teachers, available any time.</p></div><div class="grid g4"><?php foreach (array_slice(docs(), 0, 8, true) as $s => $d): ?><a class="card" href="<?= u("docs/$s.html") ?>"><span class="ico-box"><?= i($d[1]) ?></span><h3><?= $d[0] ?></h3><p><?= $d[2] ?></p></a><?php endforeach; ?></div><p class="center" style="margin-top:28px"><a class="btn btn-outline" href="<?= u('help-center.html') ?>">Open the Help Center <?= i('arrow-right') ?></a></p></div></section>
<?= latest_posts(3, 'Tips from the EdusoftERP team') ?>
