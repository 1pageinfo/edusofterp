<?php
/* Shared site data, layout and helpers used by build.php. */

require __DIR__ . '/data.php';
require __DIR__ . '/sections.php';

const SITE = 'https://www.edusofterp.com/';
const VER = '20261217q';

$C = [
  'brand'      => 'EdusoftERP',
  'company'    => 'Robonic Infotech',
  'company_url'=> 'https://www.robonicinfotech.com/',
  'since'      => 2010,
  'sales_tel'  => '+919870786783', 'sales_tel_txt' => '+91 98707 86783',
  'reg_tel'    => '+917666250540', 'reg_tel_txt' => '+91 76662 50540',
  'sup_tel'    => '+918655365706', 'sup_tel_txt' => '+91 86553 65706',
  'email'      => 'info@edusofterp.com',
  'sales'      => 'sales@edusofterp.in',
  'upgrade'    => 'upgrade@edusofterp.in',
  'renewal'    => 'renewal@edusofterp.in',
  'cancel'     => 'cancellation@edusofterp.in',
  'corp_addr'  => '102, First Floor, Elecon Arcade, Near Marol Metro Station, Marol, Andheri East, Mumbai – 400059, Maharashtra, India',
  'reg_addr'   => 'Victories House, Mahakali Caves Last Stop, Mahakali, Andheri East, Mumbai – 400093, Maharashtra, India',
  'login'      => 'https://demo.edusofterp.co.in/',
  'play'       => 'https://play.google.com/store/apps/details?id=com.edusoft_overview.edusoft_overview_app',
  'appstore'   => 'https://apps.apple.com/in/app/edusofterp-high-school-ins/id6738605506',
  'wa'         => 'https://wa.me/919870786783',
  'social'     => [
    'facebook'  => 'https://www.facebook.com/EdusoftErp-126371504687841/',
    'instagram' => 'https://www.instagram.com/edusoftrp/',
    'linkedin'  => 'https://www.linkedin.com/in/edusofterp-educational-software-1b006b1a8/',
    'youtube'   => 'https://www.youtube.com/@edusofterp4040',
    'x-social'  => 'https://twitter.com/edusofterp',
  ],
];

$R = ''; // relative root prefix for the page being built ('' or '../')

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function u($p) { global $R; return $R . $p; }
function i($id, $cls = '') { $GLOBALS['ICONS'][$id] = true; return '<svg class="i ' . $cls . '" aria-hidden="true"><use href="#' . $id . '"/></svg>'; }

/* inline <symbol> sprite containing only the icons used on the current page */
function sprite() {
  static $all = null;
  if ($all === null) { preg_match_all('~<symbol id="([^"]+)".*?</symbol>~s', file_get_contents(dirname(__DIR__) . '/assets/icons.svg'), $mm, PREG_SET_ORDER); foreach ($mm as $x) $all[$x[1]] = $x[0]; }
  $o = ''; foreach (array_keys($GLOBALS['ICONS'] ?? []) as $id) $o .= $all[$id] ?? '';
  return '<svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true">' . $o . '</svg>';
}
function img($src, $alt, $w, $h, $extra = '') {
  global $R; $lazy = str_contains($extra, 'eager') ? '' : (str_contains($extra, 'nolazy') ? ' decoding="async"' : ' loading="lazy" decoding="async"');
  $extra = trim(str_replace('nolazy', '', $extra));
  $extra = str_replace('eager', 'fetchpriority="high"', $extra);
  return '<img src="' . $R . $src . '" alt="' . e($alt) . '" width="' . $w . '" height="' . $h . '"' . $lazy . ($extra ? " $extra" : '') . '>';
}

/* inner page hero with breadcrumbs */
function phero($title, $lead, $crumbs = [], $buttons = '') {
  $li = '<li><a href="' . u('index.html') . '">Home</a></li>';
  foreach ($crumbs as $label => $href) $li .= $href ? '<li><a href="' . u($href) . '">' . e($label) . '</a></li>' : '<li aria-current="page">' . e($label) . '</li>';
  return '<section class="phero"><div class="wrap"><nav aria-label="Breadcrumb"><ol class="crumbs">' . $li . '</ol></nav><h1>' . $title . '</h1>'
    . ($lead ? '<p class="lead">' . $lead . '</p>' : '') . ($buttons ? '<div class="btn-row">' . $buttons . '</div>' : '') . '</div></section>';
}

