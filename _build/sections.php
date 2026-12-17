<?php
/* Reusable page sections and in-house illustrations (no stock images). */

/* Line-art campus illustration, 520x380, for product cards and product pages. */
function prod_art($type, $label = '') {
  $id = 'pa-' . $type;
  $B = '#3b44c4'; $O = '#f96400';
  $build = match ($type) {
    // school: block with bell tower, clock and flag
    'school' => '<rect x="140" y="190" width="240" height="130" rx="6" fill="#fff" stroke="' . $B . '" stroke-width="3"/>'
      . '<path d="M128 194 260 140l132 54" fill="none" stroke="' . $B . '" stroke-width="3" stroke-linejoin="round"/>'
      . '<rect x="232" y="96" width="56" height="70" fill="#fff" stroke="' . $B . '" stroke-width="3"/><path d="M224 100 260 72l36 28" fill="#fff" stroke="' . $B . '" stroke-width="3" stroke-linejoin="round"/>'
      . '<circle cx="260" cy="128" r="14" fill="#fff" stroke="' . $O . '" stroke-width="3"/><path d="M260 120v8l6 4" stroke="' . $O . '" stroke-width="2.5" stroke-linecap="round"/>'
      . '<path d="M260 72V44" stroke="' . $B . '" stroke-width="2.5"/><path d="M260 44h26l-6 8 6 8h-26" fill="' . $O . '"/>'
      . '<rect x="238" y="262" width="44" height="58" rx="22" fill="#eef0ff" stroke="' . $B . '" stroke-width="3"/>'
      . str_repeat('', 0)
      . implode('', array_map(fn($x) => '<rect x="' . $x . '" y="214" width="30" height="26" rx="3" fill="#eef0ff" stroke="' . $B . '" stroke-width="2.5"/><rect x="' . $x . '" y="262" width="30" height="26" rx="3" fill="#eef0ff" stroke="' . $B . '" stroke-width="2.5"/>', [160, 200, 290, 330])),
    // college: classical facade with columns and steps
    'college' => '<path d="M120 170 260 110l140 60z" fill="#fff" stroke="' . $B . '" stroke-width="3" stroke-linejoin="round"/>'
      . '<circle cx="260" cy="148" r="11" fill="none" stroke="' . $O . '" stroke-width="3"/>'
      . '<rect x="130" y="170" width="260" height="16" fill="#eef0ff" stroke="' . $B . '" stroke-width="3"/>'
      . implode('', array_map(fn($x) => '<rect x="' . $x . '" y="186" width="18" height="110" fill="#fff" stroke="' . $B . '" stroke-width="3"/>', [146, 190, 234, 280, 324, 360]))
      . '<rect x="120" y="296" width="280" height="12" fill="#fff" stroke="' . $B . '" stroke-width="3"/><rect x="108" y="308" width="304" height="12" fill="#eef0ff" stroke="' . $B . '" stroke-width="3"/>'
      . '<path d="M232 60h56l-28-14z" fill="' . $O . '"/><path d="M260 60v12" stroke="' . $O . '" stroke-width="3"/>',
    // university: dome with two wings
    'university' => '<rect x="90" y="210" width="110" height="110" fill="#fff" stroke="' . $B . '" stroke-width="3"/><rect x="320" y="210" width="110" height="110" fill="#fff" stroke="' . $B . '" stroke-width="3"/>'
      . '<rect x="190" y="170" width="140" height="150" fill="#fff" stroke="' . $B . '" stroke-width="3"/>'
      . '<path d="M200 170a60 60 0 0 1 120 0z" fill="#eef0ff" stroke="' . $B . '" stroke-width="3"/><path d="M260 110V84" stroke="' . $B . '" stroke-width="3"/><circle cx="260" cy="80" r="6" fill="' . $O . '"/>'
      . '<rect x="240" y="262" width="40" height="58" rx="20" fill="#eef0ff" stroke="' . $B . '" stroke-width="3"/>'
      . implode('', array_map(fn($x) => '<rect x="' . $x . '" y="232" width="20" height="34" rx="10" fill="#eef0ff" stroke="' . $B . '" stroke-width="2.5"/>', [106, 146, 336, 376]))
      . implode('', array_map(fn($x) => '<rect x="' . $x . '" y="196" width="16" height="44" fill="#fff" stroke="' . $O . '" stroke-width="2.5"/>', [206, 298])),
    // coaching: whiteboard, teacher desk and student desks
    default => '<rect x="110" y="80" width="300" height="160" rx="10" fill="#fff" stroke="' . $B . '" stroke-width="3"/>'
      . '<path d="M140 120h90M140 146h60M140 172h110" stroke="' . $B . '" stroke-width="3" stroke-linecap="round" opacity=".5"/>'
      . '<path d="M290 200l30-50 26 30 34-60" fill="none" stroke="' . $O . '" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>'
      . '<path d="M190 240l-20 40M330 240l20 40" stroke="' . $B . '" stroke-width="3"/>'
      . implode('', array_map(fn($x) => '<rect x="' . $x . '" y="300" width="70" height="14" rx="4" fill="#eef0ff" stroke="' . $B . '" stroke-width="3"/><circle cx="' . ($x + 35) . '" cy="284" r="11" fill="#fff" stroke="' . $B . '" stroke-width="3"/>', [110, 225, 340])),
  };
  [$c1t, $c1v, $c2t, $c2v] = match ($type) {
    'school' => ['Attendance today', '96.4%', 'Fees collected', '₹4.8L'],
    'college' => ['Admissions open', '1,240', 'Results published', 'Sem 4'],
    'university' => ['Affiliated colleges', '38', 'Exam forms', '12,950'],
    default => ['Active batches', '24', 'Test average', '78%'],
  };
  return '<svg class="illus" viewBox="0 0 520 380" role="img" aria-label="' . e($label ?: ucfirst($type) . ' ERP illustration') . '"><defs><linearGradient id="' . $id . '" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#eef0ff"/><stop offset="1" stop-color="#fff4ec"/></linearGradient>'
    . '<filter id="' . $id . 's" x="-20%" y="-20%" width="140%" height="160%"><feDropShadow dx="0" dy="8" stdDeviation="8" flood-color="#151a55" flood-opacity=".14"/></filter></defs>'
    . '<rect width="520" height="380" fill="url(#' . $id . ')"/>'
    . '<g stroke="' . $B . '" stroke-width="1.5" fill="none" opacity=".12"><circle cx="70" cy="300" r="40"/><path d="M440 50l30 20-30 20-30-20z"/><path d="M455 320h40M475 300v40"/><rect x="30" y="140" width="40" height="30" rx="4"/></g>'
    . '<path d="M40 320h440" stroke="' . $B . '" stroke-width="3" stroke-linecap="round" opacity=".35"/>'
    . $build
    . '<g filter="url(#' . $id . 's)"><rect x="24" y="28" width="150" height="62" rx="12" fill="#fff"/><rect x="346" y="250" width="150" height="62" rx="12" fill="#fff"/></g>'
    . '<rect x="38" y="42" width="34" height="34" rx="9" fill="#eef0ff"/><path d="M47 60l6 6 12-13" fill="none" stroke="' . $B . '" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>'
    . '<text x="82" y="54" font-size="11" fill="#5b6180" font-family="system-ui,Segoe UI,sans-serif">' . $c1t . '</text><text x="82" y="74" font-size="17" font-weight="700" fill="#151a55" font-family="system-ui,Segoe UI,sans-serif">' . $c1v . '</text>'
    . '<rect x="360" y="264" width="34" height="34" rx="9" fill="#fff4ec"/><path d="M368 290l8-9 6 5 9-11" fill="none" stroke="' . $O . '" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>'
    . '<text x="404" y="276" font-size="11" fill="#5b6180" font-family="system-ui,Segoe UI,sans-serif">' . $c2t . '</text><text x="404" y="296" font-size="17" font-weight="700" fill="#151a55" font-family="system-ui,Segoe UI,sans-serif">' . $c2v . '</text>'
    . '</svg>';
}

