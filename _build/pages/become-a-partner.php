<?php
$m = array_merge($m, [
  'title' => 'Become an EdusoftERP Partner – Reseller & Referral Programme',
  'desc' => 'Partner with EdusoftERP to resell, refer or implement our school, college and university ERP. Earn recurring revenue with training, sales material and dedicated support.',
  'nav' => 'resources',
]);
echo phero('Grow with us as an <span class="hl-o">EdusoftERP partner</span>',
  'Help schools and colleges in your region go digital, and build a recurring revenue stream backed by a proven product and a supportive team.',
  ['Resources' => null, 'Become a Partner' => null],
  '<a class="btn btn-accent" href="#apply">Apply Now ' . i('arrow-right') . '</a>');
?>
<section class="sec">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Partnership models</span><h2>Choose how you want to work with us</h2></div>
    <div class="grid g3">
      <div class="card"><span class="ico-box"><?= i('users') ?></span><h3>Referral partner</h3><p>Introduce institutions to EdusoftERP and earn a referral commission on every successful sale. Ideal for consultants and education professionals.</p></div>
      <div class="card"><span class="ico-box o"><?= i('handshake') ?></span><h3>Reseller partner</h3><p>Sell EdusoftERP in your territory under a reseller agreement, with partner pricing and renewal margins.</p></div>
      <div class="card"><span class="ico-box"><?= i('sliders') ?></span><h3>Implementation partner</h3><p>Deliver on-site installation, training and device setup for EdusoftERP clients near you.</p></div>
    </div>
  </div>
</section>
<section class="sec soft">
  <div class="wrap split">
    <div>
      <span class="eyebrow">Partner benefits</span>
      <h2>Everything you need to <span class="hl">succeed</span></h2>
      <ul class="checks" style="margin-top:20px">
        <li>Recurring revenue from annual renewals</li>
        <li>Product training and certification for your team</li>
        <li>Demo access, brochures and presentation material</li>
        <li>Lead sharing in your territory</li>
        <li>Pre-sales and technical support from our Mumbai team</li>
        <li>A dedicated partner manager</li>
      </ul>
    </div>
    <div class="form-card" id="apply">
      <h3>Apply to become a partner</h3>
      <form class="form-grid" data-wa="Partner application">
        <div><label for="pn">Your name <span class="req">*</span></label><input id="pn" name="name" required autocomplete="name"></div>
        <div><label for="pp">Mobile number <span class="req">*</span></label><input id="pp" name="phone" type="tel" required autocomplete="tel"></div>
        <div><label for="pe">Email <span class="req">*</span></label><input id="pe" name="email" type="email" required autocomplete="email"></div>
        <div><label for="pc">Company name</label><input id="pc" name="company" autocomplete="organization"></div>
        <div><label for="pt">Partnership type</label><select id="pt" name="type"><option>Referral partner</option><option>Reseller partner</option><option>Implementation partner</option></select></div>
        <div><label for="pl">City / territory <span class="req">*</span></label><input id="pl" name="city" required></div>
        <div class="full"><label for="pm">Tell us about your business</label><textarea id="pm" name="message"></textarea></div>
        <div class="full"><label class="consent"><input type="checkbox" required> I agree to be contacted by EdusoftERP and accept the <a href="<?= u('policy-privacy.html') ?>">Privacy Policy</a>.</label></div>
        <div class="full"><button class="btn btn-accent" type="submit">Submit Application <?= i('arrow-right') ?></button><p class="form-ok" role="status">Thank you! Please press “Send” in WhatsApp to complete your application.</p></div>
      </form>
    </div>
  </div>
</section>
<?= photo_split('students-laptop', 'Students collaborating around a laptop', 'Partner programme', 'Bring digital campuses to your region', 'Partners introduce EdusoftERP to institutions they already know, and we support them with demos, implementation and training.', array (
  0 => 'Referral and reseller models',
  1 => 'Sales and product training',
  2 => 'Dedicated partner support',
), NULL, true, 'soft' ) ?>
<?= testimonial_strip('Why institutions trust EdusoftERP') ?>
<?= cta('Grow with EdusoftERP', 'Join our partner network and bring a proven education ERP to institutions in your region.') ?>
