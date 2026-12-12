<?php

/*
|--------------------------------------------------------------------------
| HiLARICAS - intercollegiate cultural fest of Hindusthan College of Arts & Science
|--------------------------------------------------------------------------
| Shown on the /hilaricas page (resources/views/pages/hilaricas.blade.php).
| Like the other content files in config/ (spyder.php, achievements.php ...),
| this is the single place to update the fest. Nothing here is invented:
|
|   site      = https://www.hilaricas.com/ (home, team and management pages)
|   brochure  = the official HiLARICAS 2026 brochure (PDF linked from the site)
|   video     = the official promo video on the site
|
| To update for a new edition: change 'edition', 'date', the events and
| 'brochure_url'; add the new organising team at the top of 'teams'.
| Leave a value null when it is not published - the page then hides it.
|
| Event images live in public/assets/images/hilaricas/events/{slug}.webp
| (copied from the official site). 'fit' => 'contain' shows illustrated
| artwork (with text in it) uncropped; photos use the default 'cover'.
*/

return [

    'name' => 'HiLARICAS',
    'edition' => 2026,
    'tagline' => 'Infusing the spirit of youth...',                // site + brochure
    'type' => 'An intercollegiate cultural fest',                  // site + brochure
    'college' => 'Hindusthan College of Arts & Science (Autonomous), Coimbatore',

    // Brochure page 2: "February 14, Saturday, 2026 - Time: 8.59 AM";
    // rule 4: "Registration ... will begin at 8:00 AM ... events will commence by 8:59AM".
    'date' => '2026-02-14',
    'start_time' => '8:59 AM',
    'registration_time' => '8:00 AM',
    'venue' => 'Hindusthan College of Arts & Science campus',     // brochure page 2

    // Site: "celebrating 27 years of legacy". Promo video: "More than 10000+ audience".
    'legacy_years' => 27,
    'audience' => '10,000+',

    // Brochure page 2 (welcome text), quoted.
    // Site home page, the opening block beside the campus photo (word for word; in the page
    // ":college" is shown in bold and ":logo" as the small HiLARICAS logo).
    'intro' => [
        'Hilaricas isn\'t just a festival; it’s a grand celebration of talent, diversity, and boundless creativity! Hosted by the prestigious :college, :logo is where tradition meets innovation, and art blends with culture to create an unforgettable experience.',
        'From breathtaking performances to inspiring showcases of creativity, the culturals embody the spirit of unity and artistic excellence. It’s a place where boundaries dissolve, and imagination takes center stage, leaving every participant and visitor with cherished memories and a renewed appreciation for cultural and artistic expression.',
    ],
    'intro_photo' => ['src' => 'assets/images/site/campus-aerial.jpg', 'w' => 1080, 'h' => 720, 'alt' => 'Aerial view of the Hindusthan College of Arts & Science campus, Coimbatore'],
    'welcome' => 'We cordially welcome you to step into our world where the echoes of the past meet the rhythm of the future.',
    'about' => [
        'Our cultural event is a living and breathing tapestry of human expression, bridging generations and blurring borders to bring like-minded youngsters together.',
        'Join us as we celebrate the rich tapestry of our global heritage in the form of captivating dance performances and stunning fashion shows, all showcased at one venue: the Hindusthan campus.',
    ],
    // Site home page: what the fest includes.
    'includes' => ['Dance', 'Music', 'Skits', 'Photography', 'Web designing'],

    'registration' => [
        'fee' => 'Free',                                           // brochure cover: "Free registration"
        'notes' => [                                               // site + brochure rules 1-4
            'Every participant fills in the registration form, signed by the Principal, Director or Head of the Department.',
            'A hard copy of the registration form is submitted at the registration desk by 8:30 AM on the day of the fest.',
            'Participants bring their identity card and bonafide certificate, produced at the time of registration.',
            'Participants collect their participant card and lunch token for their team at registration.',
        ],
    ],

    'links' => [
        'website' => 'https://www.hilaricas.com/',
        'brochure' => 'https://www.hilaricas.com/assets/files/Hilaricas_2026_Brochre.pdf',
        'instagram' => 'https://www.instagram.com/hilaricasofficial',
        'telegram' => 'https://t.me/hilaricas',
    ],
    'email' => 'hilaricas@hicas.ac.in',

    // Official logo files from the website (assets/images/logo/): red "Hi" + black
    // letters for light backgrounds, red + white for dark ones. The black/red file on
    // the site is only 500 px wide, so the sharp copy here is the site's 1600 px
    // red/white artwork with its white letters set to the black of the official file.
    'logo' => [
        'red_black' => 'assets/images/hilaricas/logo-red-black.webp',
        'red_white' => 'assets/images/hilaricas/logo-red-white.webp',
        'width' => 1499,
        'height' => 250,
    ],

    'media' => [
        // a short silent cut of the official promo video, used behind the page heading
        'hero_video' => 'assets/video/hilaricas-hero-loop.mp4',
        'hero_poster' => 'assets/images/hilaricas/stage-dance',    // -sm / -lg .webp
        // the full official promo video (re-encoded at 960 px to keep the page light)
        'video' => 'assets/video/hilaricas-2026.mp4',
        'video_poster' => 'assets/images/hilaricas/crowd',
    ],

    // Filter groups on the page. The brochure itself splits the fest into
    // On-stage and Off-stage; each event keeps that in 'stage'.
    'categories' => [
        'on-stage' => 'On-Stage',
        'creative' => 'Creative',
        'technical' => 'Technical',
        'competitions' => 'Competitions',
    ],

    // One entry per event, in brochure order (codes H01-H16). Rules are quoted
    // from the brochure; 'prizes' are the three cash amounts it lists.
    'events' => [
        ['code' => 'H01', 'slug' => 'group-dance', 'name' => 'Group Dance', 'category' => 'on-stage', 'stage' => 'On-stage',
            'time' => '10:00 AM', 'team' => 'Minimum six participants per team', 'duration' => '5-7 minutes', 'topic' => null,
            'rules' => ['Attractive costume is mandatory.', 'Vulgarity in any form will lead to disqualification.'],
            'prizes' => [15000, 12000, 10000]],

        ['code' => 'H02', 'slug' => 'fashion-show', 'name' => 'Fashion Show', 'category' => 'on-stage', 'stage' => 'On-stage',
            'time' => '3:00 PM', 'team' => 'Minimum six participants per team', 'duration' => '7 minutes', 'topic' => 'Theme can be chosen by the team',
            'rules' => ['Attractive costume is mandatory.'],
            'prizes' => [15000, 12000, 10000]],

        ['code' => 'H03', 'slug' => 'adaptune', 'name' => 'Adaptune', 'subtitle' => 'Prelims & Finals', 'category' => 'competitions', 'stage' => 'Off-stage',
            'time' => '10:30 AM', 'team' => null, 'duration' => '2 minutes', 'topic' => null,
            'rules' => ['Attractive costume is mandatory.'],
            'prizes' => [3000, 2500, 2000]],

        ['code' => 'H04', 'slug' => 'facial-painting', 'name' => 'Facial Painting', 'category' => 'creative', 'stage' => 'Off-stage',
            'time' => '10:00 AM', 'team' => 'Two participants per team', 'duration' => '1 hour', 'topic' => 'Theme will be given on the spot',
            'rules' => ['Materials must be brought by the participants.'],
            'prizes' => [4000, 3000, 2000]],

        ['code' => 'H05', 'slug' => 'paattukuu-paattu', 'name' => 'Paattukuu Paattu', 'category' => 'competitions', 'stage' => 'Off-stage',
            'time' => '10:30 AM', 'team' => 'Two participants per team', 'duration' => null, 'topic' => null,
            'rules' => [],
            'prizes' => [4000, 3000, 2000]],

        ['code' => 'H06', 'slug' => 'quiz', 'name' => 'Quiz', 'subtitle' => 'Prelims & Finals', 'category' => 'technical', 'stage' => 'Off-stage',
            'time' => 'Prelims 10:30 AM · Finals 2:30 PM', 'team' => 'Two participants per team', 'duration' => null, 'topic' => 'General knowledge',
            'rules' => [], 'fit' => 'contain',
            'prizes' => [4000, 3000, 2000]],

        ['code' => 'H07', 'slug' => 'rangoli', 'name' => 'Rangoli', 'category' => 'creative', 'stage' => 'Off-stage',
            'time' => '11:30 AM', 'team' => 'Two participants per team', 'duration' => '1 hour', 'topic' => 'Theme will be given on the spot',
            'rules' => ['Materials must be brought by the participants.'],
            'prizes' => [3000, 2000, 1500]],

        ['code' => 'H08', 'slug' => 'tamil-speech', 'name' => 'பேச்சுப் போட்டி', 'english' => 'Tamil Speech Competition', 'lang' => 'ta', 'category' => 'competitions', 'stage' => 'Off-stage',
            'time' => '11:30 AM', 'team' => 'One participant per college', 'duration' => null, 'topic' => 'தலைப்பு: என்று தணியும்',
            'rules' => ['Rules will be given on the spot.'], 'fit' => 'contain',
            'prizes' => [3500, 2500, 2000]],

        ['code' => 'H09', 'slug' => 'nail-art', 'name' => 'Nail Art', 'category' => 'creative', 'stage' => 'Off-stage',
            'time' => '12:01 PM', 'team' => 'Two participants per team', 'duration' => '1 hour', 'topic' => 'Theme will be given on the spot',
            'rules' => ['Materials must be brought by the participants.'],
            'prizes' => [4000, 3000, 2000]],

        ['code' => 'H10', 'slug' => 'tamil-poetry', 'name' => 'கவிதைப் போட்டி', 'english' => 'Tamil Poetry Competition', 'lang' => 'ta', 'category' => 'competitions', 'stage' => 'Off-stage',
            'time' => '12:30 PM', 'team' => 'One participant per college', 'duration' => '1 hour', 'topic' => 'தலைப்பு: வர்ணம் மாறிய வாழ்கை',
            'rules' => ['Rules will be given on the spot.'], 'fit' => 'contain',
            'prizes' => [3500, 2500, 2000]],

        ['code' => 'H11', 'slug' => 'dumb-charades', 'name' => 'Dumb Charades', 'category' => 'competitions', 'stage' => 'Off-stage',
            'time' => '12:30 PM', 'team' => 'Three participants per team', 'duration' => null, 'topic' => null,
            'rules' => ['Rules will be given on the spot.'], 'fit' => 'contain',
            'prizes' => [3500, 2500, 2000]],

        ['code' => 'H12', 'slug' => 'mehandi', 'name' => 'Mehandi', 'category' => 'creative', 'stage' => 'Off-stage',
            'time' => '2:30 PM', 'team' => 'Two participants per team', 'duration' => '1 hour', 'topic' => null,
            'rules' => ['Materials must be brought by the participants.'],
            'prizes' => [2500, 2000, 1500]],

        ['code' => 'H13', 'slug' => 'pencil-sketching', 'name' => 'Pencil Sketching', 'category' => 'creative', 'stage' => 'Off-stage',
            'time' => '2:30 PM', 'team' => 'One participant per college', 'duration' => '1 hour', 'topic' => null,
            'rules' => ['Materials must be brought by the participants.'], 'fit' => 'contain',
            'prizes' => [3000, 2000, 1500]],

        ['code' => 'H14', 'slug' => 'web-designing', 'name' => 'Web Designing', 'category' => 'technical', 'stage' => 'Off-stage',
            'time' => '3:00 PM', 'team' => 'One participant per college', 'duration' => '1 hour', 'topic' => 'Theme will be given on the spot',
            'rules' => [],
            'prizes' => [3000, 2000, 1500]],

        ['code' => 'H15', 'slug' => 'photography', 'name' => 'Photography', 'category' => 'creative', 'stage' => 'Off-stage',
            'time' => '3:00 PM', 'team' => 'Only one participant per college', 'duration' => null, 'topic' => 'Unnoticed Streets',
            'rules' => ['One hard copy should be submitted on the day of the event.', 'Photo print size: 12 × 8 inches.'],
            'prizes' => [4000, 3000, 2000]],

        ['code' => 'H16', 'slug' => 'reels', 'name' => 'Reels', 'category' => 'creative', 'stage' => 'Off-stage',
            'time' => '3:00 PM', 'team' => 'Maximum two participants per team', 'duration' => null, 'topic' => '"Change in 60 seconds" or "Frame to Fame"',
            'rules' => ['Reels should be in vertical format.', 'Reels video should be submitted in a pen drive on the day of the event.', 'Sent to: hilaricasreels@gmail.com'],
            'fit' => 'contain',
            'prizes' => [4000, 3000, 2000]],
    ],

    // Brochure "Rules and Regulations" (contact numbers left out; see 'email').
    'general_rules' => [
        'Registration forms should contain the correct information and be duly signed by the Co-ordinator or Principal.',
        'If accommodation is required, register your name with Team HiLARICAS / the Students Co-ordinator on or before 13 February 2026.',
        'All participants should bring their identity card and bonafide certificate, to be produced at the time of registration.',
        'Registration begins at 8:00 AM on 14 February 2026 and the events commence by 8:59 AM. Participants collect their participant card and lunch token for their team.',
        'The venue of each event will be announced on the day at the registration counter.',
        'The decision of the judges will be final and binding in all events.',
        'Only participants and staff-in-charge will be allowed inside the campus.',
        'Violation of the rules and regulations will lead to disqualification. Vulgarity in any form will lead to disqualification.',
        'Snake dance and fire dance are not allowed.',
    ],

    // Site, Team page.
    // Site, Team page: "Strength Of HiLARICAS" organizing committee (photos from hilaricas.com).
    'organisers' => [
        ['role' => 'Patron', 'name' => 'Dr. A. Ponnusamy', 'title' => 'Principal, Hindusthan College of Arts & Science', 'photo' => 'assets/images/hilaricas/organisers/patron-ponnusamy.webp', 'size' => 315],
        ['role' => 'Co-ordinator', 'name' => 'Dr. V. Saravanan', 'title' => 'Professor & Head, Department of Information Technology', 'note' => 'Co-ordinator of HiLARICAS for 18 years', 'photo' => 'assets/images/hilaricas/organisers/coordinator-saravanan.webp', 'size' => 480],
    ],

    // Site, Team page: organising-team photo of each edition and its student chairmen.
    'teams' => [
        ['year' => 2026, 'photo' => 'assets/images/hilaricas/teams/team-2026', 'chairmen' => ['Thamaraiselvan A (PG, II M.Sc. IT)', 'Kirthic Kiran P (UG, III BBA CA)']],
        ['year' => 2025, 'photo' => 'assets/images/hilaricas/teams/team-2025', 'chairmen' => ['Karthick N (PG, I M.Sc. IT)', 'Prakash M (UG, III BBA)']],
        ['year' => 2024, 'photo' => 'assets/images/hilaricas/teams/team-2024', 'chairmen' => ['Manikandan (II M.Sc. IT)']],
        ['year' => 2023, 'photo' => 'assets/images/hilaricas/teams/team-2023', 'chairmen' => ['Suhail (II M.Com IB)']],
        ['year' => 2020, 'photo' => 'assets/images/hilaricas/teams/team-2020', 'chairmen' => ['Abiraam (UG, III BBA)']],
        ['year' => 2019, 'photo' => 'assets/images/hilaricas/teams/team-2019', 'chairmen' => []],
    ],
];
