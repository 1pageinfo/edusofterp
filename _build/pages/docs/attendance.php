<?= doc_page('attendance', <<<'HTML'
<p>EdusoftERP records student and staff attendance from the teacher app, the web portal, or connected RFID and biometric devices. All sources update the same record, which feeds parent alerts, reports and payroll.</p>

<h2>Attendance modes</h2>
<ul>
<li><b>Daily attendance</b> — one entry per student per day, typical for schools.</li>
<li><b>Period-wise attendance</b> — one entry per lecture, typical for colleges and senior classes.</li>
<li><b>Device attendance</b> — automatic entries from RFID gates or biometric readers.</li>
</ul>

<h2>Marking attendance from the teacher app</h2>
<ol class="dsteps">
<li><b>Open Attendance</b> and select the class and section (or lecture).</li>
<li><b>All students are shown as present.</b> Tap only those who are absent or on leave.</li>
<li><b>Submit.</b> Parents of absent students are notified automatically if alerts are enabled.</li>
</ol>
<div class="callout tip"><svg class="i" aria-hidden="true"><use href="#info"/></svg><span>Corrections are allowed until the cut-off your administrator sets; after that, changes require an authorised user and are logged.</span></div>

<h2>Leave</h2>
<p>Parents can apply for leave in the app. The class teacher approves it, and the day is recorded as approved leave rather than absence.</p>

<h2>RFID and biometric devices</h2>
<ul>
<li>Devices sync with EdusoftERP over the network; most store entries offline and sync when the connection returns.</li>
<li>Each card or biometric template is linked to one student or staff member.</li>
<li>Arrival and departure times are recorded; late arrivals can be flagged.</li>
</ul>
<p>See <a href="../devices.html">supported devices</a> and our <a href="../blog_details/rfid-biometric-attendance-schools.html">comparison of attendance methods</a>.</p>

<h2>Staff attendance and payroll</h2>
<p>Staff attendance from biometric devices, together with approved leave, feeds the payroll module so salary calculations use actual attendance.</p>

<h2>Reports</h2>
<ul>
<li>Daily attendance summary by class</li>
<li>Monthly register in board-friendly format</li>
<li>Students below an attendance threshold</li>
<li>Late arrivals and early departures</li>
<li>Staff attendance and leave balance</li>
</ul>
HTML) ?>
