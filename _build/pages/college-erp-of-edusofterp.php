<?php
$faq = [
  'Does EdusoftERP support semester and credit-based systems (CBCS)?' => 'Yes. Courses, semesters, subjects, electives, credits and grade points are all configurable, including CBCS and choice-based electives.',
  'Can it help with NAAC and NIRF documentation?' => 'EdusoftERP keeps the student, faculty, examination and placement data accreditation needs and produces reports you can use for NAAC, NIRF and AISHE submissions.',
  'Can students apply for admission online?' => 'Yes. Students fill in applications, upload documents and pay the application fee online; you generate merit lists and confirm admissions in the system.',
  'Does it support university affiliation exams?' => 'Yes. You can record internal assessments and university exam results separately and generate consolidated mark-sheets and transcripts.',
  'Can faculty use it on mobile?' => 'Faculty mark attendance, enter internal marks and message students from the EdusoftERP mobile app.',
];
$m = array_merge($m, [
  'title' => 'College ERP Software | College Management System – EdusoftERP',
  'desc' => 'EdusoftERP College ERP manages online admissions, CBCS academics, attendance, internal and university exams, fees, faculty, placements and NAAC reports for junior, degree and professional colleges.',
  'nav' => 'products',
  'schema' => [faq_schema($faq)],
]);
echo product_page([
  'crumb' => 'College ERP',
  'photo' => ['college-hands', 'College students raising hands in a lecture hall', 'Campus life, connected', 'Lectures, labs and exams on one academic record', 'Period-wise attendance, internal assessments and university exam forms all build one record per student — ready for results, transcripts and accreditation.', ['Lecture-wise attendance with shortage alerts', 'Internal marks and credits calculated automatically', 'Evidence for NAAC, NIRF and AISHE all year'], ['award', 'Results published', 'Semester 4 · student app']],
  'h1' => 'College ERP for seamless academic and <span class="hl-o">administrative</span> management',
  'lead' => 'From online admission to graduation — manage courses, semesters, attendance, exams, fees, faculty and placements on one secure platform.',
  'for_title' => 'Built for every type of college',
  'for' => ['Junior Colleges', 'Degree Colleges', 'Engineering Colleges', 'Medical & Nursing Colleges', 'Law Colleges', 'Pharmacy Colleges', 'Architecture Colleges', 'Management & Technical Institutes'],
  'mod_title' => 'Built around the <span class="hl">college lifecycle</span>',
  'mod_lead' => 'Courses, semesters and electives are configured to your structure, not forced into a school template.',
  'modules' => [
    ['user-plus', 'Online Admission', 'Applications, document verification, merit lists, seat allotment and admission fee collection.'],
    ['layers', 'Course & Semester', 'Programmes, semesters, subjects, electives, credits and CBCS.'],
    ['clipboard-check', 'Attendance', 'Lecture-wise attendance with shortage alerts for students and parents.'],
    ['award', 'Examinations', 'Internal assessment, university exams, hall tickets, results and transcripts.'],
    ['wallet', 'Fees & Scholarships', 'Course-wise fee structures, scholarships, instalments and online payment.'],
    ['briefcase', 'Faculty & Payroll', 'Faculty records, workload, leave and payroll.'],
    ['trending-up', 'Training & Placement', 'Company drives, student eligibility and placement records.'],
    ['bar-chart', 'NAAC & MIS Reports', 'Accreditation-ready data and management dashboards.'],
    ['graduation', 'Alumni', 'Keep in touch with alumni and track their progress.'],
  ],
  'why_eyebrow' => 'Why colleges choose us',
  'why_title' => 'One system from <span class="hl">admission to alumni</span>',
  'why_lead' => 'Replace disconnected spreadsheets and legacy software with a single, accurate source of truth.',
  'why' => ['Faster admissions with online applications and merit lists', 'Accurate attendance and exam records for every semester', 'Accreditation data ready when NAAC or NIRF ask for it', 'Fee dues and scholarships tracked automatically', 'Students and parents informed through the app'],
  'visual' => '<div class="ill-box">' . prod_art('college', 'EdusoftERP College ERP illustration') . '</div>',
  'stats' => [['20+', 'College modules'], ['100%', 'Connected workflows'], ['24×7', 'Access for faculty & students'], ['200+', 'Institutions served']],
  'ben_title' => 'Benefits for your whole college',
  'benefits' => [
    ['bar-chart', 'For principals & trustees', ['Admission & fee dashboards', 'Accreditation-ready reports', 'Department-wise analytics']],
    ['users', 'For students & parents', ['Attendance & results online', 'Pay fees from the app', 'Notices & timetables']],
    ['graduation', 'For faculty', ['Lecture attendance on mobile', 'Internal marks entry', 'Class communication']],
  ],
  'faq' => $faq,
  'cta' => 'Ready to modernise your college?',
]);
