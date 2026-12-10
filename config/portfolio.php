<?php

return [

    'name' => 'Robin Karmakar',
    'initials' => 'RK',
    'title' => 'Full Stack Developer',
    'specialization' => 'Flutter & Laravel',

    'intro' => 'Full Stack Developer building modern web and mobile applications with Flutter and Laravel. Passionate about clean code, better user experience and continuous learning.',

    'greeting' => "Hello, I'm",

    /*
     | Availability badge. Set 'show' to true ONLY if it is currently accurate.
     */
    'availability' => [
        'show' => false,
        'text' => 'Available for Opportunities',
    ],

    /*
     | Social links. Leave as null to hide the icon.
     | Example: 'github' => 'https://github.com/your-username',
     */
    'social' => [
        'github' => null,
        'linkedin' => null,
        'email' => null, // example: 'you@example.com'
    ],

    /*
     | Files inside the /public folder.
     */
    'cv_file' => 'cv/Robin-Karmakar-CV.pdf',
    'profile_photo' => 'images/profile.jpg',
    /*
     | About Me section.
     */
    'about' => [
        'heading' => 'Turning Ideas Into Powerful Solutions.', // এখন আর দেখানো হয় না, রেখে দিলাম

        'paragraphs' => [
            "I'm Robin Karmakar, a Full Stack Developer who builds mobile apps with Flutter and web applications with Laravel. I enjoy turning real-world needs into clean, usable software.",
            'I learn by building complete projects, from the interface and the database to the logic that connects them. My focus is on writing clear, maintainable code and creating products that are simple to use.',
        ],

        'projects' => [
            [
                'name' => 'Dokandar',
                'summary' => 'Flutter & Firebase POS Application',
                'icon' => 'phone',
                'status' => null,
            ],
            [
                'name' => 'MUSICO',
                'summary' => 'Flutter Music Player App',
                'icon' => 'music',
                'status' => null,
            ],
            [
                'name' => 'VÉNORA',
                'summary' => 'Laravel Fashion E-commerce',
                'icon' => 'bag',
                'status' => 'Under Development',
            ],
        ],

        'focus' => [
            ['label' => 'Mobile Application Development', 'icon' => 'phone', 'description' => 'Building mobile apps with Flutter and Dart.'],
            ['label' => 'Backend Development', 'icon' => 'server', 'description' => 'Building web applications with Laravel and PHP.'],
            ['label' => 'Database Management', 'icon' => 'database', 'description' => 'Working with MySQL and Firebase.'],
        ],
    ],

    /*
     | Technical skills. Only list what you genuinely know.
     */
    'skills' => [
        ['title' => 'Mobile Development', 'icon' => 'phone', 'items' => ['Flutter', 'Dart']],
        ['title' => 'Backend Development', 'icon' => 'server', 'items' => ['Laravel', 'PHP']],
        ['title' => 'Frontend Development', 'icon' => 'code', 'items' => ['HTML', 'CSS', 'JavaScript', 'Tailwind CSS']],
        ['title' => 'Database & Tools', 'icon' => 'database', 'items' => ['MySQL', 'Firebase', 'Git', 'GitHub']],
    ],
];