/* Student / parent portal mock-up in HTML (replaces the old screenshot). */
function portal_mock() {
  return '<div class="ui-card portal" aria-label="Sample student portal home screen">'
    . '<div class="ui-head"><div><small>Student portal · 2026–27</small><b>Hi Aarav 👋</b></div><span class="ui-chip">Class VIII-B</span></div>'
    . '<div class="att"><div class="ring" style="--p:94"><b>94%</b><small>attendance</small></div>'
    . '<ul class="att-rows"><li><span>Maths</span><i style="--w:92%"></i><b>92</b></li><li><span>Science</span><i style="--w:88%"></i><b>88</b></li><li><span>English</span><i style="--w:85%"></i><b>85</b></li><li><span>Social</span><i style="--w:90%"></i><b>90</b></li></ul></div>'
    . '<ul class="ui-list"><li><span class="av o">₹</span><span><b>Term 3 fee · ₹12,500</b><small>Due 10 Jan · Pay with UPI</small></span><span class="amt"><em class="due">Due</em></span></li>'
    . '<li><span class="av">HW</span><span><b>Science homework</b><small>Chapter 7 · submit by Friday</small></span><span class="amt"><em class="ok">New</em></span></li></ul>'
    . '<div class="ui-foot"><span>' . i('bus') . ' Bus 4 arrives at 2:45 PM · live tracking on</span></div></div>';
}

/* Blog / doc cover art. */
function cover_art($icon, $cat, $variant = 'a', $lg = false) {
  return '<div class="cover-art cv-' . $variant . ($lg ? ' lg' : '') . '" aria-hidden="true"><span class="cat">' . e($cat) . '</span><span class="ci">' . i($icon) . '</span></div>';
}

function post_card($s, $p, $feat = false) {
  return '<a class="post' . ($feat ? ' feat' : '') . '" href="' . u("blog_details/$s.html") . '" data-cat="' . e(strtolower(str_replace(' ', '-', $p[1]))) . '">'
    . photo_cover($s, $p)
    . '<div class="pb"><div class="meta"><span>' . date('j M Y', strtotime($p[2])) . '</span><span>' . $p[5] . ' min read</span></div>'
    . '<h3>' . $p[0] . '</h3><p>' . $p[3] . '</p><span class="link">Read article ' . i('arrow-right') . '</span></div></a>';
}

function latest_posts($n = 3, $title = 'Guides and insights for education leaders', $soft = true) {
  $o = '<section class="sec' . ($soft ? ' soft' : '') . '"><div class="wrap"><div class="sec-head-row"><div class="head left"><span class="eyebrow">Resources</span><h2>' . $title . '</h2></div><a class="btn btn-outline" href="' . u('blogs.html') . '">All articles ' . i('arrow-right') . '</a></div><div class="grid g3">';
  $ps = posts(); uasort($ps, fn($a, $b) => strcmp($b[2], $a[2]));
  foreach (array_slice($ps, 0, $n, true) as $s => $p) $o .= post_card($s, $p);
  return $o . '</div></div></section>';
}

