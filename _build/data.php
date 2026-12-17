<?php
/* Module catalogue — names taken from the client's live site, descriptions rewritten. */
function feature_groups() {
  return [
    'student' => ['graduation', 'Student & Academic Management', 'The full student lifecycle, from first enquiry to final certificate.', [
      ['message', 'Enquiry Management', 'Capture walk-in, phone and website enquiries and follow each one up to admission.'],
      ['user-plus', 'Online Admission', 'Application forms, document upload, merit lists and approval workflows.'],
      ['clipboard-check', 'Student Attendance', 'Daily or period-wise attendance by app, biometric or RFID, with instant parent alerts.'],
      ['calendar', 'Academic Calendar', 'Plan terms, holidays, exams and events and publish them to everyone at once.'],
      ['clock', 'Class Timetable', 'Clash-free timetables, teacher allocation and substitution management.'],
      ['id-card', 'ID Cards', 'Design and print student and staff ID cards straight from their records.'],
      ['file-text', 'Certificates', 'Bonafide, leaving/transfer, character and course certificates in one click.'],
      ['bar-chart', 'Student MIS', 'Complete student profiles, history and performance analytics.'],
      ['book', 'Library Management', 'Catalogue, issue and return, barcodes, due dates and fines.'],
      ['building', 'Hostel Management', 'Rooms and beds, allocation, hostel fees, mess and attendance.'],
      ['home', 'Day Boarding', 'Day-care and day-boarding schedules, supervision and pick-up records.'],
      ['heart-pulse', 'Infirmary', 'Student health records, medical visits and vaccination logs.'],
    ]],
    'exam' => ['award', 'Examination & Assessment', 'Plan, conduct and publish exams with board-ready report cards.', [
      ['award', 'Exam Management', 'Exam schedules, seating, hall tickets, marks entry and grading rules.'],
      ['monitor', 'Online Exams', 'Timed MCQ and subjective tests with automatic evaluation.'],
      ['list-check', 'Class Tests', 'Unit tests and assignments with progress tracking per student.'],
      ['file-text', 'Report Cards & Mark-sheets', 'CBSE, ICSE, State Board and university formats, generated automatically.'],
    ]],
    'finance' => ['wallet', 'Fees, Finance & Assets', 'Collect fees faster and keep accounts audit-ready.', [
      ['wallet', 'Fee Collection', 'Fee structures, concessions, instalments, late fees, receipts and reminders.'],
      ['credit-card', 'Online Payments', 'Parents pay through UPI, cards and net banking via an integrated gateway.'],
      ['rupee', 'Accounts', 'Ledgers, vouchers, day book and balance sheet, with Tally integration.'],
      ['package', 'Stock & Inventory', 'Purchase, issue and stock of uniforms, books and supplies.'],
      ['briefcase', 'Asset Management', 'Track furniture, IT and lab assets, their location and maintenance.'],
      ['bus', 'Transport', 'Routes, stops, vehicles, drivers, transport fees and live GPS tracking.'],
    ]],
    'hr' => ['users', 'HR & Payroll', 'Manage every member of staff from recruitment to payslip.', [
      ['briefcase', 'HR Management', 'Departments, designations, service records and compliance.'],
      ['users', 'Staff Records', 'Complete digital employee files with documents and qualifications.'],
      ['fingerprint', 'Staff Attendance', 'Biometric, RFID or app check-in with late and half-day rules.'],
      ['calendar', 'Leave Management', 'Leave policies, applications and approvals online.'],
      ['credit-card', 'Payroll', 'Salary structures, PF, ESI, TDS and professional tax, with payslips.'],
      ['user-plus', 'Recruitment', 'Job openings, applicant tracking, interviews and onboarding.'],
      ['trending-up', 'Performance', 'Appraisals, goals and teacher feedback.'],
      ['list-check', 'Task Management', 'Assign, track and close tasks across departments.'],
    ]],
    'comm' => ['message', 'Communication & Administration', 'Keep parents, students and staff informed in real time.', [
      ['bell', 'SMS, Email & App Alerts', 'Attendance, fee, exam and emergency alerts to the right people.'],
      ['megaphone', 'News & Events', 'Circulars, notices, homework and event galleries in the app.'],
      ['door', 'Visitor Management', 'Gate passes, visitor logs, approvals and student pick-up.'],
      ['ticket', 'Ticket Management', 'Raise and resolve internal and parent requests with tracking.'],
      ['file-text', 'Document Management', 'A secure, searchable store for every institutional document.'],
      ['key', 'Roles & Permissions', 'Fine-grained access for every user and department.'],
      ['play', 'Tutorials', 'Built-in help videos and guides for every module.'],
      ['bar-chart', 'Reports & Analytics', 'Hundreds of ready reports and live management dashboards.'],
    ]],
  ];
}

