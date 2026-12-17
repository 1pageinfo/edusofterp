<?php
$faq = [
  'Can EdusoftERP manage multiple faculties and campuses?' => 'Yes. Faculties, departments, campuses and affiliated colleges are managed in one system, with central control and campus-level access.',
  'Does it handle affiliated college management?' => 'Yes. Universities can manage affiliated colleges, their student registrations, exam forms and results from one platform.',
  'How secure is student and examination data?' => 'Data is encrypted in transit, access is restricted by role, every change is logged, and backups are taken daily. Read more on our <a href="' . u('security-compliance.html') . '">Data Security</a> page.',
  'Can it integrate with our existing systems?' => 'EdusoftERP integrates with payment gateways, SMS and email gateways, biometric devices and Tally, and provides APIs for other systems.',
  'How long does a university implementation take?' => 'It depends on the number of campuses and modules. We plan the rollout in phases with your team and share a timeline after the requirement study.',
];
$m = array_merge($m, [
  'title' => 'University ERP Software | Campus Management System – EdusoftERP',
  'desc' => 'EdusoftERP University ERP manages multi-faculty, multi-campus admissions, academics, examinations, affiliated colleges, fees, hostel, HR and analytics on one secure platform.',
  'nav' => 'products',
  'schema' => [faq_schema($faq)],
]);
echo product_page([
  'crumb' => 'University ERP',
  'photo' => ['campus-flag', 'University administrative building with flag', 'Scale with control', 'One platform across faculties, campuses and affiliated colleges', 'Central leadership sees every department in real time, while faculties keep the autonomy they need for admissions, examinations and research.', ['Faculty- and campus-level permissions', 'Large-scale examinations and evaluation', 'Consolidated finance and HR reporting'], ['building', 'Every campus', 'on one dashboard']],
  'h1' => 'University ERP built for <span class="hl-o">scale and complexity</span>',
  'lead' => 'Run admissions, academics, examinations, affiliated colleges, finance, hostels and HR across every faculty and campus — from one secure, integrated platform.',
  'for_title' => 'Designed for higher-education institutions',
  'for' => ['State Universities', 'Private Universities', 'Deemed Universities', 'Autonomous Institutions', 'Multi-campus Groups', 'Affiliating Universities'],
  'mod_title' => 'Core university modules, <span class="hl">fully integrated</span>',
  'mod_lead' => 'Central control with faculty- and campus-level access.',
  'modules' => [
    ['user-plus', 'Admissions & Entrance', 'Online applications, entrance tests, counselling, seat matrix and admission.'],
    ['layers', 'Academics', 'Programmes, curriculum, CBCS, credits, electives and academic calendar.'],
    ['award', 'Examination & Results', 'Exam forms, hall tickets, evaluation, results, mark-sheets and transcripts.'],
    ['landmark', 'Affiliated Colleges', 'College registrations, student enrolment and exam forms from affiliates.'],
    ['wallet', 'Finance & Accounts', 'Fees, scholarships, budgets, accounts and Tally integration.'],
    ['building', 'Hostel & Transport', 'Room allocation, mess, hostel fees, routes and vehicles.'],
    ['briefcase', 'HR & Payroll', 'Faculty and staff records, recruitment, leave and payroll.'],
    ['book', 'Library', 'Central and departmental libraries with circulation.'],
    ['bar-chart', 'Analytics & Compliance', 'Dashboards and reports for NAAC, NIRF, AISHE and management.'],
  ],
  'why_eyebrow' => 'Why universities choose us',
  'why_title' => 'Every faculty and campus on <span class="hl">one source of truth</span>',
  'why_lead' => 'Remove the delays and errors that come from separate systems in each department.',
  'why' => ['Role-based access for registrar, controller of exams, deans and departments', 'Faster, error-free examination and result processing', 'Consolidated finance across campuses', 'Compliance data ready for regulators and accreditation', 'Mobile access for students, faculty and administrators'],
  'visual' => '<div class="ill-box">' . prod_art('university', 'EdusoftERP University ERP illustration') . '</div>',
  'stats' => [['25+', 'University modules'], ['100%', 'Integrated workflows'], ['24×7', 'Secure access'], ['15+', 'Years of experience']],
  'ben_title' => 'Benefits across the university',
  'benefits' => [
    ['bar-chart', 'For leadership', ['University-wide dashboards', 'Finance across campuses', 'Compliance reporting']],
    ['users', 'For students', ['Online admission & exam forms', 'Results & transcripts', 'Fee payment & notices']],
    ['graduation', 'For faculty & departments', ['Attendance & internal marks', 'Workload & timetables', 'Department reports']],
  ],
  'faq' => $faq,
  'cta' => 'Plan your university’s digital campus with us',
]);