/* Bento feature grid. */
function bento() {
  return '<section class="sec art"><div class="wrap"><div class="head"><span class="eyebrow">Platform</span><h2>Everything your campus runs on, <span class="hl">built to work together</span></h2><p class="lead">One student record flows through admissions, fees, attendance, exams, transport and the parent app. Nobody enters the same data twice.</p></div>'
    . '<div class="bento">'
    . '<div class="bx c4 dark"><span class="eyebrow" style="color:#ffb27a">Unified record</span><h3>One profile per student, from enquiry to alumni</h3><p>Admission details, fee ledger, attendance, marks, documents, transport and health records in one place, with a complete audit trail.</p><div class="vis"><div class="mini-kpis" style="grid-template-columns:repeat(4,1fr)"><div style="background:rgba(255,255,255,.08)"><b style="color:#fff">1,458</b><small style="color:#c9cdf4">Students</small></div><div style="background:rgba(255,255,255,.08)"><b style="color:#fff">96%</b><small style="color:#c9cdf4">Attendance</small></div><div style="background:rgba(255,255,255,.08)"><b style="color:#fff">112</b><small style="color:#c9cdf4">Staff</small></div><div style="background:rgba(255,255,255,.08)"><b style="color:#fff">14</b><small style="color:#c9cdf4">Bus routes</small></div></div></div></div>'
    . '<div class="bx c2 warm"><span class="eyebrow">Fees</span><h3>Online fee collection</h3><p>UPI, cards and net banking with automatic receipts.</p><div class="vis"><div class="mini-bars"><i style="--h:40%"></i><i style="--h:65%"></i><i style="--h:50%"></i><i style="--h:80%"></i><i style="--h:60%"></i><i style="--h:95%"></i></div></div></div>'
    . '<div class="bx c2"><span class="eyebrow">Communication</span><h3>Reach every parent instantly</h3><p>App notifications, SMS, WhatsApp and email from one screen.</p><div class="vis mini-chat"><span>' . i('bell') . ' PTM on Saturday, 10 AM</span><span>' . i('clipboard-check') . ' Aarav marked present</span></div></div>'
    . '<div class="bx c2"><span class="eyebrow">Exams</span><h3>Report cards in minutes</h3><p>CBSE, ICSE, State Board and custom grading with automatic calculation.</p><div class="vis mini-kpis"><div><b>CCE</b><small>Scholastic</small></div><div><b>A1</b><small>Grade</small></div></div></div>'
    . '<div class="bx c2 dark"><span class="eyebrow" style="color:#ffb27a">Security</span><h3>Your data, protected</h3><p>Role-based access, encryption in transit and daily backups.</p><div class="vis lock-badges"><span>' . i('lock') . ' SSL</span><span>' . i('key') . ' Role access</span><span>' . i('database') . ' Daily backup</span></div></div>'
    . '<div class="bx c3"><span class="eyebrow">Mobile</span><h3>Apps for parents, students and teachers</h3><p>Branded Android and iOS apps: attendance, homework, results, fees and live bus tracking.</p><div class="vis chips"><span class="chip">' . i('smartphone') . 'Parent app</span><span class="chip">' . i('clipboard-check') . 'Teacher app</span><span class="chip">' . i('bar-chart') . 'Management app</span></div></div>'
    . '<div class="bx c3 warm"><span class="eyebrow">Integrations</span><h3>Works with tools you already use</h3><p>Payment gateways, Tally, SMS and WhatsApp, RFID and biometric devices, GPS and video classes.</p><div class="vis chips"><span class="chip">' . i('credit-card') . 'Payments</span><span class="chip">' . i('rupee') . 'Tally</span><span class="chip">' . i('fingerprint') . 'Biometric</span><span class="chip">' . i('navigation') . 'GPS</span></div></div>'
    . '</div></div></section>';
}

/* Solutions by institution type, as tabs. */
function solutions_tabs() {
  $t = [
    ['school', 'Schools', 'school', 'School ERP for CBSE, ICSE, IB and State Boards', 'Pre-primary to Class XII on one platform: online admissions, fee instalments, CCE report cards, transport, library and a parent app your families will actually use.', ['Admission enquiry to TC in one workflow', 'Board-ready report cards and marksheets', 'Bus tracking and absence alerts for parents'], 'school-erp-of-edusofterp.html'],
    ['college', 'Colleges', 'graduation', 'College ERP for degree, junior and professional colleges', 'Semester and credit systems, electives, internal assessments, university exam forms and accreditation reports such as NAAC, NIRF and AISHE.', ['Choice-based credit system support', 'Online admission with merit lists', 'Placement and alumni tracking'], 'college-erp-of-edusofterp.html'],
    ['university', 'Universities', 'landmark', 'University ERP for multi-faculty, multi-campus institutions', 'Central control with campus-level autonomy: affiliation management, examination and evaluation, research, hostels and finance across departments.', ['Affiliated college management', 'Large-scale exam and evaluation', 'Consolidated reports for leadership'], 'university-erp-of-edusofterp.html'],
    ['coaching', 'Coaching institutes', 'briefcase', 'Institute ERP for coaching and training centres', 'Enquiry follow-up, batches, test series, performance analytics and instalment fees across one or many branches.', ['Lead and enquiry management', 'Online tests with rank analysis', 'Branch-wise fee and staff reports'], 'coaching-institute-erp.html'],
    ['groups', 'School groups', 'building', 'Group ERP for trusts and school chains', 'Run every campus from one dashboard. Standardise fees, academics and HR while each school keeps its own operations.', ['Consolidated finance across campuses', 'Group-wide policies and templates', 'Comparative academic analytics'], 'school-groups.html'],
  ];
  $o = '<section class="sec soft art"><div class="wrap"><div class="head"><span class="eyebrow">Solutions</span><h2>Built for every kind of institution</h2><p class="lead">The same proven platform, configured for how your institution actually works.</p></div><div data-tabs><div class="tabs scroll" role="tablist">';
  foreach ($t as $k => $x) $o .= '<button class="tab" role="tab" id="st-' . $x[0] . '" aria-controls="sp-' . $x[0] . '" aria-selected="' . ($k ? 'false' : 'true') . '">' . i($x[2]) . $x[1] . '</button>';
  $o .= '</div>';
  foreach ($t as $k => $x) {
    $art = in_array($x[0], ['school', 'college', 'university']) ? $x[0] : 'coaching';
    $o .= '<div class="tpanel" role="tabpanel" id="sp-' . $x[0] . '" aria-labelledby="st-' . $x[0] . '"' . ($k ? ' hidden' : '') . '><div><span class="ico-box">' . i($x[2]) . '</span><h3>' . $x[3] . '</h3><p>' . $x[4] . '</p><ul class="checks" style="margin:18px 0 24px">'
      . implode('', array_map(fn($c) => "<li>$c</li>", $x[5])) . '</ul><a class="btn btn-primary" href="' . u($x[6]) . '">Explore ' . strtolower($x[1]) . ' ' . i('arrow-right') . '</a></div><div class="ill-box">' . prod_art($art, $x[3]) . '</div></div>';
  }
  return $o . '</div></div></section>';
}

