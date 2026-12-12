<?php

/*
| "Our Rankings & Recognition" strip on the home page (partials/rankings-marquee.blade.php).
| Source: the Hindusthan Educational Institutions website (see 'source'), same order and wording.
| These are group-level recognitions of the Hindusthan institutions, not of the IT department alone.
| Logos: web-sized copies in public/assets/images/rankings/, downloaded from that site.
*/

return [
    'title' => 'Our Rankings & Recognition',
    'group' => 'Hindusthan Educational Institutions',
    'source' => 'https://www.hindusthan.net/',

    'items' => [
        ['label' => 'NAAC A++', 'text' => 'Accredited Institutions', 'logo' => 'assets/images/rankings/naac.webp', 'alt' => 'NAAC A++ accreditation emblem', 'w' => 250, 'h' => 160],
        ['label' => 'NIRF Ranked', 'text' => 'Top Engineering College', 'logo' => 'assets/images/rankings/nirf.webp', 'alt' => 'NIRF logo, under 150 band', 'w' => 188, 'h' => 141],
        ['label' => 'ISO 9001:2015', 'text' => 'Certified Institutions', 'logo' => 'assets/images/rankings/iso.webp', 'alt' => 'ISO 9001:2015 logo', 'w' => 175, 'h' => 160],
        ['label' => 'Top Rated', 'text' => 'Rated by Education World', 'logo' => 'assets/images/rankings/innovation.webp', 'alt' => "Institution's Innovation Council logo", 'w' => 295, 'h' => 124],
        ['label' => '25 years', 'text' => 'Legacy of Education', 'logo' => 'assets/images/rankings/25-years.webp', 'alt' => '25+ years of academic excellence emblem', 'w' => 180, 'h' => 160],
    ],
];
