<?= doc_page('user-roles', <<<'HTML'
<p>EdusoftERP uses role-based access control. Instead of setting permissions for each person, you define roles — such as Accountant or Class Teacher — and assign users to them. This keeps student data protected and makes it easy to manage staff changes.</p>

<h2>Common roles</h2>
<div class="tbl-wrap"><table>
<thead><tr><th>Role</th><th>Typical access</th></tr></thead>
<tbody>
<tr><td>Super administrator</td><td>All modules and settings. Keep to one or two trusted people.</td></tr>
<tr><td>Principal / management</td><td>Dashboards and reports across modules; approvals.</td></tr>
<tr><td>Office administrator</td><td>Admissions, student records, certificates, circulars.</td></tr>
<tr><td>Accountant</td><td>Fee collection, concessions, refunds, fee reports, Tally export.</td></tr>
<tr><td>Class teacher</td><td>Attendance and student details for their own sections; remarks.</td></tr>
<tr><td>Subject teacher</td><td>Marks entry, homework and study material for their subjects.</td></tr>
<tr><td>Transport / library / hostel in-charge</td><td>Their own module only.</td></tr>
</tbody></table></div>

<h2>Creating a user</h2>
<ol class="dsteps">
<li><b>Create the staff record</b> in the HR module, or import staff in bulk.</li>
<li><b>Create a login</b> for the staff member with a unique username.</li>
<li><b>Assign one or more roles.</b> A teacher who is also exam in-charge can hold both roles.</li>
<li><b>Restrict scope</b> where needed — to a campus, class or section.</li>
<li><b>Share the credentials</b> privately and ask the user to change the password on first login.</li>
</ol>

<h2>Principles for safe permissions</h2>
<ul>
<li><b>Least privilege:</b> give each role only what it needs. A teacher does not need fee ledgers.</li>
<li><b>Separate duties:</b> the person who grants concessions should not be the only person who collects fees.</li>
<li><b>No shared accounts:</b> every action in the audit trail should point to one person.</li>
<li><b>Review every term:</b> check roles when staff change responsibilities.</li>
</ul>

<h2>When staff leave</h2>
<p>Deactivate the user’s login on their last working day. Their past actions remain in the audit trail, but they can no longer sign in. Reassign their classes and pending tasks to another user.</p>

<h2>Audit trail</h2>
<p>Changes to sensitive data — marks after approval, fee receipts, concessions, student details — are logged with the user, date and time. Management can review the log when questions arise. Read more on our <a href="../security-compliance.html">Security &amp; Compliance</a> page.</p>
HTML) ?>