/* closing call-to-action band */
function cta($title = 'See EdusoftERP running on your own data', $text = 'Book a free, no-obligation demo. Our team will walk you through the modules your institution needs and share a tailored quote.') {
  global $C;
  return '<section class="sec-sm"><div class="wrap"><div class="cta"><div><h2>' . $title . '</h2><p>' . $text . '</p></div><div class="btn-row">'
    . '<a class="btn btn-accent" href="' . u('demo-request.html') . '">Book a Free Demo ' . i('arrow-right') . '</a>'
    . '<a class="btn btn-outline-light" href="tel:' . $C['sales_tel'] . '">' . i('phone') . ' ' . $C['sales_tel_txt'] . '</a></div></div></div></section>';
}

/* FAQ block from [question => answer html] */
function faq($items) {
  $o = '<div class="faq">';
  foreach ($items as $q => $a) $o .= '<details><summary>' . e($q) . '</summary><div><p>' . $a . '</p></div></details>';
  return $o . '</div>';
}
function faq_schema($items) {
  $list = [];
  foreach ($items as $q => $a) $list[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($a)]];
  return ['@type' => 'FAQPage', 'mainEntity' => $list];
}

/* legal page wrapper: $sections = [id => [title, html]] */
function legal($sections, $updated = '17 December 2026') {
  $toc = ''; $body = '';
  $n = 0;
  foreach ($sections as $id => [$t, $h]) { $n++; $toc .= '<li><a href="#' . $id . '">' . e($t) . '</a></li>'; $body .= '<h2 id="' . $id . '">' . $n . '. ' . e($t) . '</h2>' . $h; }
  return '<section class="sec"><div class="wrap legal-grid"><aside class="toc"><h2>On this page</h2><ol>' . $toc . '</ol></aside><article class="legal"><p class="updated">'
    . i('calendar') . ' Last updated: ' . $updated . '</p>' . $body . '</article></div></section>';
}

/* enquiry form (submits to WhatsApp via site.js) */
function enquiry_form($title, $id = 'f', $extra = true) {
  $types = ['School', 'Pre-school', 'Junior College', 'Degree / Professional College', 'University', 'Coaching / Training Institute', 'Group of Institutions', 'Other'];
  $opt = ''; foreach ($types as $t) $opt .= '<option>' . $t . '</option>';
  return '<form class="form-grid" data-wa="' . e($title) . '">'
    . '<div><label for="' . $id . 'n">Your name <span class="req">*</span></label><input id="' . $id . 'n" name="name" autocomplete="name" required></div>'
    . '<div><label for="' . $id . 'p">Mobile number <span class="req">*</span></label><input id="' . $id . 'p" name="phone" type="tel" autocomplete="tel" pattern="[0-9+ \-]{8,16}" required></div>'
    . '<div><label for="' . $id . 'e">Email</label><input id="' . $id . 'e" name="email" type="email" autocomplete="email"></div>'
    . '<div><label for="' . $id . 'i">Institution name <span class="req">*</span></label><input id="' . $id . 'i" name="institution" autocomplete="organization" required></div>'
    . ($extra ? '<div><label for="' . $id . 't">Institution type</label><select id="' . $id . 't" name="type">' . $opt . '</select></div>'
      . '<div><label for="' . $id . 's">Number of students</label><select id="' . $id . 's" name="students"><option>Up to 500</option><option>500 – 1,500</option><option>1,500 – 5,000</option><option>5,000+</option></select></div>'
      . '<div class="full"><label for="' . $id . 'c">City / State</label><input id="' . $id . 'c" name="city" autocomplete="address-level2"></div>' : '')
    . '<div class="full"><label for="' . $id . 'm">How can we help?</label><textarea id="' . $id . 'm" name="message" placeholder="Modules you are interested in, current software, timelines…"></textarea></div>'
    . '<div class="full"><label class="consent"><input type="checkbox" required> I agree to be contacted by EdusoftERP about my enquiry and accept the <a href="' . u('policy-privacy.html') . '">Privacy Policy</a>.</label></div>'
    . '<div class="full"><button class="btn btn-accent" type="submit">Send Enquiry ' . i('arrow-right') . '</button>'
    . '<p class="form-note">Submitting opens WhatsApp with your details filled in, so our team can reply right away. Prefer email? Write to <a href="mailto:sales@edusofterp.in">sales@edusofterp.in</a>.</p>'
    . '<p class="form-ok" role="status">Thank you! Please press “Send” in WhatsApp — we usually reply within one working hour.</p></div></form>';
}

