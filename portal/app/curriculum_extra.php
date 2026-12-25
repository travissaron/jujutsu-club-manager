<?php
/**
 * Japanese Jujutsu Club Manager — Gendai Curriculum & Koryū Archival Index (MIT)
 *
 * Strict Respect Boundary:
 * The Koryū Archival Index documents only public historical metadata (founders,
 * eras, and public mokuroku tiers) and never publishes proprietary densho instructions.
 */
declare(strict_types=1);

function jujutsu_principles_and_etiquette(): array {
    return [
        'pillars' => [
            ['title' => 'Jū Yoku Gō o Seisu', 'desc' => 'Yielding and angling (Tai-sabaki) overcome brute force through Kuzushi (balance-breaking).'],
            ['title' => 'Duty of Care on Locks & Throws', 'desc' => 'Joint locks (Kansetsu-waza) and chokes (Shime-waza) are applied slowly and released instantly on the tap.'],
            ['title' => 'Gendai Core + Koryū Respect', 'desc' => 'Modern belt progression is kept cleanly separate from classical Koryū historical records.'],
        ],
        'etiquette' => [
            'Bow (Ritsu-rei / Za-rei) when entering or leaving the mat and before/after partner work.',
            'Master Ukemi (breakfalls) before taking full throws; never spike or drop a partner without control.',
            'Tap early on Kansetsu-waza and Shime-waza; release immediately on any physical or verbal tap.',
            'Respect traditional Koryū lineages—never claim rank or transmission in a classical school without formal Menkyo/instructor authorisation.',
        ],
    ];
}

function jujutsu_gendai_curriculum(): array {
    return [
        'ukemi_tai_sabaki' => [
            'title' => 'Ukemi & Tai-Sabaki (Breakfalls & Evasion)',
            'items' => [
                ['name' => 'Ushiro, Yoko, Mae & Mae-mawari Ukemi', 'en' => 'Back, side, front, and forward-rolling breakfalls', 'grade' => 'White – 5th Kyu'],
                ['name' => 'Tai-sabaki (Irimi / Tenkan)', 'en' => 'Entering and pivoting off the attacker\'s centreline', 'grade' => 'White – 4th Kyu'],
            ],
        ],
        'kansetsu_shime' => [
            'title' => 'Kansetsu-Waza & Shime-Waza (Locks & Chokes)',
            'items' => [
                ['name' => 'Kote-gaeshi, Nikyō & Sankyō', 'en' => 'Wrist-turn, inward wrist-press, and rotational wrist control', 'grade' => '5th – 2nd Kyu'],
                ['name' => 'Ude-garami, Waki-gatame & Juji-gatame', 'en' => 'Figure-4 shoulder lock, standing armbar, and cross-body armbar', 'grade' => '4th – 2nd Kyu'],
                ['name' => 'Hadaka-jime & Okuri-eri-jime', 'en' => 'Rear naked strangle and sliding-lapel strangle', 'grade' => '3rd – 1st Kyu'],
            ],
        ],
        'nage_goshin' => [
            'title' => 'Nage-Waza & Goshin-Jutsu (Throws & Self-Defence)',
            'items' => [
                ['name' => 'O-goshi, O-soto-gari, De-ashi-harai & Seoi-nage', 'en' => 'Core hip, reap, sweep, and shoulder throws', 'grade' => '5th – 4th Kyu'],
                ['name' => 'Tomoe-nage & Sumi-gaeshi', 'en' => 'Sacrifice throws into immediate ground control', 'grade' => '2nd Kyu'],
                ['name' => 'Grab, Strike & Weapon-Threat Defences', 'en' => 'Lapel/wrist/choke releases, punch entries, stick & edged-weapon awareness', 'grade' => '5th Kyu – Shodan'],
            ],
        ],
    ];
}

function jujutsu_koryu_archival_index(): array {
    return [
        [
            'school' => 'Tenjin Shin\'yō-ryū (天神真楊流)',
            'era' => 'c. 1830 (Late Edo) · Founder: Iso Mataemon Ryūkansai',
            'public_mokuroku' => 'Shoden (124 techniques), Chūden, Okuden / Menkyo (publicly catalogued scroll tiers)',
            'lineage_link' => 'Primary ancestor of Kodokan Judo\'s Kime-no-kata, Itsutsu-no-kata, and Atemi-waza.',
        ],
        [
            'school' => 'Kitō-ryū (起倒流)',
            'era' => 'c. 1660s (Early Edo) · Associated with Terada Masashige & Ibaraki Toshifusa',
            'public_mokuroku' => 'Omote (14), Ura (7), and Koshiki-no-kata roots',
            'lineage_link' => 'Primary source of Kodokan Judo\'s Kuzushi (balance-breaking) and throwing mechanics.',
        ],
        [
            'school' => 'Hontai Yōshin-ryū (本體楊心流)',
            'era' => '17th Century (Takagi/Yōshin lineage) · Active international organization',
            'public_mokuroku' => 'Unarmed jūjutsu, joint locks, throws, and traditional weapons (bō, hanbō, kodachi, katana)',
            'lineage_link' => 'Widely documented classical koryū with established branch dojos across Australia, Europe, and North America.',
        ],
        [
            'school' => 'Takenouchi-ryū (竹内流)',
            'era' => '1532 (Muromachi) · Founder: Takenouchi Nakatsukasa Daiyū Hisamori',
            'public_mokuroku' => 'Kogusoku (grappling in armour), torite, and classical weapons',
            'lineage_link' => 'One of Japan\'s oldest surviving documented jūjutsu traditions.',
        ],
        [
            'school' => 'Danzan-ryū (檀山流)',
            'era' => '1920s Hawaii · Founder: Seishiro Okazaki (trained in Yōshin-ryū, Kitō-ryū & Kodokan Judo)',
            'public_mokuroku' => 'Openly organized boards/scrolls: Yawara, Nage, Shime, Oku, plus Kappō / Seifukujutsu',
            'lineage_link' => 'Bridge between classical Japanese scroll organization and modern English-accessible belt syllabi.',
        ],
    ];
}

function jujutsu_officiating_and_coaching(): array {
    return [
        'formats' => [
            ['format' => 'Random-Attack / Goshin Assessment', 'desc' => 'Unrehearsed strikes, grabs, and chokes evaluated on calm entry, Kuzushi, proportional control, and safe finish.'],
            ['format' => 'Embu / Duo System (JJIF)', 'desc' => 'Paired demonstration of pre-arranged attack defences scored on realism, speed, control, and posture.'],
            ['format' => 'Fighting System & Ne-Waza (JJIF)', 'desc' => 'Multi-phase sport ju-jitsu (striking, throws, groundwork) and pure submission grappling.'],
        ],
        'coaching' => 'Senior Kyu grades (1st Kyu+) assist with Ukemi safety and beginner wrist-release classes; Shodan candidates complete First Aid and accredited coaching modules.',
    ];
}

function adaptive_descriptions_library(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $path = __DIR__ . '/data/adaptive-descriptions.json';
    if (!is_file($path)) return $cache = ['meta' => [], 'pathways' => []];
    $decoded = json_decode((string)file_get_contents($path), true);
    return $cache = is_array($decoded) ? $decoded : ['meta' => [], 'pathways' => []];
}

function all_technique_names(): array {
    $names = [];
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $item) $names[] = $item['label'];
        }
    }
    foreach (jujutsu_gendai_curriculum() as $cat) {
        foreach ($cat['items'] as $item) $names[] = $item['name'] . ' — ' . $item['en'];
    }
    return array_values(array_unique($names));
}
