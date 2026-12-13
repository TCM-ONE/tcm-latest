<?php

use TCM\Core\GrowthGuideCatalog;
use TCM\Core\View;
?>
<section class="<?= e($sectionClass) ?>" aria-labelledby="analytics-growth-title">
  <h2 id="analytics-growth-title" class="tcm-h3">Which data analytics course fits your goals?</h2>
  <p>Both courses are listed as beginner live online cohorts. Choose by what you want to build.</p>
  <ul>
    <li><a href="<?= e(base_url(GrowthGuideCatalog::ANALYTICS)) ?>">Data Analytics with Excel, SQL, Power BI and Python</a> focuses on business reporting, data modelling, DAX and dashboard storytelling.</li>
    <li><a href="<?= e(base_url('/courses/data-analysis')) ?>">Data Analysis</a> emphasises cleaning and exploring data with pandas, visualisation, and KPI reporting.</li>
  </ul>
  <p>Compare the current fee and duration on each course page. If you work full-time, ask admissions about the actual weekly schedule, session recordings, teaching language, and how projects are reviewed.</p>
  <p>Try the <a href="<?= e(base_url(GrowthGuideCatalog::ROADMAP)) ?>">beginner data analyst roadmap and portfolio exercise</a> before choosing. Joining from abroad? See the <a href="<?= e(base_url('/online-data-analytics-course-uk')) ?>">UK cohort guide</a> or <a href="<?= e(base_url('/online-data-analytics-course-uae')) ?>">UAE cohort guide</a>.</p>
  <?php View::partial('public.growth.whatsapp', [
      'courseSlug' => basename(GrowthGuideCatalog::ANALYTICS),
      'courseName' => 'Data Analytics with Excel, SQL, Power BI and Python',
      'market' => $market,
      'placement' => $placement,
  ]); ?>
</section>
<?php View::partial('public.growth.testimonials', [
    'courseSlug' => basename(GrowthGuideCatalog::ANALYTICS),
    'sectionClass' => $sectionClass,
]); ?>