/* testimonial card */
function tcard($t) {
  return '<figure class="tcard">' . i('quote', 'q') . '<blockquote>' . $t[3] . '</blockquote><figcaption class="who">' . img('assets/img/people/' . $t[0] . '.webp', $t[1], 52, 52)
    . '<div><b>' . e($t[1]) . '</b><small>' . e($t[2]) . '</small></div></figcaption></figure>';
}

function testimonials() {
  return [
    ['t10', 'Mr. L. B. Pandey', 'President, Sanatan International Academy, Ankleshwar, Gujarat', 'Our school has been using the EdusoftERP School Management System since the school started in 2017. We are satisfied with the prompt service and support we receive from the EdusoftERP team, and we wish Mr. Purna Chandra Muni and his team the very best.'],
    ['t1', 'Mr. Simson Kochan', 'Principal, Holy Angel High School, Mumbai', 'EdusoftERP is built on the latest technology and is very useful for the day-to-day activities and administration of the school. It has reduced our staff’s workload enormously, and the sincere day-to-day service extended to our school is truly appreciated.'],
    ['t2', 'Mr. RajKumar Mishra', 'Chairman, Sri G.P.M. Degree College, Andheri East, Mumbai', 'Our college uses the complete set of EdusoftERP features. The software was developed as per our requirements, and the team is helpful and attends to us whenever we need them. We are satisfied with every module installed so far.'],
    ['t3', 'Dr. Maya Nayak', 'Principal, Orissa Engineering College, Bhubaneswar, Odisha', 'Our college has used EdusoftERP for over two years and we have been very happy with both the software and the support. It was developed around our needs, and we highly recommend it to other colleges.'],
    ['t4', 'Mr. Sujeet Rajan', 'Principal, Bharatmata High School, Malwani, Mumbai', 'We have used the EdusoftERP School Management Application since our school began in 2015. We are satisfied with the prompt service and support from the EdusoftERP team and wish them all the best.'],
    ['t5', 'Ms. Manjusha Sharma', 'Principal, Kedarnath Vidya Prasarini’s English High School, Kurla (East), Mumbai', 'We are glad we chose EdusoftERP for our school administration. The service and support from the team have helped us use the software successfully. Best wishes to the team for a bright future.'],
    ['t6', 'Mrs. Priyambada Patro', 'Principal, Victories Kids Pre-School, Mumbai', 'We use EdusoftERP’s cloud-based pre-school application for admissions with fee collection, reports, bonafide certificates, results and the student mobile app. It has brought down our staff’s workload remarkably.'],
    ['t7', 'Mr. Shiopujan Yadav', 'Chairman, The Public High School, Mumbai', 'EdusoftERP built a complete cloud-based campus management system for us — admission and fees, bonafide and leaving certificates, examinations, payroll, library, transport and hostel, with a student mobile app. I strongly recommend it to other institutions.'],
    ['t8', 'Mr. Sanjay Singh', 'Principal, Adarsh Vidya Mandir High School, Mumbai', 'We use EdusoftERP for admissions with fee collection, document generation including bonafide and leaving certificates, examinations with mark-sheets, and the student mobile app. The day-to-day support we receive is much appreciated.'],
  ];
}

function client_logos($n = 65) {
  $ids = array_merge(range(1, 14), range(16, 65));
  return array_slice($ids, 0, $n);
}

/* ------------------------------------------------------------------ layout */

