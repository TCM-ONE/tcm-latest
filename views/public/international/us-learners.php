<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="app-base" content="<?= e(base_url('/')) ?>">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <link rel="canonical" href="<?= e($canonical) ?>">

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="TCM One">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($title) ?>">
  <meta name="twitter:description" content="<?= e($description) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">

  <?php
    $pageSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'WebPage',
      '@id' => $canonical . '#webpage',
      'name' => $title,
      'description' => $description,
      'url' => $canonical,
      'inLanguage' => 'en-US',
      'isPartOf' => ['@id' => $appUrl . '/#website'],
      'publisher' => ['@id' => $appUrl . '/#organization'],
    ];
    $breadcrumbSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'BreadcrumbList',
      'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $appUrl . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Courses', 'item' => $appUrl . '/courses'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'U.S. Learners', 'item' => $appUrl . $hubPath],
      ],
    ];
    if ($topic !== null) {
      $breadcrumbSchema['itemListElement'][] = [
        '@type' => 'ListItem', 'position' => 4, 'name' => $topic['label'], 'item' => $canonical,
      ];
    }
  ?>
  <script type="application/ld+json"><?= json_encode($pageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
  <script type="application/ld+json"><?= json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?= base_url('/assets/tcm-design-system.css?v=2.18') ?>">
  <link rel="stylesheet" href="<?= base_url('/assets/tcm-editorial.css?v=2.25') ?>">
  <link rel="stylesheet" href="<?= base_url('/assets/cai-assistant.css?v=2.18') ?>">
  <link rel="stylesheet" href="<?= base_url('/assets/tcm-footer.css?v=1') ?>">
  <style>
    .us-learning-page{padding:clamp(42px,7vw,88px) 0 76px}
    .us-learning-wrap{width:min(1080px,calc(100% - 36px));margin:auto}
    .us-learning-hero{max-width:820px}
    .us-learning-hero h1{font-size:clamp(2.5rem,6.5vw,5.5rem);line-height:1.02;letter-spacing:-.045em;margin:12px 0 18px}
    .us-learning-hero p{max-width:740px;font-size:clamp(1rem,2vw,1.2rem);line-height:1.7;color:var(--tcm-muted,#686762)}
    .us-learning-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:24px}
    .us-learning-note{max-width:790px;margin:20px 0 0;padding-left:14px;border-left:2px solid var(--tcm-border,#deddd8);font-size:.92rem;line-height:1.7;color:var(--tcm-muted,#686762)}
    .us-learning-section{margin-top:56px}
    .us-learning-section h2{font-size:clamp(1.55rem,3vw,2.2rem);letter-spacing:-.025em;margin:8px 0 12px}
    .us-learning-section>p{max-width:760px;color:var(--tcm-muted,#686762);line-height:1.75}
    .us-learning-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:20px}
    .us-learning-card{display:block;padding:20px;border:1px solid var(--tcm-border,#deddd8);color:inherit;text-decoration:none;background:#fff}
    .us-learning-card:hover{border-color:#a41f2d}
    .us-learning-card h3{font-size:1rem;margin:0 0 8px}
    .us-learning-card p{font-size:.88rem;line-height:1.6;color:var(--tcm-muted,#686762);margin:0}
    .us-learning-steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;margin:20px 0 0;padding:0;list-style:none;counter-reset:usstep}
    .us-learning-steps li{counter-increment:usstep;border-top:1px solid var(--tcm-border,#deddd8);padding-top:14px;line-height:1.65}
    .us-learning-steps li:before{content:'0' counter(usstep);display:block;color:var(--tcm-muted,#686762);font-size:.75rem;font-weight:700;letter-spacing:.1em;margin-bottom:8px}
    .us-learning-faq{max-width:820px;margin-top:18px;border-top:1px solid var(--tcm-border,#deddd8)}
    .us-learning-faq details{border-bottom:1px solid var(--tcm-border,#deddd8);padding:16px 0}
    .us-learning-faq summary{font-weight:650;cursor:pointer}
    .us-learning-faq p{max-width:750px;color:var(--tcm-muted,#686762);line-height:1.7;margin:12px 0 0}
    @media(max-width:720px){.us-learning-grid{grid-template-columns:1fr 1fr}.us-learning-steps{grid-template-columns:1fr;gap:12px}}
    @media(max-width:480px){.us-learning-wrap{width:calc(100% - 30px)}.us-learning-grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <?php \TCM\Core\View::partial('partials.public-header'); ?>

  <main id="mainContent" class="us-learning-page">
    <div class="us-learning-wrap">
      <nav aria-label="Breadcrumb" style="font-size:.84rem;color:var(--tcm-muted,#686762);margin-bottom:26px">
        <a href="<?= e(base_url('/')) ?>">Home</a> / <a href="<?= e(base_url('/courses')) ?>">Courses</a> / <?php if ($topic === null): ?>U.S. learners<?php else: ?><a href="<?= e(base_url($hubPath)) ?>">U.S. learners</a> / <?= e($topic['label']) ?><?php endif; ?>
      </nav>

      <?php if ($topic !== null): ?>
      <header class="us-learning-hero">
        <h1><?= e($topic['heading']) ?></h1>
        <p><?= e($topic['intro']) ?></p>
        <div class="us-learning-actions">
          <a class="tcm-btn tcm-btn-primary" href="#compare-courses">Compare courses</a>
          <a class="tcm-btn tcm-btn-secondary" href="<?= e(base_url('/contact')) ?>">Ask about cohort times</a>
        </div>
      </header>

      <section class="us-learning-section" aria-labelledby="compare-courses">
        <h2 id="compare-courses">Compare the courses</h2>
        <div class="us-learning-grid">
          <?php foreach ($topic['courses'] as [$courseSlug, $courseName, $courseSummary]): ?>
          <article class="us-learning-card">
            <h3><a href="<?= e(base_url('/courses/' . $courseSlug)) ?>"><?= e($courseName) ?></a></h3>
            <p><?= e($courseSummary) ?></p>
            <p><a href="<?= e(base_url('/enrollment/international/' . $courseSlug)) ?>">Check cohort times and international fees</a></p>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="us-learning-section" aria-labelledby="sample-project">
        <h2 id="sample-project"><?= e($topic['practiceHeading']) ?></h2>
        <p><?= e($topic['practice']) ?></p>
      </section>

      <section class="us-learning-section" aria-labelledby="topic-faq">
        <h2 id="topic-faq">Questions before you enroll</h2>
        <div class="us-learning-faq">
          <?php foreach ($topic['faq'] as [$question, $answer]): ?>
          <details><summary><?= e($question) ?></summary><p><?= e($answer) ?></p></details>
          <?php endforeach; ?>
        </div>
      </section>
      <?php else: ?>

      <header class="us-learning-hero">
        <h1>Mentor-led online coding courses for U.S. learners</h1>
        <p>Compare live online courses in Python, data analysis, AI and machine learning, and web development. See what each path teaches, try a sample project, and check whether the cohort fits your schedule.</p>
        <div class="us-learning-actions">
          <a class="tcm-btn tcm-btn-primary" href="<?= e(base_url('/courses')) ?>">Browse courses <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          <a class="tcm-btn tcm-btn-secondary" href="<?= e(base_url('/contact')) ?>">Ask about schedule and payment</a>
        </div>
        <p class="us-learning-note">TCM One teaches online from India. Ask admissions to confirm the cohort time and teaching language before enrolling from the United States.</p>
      </header>

      <section class="us-learning-section" aria-labelledby="us-course-paths">
        <div class="tcm-eyebrow">CHOOSE A LEARNING PATH</div>
        <h2 id="us-course-paths">Online programming courses and technology tracks</h2>
        <p>Start with the subject you want to learn. Course pages show the available curriculum, prerequisites, delivery format, fee and schedule.</p>
        <div class="us-learning-grid">
          <?php foreach ($topics as $slug => $guide): ?>
          <a class="us-learning-card" href="<?= e(base_url($hubPath . '/' . $slug)) ?>">
            <h3><?= e($guide['label']) ?></h3>
            <p><?= e($guide['description']) ?></p>
          </a>
          <?php endforeach; ?>
        </div>
        <p>Also explore <a href="<?= e(base_url('/courses/tracks/web-mobile-development')) ?>">full-stack web development</a>, <a href="<?= e(base_url('/courses/tracks/cloud-devops')) ?>">cloud and DevOps</a>, and <a href="<?= e(base_url('/courses/tracks/career-dsa')) ?>">data structures and algorithms</a>.</p>
      </section>

      <?php endif; ?>

      <section class="us-learning-section" aria-labelledby="us-how-to-start">
        <div class="tcm-eyebrow">HOW TO GET STARTED</div>
        <h2 id="us-how-to-start">Check the course, cohort time and payment details</h2>
        <ol class="us-learning-steps">
          <li><strong>Compare the course pages.</strong> Check the curriculum, prerequisites and teaching format for the subject you want to learn.</li>
          <li><strong>Confirm the class time.</strong> Cohorts are coordinated from India. Ask admissions for the next session in your U.S. time zone, the teaching language, and whether recordings are available.</li>
          <li><strong>Confirm the amount and payment method.</strong> Select USD in the header for an estimate. International bank transfers settle in INR. Review the <a href="<?= e(base_url('/refund-policy')) ?>">refund policy</a> and confirm the INR amount and any transfer fees before sending payment.</li>
        </ol>
      </section>

      <?php if ($topic === null): ?>
      <section class="us-learning-section" aria-labelledby="us-faq">
        <div class="tcm-eyebrow">COMMON QUESTIONS</div>
        <h2 id="us-faq">Questions from U.S. learners</h2>
        <div class="us-learning-faq">
          <details><summary>Can I take a TCM One course from the United States?</summary><p>TCM One is based in India and teaches online. You can join remotely from the United States after confirming the cohort details.</p></details>
          <details><summary>What time are live classes in the United States?</summary><p>Cohorts are coordinated in India Standard Time (IST). For example, 8 p.m. IST is 9:30 a.m. Eastern Standard Time or 10:30 a.m. Eastern Daylight Time. Confirm the actual date and time of your cohort with admissions before paying.</p></details>
          <details><summary>Do I pay the displayed USD amount in dollars?</summary><p>The displayed USD figure is an estimate based on the INR course fee. Ask admissions to confirm the INR amount and payment instructions before sending payment.</p></details>
          <details><summary>Which online coding courses can I compare?</summary><p>The catalog includes courses and tracks in Full Stack development, Python, AI, data analytics, cloud and programming foundations. Availability and details can change by cohort, so check the current course pages.</p></details>
        </div>
      </section>

      <?php else: ?>
      <section class="us-learning-section" aria-labelledby="related-us-guides">
        <h2 id="related-us-guides">Related U.S. learning guides</h2>
        <ul>
          <?php foreach ($topics as $slug => $guide): ?>
            <?php if ($slug !== $topicSlug): ?>
          <li><a href="<?= e(base_url($hubPath . '/' . $slug)) ?>"><?= e($guide['label']) ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </section>
      <?php endif; ?>

      <?php if ($topicSlug === 'data-analysis'): ?>
      <?php \TCM\Core\View::partial('public.growth.analytics-comparison', [
          'market' => 'US', 'placement' => 'us_course_guide', 'sectionClass' => 'us-learning-section',
      ]); ?>
      <?php endif; ?>
      <section class="us-learning-section" aria-label="Browse TCM One courses">
        <h2>Compare the current online courses</h2>
        <p>Review available courses and contact admissions if you need help checking a course schedule from the United States.</p>
        <a class="tcm-btn tcm-btn-primary" href="<?= e(base_url('/courses')) ?>">View the course catalog <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
      </section>
    </div>
  </main>

  <?php \TCM\Core\View::partial('partials.public-footer'); ?>
  <script src="<?= base_url('/assets/tcm-editorial.js?v=2.25') ?>"></script>
  <?php if ($topicSlug === 'data-analysis'): ?>
  <script src="<?= e(base_url('/assets/tcm-growth-tracking.js')) ?>" defer></script>
  <?php endif; ?>
  <script src="<?= base_url('/assets/cai-assistant.js?v=2.18') ?>"></script>
</body>
</html>
