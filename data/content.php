<?php
declare(strict_types=1);

/**
 * SHEILD Platform Content & Structured Data
 * Single source of truth for sections, cards, modals, legal awareness, and helplines.
 */

$siteConfig = [
    'name' => 'SHEILD',
    'acronym' => 'Safety, Help, Empowerment, Information, Learning and Dignity',
    'tagline' => 'Safe. Aware. Empowered.',
    'title' => 'SHEILD — Women Safety & Awareness Platform',
    'description' => 'SHEILD educates women about personal safety, Indian legal rights, cyber awareness, emergency assistance, and self-protection. Safety is a Right, Not a Privilege.',
    'year' => '2026',
];

$navItems = [
    ['id' => 'home', 'label' => 'Home'],
    ['id' => 'about', 'label' => 'About'],
    ['id' => 'safety-tips', 'label' => 'Safety Tips'],
    ['id' => 'know-your-rights', 'label' => 'Know Your Rights'],
    ['id' => 'cyber-safety', 'label' => 'Cyber Safety'],
    ['id' => 'emergency-help', 'label' => 'Emergency Help'],
    ['id' => 'contact', 'label' => 'Contact'],
];

$heroHighlights = [
    [
        'icon' => 'shield-check',
        'label' => 'Safety Tips',
        'href' => '#safety-tips',
    ],
    [
        'icon' => 'megaphone',
        'label' => 'Awareness Resources',
        'href' => '#about',
    ],
    [
        'icon' => 'phone-call',
        'label' => 'Emergency Helplines',
        'href' => '#emergency-help',
    ],
    [
        'icon' => 'users',
        'label' => 'Support Community',
        'href' => '#contact',
    ],
];

$aboutValues = [
    [
        'icon' => 'eye',
        'title' => 'Awareness',
        'description' => 'Cultivating everyday vigilance, recognising early warning signs, and understanding digital and physical risk environments.',
    ],
    [
        'icon' => 'book-open',
        'title' => 'Education',
        'description' => 'Translating Indian legal protections, workplace safeguards, and cybercrime reporting procedures into clear, practical knowledge.',
    ],
    [
        'icon' => 'heart-handshake',
        'title' => 'Empowerment',
        'description' => 'Building confidence through informed boundaries, verified helpline access, and supportive community solidarity.',
    ],
];

