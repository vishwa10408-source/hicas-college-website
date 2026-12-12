<?php

/*
|--------------------------------------------------------------------------
| B.Sc. Information Technology department - site facts
|--------------------------------------------------------------------------
| Every fact shown on the public website lives here, in ONE place, so staff
| can correct it without touching the page templates.
|
| RULE: never type a guess here. If a value is not confirmed, leave it as
| null (or the list empty) - the website then simply leaves that detail out,
| and shows it automatically as soon as a real value is filled in.
|
| Read in a view with:   config('department.contact.phone')
|
| Since module M2 the website reads this content from the DATABASE (copied
| from this file by: php artisan db:seed --class=ContentSeeder) and it is
| edited in the admin panel. This file is kept as the original source and as a
| fallback: the site shows it only while the database is empty or unreachable.
| See App\Support\SiteContent. The same applies to the other content files:
| faculty_research, achievements, gallery, news, management, rankings,
| spyder and hilaricas.
*/

return [

    // ---- Names -----------------------------------------------------------
    'name' => 'Department of Information Technology',
    'short_name' => 'Department of IT',
    'programme' => 'B.Sc. Information Technology',
    'programme_short' => 'B.Sc. IT',
    'college' => 'Hindusthan College of Arts & Science',
    'city' => 'Coimbatore',

    // Taken from the existing college website content.
    'college_founded' => 1998,
    'trust_founded' => 1992,

    // From the department's own SPYDER website (https://www.itspyder.in/):
    // "The Department of Information Technology was established in 2007 ...
    //  prepares over 170 graduates every year".
    'department_founded' => 2007,
    'graduates_per_year' => '170+',

    // The department also runs the PG programme (SPYDER lists M.Sc. IT organisers).
    'pg_programme' => 'M.Sc. Information Technology',

    // Source of the facts above, shown on the About page.
    'source_url' => 'https://www.itspyder.in/',

    // ---- Programme facts -------------------------------------------------
    'programme_facts' => [
        // Standard length of a B.Sc. degree in Tamil Nadu. VERIFY against the
        // current regulations and update if the college offers another format.
        'duration' => '3 years',
        'duration_phrase' => 'three-year',   // used in sentences: "a three-year degree"
        'semesters' => 6,
        'level' => 'Undergraduate (UG)',
        'intake' => '120 seats',     // official college page (hicas.ac.in, B.Sc. IT)
        'eligibility' => 'A pass in 10+2 from a recognised board, with Mathematics or Computer Science', // same page
        'affiliation' => 'Autonomous', // "Hindusthan College of Arts & Science (Autonomous)" - SPYDER site + event poster
        'syllabus_url' => null,      // link to the official syllabus PDF
    ],

    // ---- Vision & mission ------------------------------------------------
    // The department's OFFICIAL wording. While these are empty, the About page
    // shows a plain description of the department's focus instead.
    // Source: official college page https://hicas.ac.in/ug-course2041.html?link=bsc-it
    'vision' => 'To become a globally recognized centre of excellence in the field of Information Technology and providing technology excellence that advances learning, teaching, research to produce budding IT professionals, researchers, innovators and entrepreneurs.',
    'mission' => [
        'To provide quality and competency-based education and research activities through necessary infrastructure.',
        'To enable the students to be competitive in the field of Information technology and update the younger generation to congregate the challenges ahead with confidence.',
    ],

    // ---- Head of the Department -----------------------------------------
    'hod' => [
        'name' => 'Dr. V. Saravanan',          // official college page (Professor & Head)
        'designation' => 'Professor & Head',
        'profile' => 'https://vidwan.inflibnet.ac.in/profile/172384',
        'qualification' => null,
        'email' => null,
        'photo' => 'assets/images/faculty/hod.webp', // path inside public/
        'message' => null,           // the HOD's own welcome message
    ],

    // ---- Faculty -----------------------------------------------------------
    // Add one line per staff member. The Faculty page shows a card for every entry
    // that has a name; any field left null is simply not shown. Example:
    //   ['name' => 'Dr. A. Example', 'designation' => 'Assistant Professor',
    //    'qualification' => 'M.Sc., M.Phil., Ph.D.', 'specialisation' => 'Data Science',
    //    'photo' => 'assets/images/faculty/a-example.webp', 'profile' => 'https://vidwan.inflibnet.ac.in/profile/...'],
    // Source: official college page https://hicas.ac.in/ug-course2041.html?link=bsc-it
    // (names, designations, photos and Vidwan profile links as published there).
    'faculty' => [
        ['name' => 'Dr. M. Hemalatha', 'designation' => 'Professor', 'qualification' => null, 'specialisation' => null,
            // the official page's "Read More" points to Vidwan's private edit address (/admin/profile/edit/161812);
            // this is the public page of the same Vidwan ID
            'photo' => 'assets/images/faculty/m-hemalatha.webp', 'profile' => 'https://vidwan.inflibnet.ac.in/profile/161812'],
        ['name' => 'Dr. M. Karthi', 'designation' => 'Associate Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/m-karthi.webp', 'profile' => 'https://vidwan.inflibnet.ac.in/profile/185919'],
        ['name' => 'Dr. S. Prabhu', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/s-prabhu.webp', 'profile' => 'https://vidwan.inflibnet.ac.in/profile/172796'],
        ['name' => 'Dr. A. Gowri', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/a-gowri.webp', 'profile' => 'https://vidwan.inflibnet.ac.in/profile/176159'],
        ['name' => 'Dr. S. Arul Mozhi', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/s-arul-mozhi.webp', 'profile' => 'https://vidwan.inflibnet.ac.in/profile/174476'],
        ['name' => 'Dr. G. Sivabrindha', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/g-sivabrindha.webp', 'profile' => 'https://vidwan.inflibnet.ac.in/profile/182264'],
        ['name' => 'Dr. P. Tamilselvan', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/p-tamilselvan.webp', 'profile' => 'https://vidwan.inflibnet.ac.in/profile/162041'],
        ['name' => 'Dr. V. Vasanthi', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/v-vasanthi.webp', 'profile' => null],
        ['name' => 'Dr. U. Sinthuja', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/u-sinthuja.webp', 'profile' => null],
        ['name' => 'Mrs. Saranya J', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/saranya-j.webp', 'profile' => 'https://vidwan.inflibnet.ac.in/profile/553410'],
        ['name' => 'Mrs. Mohana Priya D', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/mohana-priya-d.webp', 'profile' => null],
        ['name' => 'Ms. Srija R', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/srija-r.webp', 'profile' => null],
        ['name' => 'Mrs. A. Rahamathunisha', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => null, 'profile' => null],
        ['name' => 'Ms. S. Dharanipriya', 'designation' => 'Assistant Professor', 'qualification' => null, 'specialisation' => null,
            'photo' => 'assets/images/faculty/s-dharanipriya.webp', 'profile' => null],
    ],

    // ---- Faculty achievements ----------------------------------------------
    // Publications, FDPs, research projects or awards. The Faculty page shows this
    // section only when at least one entry exists. Example:
    //   ['title' => 'Paper published in ...', 'year' => 2026, 'type' => 'Publication',
    //    'people' => 'Dr. A. Example', 'text' => 'One-line description.'],
    'faculty_achievements' => [
    ],

    // ---- Labs --------------------------------------------------------------
    'labs' => [
        'count' => null,             // e.g. '2 computer laboratories'
        'systems' => null,           // e.g. '120 computers'
        'operating_systems' => null, // e.g. 'Windows, Linux'
        'internet' => null,          // e.g. 'High-speed campus internet'
        'photo' => null,             // path inside public/ for a real lab photo
    ],

    // ---- Student association ---------------------------------------------
    'association' => [
        'name' => null,              // official name of the IT students' association
        'clubs' => null,             // e.g. 'Coding Club, Web Club' - shown once filled in
    ],

    // ---- Events & announcements (newest first) ---------------------------
    // Add one entry per real event with a 'title' and a 'date' (YYYY-MM-DD).
    // The Events page lists them; entries without a title or date are skipped.
    // Example:
    //   ['title' => 'Guest lecture on Cloud Computing', 'date' => '2026-07-15', 'type' => 'Guest lecture',
    //    'summary' => 'One-line description.'],
    'events' => [
        ['title' => 'Hilaricas 2026', 'date' => '2026-02-14', 'type' => 'Intercollegiate cultural fest',
            'summary' => 'A grand intercollegiate cultural fest celebrating creativity, talent and the spirit of youth.',
            'link' => '#hilaricas-2026'],
    ],

    // ---- Featured (big) department events ----------------------------------
    // Shown as large feature blocks on Student Life (and the first one on Home).
    // Facts come from the official college website / event poster; the source
    // link is shown on the page. Add more events in the same format.
    'featured_events' => [
        [
            'slug' => 'hilaricas-2026',
            'name' => 'Hilaricas 2026',
            'tagline' => 'Infusing the Spirit of Youth',
            'type' => 'Intercollegiate cultural fest',
            'date' => '2026-02-14',
            'venue' => 'Open Auditorium',
            'guests' => 'Top film actors and celebrity guests (as announced)',
            'summary' => 'Hilaricas is a grand intercollegiate cultural fest that celebrates creativity, talent and the vibrant spirit of youth.',
            'details' => [
                'The fest gives students a platform to showcase their skills across performing arts, fine arts, literary events and digital creativity.',
                'It brings together students from various institutions to compete and collaborate, encouraging cultural exchange and healthy competition.',
            ],
            'highlights' => ['Performing arts', 'Fine arts', 'Literary events', 'Digital creativity'],
            'image' => 'assets/images/site/hilaricas-2026.jpg',
            'image_alt' => 'Hilaricas 2026 poster: an intercollegiate cultural fest at Hindusthan College of Arts & Science, Coimbatore, on 14 February',
            'source_url' => 'https://www.hindusthan.net/blog-details.php?id=12',
        ],
    ],

    // ---- Contact ---------------------------------------------------------
    'contact' => [
        // College-level details already published on the existing website.
        'address' => 'Hindusthan Gardens, Coimbatore',
        'postcode' => '641028',      // from the SPYDER website footer
        'phone' => '+91 98431 33333',
        'email' => 'info@hindusthan.net',
        'map_url' => 'https://www.google.com/maps/search/?api=1&query=Hindusthan+College+of+Arts+and+Science+Coimbatore',

        // Department-level details - not confirmed yet.
        'department_email' => null,
        'spyder_email' => 'itspyder@hicas.ac.in', // SPYDER symposium enquiries (official SPYDER site)
        'department_phone' => null,
        'office_location' => null,   // e.g. 'Block B, 2nd floor'
        'office_hours' => null,      // e.g. 'Mon-Sat, 9:00 AM - 4:30 PM'
    ],

    // ---- Placement statistics ---------------------------------------------
    // VERIFIED figures only. Shown as number cards on the Achievements and
    // Careers pages once added; nothing is shown while this list is empty. Example:
    //   ['value' => '85%', 'label' => 'Students placed, 2025 batch'],
    'placement_stats' => [
    ],

    // ---- Placements ----------------------------------------------------------
    // "...the alumni of IT placed in leading companies like Infosys, Wipro, CTS,
    // TCS, Tech Mahindra, Accenture, HCL, Bosch, etc." (SPYDER website).
    // No placement numbers are published, so none are shown.
    'recruiters' => [
        ['name' => 'Infosys', 'logo' => 'assets/images/recruiters/infosys.webp'],
        ['name' => 'Wipro', 'logo' => 'assets/images/recruiters/wipro.webp'],
        ['name' => 'Cognizant (CTS)', 'logo' => 'assets/images/recruiters/cts.webp'],
        ['name' => 'TCS', 'logo' => 'assets/images/recruiters/tcs.webp'],
        ['name' => 'Tech Mahindra', 'logo' => 'assets/images/recruiters/tech-mahindra.webp'],
        ['name' => 'Accenture', 'logo' => 'assets/images/recruiters/accenture.webp'],
        ['name' => 'HCL', 'logo' => null],
        ['name' => 'Bosch', 'logo' => null],
    ],

    // ---- External links --------------------------------------------------
    'links' => [
        'college' => 'https://hicas.ac.in/',
        'admissions' => 'https://admission.hindusthan.net/',
        'spyder' => 'https://www.itspyder.in/',
        'instagram' => 'https://www.instagram.com/hindusthancolleges',
        'linkedin' => 'https://www.linkedin.com/company/hindusthanedu/',
        'youtube' => 'https://youtube.com/@hindusthaneducationalinsti5809',
    ],
];
