<?= doc_page('getting-started', <<<'HTML'
<p>Welcome to EdusoftERP. This guide explains how the platform is organised and the order in which most institutions set things up. If your implementation team is configuring your account, use it as a reference to understand what they are doing and why.</p>

<h2>How EdusoftERP is organised</h2>
<p>Everything in EdusoftERP is built around a few core records that every module shares:</p>
<ul>
<li><b>Institution and campuses</b> — your school, college or group, and each branch.</li>
<li><b>Academic year</b> — the period that classes, fees, attendance and exams belong to.</li>
<li><b>Classes and sections</b> (or courses, semesters and batches for colleges and institutes).</li>
<li><b>Students and parents</b> — one profile per student, linked to their guardians.</li>
<li><b>Staff</b> — teaching and non-teaching employees, each with a login and role.</li>
</ul>
<p>Modules such as Fees, Attendance and Examinations read from and write to these records, which is why data is never entered twice.</p>

<h2>Signing in</h2>
<ol class="dsteps">
<li><b>Open the login page</b> provided by your institution or use the <em>Login</em> link on this website.</li>
<li><b>Enter your username and password.</b> Administrators receive these from the EdusoftERP team; staff receive them from the administrator.</li>
<li><b>Change your password</b> on first login, and keep it private. Never share an administrator login.</li>
</ol>
<div class="callout warn"><svg class="i" aria-hidden="true"><use href="#lock"/></svg><span>If you suspect someone else has used your account, change your password immediately and inform your administrator.</span></div>

<h2>Recommended setup order</h2>
<ol class="dsteps">
<li><b>Institution profile</b> — name, logo, address, affiliation number and contact details. These appear on receipts, certificates and report cards.</li>
<li><b>Academic year</b> — start and end dates, terms and holidays.</li>
<li><b>Classes, sections and subjects</b> — with class teachers and subject teachers assigned.</li>
<li><b>Users and roles</b> — see <a href="user-roles.html">Users, roles and permissions</a>.</li>
<li><b>Students and staff</b> — import from spreadsheets; see <a href="data-import.html">Importing your existing data</a>.</li>
<li><b>Fee structure</b> — see <a href="fee-management.html">Fee management</a>.</li>
<li><b>Exam structure</b> — see <a href="exams-report-cards.html">Examinations and report cards</a>.</li>
<li><b>Mobile apps</b> — see <a href="mobile-app-setup.html">Setting up the mobile apps</a>.</li>
</ol>

<h2>The dashboard</h2>
<p>After signing in, you see a dashboard tailored to your role. Management sees admissions, collections, dues and attendance at a glance; an accountant sees today’s collection; a teacher sees their timetable and pending attendance. The left-hand menu lists only the modules your role is allowed to use.</p>

<h2>Finding things quickly</h2>
<ul>
<li>Use the search bar at the top to find a student by name, admission number or parent mobile number.</li>
<li>Most lists can be filtered by class, section and status, and exported to Excel or PDF.</li>
<li>Reports are grouped under each module and in a central Reports area.</li>
</ul>

<h2>Getting help</h2>
<p>Your implementation team provides role-wise training and recorded guides. For anything else, contact <a href="../support.html">EdusoftERP Support</a> by phone, email or WhatsApp.</p>
HTML) ?>