$safetyTips = [
    [
        'id' => 'public-safety',
        'icon' => 'shield-check',
        'badge' => 'Everyday',
        'title' => 'Public Safety',
        'summary' => 'Practical habits for navigating streets, public spaces, and late-evening commutes with confidence.',
        'points' => [
            'Stay aware of your surroundings.',
            'Prefer well-lit and populated routes.',
            'Share travel details with someone you trust.',
        ],
        'modal' => [
            'subtitle' => 'Navigating Public Spaces Safely',
            'overview' => 'Situational clarity in public spaces reduces vulnerability and helps you respond early if something feels off.',
            'checklist' => [
                'Keep one ear free when wearing headphones so you can hear footsteps, traffic, and announcements.',
                'Identify safe public checkpoints along regular routes—such as 24-hour pharmacies, metro stations, or police booths.',
                'Share live trip status or arrival check-ins with a trusted friend or family member when travelling after dark.',
                'Hold your bag securely on the side away from traffic and keep your phone charged with quick-dial numbers accessible.',
            ],
        ],
    ],
    [
        'id' => 'workplace-safety',
        'icon' => 'briefcase',
        'badge' => 'Professional',
        'title' => 'Workplace Safety',
        'summary' => 'Understanding institutional protections, reporting channels, and professional boundaries at work.',
        'points' => [
            'Understand workplace safety policies.',
            'Know how to report harassment.',
            'Identify available support channels.',
        ],
        'modal' => [
            'subtitle' => 'Safe & Respectful Work Environments',
            'overview' => 'Every employee, intern, and visitor has the right to a safe workplace free from intimidation or harassment.',
            'checklist' => [
                'Review your organisation’s Prevention of Sexual Harassment (POSH) policy and locate the Internal Committee (IC) contact details.',
                'Keep dated records of unwanted behaviour—including emails, messages, screenshots, and witness names—in a private backup.',
                'Use official HR, Internal Committee, or SHe-Box (Ministry of Women & Child Development) channels to file written complaints.',
                'Arrange safe late-hour transport through your employer’s escort or cab-safety policy when working extended hours.',
            ],
        ],
    ],
    [
        'id' => 'travel-safety',
        'icon' => 'map-pin',
        'badge' => 'Commute',
        'title' => 'Travel Safety',
        'summary' => 'Smart preparation for daily transit, cabs, trains, and solo journeys across cities.',
        'points' => [
            'Plan your journey.',
            'Keep emergency contacts accessible.',
            'Use trusted transport options.',
        ],
        'modal' => [
            'subtitle' => 'Preparedness Before & During Transit',
            'overview' => 'Thoughtful trip planning ensures you stay connected and in control from departure to arrival.',
            'checklist' => [
                'Verify cab registration numbers, driver details, and route maps before stepping into any hired vehicle.',
                'Use official ride-sharing SOS features and share live GPS links with a trusted contact.',
                'Save local emergency numbers (112, 181) and enable your phone’s built-in Emergency SOS shortcut.',
                'During rail or intercity travel, note coach numbers, helpline 139 (Railway), and sit near families or transit staff.',
            ],
        ],
    ],
    [
        'id' => 'personal-safety',
        'icon' => 'compass',
        'badge' => 'Wellbeing',
        'title' => 'Personal Safety',
        'summary' => 'Honouring intuition, establishing firm boundaries, and knowing when and how to seek help.',
        'points' => [
            'Set personal boundaries.',
            'Trust your instincts.',
            'Know how to seek assistance.',
        ],
        'modal' => [
            'subtitle' => 'Boundaries, Instinct & Timely Support',
            'overview' => 'Your comfort and autonomy come first—recognising discomfort early is a strength, never an overreaction.',
            'checklist' => [
                'Communicate clear verbal boundaries without feeling obligated to soften your refusal to preserve politeness.',
                'If a situation or person triggers unease, relocate immediately to a populated space or trusted establishment.',
                'Designate a discreet code word with close friends or family to signal when you need an immediate call or pickup.',
                'Reach out early to trusted peers, counsellors, or helplines before an uncomfortable pattern escalates.',
            ],
        ],
    ],
];

