<?php

/*
|--------------------------------------------------------------------------
| Department photo gallery
|--------------------------------------------------------------------------
| Two separate EVENT ALBUMS, never mixed:
|   'hilaricas' - HiLARICAS cultural fest   (Gallery page section + popup on /hilaricas)
|   'spyder'    - SPYDER technical symposium (Gallery page section + popup on /spyder)
| To add an event photo later, append one line to the right album (genuine photos only):
|   ['year' => 2027, 'caption' => 'What the photo shows',
|    'image' => ['sm' => 'assets/images/spyder/x-sm.webp', 'lg' => 'assets/images/spyder/x-lg.webp', 'w' => 760, 'h' => 507]],
| 'sm' = thumbnail, 'lg' = full-size view; w/h = thumbnail size in pixels. 'year' may be null.
|
| SPYDER photos: from the department's SPYDER event website
| (https://www.itspyder.in/gallery.html), resized for the web.
| HiLARICAS photos: the official organising-team photos (https://www.hilaricas.com/team.html),
| two frames of the official promo video and the official 2026 poster - files that the
| HiLARICAS page already uses, so nothing is stored twice.
|
| The Gallery page also shows the achievement photos from
| config/achievements.php, so a photo is listed only once.
|
| 'categories' are the filter buttons on the Gallery page, in order. A button
| appears only when at least one photo belongs to it - never an empty filter.
| Achievement photos are sorted into these categories by 'achievement_map'.
|
| To add an album (workshops, seminars, guest lectures...), add genuine photos
| to 'photos' with one of the category keys, for example:
|   ['category' => 'workshops', 'date' => '2026-08-20', 'event' => 'Cloud workshop',
|    'caption' => 'Students during the hands-on session',
|    'image' => ['sm' => 'assets/images/gallery/cloud-sm.webp',
|                'lg' => 'assets/images/gallery/cloud-lg.webp', 'w' => 760, 'h' => 507]],
*/

