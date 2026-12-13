<?php

use TCM\Core\GrowthGuideCatalog;
use TCM\Core\View;

$market = $guide['market'] ?? '';
$language = $guide['language'] ?? 'en';
$schema = [
    '@context' => 'https://schema.org',
    '@type' => $market === '' ? 'Article' : 'WebPage',
    '@id' => $canonical . '#content',
    'url' => $canonical,
    'name' => $guide['title'],
    'description' => $guide['description'],
    'inLanguage' => $language,
    'publisher' => ['@id' => $appUrl . '/#organization'],
];
if ($market === '') {
    $schema['headline'] = $guide['title'];
    $schema['author'] = ['@type' => 'EducationalOrganization', 'name' => 'TCM One', '@id' => $appUrl . '/#organization'];
}
$coursePath = $guide['course'];
?>
<!doctype html>
<html lang="<?= e($language) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="app-base" content="<?= e(base_url('/')) ?>">
  <title><?= e($guide['title']) ?> | TCM One</title>
  <meta name="description" content="<?= e($guide['description']) ?>">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <link rel="icon" href="<?= e(base_url('/favicon.svg')) ?>">
  <link rel="stylesheet" href="<?= e(base_url('/assets/tcm-design-system.css?v=2.18')) ?>">
  <link rel="stylesheet" href="<?= e(base_url('/assets/tcm-editorial.css?v=2.25')) ?>">
  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
  <style>
    .growth-guide{width:min(48rem,calc(100% - 2rem));margin:2rem auto 4rem;line-height:1.7}
    .growth-guide section{margin-block:2.25rem}
    .growth-guide pre{overflow:auto;padding:1rem;background:#f3f4f6;color:#141414;border:1px solid #d8dadd}
    .growth-guide .tcm-btn{height:auto;white-space:normal}
  </style>
</head>
<body>
<?php View::partial('partials.public-header'); ?>
<main id="mainContent" class="growth-guide">
  <nav aria-label="Breadcrumb"><a href="<?= e(base_url('/')) ?>">Home</a> /
    <a href="<?= e(base_url($market === '' ? '/learn' : '/courses')) ?>"><?= $market === '' ? 'Learn' : 'Courses' ?></a>
  </nav>
  <article>
    <header>
      <h1 class="tcm-h1"><?= e($guide['title']) ?></h1>
      <p><?= e($guide['description']) ?></p>
    </header>
    <?php foreach ($guide['sections'] as $section): ?>
      <section>
        <h2 class="tcm-h3"><?= e($section[0]) ?></h2>
        <p><?= e($section[1]) ?></p>
        <?php if (isset($section[2])): ?><pre><code><?= e($section[2]) ?></code></pre><?php endif; ?>
      </section>
    <?php endforeach; ?>
    <section>
      <h2 class="tcm-h3">Compare the syllabus and ask about a cohort</h2>
      <p><a href="<?= e(base_url($coursePath)) ?>">View the course syllabus, fees and duration</a></p>
      <?php if ($market !== ''): ?>
        <p><a href="<?= e(base_url('/enrollment/international/' . basename($coursePath))) ?>">Review international enrollment</a></p>
      <?php endif; ?>
      <?php View::partial('public.growth.whatsapp', [
          'courseSlug' => basename($coursePath),
          'courseName' => match ($coursePath) {
              GrowthGuideCatalog::ANALYTICS => 'Data Analytics with Excel, SQL, Power BI and Python',
              '/courses/data-analysis' => 'Data Analysis',
              default => 'AI & Machine Learning Fundamentals',
          },
          'market' => $market,
          'placement' => 'learning_guide',
      ]); ?>
    </section>
    <section>
      <h2 class="tcm-h3">Related learning guides</h2>
      <ul>
      <?php foreach ($guide['related'] as $related): ?>
        <li><a href="<?= e(base_url($related)) ?>"><?= e($guides[$related]['title']) ?></a></li>
      <?php endforeach; ?>
      </ul>
    </section>
  </article>
</main>
<?php View::partial('partials.public-footer'); ?>
<script src="<?= e(base_url('/assets/tcm-editorial.js?v=2.25')) ?>"></script>
<script src="<?= e(base_url('/assets/tcm-growth-tracking.js')) ?>" defer></script>
</body>
</html>
