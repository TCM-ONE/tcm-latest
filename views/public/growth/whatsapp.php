<?php

$region = $market === '' ? '' : " I am enquiring from the {$market}.";
$message = "Hi TCM One, I am interested in {$courseName}.{$region} Please share the current fee, batch timings and free demo availability.";
$link = \TCM\Core\WhatsApp::link($message, '919238695500');
?>
<a class="tcm-btn tcm-btn-primary" href="<?= e($link) ?>" target="_blank" rel="noopener"
   data-growth-whatsapp data-course="<?= e($courseSlug) ?>" data-market="<?= e($market) ?>"
   data-placement="<?= e($placement) ?>">Ask about a free demo on WhatsApp</a>
