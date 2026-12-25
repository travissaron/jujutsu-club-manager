<?php
/**
 * Japanese Jujutsu Club Manager — Two-Tier Syllabus (MIT)
 *
 * Tier 1: Standardized Gendai (Modern) Jujutsu kyū/dan syllabus
 *         (mapped to Australian Ju-Jitsu / WJJF / JJIF frameworks).
 * Tier 2: Curated Koryū (古流) Archival Lineage Index — public historical
 *         metadata only, with strict respect for proprietary densho.
 */
declare(strict_types=1);

function jujutsu_mottos(): array {
    return [
        'ju' => [
            'kanji' => '柔能制剛',
            'romaji' => 'Jū Yoku Gō o Seisu',
            'english' => 'Flexibility Overcomes Brute Strength',
            'meaning' => 'Yield to redirect force, break balance (Kuzushi), and apply control with minimal effort.',
            'author' => 'Classical Jūjutsu Principle',
        ],
        'reiho' => [
            'kanji' => '礼法 · 護身',
            'romaji' => 'Reihō & Goshin',
            'english' => 'Courtesy, Restraint & Self-Protection',
            'meaning' => 'Technical skill in joint locks, throws, and striking carries an absolute duty of care to your partner.',
            'author' => 'Gendai Jūjutsu Standard',
        ],
        'koryu' => [
            'kanji' => '温故知新',
            'romaji' => 'Onko Chishin',
            'english' => 'Honouring Classical Roots Responsibly',
            'meaning' => 'Documenting public koryū history and mokuroku structures respectfully without exposing closed densho.',
            'author' => 'DoGymPortal Archival Standard',
        ],
    ];
}

function judo_mottos(): array {
    return jujutsu_mottos();
}

