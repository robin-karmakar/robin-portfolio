<?php

return [

    'name' => 'Robin Karmakar',
    'initials' => 'RK',
    'title' => 'Full Stack Developer',
    'specialization' => 'Flutter and Laravel',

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
        'github' => 'https://github.com/robin-karmakar',
        'linkedin' => 'https://www.linkedin.com/in/robin-karmakar01',
        'email' => 'robinkarmakar0011@gmail.com',
        'phone' => '01626013382',
    ],

    /*
     | Files inside the /public folder.
     | The Download CV button only appears when the CV file exists.
     */
    'cv_file' => 'cv/Robin_CV.pdf',
    'profile_photo' => 'images/profile.jpg',

    /*
     | About Me section.
     */
    'about' => [
        // Currently not displayed in the layout. Kept for possible future use.
        'heading' => 'Turning Ideas Into Powerful Solutions.',

        'paragraphs' => [
            "I'm Robin Karmakar, a Full Stack Developer who builds mobile apps with Flutter and web applications with Laravel. I enjoy turning real-world needs into clean, usable software.",
            'I learn by building complete projects, from the interface and the database to the logic that connects them. My focus is on writing clear, maintainable code and creating products that are simple to use.',
        ],

        // Small summary cards shown in the About section.
        // Set 'status' to null for finished projects.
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

        // The three focus areas shown next to the About text.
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

    /*
     | Featured projects.
     | - github / demo / download: leave as null to hide that button.
     | - slug: also used to find the screenshot at
     |   public/images/projects/{slug}.webp (or .jpg / .jpeg / .png)
     | - status: shows a badge on the card. Use null for finished projects.
     | - frame: 'phone' (portrait phone mockup) or 'browser' (landscape browser frame).
     | - accent: color of the soft glow behind the preview image.
     */
    'projects' => [
        [
            'slug' => 'dokandar',
            'name' => 'Dokandar',
            'category' => 'Mobile App',
            'type' => 'Shop Management & POS Application',
            'description' => 'A mobile shop management and POS application for small businesses.',
            'status' => null,
            'icon' => 'phone',
            'frame' => 'phone',
            'accent' => 'rgba(201,165,92,0.18)', // soft gold glow
            'features' => [
                'Sales management',
                'Inventory management',
                'Expense tracking',
                'Digital receipts',
                'Offline-first functionality',
            ],
            'tech' => ['Flutter', 'Dart', 'Firebase'],
            'github' => 'https://github.com/robin-karmakar/dokandar',
            'demo' => null,
            'download' => null,
        ],
        [
            'slug' => 'musico',
            'name' => 'MUSICO',
            'category' => 'Mobile App',
            'type' => 'Online & Local Music Player',
            'description' => 'A Flutter-based music player supporting online streaming and local device music playback.',
            'status' => null,
            'icon' => 'music',
            'frame' => 'phone',
            'accent' => 'rgba(124,58,237,0.22)', // soft purple glow
            'features' => [
                'Online music streaming',
                'Local music playback',
                'Playlists and favorites',
                'Background playback',
                'Notification controls',
            ],
            'tech' => ['Flutter', 'Dart'],
            'github' => 'https://github.com/robin-karmakar/musico',
            'demo' => null,
            'download' => null, // put a real APK link here to show a Download button
        ],
        [
            'slug' => 'venora',
            'name' => 'VÉNORA',
            'category' => 'Web App',
            'type' => 'Fashion E-commerce Website',
            'description' => 'A single-vendor fashion e-commerce platform with a premium shopping experience and an administrative management system.',
            'status' => 'Under Development',
            'icon' => 'bag',
            'frame' => 'browser',
            'accent' => 'rgba(201,165,92,0.14)', // soft gold glow
            'features' => [
                'Product browsing',
                'Shopping cart',
                'Dynamic pricing',
                'Discount management',
                'Admin panel',
            ],
            'tech' => ['Laravel', 'PHP', 'MySQL', 'Blade', 'Tailwind CSS'],
            'github' => 'https://github.com/robin-karmakar/venora',
            'demo' => null, // keep null until a real live site exists
            'download' => null,
        ],
    ],
    /*
     | Education. Add more entries to this list if needed.
     | Only include information that is accurate.
     */
    'education' => [
        [
            'degree' => 'B.Sc. in Computer Science & Engineering',
            'institution' => 'Premier University, Chattogram',
            'period' => '2022 – 2026',
        ],
        [
            'degree' => 'Higher Secondary Certificate (HSC)',
            'institution' => 'Islamia Degree College, Chattogram',
            'period' => '2019 – 2021',
        ],
    ],
    /*
     | Contact form. The recipient comes from .env so it never appears in the page source.
     */
    'contact_recipient' => env('CONTACT_RECIPIENT_EMAIL'),
];