function integrations() {
  return [
    ['credit-card', 'Payment Gateway', 'Parents pay fees instantly and securely by UPI, card or net banking; receipts and ledgers update automatically.'],
    ['message', 'SMS Gateway', 'Bulk and automated SMS for attendance, fee reminders, exams and emergencies, with DLT-registered templates.'],
    ['whatsapp', 'WhatsApp', 'Send fee receipts, report cards and circulars on the channel parents actually read.'],
    ['mail', 'Email Gateway', 'Transactional and bulk email for invoices, notices and newsletters.'],
    ['fingerprint', 'Biometric Devices', 'Student and staff attendance is pulled from biometric devices straight into EdusoftERP.'],
    ['wifi', 'RFID', 'Walk-through RFID readers mark attendance and gate entry without queues.'],
    ['navigation', 'GPS Tracking', 'Live bus location for the transport office and for parents in the app.'],
    ['rupee', 'Tally', 'Fee collections and expenses sync with Tally for real-time accounting.'],
  ];
}

/* Shared template for School / College / University / Coaching pages. */
function product_page($p) {
  global $C;
  $o = phero($p['h1'], $p['lead'], ['Products' => null, $p['crumb'] => null],
    '<a class="btn btn-accent" href="' . u('demo-request.html') . '">Book a Free Demo ' . i('arrow-right') . '</a><a class="btn btn-outline-light" href="' . u('edusofterp-pricing.html') . '">View Pricing</a>');
  $o .= '<section class="sec-sm soft"><div class="wrap"><p class="logos-title">' . $p['for_title'] . '</p><div class="chips" style="justify-content:center">';
  foreach ($p['for'] as $t) $o .= '<span class="chip">' . i('check') . $t . '</span>';
  $o .= '</div></div></section>';
  $o .= '<section class="sec"><div class="wrap"><div class="head"><span class="eyebrow">Key Modules</span><h2>' . $p['mod_title'] . '</h2><p class="lead">' . $p['mod_lead'] . '</p></div><div class="grid g3">';
  foreach ($p['modules'] as $k => $x) $o .= '<div class="card"><span class="ico-box' . ($k % 3 == 1 ? ' o' : '') . '">' . i($x[0]) . '</span><h3>' . $x[1] . '</h3><p>' . $x[2] . '</p></div>';
  $o .= '</div><p class="center" style="margin-top:32px"><a class="link" href="' . u('features-of-edusofterp.html') . '">See the complete module list ' . i('arrow-right') . '</a></p></div></section>';
  $o .= '<section class="sec tint"><div class="wrap split"><div><span class="eyebrow">' . $p['why_eyebrow'] . '</span><h2>' . $p['why_title'] . '</h2><p class="lead">' . $p['why_lead'] . '</p><ul class="checks" style="margin-top:24px">';
  foreach ($p['why'] as $w) $o .= '<li>' . $w . '</li>';
  $o .= '</ul></div><div>' . ($p['visual'] ?? img($p['img'][0], $p['img'][1], $p['img'][2], $p['img'][3], 'style="border-radius:22px;box-shadow:var(--sh-lg);background:#fff;padding:8px"')) . '</div></div></section>';
  if (isset($p['photo'])) { $ph = $p['photo']; $o .= photo_split($ph[0], $ph[1], $ph[2], $ph[3], $ph[4], $ph[5], $ph[6], true); }
  $o .= '<section class="sec-sm"><div class="wrap"><div class="stats">';
  foreach ($p['stats'] as $s) $o .= '<div class="stat"><b>' . $s[0] . '</b><small>' . $s[1] . '</small></div>';
  $o .= '</div></div></section>';
  $o .= '<section class="sec soft"><div class="wrap"><div class="head"><span class="eyebrow">Benefits</span><h2>' . $p['ben_title'] . '</h2></div><div class="grid g3">';
  foreach ($p['benefits'] as $k => $b) $o .= '<div class="aud' . ['', ' o', ' l'][$k % 3] . '"><span class="ico-box">' . i($b[0]) . '</span><h3>' . $b[1] . '</h3><ul>' . implode('', array_map(fn($x) => "<li>$x</li>", $b[2])) . '</ul></div>';
  $o .= '</div></div></section>';
  $o .= role_switcher();
  $o .= '<section class="sec soft art"><div class="wrap split" style="align-items:start"><div><span class="eyebrow">Implementation</span><h2>Live in weeks, with your data and your formats</h2><p class="lead">Configuration, data migration and role-wise training are included. A named implementation contact guides your team from kick-off to the first fee and exam cycle.</p><p><a class="link" href="' . u('implementation.html') . '">See the implementation plan ' . i('arrow-right') . '</a></p></div>' . timeline(onboarding_steps()) . '</div></section>';
  $o .= testimonial_strip();
  $o .= security_band();
  $o .= '<section class="sec soft"><div class="wrap narrow"><div class="head"><span class="eyebrow">FAQs</span><h2>' . $p['crumb'] . ' — questions answered</h2></div>' . faq($p['faq']) . '</div></section>';
  $o .= latest_posts(3, 'Further reading', false);
  return $o . cta($p['cta']);
}