$legalRights = [
    [
        'id' => 'domestic-violence',
        'icon' => 'home',
        'law' => 'Protection of Women from Domestic Violence Act, 2005',
        'title' => 'Protection Against Domestic Violence',
        'summary' => 'Civil legal protection against physical, emotional, verbal, sexual, and economic abuse within domestic relationships.',
        'modal' => [
            'act' => 'Protection of Women from Domestic Violence Act, 2005 (PWDVA)',
            'details' => 'This civil legislation protects women in shared households—whether married, live-in, mothers, sisters, or daughters—from abuse by a partner or family members.',
            'protections' => [
                'Right to seek a Protection Order restraining the abuser from committing further violence or contacting the survivor.',
                'Right to reside in the shared household (Residence Order), regardless of property ownership.',
                'Provision for Monetary Relief, temporary custody of children, shelter home access, and medical aid.',
                'Complaints can be filed through a Protection Officer, Service Provider, Police Station, or directly before a Magistrate.',
            ],
        ],
    ],
    [
        'id' => 'workplace-harassment',
        'icon' => 'briefcase',
        'law' => 'Sexual Harassment of Women at Workplace Act, 2013',
        'title' => 'Workplace Sexual Harassment Protections',
        'summary' => 'Mandatory complaint committees, confidential inquiry procedures, and protection against workplace retaliation.',
        'modal' => [
            'act' => 'Sexual Harassment of Women at Workplace (Prevention, Prohibition and Redressal) Act, 2013 (POSH Act)',
            'details' => 'Applies to organised and unorganised workplaces across India, covering full-time, part-time, contractual employees, interns, and domestic workers.',
            'protections' => [
                'Every organisation with 10 or more workers must maintain an Internal Committee (IC) headed by a senior woman.',
                'District-level Local Committees (LC) handle complaints from smaller workplaces (<10 workers), informal sectors, or against employers.',
                'Complaints are typically filed in writing within 3 months of the incident (extendable by another 3 months for valid reasons).',
                'Strict confidentiality is legally mandated; interim relief such as transfer or paid leave may be requested during inquiry.',
            ],
        ],
    ],
    [
        'id' => 'stalking-protection',
        'icon' => 'eye',
        'law' => 'Bharatiya Nyaya Sanhita, 2023 (Section 78)',
        'title' => 'Protection Against Stalking',
        'summary' => 'Criminal accountability for repeated following, unwanted contact, or monitoring of digital and electronic communications.',
        'modal' => [
            'act' => 'Bharatiya Nyaya Sanhita, 2023 (BNS) — Section 78',
            'details' => 'Section 78 of the BNS criminalises both physical stalking and cyberstalking when a person persists despite a clear indication of disinterest.',
            'protections' => [
                'Covers following a woman and contacting or attempting to contact her repeatedly to foster personal interaction despite disinterest.',
                'Explicitly covers monitoring a woman’s use of the internet, email, or any other form of electronic communication.',
                'Recognised as a cognizable offence on first conviction, enabling prompt police intervention and FIR registration.',
                'Survivors should preserve call logs, messages, URLs, and timestamps as supporting evidence.',
            ],
        ],
    ],
    [
        'id' => 'sexual-harassment-protection',
        'icon' => 'shield',
        'law' => 'Bharatiya Nyaya Sanhita, 2023 (Sections 74–79)',
        'title' => 'Protection Against Sexual Harassment & Assault',
        'summary' => 'Criminal provisions addressing unwelcome advances, assault, voyeurism, and acts insulting a woman’s dignity.',
        'modal' => [
            'act' => 'Bharatiya Nyaya Sanhita, 2023 (BNS) — Sections 74, 75, 76, 77 & 79',
            'details' => 'The BNS defines specific criminal offences protecting a woman’s bodily autonomy, privacy, and dignity in public and private spaces.',
            'protections' => [
                'Section 75 addresses sexual harassment including unwelcome physical contact, demands for sexual favours, and sexually coloured remarks.',
                'Section 74 & 76 address assault or criminal force with intent to outrage modesty or disrobe.',
                'Section 77 criminalises voyeurism—capturing or sharing private images without consent.',
                'Section 79 covers words, gestures, or acts intended to insult the modesty of a woman, including intrusion upon privacy.',
            ],
        ],
    ],
    [
        'id' => 'legal-support-mechanisms',
        'icon' => 'scale',
        'law' => 'BNSS 2023 (Zero FIR) & Legal Services Authorities Act, 1987',
        'title' => 'Legal Support & Complaint Mechanisms',
        'summary' => 'Access to Zero FIR at any police station, women’s help desks, One Stop Centres, and free legal aid.',
        'modal' => [
            'act' => 'Bharatiya Nagarik Suraksha Sanhita, 2023 (BNSS) & NALSA Free Legal Aid',
            'details' => 'Procedural safeguards ensure women can report crimes without jurisdictional barriers and receive free legal representation.',
            'protections' => [
                'Zero FIR (Section 173 BNSS): Any police station must register an FIR for a cognizable offence regardless of where it occurred, then transfer it.',
                'Free Legal Aid (Section 12(c), Legal Services Authorities Act, 1987): Every woman is entitled to free legal aid irrespective of income via NALSA / DLSA (Helpline 15100).',
                'Sakhi One Stop Centres (OSCs) provide integrated medical, legal, psychological, and temporary shelter support.',
                'Complaints can also be submitted online to the National Commission for Women (NCW) or State Women’s Commissions.',
            ],
        ],
    ],
];

