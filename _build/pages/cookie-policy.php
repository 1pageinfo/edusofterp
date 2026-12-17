<?php
$m = array_merge($m, [
  'title' => 'Cookie Policy | EdusoftERP',
  'desc' => 'Which cookies the EdusoftERP website uses, why, and how you can control them.',
]);
echo phero('Cookie Policy', 'What cookies we use and how you can control them.', ['Legal' => 'sitemap.html#legal', 'Cookie Policy' => null]);
echo legal([
  'what' => ['What are cookies?', '<p>Cookies are small text files stored on your device when you visit a website. Similar technologies include local storage. They help a site work, remember your choices and understand how it is used.</p>'],
  'types' => ['Cookies we use', '<div class="table-wrap"><table><thead><tr><th>Type</th><th>Purpose</th><th>Consent</th></tr></thead><tbody><tr><td><b>Essential</b></td><td>Make the website work and remember your cookie choice (stored in your browser’s local storage).</td><td>Always on</td></tr><tr><td><b>Analytics</b></td><td>Help us understand which pages are visited so we can improve the site. Data is aggregated.</td><td>Only if you click “Accept all”</td></tr><tr><td><b>Third-party embeds</b></td><td>Google Maps on our contact page may set its own cookies when loaded.</td><td>Governed by the provider’s policy</td></tr></tbody></table></div><p>We do not use advertising or cross-site tracking cookies.</p><p>The EdusoftERP software itself uses essential session cookies to keep you securely signed in.</p>'],
  'control' => ['Managing cookies', '<p>You can choose “Essential only” on our cookie banner. You can also delete or block cookies in your browser settings; to see the banner again, clear this site’s data in your browser. Blocking essential cookies may stop parts of the site from working.</p>'],
  'more' => ['More information', '<p>For how we handle personal data, see our <a href="' . u('policy-privacy.html') . '">Privacy Policy</a>. Questions: <a href="mailto:info@edusofterp.com">info@edusofterp.com</a>.</p>'],
]);
