<?php
$h = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$locationItems = [];
$locationsByRegion = [];
foreach ($locations as $slug => $location) {
    $locationsByRegion[$location['region']][$slug] = $location;
    $locationItems[] = [
        '@type' => 'ListItem',
        'position' => count($locationItems) + 1,
        'name' => 'Online coding classes in ' . $location['name'],
        'url' => $appUrl . '/locations/' . $slug,
    ];
}
ksort($locationsByRegion, SORT_NATURAL | SORT_FLAG_CASE);
$schema = ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $title, 'url' => $canonical, 'description' => $description, 'publisher' => ['@type' => 'EducationalOrganization', 'name' => 'TCM One', 'url' => $appUrl], 'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $locationItems]];
?>
<!doctype html><html lang="en-IN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $h($title) ?></title><meta name="description" content="<?= $h($description) ?>"><meta name="robots" content="index,follow,max-image-preview:large"><link rel="canonical" href="<?= $h($canonical) ?>"><link rel="alternate" hreflang="en-IN" href="<?= $h($canonical) ?>"><link rel="alternate" hreflang="x-default" href="<?= $h($canonical) ?>"><meta property="og:type" content="website"><meta property="og:site_name" content="TCM One"><meta property="og:url" content="<?= $h($canonical) ?>"><meta property="og:title" content="<?= $h($title) ?>"><meta property="og:description" content="<?= $h($description) ?>"><meta property="og:image" content="<?= $h($appUrl . '/assets/tcm-og-share.png') ?>"><meta name="twitter:card" content="summary_large_image"><script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script><style>
:root{--ink:#132238;--muted:#536477;--line:#dce4e9;--paper:#f8f7f4}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:16px/1.65 Inter,Arial,sans-serif}a{color:#125d4a}.top{padding:18px max(24px,calc((100% - 1120px)/2));display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--line);background:white}.brand{font-size:20px;font-weight:800;text-decoration:none;color:var(--ink)}.top nav{display:flex;gap:22px;flex-wrap:wrap}.top nav a{text-decoration:none;font-size:14px;font-weight:600}.wrap{max-width:1000px;margin:auto;padding:0 24px}.crumb{font-size:14px;color:var(--muted);padding-top:28px}.hero{padding:48px 0}.eyebrow{text-transform:uppercase;letter-spacing:.12em;font-size:12px;font-weight:800;color:#36735e}.hero h1{font:clamp(38px,6vw,64px)/1.05 Georgia,serif;letter-spacing:-.035em;max-width:850px;margin:14px 0 20px}.hero p{font-size:19px;max-width:760px;color:var(--muted);margin:0}.location-links{display:flex;flex-wrap:wrap;gap:8px 24px;padding-left:22px;margin:0 0 26px}.foot{padding:28px 0 50px;color:var(--muted);font-size:14px}@media(max-width:700px){.top{align-items:flex-start;gap:12px;flex-direction:column}.hero{padding:36px 0}}
</style></head><body><script>(function(){if(/^\/tcm(?:\/|$)/i.test(window.location.pathname)){document.addEventListener('click',function(e){var a=e.target&&e.target.closest?e.target.closest('a'):null;if(!a)return;var h=a.getAttribute('href');if(h&&h.charAt(0)==='/'&&h.indexOf('//')!==0&&h.indexOf('/tcm')!==0){e.preventDefault();window.location.href='/tcm'+(h==='/'?'':h);}},false);}})();</script><header class="top"><a class="brand" href="/">TCM One</a><nav aria-label="Main navigation"><a href="/courses">Courses</a><a href="/workshops">Workshops</a><a href="/locations">Locations</a><a href="/about">About</a><a href="/contact">Contact</a></nav></header><div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a> / Learning locations</nav><main><section class="hero"><div class="eyebrow">Live online programmes · India</div><h1>Learn technology skills from your city</h1><p>TCM One’s instructor-led online programmes are accessible to learners across India. Browse city guides by state or region. If your city is not listed, you can still compare the live online courses and ask admissions about the next cohort.</p></section><section aria-labelledby="india-locations">
  <h2 id="india-locations">Browse learning locations by state or region</h2>
  <?php foreach ($locationsByRegion as $region => $regionalLocations): ?>
    <h3><?= $h($region) ?></h3>
    <ul class="location-links">
      <?php foreach ($regionalLocations as $slug => $location): ?>
        <li><a href="<?= $h(base_url('/locations/' . $slug)) ?>"><?= $h($location['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endforeach; ?>
</section><section><h2>What is available?</h2><p>Explore Full Stack and web development, Python, AI and automation, data analytics, cloud and career foundations. Delivery is online unless a course page says otherwise. TCM One is based in Waraseoni, Madhya Pradesh; the Bilaspur campus is listed as upcoming, so please contact the team to confirm any in-person availability.</p><p><a href="/courses">See all courses</a> · <a href="/workshops">Browse workshops</a> · <a href="/contact">Contact admissions</a></p></section></main><footer class="foot">© <?= date('Y') ?> TCM One · Online technology education.</footer></div></body></html>