function grades(): array {
    static $grades = null;
    if ($grades) return $grades;

    $grades = [
        'foundations' => [
            'slug' => 'foundations',
            'level' => 0,
            'name' => 'Foundations (White Belt)',
            'japanese' => '無級 · 白帯',
            'belt' => 'White Belt',
            'belt_color' => '#E8EEEC',
            'belt_text' => '#0D1E1C',
            'min_time' => 'Introductory',
            'points_required' => 0,
            'equivalency' => 'Entry Level — Reihō, Ukemi (breakfalls), posture & wrist-grab releases',
            'purpose' => 'Safe falling, stances, awareness, and escaping basic wrist/lapel grabs.',
            'intro' => 'Every jujutsuka learns to fall safely (Ukemi) and move off the line of attack before applying locks or throws.',
            'sections' => [
                'ukemi' => [
                    'title' => 'Reihō & Ukemi (Etiquette & Breakfalls)',
                    'intro' => 'Safe mat conduct and falling mechanics.',
                    'items' => [
                        'jj00_01' => ['label' => 'Reihō (Ritsu-rei & Za-rei), Dogi Care & Mat Safety', 'sub' => 'Bowing, clean uniform, short nails, and tapping immediately on locks.'],
                        'jj00_02' => ['label' => 'Ushiro, Yoko & Mae Ukemi (Back, Side & Front Breakfalls)', 'sub' => 'Tucking the chin and slapping the mat cleanly to protect head and joints.'],
                    ],
                ],
                'basics' => [
                    'title' => 'Posture, Body Movement & Basic Releases',
                    'intro' => 'Escaping static grabs.',
                    'items' => [
                        'jj00_03' => ['label' => 'Shizentai (Natural Posture) & Tai-sabaki (Body Angling)', 'sub' => 'Stepping off the centreline rather than meeting force head-on.'],
                        'jj00_04' => ['label' => 'Same-Side & Cross-Wrist Grab Escapes', 'sub' => 'Escaping toward the thumb gap using body movement, not arm strength.'],
                    ],
                ],
            ],
        ],

        '5th-kyu' => [
            'slug' => '5th-kyu',
            'level' => 1,
            'name' => '5th Kyu (Yellow Belt)',
            'japanese' => '五級 · 黄帯',
            'belt' => 'Yellow Belt',
            'belt_color' => '#E5A918',
            'belt_text' => '#1A180E',
            'min_time' => 'Minimum 3–4 months',
            'points_required' => 0,
            'equivalency' => '5th Kyu Gendai Jujutsu (WJJF / AJJA Yellow Belt Standard)',
            'purpose' => 'Mae-mawari ukemi, core wrist locks, hip/foot throws, and lapel/headlock escapes.',
            'intro' => 'Yellow belt connects breakfalls with your first controlled joint locks and throws.',
            'sections' => [
                'waza' => [
                    'title' => 'Ukemi, Atemi & Core Control',
                    'intro' => 'Foundational striking distraction and joint control.',
                    'items' => [
                        'jj5_01' => ['label' => 'Mae-mawari Ukemi (Forward Rolling Breakfall)', 'sub' => 'Smooth shoulder-to-hip roll without impacting the head or knee.'],
                        'jj5_02' => ['label' => 'Kote-gaeshi & Nikyō / Kote-mawashi (Basic Wrist Locks)', 'sub' => 'Breaking balance (Kuzushi) before applying controlled wrist rotation.'],
                        'jj5_03' => ['label' => 'O-goshi, O-soto-gari & Kesagatame (Pin)', 'sub' => 'Core hip throw, outer reap, and scarf-hold control.'],
                        'jj5_04' => ['label' => 'Defences vs. Lapel Grab, Side Headlock & Bear Hug', 'sub' => 'Atemi distraction, base drop, and safe release/control.'],
                    ],
                ],
            ],
        ],

        '4th-kyu' => [
            'slug' => '4th-kyu',
            'level' => 2,
            'name' => '4th Kyu (Orange Belt)',
            'japanese' => '四級 · 橙帯',
            'belt' => 'Orange Belt',
            'belt_color' => '#E67E22',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 6 months',
            'points_required' => 0,
            'equivalency' => '4th Kyu Orange Belt Standard',
            'purpose' => 'Armbars, shoulder locks, sweeping throws, and defences against straight punches.',
            'intro' => 'Orange belt introduces dynamic strike defences and ground-pin transitions.',
            'sections' => [
                'waza' => [
                    'title' => 'Throws, Locks & Strike Defences',
                    'intro' => 'Moving from static grabs to dynamic attacks.',
                    'items' => [
                        'jj4_01' => ['label' => 'Ude-garami (Figure-4) & Waki-gatame (Standing Armbar)', 'sub' => 'Controlling the shoulder/elbow line safely.'],
                        'jj4_02' => ['label' => 'De-ashi-harai & Seoi-nage', 'sub' => 'Foot sweep timing and shoulder throw off-balancing.'],
                        'jj4_03' => ['label' => 'Defences vs. Straight Punch (Jab/Cross) & Front Kick', 'sub' => 'Parry/entry into takedown or standing lock.'],
                    ],
                ],
            ],
        ],

        '3rd-kyu' => [
            'slug' => '3rd-kyu',
            'level' => 3,
            'name' => '3rd Kyu (Green Belt)',
            'japanese' => '三級 · 緑帯',
            'belt' => 'Green Belt',
            'belt_color' => '#1F8A4D',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 9 months',
            'points_required' => 0,
            'equivalency' => '3rd Kyu Green Belt Standard',
            'purpose' => 'Chokes/strangles, hook-punch defences, ground escapes, and introductory random attacks.',
            'intro' => 'Green belt builds fluid transitions from standing defence to ground control.',
            'sections' => [
                'waza' => [
                    'title' => 'Shime-Waza, Groundwork & Strike Defences',
                    'intro' => 'Choke safety, escapes, and angled entries.',
                    'items' => [
                        'jj3_01' => ['label' => 'Hadaka-jime & Okuri-eri-jime (with Safe Tap Protocol)', 'sub' => 'Clean carotid compression with immediate release on tap.'],
                        'jj3_02' => ['label' => 'Defences vs. Overhand / Hook Punch & Rear Choke', 'sub' => 'Covering entry, chin tuck, hip-throw or lock finish.'],
                        'jj3_03' => ['label' => 'Mount & Side-Control Escapes + Guard Sweeps', 'sub' => 'Bridging, framing, and recovering top position.'],
                    ],
                ],
            ],
        ],

        '2nd-kyu' => [
            'slug' => '2nd-kyu',
            'level' => 4,
            'name' => '2nd Kyu (Blue Belt)',
            'japanese' => '二級 · 青帯',
            'belt' => 'Blue Belt',
            'belt_color' => '#2563EB',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 12 months',
            'points_required' => 0,
            'equivalency' => '2nd Kyu Blue Belt Standard',
            'purpose' => 'Sacrifice throws, stick/club defences, combination lock-flows, and multi-attacker awareness.',
            'intro' => 'Blue belt refines weapon-threat awareness and continuous lock-to-throw flows.',
            'sections' => [
                'waza' => [
                    'title' => 'Advanced Throws, Lock Flows & Weapon Awareness',
                    'intro' => 'Structured high-pressure self-defence.',
                    'items' => [
                        'jj2_01' => ['label' => 'Tomoe-nage & Sumi-gaeshi (Sacrifice Throws)', 'sub' => 'Safe uke breakfall and immediate mount/armbar follow-up.'],
                        'jj2_02' => ['label' => '3-Lock Flow (Ikkyō → Nikyō → Sankyō / Kote-gaeshi)', 'sub' => 'Adapting smoothly when the partner resists a lock.'],
                        'jj2_03' => ['label' => 'Defences vs. Overhead / Forehand Stick (Tanbo) Attack', 'sub' => 'Distance management, inside/outside entry, and disarm.'],
                    ],
                ],
            ],
        ],

        '1st-kyu' => [
            'slug' => '1st-kyu',
            'level' => 5,
            'name' => '1st Kyu (Brown Belt)',
            'japanese' => '一級 · 茶帯',
            'belt' => 'Brown Belt',
            'belt_color' => '#784826',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 12+ months',
            'points_required' => 0,
            'equivalency' => '1st Kyu Brown Belt (Pre-Shodan Standard)',
            'purpose' => 'Unrehearsed random attacks, edged-weapon/multiple-attacker drills, and teaching assistance.',
            'intro' => 'Brown belt tests composure under unpredictable pressure and readiness to instruct.',
            'sections' => [
                'waza' => [
                    'title' => 'Random Attacks, Weapon Disarms & Leadership',
                    'intro' => 'Consolidating all Gendai Jujutsu skills.',
                    'items' => [
                        'jj1_01' => ['label' => 'Unrehearsed Random-Attack Assessment (Strikes, Grabs, Chokes)', 'sub' => 'Calm, proportional response with clean control or exit.'],
                        'jj1_02' => ['label' => 'Edged-Weapon Threat & Multiple-Attacker Positioning', 'sub' => 'Stacking attackers, wrist/weapon control, and immediate escape priority.'],
                        'jj1_03' => ['label' => 'Koryū Lineage Study & Junior Class Assisting', 'sub' => 'Understanding historical roots and coaching safe Ukemi.'],
                    ],
                ],
            ],
        ],

        '1st-dan' => [
            'slug' => '1st-dan',
            'level' => 6,
            'name' => '1st Dan (Black Belt / Shodan)',
            'japanese' => '初段 · 黒帯',
            'belt' => 'Black Belt',
            'belt_color' => '#14171A',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 18+ months at 1st Kyu',
            'points_required' => 10,
            'equivalency' => '1st Dan (Shodan) Black Belt Examination',
            'purpose' => 'Complete Gendai syllabus mastery, Embu demonstration, random-attack endurance & coaching cert.',
            'intro' => 'Shodan marks technical maturity, sound judgement under pressure, and stewardship of the dojo.',
            'sections' => [
                'exam' => [
                    'title' => 'Shodan Examination & Coaching',
                    'intro' => 'Demonstration, pressure testing, and instructional readiness.',
                    'items' => [
                        'jjd_01' => ['label' => 'Formal Embu / Kata Pair Demonstration', 'sub' => 'Clean distance, Kuzushi, and classical/modern transition flow.'],
                        'jjd_02' => ['label' => 'Sustained Random-Attack & Groundwork Assessment', 'sub' => 'Composure, adaptability, and proportional control.'],
                        'jjd_03' => ['label' => 'First Aid, Coaching Qualification & Historical Essay', 'sub' => 'Gendai-to-Koryū lineage reflection and instructor readiness.'],
                    ],
                ],
            ],
        ],
    ];

    return $grades;
}

