<?php
$m = array_merge($m, [
  'title' => 'Service Delivery & Shipping Policy | EdusoftERP',
  'desc' => 'How and when EdusoftERP delivers software access, implementation services and hardware devices after purchase.',
]);
echo phero('Service Delivery &amp; Shipping Policy', 'How and when we deliver what you have purchased.', ['Legal' => 'sitemap.html#legal', 'Service Delivery Policy' => null]);
echo legal([
  'nature' => ['Nature of our services', '<p>EdusoftERP is primarily delivered digitally as online software and mobile apps. No physical shipping is involved for software subscriptions. Physical shipping applies only to hardware devices (such as RFID readers, biometric devices, GPS trackers and RFID cards) ordered from us.</p>'],
  'software' => ['Delivery of software access', '<ul><li>After the order is confirmed and payment received, login credentials for the institution administrator are sent to the registered email address within <strong>2 working days</strong>.</li><li>Configuration, data migration and training are delivered according to the implementation plan agreed with your institution, typically within 2–4 weeks for a school.</li><li>Mobile apps are downloaded by users from Google Play and the Apple App Store.</li></ul>'],
  'hardware' => ['Delivery of devices', '<ul><li>Devices are dispatched within <strong>7–10 working days</strong> of order confirmation and payment, subject to stock availability.</li><li>Delivery is made through reputed courier or logistics partners to the institution’s address in India. Delivery time depends on location, usually 3–7 working days after dispatch.</li><li>Shipping and installation charges, if any, are stated in the quotation.</li><li>Please check the package on delivery and report any damage or shortage within 48 hours.</li><li>Where installation is included, our technician will schedule it with you after delivery.</li></ul>'],
  'delays' => ['Delays', '<p>We will inform you promptly of any delay. We are not responsible for delays caused by events beyond our reasonable control, such as natural disasters, strikes, or carrier disruptions.</p>'],
  'contact' => ['Contact', '<p>For delivery queries, call <a href="tel:+919870786783">+91 98707 86783</a> or email <a href="mailto:info@edusofterp.com">info@edusofterp.com</a>. See also our <a href="' . u('refund-cancellation-policy.html') . '">Refund &amp; Cancellation Policy</a>.</p>'],
]);