function nav_items() {
  // Each page appears once. 'sm' => compact single-column dropdown.
  return [
    ['Products', 'products', [
      ['By institution', [
        ['school-erp-of-edusofterp.html', 'school', 'School ERP', 'Pre-primary to Class XII'],
        ['college-erp-of-edusofterp.html', 'building', 'College ERP', 'Junior, degree & professional'],
        ['university-erp-of-edusofterp.html', 'landmark', 'University ERP', 'Multi-faculty & affiliation'],
        ['coaching-institute-erp.html', 'users', 'Coaching Institute ERP', 'Batches, tests & branches'],
        ['international-schools.html', 'globe', 'International Schools', 'IB, Cambridge & global curricula'],
        ['school-groups.html', 'layers', 'School Groups & Trusts', 'Many campuses, one view'],
      ]],
      ['Platform', [
        ['features-of-edusofterp.html', 'list-check', 'All Features', '50+ connected modules'],
        ['mobile-app.html', 'smartphone', 'Mobile Apps', 'Parents, teachers & management'],
        ['integrations.html', 'zap', 'Integrations', 'Payments, SMS, WhatsApp, Tally'],
        ['devices.html', 'fingerprint', 'Devices & Hardware', 'RFID, biometric & GPS'],
        ['security-compliance.html', 'shield', 'Security & Compliance', 'Encryption, backups, DPDP'],
      ]],
      'promo' => ['play', 'See EdusoftERP in action', 'A 30-minute guided tour built around your institution.', 'demo-request.html', 'Book a free demo'],
    ]],
    ['Pricing', 'pricing', 'edusofterp-pricing.html'],
    ['Resources', 'resources', ['sm' => true, ['', [
      ['blogs.html', 'file-text', 'Blog', 'Guides for school leaders'],
      ['help-center.html', 'book', 'Help Center', 'How-to guides'],
      ['faq.html', 'info', 'FAQs', 'Quick answers'],
      ['support.html', 'headset', 'Help & Support', 'Tickets & training'],
      ['assets/edusoftERP-brochure.pdf', 'download', 'Product Brochure', 'PDF overview'],
    ]]]],
    ['Company', 'company', ['sm' => true, ['', [
      ['about-edusofterp.html', 'building', 'About Us', 'Since 2010, Mumbai'],
      ['why-edusofterp.html', 'award', 'Why EdusoftERP', 'How we compare'],
      ['implementation.html', 'refresh', 'Implementation', 'Live in weeks'],
      ['clients-of-edusofterp.html', 'star', 'Clients & Stories', '200+ institutions'],
      ['become-a-partner.html', 'handshake', 'Partner Programme', 'Refer, resell, implement'],
      ['contact-us.html', 'phone', 'Contact Us', 'Sales & support desks'],
    ]]]],
  ];
}

