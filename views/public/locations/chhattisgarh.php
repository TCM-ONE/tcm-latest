<?php
$h = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'WebPage', '@id' => $canonical . '#webpage', 'url' => $canonical, 'name' => $title, 'description' => $description, 'inLanguage' => 'en-IN', 'about' => ['@type' => 'Thing', 'name' => 'Online technology courses in Chhattisgarh'], 'publisher' => ['@id' => $appUrl . '/#organization']],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $appUrl . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Learning Locations', 'item' => $appUrl . '/locations'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Chhattisgarh', 'item' => $canonical],
        ]],
    ],
];
?>
<!doctype html>
<html lang="en-IN">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $h($title) ?></title><meta name="description" content="<?= $h($description) ?>">
  <meta name="robots" content="index,follow,max-image-preview:large"><link rel="canonical" href="<?= $h($canonical) ?>">
  <link rel="alternate" hreflang="en-IN" href="<?= $h($canonical) ?>"><link rel="alternate" hreflang="x-default" href="<?= $h($canonical) ?>">
  <meta property="og:type" content="website"><meta property="og:site_name" content="TCM One"><meta property="og:url" content="<?= $h($canonical) ?>"><meta property="og:title" content="<?= $h($title) ?>"><meta property="og:description" content="<?= $h($description) ?>"><meta property="og:image" content="<?= $h($ogImage) ?>"><meta property="og:locale" content="en_IN">
  <meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="<?= $h($title) ?>"><meta name="twitter:description" content="<?= $h($description) ?>"><meta name="twitter:image" content="<?= $h($ogImage) ?>">
  <meta name="theme-color" content="#101b2c"><link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
  <style>
    :root{--ink:#132238;--muted:#536477;--line:#dce4e9;--paper:#f8f7f4;--accent:#a41f2d}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:16px/1.68 Inter,Arial,sans-serif}a{color:#125d4a}a:hover{text-decoration-thickness:2px}.skip{position:absolute;left:-9999px}.skip:focus{left:16px;top:16px;background:white;padding:12px;z-index:2}.top{padding:18px max(24px,calc((100% - 1120px)/2));display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--line);background:white}.brand{font-size:20px;font-weight:800;text-decoration:none;color:var(--ink)}.top nav{display:flex;gap:22px;flex-wrap:wrap}.top nav a{text-decoration:none;font-size:14px;font-weight:600}.wrap{max-width:1000px;margin:auto;padding:0 24px}.crumb{font-size:14px;color:var(--muted);padding-top:28px}.crumb a{color:inherit}.hero{padding:44px 0 48px}.eyebrow{text-transform:uppercase;letter-spacing:.12em;font-size:12px;font-weight:800;color:#36735e}.hero h1{font:clamp(38px,6vw,64px)/1.05 Georgia,serif;letter-spacing:-.035em;max-width:850px;margin:14px 0 20px}.hero p{font-size:19px;max-width:790px;color:var(--muted);margin:0}.actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:24px}.btn{display:inline-block;padding:12px 18px;border-radius:8px;background:var(--ink);color:white;text-decoration:none;font-weight:700}.btn.alt{background:white;color:var(--ink);border:1px solid var(--line)}main section{border-top:1px solid var(--line);padding:34px 0}h2{font:30px/1.2 Georgia,serif;letter-spacing:-.02em;margin:0 0 14px}p{margin:0 0 14px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin:20px 0}.card{padding:22px;background:#fff;border:1px solid var(--line);border-radius:12px}.card h3{margin:0 0 8px;font-size:18px}.card p{font-size:14px;color:var(--muted);margin:0 0 12px}.note{padding:22px;background:#eef2eb;border-radius:14px;margin:18px 0}.cities{display:flex;gap:10px;flex-wrap:wrap}.cities a{padding:8px 12px;border:1px solid var(--line);border-radius:99px;background:#fff;text-decoration:none}.foot{padding:28px 0 50px;color:var(--muted);font-size:14px}.foot nav{display:flex;gap:18px;flex-wrap:wrap;margin-top:12px}@media(max-width:700px){.top{align-items:flex-start;gap:12px;flex-direction:column}.grid{grid-template-columns:1fr}.hero{padding:34px 0}.hero p{font-size:17px}}
  </style>
</head>
<body><script>(function(){if(/^\/tcm(?:\/|$)/i.test(window.location.pathname)){document.addEventListener('click',function(e){var a=e.target&&e.target.closest?e.target.closest('a'):null;if(!a)return;var h=a.getAttribute('href');if(h&&h.charAt(0)==='/'&&h.indexOf('//')!==0&&h.indexOf('/tcm')!==0){e.preventDefault();window.location.href='/tcm'+(h==='/'?'':h);}},false);}})();</script><a class="skip" href="#main">Skip to content</a>
<header class="top"><a class="brand" href="/" aria-label="TCM One home">TCM One</a><nav aria-label="Main navigation"><a href="/courses">Courses</a><a href="/workshops">Workshops</a><a href="/locations">Locations</a><a href="/partners">Partners</a><a href="/contact">Contact</a></nav></header>
<div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a> / <a href="/locations">Learning locations</a> / Chhattisgarh</nav>
<main id="main"><section class="hero" style="border:0"><div class="eyebrow">Live online learning · Chhattisgarh</div><h1>Online coding courses for learners across Chhattisgarh</h1><p>Join TCM One’s live online classes from Raipur, Bilaspur, Durg–Bhilai and other cities in the state. Compare Full Stack and frontend development, Python, data analytics, AI and DSA courses by curriculum, schedule and project work.</p><div class="actions"><a class="btn" href="/courses">Explore TCM One courses</a><a class="btn alt" href="/contact">Ask about a cohort</a><?php if (!empty($diwaliOfferActive)): ?><a class="btn alt" href="/diwali-offer-2026">Diwali 2026 course offers</a><?php endif; ?></div></section>
<section><h2>Choose a learning path that fits</h2><p>TCM One programmes are delivered online, so learners can join from across Chhattisgarh without travelling to a TCM classroom. Review each course page for current fees, prerequisites, session timings and delivery details; programmes and schedules can change between cohorts.</p><div class="grid"><article class="card"><h3>Web development &amp; Full Stack</h3><p>Explore frontend, backend and application-building courses with guided practical work.</p><a href="/courses/full-stack-web-development">View Full Stack course →</a></article><article class="card"><h3>Data analytics</h3><p>Compare analytics training and tools covered in the current course outline.</p><a href="/courses/data-analytics-with-excel-sql-power-bi-python">View Data Analytics course →</a></article><article class="card"><h3>AI &amp; Machine Learning</h3><p>See the curriculum and prerequisites for introductory AI learning.</p><a href="/courses/ai-machine-learning-fundamentals">View AI course →</a></article><article class="card"><h3>DSA &amp; problem solving</h3><p>Review structured practice in data structures, algorithms and problem solving.</p><a href="/courses/dsa-problem-solving-java">View DSA course →</a></article></div></section>
<section id="ai-training" aria-labelledby="ai-training-title">
  <h2 id="ai-training-title">Live online AI and machine learning training in Chhattisgarh</h2>
  <p>Join instructor-led training remotely from Raipur, Bilaspur, Durg–Bhilai or elsewhere in Chhattisgarh. Choose a course based on what you want to build and how much Python you know.</p>
  <div class="grid">
    <article class="card">
      <h3>AI &amp; Machine Learning Fundamentals</h3>
      <p>Learn to prepare data, train your first prediction model and check how well it works. The syllabus includes a linear regression exercise and a model-training capstone.</p>
      <a href="<?= $h(base_url('/courses/ai-machine-learning-fundamentals')) ?>">View machine learning syllabus and fee</a>
    </article>
    <article class="card">
      <h3>Prompt Engineering &amp; Generative AI</h3>
      <p>Practise giving AI tools clear instructions for research, writing and structured outputs. Compare prompt examples and review the outputs against your goal.</p>
      <a href="<?= $h(base_url('/courses/prompt-engineering-generative-ai')) ?>">View Generative AI syllabus and fee</a>
    </article>
    <article class="card">
      <h3>Python for AI &amp; ML</h3>
      <p>Build your Python foundation before training models. Practise working with arrays, tables and charts using NumPy, pandas and Matplotlib.</p>
      <a href="<?= $h(base_url('/courses/python-for-ai-ml')) ?>">View Python syllabus and fee</a>
    </article>
    <article class="card">
      <h3>Which AI course should I start with?</h3>
      <p>Choose prompt engineering for work with AI assistants, Python if you are new to programming, or machine learning fundamentals if your goal is to train and evaluate models.</p>
      <a href="<?= $h(base_url('/courses/tracks/ai-automation')) ?>">Compare all AI &amp; Automation courses</a>
    </article>
  </div>
  <p>The course pages list the current fees, duration and completion requirements. Ask admissions about the next live batch in IST, instruction in English or Hindi, and the feedback included with your course.</p>
  <a href="<?= $h(base_url('/contact')) ?>">Ask about AI batch timings</a>
</section>
<section><h2>Online technology learning across the state</h2><p>Whether you are studying in Raipur, Bilaspur, Durg, Bhilai or another part of Chhattisgarh, the online format makes TCM One’s scheduled cohorts accessible remotely. TCM One is based in Waraseoni, Madhya Pradesh; it does not currently claim a physical campus in Chhattisgarh. The Bilaspur campus is listed as upcoming.</p><div class="cities" aria-label="Chhattisgarh learning locations"><a href="/locations/bilaspur">Bilaspur</a><a href="/locations/raipur">Raipur</a><a href="/locations/durg">Durg &amp; Bhilai</a></div><p style="margin-top:16px">Read the local details for <a href="/locations/bilaspur">Bilaspur learners</a>, <a href="/locations/raipur">Raipur learners</a> and <a href="/locations/durg">Durg–Bhilai learners</a>.</p></section>
<section><h2>Looking for classroom computer courses in Bilaspur?</h2><div class="note"><p><strong>JMK Computer Education Centre</strong> is listed on TCM One as an institutional partner in Ashok Nagar, Sarkanda, Bilaspur. Its partner profile lists local classroom programmes including ADCA, PGDCA, Tally Advanced, programming, typing, computer operator exam preparation, and spoken and legal English.</p><p>JMK’s local courses are separate from TCM One’s online courses. Contact JMK directly through its profile to confirm current batches, eligibility, fees and in-person availability. TCM One does not certify or guarantee outcomes for partner courses.</p><a href="/partners/jmk-computer-education-center">See JMK’s Bilaspur partner profile, courses, map and contact details →</a></div></section>
<section>
  <h2>What to check before joining a live online course</h2>
  <p><strong>New to coding?</strong> Start with <a href="/courses/python-programming-automation">Python Programming &amp; Automation</a> if you want to learn to write scripts. Choose <a href="/courses/full-stack-web-development">Full Stack Web Development (MERN)</a> if your goal is to build and deploy a web app.</p>
  <p><strong>How do live classes and fees work?</strong> Ask admissions for the batch schedule in IST, teaching language, and what happens if you miss a class. Review the fee in INR and check the <a href="/course-information">course delivery and fee policy</a> before enrolling.</p>
  <p>Compare the <a href="/locations">online learning locations across India</a> or <a href="/contact">ask admissions about a course</a>.</p>
</section></main>
<footer class="foot">© <?= date('Y') ?> TCM One · Online technology education.<nav aria-label="Footer"><a href="/courses">Courses</a><a href="/partners">Partners</a><a href="/course-information">Fees &amp; course information</a><a href="/contact">Contact</a></nav></footer></div></body></html>
