<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/preview_data.php';
require_once __DIR__ . '/../src/patient_copy.php';
require_once __DIR__ . '/../src/patient_layout.php';

$clinic = preview_clinic();
patient_page_start(patient_text('terms_title'), 'legal');
?>
    <section class="legal">
        <div class="wrap legal-inner">
            <h1><?php echo h(patient_text('terms_title')); ?></h1>
            <p class="legal-lede"><?php echo h(patient_text('terms_lede')); ?></p>

            <h2><?php echo h(patient_text('terms_service_title')); ?></h2>
            <p><?php echo h(sprintf(patient_text('terms_service_body'), $clinic['name'])); ?></p>

            <h2><?php echo h(patient_text('terms_sms_title')); ?></h2>
            <p><?php echo h(patient_text('terms_sms_body')); ?></p>

            <h2><?php echo h(patient_text('terms_optout_title')); ?></h2>
            <p><?php echo h(patient_text('terms_optout_body')); ?></p>

            <h2><?php echo h(patient_text('terms_conduct_title')); ?></h2>
            <p><?php echo h(patient_text('terms_conduct_body')); ?></p>

            <h2><?php echo h(patient_text('terms_contact_title')); ?></h2>
            <p><?php echo h(sprintf(patient_text('terms_contact_body'), $clinic['phone'], $clinic['address'])); ?></p>

            <p class="legal-note"><?php echo h(patient_text('legal_review_note')); ?></p>
        </div>
    </section>
<?php
patient_page_end();