/* What each role gets. */
function role_switcher($id = 'roles') {
  $r = [
    ['mgmt', 'Management', 'bar-chart', 'See the whole institution at a glance', 'Live dashboards for admissions, collections, dues, attendance and staff, across one campus or many.', [['trending-up', 'Daily collection and dues reports', 'By class, fee head and payment mode'], ['users', 'Admission funnel', 'From enquiry to confirmed seat'], ['shield', 'Approvals and audit trail', 'Who changed what, and when']]],
    ['office', 'Admin office', 'briefcase', 'Finish office work before lunch', 'Admissions, fee counters, certificates, ID cards and circulars without registers or spreadsheets.', [['file-text', 'Certificates in one click', 'Bonafide, TC and character certificates'], ['id-card', 'ID cards and admit cards', 'Printed in bulk from student data'], ['wallet', 'Fee counter', 'Receipts, concessions and refunds']]],
    ['teachers', 'Teachers', 'book', 'Spend less time on paperwork', 'Attendance, homework, marks entry and lesson plans from the mobile app, in minutes.', [['clipboard-check', 'Attendance in 30 seconds', 'Parents are alerted automatically'], ['award', 'Marks entry', 'Report cards calculate themselves'], ['calendar', 'Timetable and substitutions', 'Always up to date']]],
    ['parents', 'Parents', 'heart-pulse', 'Always know how your child is doing', 'Attendance, homework, results, fees and bus location in one app, in your school’s branding.', [['bell', 'Instant alerts', 'Absence, results and circulars'], ['credit-card', 'Pay fees online', 'UPI, cards and net banking'], ['navigation', 'Live bus tracking', 'Know when to leave home']]],
    ['students', 'Students', 'graduation', 'Everything for class in one place', 'Timetable, homework, study material, online tests and results, on phone or laptop.', [['layers', 'Study material', 'Notes and assignments by subject'], ['monitor', 'Online tests', 'Instant scores and analysis'], ['calendar', 'Exam schedule', 'Hall tickets and results']]],
  ];
  $o = '<section class="sec" id="' . $id . '"><div class="wrap"><div class="head"><span class="eyebrow">For every role</span><h2>One platform, <span class="hl">the right view for everyone</span></h2><p class="lead">Each user sees only what they need, with permissions you control.</p></div><div data-tabs><div class="tabs scroll" role="tablist">';
  foreach ($r as $k => $x) $o .= '<button class="tab" role="tab" id="rt-' . $x[0] . '" aria-controls="rp-' . $x[0] . '" aria-selected="' . ($k ? 'false' : 'true') . '">' . i($x[2]) . $x[1] . '</button>';
  $o .= '</div>';
  foreach ($r as $k => $x) {
    $o .= '<div class="tpanel" role="tabpanel" id="rp-' . $x[0] . '" aria-labelledby="rt-' . $x[0] . '"' . ($k ? ' hidden' : '') . '><div><span class="eyebrow">' . $x[1] . '</span><h3>' . $x[3] . '</h3><p>' . $x[4] . '</p><a class="link" href="' . u('demo-request.html') . '">See it in a demo ' . i('arrow-right') . '</a></div><ul class="rolelist">';
    foreach ($x[5] as $f) $o .= '<li>' . i($f[0]) . '<span><b>' . $f[1] . '</b><small>' . $f[2] . '</small></span></li>';
    $o .= '</ul></div>';
  }
  return $o . '</div></div></section>';
}

/* Security and data protection band. */
function security_band() {
  $b = [['lock', 'Encrypted in transit', 'HTTPS/TLS on every page and app call'], ['key', 'Role-based access', 'Permissions by role, campus and module'], ['database', 'Daily backups', 'With point-in-time restore on request'], ['eye', 'Audit trail', 'Changes logged with user and time'], ['scale', 'DPDP Act ready', 'Consent, access and erasure workflows'], ['cloud', 'Cloud or on-premise', 'Host with us or on your own servers']];
  $o = '<section class="sec"><div class="wrap"><div class="secband art-dark"><div><span class="eyebrow" style="color:#ffb27a">Trust &amp; security</span><h2>Student data deserves serious protection</h2><p>EdusoftERP is built around privacy by design. You remain the owner of your data, and we process it only to provide the service, in line with the IT Act 2000 and the Digital Personal Data Protection Act 2023.</p><div class="btn-row" style="margin-top:22px"><a class="btn btn-accent" href="' . u('security-compliance.html') . '">Security &amp; compliance ' . i('arrow-right') . '</a><a class="btn btn-outline-light" href="' . u('policy-privacy.html') . '">Privacy Policy</a></div></div><div class="grid g2">';
  foreach ($b as $x) $o .= '<div class="sb">' . i($x[0]) . '<b>' . $x[1] . '</b><small>' . $x[2] . '</small></div>';
  return $o . '</div></div></div></section>';
}

