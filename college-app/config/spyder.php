<?php

/*
|--------------------------------------------------------------------------
| SPYDER - National Level Technical Symposium of the Department of IT
|--------------------------------------------------------------------------
| Source: the department's official SPYDER website, https://www.itspyder.in/
| (home, events and gallery pages). Facts are copied as published there.
| Event photos live in config/gallery.php.
|
| For a new edition: change 'edition', 'date', 'registration_deadline',
| 'categories' and the event list. The Events page works out "upcoming" or
| "completed" from 'date' on its own.
|
| null = not published yet -> the page shows a "To be updated" badge.
*/

return [

    'name' => 'SPYDER',
    'edition' => 2026,
    'tagline' => 'National Level Technical Symposium',
    'organiser' => 'Department of Information Technology',

    'about' => 'The National Level Student Technical Symposium titled "SPYDER" is conducted by the Information Technology department every year to encourage UG and PG students to come up with technical ideas. The symposium features a mix of technical and non-technical events. It brings together practitioners to consider the latest thinking in the sector and to hear from those who are applying and researching it in technical services.',

    'date' => '2026-09-09',
    'venue' => 'F Block, Bharathiyar Hall',
    'registration_deadline' => '2026-09-08',
    'registration_url' => 'https://docs.google.com/forms/d/e/1FAIpQLScMqs0BNuhULpaNSnFpFeIYTJEU9XyUYZ78U9d-amQ-34b0gQ/viewform',
    'certificate_url' => 'https://www.itspyder.in/mailer/certificate.html',
    'website' => 'https://www.itspyder.in/',
    'email' => 'itspyder@hicas.ac.in',
    'submission_email' => 'itspyder.hicas@gmail.com',

    // Who may take part
    'categories' => [
        ['title' => 'Inter College Events', 'icon' => 'globe', 'audience' => 'Students from other colleges can participate.', 'dates' => '9 September 2026 (symposium day)'],
        ['title' => 'Inter Department Events', 'icon' => 'building', 'audience' => 'Only Hindusthan College students can participate.', 'dates' => '24 - 25 August 2026'],
        ['title' => 'Cultural Events', 'icon' => 'mic', 'audience' => 'Only Hindusthan College students can participate.', 'dates' => '24 - 25 August 2026'],
    ],

    // Paper presentation themes
    'paper_tracks' => [
        'Artificial Intelligence', 'Medical Intelligence Systems', 'Bio-Inspired Intelligence',
        'Ethical and Trustworthy AI', 'Generative AI Systems', 'Quantum AI Systems',
        'Intelligent Pattern Mining', 'Cognitive Networks & AI',
    ],

    // 'kind' => technical | non-technical
    'events' => [
        [
            'slug' => 'paper-presentation', 'name' => 'Paper Presentation', 'kind' => 'technical', 'icon' => 'file-text',
            'team' => 'Max 2 members', 'duration' => '5 - 7 minutes',
            'summary' => 'Present original research on one of the symposium\'s thematic tracks.',
            'rules' => [
                'Max 2 members per team.',
                'The PPT must not exceed 10 slides; use a clear, readable font and minimal text.',
                'Presentation time: 5 - 7 minutes.',
                'The paper must be original and unpublished.',
                'The abstract should not exceed 100 words; the full paper should not exceed 1500 words.',
                'Submit the paper in MS-Word format.',
                'Mail the abstract, paper and PPT to itspyder.hicas@gmail.com before 08.09.2026.',
            ],
        ],
        [
            'slug' => 'ideathon', 'name' => 'Ideathon', 'kind' => 'technical', 'icon' => 'lightbulb',
            'team' => 'Max 2 members', 'duration' => null,
            'summary' => 'Pitch an innovative, feasible idea with a presentation and a prototype if available.',
            'rules' => [
                'Max 2 members per team.',
                'Present the idea with a PPT and a prototype (if available).',
                'Copying of ideas is strictly prohibited.',
                'Judging is based on the innovation and feasibility of the idea.',
                'Mail the idea, prototype and PPT to itspyder.hicas@gmail.com before 08.09.2026.',
                'Decisions taken by the judges remain final.',
            ],
        ],
        [
            'slug' => 'debugging', 'name' => 'Debugging', 'kind' => 'technical', 'icon' => 'terminal',
            'team' => 'Max 2 members', 'duration' => '2 rounds',
            'summary' => 'An MCQ round on C, Java, DBMS and Python, then find and fix the bugs in real programs.',
            'rules' => [
                'A team should consist of a maximum of 2 members.',
                'Round 1: MCQ questions based on C, Java, DBMS and Python, answered within the time limit.',
                'Teams scoring the required marks qualify for the next round; a tie-breaker question may be used.',
                'Round 2: identify and correct the errors in the given programs within the time limit.',
                'The corrected program must produce the expected output.',
                'Mobile phones, internet access and any other external help are strictly prohibited.',
                'The decision of the judges is final and binding.',
            ],
        ],
        [
            'slug' => 'web-designing', 'name' => 'Web Designing', 'kind' => 'technical', 'icon' => 'layout',
            'team' => 'Max 2 members', 'duration' => '1 hr 30 min',
            'summary' => 'Design a complete website on a topic given on the spot and present it to the judges.',
            'rules' => [
                'Max 2 members per team.',
                'Design a website on the on-the-spot topic and present it to the judges.',
                'The first page must be the home page, with a logo or picture for the topic and the website name.',
                'Three pages must be dedicated to content suitable for the website.',
                'The last page must be an Information Hub that provides details.',
                'Total time: 1 hour 30 minutes.',
                'Use of open-source tools leads to disqualification (as published in the rules).',
                'Decisions taken by the judges remain final.',
            ],
        ],
        [
            'slug' => 'poster-designing', 'name' => 'Poster Designing', 'kind' => 'non-technical', 'icon' => 'image',
            'team' => 'Max 2 members', 'duration' => '2 hours',
            'summary' => 'Create a poster on an on-the-spot topic, judged on creativity, presentation and relevance.',
            'rules' => [
                'Max 2 members per team.',
                'An on-the-spot topic is given for poster designing.',
                'Total time: 2 hours.',
                'Any tool such as Adobe Photoshop, CorelDRAW or MS-Paint may be used.',
                'Online logo makers and copyrighted resources are not permitted; entries using them are disqualified.',
                'Judging criteria: creativity, presentation and relevance to the theme.',
                'Decisions taken by the judges remain final.',
            ],
        ],
        [
            'slug' => 'biz-masters', 'name' => 'Biz Masters', 'kind' => 'non-technical', 'icon' => 'briefcase',
            'team' => '2 - 5 members', 'duration' => '3 - 5 minutes',
            'summary' => 'Develop and present an original business strategy aligned with the given theme.',
            'rules' => [
                'Teams must consist of 2 - 5 members.',
                'All strategies and ideas must be developed during the event and must be original.',
                'Ideas must align with the provided theme.',
                'Presentation duration: 3 - 5 minutes.',
                'Judged on creativity, feasibility, alignment with the theme and presentation quality.',
                'The decision taken by the judges is final.',
            ],
        ],
    ],

    // Day schedule (times as published)
    'schedule' => [
        ['time' => '09:30 - 10:00', 'title' => 'Inauguration', 'icon' => 'mic', 'text' => 'Welcome address and the formal opening of the symposium for guests, faculty and participants.'],
        ['time' => '10:00 - 03:00', 'title' => 'Events', 'icon' => 'code', 'text' => 'Technical and non-technical events run in parallel: a chance to compete, meet students from other colleges and exchange ideas.'],
        ['time' => '12:30 - 01:30', 'title' => 'Break time', 'icon' => 'clock', 'text' => 'Lunch break for participants, judges and volunteers.'],
        ['time' => 'Starts at 03:00', 'title' => 'Valedictory ceremony', 'icon' => 'trophy', 'text' => 'Results, prize distribution and certificates for winners and participants.'],
    ],

    // Prizes (amounts are not published - shown as "announced by the organisers")
    'prizes' => [
        ['title' => 'Medals', 'icon' => 'award', 'items' => ['Gold', 'Silver', 'Bronze']],
        ['title' => 'Cash prizes', 'icon' => 'trophy', 'items' => ['Exciting cash prizes for winners']],
        ['title' => 'Certificates', 'icon' => 'file-text', 'items' => ['Winner certificate', 'Runner certificate', 'Participation certificate']],
    ],

    // Results of this edition - shown on the Events page as soon as entries are added. Example:
    //   ['event' => 'Paper Presentation', 'position' => 'First prize', 'winner' => 'Name', 'college' => 'College name'],
    'results' => [
    ],

    // Faculty coordinators of this edition - shown on the Events page once added. Example:
    //   ['name' => 'Dr. A. Example', 'role' => 'Faculty coordinator'],
    'faculty_coordinators' => [
    ],

    // Student organisers of SPYDER 2026
    'organisers' => [
        'UG' => [
            ['name' => 'Ms. Kalaiarasi M', 'class' => 'III B.Sc. IT'],
            ['name' => 'Ms. Krithika Devi K', 'class' => 'III B.Sc. IT'],
            ['name' => 'Mr. Pravinth N', 'class' => 'II B.Sc. IT'],
            ['name' => 'Ms. Kalaiselvi S', 'class' => 'II B.Sc. IT'],
        ],
        'PG' => [
            ['name' => 'Mr. Cheralathan R.V', 'class' => 'II M.Sc. IT'],
            ['name' => 'Ms. Vaishnavi M', 'class' => 'II M.Sc. IT'],
            ['name' => 'Mr. Navaneetha Krishnan J', 'class' => 'I M.Sc. IT'],
            ['name' => 'Ms. Agilandeswari VM', 'class' => 'I M.Sc. IT'],
        ],
    ],

    // The students who built and maintain the SPYDER website
    'web_team' => [
        'recognition' => 'The Trustee of Hindusthan Educational Institutions, Smt. T.R.K. Sarasuwathi Khannaiyann, honoured the students who developed the SPYDER website in January 2024, together with its online registration and e-certificate generation.',
        'photo' => 'assets/images/spyder/spyder-2024-webteam',
        'members' => [
            ['name' => 'Karthick N', 'role' => 'Website developer', 'batch' => 'B.Sc. IT 2021 - 2024', 'photo' => 'assets/images/people/karthick-n.webp',
                'featured' => true,
                'built' => ['Event website', 'Online registration', 'E-certificate generation'],
                'text' => 'Developed the SPYDER event website with online registration and e-certificate generation.',
                'linkedin' => 'https://www.linkedin.com/in/karthick-n-20603b256/'],
            ['name' => 'Syed Riyaas S', 'role' => 'Website developer', 'batch' => 'B.Sc. IT 2022 - 2025', 'photo' => 'assets/images/people/syed-riyaas-s.webp',
                'featured' => true,
                'built' => ['Event website', 'Online registration', 'E-certificate generation'],
                'text' => 'Developed the SPYDER event website with online registration and e-certificate generation.',
                'linkedin' => 'https://www.linkedin.com/in/syed-riyaas-91190b268/'],
            ['name' => 'Pravinth N', 'role' => 'Website maintainer', 'batch' => null, 'photo' => 'assets/images/people/pravinth-n.webp',
                'text' => 'Keeps the website up to date: event details, content, images and small functional changes.',
                'linkedin' => 'https://www.linkedin.com/in/pravinth-n-a29592401/'],
            ['name' => 'Kalaiselvi S', 'role' => 'Website maintainer', 'batch' => null, 'photo' => 'assets/images/people/kalaiselvi-s.webp',
                'text' => 'Supports website maintenance by updating event information and website sections.',
                'linkedin' => null],
        ],
    ],
];
