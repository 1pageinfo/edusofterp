<?= article('excel-to-erp-migration', <<<'HTML'
<p>Most schools considering an ERP have years of information in spreadsheets: student lists, fee registers, staff details and marks. The fear of losing that history — or of stopping operations during the switch — is one of the most common reasons institutions delay. With a clear plan, migration is routine. Here is the approach we follow.</p>

<h2>Step 1: Decide what to migrate</h2>
<p>Not everything needs to move. A practical split:</p>
<div class="tbl-wrap"><table>
<thead><tr><th>Migrate</th><th>Archive instead</th></tr></thead>
<tbody>
<tr><td>Current students and their parents</td><td>Very old alumni lists</td></tr>
<tr><td>Current year fee ledger and outstanding dues</td><td>Detailed receipts from previous years</td></tr>
<tr><td>Active staff and salary structure</td><td>Former staff payroll history</td></tr>
<tr><td>Last one or two years of results</td><td>Older marks registers</td></tr>
</tbody></table></div>
<p>Archived data stays in its original files, stored securely, and can be imported later if needed.</p>

<h2>Step 2: Clean the data</h2>
<ul>
<li><b>One row per student</b>, with a unique admission number.</li>
<li><b>Consistent formats</b> for dates, class names (“VIII-B”, not “8B” and “Class 8 B”) and phone numbers.</li>
<li><b>Remove duplicates</b> and students who have left.</li>
<li><b>Fill mandatory fields</b> — date of birth, gender, parent’s mobile number.</li>
</ul>
<div class="callout tip"><svg class="i" aria-hidden="true"><use href="#info"/></svg><span>Cleaning is the step that takes longest, and the one your office understands best. Our team provides templates and checks, but a staff member who knows the students should review the final list.</span></div>

<h2>Step 3: Map fields to the ERP</h2>
<p>Match each spreadsheet column to a field in the ERP. Note columns with no match: decide whether to create a custom field or drop them. This is also the moment to agree on fee heads and concessions so old balances can be carried over correctly.</p>

<h2>Step 4: Import and verify</h2>
<ol>
<li>Import into a test environment first.</li>
<li>Compare counts: students per class, staff per department, total outstanding fees.</li>
<li>Spot-check twenty records against the original sheets.</li>
<li>Fix issues in the source and re-import, rather than patching record by record.</li>
</ol>

<h2>Step 5: Cut over without stopping work</h2>
<p>Choose a quiet period — the start of a term or after a fee cycle. Freeze spreadsheet edits for a day or two, carry out the final import, then switch the office to the ERP. Keep the spreadsheets read-only for reference for a few months.</p>

<h2>Step 6: Opening balances and sign-off</h2>
<p>The accounts team confirms that each student’s outstanding balance matches the old register, and the principal signs off on student and staff counts. From this point the ERP is the record of truth.</p>

<h2>Timeline</h2>
<p>For a typical school, migration takes one to two weeks alongside configuration and training. EdusoftERP includes data migration in every implementation. Read our full <a href="../implementation.html">implementation process</a> or the <a href="../docs/data-import.html">data import guide</a>.</p>
HTML, ['Migrate current, active data; archive the rest securely.', 'Clean and standardise data before import — this is the longest step.', 'Verify counts and balances in a test import before going live.']) ?>