/* Comparison: EdusoftERP vs spreadsheets vs disconnected apps. */
function compare_table() {
  $rows = [
    ['Single student record across all modules', 'yes', 'no', 'part'],
    ['Online fee collection with automatic receipts', 'yes', 'no', 'part'],
    ['Board-ready report cards', 'yes', 'part', 'part'],
    ['Parent, teacher and management mobile apps', 'yes', 'no', 'part'],
    ['RFID / biometric attendance integration', 'yes', 'no', 'no'],
    ['Role-based access and audit trail', 'yes', 'no', 'part'],
    ['Data migration and staff training', 'yes', 'no', 'no'],
    ['Local support team in India', 'yes', 'no', 'part'],
  ];
  $lbl = ['yes' => '✓ Included', 'no' => '✕ No', 'part' => '◐ Partial'];
  $o = '<div class="cmp-wrap"><table class="cmp"><thead><tr><th scope="col">Capability</th><th scope="col" class="us">EdusoftERP</th><th scope="col">Spreadsheets &amp; registers</th><th scope="col">Separate point apps</th></tr></thead><tbody>';
  foreach ($rows as $r) $o .= '<tr><td>' . $r[0] . '</td><td class="us">' . $lbl[$r[1]] . '</td><td class="' . $r[2] . '">' . $lbl[$r[2]] . '</td><td class="' . $r[3] . '">' . $lbl[$r[3]] . '</td></tr>';
  return $o . '</tbody></table></div>';
}

function compare_section($soft = true) {
  return '<section class="sec' . ($soft ? ' soft' : '') . '"><div class="wrap"><div class="head"><span class="eyebrow">Compare</span><h2>Why institutions switch to EdusoftERP</h2><p class="lead">Most campuses start with registers, spreadsheets and a few disconnected apps. Here is what changes with one integrated platform.</p></div>' . compare_table()
    . '<p class="center" style="margin-top:28px"><a class="link" href="' . u('why-edusofterp.html') . '">Read why institutions choose EdusoftERP ' . i('arrow-right') . '</a></p></div></section>';
}

/* Implementation timeline. */
function timeline($items) {
  $o = '<div class="tl">';
  foreach ($items as $x) $o .= '<div class="tl-i"><span class="wk">' . $x[0] . '</span><h3>' . $x[1] . '</h3><p>' . $x[2] . '</p></div>';
  return $o . '</div>';
}

function onboarding_steps() {
  return [
    ['Week 1', 'Discovery and configuration', 'We study your fee structures, classes, exam pattern and workflows, then configure EdusoftERP to match.'],
    ['Week 1–2', 'Data migration', 'Student, staff and fee data is imported from your spreadsheets or previous software, then verified with your office.'],
    ['Week 2–3', 'Training', 'Role-wise sessions for administrators, accountants, teachers and management, with recorded guides.'],
    ['Week 3–4', 'Go-live and app launch', 'Parents receive app login details; our team supports the first fee cycle and the first attendance week.'],
    ['Ongoing', 'Support and updates', 'Phone, email and remote support, plus regular product updates at no extra cost during your subscription.'],
  ];
}

/* Metric band. */
function metrics($items) {
  $o = '<div class="metric-row">';
  foreach ($items as $x) $o .= '<div class="metric"><b>' . $x[0] . '</b><p>' . $x[1] . '</p></div>';
  return $o . '</div>';
}

/* Testimonial strip (3 cards). */
function testimonial_strip($title = 'What institutions say about EdusoftERP') {
  $o = '<section class="sec"><div class="wrap"><div class="sec-head-row"><div class="head left"><span class="eyebrow">Customer stories</span><h2>' . $title . '</h2></div><a class="btn btn-outline" href="' . u('testimonials.html') . '">More testimonials ' . i('arrow-right') . '</a></div><div class="grid g3">';
  foreach (array_slice(testimonials(), 0, 3) as $t) $o .= tcard($t);
  return $o . '</div></div></section>';
}

/* ---------- Help Center / documentation ---------- */
function docs() {
  // slug => [title, icon, summary, group]
  return [
    'getting-started' => ['Getting started with EdusoftERP', 'zap', 'Sign in, set up the academic year and learn how the platform is organised.', 'Basics'],
    'user-roles' => ['Users, roles and permissions', 'key', 'Create staff accounts and control exactly what each role can see and do.', 'Basics'],
    'data-import' => ['Importing your existing data', 'database', 'Bring students, parents, staff and opening fee balances in from spreadsheets.', 'Basics'],
    'admissions' => ['Admissions and student records', 'user-plus', 'Enquiries, applications, admission, student profiles, promotion and certificates.', 'Modules'],
    'fee-management' => ['Fee management and online payments', 'wallet', 'Fee heads, instalments, concessions, collection, reminders and reports.', 'Modules'],
    'attendance' => ['Student and staff attendance', 'clipboard-check', 'Daily and period-wise attendance, RFID and biometric devices, and parent alerts.', 'Modules'],
    'exams-report-cards' => ['Examinations and report cards', 'award', 'Assessment structure, marks entry, grading, approval and report-card printing.', 'Modules'],
    'mobile-app-setup' => ['Setting up the mobile apps', 'smartphone', 'Roll out the parent, student and teacher apps and get families signed in.', 'Mobile'],
  ];
}