function all_belt_ranks(): array {
    return [
        'white' => 'White Belt (Foundations)',
        '5th-kyu' => '5th Kyu — Yellow Belt',
        '4th-kyu' => '4th Kyu — Orange Belt',
        '3rd-kyu' => '3rd Kyu — Green Belt',
        '2nd-kyu' => '2nd Kyu — Blue Belt',
        '1st-kyu' => '1st Kyu — Brown Belt',
        '1st-dan' => '1st Dan — Black Belt (Shodan)',
        '2nd-dan' => '2nd Dan — Black Belt (Nidan)',
        '3rd-dan' => '3rd Dan — Black Belt (Sandan)',
        '4th-dan' => '4th Dan — Black Belt (Yondan)',
        '5th-dan' => '5th Dan — Black Belt (Godan)',
    ];
}

function grade_get(string $slug): ?array {
    if ($slug === 'white') $slug = 'foundations';
    if (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $slug)) $slug = '1st-dan';
    return grades()[$slug] ?? null;
}

function user_grade_context(string $beltRank): array {
    $all = array_keys(grades());
    if ($beltRank === 'white') {
        $currentSlug = 'foundations';
    } elseif (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $beltRank)) {
        $currentSlug = '1st-dan';
    } elseif (isset(grades()[$beltRank])) {
        $currentSlug = $beltRank;
    } else {
        $currentSlug = 'foundations';
    }
    $idx = array_search($currentSlug, $all, true);
    if ($idx === false) $idx = 0;
    $nextSlug = ($idx < count($all) - 1) ? $all[$idx + 1] : $currentSlug;
    $prevSlug = ($idx > 0) ? $all[$idx - 1] : null;
    return [
        'current_slug' => $currentSlug,
        'current_grade' => grade_get($currentSlug),
        'next_slug' => $nextSlug,
        'next_grade' => grade_get($nextSlug),
        'prev_slug' => $prevSlug,
        'prev_grade' => $prevSlug ? grade_get($prevSlug) : null,
    ];
}

