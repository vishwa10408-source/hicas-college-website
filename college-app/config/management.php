<?php

/*
| College management, shown at the top of the About page.
| Source: the college's official "About the Trust" page (see 'source' below).
| Names are spelled exactly as on that page, in the same order.
| 'role' is filled ONLY when the official page states it; null = the page gives no title,
| so none is shown (do not invent one). 'text' summarises what the official page says.
| Photos: web-sized copies of public/assets/hindusthan_images/*.png (originals kept).
*/

return [
    'trust' => 'Hindusthan Educational and Charitable Trust',
    'trust_founded' => 1992,
    'source' => 'https://hicas.ac.in/about-trust.html',

    'members' => [
        [
            'name' => 'Shri. T.S.R. Khannaiyann',
            'role' => 'Chairman',
            'text' => 'Laid the foundation of the Hindusthan Educational and Charitable Trust in 1992 and guides, channelises and monitors the Trust.',
            'photo' => 'assets/images/management/khannaiyann.webp',
        ],
        [
            'name' => 'Smt. T.R.K Sarasuwathi',
            'role' => null,
            'text' => 'Promotes welfare schemes, scholarships and eco-friendly initiatives across the institutions.',
            'photo' => 'assets/images/management/sarasuwathi.webp',
        ],
        [
            'name' => 'Dr. K. Priya',
            'role' => 'Executive Trustee & Secretary',
            'text' => 'Plays an active role in the day-to-day management of the institutions.',
            'photo' => 'assets/images/management/priya.webp',
        ],
        [
            'name' => 'Er. K. Sakthivel',
            'role' => null,
            'text' => 'A young administrator and engineer working for the growth of youth education.',
            'photo' => 'assets/images/management/sakthivel.webp',
        ],
    ],
];