function posts() {
  // slug => [title, category, date, description, icon, minutes, cover variant]
  return [
    'school-erp-buyers-checklist' => ['School ERP Buyer’s Checklist: 25 Questions to Ask Before You Sign', 'Guides', '2026-12-08', 'A practical, vendor-neutral checklist for principals and trustees evaluating school management software: modules, data, security, support and total cost.', 'list-check', 8, 'a'],
    'online-fee-collection-for-schools' => ['Online Fee Collection for Schools: UPI, Reminders and Reconciliation', 'Fees & Finance', '2026-11-24', 'How to move fee collection online without confusing parents or your accounts team, from fee structures to gateway settlement and Tally.', 'rupee', 7, 'b'],
    'rfid-biometric-attendance-schools' => ['RFID vs Biometric vs App Attendance: Which Is Right for Your School?', 'Attendance', '2026-11-10', 'A clear comparison of the three common ways to automate attendance, with strengths, limits and a recommendation by school size.', 'fingerprint', 6, 'c'],
    'dpdp-act-for-schools' => ['The DPDP Act 2023 and Schools: What Every Principal Should Know', 'Compliance', '2026-10-27', 'Children’s data, parental consent, security safeguards and breach response — what India’s data protection law means for schools and their software.', 'shield', 8, 'd'],
    'naac-accreditation-with-erp' => ['Preparing for NAAC Accreditation with a College ERP', 'College ERP', '2026-10-13', 'Why accreditation is a data problem, and how a college ERP keeps evidence for criteria, metrics and SSR documentation ready all year.', 'award', 7, 'a'],
    'parent-engagement-school-app' => ['Parent Engagement in the Digital Age: Getting the Most from Your School App', 'Parent Engagement', '2026-09-29', 'Launching an app is easy; getting every parent to use it is not. A playbook for adoption, communication etiquette and measuring engagement.', 'smartphone', 5, 'b'],
    'gps-school-bus-tracking' => ['GPS School Bus Tracking: A Practical Guide to Student Transport Safety', 'School ERP', '2026-09-15', 'Routes, stops, live tracking, boarding alerts and driver records — how to run safer school transport with software.', 'bus', 6, 'c'],
    'excel-to-erp-migration' => ['Moving from Excel to ERP: A Step-by-Step Data Migration Plan', 'Guides', '2026-09-01', 'How to clean, map and import years of student, fee and staff data into a new ERP without losing history or stopping operations.', 'database', 7, 'd'],
    'cbse-report-card-automation' => ['Automating Report Cards: From Marks Entry to Printed Result', 'School ERP', '2026-08-18', 'How schools cut report-card season from weeks to days with structured marks entry, automatic grading and one-click printing.', 'file-text', 6, 'a'],
    'nep-2020-digital-school-administration' => ['NEP 2020 and the Digital Campus: Supporting Holistic Progress Cards', 'Compliance', '2026-08-04', 'What the National Education Policy asks of schools in assessment and record-keeping, and where an ERP helps put it into practice.', 'graduation', 7, 'b'],
    'why-schools-need-smart-erp-2025' => ['Why Schools in India Must Adopt Smart ERP Systems', 'School ERP', '2025-02-24', 'How automation, digital attendance and parent communication tools are transforming school management in India.', 'school', 5, 'c'],
    'coaching-institute-erp-automation' => ['Transforming Coaching Institutes with ERP Automation', 'Institute ERP', '2025-02-18', 'Manage batches, automate fee reminders and scale a multi-branch institute with a purpose-built ERP.', 'briefcase', 4, 'b'],
    'cloud-erp-for-colleges' => ['Cloud ERP for Colleges: Admission to Graduation Simplified', 'College ERP', '2025-02-10', 'From online admissions to NAAC documentation, how a cloud ERP manages the full academic lifecycle.', 'cloud', 4, 'd'],
    'how-school-erp-software-transforms-academic-administration' => ['How School ERP Software Transforms Academic Administration', 'School ERP', '2025-01-28', 'A practical look at where school offices lose time — and how an ERP gives it back to teaching.', 'layers', 6, 'a'],
  ];
}

