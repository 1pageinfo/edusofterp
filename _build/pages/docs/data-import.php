<?= doc_page('data-import', <<<'HTML'
<p>Most institutions start with data in spreadsheets or an older system. EdusoftERP includes data migration in every implementation; this guide explains what we need from you and how the import is checked.</p>

<h2>What can be imported</h2>
<ul>
<li>Students, with class, section, admission number and personal details</li>
<li>Parents and guardians, with mobile numbers and email</li>
<li>Staff, with department, designation and salary structure</li>
<li>Opening fee balances and concessions</li>
<li>Previous results (optional), library books, transport routes and stops</li>
</ul>

<h2>Preparing your spreadsheet</h2>
<ol class="dsteps">
<li><b>Use the template</b> provided by your implementation team. Keep the column headings unchanged.</li>
<li><b>One row per student</b> with a unique admission number.</li>
<li><b>Standard formats:</b> dates as DD-MM-YYYY, mobile numbers as 10 digits, class names exactly as configured.</li>
<li><b>Fill mandatory columns</b> — name, class, section, date of birth, gender and at least one parent mobile.</li>
<li><b>Remove duplicates</b> and students who have left.</li>
</ol>
<div class="callout tip"><svg class="i" aria-hidden="true"><use href="#info"/></svg><span>The parent mobile number is used for app login and alerts. Accurate numbers are the single most important field for a smooth launch.</span></div>

<h2>How the import is verified</h2>
<ol class="dsteps">
<li><b>Test import:</b> data is first imported into a test environment.</li>
<li><b>Count check:</b> students per class and staff per department are compared with your records.</li>
<li><b>Spot check:</b> your office reviews a sample of records.</li>
<li><b>Balance check:</b> the accounts team confirms opening dues match the old register.</li>
<li><b>Sign-off and final import:</b> after corrections, data is imported into your live account.</li>
</ol>

<h2>Sending files securely</h2>
<p>Student data is personal data. Share files only with your named implementation contact, through the channel they specify, and not in group chats. Delete local copies you no longer need once the import is signed off.</p>

<h2>After go-live</h2>
<p>New admissions are entered directly in EdusoftERP. Bulk imports remain available for tasks such as adding a new batch or updating many records at once. For a broader view of planning a migration, read <a href="../blog_details/excel-to-erp-migration.html">Moving from Excel to ERP</a>.</p>
HTML) ?>