function header_html($active) {
  global $C;
  $o = '<a class="skip" href="#main">Skip to content</a>';
  $o .= '<header class="hdr" id="hdr"><div class="wrap hdr-in"><a class="logo" href="' . u('index.html') . '" aria-label="EdusoftERP home">' . img('assets/img/logo.webp', 'EdusoftERP — A Next Level Technocognos', 400, 117, 'eager') . '</a>';
  $o .= '<nav class="nav" id="nav" aria-label="Main"><ul class="nav-list">';
  foreach (nav_items() as $it) {
    [$label, $key, $sub] = $it;
    $on = $active === $key || ($key === 'products' && $active === 'solutions') || ($key === 'company' && in_array($active, ['about', 'clients', 'contact']));
    if (is_string($sub)) { $o .= '<li class="nav-li' . ($on ? ' on' : '') . '"><a class="nav-a" href="' . u($sub) . '"' . ($on ? ' aria-current="page"' : '') . '>' . $label . '</a></li>'; continue; }
    $o .= '<li class="nav-li dd' . (isset($sub['sm']) ? ' dd-sm' : '') . ($on ? ' on' : '') . '"><button class="nav-a dd-btn" aria-expanded="false">' . $label . i('chevron-down') . '</button><div class="mega"><div class="' . (isset($sub['sm']) ? '' : 'wrap ') . 'mega-in">';
    foreach ($sub as $k => $col) {
      if ($k === 'promo' || $k === 'sm') continue;
      $o .= '<div class="mega-col">' . ($col[0] ? '<p class="mega-h">' . $col[0] . '</p>' : '') . '<ul>';
      foreach ($col[1] as $s) $o .= '<li><a href="' . u($s[0]) . '"><span class="ico">' . i($s[1]) . '</span><span><b>' . $s[2] . '</b><small>' . $s[3] . '</small></span></a></li>';
      $o .= '</ul></div>';
    }
    if (isset($sub['promo'])) { $p = $sub['promo']; $o .= '<a class="mega-promo" href="' . u($p[3]) . '"><span class="ico">' . i($p[0]) . '</span><b>' . $p[1] . '</b><span>' . $p[2] . '</span><em>' . $p[4] . ' ' . i('arrow-right') . '</em></a>'; }
    $o .= '</div></div></li>';
  }
  $o .= '</ul><div class="m-cta"><a class="btn btn-ghost" href="' . $C['login'] . '" rel="noopener">Login</a><a class="btn btn-accent" href="' . u('demo-request.html') . '">Book a Demo</a><a class="m-call" href="tel:' . $C['sales_tel'] . '">' . i('phone') . ' ' . $C['sales_tel_txt'] . '</a></div></nav>';
  $o .= '<div class="hdr-tools"><button class="srch-btn" data-search aria-label="Search the website">' . i('search') . '<span>Search EdusoftERP</span><kbd>Ctrl K</kbd></button>'
     . '<a class="hdr-login" href="' . $C['login'] . '" rel="noopener">' . i('lock') . '<span>Login</span></a>'
     . '<a class="btn btn-accent btn-sm hdr-demo" href="' . u('demo-request.html') . '">Book a Demo</a>'
     . '<button class="burger" aria-label="Open menu" aria-expanded="false" aria-controls="nav">' . i('menu') . i('x', 'hide') . '</button></div>';
  return $o . '</div></header>';
}