function docs_nav($cur = '') {
  $o = '<nav class="docs-nav" aria-label="Help Center">';
  $groups = [];
  foreach (docs() as $s => $d) $groups[$d[3]][$s] = $d;
  $o .= '<ul><li><a href="' . u('help-center.html') . '"' . ($cur === '' ? ' class="on" aria-current="page"' : '') . '>' . i('home') . 'Help Center home</a></li></ul>';
  foreach ($groups as $g => $items) {
    $o .= '<p>' . $g . '</p><ul>';
    foreach ($items as $s => $d) $o .= '<li><a href="' . u("docs/$s.html") . '"' . ($s === $cur ? ' class="on" aria-current="page"' : '') . '>' . i($d[1]) . $d[0] . '</a></li>';
    $o .= '</ul>';
  }
  return $o . '<p>Need help?</p><ul><li><a href="' . u('support.html') . '">' . i('headset') . 'Contact support</a></li></ul></nav>';
}

function doc_page($slug, $html, $updated = '17 December 2026') {
  global $EXTRA_META;
  $all = docs(); $d = $all[$slug]; $keys = array_keys($all); $k = array_search($slug, $keys);
  $EXTRA_META = ['title' => $d[0] . ' | EdusoftERP Help Center', 'desc' => $d[2], 'nav' => 'resources',
    'schema' => [['@type' => 'TechArticle', 'headline' => $d[0], 'description' => $d[2], 'dateModified' => date('Y-m-d', strtotime($updated)), 'publisher' => ['@id' => SITE . '#org']]]];
  $toc = [];
  $html = preg_replace_callback('~<h2>(.*?)</h2>~', function ($mm) use (&$toc) {
    $id = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strip_tags($mm[1]))), '-');
    $toc[] = '<li><a href="#' . $id . '">' . strip_tags($mm[1]) . '</a></li>';
    return '<h2 id="' . $id . '">' . $mm[1] . '</h2>';
  }, $html);
  $o = phero($d[0], $d[2], ['Help Center' => 'help-center.html', $d[3] => null], '<button class="help-search" data-search type="button">' . i('search') . '<span>Search guides and pages…</span><kbd>Ctrl K</kbd></button>');
  $o .= '<section class="sec"><div class="wrap docs-grid">' . docs_nav($slug) . '<article class="doc article">'
    . '<div class="doc-meta"><span>' . i('clock') . 'Updated ' . $updated . '</span><span>' . i('users') . 'For administrators</span></div>'
    . '<div class="callout">' . i('info') . '<span>This guide explains concepts and the usual workflow. Menu names and screens can differ slightly depending on your institution’s configuration and version. Your implementation team will show you the exact screens during training.</span></div>'
    . (count($toc) > 2 ? '<nav class="toc-inline" aria-label="On this page"><b>On this page</b><ol>' . implode('', $toc) . '</ol></nav>' : '')
    . $html . '<div class="doc-pager">'
    . ($k > 0 ? '<a href="' . u('docs/' . $keys[$k - 1] . '.html') . '"><small>Previous</small>' . $all[$keys[$k - 1]][0] . '</a>' : '<span></span>')
    . ($k < count($keys) - 1 ? '<a href="' . u('docs/' . $keys[$k + 1] . '.html') . '"><small>Next</small>' . $all[$keys[$k + 1]][0] . '</a>' : '<a href="' . u('support.html') . '"><small>Still stuck?</small>Contact support</a>')
    . '</div></article></div></section>';
  return $o;
}

/* ---------- Photography (Unsplash Licence: free commercial use, no attribution required; credited anyway) ---------- */
function photo_credits() {
  return [
    "classroom-students" => ["Yogendra Singh", "https://unsplash.com/photos/girls-in-classroom-M92wusZZ_qg"],
    "classroom-desks" => ["Haseeb Modi", "https://unsplash.com/photos/a-group-of-children-sitting-at-desks-in-a-classroom-OcDJhBm8Jnc"],
    "students-reading" => ["Swastik Arora", "https://unsplash.com/photos/two-young-girls-sitting-at-a-desk-in-a-classroom-TcKmus54ij0"],
    "primary-class" => ["Swastik Arora", "https://unsplash.com/photos/a-group-of-young-children-sitting-in-a-classroom-nFx5TuNxz64"],
    "campus-building" => ["Shashank Raghuvanshi", "https://unsplash.com/photos/a-large-white-building-sitting-on-top-of-a-lush-green-field-PJHeL-Cy8rM"],
    "campus-flag" => ["Shashank Raghuvanshi", "https://unsplash.com/photos/a-large-building-with-a-flag-pole-in-front-of-it-Wcbk6m_9bXE"],
    "campus-walk" => ["Shashank Raghuvanshi", "https://unsplash.com/photos/a-couple-of-people-that-are-walking-down-a-path-E3rYHQ_gfk0"],
    "lecture-hall" => ["Vishnu Mehra", "https://unsplash.com/photos/students-attending-a-lecture-in-a-modern-classroom-v3P_spLsOH0"],
    "lecture" => ["Vitaly Gariev", "https://unsplash.com/photos/professor-lectures-to-students-in-a-classroom-setting-RDf6Cvns88Q"],
    "college-hands" => ["Vitaly Gariev", "https://unsplash.com/photos/students-raising-hands-in-a-lecture-hall-classroom-r_UZcR2VFqE"],
    "school-bus" => ["Jaykumar Bherwani", "https://unsplash.com/photos/a-yellow-school-bus-parked-on-a-street-DVkEi5_2McI"],
    "accounts" => ["Jakub Żerdzicki", "https://unsplash.com/photos/a-person-sitting-at-a-desk-with-a-calculator-and-a-notebook-LNnmSumlwO4"],
    "finance-desk" => ["Jakub Żerdzicki", "https://unsplash.com/photos/office-desk-with-smartphone-and-financial-charts-heiYgqp0Tsk"],
    "parent-phone" => ["Vitaly Gariev", "https://unsplash.com/photos/mother-and-daughter-take-a-selfie-together-JRrM5ib9Tn8"],
    "tablet" => ["Brooke Cagle", "https://unsplash.com/photos/woman-using-tablet-at-wooden-table-uWVWQ8gF8PE"],
    "security" => ["Zulfugar Karimov", "https://unsplash.com/photos/a-security-and-privacy-dashboard-with-its-status--nBClEqKKVM"],
    "training" => ["Campaign Creators", "https://unsplash.com/photos/man-standing-in-front-of-people-sitting-beside-table-with-laptop-computers-gMsnXqILjp4"],
    "library" => ["Zoshua Colah", "https://unsplash.com/photos/student-studies-at-a-library-with-books-klbApl9mxr0"],
    "students-laptop" => ["Vitaly Gariev", "https://unsplash.com/photos/diverse-group-of-students-gathered-around-a-laptop-8gAbl776pc0"],
    "student-desk" => ["Vitaly Gariev", "https://unsplash.com/photos/young-boy-smiles-at-desk-with-laptop-and-chalkboard-SVZLEdFXI2E"],
  ];
}

