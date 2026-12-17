<?= doc_page('fee-management', <<<'HTML'
<p>The fee module handles everything from defining fee structures to collecting payments, sending reminders and reporting to management and accounts.</p>

<h2>Key concepts</h2>
<div class="tbl-wrap"><table>
<thead><tr><th>Term</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td>Fee head</td><td>A type of charge: tuition, admission, transport, exam, activity…</td></tr>
<tr><td>Fee group</td><td>The set of heads and amounts that apply to a class or category.</td></tr>
<tr><td>Instalment</td><td>A due date and the portion of the fee payable by it.</td></tr>
<tr><td>Concession</td><td>A discount, such as sibling, staff ward or scholarship.</td></tr>
<tr><td>Ledger</td><td>Each student’s record of charges, payments and balance.</td></tr>
</tbody></table></div>

<h2>Setting up fees for a new year</h2>
<ol class="dsteps">
<li><b>Create fee heads</b> and mark which are refundable, optional or one-time.</li>
<li><b>Define fee groups</b> by class, and by category if amounts differ.</li>
<li><b>Set instalments</b> with due dates and late-fee rules.</li>
<li><b>Configure concessions</b> and who can approve them.</li>
<li><b>Assign transport fees</b> by route or stop.</li>
<li><b>Generate ledgers</b> — every student’s dues are calculated automatically.</li>
</ol>

<h2>Collecting fees</h2>
<ul>
<li><b>At the counter:</b> search the student, select the instalment, choose the mode (cash, cheque, card, UPI) and print the receipt.</li>
<li><b>Online:</b> parents pay through the app or a payment link; the receipt is generated and the ledger updated instantly.</li>
</ul>
<div class="callout tip"><svg class="i" aria-hidden="true"><use href="#info"/></svg><span>Online payments carry the gateway transaction ID on the receipt, which makes settlement reconciliation straightforward.</span></div>

<h2>Reminders</h2>
<p>Schedule automatic reminders before and after due dates through the app, SMS, WhatsApp or email. Reminders go only to parents with outstanding dues.</p>

<h2>Refunds and cancellations</h2>
<p>Refunds follow your institution’s policy and require an authorised user. Cancelled receipts remain visible with the reason and the user who cancelled them.</p>

<h2>Reports and accounting</h2>
<ul>
<li>Daily collection by mode and by cashier</li>
<li>Outstanding dues by class, instalment and student</li>
<li>Concession and late-fee reports</li>
<li>Online settlement report</li>
<li>Export to Tally — see <a href="../integrations.html">Integrations</a></li>
</ul>
<p>For planning advice, read <a href="../blog_details/online-fee-collection-for-schools.html">Online Fee Collection for Schools</a>.</p>
HTML) ?>