return [

    'source_url' => 'https://www.itspyder.in/gallery.html',

    'categories' => [
        'spyder' => 'SPYDER Events',
        'technical' => 'Technical Events',
        'workshops' => 'Workshops & Seminars',
        'celebrations' => 'Celebrations',
        'student' => 'Student Activities',
        'campus' => 'Campus',
    ],

    // achievement category (config/achievements.php) => gallery category
    'achievement_map' => [
        'technical' => 'technical',
        'projects' => 'student',
        'sports' => 'student',
        'department' => 'celebrations',
        'cultural' => 'celebrations',
    ],

    // other genuine photos ('date' and 'event' are optional)
    'photos' => [
        ['category' => 'campus', 'caption' => 'The college campus from above', 'image' => ['sm' => 'assets/images/site/campus-aerial.jpg', 'lg' => 'assets/images/site/campus-aerial.jpg', 'w' => 1080, 'h' => 720]],
        ['category' => 'campus', 'caption' => 'Campus building, Hindusthan College of Arts & Science', 'image' => ['sm' => 'assets/images/site/campus-building.jpg', 'lg' => 'assets/images/site/campus-building.jpg', 'w' => 1080, 'h' => 720]],
        ['category' => 'campus', 'caption' => 'A session in the college seminar hall', 'image' => ['sm' => 'assets/images/site/seminar-hall.jpg', 'lg' => 'assets/images/site/seminar-hall.jpg', 'w' => 1400, 'h' => 933]],
        ['category' => 'campus', 'caption' => 'Graduation day at the college', 'image' => ['sm' => 'assets/images/site/graduation.jpg', 'lg' => 'assets/images/site/graduation.jpg', 'w' => 1400, 'h' => 1050]],
    ],

    'hilaricas' => [
        ['year' => 2026, 'caption' => 'HiLARICAS 2026: the official fest poster', 'image' => ['sm' => 'assets/images/site/hilaricas-2026.jpg', 'lg' => 'assets/images/site/hilaricas-2026.jpg', 'w' => 1200, 'h' => 848]],
        ['year' => 2026, 'caption' => 'HiLARICAS 2026: the student organising team', 'image' => ['sm' => 'assets/images/hilaricas/teams/team-2026-sm.webp', 'lg' => 'assets/images/hilaricas/teams/team-2026-lg.webp', 'w' => 800, 'h' => 600]],
        ['year' => null, 'caption' => 'HiLARICAS: a group dance performance on stage (official promo video)', 'image' => ['sm' => 'assets/images/hilaricas/stage-dance-sm.webp', 'lg' => 'assets/images/hilaricas/stage-dance-lg.webp', 'w' => 800, 'h' => 450]],
        ['year' => null, 'caption' => 'HiLARICAS: the crowd at the fest (official promo video)', 'image' => ['sm' => 'assets/images/hilaricas/crowd-sm.webp', 'lg' => 'assets/images/hilaricas/crowd-lg.webp', 'w' => 800, 'h' => 450]],
        ['year' => 2025, 'caption' => 'HiLARICAS 2025: the student organising team', 'image' => ['sm' => 'assets/images/hilaricas/teams/team-2025-sm.webp', 'lg' => 'assets/images/hilaricas/teams/team-2025-lg.webp', 'w' => 800, 'h' => 534]],
        ['year' => 2024, 'caption' => 'HiLARICAS 2024: the student organising team', 'image' => ['sm' => 'assets/images/hilaricas/teams/team-2024-sm.webp', 'lg' => 'assets/images/hilaricas/teams/team-2024-lg.webp', 'w' => 800, 'h' => 429]],
        ['year' => 2023, 'caption' => 'HiLARICAS 2023: the student organising team', 'image' => ['sm' => 'assets/images/hilaricas/teams/team-2023-sm.webp', 'lg' => 'assets/images/hilaricas/teams/team-2023-lg.webp', 'w' => 800, 'h' => 400]],
        ['year' => 2020, 'caption' => 'HiLARICAS 2020: the student organising team', 'image' => ['sm' => 'assets/images/hilaricas/teams/team-2020-sm.webp', 'lg' => 'assets/images/hilaricas/teams/team-2020-lg.webp', 'w' => 800, 'h' => 600]],
        ['year' => 2019, 'caption' => 'HiLARICAS 2019: the student organising team', 'image' => ['sm' => 'assets/images/hilaricas/teams/team-2019-sm.webp', 'lg' => 'assets/images/hilaricas/teams/team-2019-lg.webp', 'w' => 800, 'h' => 533]],
    ],

    'spyder' => [
        ['year' => 2026, 'caption' => 'SPYDER 2026: organisers, winners and guests on stage', 'image' => ['sm' => 'assets/images/spyder/spyder-2026-stage-sm.webp', 'lg' => 'assets/images/spyder/spyder-2026-stage-lg.webp', 'w' => 760, 'h' => 570]],
        ['year' => 2026, 'caption' => 'SPYDER 2026: participants, volunteers and faculty together', 'image' => ['sm' => 'assets/images/spyder/spyder-2026-group-sm.webp', 'lg' => 'assets/images/spyder/spyder-2026-group-lg.webp', 'w' => 760, 'h' => 428]],
        ['year' => 2026, 'caption' => 'SPYDER 2026: the closing ceremony', 'image' => ['sm' => 'assets/images/spyder/spyder-2026-ceremony-sm.webp', 'lg' => 'assets/images/spyder/spyder-2026-ceremony-lg.webp', 'w' => 760, 'h' => 570]],
        ['year' => 2025, 'caption' => 'SPYDER 2025: guests on the dais with the student organisers', 'image' => ['sm' => 'assets/images/spyder/spyder-2025-dais-sm.webp', 'lg' => 'assets/images/spyder/spyder-2025-dais-lg.webp', 'w' => 760, 'h' => 506]],
        ['year' => 2025, 'caption' => 'SPYDER 2025: the student volunteer team', 'image' => ['sm' => 'assets/images/spyder/spyder-2025-volunteers-sm.webp', 'lg' => 'assets/images/spyder/spyder-2025-volunteers-lg.webp', 'w' => 760, 'h' => 506]],
        ['year' => 2025, 'caption' => 'SPYDER 2025: participants and faculty, group photo', 'image' => ['sm' => 'assets/images/spyder/spyder-2025-group-sm.webp', 'lg' => 'assets/images/spyder/spyder-2025-group-lg.webp', 'w' => 760, 'h' => 506]],
        ['year' => 2024, 'caption' => 'SPYDER 2024: organisers with the trophies', 'image' => ['sm' => 'assets/images/spyder/spyder-2024-stage-sm.webp', 'lg' => 'assets/images/spyder/spyder-2024-stage-lg.webp', 'w' => 760, 'h' => 507]],
        ['year' => 2024, 'caption' => 'SPYDER 2024: the SPYDER website development team honoured on stage', 'image' => ['sm' => 'assets/images/spyder/spyder-2024-webteam-sm.webp', 'lg' => 'assets/images/spyder/spyder-2024-webteam-lg.webp', 'w' => 760, 'h' => 570]],
        ['year' => 2024, 'caption' => 'SPYDER 2024: participants and faculty, group photo', 'image' => ['sm' => 'assets/images/spyder/spyder-2024-group-sm.webp', 'lg' => 'assets/images/spyder/spyder-2024-group-lg.webp', 'w' => 760, 'h' => 507]],
        ['year' => 2023, 'caption' => 'SPYDER 2023: organisers and faculty on stage', 'image' => ['sm' => 'assets/images/spyder/spyder-2023-stage-sm.webp', 'lg' => 'assets/images/spyder/spyder-2023-stage-lg.webp', 'w' => 760, 'h' => 507]],
        ['year' => 2023, 'caption' => 'SPYDER 2023: the organising team', 'image' => ['sm' => 'assets/images/spyder/spyder-2023-team-sm.webp', 'lg' => 'assets/images/spyder/spyder-2023-team-lg.webp', 'w' => 760, 'h' => 451]],
        ['year' => 2023, 'caption' => 'SPYDER 2023: release on stage with the chief guest', 'image' => ['sm' => 'assets/images/spyder/spyder-2023-release-sm.webp', 'lg' => 'assets/images/spyder/spyder-2023-release-lg.webp', 'w' => 720, 'h' => 621]],
        ['year' => 2021, 'caption' => 'SPYDER inauguration: lighting the traditional lamp', 'image' => ['sm' => 'assets/images/spyder/spyder-lamp-lighting-sm.webp', 'lg' => 'assets/images/spyder/spyder-lamp-lighting-lg.webp', 'w' => 540, 'h' => 760]],
        ['year' => 2021, 'caption' => 'SPYDER 2021: the chief guest addresses the gathering', 'image' => ['sm' => 'assets/images/spyder/spyder-2021-address-sm.webp', 'lg' => 'assets/images/spyder/spyder-2021-address-lg.webp', 'w' => 760, 'h' => 514]],
        ['year' => 2021, 'caption' => 'SPYDER 2021: participants and organisers', 'image' => ['sm' => 'assets/images/spyder/spyder-2021-group-sm.webp', 'lg' => 'assets/images/spyder/spyder-2021-group-lg.webp', 'w' => 760, 'h' => 377]],
        ['year' => 2021, 'caption' => 'SPYDER 2021: dignitaries on the dais', 'image' => ['sm' => 'assets/images/spyder/spyder-2021-dais-sm.webp', 'lg' => 'assets/images/spyder/spyder-2021-dais-lg.webp', 'w' => 760, 'h' => 509]],
        ['year' => 2019, 'caption' => 'SPYDER 2019: organisers on stage', 'image' => ['sm' => 'assets/images/spyder/spyder-2019-stage-sm.webp', 'lg' => 'assets/images/spyder/spyder-2019-stage-lg.webp', 'w' => 760, 'h' => 368]],
        ['year' => 2019, 'caption' => 'SPYDER 2019: winners with the trophy', 'image' => ['sm' => 'assets/images/spyder/spyder-2019-winners-sm.webp', 'lg' => 'assets/images/spyder/spyder-2019-winners-lg.webp', 'w' => 760, 'h' => 512]],
        ['year' => 2019, 'caption' => 'SPYDER 2019: guests release the event souvenir', 'image' => ['sm' => 'assets/images/spyder/spyder-2019-release-sm.webp', 'lg' => 'assets/images/spyder/spyder-2019-release-lg.webp', 'w' => 760, 'h' => 509]],
        ['year' => 2018, 'caption' => 'SPYDER 2018: inauguration on the dais', 'image' => ['sm' => 'assets/images/spyder/spyder-2018-dais-sm.webp', 'lg' => 'assets/images/spyder/spyder-2018-dais-lg.webp', 'w' => 760, 'h' => 396]],
        ['year' => 2018, 'caption' => 'SPYDER 2018: address at the inauguration', 'image' => ['sm' => 'assets/images/spyder/spyder-2018-address-sm.webp', 'lg' => 'assets/images/spyder/spyder-2018-address-lg.webp', 'w' => 760, 'h' => 396]],
        ['year' => 2018, 'caption' => 'SPYDER 2018: release on stage', 'image' => ['sm' => 'assets/images/spyder/spyder-2018-release-sm.webp', 'lg' => 'assets/images/spyder/spyder-2018-release-lg.webp', 'w' => 760, 'h' => 396]],
    ],
];
