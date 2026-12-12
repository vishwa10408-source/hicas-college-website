<?php

/*
| College management, shown at the top of the About page.
| Source: the college's official "About the Trust" page (see 'source' below).
| Names are spelled exactly as on that page, in the same order.
| 'role' is filled ONLY when the official page states it (in the text or in the photo caption);
| null = the page gives no title, so none is shown (do not invent one). 'text' summarises what the official page says.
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
            'role' => 'Managing Trustee',
            'text' => 'Hailing from an agricultural family, she grew into a dynamic woman under the guidance and encouragement of her grandmother, and stood by her husband, Shri. T.S.R. Khannaiyann, as a pillar of support and strength in serving a greater purpose. Giving back to society has been her constant practice: she has initiated many eco-friendly projects, introduced welfare schemes for employees and created programmes that help rural and underprivileged communities raise their educational standards. She was instrumental in providing scholarships to needy students from economically weaker sections, and has extended her services to adopting primary schools and health care centres to improve their quality of service. Overcoming many hardships, she has left a lasting mark on the many institutions now under her guidance.',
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
            'role' => 'Trustee',
            'text' => 'An engineering graduate and the son of Shri. T.S.R. Khannaiyann, he has emerged as an outstanding young administrator and one of the dynamic forces behind the expansion of the institutions. By involving himself in the administration of the group\'s educational institutions, he has created a revolution in youth education. An enthusiastic and energetic engineer, he has played a major role in their development and contributed to their success by motivating young people to take part in every aspect of their functioning, ensuring phenomenal growth.',
            'photo' => 'assets/images/management/sakthivel.webp',
        ],
    ],
];