function article($slug, $html, $keys = []) {
  global $EXTRA_META;
  $p = posts()[$slug];
  $EXTRA_META = ([
    'title' => $p[0] . ' | EdusoftERP Blog', 'desc' => $p[3], 'nav' => 'resources', 'og_type' => 'article', 'image' => 'assets/img/photos/' . post_photo($slug) . '.webp',
    'schema' => [['@type' => 'BlogPosting', 'headline' => $p[0], 'description' => $p[3], 'datePublished' => $p[2], 'image' => SITE . 'assets/img/photos/' . post_photo($slug) . '.webp',
      'author' => ['@type' => 'Organization', 'name' => 'EdusoftERP Team'], 'publisher' => ['@id' => SITE . '#org'], 'mainEntityOfPage' => SITE . 'blog_details/' . $slug . '.html']],
  ]);
  // Anchor every h2 and build an in-article contents list
  $toc = [];
  $html = preg_replace_callback('~<h2>(.*?)</h2>~', function ($mm) use (&$toc) {
    $id = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strip_tags($mm[1]))), '-');
    $toc[] = '<li><a href="#' . $id . '">' . strip_tags($mm[1]) . '</a></li>';
    return '<h2 id="' . $id . '">' . $mm[1] . '</h2>';
  }, $html);
  $top = '';
  if ($keys) $top .= '<div class="keytake"><b>' . i('zap') . ' Key takeaways</b><ul>' . implode('', array_map(fn($k) => "<li>$k</li>", $keys)) . '</ul></div>';
  if (count($toc) > 2) $top .= '<nav class="toc-inline" aria-label="In this article"><b>In this article</b><ol>' . implode('', $toc) . '</ol></nav>';
  $o = phero($p[0], '<span class="tag o" style="margin:0 10px 0 0">' . $p[1] . '</span>EdusoftERP Team · ' . date('j M Y', strtotime($p[2])) . ' · ' . $p[5] . ' min read', ['Blog' => 'blogs.html', $p[1] => null]);
  $rel = '';
  $all = posts();
  $same = array_filter($all, fn($q, $s) => $s !== $slug && $q[1] === $p[1], ARRAY_FILTER_USE_BOTH);
  $others = array_filter($all, fn($q, $s) => $s !== $slug && $q[1] !== $p[1], ARRAY_FILTER_USE_BOTH);
  foreach (array_slice($same + $others, 0, 5, true) as $s => $q) $rel .= '<li><a href="' . u("blog_details/$s.html") . '">' . $q[0] . '</a></li>';
  $o .= '<section class="sec"><div class="wrap article-grid"><article class="article">' . photo_cover($slug, $p, true) . $top . $html
    . '<p class="art-note">Written by the EdusoftERP team. This article is general guidance for education administrators; it is not legal or financial advice.</p></article>'
    . '<aside class="aside"><div class="box"><h3>Related articles</h3><ul>' . $rel . '</ul></div>'
    . '<div class="box"><h3>Explore EdusoftERP</h3><ul><li><a href="' . u('features-of-edusofterp.html') . '">All 50+ modules</a></li><li><a href="' . u('help-center.html') . '">Help Center</a></li><li><a href="' . u('edusofterp-pricing.html') . '">Pricing</a></li></ul></div>'
    . '<div class="box" style="background:var(--brand);color:#dfe2fb;border:0"><h3 style="color:#fff">See EdusoftERP in action</h3><p style="font-size:.93rem">Book a free, personalised demo for your institution.</p><a class="btn btn-accent btn-sm" href="' . u('demo-request.html') . '">Book a Demo</a></div></aside></div></section>';
  return $o . cta();
}

