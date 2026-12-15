<?php
$h = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$city = $h($location['name']);
$heroTitle = match ($slug) {
    'bilaspur' => 'Computer courses and online coding classes in Bilaspur',
    'raipur' => 'Online coding classes in Raipur, Chhattisgarh',
    'durg' => 'Online coding classes in Durg and Bhilai',
    default => 'Online coding classes in ' . $location['name'],
};
$faq = [
    ['q' => 'Are TCM One classes available online in ' . $location['name'] . '?', 'a' => 'Yes. TCM One programmes use live online classes and guided learning, so learners can join from ' . $location['name'] . ' and nearby areas. Check each course page for its current schedule and format.'],
    ['q' => 'Which technology courses can I explore?', 'a' => 'Course options include Full Stack and web development, Python, AI and automation, data analytics, cloud and career-focused problem solving. Availability and curriculum vary by course.'],
    ['q' => 'Does TCM One have a campus in ' . $location['name'] . '?', 'a' => $slug === 'bilaspur' ? 'TCM One currently lists its main office in Waraseoni, Madhya Pradesh. Its Bilaspur campus is upcoming; online programmes are available to learners in Bilaspur.' : 'This page describes online programmes accessible from ' . $location['name'] . '. TCM One does not claim a local campus here; contact the team to confirm any in-person opportunities.'],
];
$schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'WebPage', '@id' => $canonical . '#webpage', 'url' => $canonical, 'name' => $title, 'description' => $description, 'inLanguage' => 'en-IN', 'about' => ['@type' => 'Thing', 'name' => 'Online technology education in ' . $location['name']], 'publisher' => ['@id' => $appUrl . '/#organization']],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $appUrl . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Learning Locations', 'item' => $appUrl . '/locations'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $location['name'], 'item' => $canonical],
        ]],
    ],
];
?>
<!doctype html>
<html lang="en-IN">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $h($title) ?></title>
  <meta name="description" content="<?= $h($description) ?>">
  <meta name="robots" content="index,follow,max-image-preview:large">
  <link rel="canonical" href="<?= $h($canonical) ?>">
  <link rel="alternate" hreflang="en-IN" href="<?= $h($canonical) ?>"><link rel="alternate" hreflang="x-default" href="<?= $h($canonical) ?>">
  <meta property="og:type" content="website"><meta property="og:site_name" content="TCM One"><meta property="og:url" content="<?= $h($canonical) ?>"><meta property="og:title" content="<?= $h($title) ?>"><meta property="og:description" content="<?= $h($description) ?>"><meta property="og:image" content="<?= $h($ogImage) ?>"><meta property="og:locale" content="en_IN">
  <meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="<?= $h($title) ?>"><meta name="twitter:description" content="<?= $h($description) ?>"><meta name="twitter:image" content="<?= $h($ogImage) ?>">
  <meta name="theme-color" content="#101b2c"><link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
  <style>
    :root{color-scheme:light;--ink:#132238;--muted:#536477;--line:#dce4e9;--green:#c5f467;--paper:#f8f7f4}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:16px/1.65 Inter,Arial,sans-serif}a{color:#125d4a}a:hover{text-decoration-thickness:2px}.skip{position:absolute;left:-9999px}.skip:focus{left:16px;top:16px;background:white;padding:12px;z-index:2}.top{padding:18px max(24px,calc((100% - 1120px)/2));display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--line);background:white}.brand{font-size:20px;font-weight:800;text-decoration:none;color:var(--ink)}.top nav{display:flex;gap:22px;flex-wrap:wrap}.top nav a{text-decoration:none;font-size:14px;font-weight:600}.wrap{max-width:1000px;margin:auto;padding:0 24px}.crumb{font-size:14px;color:var(--muted);padding-top:28px}.crumb a{color:inherit}.hero{padding:48px 0 54px}.eyebrow{text-transform:uppercase;letter-spacing:.12em;font-size:12px;font-weight:800;color:#36735e}.hero h1{font:clamp(38px,6vw,64px)/1.05 Georgia,serif;letter-spacing:-.035em;max-width:850px;margin:14px 0 20px}.hero p{font-size:19px;max-width:760px;color:var(--muted);margin:0}.actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}.btn{display:inline-block;padding:12px 18px;border-radius:8px;background:var(--ink);color:white;text-decoration:none;font-weight:700}.btn.alt{background:white;color:var(--ink);border:1px solid var(--line)}main section{border-top:1px solid var(--line);padding:36px 0}h2{font:30px/1.2 Georgia,serif;letter-spacing:-.02em;margin:0 0 14px}p{margin:0 0 14px}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin:20px 0}.card{padding:20px;background:#fff;border:1px solid var(--line);border-radius:12px}.card h3{margin:0 0 8px;font-size:18px}.card p{font-size:14px;color:var(--muted);margin:0}.facts{background:#eef2eb;border-radius:14px;padding:24px;margin:18px 0}.facts ul{padding-left:20px;margin:10px 0 0}.faq{padding:16px 0;border-bottom:1px solid var(--line)}.faq h3{font-size:17px;margin:0 0 6px}.faq p{color:var(--muted);margin:0}.other{display:flex;gap:10px;flex-wrap:wrap}.other a{padding:7px 11px;border:1px solid var(--line);border-radius:99px;text-decoration:none;background:white}.foot{padding:28px 0 50px;color:var(--muted);font-size:14px}.foot nav{display:flex;gap:18px;flex-wrap:wrap;margin-top:12px}@media(max-width:700px){.top{align-items:flex-start;gap:12px;flex-direction:column}.grid{grid-template-columns:1fr}.hero{padding:36px 0 40px}.hero p{font-size:17px}}
  </style>
</head>
<body><script>(function(){if(/^\/tcm(?:\/|$)/i.test(window.location.pathname)){document.addEventListener('click',function(e){var a=e.target&&e.target.closest?e.target.closest('a'):null;if(!a)return;var h=a.getAttribute('href');if(h&&h.charAt(0)==='/'&&h.indexOf('//')!==0&&h.indexOf('/tcm')!==0){e.preventDefault();window.location.href='/tcm'+(h==='/'?'':h);}},false);}})();</script><a class="skip" href="#main">Skip to content</a>
<header class="top"><a class="brand" href="/" aria-label="TCM One home">TCM One</a><nav aria-label="Main navigation"><a href="/courses">Courses</a><a href="/workshops">Workshops</a><a href="/locations">Locations</a><a href="/about">About</a><a href="/contact">Contact</a></nav></header>
<div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a> / <a href="/locations">Learning locations</a> / <?= $city ?></nav>
<main id="main"><section class="hero" style="border:0"><div class="eyebrow">Live online learning · <?= $h($location['region']) ?></div><h1><?= $h($heroTitle) ?></h1><p><?= $h($location['intro']) ?></p><div class="actions"><a class="btn" href="/courses">Explore courses</a><a class="btn alt" href="/contact">Ask about a cohort</a><?php if (!empty($diwaliOfferActive)): ?><a class="btn alt" href="/diwali-offer-2026">Diwali 2026 offer · up to 60% off</a><?php endif; ?></div></section>
<section><h2>Practical tech learning, wherever you are</h2><p>TCM One offers structured technology learning for people who want to move beyond passive tutorials. Learners in <?= $city ?> can join live online sessions, work through guided projects and use supplementary study resources. Session recordings and materials are available to enrolled students, as described on the course pages.</p><p>Explore learning paths in <?= $h($location['focus']) ?>. Course schedules, fees, prerequisites and included support can differ, so review the current details before enrolling.</p><div class="grid"><article class="card"><h3>Web &amp; Full Stack</h3><p>Explore frontend, backend and full stack foundations through structured courses and project work.</p></article><article class="card"><h3>Python, AI &amp; data</h3><p>Build programming, automation, AI and analytics skills with guided practice.</p></article><article class="card"><h3>Career foundations</h3><p>Strengthen problem solving and prepare a portfolio of work you can discuss.</p></article></div><a href="/courses">Browse all courses and current programme details →</a><p>Explore programme details: <a href="/courses/full-stack-web-development">Full Stack Web Development</a> · <a href="/courses/data-analytics-with-excel-sql-power-bi-python">Data Analytics</a> · <a href="/courses/dsa-problem-solving-java">DSA with Java</a> · <a href="/courses/ai-machine-learning-fundamentals">AI &amp; Machine Learning</a>.</p></section>
<?php if ($slug === 'durg'): ?>
<section>
  <h2>Beginner Python and web development classes for Durg–Bhilai</h2>
  <p>If you are starting from scratch, <a href="/courses/python-programming-automation">Python Programming &amp; Automation</a> covers fundamentals and everyday scripting. If you want to create a website first, <a href="/courses/build-your-first-website">Build Your First Website</a> covers HTML and CSS. Both course pages show the prerequisites and fee for joining online from Durg or Bhilai.</p>
</section>
<section id="ai-training" aria-labelledby="local-ai-title">
  <h2 id="local-ai-title">Beginner AI and machine learning classes for Durg–Bhilai</h2>
  <p>Start with <a href="<?= $h(base_url('/courses/python-for-ai-ml')) ?>">Python for AI &amp; ML</a> if you need practice writing Python and working with data. If you’re ready to train a model, <a href="<?= $h(base_url('/courses/ai-machine-learning-fundamentals')) ?>">AI &amp; Machine Learning Fundamentals</a> covers regression, classification and model evaluation. Both cohorts are available live online from Durg and Bhilai.</p>
  <p><a href="<?= $h(base_url('/locations/chhattisgarh') . '#ai-training') ?>">Compare AI learning paths in Chhattisgarh</a></p>
</section>
<?php elseif ($slug === 'raipur'): ?>
<section>
  <h2>Live online full stack web development courses for Raipur learners</h2>
  <p>Choose <a href="/courses/full-stack-web-development">Full Stack Web Development (MERN)</a> to build an app with React, Node.js and MongoDB. If you mainly want to build user interfaces, compare <a href="/courses/frontend-development-with-react">Frontend Development with React</a>. Check the weekly batch timing and ask how your projects will be reviewed before enrolling.</p>
</section>
<section id="ai-training" aria-labelledby="local-ai-title">
  <h2 id="local-ai-title">Live online AI courses for Raipur learners</h2>
  <p>Choose <a href="<?= $h(base_url('/courses/ai-machine-learning-fundamentals')) ?>">AI &amp; Machine Learning Fundamentals</a> to train models with Python and evaluate their results. For work with AI assistants, compare <a href="<?= $h(base_url('/courses/prompt-engineering-generative-ai')) ?>">Prompt Engineering &amp; Generative AI</a> for practical prompting and workflow exercises.</p>
  <p>To compare AI course fees, prerequisites and duration, open each syllabus. Confirm the next live batch time in IST with admissions before enrolling from Raipur.</p>
  <p><a href="<?= $h(base_url('/locations/chhattisgarh') . '#ai-training') ?>">Compare all three AI learning paths</a></p>
</section>
<?php elseif ($slug === 'bilaspur'): ?>
<section id="ai-training" aria-labelledby="local-ai-title">
  <h2 id="local-ai-title">Online AI courses for Bilaspur learners</h2>
  <p>TCM One’s AI and machine learning cohorts are available remotely from Bilaspur. Compare beginner Python, hands-on machine learning and prompt engineering in the <a href="<?= $h(base_url('/locations/chhattisgarh') . '#ai-training') ?>">Chhattisgarh AI course guide</a>. For classroom training, review the separate <a href="<?= $h(base_url('/partners/jmk-computer-education-center')) ?>">JMK partner profile</a> for its published programmes.</p>
</section>
<?php endif; ?>
<section><h2>Who these programmes are for</h2><p><?= $h($location['audience']) ?> You can compare beginner-friendly options with more focused paths, check the prerequisites and choose a schedule that fits your current commitments. If you are unsure which course suits your starting point, contact the admissions team before enrolling.</p><div class="facts"><strong>What to expect</strong><ul><li>Live, instructor-led online sessions for scheduled cohorts</li><li>Guided projects and practice alongside course content</li><li>Remote access for learners in <?= $city ?> and nearby areas</li><li>Course-specific schedules, fees and support details published with each course</li></ul></div><p>TCM One is based in Waraseoni, Madhya Pradesh. These city pages describe remote programme availability and do not imply a physical classroom or branch in <?= $city ?>.</p></section>
<section><h2>Choosing a course in <?= $city ?></h2><p><?= $h($location['localNote']) ?></p><p>Before enrolling, compare the course outline, expected experience, schedule, fees and delivery information. For current options, visit <a href="/courses">all courses</a> or ask the admissions team for guidance.</p></section>
<?php if (($location['region'] ?? '') === 'Chhattisgarh'): ?><section><h2>Online courses across Chhattisgarh</h2><p>See the statewide guide to <a href="/locations/chhattisgarh">online coding courses across Chhattisgarh</a>, including course pathways and other city pages. <?php if ($slug !== 'bilaspur'): ?>For local classroom computer courses in Bilaspur, see the separate <a href="/partners/jmk-computer-education-center">JMK partner profile</a>.<?php endif; ?></p></section><?php endif; ?>
<section><h2>Frequently asked questions</h2><?php foreach ($faq as $item): ?><article class="faq"><h3><?= $h($item['q']) ?></h3><p><?= $h($item['a']) ?></p></article><?php endforeach; ?></section>
<section><h2>Explore more learning locations</h2><div class="other"><?php foreach ($locations as $otherSlug => $otherLocation): if ($otherSlug === $slug || $otherLocation['region'] !== $location['region']) continue; ?><a href="/locations/<?= $h($otherSlug) ?>"><?= $h($otherLocation['name']) ?></a><?php endforeach; ?></div><p style="margin-top:18px"><a href="/locations">View all TCM One learning locations →</a></p></section></main>
<footer class="foot">© <?= date('Y') ?> TCM One · Online technology education.<nav aria-label="Footer"><a href="/courses">Courses</a><a href="/course-information">Fees &amp; course information</a><a href="/internship-placement-policy">Internship &amp; placement policy</a><a href="/contact">Contact</a></nav></footer></div></body></html>
