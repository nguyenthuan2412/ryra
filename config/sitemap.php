<?php

use Ryra\Core\SEOTool\Sitemap\Frequency;

$base = rtrim((string) env('APP_URL'), '/');
$lastmod = time();

return [
    'dir_name' => storage_path(join_paths('public', 'sitemap.xml')),

    'max_urls' => 5000,

    'pretty' => false,

    'urls' => [
        [
            'loc' => $base . '/',
            'changefreq' => Frequency::WEEKLY,
            'priority' => 1.0,
            'lastmod' => $lastmod,
        ],
        [
            'loc' => $base . '/features',
            'changefreq' => Frequency::MONTHLY,
            'priority' => 0.9,
            'lastmod' => $lastmod,
        ],
        [
            'loc' => $base . '/guide',
            'changefreq' => Frequency::MONTHLY,
            'priority' => 0.9,
            'lastmod' => $lastmod,
        ],
        [
            'loc' => $base . '/templates',
            'changefreq' => Frequency::MONTHLY,
            'priority' => 0.8,
            'lastmod' => $lastmod,
        ],
        [
            'loc' => $base . '/about',
            'changefreq' => Frequency::MONTHLY,
            'priority' => 0.7,
            'lastmod' => $lastmod,
        ],
        [
            'loc' => $base . '/register',
            'changefreq' => Frequency::MONTHLY,
            'priority' => 0.6,
            'lastmod' => $lastmod,
        ],
        [
            'loc' => $base . '/login',
            'changefreq' => Frequency::MONTHLY,
            'priority' => 0.4,
            'lastmod' => $lastmod,
        ],
    ],

    'dynamic' => [],
];