function footer_html() {
  global $C, $R;
  foreach (['file-text', 'school', 'layers', 'book', 'shield', 'building', 'rupee', 'info'] as $x) $GLOBALS['ICONS'][$x] = true; // icons used by search results
  $soc = ''; foreach ($C['social'] as $k => $v) $soc .= '<a href="' . $v . '" target="_blank" rel="noopener" aria-label="EdusoftERP on ' . ($k === 'x-social' ? 'X (Twitter)' : ucfirst($k)) . '">' . i($k) . '</a>';
  $col = function ($t, $links) { $o = '<div class="fcol"><h3>' . $t . '</h3><ul>'; foreach ($links as $l => $h) $o .= '<li><a href="' . (str_starts_with($h, 'http') ? $h : u($h)) . '">' . $l . '</a></li>'; return $o . '</ul></div>'; };
  $o = '<footer class="ftr"><div class="ftr-photo" aria-hidden="true">' . img('assets/img/photos/footer-campus.webp', '', 1920, 1280) . '</div><div class="ftr-art" aria-hidden="true"></div><div class="wrap">';
  $o .= '<div class="ftr-cta"><div><p class="ftr-tag">EdusoftERP · A Next Level Technocognos</p><h2>Run a smarter campus, starting this term.</h2></div><div class="btn-row"><a class="btn btn-accent" href="' . u('demo-request.html') . '">Book a Free Demo ' . i('arrow-right') . '</a><a class="btn btn-outline-light" href="' . u('edusofterp-pricing.html') . '">See Pricing</a></div></div>';
  $o .= '<div class="ftr-top"><div class="fbrand"><a class="flogo" href="' . u('index.html') . '">' . img('assets/img/logo.webp', 'EdusoftERP', 400, 117) . '</a>'
     . '<p>Campus management software for schools, colleges, universities and institutes — admissions to alumni, on the web and on mobile.</p>'
     . '<ul class="contact"><li>' . i('phone') . '<a href="tel:' . $C['sales_tel'] . '">' . $C['sales_tel_txt'] . '</a></li><li>' . i('mail') . '<a href="mailto:' . $C['email'] . '">' . $C['email'] . '</a></li><li>' . i('map-pin') . '<span>Marol, Andheri East, Mumbai 400059, India</span></li></ul>'
     . '<div class="social">' . $soc . '</div></div>';
  $o .= $col('Products', ['All Features' => 'features-of-edusofterp.html', 'Mobile Apps' => 'mobile-app.html', 'Integrations' => 'integrations.html', 'Devices & Hardware' => 'devices.html', 'Security' => 'security-compliance.html', 'Pricing' => 'edusofterp-pricing.html']);
  $o .= $col('Solutions', ['School ERP' => 'school-erp-of-edusofterp.html', 'College ERP' => 'college-erp-of-edusofterp.html', 'University ERP' => 'university-erp-of-edusofterp.html', 'Coaching Institutes' => 'coaching-institute-erp.html', 'International Schools' => 'international-schools.html', 'School Groups & Trusts' => 'school-groups.html']);
  $o .= $col('Resources', ['Blog' => 'blogs.html', 'Help Center' => 'help-center.html', 'FAQs' => 'faq.html', 'Customer Stories' => 'testimonials.html', 'Help & Support' => 'support.html', 'Brochure (PDF)' => 'assets/edusoftERP-brochure.pdf']);
  $o .= $col('Company', ['About Us' => 'about-edusofterp.html', 'Why EdusoftERP' => 'why-edusofterp.html', 'Implementation' => 'implementation.html', 'Our Clients' => 'clients-of-edusofterp.html', 'Our Presence' => 'our-presence.html', 'Partner Programme' => 'become-a-partner.html', 'Contact Us' => 'contact-us.html']);
  $o .= '<div class="fcol"><h3>Get the app</h3><div class="stores"><a class="store" href="' . $C['play'] . '" target="_blank" rel="noopener">' . i('google-play') . '<span>GET IT ON<b>Google Play</b></span></a><a class="store" href="' . $C['appstore'] . '" target="_blank" rel="noopener">' . i('apple') . '<span>Download on the<b>App Store</b></span></a></div>'
     . '<a class="flogin" href="' . $C['login'] . '" rel="noopener">' . i('lock') . ' Customer login</a></div>';
  $o .= '</div><div class="ftr-trust">' . trust_strip('', 5) . '<p>ISO certified · Data hosted securely with daily backups · <a href="' . u('security-compliance.html') . '" style="color:#ffb27a">Security &amp; compliance</a></p></div><div class="ftr-bot"><span class="locale">' . i('globe') . ' English (India)</span><nav class="ftr-legal" aria-label="Legal">';
  foreach (['Privacy' => 'policy-privacy.html', 'Terms of Use' => 'terms-of-use.html', 'Refunds' => 'refund-cancellation-policy.html', 'Service Delivery' => 'shipping-delivery-policy.html', 'Cookies' => 'cookie-policy.html', 'Security' => 'security-compliance.html', 'Grievance' => 'grievance-redressal.html', 'Disclaimer' => 'disclaimer.html', 'Accessibility' => 'accessibility-statement.html', 'Sitemap' => 'sitemap.html'] as $l => $h) $o .= '<a href="' . u($h) . '">' . $l . '</a>';
  $o .= '</nav><span>© ' . $C['since'] . '–' . date('Y') . ' EdusoftERP, a product of <a href="' . $C['company_url'] . '" target="_blank" rel="noopener">' . $C['company'] . '</a></span></div></div></footer>';
  $o .= '<a class="wa" href="' . $C['wa'] . '?text=' . rawurlencode('Hi EdusoftERP, I would like to know more about your ERP.') . '" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">' . i('whatsapp') . '</a>';
  $o .= '<div class="cookie" id="cookie" role="dialog" aria-label="Cookie notice"><p>We use essential cookies to run this site and, with your consent, analytics cookies to improve it. See our <a href="' . u('cookie-policy.html') . '">Cookie Policy</a>.</p><div class="btn-row"><button class="btn btn-brand btn-sm" data-cookie="all">Accept all</button><button class="btn btn-ghost btn-sm" data-cookie="essential">Essential only</button></div></div>';
  // site search dialog (index built by build.php into assets/search.json)
  $quick = ''; foreach (['School ERP' => 'school-erp-of-edusofterp.html', 'Fee management' => 'features-of-edusofterp.html#finance', 'Mobile app' => 'mobile-app.html', 'Pricing' => 'edusofterp-pricing.html', 'Help Center' => 'help-center.html', 'Book a demo' => 'demo-request.html'] as $l => $h) $quick .= '<a href="' . u($h) . '">' . $l . '</a>';
  $o .= '<div class="srch" id="srch" role="dialog" aria-modal="true" aria-label="Search EdusoftERP" hidden data-index="' . $R . 'assets/search.json" data-root="' . $R . '"><div class="srch-box"><div class="srch-in">' . i('search') . '<input type="search" id="srch-q" placeholder="Search modules, solutions, guides, articles…" autocomplete="off" aria-label="Search"><button class="srch-x" data-close aria-label="Close search">Esc</button></div>'
     . '<div class="srch-body"><div class="srch-quick"><p>Popular</p><div>' . $quick . '</div></div><ul class="srch-res" id="srch-res" role="listbox"></ul></div></div></div>';
  return $o;
}

