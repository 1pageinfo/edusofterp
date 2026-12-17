<?php
$faq = [
  'Does EdusoftERP support CBSE, ICSE and State Board report cards?' => 'Yes. Report cards, mark-sheets and grading rules are configured to your board’s format, including CBSE, ICSE, IB and all State Boards, and to your school’s own layout.',
  'Can parents pay school fees online?' => 'Yes. Parents pay through the mobile app or a payment link using UPI, debit/credit cards or net banking. Receipts are generated automatically and the fee ledger is updated instantly.',
  'Will our teachers find it easy to use?' => 'EdusoftERP is designed for non-technical staff. Teachers mark attendance and enter marks from their phones, and we train every department before go-live.',
  'Do you provide UDISE+ and other government reports?' => 'EdusoftERP keeps the student and staff data that government returns need, and exports it in formats you can use for UDISE+ and board registrations.',
  'Can we manage more than one school?' => 'Yes. Trusts and groups manage several schools from one login, with consolidated reports and separate data for each branch.',
];
$m = array_merge($m, [
  'title' => 'School ERP Software | School Management System – EdusoftERP',
  'desc' => 'EdusoftERP School ERP automates admissions, fee collection, attendance, timetable, exams, report cards, transport and parent communication for CBSE, ICSE, IB and State Board schools.',
  'nav' => 'products',
  'schema' => [faq_schema($faq)],
]);
echo product_page([
  'crumb' => 'School ERP',
  'photo' => ['classroom-desks', 'Students at their desks in a bright school classroom', 'A school day, simplified', 'From the morning bell to the parent’s evening update', 'Attendance is marked in seconds, homework reaches parents instantly, and the office closes the day with fees reconciled — without a single register.', ['Teachers mark attendance from their phone', 'Parents are alerted to absences within minutes', 'Fee counter and online payments land on one ledger'], ['bell', 'Absence alert sent', '08:12 AM · Class VIII-B']],
  'h1' => 'School ERP software that runs your whole school from <span class="hl-o">one screen</span>',
  'lead' => 'Admissions, fees, attendance, timetable, exams, transport and parent communication — automated and connected, so your staff spend less time on registers and more time with students.',
  'for_title' => 'Built for every type of school',
  'for' => ['Pre-Schools', 'Primary Schools', 'Secondary & High Schools', 'CBSE Schools', 'ICSE Schools', 'IB & International Schools', 'State Board Schools', 'Public & Private Schools'],
  'mod_title' => 'Everything a school office needs, <span class="hl">connected</span>',
  'mod_lead' => 'Every module shares the same student record, so information is entered once and used everywhere.',
  'modules' => [
    ['user-plus', 'Enquiry & Admission', 'Track enquiries, accept online applications, verify documents and confirm admissions with fee payment.'],
    ['wallet', 'Fee Management', 'Fee heads, concessions, instalments, late fees, online payment, receipts and automatic reminders.'],
    ['clipboard-check', 'Attendance', 'Mark attendance in the app or through biometric/RFID devices; absent students’ parents are alerted instantly.'],
    ['award', 'Exams & Report Cards', 'Marks entry, grading and board-format report cards generated in minutes.'],
    ['clock', 'Timetable', 'Clash-free class and teacher timetables with substitution management.'],
    ['bus', 'Transport', 'Routes, stops, vehicles, transport fees and live GPS bus tracking for parents.'],
    ['file-text', 'Certificates', 'Bonafide, leaving and character certificates printed in one click.'],
    ['book', 'Library', 'Books, issue and return, barcodes and fines.'],
    ['credit-card', 'HR & Payroll', 'Staff records, attendance, leave and statutory-compliant payroll.'],
  ],
  'why_eyebrow' => 'Why schools choose us',
  'why_title' => 'Spend less time on paperwork and more on <span class="hl">teaching</span>',
  'why_lead' => 'From the front office to the principal’s desk, EdusoftERP removes repetitive manual work.',
  'why' => ['Collect fees faster with online payments and automatic reminders', 'Report cards in minutes instead of days', 'Parents informed in real time through the mobile app, SMS and WhatsApp', 'Live dashboards for the principal and management', 'Secure cloud access — nothing to install, nothing to back up'],
  'visual' => dash_mock(true),
  'stats' => [['20+', 'School modules'], ['100%', 'Connected workflows'], ['24×7', 'Access for staff & parents'], ['200+', 'Institutions served']],
  'ben_title' => 'Benefits for everyone in your school',
  'benefits' => [
    ['bar-chart', 'For management', ['Fee collection & dues at a glance', 'Branch-wise reports', 'Staff performance & attendance']],
    ['users', 'For parents', ['Attendance & homework alerts', 'Pay fees online', 'Results, notices & bus location']],
    ['graduation', 'For teachers', ['Attendance in seconds', 'Easy marks entry', 'Lesson plans & homework']],
  ],
  'faq' => $faq,
  'cta' => 'Ready to make your school paperless?',
]);
