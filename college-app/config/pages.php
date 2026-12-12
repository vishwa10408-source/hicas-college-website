<?php

/*
|--------------------------------------------------------------------------
| Page text, banners and page images (module M3)
|--------------------------------------------------------------------------
| The fixed wording of the public pages: the banner (title, intro line, photo,
| small facts) and search-engine description of every page, and all the text
| and photos of the Home and About pages.
|
| This file is the starting copy only: `php artisan db:seed --class=ContentSeeder`
| copies it into the database (site_settings, group "pages"), and from then on it
| is edited in the admin panel (Website pages > Page text & banners).
|
| Writing rules (App\Support\PageContent):
|   {department}, {college}, {spyder_date} ...  facts kept elsewhere, filled in automatically
|   **bold**   *highlighted*   [link text](page-or-https-address)
|   'image' values are paths under public/ (the -sm.webp size where two sizes exist)
*/

return [

    // ---- Home ----------------------------------------------------------------------------
    'home' => [
        'meta' => [
            'title' => '',
            'description' => 'B.Sc. Information Technology at Hindusthan College of Arts & Science, Coimbatore: programming, networks, databases, cybersecurity and cloud, taught through hands-on lab work.',
        ],
        'intro' => [
            'name' => 'Hindusthan',
            'image' => 'assets/images/site/hindusthan-design.webp',
            'alt' => 'Hindusthan Educational and Charitable Trust emblem surrounded by learning doodles',
            'subtitle' => 'College of Arts & Science · {city} · Since {college_founded}',
            'scroll_label' => 'Scroll down to the B.Sc. IT programme',
        ],
        'hero' => [
            'title' => 'Learn to build the *technology* the world runs on.',
            'lede' => 'The {department} at {college}, {city}, has shaped IT professionals since {department_founded}. Programming, networks, databases, cybersecurity and cloud, learned through hands-on lab work, national-level symposiums and real projects, so you graduate ready to build, secure and support real systems.',
            'primary_button' => 'Explore the programme',
            'apply_button' => 'Apply now',
            'meta' => ['{city}, Tamil Nadu', '{level} degree', 'Department established {department_founded}'],
            'photos' => [
                ['image' => 'assets/images/spyder/spyder-2026-stage-sm.webp', 'alt' => 'SPYDER 2026: organisers, winners and guests on stage'],
                ['image' => 'assets/images/achievements/devfest-2025-sm.webp', 'alt' => 'IT students who organised Google DevFest 2025'],
                ['image' => 'assets/images/achievements/jarvis-2025-overall-sm.webp', 'alt' => 'IT students with the Jarvis 1.0 overall winners trophy'],
            ],
            'badge_title' => 'Best Department',
            'badge_text' => 'Recognised by {college}, 2020',
        ],
        'facts' => [
            'programme' => 'Programme',
            'duration' => 'Duration',
            'duration_value' => '{duration} · {semesters} semesters',
            'intake' => 'Intake',
            'status' => 'College status',
            'status_value' => '{affiliation} college',
            'admissions' => 'Admissions',
            'admissions_link' => 'Apply online',
        ],
        'news' => [
            'label' => 'News & Events',
            'title' => "What's happening in the department",
            'lede' => 'The latest announcements, events and results, newest first.',
            'button' => 'All news',
            'spotlight_image' => 'assets/images/spyder/spyder-2026-group-sm.webp',
            'spotlight_alt' => 'SPYDER 2026 participants, volunteers and faculty',
            'spotlight_text' => '{spyder_tagline}, organised every year by the {spyder_organiser}.',
            'spotlight_events' => '{spyder_event_count} technical & non-technical events',
            'spotlight_button' => 'Explore SPYDER',
        ],
        'about' => [
            'image' => 'assets/images/spyder/spyder-2023-stage-sm.webp',
            'alt' => 'IT department students and faculty on stage at SPYDER 2023',
            'badge_title' => 'Since {department_founded}',
            'badge_text' => 'Preparing {graduates_per_year} graduates every year',
            'label' => 'About the Department',
            'title' => 'Strong fundamentals. Practical skills. Ready for industry.',
            'lede' => 'Established in {department_founded} to advance and enhance students to meet the current needs of the industry, the {department} offers the {programme} and {pg_programme} programmes.',
            'text' => 'Internship training, guided project work, a vibrant placement centre and alumni in leading IT companies help students turn skills into careers.',
            'points' => [
                ['title' => 'Learning by doing', 'text' => 'Concepts are practised in the computer lab, not just learned for exams.'],
                ['title' => 'Current, relevant topics', 'text' => 'From programming and databases to networks, security and cloud.'],
                ['title' => 'A portfolio, not just a mark sheet', 'text' => 'Projects and practical work you can show to employers.'],
            ],
            'link_text' => 'More about the department',
        ],
        'stats' => [
            'title' => 'Our Highlights',
            'since' => 'Year the department was established',
            'graduates' => 'Graduates prepared every year',
            'achievements' => 'Achievements listed since {first_achievement_year}',
            'editions' => 'SPYDER editions in our photo archive',
            'recruiters' => 'Leading companies where our alumni work',
            'note' => "Figures from the department's official [SPYDER website]({source_url}) and the lists on this site.",
        ],
        'highlights' => [
            'label' => 'Department Highlights',
            'title' => 'Recognition earned by our students',
            'lede' => "From the college's Best Department award to national hackathon finals.",
            'button' => 'All achievements',
        ],
        'focus' => [
            'label' => 'Focus Areas',
            'title' => 'Six areas that shape a modern IT professional',
            'lede' => 'The programme covers the full stack of information technology, from writing code to running the systems it lives on.',
            'items' => [
                ['icon' => 'code', 'title' => 'Programming & Software Development', 'text' => 'Write working code from the first semester, then learn how real software is designed, tested and maintained.', 'tags' => ['Python', 'Java', 'C / C++']],
                ['icon' => 'layout', 'title' => 'Web & Mobile Applications', 'text' => 'Build responsive websites and web applications, from the user interface to the server and database behind it.', 'tags' => ['HTML & CSS', 'JavaScript', 'PHP']],
                ['icon' => 'database', 'title' => 'Databases & Data Management', 'text' => 'Design databases, write efficient queries and understand how organisations store and protect their data.', 'tags' => ['SQL', 'MySQL', 'Data modelling']],
                ['icon' => 'network', 'title' => 'Computer Networks', 'text' => 'Understand how computers communicate, and how networks are planned, configured and kept running.', 'tags' => ['TCP/IP', 'Routing', 'Administration']],
                ['icon' => 'shield', 'title' => 'Cybersecurity', 'text' => 'Learn the principles of securing systems and data, and the responsible, ethical practice of security work.', 'tags' => ['Security basics', 'Cryptography', 'Ethics']],
                ['icon' => 'cpu', 'title' => 'AI, Data & Cloud', 'text' => 'Get introduced to data analytics, machine learning concepts and the cloud platforms modern applications run on.', 'tags' => ['Analytics', 'ML concepts', 'Cloud']],
            ],
            'note' => 'Topics and tools shown are indicative. The official syllabus defines the exact course content.',
        ],
        'spyder' => [
            'label' => 'Flagship Event',
            'title' => '{spyder_name}: our {spyder_tagline_lower}',
            'lede' => 'Every year the department hosts SPYDER to encourage UG and PG students to come up with technical ideas, with a mix of technical and non-technical events for students from colleges across the region.',
            'edition' => '{spyder_edition} edition',
            'venue' => 'Venue',
            'prizes' => 'Prizes',
            'prizes_value' => 'Medals, cash & certificates',
            'button' => 'Events, rules & schedule',
            'photos_button' => 'SPYDER photos',
        ],
        'achievements' => [
            'label' => 'Student Achievements',
            'title' => 'Latest wins and recognitions',
            'lede' => 'Technical contests, cultural stages and sports fields: our students bring home results.',
            'button' => 'See all {achievement_count}',
        ],
        'journey' => [
            'label' => 'Your Three-Year Journey',
            'title' => 'From first program to final project',
            'lede' => 'Each year builds on the last, so skills grow steadily from fundamentals to real-world projects.',
            'steps' => [
                ['year' => 'Year 1', 'title' => 'Foundations', 'text' => 'Build the base every IT professional needs: logic, programming and how computers work.', 'items' => ['Programming fundamentals', 'Computer organisation', 'Mathematics for computing', 'Communication skills']],
                ['year' => 'Year 2', 'title' => 'Build', 'text' => 'Move from small programs to complete applications backed by real data.', 'items' => ['Object-oriented programming', 'Data structures', 'Database management systems', 'Web technologies']],
                ['year' => 'Year 3', 'title' => 'Specialise & ship', 'text' => 'Go deeper into systems and security, and deliver a full project of your own.', 'items' => ['Computer networks', 'Software engineering', 'Security & cloud topics', 'Final-year project']],
            ],
            'note' => 'Indicative overview.',
            'link_text' => 'See the curriculum',
        ],
        'gallery' => [
            'label' => 'Featured Gallery',
            'title' => 'Moments from the department',
            'lede' => 'Select a photo to view it full size.',
            'button' => 'Open the gallery',
        ],
        'facilities' => [
            'label' => 'Labs & Facilities',
            'title' => 'Space and tools to practise what you learn',
            'lede' => "Students learn on campus with access to computer laboratories, development software and the college's learning resources.",
            'points' => [
                ['icon' => 'monitor', 'title' => 'Computer laboratories', 'text' => 'For programming, database, networking and project work.'],
                ['icon' => 'terminal', 'title' => 'Development tools', 'text' => 'Editors, compilers, database servers and other industry-standard software.'],
                ['icon' => 'book-open', 'title' => 'Library & e-resources', 'text' => 'Books, journals and digital resources for coursework and projects.'],
            ],
            'link_text' => 'Explore labs & facilities',
            'image' => 'assets/images/site/seminar-hall.jpg',
            'alt' => 'Students attending a session in the college seminar hall',
            'caption' => 'Seminar hall, {college}',
        ],
        'student_life' => [
            'label' => 'Student Corner',
            'title' => "Learning doesn't stop at the classroom door",
            'lede' => 'Clubs, contests and events give you room to experiment, lead and grow alongside people who share your interests.',
            'button' => 'Visit the Student Corner',
            'photos' => [
                ['image' => 'assets/images/spyder/spyder-2025-volunteers-sm.webp', 'alt' => 'The SPYDER 2025 student volunteer team'],
                ['image' => 'assets/images/achievements/sih-2024-finalists-sm.webp', 'alt' => 'The Smart India Hackathon 2024 finalist team'],
                ['image' => 'assets/images/achievements/adividya-2026-debate-sm.webp', 'alt' => 'Students with their ADIVIDYA 2026 prizes'],
            ],
            'activities' => [
                ['icon' => 'trophy', 'title' => 'Hackathons & coding contests', 'text' => 'Solve problems against the clock and learn to work as a team.'],
                ['icon' => 'mic', 'title' => 'Workshops & guest lectures', 'text' => 'Hear from practitioners and pick up tools that go beyond the syllabus.'],
                ['icon' => 'presentation', 'title' => 'Technical symposiums', 'text' => 'Present papers and projects, and take part in inter-college events.'],
                ['icon' => 'rocket', 'title' => 'Project showcases', 'text' => 'Turn coursework into portfolio pieces you can show employers.'],
            ],
            'event_button' => 'See the event',
        ],
        'careers' => [
            'label' => 'Career Paths',
            'title' => 'Where a B.Sc. IT can take you',
            'lede' => 'IT graduates work in almost every industry. These are some of the roles the programme prepares you to grow into.',
            'button' => 'Careers & higher studies',
            'all_roles' => 'All roles',
            'tracks' => ['development' => 'Development', 'infrastructure' => 'Infrastructure', 'data' => 'Data', 'security' => 'Security'],
            'roles' => [
                ['icon' => 'code', 'track' => 'development', 'title' => 'Software Developer', 'text' => 'Design, build and test the applications people and businesses rely on.', 'skills' => ['Java / Python', 'OOP', 'Testing'], 'builds_on' => 'Programming, OOP, Software engineering'],
                ['icon' => 'layout', 'track' => 'development', 'title' => 'Web Developer', 'text' => 'Create fast, responsive websites and web apps, from front end to back end.', 'skills' => ['HTML / CSS / JS', 'PHP', 'MySQL'], 'builds_on' => 'Web technologies, DBMS'],
                ['icon' => 'server', 'track' => 'infrastructure', 'title' => 'System Administrator', 'text' => 'Keep servers, operating systems and user accounts running smoothly.', 'skills' => ['Linux', 'Windows Server', 'Scripting'], 'builds_on' => 'Operating systems, Networks'],
                ['icon' => 'network', 'track' => 'infrastructure', 'title' => 'Network Engineer', 'text' => 'Design, configure and troubleshoot the networks organisations depend on.', 'skills' => ['TCP/IP', 'Routing', 'Switching'], 'builds_on' => 'Computer networks'],
                ['icon' => 'database', 'track' => 'data', 'title' => 'Database Administrator', 'text' => 'Organise, secure and tune the databases behind every application.', 'skills' => ['SQL', 'Backup', 'Performance'], 'builds_on' => 'DBMS, Data structures'],
                ['icon' => 'bar-chart', 'track' => 'data', 'title' => 'Data Analyst', 'text' => 'Turn raw data into clear insights that guide better decisions.', 'skills' => ['SQL', 'Spreadsheets', 'Visualisation'], 'builds_on' => 'DBMS, Mathematics, Analytics'],
                ['icon' => 'shield', 'track' => 'security', 'title' => 'Cybersecurity Analyst', 'text' => 'Monitor systems, find weaknesses and respond to security threats.', 'skills' => ['Security basics', 'Networking', 'Linux'], 'builds_on' => 'Information security, Networks'],
                ['icon' => 'cloud', 'track' => 'infrastructure', 'title' => 'Cloud Support Associate', 'text' => 'Help deploy, monitor and support applications on cloud platforms.', 'skills' => ['Cloud basics', 'Linux', 'Networking'], 'builds_on' => 'Cloud computing, Operating systems'],
            ],
            'builds_on' => 'Builds on:',
            'alumni_title' => 'Where our alumni work',
            'alumni_link' => 'Placements',
        ],
        'quick' => [
            'label' => 'Quick Access',
            'title' => 'Find what you need',
            'links' => [
                ['icon' => 'book-open', 'title' => 'Curriculum', 'text' => 'What you study, year by year', 'link' => 'programme#curriculum'],
                ['icon' => 'sparkles', 'title' => 'SPYDER symposium', 'text' => 'Events, rules and schedule', 'link' => 'events'],
                ['icon' => 'trophy', 'title' => 'Achievements', 'text' => '{achievement_count} recognitions', 'link' => 'achievements'],
                ['icon' => 'image', 'title' => 'Photo gallery', 'text' => 'Events and activities', 'link' => 'gallery'],
                ['icon' => 'users', 'title' => 'Faculty', 'text' => 'Teachers and mentors', 'link' => 'faculty'],
                ['icon' => 'download', 'title' => 'Downloads', 'text' => 'Syllabus, rules and forms', 'link' => 'news#downloads'],
                ['icon' => 'award', 'title' => 'E-certificates', 'text' => 'SPYDER participants', 'link' => '{certificate_url}'],
                ['icon' => 'graduation-cap', 'title' => 'Admissions', 'text' => 'Apply online', 'link' => '{admissions_url}'],
            ],
        ],
        'faq' => [
            'label' => 'Questions & Answers',
            'title' => 'Frequently asked questions',
        ],
        'cta' => [
            'image' => 'assets/images/campus/students-brochure-sm.webp',
            'title' => 'Ready to start your journey in IT?',
            'text' => 'Applications for {college} are made online through the college admission portal.',
            'primary_button' => 'Apply now',
            'secondary_button' => 'Contact us',
        ],
    ],

    // ---- About ---------------------------------------------------------------------------
    'about' => [
        'meta' => [
            'title' => 'About the Department',
            'description' => 'About the Department of Information Technology at Hindusthan College of Arts & Science, Coimbatore: established 2007, history, vision, mission, infrastructure and career opportunities.',
        ],
        'hero' => [
            'eyebrow' => 'About',
            'title' => '{department}',
            'lede' => 'Since {department_founded}, preparing students to build, manage and secure the information systems that modern organisations run on.',
            'image' => 'assets/images/spyder/spyder-2023-stage-lg.webp',
            'chips' => [
                ['icon' => 'calendar', 'text' => 'Established {department_founded}'],
                ['icon' => 'graduation-cap', 'text' => '{graduates_per_year} graduates every year'],
                ['icon' => 'award', 'text' => 'Best Department, 2020'],
            ],
        ],
        'management' => [
            'label' => 'Our Management',
            'text' => 'The college is run by the {trust}, established in {trust_founded}.',
            'source' => 'Source: [hicas.ac.in, About the Trust]({management_source})',
        ],
        'overview' => [
            'label' => 'Department Overview',
            'title' => 'An IT department focused on practical learning',
            'lede' => 'The {department} at {college}, {city}, was established in {department_founded} and prepares over {graduates} graduates every year to become leaders in academics, industry and government.',
            'paragraphs' => [
                "It offers the {programme} programme, a {duration_phrase} undergraduate degree, and the {pg_programme} postgraduate programme. Internship training programmes and guided project work give students exposure to the industrial environment, supported by the college's placement centre and an alumni network in leading IT companies.",
                'Students learn to program, design databases, build for the web, understand networks and apply security, and they put these skills to work in the lab and in projects. The goal is graduates who understand **how** technology works and can use it confidently in their careers.',
            ],
            'facts' => [
                ['label' => 'College established', 'value' => '{college_founded}'],
                ['label' => 'Department established', 'value' => '{department_founded}'],
                ['label' => 'Programmes offered', 'value' => '{programme_short}, M.Sc. IT'],
                ['label' => 'Affiliation', 'value' => '{affiliation}'],
            ],
            'image' => 'assets/images/spyder/spyder-2024-group-sm.webp',
            'alt' => 'IT department students and faculty at SPYDER 2024',
            'caption' => 'Students and faculty at SPYDER 2024',
        ],
        'vision' => [
            'label' => 'Vision & Mission',
            'label_draft' => 'Our Focus',
            'title' => 'What the department works towards',
            'image' => 'assets/images/achievements/hitron-2023-overall-sm.webp',
            'alt' => '{department} students after winning the Overall Championship at HITRON 2023',
            'caption' => 'HITRON 2023: Overall Championship',
            'vision_heading' => 'Vision',
            'vision_heading_draft' => 'Our aim',
            'mission_heading' => 'Mission',
            'mission_heading_draft' => 'How we get there',
            'established' => 'Established',
            'graduates' => 'Graduates every year',
            'draft_aim' => 'To develop competent and ethical information technology professionals who use technology to create value for industry and society.',
            'draft_points' => [
                'Provide a strong foundation in computing through practical, lab-based learning.',
                'Keep teaching connected to current tools and industry practice.',
                'Encourage problem solving, teamwork, communication and lifelong learning.',
                'Promote the responsible and ethical use of technology.',
            ],
        ],
        'hod' => [
            'label' => 'Head of Department',
            'title' => 'A message from the HOD',
            'title_no_message' => 'Department leadership',
            'button' => 'Meet the faculty',
        ],
        'goals' => [
            'label' => 'Programme Outcomes',
            'title' => 'What our graduates should be able to do',
            'lede' => 'The skills and qualities the {programme_short} programme is designed to develop.',
            'image' => 'assets/images/achievements/techkriti-2024-sm.webp',
            'alt' => 'The IT department team that finished overall runner-up at TechKriti’24',
            'caption' => 'TechKriti’24: overall runner-up',
            'items' => [
                ['icon' => 'code', 'title' => 'Build software', 'text' => 'Design, develop and test applications using sound programming practices.'],
                ['icon' => 'database', 'title' => 'Manage data & systems', 'text' => 'Work with databases, operating systems and networks that organisations depend on.'],
                ['icon' => 'shield', 'title' => 'Work securely', 'text' => 'Apply security principles and act responsibly with technology and data.'],
                ['icon' => 'users', 'title' => 'Communicate & collaborate', 'text' => 'Explain technical ideas clearly and contribute effectively to teams.'],
                ['icon' => 'compass', 'title' => 'Keep learning', 'text' => 'Adapt to new tools and technologies throughout a changing career.'],
                ['icon' => 'lightbulb', 'title' => 'Solve real problems', 'text' => 'Analyse needs and use IT to create practical, useful solutions.'],
            ],
        ],
        'approach' => [
            'label' => 'Teaching Approach',
            'title' => 'How learning works in the department',
            'lede' => 'Every topic moves from idea to practice, so students understand both the "why" and the "how".',
            'image' => 'assets/images/achievements/nexera-2025-sm.webp',
            'alt' => 'Two IT students with their certificates after placing second at NEXERA’25',
            'caption' => 'NEXERA’25: second place',
            'steps' => [
                ['title' => 'Understand the concept', 'text' => 'Classroom sessions explain the theory behind each topic with clear, everyday examples.'],
                ['title' => 'Practise in the lab', 'text' => 'Students write, run and debug programs on real systems to make the idea stick.'],
                ['title' => 'Build something', 'text' => 'Assignments and mini projects bring several topics together into working software.'],
                ['title' => 'Present & reflect', 'text' => 'Seminars and project reviews build confidence in explaining technical work.'],
            ],
        ],
        'values' => [
            'label' => 'Learning Culture',
            'title' => 'What we encourage in every student',
            'image' => 'assets/images/achievements/aic-raise-2024-sm.webp',
            'alt' => 'IT students and faculty with the Best Innovation Project Award from Innovatheathon 2024',
            'caption' => 'Innovatheathon 2024: Best Innovation Project',
            'items' => [
                ['icon' => 'lightbulb', 'title' => 'Curiosity', 'text' => 'Asking questions, exploring new tools and enjoying the process of figuring things out.'],
                ['icon' => 'shield', 'title' => 'Integrity', 'text' => "Honest work, respect for others' ideas and responsible handling of data and systems."],
                ['icon' => 'users', 'title' => 'Collaboration', 'text' => 'Learning with and from classmates, seniors and teachers, the way real IT teams work.'],
                ['icon' => 'award', 'title' => 'Excellence', 'text' => 'Taking pride in work that is correct, well-tested and clearly explained.'],
            ],
        ],
        'history' => [
            'label' => 'History & Development',
            'title' => 'From {department_founded} to today',
            'lede' => "Milestones from the department's published record.",
            'image' => 'assets/images/achievements/best-department-2020-sm.webp',
            'alt' => 'College Day 2020, when the IT department was recognised as Best Department',
            'caption' => 'College Day 2020: Best Department',
            // 'achievement': an entry of the Achievements list; its title / description are used
            // when 'title' / 'text' are left empty, so the milestone stays in step with it
            'milestones' => [
                ['year' => '{department_founded}', 'title' => 'Department established', 'text' => 'Founded with a vision to advance, evolve and enhance students to meet the current needs of the industry.', 'achievement' => ''],
                ['year' => '{first_spyder_year}', 'title' => 'SPYDER in our photo archive', 'text' => "The earliest SPYDER national-level technical symposium in the department's published gallery.", 'achievement' => ''],
                ['year' => '2019', 'title' => '', 'text' => '', 'achievement' => 'mass-green-2019'],
                ['year' => '2020', 'title' => 'Best Department of the college', 'text' => '', 'achievement' => 'best-department-2020'],
                ['year' => '2023', 'title' => '', 'text' => '', 'achievement' => 'hitron-2023-overall'],
                ['year' => '2024', 'title' => 'Students build the SPYDER website', 'text' => 'Online registration and automatic e-certificates, honoured by the Trustee. The same year a team reached the Smart India Hackathon finals.', 'achievement' => ''],
                ['year' => '2025', 'title' => 'Overall winners at Jarvis 1.0, DevFest organisers', 'text' => 'National-level symposium title, and IT students coordinate Google DevFest 2025 for GDG Coimbatore.', 'achievement' => ''],
                ['year' => '2026', 'title' => 'Overall winners at Astound, SPYDER {spyder_edition}', 'text' => 'Five prizes across three events at Astound, followed by the {spyder_edition} edition of SPYDER.', 'achievement' => ''],
            ],
        ],
        'infrastructure' => [
            'label' => 'Infrastructure & Environment',
            'title' => 'Where learning happens',
            'lede' => 'Laboratories, event venues and a culture where students learn by building, presenting and competing.',
            'image' => 'assets/images/spyder/spyder-2018-address-sm.webp',
            'alt' => "SPYDER 2018: address at the inauguration of the department's technical symposium",
            'caption' => 'SPYDER 2018 inauguration',
            'cards' => [
                ['icon' => 'monitor', 'title' => 'Computer laboratories', 'text' => 'Programming, database, networking and project work on industry-standard software.', 'link' => 'facilities'],
                ['icon' => 'presentation', 'title' => 'Bharathiyar Hall', 'text' => "F Block venue that hosts SPYDER, the department's national-level technical symposium.", 'link' => 'events'],
                ['icon' => 'code', 'title' => 'Build culture', 'text' => 'Students build real software for the college, from visitor management to e-certificates.', 'link' => 'student-life#projects'],
                ['icon' => 'book-open', 'title' => 'Library & e-resources', 'text' => 'College library plus free platforms such as NPTEL, SWAYAM and the National Digital Library.', 'link' => 'news#resources'],
            ],
        ],
        'careers' => [
            'label' => 'Career Opportunities',
            'title' => 'Alumni in leading IT companies',
            'lede' => 'The department has produced professionals holding key positions in the IT industry in India and abroad.',
            'button' => 'Placements & careers',
            'source' => 'Department facts from the official [SPYDER website]({source_url}).',
        ],
        'college' => [
            'image' => 'assets/images/campus/campus-aerial-blocks-sm.webp',
            'alt' => 'Aerial view of the {college} campus buildings and grounds',
            'label' => 'Our College',
            'title' => 'Part of {college}',
            'lede' => 'The department is part of {college}, {city}, established in {college_founded} under the Hindusthan Educational and Charitable Trust (founded {trust_founded}).',
            'text' => 'Being part of a multi-disciplinary college means IT students share a campus with peers from many other subjects: useful practice for careers where technology serves every kind of organisation.',
            'link_text' => 'Visit the college website',
        ],
        'cta' => [
            'title' => 'Meet the people and the programme',
            'text' => 'Learn who teaches in the department and what you will study, year by year.',
            'primary_button' => 'The programme',
            'secondary_button' => 'Our faculty',
        ],
    ],

    // ---- Frequently asked questions (Home and Programme pages) ---------------------------
    'faq' => [
        'items' => [
            ['question' => 'What is B.Sc. Information Technology?', 'answer' => 'It is an undergraduate degree focused on how information systems are built and run: programming, databases, web technologies, computer networks, security and cloud computing. The emphasis is on applying technology to solve practical problems.'],
            ['question' => 'How is B.Sc. IT different from B.Sc. Computer Science?', 'answer' => 'The two overlap a lot. Computer Science usually goes deeper into theory, such as algorithms and computation. Information Technology leans towards applying technology: building applications, managing data, and running networks and systems for organisations.'],
            ['question' => 'Who can apply, and how?', 'answer' => 'Eligibility is set by the college as per university norms. Applications are made online through the [college admission portal]({admissions_url}). For specific questions, please [contact the college](contact).'],
            ['question' => 'Do I need to know programming before joining?', 'answer' => 'No. The first year starts with programming fundamentals, so curiosity and a willingness to practise matter more than previous experience.'],
            ['question' => 'What can I do after graduating?', 'answer' => 'You can start a career in roles such as software or web development, system and network administration, database work, data analysis or IT support, or continue to higher studies like M.Sc. IT, MCA or an MBA. See [Careers & higher studies](careers).'],
        ],
    ],

    // ---- Inner pages: banner + search-engine text -----------------------------------------
    'programme' => [
        'meta' => [
            'title' => 'B.Sc. Information Technology Programme',
            'description' => 'B.Sc. Information Technology at Hindusthan College of Arts & Science, Coimbatore: programme details, curriculum overview, skills you will gain and how to apply.',
        ],
        'hero' => [
            'eyebrow' => 'Academics',
            'title' => '{programme}',
            'lede' => 'A {duration_phrase} undergraduate degree that takes you from your first program to a complete final-year project.',
            'image' => 'assets/images/achievements/visitor-management-system-lg.webp',
            'chips' => [
                ['icon' => 'calendar', 'text' => '{duration} · {semesters} semesters'],
                ['icon' => 'graduation-cap', 'text' => '{level}'],
                ['icon' => 'building', 'text' => 'Autonomous college'],
            ],
        ],
    ],
    'faculty' => [
        'meta' => [
            'title' => 'Faculty',
            'description' => 'Faculty of the Department of Information Technology, Hindusthan College of Arts & Science, Coimbatore.',
        ],
        'hero' => [
            'eyebrow' => 'Faculty',
            'title' => 'The people who teach and mentor our students',
            'lede' => 'Meet the faculty of the {department}: teachers, lab mentors, project guides and event coordinators.',
            'image' => 'assets/images/spyder/spyder-2021-dais-lg.webp',
            'chips' => [
                // shown as 'fallback' while no faculty member is listed
                ['icon' => 'users', 'text' => '{faculty_count} faculty members', 'fallback' => 'Teachers, mentors & guides'],
                ['icon' => 'graduation-cap', 'text' => 'UG & PG teaching', 'fallback' => ''],
                ['icon' => 'sparkles', 'text' => 'SPYDER mentors', 'fallback' => ''],
            ],
        ],
    ],
    'facilities' => [
        'meta' => [
            'title' => 'Labs & Facilities',
            'description' => 'Computer laboratories, development tools and learning resources available to B.Sc. IT students at Hindusthan College of Arts & Science, Coimbatore.',
        ],
        'hero' => [
            'eyebrow' => 'Facilities',
            'title' => 'Labs, tools and resources for hands-on learning',
            'lede' => 'Where B.Sc. IT students practise programming, build projects and explore new technology.',
            'image' => 'assets/images/site/seminar-hall.jpg',
            'chips' => [
                ['icon' => 'monitor', 'text' => 'Computer laboratories'],
                ['icon' => 'presentation', 'text' => 'Bharathiyar Hall, F Block'],
                ['icon' => 'book-open', 'text' => 'Library & e-resources'],
            ],
        ],
    ],
    'events' => [
        'meta' => [
            'title' => 'Events & SPYDER Symposium',
            'description' => 'SPYDER, the national-level technical symposium of the Department of IT, Hindusthan College of Arts & Science: events, rules, schedule, prizes, organisers and past editions.',
        ],
        'hero' => [
            'eyebrow' => 'Events',
            'title' => '{spyder_name} {spyder_edition}: {spyder_tagline}',
            'lede' => 'The annual symposium of the {spyder_organiser}, together with the competitions, fests and activities that keep the department busy all year.',
            'image' => 'assets/images/spyder/spyder-2026-stage-lg.webp',
            'chips' => [
                ['icon' => 'calendar', 'text' => '{spyder_date}'],
                ['icon' => 'map-pin', 'text' => '{spyder_venue}'],
                ['icon' => 'trophy', 'text' => '{spyder_event_count} events'],
                ['icon' => 'image', 'text' => '{spyder_editions} editions in our gallery'],
            ],
        ],
    ],
    'spyder' => [
        'meta' => [
            'title' => '{spyder_name} {spyder_edition} Technical Symposium',
            'description' => 'SPYDER, the National Level Technical Symposium of the Department of IT, Hindusthan College of Arts & Science: events, rules, paper tracks, schedule, prizes, organisers and past editions.',
        ],
    ],
    'hilaricas' => [
        'meta' => [
            'title' => 'HiLARICAS {hilaricas_edition} Cultural Fest',
            'description' => 'HiLARICAS, the intercollegiate cultural fest of Hindusthan College of Arts & Science, Coimbatore: all events, rules, team sizes, timings, prizes and past organising teams.',
        ],
    ],
    'gallery' => [
        'meta' => [
            'title' => 'Photo Gallery',
            'description' => 'Photo gallery of the Department of IT, Hindusthan College of Arts & Science: HiLARICAS cultural fest, SPYDER symposium, technical events, celebrations, student activities and campus.',
        ],
        'hero' => [
            'eyebrow' => 'Gallery',
            'kicker' => 'Department of Information Technology',
            'title' => 'Moments that *define* the department',
            'lede' => 'The HiLARICAS fest, SPYDER symposium stages, prize-winning projects, celebrations and campus life, told through {photo_count} genuine photographs.',
            'image' => 'assets/images/spyder/spyder-2025-group-sm.webp',
            'primary_button' => 'HiLARICAS gallery',
            'secondary_button' => 'SPYDER gallery',
            'photos' => 'photos',
            'galleries' => 'event galleries',
            'years' => 'years covered',
        ],
        'albums' => [
            'hilaricas_title' => 'HiLARICAS Gallery',
            'hilaricas_lede' => 'The intercollegiate cultural fest of Hindusthan College of Arts & Science: the official fest poster, scenes from the official promo video and the student teams who organised each edition.',
            'spyder_title' => 'SPYDER Gallery',
            'spyder_lede' => '{spyder_tagline} conducted every year by the {spyder_organiser}: inaugurations, competitions, prize ceremonies and the student teams behind them.',
        ],
    ],
    'achievements' => [
        'meta' => [
            'title' => 'Achievements & Placements',
            'description' => 'Student and department achievements of the Department of IT, Hindusthan College of Arts & Science: technical contests, hackathons, student projects, sports, cultural events and placements.',
        ],
        'hero' => [
            'eyebrow' => 'Achievements',
            'kicker' => 'Hall of Fame',
            'title' => 'Achievements that make the department *proud*',
            'lede' => 'Symposium titles, hackathon finals, software built for the college, national-level sports and more, earned by the students of the {department}.',
            'image' => 'assets/images/achievements/jarvis-2025-overall-lg.webp',
            'chips' => [
                ['icon' => 'trophy', 'text' => '{achievement_count} recognitions'],
                ['icon' => 'calendar', 'text' => '{first_year} - {last_year}'],
                ['icon' => 'award', 'text' => 'Best Department, {best_department_year}'],
            ],
        ],
        'stats' => [
            'recognitions' => 'Recognitions listed on this page',
            'technical' => 'Technical contest results & hackathons',
            'projects' => 'Software projects built for the college',
            'sports' => 'Sports & yoga honours, up to national level',
        ],
    ],
    'student-life' => [
        'meta' => [
            'title' => 'Student Corner',
            'description' => 'Student Corner of the Department of IT, Hindusthan College of Arts & Science: student projects, the SPYDER web team, clubs, coding activities, certifications and internships.',
        ],
        'hero' => [
            'eyebrow' => 'Student Corner',
            'title' => 'Code, create and connect beyond the classroom',
            'lede' => 'Software built for the college, websites run by students, hackathon finals and the people who make every event happen.',
            'image' => 'assets/images/spyder/spyder-2025-volunteers-lg.webp',
            'chips' => [
                ['icon' => 'code', 'text' => '{project_count} student-built software projects'],
                ['icon' => 'users', 'text' => '{organiser_count} SPYDER student organisers'],
                ['icon' => 'trophy', 'text' => 'Smart India Hackathon finalists'],
            ],
        ],
    ],
    'careers' => [
        'meta' => [
            'title' => 'Placements & Careers',
            'description' => 'Placements, recruiters, career paths, internships, higher studies and certifications for B.Sc. Information Technology graduates of Hindusthan College of Arts & Science.',
        ],
        'hero' => [
            'eyebrow' => 'Placements & Careers',
            'title' => 'Placements, careers and higher studies after B.Sc. IT',
            'lede' => 'IT alumni work at companies such as Infosys, Wipro, TCS and Accenture, and IT skills are needed in almost every industry, from banks to hospitals and government.',
            'image' => 'assets/images/spyder/spyder-2024-stage-lg.webp',
            'chips' => [
                ['icon' => 'briefcase', 'text' => '{recruiter_count} leading recruiters'],
                ['icon' => 'building', 'text' => 'College placement centre'],
                ['icon' => 'users', 'text' => 'Internship training'],
            ],
        ],
    ],
    'news' => [
        'meta' => [
            'title' => 'News & Resources',
            'description' => 'News, announcements, downloads and academic resources from the Department of Information Technology, Hindusthan College of Arts & Science, Coimbatore.',
        ],
        'hero' => [
            'eyebrow' => 'News & Resources',
            'title' => 'News, notices and student resources',
            'lede' => 'Department announcements, event updates, downloads and trusted learning resources, all in one place.',
            'image' => 'assets/images/spyder/spyder-2023-team-lg.webp',
            'chips' => [
                ['icon' => 'megaphone', 'text' => '{announcement_count} announcements'],
                ['icon' => 'download', 'text' => '{download_count} downloads'],
                ['icon' => 'book-open', 'text' => '{resource_count} learning resources'],
            ],
        ],
    ],
    'contact' => [
        'meta' => [
            'title' => 'Contact',
            'description' => 'Contact the Department of Information Technology, Hindusthan College of Arts & Science, Coimbatore.',
        ],
        'hero' => [
            'eyebrow' => 'Contact',
            'title' => 'Get in touch',
            'lede' => 'Questions about the programme, admissions, SPYDER or the department? Here is how to reach us.',
            'image' => 'assets/images/site/campus-building.jpg',
            'chips' => [
                ['icon' => 'map-pin', 'text' => '{address} - {postcode}'],
                ['icon' => 'phone', 'text' => '{phone}'],
                ['icon' => 'mail', 'text' => '{spyder_email}'],
            ],
        ],
    ],
];