/* HTML/CSS product dashboard mock-up (replaces the old dashboard screenshot). */
function dash_mock($static = false) {
  $nav = [['home', 'Dashboard'], ['user-plus', 'Admissions'], ['users', 'Students'], ['clipboard-check', 'Attendance'], ['wallet', 'Fees'], ['award', 'Exams'], ['bus', 'Transport'], ['credit-card', 'Payroll'], ['bar-chart', 'Reports']];
  $side = '';
  foreach ($nav as $k => $n) $side .= '<li' . ($k ? '' : ' class="on"') . '>' . i($n[0]) . '<span>' . $n[1] . '</span></li>';
  $bars = '';
  foreach ([52, 64, 48, 70, 58, 82, 66, 74, 61, 88, 72, 94] as $k => $h) $bars .= '<span style="--h:' . $h . '%"' . ($k == 11 ? ' class="o"' : '') . '></span>';
  return '<div class="hs-window dm-win' . ($static ? ' dm-static' : '') . '" role="img" aria-label="EdusoftERP dashboard showing students, attendance, fee collection and recent admissions">'
    . '<div class="hs-bar"><i></i><i></i><i></i><span>app.edusofterp.com/dashboard</span></div>'
    . '<div class="dm"><aside class="dm-side"><div class="dm-logo"><b>E</b><span>EdusoftERP</span></div><ul>' . $side . '</ul></aside>'
    . '<div class="dm-main">'
    . '<div class="dm-top"><div><small>Good morning, Principal</small><b>Demo Public School</b></div><span class="dm-search">' . i('search') . 'Search students, receipts…</span><span class="dm-bell">' . i('bell') . '</span></div>'
    . '<div class="dm-kpis">'
    . '<div><small>Students</small><b>1,458</b><em class="up">+42 this term</em></div>'
    . '<div><small>Attendance</small><b>96.4%</b><em class="up">+1.2% vs last week</em></div>'
    . '<div><small>Fees collected</small><b>₹12.6L</b><em class="up">82% of target</em></div>'
    . '<div><small>Pending dues</small><b>₹2.1L</b><em class="dn">38 reminders sent</em></div>'
    . '</div>'
    . '<div class="dm-row"><div class="dm-card"><div class="dm-ch"><b>Fee collection</b><small>Apr – Mar</small></div><div class="dm-bars">' . $bars . '</div></div>'
    . '<div class="dm-card"><div class="dm-ch"><b>Recent admissions</b></div><ul class="dm-list">'
    . '<li><span class="av">AS</span><span>Aarav S.<small>Class VIII-B</small></span><em class="ok">Approved</em></li>'
    . '<li><span class="av o">PK</span><span>Priya K.<small>Class V-A</small></span><em class="ok">Approved</em></li>'
    . '<li><span class="av">RM</span><span>Rohan M.<small>Class XI Sci</small></span><em class="wait">Pending</em></li>'
    . '</ul></div></div>'
    . '</div></div></div>';
}