function photo($name, $alt, $extra = '') {
  [$w, $h] = in_array($name, ['school-bus', 'campus-walk']) ? [1000, 667] : [1200, 800];
  return img("assets/img/photos/$name.webp", $alt, $w, $h, $extra);
}

/* Blog cover photo per post */
function post_photo($slug) {
  return [
    'school-erp-buyers-checklist' => 'classroom-desks', 'online-fee-collection-for-schools' => 'finance-desk', 'rfid-biometric-attendance-schools' => 'classroom-students',
    'dpdp-act-for-schools' => 'security', 'naac-accreditation-with-erp' => 'campus-building', 'parent-engagement-school-app' => 'parent-phone',
    'gps-school-bus-tracking' => 'school-bus', 'excel-to-erp-migration' => 'accounts', 'cbse-report-card-automation' => 'students-reading',
    'nep-2020-digital-school-administration' => 'primary-class', 'why-schools-need-smart-erp-2025' => 'students-laptop', 'coaching-institute-erp-automation' => 'lecture',
    'cloud-erp-for-colleges' => 'college-hands', 'how-school-erp-software-transforms-academic-administration' => 'tablet',
  ][$slug] ?? 'classroom-desks';
}

function photo_cover($slug, $p, $lg = false) {
  return '<div class="cover-photo' . ($lg ? ' lg' : '') . '">' . photo(post_photo($slug), $p[0], $lg ? 'nolazy' : '') . '<span class="cat">' . i($p[4]) . e($p[1]) . '</span></div>';
}

/* Photo split: image with floating stat card beside text. */
function photo_split($name, $alt, $eyebrow, $title, $text, $bullets = [], $stat = null, $rev = false, $bg = '') {
  $o = '<section class="sec' . ($bg ? " $bg" : '') . '"><div class="wrap split' . ($rev ? ' rev' : '') . '"><div class="ph-frame">' . photo($name, $alt);
  if ($stat) $o .= '<div class="ph-stat"><span class="ico-box' . ($stat[3] ?? '') . '">' . i($stat[0]) . '</span><span><b>' . $stat[1] . '</b><small>' . $stat[2] . '</small></span></div>';
  $o .= '</div><div><span class="eyebrow">' . $eyebrow . '</span><h2>' . $title . '</h2><p class="lead">' . $text . '</p>';
  if ($bullets) $o .= '<ul class="checks" style="margin-top:22px">' . implode('', array_map(fn($b) => "<li>$b</li>", $bullets)) . '</ul>';
  return $o . '</div></div></section>';
}

/* Photo mosaic: real campuses. */
function photo_mosaic($title = 'Built for real Indian campuses', $lead = 'From village primary schools to multi-faculty universities, EdusoftERP runs the everyday work of education — so teachers can focus on students.') {
  $t = [
    ['classroom-students', 'Students attentive in a school classroom', 'Schools', 'Attendance, homework and report cards'],
    ['campus-building', 'University campus building with lawns', 'Universities', 'Affiliation, exams and research'],
    ['college-hands', 'College students raising hands in a lecture', 'Colleges', 'Semesters, credits and placements'],
    ['primary-class', 'Young primary school children in class', 'Primary', 'Simple progress cards parents understand'],
    ['students-laptop', 'Students preparing together around a laptop', 'Institutes', 'Batches, test series and fees'],
  ];
  $o = '<section class="sec"><div class="wrap"><div class="head"><span class="eyebrow">Where EdusoftERP works</span><h2>' . $title . '</h2><p class="lead">' . $lead . '</p></div><div class="mosaic">';
  foreach ($t as $k => $x) $o .= '<figure class="mz mz' . $k . '">' . photo($x[0], $x[1]) . '<figcaption><b>' . $x[2] . '</b><span>' . $x[3] . '</span></figcaption></figure>';
  return $o . '</div></div></section>';
}

