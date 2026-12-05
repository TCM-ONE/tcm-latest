<?php

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

use TCM\Core\Database;
use TCM\Core\WorkshopData;
use TCM\Services\DiwaliOffer;

$appUrl = rtrim((string) config('app.url', 'https://thecodemunk.in'), '/');

$urls = [
    ['loc' => '/',                      'changefreq' => 'weekly',  'priority' => '1.0'],
    ['loc' => '/learn',                 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => '/learn/interview-preparation', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/learn/python',          'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/learn/html',            'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/learn/css',             'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/learn/scss',            'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/learn/bootstrap',       'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/learn/java',            'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/learn/spring-boot',     'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/learn/github-cicd',      'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations',              'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => '/locations/chhattisgarh',  'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => '/locations/bengaluru',     'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/mumbai',        'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/delhi-ncr',     'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/hyderabad',     'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/pune',          'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/chennai',       'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/kolkata',       'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/ahmedabad',     'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/bilaspur',      'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/nagpur',        'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/balaghat',      'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/raipur',        'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/locations/durg',          'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/courses',                'changefreq' => 'weekly',  'priority' => '0.9'],
    ['loc' => '/online-coding-courses-usa', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/online-coding-courses-usa/python', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/online-coding-courses-usa/data-analysis', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/online-coding-courses-usa/ai-machine-learning', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/online-coding-courses-usa/web-development', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/courses/tracks/web-mobile-development', 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['loc' => '/courses/tracks/programming-foundations', 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['loc' => '/courses/tracks/ai-automation', 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['loc' => '/courses/tracks/data-analytics', 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['loc' => '/courses/tracks/cloud-devops', 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['loc' => '/courses/tracks/career-dsa', 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['loc' => '/courses/tracks/design-business', 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['loc' => '/workshops',              'changefreq' => 'weekly',  'priority' => '0.9'],
    ['loc' => '/tech-updates',           'changefreq' => 'daily',   'priority' => '0.8'],
    ['loc' => '/for-institutions',       'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => '/partners',               'changefreq' => 'weekly',  'priority' => '0.7'],
    ['loc' => '/about',                  'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/contact',                'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/learners-reviews.html',  'changefreq' => 'weekly',  'priority' => '0.6'],
    ['loc' => '/community.html',         'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => '/partner-policy',    'changefreq' => 'yearly',  'priority' => '0.4'],
    ['loc' => '/privacy',           'changefreq' => 'yearly',  'priority' => '0.3'],
    ['loc' => '/terms',             'changefreq' => 'yearly',  'priority' => '0.3'],
    ['loc' => '/refund-policy', 'changefreq' => 'yearly', 'priority' => '0.3'],
    ['loc' => '/internship-placement-policy', 'changefreq' => 'yearly', 'priority' => '0.3'],
    ['loc' => '/certificate-policy', 'changefreq' => 'yearly', 'priority' => '0.3'],
    ['loc' => '/course-information', 'changefreq' => 'monthly', 'priority' => '0.5'],
    ['loc' => '/sitemap',           'changefreq' => 'monthly', 'priority' => '0.3'],
];

if (DiwaliOffer::isActive()) {
    $urls[] = ['loc' => '/diwali-offer-2026', 'changefreq' => 'daily', 'priority' => '0.9'];
}

// Published Courses from DB (Single source of truth)
try {
    $courses = Database::all("SELECT slug, updated_at FROM courses WHERE status = 'published' ORDER BY id ASC");
    foreach ($courses as $c) {
        $slug = (string) ($c['slug'] ?? '');
        if ($slug === '') continue;
        $mod = substr((string) ($c['updated_at'] ?? ''), 0, 10);
        $urls[] = [
            'loc' => '/courses/' . rawurlencode($slug),
            'lastmod' => $mod,
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];
    }
} catch (Throwable) {
    // Graceful fallback if database connection is temporarily unavailable
}

// Public institution profiles
try {
    $partners = Database::all("SELECT slug, updated_at FROM partners WHERE status='active' AND public_status='published' ORDER BY display_name");
    foreach ($partners as $partner) {
        $slug = (string) ($partner['slug'] ?? '');
        if ($slug === '') continue;
        $mod = substr((string) ($partner['updated_at'] ?? ''), 0, 10);
        $urls[] = [
            'loc' => '/partners/' . rawurlencode($slug),
            'lastmod' => $mod,
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ];
    }
} catch (Throwable) {
    // Keep the static sitemap URLs available if partner tables are unavailable.
}

// Live Workshops from WorkshopData
try {
    $workshops = WorkshopData::all();
    foreach ($workshops as $w) {
        $slug = (string) ($w['slug'] ?? '');
        if ($slug === '') continue;
        $urls[] = [
            'loc' => '/workshops/' . rawurlencode($slug),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];
    }
} catch (Throwable) {
    // Graceful fallback
}

// Published Blog & Tech Updates from DB ("blogs bhi seo hone chahiye")
try {
    $posts = Database::all("SELECT slug, published_at, updated_at FROM posts WHERE status = 'published' ORDER BY published_at DESC");
    foreach ($posts as $p) {
        $slug = (string) ($p['slug'] ?? '');
        if ($slug === '') continue;
        $timestamp = $p['updated_at'] ?: $p['published_at'] ?: '';
        $mod = substr((string) $timestamp, 0, 10);
        $urls[] = [
            'loc' => '/tech-updates/' . rawurlencode($slug),
            'lastmod' => $mod,
            'changefreq' => 'monthly',
            'priority' => '0.7',
        ];
    }
} catch (Throwable) {
    // Graceful fallback
}

if (!headers_sent()) {
    header('Content-Type: application/xml; charset=UTF-8');
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($urls as $url) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($appUrl . $url['loc'], ENT_XML1) . "</loc>\n";
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/D', $url['lastmod'] ?? '') === 1) {
        echo '    <lastmod>' . $url['lastmod'] . "</lastmod>\n";
    }
    echo '    <changefreq>' . htmlspecialchars((string) $url['changefreq'], ENT_XML1) . "</changefreq>\n";
    echo '    <priority>' . htmlspecialchars((string) $url['priority'], ENT_XML1) . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