$cyberTopics = [
    [
        'icon' => 'eye',
        'title' => 'Cyberstalking',
        'description' => 'Persistent tracking, unwanted monitoring of online activity, location-tag misuse, or repeated intrusive messaging.',
        'tip' => 'Disable real-time location sharing on social apps and audit devices for unfamiliar logins.',
    ],
    [
        'icon' => 'message-square-warning',
        'title' => 'Online Harassment',
        'description' => 'Abusive comments, coordinated trolling, threats, or sexually explicit unsolicited messages across platforms.',
        'tip' => 'Capture full-page screenshots showing URLs and timestamps before blocking or muting accounts.',
    ],
    [
        'icon' => 'user-x',
        'title' => 'Fake Profiles & Impersonation',
        'description' => 'Fraudulent accounts using your name, photos, or identity to mislead contacts or damage reputation.',
        'tip' => 'Report impersonation directly to the platform and alert trusted contacts not to engage.',
    ],
    [
        'icon' => 'lock',
        'title' => 'Privacy Protection',
        'description' => 'Safeguarding phone numbers, home addresses, personal photos, and financial details from data scraping or doxxing.',
        'tip' => 'Enable two-factor authentication (2FA), lock profile visibility, and use unique passphrases.',
    ],
    [
        'icon' => 'globe',
        'title' => 'Social Media Safety',
        'description' => 'Controlling who can tag, message, or download your media across Instagram, WhatsApp, LinkedIn, and other networks.',
        'tip' => 'Review audience settings regularly and avoid posting real-time check-ins at routine locations.',
    ],
    [
        'icon' => 'shield-alert',
        'title' => 'Online Blackmail & Image-Based Abuse',
        'description' => 'Coercion, sextortion, or non-consensual sharing (or threat of sharing) intimate or morphed imagery.',
        'tip' => 'Do not pay or comply with demands. Preserve evidence and report immediately via cybercrime.gov.in or 1930.',
    ],
];

$emergencyHelplines = [
    [
        'number' => '112',
        'title' => 'Emergency Response Support System',
        'description' => 'Single pan-India emergency helpline integrating Police, Fire, and Medical emergency response services.',
        'badge' => '24×7 Immediate Dispatch',
        'featured' => true,
    ],
    [
        'number' => '181',
        'title' => 'Women Helpline',
        'description' => 'Dedicated toll-free helpline connecting women in distress to rescue, One Stop Centres, counselling, and legal support.',
        'badge' => 'Women Support & Rescue',
        'featured' => false,
    ],
    [
        'number' => '1930',
        'title' => 'Cyber Financial Fraud Helpline',
        'description' => 'National helpline to report online financial fraud, UPI/banking scams, and extortion-linked transactions immediately.',
        'badge' => 'Rapid Cyber Fraud Freeze',
        'featured' => false,
    ],
];

$selfDefencePillars = [
    [
        'icon' => 'eye',
        'title' => 'Situational Awareness',
        'description' => 'Observing exits, lighting, crowd flow, and potential blind spots so you stay proactive rather than caught off guard.',
    ],
    [
        'icon' => 'shield',
        'title' => 'Maintaining Personal Boundaries',
        'description' => 'Using clear posture, steady eye contact, and firm verbal assertiveness to deter boundary-testing early.',
    ],
    [
        'icon' => 'alert-triangle',
        'title' => 'Recognising Potentially Unsafe Situations',
        'description' => 'Identifying manipulative tactics, isolation attempts, or escalating hostility early enough to disengage safely.',
    ],
    [
        'icon' => 'megaphone',
        'title' => 'Seeking Assistance',
        'description' => 'Using direct, specific calls for help—addressing bystanders clearly or moving into staffed public spaces.',
    ],
    [
        'icon' => 'award',
        'title' => 'Basic Self-Defence Training Awareness',
        'description' => 'Learning foundational break-away mechanics and balance principles only from certified, trauma-informed instructors.',
    ],
];

$contactSubjects = [
    'General Safety Question',
    'Awareness Workshop / Community Outreach',
    'Resource Suggestion or Feedback',
    'Legal & Helpline Information Inquiry',
    'Other',
];
