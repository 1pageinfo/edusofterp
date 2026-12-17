<?php
$m = array_merge($m, ['title' => 'Sitemap | EdusoftERP', 'desc' => 'All pages on the EdusoftERP website: products, solutions, Help Center guides, blog articles, company and legal pages.']);
echo phero('Sitemap', 'Every page on our website, in one place.', ['Sitemap' => null]);
$cols = [
  'products' => ['Products', ['All Features' => 'features-of-edusofterp.html', 'Mobile App' => 'mobile-app.html', 'Integrations' => 'integrations.html', 'Devices' => 'devices.html', 'Pricing' => 'edusofterp-pricing.html']],
  'solutions' => ['Solutions', ['School ERP' => 'school-erp-of-edusofterp.html', 'College ERP' => 'college-erp-of-edusofterp.html', 'University ERP' => 'university-erp-of-edusofterp.html', 'Coaching Institute ERP' => 'coaching-institute-erp.html', 'International Schools' => 'international-schools.html', 'School Groups & Trusts' => 'school-groups.html', 'Why EdusoftERP' => 'why-edusofterp.html', 'Implementation' => 'implementation.html']],
  'company' => ['Company', ['Home' => 'index.html', 'About Us' => 'about-edusofterp.html', 'Our Clients' => 'clients-of-edusofterp.html', 'Testimonials' => 'testimonials.html', 'Our Presence' => 'our-presence.html', 'Become a Partner' => 'become-a-partner.html', 'Contact Us' => 'contact-us.html', 'Book a Demo' => 'demo-request.html', 'Help & Support' => 'support.html', 'FAQs' => 'faq.html']],
  'help' => ['Help Center', array_merge(['Help Center home' => 'help-center.html'], array_combine(array_column(docs(), 0), array_map(fn($s) => "docs/$s.html", array_keys(docs()))))],
  'blog' => ['Blog', array_merge(['All articles' => 'blogs.html'], array_combine(array_column(posts(), 0), array_map(fn($s) => "blog_details/$s.html", array_keys(posts()))))],
  'legal' => ['Legal & Compliance', ['Privacy Policy' => 'policy-privacy.html', 'Terms of Use' => 'terms-of-use.html', 'Refund & Cancellation Policy' => 'refund-cancellation-policy.html', 'Service Delivery & Shipping Policy' => 'shipping-delivery-policy.html', 'Cookie Policy' => 'cookie-policy.html', 'Data Security & Compliance' => 'security-compliance.html', 'Grievance Redressal' => 'grievance-redressal.html', 'Disclaimer' => 'disclaimer.html', 'Accessibility Statement' => 'accessibility-statement.html']],
];
echo '<section class="sec"><div class="wrap sitemap-cols">';
foreach ($cols as $id => [$t, $links]) { echo '<div id="' . $id . '"><h2>' . $t . '</h2><ul>'; foreach ($links as $l => $h) echo '<li><a href="' . u($h) . '">' . e($l) . '</a></li>'; echo '</ul></div>'; }
echo '</div></section>';
