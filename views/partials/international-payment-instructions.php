<?php

$bankDetails = [
    'Account holder' => (string) env('INTL_BANK_HOLDER', ''),
    'Bank' => (string) env('INTL_BANK_NAME', ''),
    'Account number' => (string) env('INTL_BANK_ACCOUNT', ''),
    'IFSC' => (string) env('INTL_BANK_IFSC', ''),
];
$hasBankDetails = !in_array('', $bankDetails, true);
$bankDetails += [
    'Recipient address' => (string) env('INTL_BANK_ADDRESS', ''),
    'SWIFT / BIC' => (string) env('INTL_BANK_SWIFT', ''),
];
$remitlyCountries = array_map('trim', explode(',', strtoupper((string) env('INTL_REMITLY_COURSE_FEE_COUNTRIES', ''))));
$canUseRemitly = $hasBankDetails && in_array($billingCountry, $remitlyCountries, true);
?>
<section class="intl-payment-summary" aria-label="Course fee and sending country">
    <div>
        <p>Course fee</p>
        <strong data-copy-value="<?= e(number_format($prePrice, 2, '.', '')) ?>">INR <?= e(number_format($prePrice, 2)) ?></strong>
        <button type="button" class="intl-payment-button" data-copy-payment="Course fee" aria-label="Copy course fee">Copy</button>
    </div>
    <div>
        <p>Sending country</p>
        <strong><?= e($billingCountry) ?></strong>
        <a href="<?= e(base_url('/enrollment/international/' . rawurlencode($courseSlug))) ?>">Change country</a>
    </div>
</section>
<p class="intl-payment-copy-status" data-payment-copy-status role="status"></p>

<section class="ps2-card" aria-labelledby="intl-payment-bank-title">
    <h3 id="intl-payment-bank-title">Bank transfer</h3>
    <?php if ($hasBankDetails): ?>
    <p>Make sure the recipient receives the full INR fee after any transfer charges.</p>
    <dl class="intl-payment-details">
        <?php foreach (array_filter($bankDetails) as $label => $value): ?>
        <div>
            <dt><?= e($label) ?></dt>
            <dd><span><?= e($value) ?></span><button type="button" class="intl-payment-button" data-copy-payment="<?= e($label) ?>" aria-label="Copy <?= e(strtolower($label)) ?>">Copy</button></dd>
        </div>
        <?php endforeach; ?>
    </dl>
    <p>For a SWIFT wire, confirm routing and intermediary details with Central Bank of India. <a href="https://centralbank.bank.in/en/remittance" target="_blank" rel="noopener noreferrer">Bank remittance instructions</a></p>
    <?php else: ?>
    <p>Bank instructions are unavailable. Contact admissions before sending any funds.</p>
    <?php endif; ?>
</section>

<section class="ps2-card" aria-labelledby="intl-payment-remitly-title">
    <h3 id="intl-payment-remitly-title">Remitly</h3>
    <?php if ($canUseRemitly): ?>
    <ol>
        <li>In Remitly, choose <strong>Send to a Business</strong> and add the recipient in India using the bank details above.</li>
        <li>Use course fee as the payment purpose and confirm the INR payout equals the fee. Proceed only if Remitly offers this option for the recipient.</li>
        <li>Save the receipt and transfer reference, then return here to submit them for review.</li>
    </ol>
    <a class="tcm-btn intl-payment-open" href="https://www.remitly.com/<?= e(strtolower($billingCountry)) ?>/en" target="_blank" rel="noopener noreferrer">Open Remitly</a>
    <?php else: ?>
    <p>Remitly’s Send to a Business option is available for eligible course-fee transfers. <?= $hasBankDetails ? 'Use the bank transfer details above for this payment.' : 'Contact admissions for payment instructions.' ?></p>
    <?php endif; ?>
</section>
<h3>Submit your payment proof</h3>
<p>Upload your receipt and enter the transfer reference. Your payment stays pending until TCMOne reviews it.</p>