function layout($m, $body) {
  global $C, $R;
  $hdr = header_html($m['nav'] ?? ''); $ftr = footer_html(); preg_match_all('~<use href="#([\w-]+)"~', $body, $um); foreach ($um[1] as $x) $GLOBALS['ICONS'][$x] = true; $spr = sprite();
  $url = SITE . ($m['path'] === 'index.html' ? '' : $m['path']);
  $title = $m['title'];
  $ogimg = SITE . ($m['image'] ?? 'assets/images/logo/EdusoftERP_Logo.png');
  $graph = [[
    '@type' => 'Organization', '@id' => SITE . '#org', 'name' => 'EdusoftERP', 'url' => SITE,
    'logo' => SITE . 'assets/images/logo/EdusoftERP_Logo.png', 'email' => $C['email'], 'telephone' => $C['sales_tel'], 'foundingDate' => (string)$C['since'],
    'parentOrganization' => ['@type' => 'Organization', 'name' => $C['company'], 'url' => $C['company_url']],
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => '102, First Floor, Elecon Arcade, Near Marol Metro Station, Marol, Andheri East', 'addressLocality' => 'Mumbai', 'postalCode' => '400059', 'addressRegion' => 'Maharashtra', 'addressCountry' => 'IN'],
    'sameAs' => array_values($C['social']),
  ], ['@type' => 'WebPage', 'name' => $title, 'url' => $url, 'description' => $m['desc'], 'isPartOf' => ['@type' => 'WebSite', 'name' => 'EdusoftERP', 'url' => SITE]]];
  foreach ($m['schema'] ?? [] as $s) $graph[] = $s;
  $ld = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  $pre = isset($m['preload']) ? '<link rel="preload" as="image" href="' . $R . $m['preload'] . '" fetchpriority="high">' : '';
  $robots = $m['robots'] ?? 'index,follow,max-image-preview:large';
  return '<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . e($title) . '</title>
<meta name="description" content="' . e($m['desc']) . '">
<meta name="robots" content="' . $robots . '">
<link rel="canonical" href="' . $url . '">
<meta name="theme-color" content="#3b44c4">
<meta property="og:type" content="' . ($m['og_type'] ?? 'website') . '">
<meta property="og:site_name" content="EdusoftERP">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="' . e($title) . '">
<meta property="og:description" content="' . e($m['desc']) . '">
<meta property="og:url" content="' . $url . '">
<meta property="og:image" content="' . $ogimg . '">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@edusofterp">
<link rel="icon" href="' . $R . 'assets/images/logo/favicon.png" type="image/png">
<link rel="apple-touch-icon" href="' . $R . 'assets/images/logo/favicon.png">
' . $pre . '<link rel="stylesheet" href="' . $R . 'assets/css/style.css?v=' . VER . '">
<script src="' . $R . 'assets/js/site.js?v=' . VER . '" defer></script>
<script type="application/ld+json">' . $ld . '</script>
</head>
<body>
' . $spr . $hdr . '
<main id="main">
' . $body . '
</main>
' . $ftr . '
</body>
</html>
';
}
