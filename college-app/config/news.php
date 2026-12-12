<?php

/*
|--------------------------------------------------------------------------
| News, announcements, downloads and academic resources
|--------------------------------------------------------------------------
| Shown on the News & Resources page (and the newest announcements on Home).
| Every announcement below is based on information published on the
| department's SPYDER website or the college website.
|
| 'link' is either a route name with an optional #anchor ('events#schedule')
| or a full https:// address. A download with a null 'url' is not shown
| until its file or link is filled in (no broken links, no placeholders).
*/

return [

    // ---- Announcements (newest first) ------------------------------------
    'announcements' => [
        ['date' => '2026-09-09', 'tag' => 'Symposium', 'title' => 'SPYDER 2026 National Level Technical Symposium',
            'text' => 'Technical and non-technical events at F Block, Bharathiyar Hall, for UG and PG students from colleges across the region.',
            'link' => 'events'],
        ['date' => '2026-09-08', 'tag' => 'Deadline', 'title' => 'Last date for SPYDER 2026 registration and submissions',
            'text' => 'Abstracts, papers, Ideathon ideas and presentations had to reach itspyder.hicas@gmail.com by 8 September 2026.',
            'link' => 'events#competitions'],
        ['date' => '2026-08-24', 'tag' => 'Department events', 'title' => 'Inter-department and cultural events: 24 - 25 August 2026',
            'text' => 'Events open only to Hindusthan College students, held ahead of the national-level symposium.',
            'link' => 'events#categories'],
        ['date' => '2026-02-19', 'tag' => 'Achievement', 'title' => 'IT students win first prize in Tamil Debate at ADIVIDYA 2026',
            'text' => 'Madhesh S and Preethika S won the Tamil Debate; Madhesh S also took the third prize in Tamil Speech.',
            'link' => 'achievements#adividya-2026-debate'],
        ['date' => '2026-02-14', 'tag' => 'Cultural fest', 'title' => 'Hilaricas 2026: "Infusing the Spirit of Youth"',
            'text' => 'The intercollegiate cultural fest at the Open Auditorium.',
            'link' => 'events#hilaricas-2026'],
        ['date' => '2026-02-03', 'tag' => 'Achievement', 'title' => 'Department of IT named Overall Winner at Astound',
            'text' => 'Five prizes across Paper Presentation, Debugging and Mehandhi at the inter-department technical event.',
            'link' => 'achievements#astound-2026-overall'],
        ['date' => '2025-11-08', 'tag' => 'Community', 'title' => 'IT students organise and coordinate Google DevFest 2025',
            'text' => 'Conducted by Google Developer Group (GDG) Coimbatore, with sessions on AI, cloud and emerging technologies.',
            'link' => 'achievements#devfest-2025'],
        ['date' => '2025-09-08', 'tag' => 'Hackathon', 'title' => 'Three IT teams in the Top 10 of the internal Smart India Hackathon 2025',
            'text' => 'Teams Novacodex, Novathinkers and CloudNexus were selected among the top ten.',
            'link' => 'achievements#sih-2025-internal'],
    ],

    // ---- Department newsletters (the section appears once an issue is added) ----
    // Add: ['title' => 'Newsletter - Odd semester 2026', 'date' => '2026-11-30', 'url' => 'https://...pdf']
    'newsletters' => [],

    // ---- Important downloads -------------------------------------------------
    'downloads' => [
        ['title' => 'B.Sc. IT syllabus', 'meta' => 'Official course content', 'icon' => 'book-open', 'url' => null],
        ['title' => 'Academic calendar', 'meta' => 'Semester dates and examinations', 'icon' => 'calendar', 'url' => null],
        ['title' => 'SPYDER event rules', 'meta' => 'Rules for all six symposium events', 'icon' => 'file-text', 'url' => 'events#competitions'],
        ['title' => 'SPYDER e-certificates', 'meta' => 'Download with your registered email', 'icon' => 'award', 'url' => 'https://www.itspyder.in/mailer/certificate.html'],
        ['title' => 'Paper presentation guidelines', 'meta' => 'Abstract, paper and PPT limits', 'icon' => 'presentation', 'url' => 'events#paper-presentation'],
        ['title' => 'Lab manuals', 'meta' => 'Practical exercises by semester', 'icon' => 'terminal', 'url' => null],
    ],

    // ---- Free academic resources (well-known public learning platforms) ------
    'resources' => [
        ['title' => 'NPTEL', 'text' => 'Free online courses from the IITs and IISc, many with certification.', 'url' => 'https://nptel.ac.in/', 'icon' => 'graduation-cap'],
        ['title' => 'SWAYAM', 'text' => 'Government of India platform for free online courses with credit transfer.', 'url' => 'https://swayam.gov.in/', 'icon' => 'book-open'],
        ['title' => 'National Digital Library of India', 'text' => 'Books, papers and learning material in one searchable library.', 'url' => 'https://ndl.iitkgp.ac.in/', 'icon' => 'layers'],
        ['title' => 'MDN Web Docs', 'text' => 'The reference for HTML, CSS and JavaScript.', 'url' => 'https://developer.mozilla.org/', 'icon' => 'globe'],
        ['title' => 'Python documentation', 'text' => 'Official tutorial and library reference for Python.', 'url' => 'https://docs.python.org/3/', 'icon' => 'code'],
        ['title' => 'GitHub Skills', 'text' => 'Hands-on courses to learn Git and GitHub step by step.', 'url' => 'https://skills.github.com/', 'icon' => 'git-branch'],
    ],
];
