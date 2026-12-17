<?php
$m = array_merge($m, [
  'title' => 'Accessibility Statement | EdusoftERP',
  'desc' => 'EdusoftERP’s commitment to making its website accessible to everyone, including people with disabilities.',
]);
echo phero('Accessibility Statement', 'We want everyone to be able to use our website.', ['Legal' => 'sitemap.html#legal', 'Accessibility' => null]);
echo legal([
  'commitment' => ['Our commitment', '<p>EdusoftERP is committed to making www.edusofterp.com accessible to as many people as possible, including people with disabilities, in the spirit of the Rights of Persons with Disabilities Act, 2016. We aim to meet the Web Content Accessibility Guidelines (WCAG) 2.1 at level AA.</p>'],
  'measures' => ['What we have done', '<ul><li>Semantic HTML with a logical heading structure and landmarks.</li><li>A “Skip to content” link and full keyboard navigation, with visible focus indicators.</li><li>Text alternatives for meaningful images.</li><li>Sufficient colour contrast for text and controls.</li><li>Labelled form fields and clear error messages.</li><li>Responsive layouts that work with browser zoom up to 200%.</li><li>Respect for the “reduce motion” setting in your operating system.</li></ul>'],
  'limits' => ['Known limitations', '<p>Some older documents, such as PDF brochures and scanned appreciation letters, may not be fully accessible. Contact us and we will provide the information in an accessible format.</p>'],
  'feedback' => ['Feedback', '<p>If you face any difficulty using this website, please email <a href="mailto:info@edusofterp.com?subject=Accessibility">info@edusofterp.com</a> or call <a href="tel:+919870786783">+91 98707 86783</a>. We aim to respond within 5 working days.</p>'],
]);
