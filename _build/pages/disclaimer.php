<?php
$m = array_merge($m, [
  'title' => 'Disclaimer | EdusoftERP',
  'desc' => 'Disclaimer for information published on the EdusoftERP website.',
]);
echo phero('Disclaimer', 'Important information about the content on this website.', ['Legal' => 'sitemap.html#legal', 'Disclaimer' => null]);
echo legal([
  'general' => ['General information', '<p>Content on www.edusofterp.com is provided for general information about EdusoftERP products and services. It does not constitute legal, financial, tax or technical advice for any particular institution. Institutions should evaluate their own requirements before purchase.</p>'],
  'accuracy' => ['Accuracy', '<p>We make reasonable efforts to keep information accurate and current, but features, screenshots, specifications and integrations may change as the product evolves. The binding description of what you purchase is the quotation or agreement provided to your institution.</p>'],
  'testimonials' => ['Testimonials and client logos', '<p>Testimonials reflect the individual experience of the institutions concerned and are published with their permission. Results vary between institutions. Client names and logos are trademarks of their respective owners and are shown to indicate that they use or have used EdusoftERP.</p>'],
  'regulatory' => ['Regulatory compliance', '<p>EdusoftERP provides tools that help institutions maintain records and produce reports (for example for boards, UDISE+, NAAC or AISHE). Responsibility for the accuracy of data submitted to regulators and for compliance with applicable laws rests with the institution.</p>'],
  'links' => ['External links', '<p>Links to third-party websites are provided for convenience. We do not control and are not responsible for their content, availability or privacy practices.</p>'],
  'liability' => ['Limitation of liability', '<p>To the extent permitted by law, EdusoftERP is not liable for any loss arising from reliance on website content or from temporary unavailability of the website.</p>'],
  'photos' => ['Photography', '<p>Photographs of classrooms, campuses and people on this website are stock images used under the <a href="https://unsplash.com/license" target="_blank" rel="noopener">Unsplash Licence</a>. They illustrate typical educational settings and do not depict EdusoftERP clients unless stated. Product screens are illustrative mock-ups with sample data.</p><ul>' . implode('', array_map(fn($k, $v) => '<li>' . ucfirst(str_replace('-', ' ', $k)) . ' — photo by <a href="' . $v[1] . '" target="_blank" rel="noopener">' . e($v[0]) . '</a> on Unsplash</li>', array_keys(photo_credits()), photo_credits())) . '</ul>'],
]);
