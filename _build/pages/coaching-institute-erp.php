<?php
$faq = [
  'Can EdusoftERP manage several coaching branches?' => 'Yes. Each branch has its own batches, staff and collections, and the head office sees consolidated reports for all branches.',
  'Does it support fee instalments?' => 'Yes. You define instalment plans per course, and students and parents receive automatic reminders before each due date.',
  'Can we run online tests?' => 'Yes. Create timed tests with MCQ and subjective questions; MCQs are evaluated automatically and results are shared with students and parents.',
  'Can we track leads from ads and walk-ins?' => 'Yes. The enquiry module captures leads from walk-ins, calls and your website, and tracks follow-ups until the student enrols.',
];
$m = array_merge($m, [
  'title' => 'Coaching Institute ERP & Management Software – EdusoftERP',
  'desc' => 'EdusoftERP for coaching and training institutes: lead management, batches, attendance, online tests, fee instalments and reminders, and multi-branch control with a student and parent app.',
  'nav' => 'products',
  'schema' => [faq_schema($faq)],
]);
echo product_page([
  'crumb' => 'Coaching Institute ERP',
  'photo' => ['lecture', 'Teacher taking a coaching class', 'Built for results', 'Every batch, test and payment in one place', 'Track enquiries to enrolment, schedule batches across branches, run test series with rank analysis and follow up on instalments automatically.', ['Enquiry and counselling follow-ups', 'Online tests with instant rank lists', 'Branch-wise collections and staff reports'], ['trending-up', 'Rank list ready', 'Weekly test · Batch A']],
  'h1' => 'Coaching institute software to <span class="hl-o">grow faster</span> with less admin',
  'lead' => 'Manage enquiries, batches, attendance, tests and fee instalments across all your branches — and keep students and parents informed automatically.',
  'for_title' => 'Ideal for',
  'for' => ['Competitive Exam Coaching (JEE, NEET, UPSC)', 'Tuition Classes', 'Skill & Vocational Training', 'Language Institutes', 'Computer Training Centres', 'Multi-branch Coaching Chains'],
  'mod_title' => 'Tools built for the <span class="hl">coaching business</span>',
  'mod_lead' => 'Fill batches, collect fees on time and show parents real progress.',
  'modules' => [
    ['message', 'Lead & Enquiry Management', 'Capture enquiries from every source and follow them up to enrolment.'],
    ['users', 'Batch Management', 'Create batches, assign faculty and schedule classes without clashes.'],
    ['clipboard-check', 'Attendance', 'App, biometric or RFID attendance with absence alerts to parents.'],
    ['monitor', 'Online Tests', 'Timed test series with automatic evaluation and rank lists.'],
    ['wallet', 'Fee Instalments', 'Instalment plans, online payment and automatic reminders.'],
    ['trending-up', 'Performance Tracking', 'Test scores and progress reports for every student.'],
    ['building', 'Multi-branch Control', 'Branch-wise collections and reports with central oversight.'],
    ['smartphone', 'Student & Parent App', 'Schedules, results, notes and fee payments on mobile.'],
    ['credit-card', 'Faculty Payroll', 'Fixed, hourly or lecture-based faculty payments.'],
  ],
  'why_eyebrow' => 'Why institutes choose us',
  'why_title' => 'Spend your time on <span class="hl">results</span>, not registers',
  'why_lead' => 'Automation handles the routine work so your team can focus on teaching and admissions.',
  'why' => ['Fewer missed fee instalments thanks to automatic reminders', 'Better conversion of enquiries into admissions', 'Parents see test performance and attendance in real time', 'One dashboard for every branch', 'Scales easily as you add courses and centres'],
  'visual' => portal_mock(),
  'stats' => [['15+', 'Institute modules'], ['100%', 'Branch visibility'], ['24×7', 'Student access'], ['200+', 'Institutions served']],
  'ben_title' => 'Benefits for your institute',
  'benefits' => [
    ['bar-chart', 'For owners', ['Branch-wise revenue', 'Admission funnel reports', 'Faculty productivity']],
    ['users', 'For students & parents', ['Test results & ranks', 'Class schedules', 'Pay instalments online']],
    ['graduation', 'For faculty', ['Batch attendance', 'Test creation', 'Student progress']],
  ],
  'faq' => $faq,
  'cta' => 'Ready to scale your coaching institute?',
]);
