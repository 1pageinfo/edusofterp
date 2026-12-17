<?php
$m = array_merge($m, [
  'title' => 'Data Security & Compliance | EdusoftERP',
  'desc' => 'How EdusoftERP protects institution and student data: encryption, role-based access, audit logs, daily backups, incident response and compliance with Indian data-protection law.',
]);
echo phero('Data Security &amp; Compliance', 'Institutions trust us with sensitive student and staff data. This is how we protect it.', ['Legal' => 'sitemap.html#legal', 'Data Security' => null]);
?>
<section class="sec-sm soft"><div class="wrap grid g4">
  <div class="card"><span class="ico-box"><?= i('lock') ?></span><h3>Encryption</h3><p>All traffic is encrypted over HTTPS/TLS, and passwords are stored only as secure hashes.</p></div>
  <div class="card"><span class="ico-box o"><?= i('key') ?></span><h3>Role-based access</h3><p>Every user sees only the screens and data their role allows.</p></div>
  <div class="card"><span class="ico-box"><?= i('refresh') ?></span><h3>Daily backups</h3><p>Data is backed up daily to secure, separate locations.</p></div>
  <div class="card"><span class="ico-box o"><?= i('eye') ?></span><h3>Audit trails</h3><p>Important changes, such as fees and marks, are logged with user and time.</p></div>
</div></section>
<?= legal([
  'infra' => ['Infrastructure', '<p>The cloud edition of EdusoftERP is hosted in professionally managed data centres with physical access control, power and network redundancy, firewalls and continuous monitoring. Production data is primarily stored in India.</p>'],
  'app' => ['Application security', '<ul><li>Secure authentication, with session timeouts and password policies.</li><li>Role- and branch-based permissions configured by the institution.</li><li>Input validation and protection against common web vulnerabilities.</li><li>Regular security reviews and patching of servers and software components.</li></ul>'],
  'people' => ['People and processes', '<ul><li>Staff access to customer data is limited to what is needed for support, and is logged.</li><li>All employees sign confidentiality agreements.</li><li>Service providers are bound by written data-protection obligations.</li></ul>'],
  'continuity' => ['Backup and continuity', '<p>Daily backups are retained on a rolling basis and restoration is tested periodically. Institutions can export their data at any time.</p>'],
  'incident' => ['Incident response', '<p>We maintain an incident-response process. If a security incident affects personal data, we will inform affected institutions without undue delay and report to CERT-In and the Data Protection Board of India where required by law.</p>'],
  'compliance' => ['Legal compliance', '<ul><li>Information Technology Act, 2000 and the SPDI Rules, 2011 (reasonable security practices).</li><li>Digital Personal Data Protection Act, 2023 — EdusoftERP acts as a Data Processor for institution data and supports institutions as Data Fiduciaries.</li><li>CERT-In directions on incident reporting and log retention.</li><li>TRAI regulations (DLT registration) for commercial SMS sent through the platform.</li></ul>'],
  'report' => ['Reporting a vulnerability', '<p>If you believe you have found a security vulnerability, please email <a href="mailto:info@edusofterp.com?subject=Security">info@edusofterp.com</a> with the subject “Security”. Please do not access data that is not yours or disrupt the service. We will acknowledge your report promptly.</p>'],
]) ?>