function gokyo_no_waza(): array { return []; }
function katame_waza_library(): array { return []; }

function documents(): array {
    return [
        [
            'slug' => 'jujutsu-syllabus',
            'title' => 'Gendai Jujutsu Grading Syllabus',
            'category' => 'Syllabus',
            'filename' => 'Dojo-Jujutsu-Syllabus.pdf',
            'description' => 'White through Shodan requirements, Ukemi, Kansetsu-waza, Nage-waza, and self-defence.',
        ],
        [
            'slug' => 'code-of-conduct',
            'title' => 'Dojo Reihō & Safety Policy',
            'category' => 'Club Policy',
            'filename' => 'Dojo-Code-of-Conduct.pdf',
            'description' => 'Mat safety, tap protocols, and respectful Koryū archival boundaries.',
        ],
    ];
}

function judo_terminology(): array {
    return [
        ['cat' => 'Core', 'jp' => '柔術', 'rom' => 'Jūjutsu', 'en' => 'Gentle / yielding art'],
        ['cat' => 'Core', 'jp' => '礼法', 'rom' => 'Reihō', 'en' => 'Etiquette and bowing protocol'],
        ['cat' => 'Core', 'jp' => '受け身', 'rom' => 'Ukemi', 'en' => 'Breakfalls (safe falling)'],
        ['cat' => 'Core', 'jp' => '崩し', 'rom' => 'Kuzushi', 'en' => 'Breaking an opponent\'s balance'],
        ['cat' => 'Core', 'jp' => '体捌き', 'rom' => 'Tai-sabaki', 'en' => 'Body movement / angling off the line'],
        ['cat' => 'Waza', 'jp' => '当て身技', 'rom' => 'Atemi-waza', 'en' => 'Striking vital targets (distraction & entry)'],
        ['cat' => 'Waza', 'jp' => '関節技', 'rom' => 'Kansetsu-waza', 'en' => 'Joint-locking techniques'],
        ['cat' => 'Waza', 'jp' => '投げ技', 'rom' => 'Nage-waza', 'en' => 'Throwing techniques'],
        ['cat' => 'Waza', 'jp' => '固め技', 'rom' => 'Katame-waza', 'en' => 'Grappling, pins, and strangles'],
        ['cat' => 'Waza', 'jp' => '活法', 'rom' => 'Kappō', 'en' => 'Traditional resuscitation & restorative methods'],
        ['cat' => 'Lineage', 'jp' => '現代 / 古流', 'rom' => 'Gendai / Koryū', 'en' => 'Modern (post-1868) / Classical (pre-Meiji) schools'],
        ['cat' => 'Lineage', 'jp' => '目録 / 伝書', 'rom' => 'Mokuroku / Densho', 'en' => 'Traditional scroll index / transmission document'],
    ];
}

function grade_total_items(string $slug): int {
    $g = grade_get($slug);
    if (!$g) return 0;
    $count = 0;
    foreach ($g['sections'] as $sec) $count += count($sec['items']);
    return $count;
}

function grade_progress_stats(int $userId, string $slug): array {
    $g = grade_get($slug);
    if (!$g) return ['done' => 0, 'failed' => 0, 'total' => 0, 'pct' => 0];
    $userProgress = user_progress_all($userId);
    $total = 0; $done = 0; $failed = 0;
    foreach ($g['sections'] as $sec) {
        foreach ($sec['items'] as $key => $item) {
            $total++;
            if (isset($userProgress[$key])) {
                if (($userProgress[$key]['status'] ?? 'passed') === 'failed') $failed++;
                else $done++;
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}

function overall_progress_stats(int $userId): array {
    $userProgress = user_progress_all($userId);
    $total = 0; $done = 0; $failed = 0;
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $key => $item) {
                $total++;
                if (isset($userProgress[$key])) {
                    if (($userProgress[$key]['status'] ?? 'passed') === 'failed') $failed++;
                    else $done++;
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}
