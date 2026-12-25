<?php
/**
 * Public Landing Page & Syllabus Overview — Japanese Jujutsu Club Manager (Whitelabel)
 */
declare(strict_types=1);

define('ROOT_LANDING', true);
require __DIR__ . '/portal/app/bootstrap.php';

$clubName = club_setting('club_name', 'Your Japanese Jujutsu Dojo');
$clubKanji = club_setting('club_kanji', '日本柔術');
$accentColor = club_setting('accent_color', '#1B2A4A');
?><!DOCTYPE html>
<html lang="en-AU">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($clubName) ?> — Japanese Jujutsu Grading &amp; Koryū Archival Portal</title>
  <meta name="description" content="<?= e($clubName) ?> two-tier Japanese Jujutsu portal: standardized Gendai kyū/dan syllabus paired with a respectful Koryū historical archival index.">
  <link rel="icon" href="<?= e(club_image('emblem')) ?>?v=<?= APP_VERSION ?>" sizes="any">
  <meta name="theme-color" content="<?= e($accentColor) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Noto+Serif+JP:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('style.css')) ?>?v=<?= APP_VERSION ?>">
  <?php if ($accentColor !== '#1B2A4A'): ?>
  <style>:root { --accent: <?= e($accentColor) ?>; }</style>
  <?php endif; ?>
  <style>
    .landing-hero { display: grid; grid-template-columns: 1.25fr 1fr; gap: 40px; align-items: center; padding: 30px 0 50px; border-bottom: 1px solid var(--border); margin-bottom: 40px; }
    .landing-poster { border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; border: 1px solid var(--border); }
    .landing-poster img { width: 100%; height: auto; display: block; }
    .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin: 30px 0 48px; }
    .feature-box { background: var(--surface-2); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; box-shadow: var(--shadow); }
    .feature-box h3 { display: flex; align-items: center; gap: 10px; font-size: 19px; margin-bottom: 10px; }
    .prose-section { max-width: 820px; margin: 0 auto 48px; }
    .prose-section h2 { font-size: 26px; margin-top: 36px; margin-bottom: 14px; color: var(--accent); }
    .prose-section ul { padding-left: 24px; color: var(--text-2); }
    .prose-section li { margin: 8px 0; }
    .prose-section li strong { color: var(--text-1); }
    @media (max-width: 820px) { .landing-hero { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<header class="topbar" role="banner">
  <div class="topbar-brand">
    <a class="wordmark" href="./">
      <span class="kanji-mark"><?= e($clubKanji) ?></span>
      <span><?= e(club_setting('club_wordmark_main', 'Jujutsu')) ?><span class="dot">.</span><span class="sub"><?= e(club_setting('club_wordmark_sub', 'Dojo')) ?></span></span>
    </a>
    <span class="club-badge"><?= e(club_setting('club_badge', $clubName)) ?></span>
  </div>
  <nav>
    <a href="#principles">Principles</a>
    <a href="#curriculum">Gendai &amp; Koryū</a>
    <a href="<?= e(url('/documents')) ?>">Documents</a>
    <a href="<?= e(url('/login')) ?>" class="btn primary">Member Sign In &rarr;</a>
  </nav>
</header>

<main id="main-content" role="main" tabindex="-1">
<section id="principles" class="motto-showcase">
  <div class="motto-card">
    <div class="motto-kanji">柔能制剛</div>
    <div class="motto-romaji">Jū Yoku Gō o Seisu</div>
    <div class="motto-trans">Flexibility Overcomes Brute Strength</div>
    <div class="motto-sub">Yield, unbalance (Kuzushi) &amp; control</div>
  </div>
  <div class="motto-card">
    <div class="motto-kanji">礼法 · 護身</div>
    <div class="motto-romaji">Reihō &amp; Goshin</div>
    <div class="motto-trans">Courtesy, Restraint &amp; Self-Protection</div>
    <div class="motto-sub">Duty of care in every lock &amp; throw</div>
  </div>
  <div class="motto-card motto-fukuda">
    <div class="motto-kanji">温故知新</div>
    <div class="motto-romaji">Onko Chishin</div>
    <div class="motto-trans">Honouring Classical Roots Responsibly</div>
    <div class="motto-sub">Public koryū history without densho leaks</div>
  </div>
</section>

<section class="landing-hero">
  <div>
    <div class="eyebrow"><?= e(club_setting('hero_eyebrow', 'Japanese Jujutsu · Gendai Syllabus & Koryū Index')) ?></div>
    <h1><?= e(club_setting('hero_headline', 'Yielding, Balance-Breaking & Responsible Lineage.')) ?></h1>
    <p class="lede"><?= e(club_setting('hero_lede', 'A two-tier Japanese Jujutsu portal pairing a standardized Gendai kyū/dan syllabus with a respectful Koryū historical archival index.')) ?></p>
    <p>
      <a href="<?= e(url('/login')) ?>" class="btn primary" style="padding: 12px 22px; font-size: 16px;">Enter Dojo Portal &rarr;</a>
      <a href="<?= e(url('/store')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Dojo Store</a>
      <a href="<?= e(url('/kiosk')) ?>" class="btn" style="padding: 12px 22px; font-size: 16px;">Dojo Kiosk</a>
    </p>
  </div>
  <div class="landing-poster">
    <img src="<?= e(club_image('poster')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Hero Image" loading="lazy">
  </div>
</section>

<section class="feature-grid">
  <div class="feature-box">
    <h3>🥋 Gendai Kyū &amp; Dan Syllabus</h3>
    <p>White through Shodan progression covering <em>Ukemi</em>, <em>Tai-sabaki</em>, <em>Kansetsu-waza</em>, <em>Nage-waza</em>, <em>Shime-waza</em>, and random-attack defence.</p>
  </div>
  <div class="feature-box">
    <h3>🏯 Respectful Koryū Archival Index</h3>
    <p>Public historical records (founders, eras, and <em>mokuroku</em> tiers) for Tenjin Shin'yō-ryū, Kitō-ryū, Hontai Yōshin-ryū, Takenouchi-ryū, and Danzan-ryū.</p>
  </div>
  <div class="feature-box">
    <h3>🔒 Strict Respect Boundary</h3>
    <p>Never publishes proprietary <em>densho</em> transmissions or claims classical school authority—keeping modern training and historical context cleanly separated.</p>
  </div>
  <div class="feature-box">
    <h3>🪪 Sensei Hanko &amp; QR Certificates</h3>
    <p>Includes Adaptive Jujutsu guidelines, entrance kiosk attendance, and instructor-sealed QR grading certificates.</p>
  </div>
</section>

<section id="curriculum" class="prose-section">
  <h2>Two-Tier Structure</h2>
  <ul>
    <li><strong>Tier 1 — Gendai Jujutsu (White to Shodan)</strong>: Breakfalls, wrist/shoulder/arm locks, throws, strangles, and unrehearsed grab/strike/weapon defences.</li>
    <li><strong>Tier 2 — Koryū Archival Index (古流柔術)</strong>: Historical lineage cross-references linking classical schools to modern budō portals.</li>
  </ul>
</section>
</main>

<footer class="site-footer" role="contentinfo">
  <div class="footer-legal">
    <div class="footer-hanko">
      <img src="<?= e(club_image('kakuin')) ?>?v=<?= APP_VERSION ?>" alt="<?= e($clubName) ?> Dojo Seal" width="46" height="46" class="hanko-seal-stamp" loading="lazy">
      <span><?= e(club_setting('kakuin_label', 'Official Dojo Seal · 日本柔術')) ?></span>
    </div>
    <span><?= e($clubName) ?> · <?= e(club_setting('footer_note')) ?> · <a href="<?= e(url('/verify')) ?>">Verify a Certificate</a></span>
    <span style="margin-left:auto; font-weight:500;">Japanese Jujutsu Club Manager v<?= e(APP_VERSION) ?></span>
  </div>
</footer>
</body>
</html>