/* ---------- Trust: certification seals, letters, proof ---------- */
function seal($mid, $ring, $sub, $tone = 'b') {
  static $n = 0; $n++;
  [$c1, $c2] = $tone === 'o' ? ['#f96400', '#b84300'] : ($tone === 'g' ? ['#16a34a', '#0f6b33'] : ['#3b44c4', '#151a55']);
  $id = 'sr' . $n;
  return '<svg class="seal" viewBox="0 0 120 120" aria-hidden="true"><defs><linearGradient id="' . $id . 'g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $c1 . '"/><stop offset="1" stop-color="' . $c2 . '"/></linearGradient>'
    . '<path id="' . $id . '" d="M60 60m-43 0a43 43 0 1 1 86 0a43 43 0 1 1-86 0"/></defs>'
    . '<circle cx="60" cy="60" r="57" fill="url(#' . $id . 'g)"/><circle cx="60" cy="60" r="52" fill="none" stroke="#fff" stroke-opacity=".5" stroke-dasharray="2 3"/>'
    . '<circle cx="60" cy="60" r="34" fill="#fff"/>'
    . '<text font-family="system-ui,Segoe UI,sans-serif" font-size="9" font-weight="700" letter-spacing="2.2" fill="#fff"><textPath href="#' . $id . '" startOffset="0">' . $ring . '</textPath></text>'
    . '<text x="60" y="' . ($sub ? 60 : 66) . '" text-anchor="middle" font-family="system-ui,Segoe UI,sans-serif" font-size="' . (strlen($mid) > 4 ? 15 : 20) . '" font-weight="800" fill="' . $c2 . '">' . $mid . '</text>'
    . ($sub ? '<text x="60" y="75" text-anchor="middle" font-family="system-ui,Segoe UI,sans-serif" font-size="8.5" font-weight="700" letter-spacing=".5" fill="' . $c1 . '">' . $sub . '</text>' : '')
    . '</svg>';
}

function trust_items() {
  return [
    ['ISO', 'ISO CERTIFIED COMPANY • QUALITY ASSURED • ', 'CERTIFIED', 'b', 'ISO certified', 'Quality-managed processes for development, delivery and support.'],
    ['SSL', 'SECURE CONNECTION • ENCRYPTED • HTTPS • ', 'TLS', 'g', 'SSL / TLS secured', 'Every page and app call is encrypted in transit.'],
    ['DPDP', 'PRIVACY BY DESIGN • DATA PROTECTION • ', 'ACT 2023', 'b', 'DPDP Act aligned', 'Consent, access and erasure workflows for institutions.'],
    ['24h', 'AUTOMATIC BACKUP • DATA SAFETY • ', 'BACKUPS', 'o', 'Daily backups', 'Automatic backups with restore on request.'],
    ['IN', 'MADE IN INDIA • BUILT IN MUMBAI • ', 'MADE IN', 'o', 'Made in India', 'Built and supported by our team in Mumbai.'],
    ['2010', 'TRUSTED SINCE 2010 • EDUCATION ERP • ', 'SINCE', 'b', 'Since 2010', '15+ years serving 200+ institutions.'],
  ];
}

/* Compact badge row (hero / footer). */
function trust_strip($cls = '', $n = 6) {
  $o = '<ul class="tstrip ' . $cls . '" aria-label="Certifications and security">';
  foreach (array_slice(trust_items(), 0, $n) as $t) $o .= '<li>' . seal($t[0], $t[1], $t[2], $t[3]) . '<span>' . $t[4] . '</span></li>';
  return $o . '</ul>';
}

/* Customer avatars + rating line. */
function proof_line() {
  $o = '<div class="proof"><span class="avs">';
  foreach (['t1', 't2', 't3', 't4', 't10'] as $p) $o .= img("assets/img/people/$p.webp", '', 40, 40, 'nolazy');
  return $o . '</span><span><b>Trusted by 200+ institutions</b><small>Schools, colleges and universities across India</small></span></div>';
}

/* Full trust section: seals + appreciation letters + founder note. */
function trust_section($soft = true) {
  $o = '<section class="sec' . ($soft ? ' soft' : '') . ' art"><div class="wrap"><div class="head"><span class="eyebrow">Certified · Secure · Trusted</span><h2>An ISO certified partner <span class="hl">you can rely on</span></h2><p class="lead">Institutions trust EdusoftERP with their most important records. We back that trust with certified processes, strong security and 15+ years of delivery.</p></div><div class="seals">';
  foreach (trust_items() as $t) $o .= '<div class="seal-card">' . seal($t[0], $t[1], $t[2], $t[3]) . '<b>' . $t[4] . '</b><small>' . $t[5] . '</small></div>';
  $o .= '</div><div class="letters-row"><div class="lr-copy"><span class="eyebrow">Appreciation from clients</span><h3>Letters from the institutions we serve</h3><p>Principals and managements have written to thank our team for implementation and support. These are their original letters.</p><a class="btn btn-outline" href="' . u('testimonials.html') . '">Read customer stories ' . i('arrow-right') . '</a></div><div class="lr-imgs">';
  foreach (['adarsh' => 'Adarsh Vidya Mandir High School', 'holy-angel' => 'Holy Angel High School', 'royal-academy' => 'Royal Academy High School', 'st-anthony' => 'St. Anthony School'] as $f => $n)
    $o .= '<a href="' . u("assets/img/letters/$f.webp") . '" target="_blank" rel="noopener" title="Appreciation letter from ' . $n . '">' . img("assets/img/letters/$f.webp", "Appreciation letter from $n", 900, 1267) . '</a>';
  return $o . '</div></div></div></section>';
}
