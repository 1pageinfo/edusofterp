<?= article('online-fee-collection-for-schools', <<<'HTML'
<p>Fee collection is the single most time-consuming job in most school offices. Queues at the counter, cheques that bounce, receipts written by hand and a monthly scramble to reconcile the bank statement. Moving fees online solves most of this — if it is set up properly. This guide walks through what to plan before you switch.</p>

<h2>Start with a clean fee structure</h2>
<p>Online payment only works if the system knows exactly what each student owes. Before going live, document:</p>
<ul>
<li><b>Fee heads</b> — tuition, admission, annual, transport, hostel, activity, exam, and any one-time charges.</li>
<li><b>Instalment plan</b> — monthly, quarterly or termly, with due dates.</li>
<li><b>Concessions</b> — sibling, staff ward, scholarship and RTE seats, with the approval rules for each.</li>
<li><b>Late fee rules</b> — a fixed amount or per day, any grace period, and who can waive it.</li>
<li><b>Transport fees</b> — by route, stop or distance slab.</li>
</ul>
<p>In EdusoftERP these are configured once per academic year, and every student’s ledger is generated automatically from their class, route and concession.</p>

<h2>Choose payment methods parents actually use</h2>
<p>In India, UPI is now the default for most families, but you will still need cards, net banking and — for some parents — the counter. A good setup offers all of them and records each payment against the same ledger, so the office sees one consolidated view whatever the mode.</p>
<div class="callout tip"><svg class="i" aria-hidden="true"><use href="#info"/></svg><span>Ask your payment gateway about settlement timelines and charges for each method. Some schools absorb UPI charges and pass on card charges; make the policy clear to parents before launch.</span></div>

<h2>Make paying effortless</h2>
<ol>
<li>The parent receives a reminder with the exact amount due.</li>
<li>They tap the link or open the app, review the breakdown and pay.</li>
<li>A receipt is generated and sent instantly by app notification, SMS, WhatsApp or email.</li>
<li>The ledger, day book and collection report update in real time.</li>
</ol>
<p>Every extra step — logging in to a separate portal, typing an amount manually — costs you payments.</p>

<h2>Automate reminders, politely</h2>
<p>Automatic reminders before and after the due date are the biggest lever for reducing overdue fees. A typical schedule is seven days before, on the due date, and seven days after, then escalation to the accounts office. Keep the tone respectful: parents respond better to “a friendly reminder” than to warnings.</p>

<h2>Reconcile without spreadsheets</h2>
<p>The accounts team’s real pain is matching gateway settlements to the bank statement. Look for software that records the gateway transaction ID against each receipt, produces a settlement report by date, and exports to Tally so entries do not have to be typed twice. EdusoftERP’s <a href="../integrations.html">Tally and payment gateway integrations</a> are designed for exactly this.</p>

<h2>Communicate the change to parents</h2>
<ul>
<li>Send a circular two weeks before launch explaining the methods available and any charges.</li>
<li>Share a one-page “how to pay” guide with screenshots in English and your regional language.</li>
<li>Keep the counter open for the first two fee cycles for parents who need help.</li>
<li>Publish your <a href="../refund-cancellation-policy.html">refund policy</a> and a contact for payment problems.</li>
</ul>

<h2>Measure what improves</h2>
<p>Track the share of fees paid online, the average days to payment after the due date, and the outstanding amount at month end. Schools that combine online payment with automated reminders typically see collection become faster and far more predictable within one or two terms.</p>
HTML, ['Configure fee heads, instalments, concessions and late fees before going live.', 'Offer UPI, cards and net banking, with every payment landing on the same ledger.', 'Automatic reminders and Tally export remove most of the office workload.']) ?>
