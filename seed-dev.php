<?php
/**
 * Local Development & Demo Sample Data Seeder (CLI Only)
 * Usage: php seed-dev.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Forbidden: CLI only.\n");
}

require __DIR__ . '/portal/app/bootstrap.php';

$adminEmail = 'sensei@jujutsu.local';
$admin = user_find_by_email($adminEmail);
if (!$admin) {
    $admin = user_create('Head Instructor', $adminEmail, 'admin', '1st-dan', 1);
    db()->prepare("UPDATE users SET password_hash = ?, status = 'active' WHERE id = ?")
        ->execute([password_hash('DoGymAdmin2026!', PASSWORD_DEFAULT), $admin['id']]);
}

$memberEmail = 'member@jujutsu.local';
$member = user_find_by_email($memberEmail);
if (!$member) {
    $member = user_create('Alex Taylor', $memberEmail, 'member', '4th-kyu', 0);
    db()->prepare("UPDATE users SET password_hash = ?, status = 'active' WHERE id = ?")
        ->execute([password_hash('DoGymMember2026!', PASSWORD_DEFAULT), $member['id']]);
}

$uid = (int)$member['id'];
$aid = (int)$admin['id'];

foreach (['jj00_01', 'jj00_02', 'jj00_03', 'jj00_04', 'jj5_01', 'jj5_02', 'jj5_03'] as $itemKey) {
    progress_toggle($uid, $itemKey, true, 'sensei', $aid, 'Verified in sample seed');
}

if (count(user_training_list($uid, 5)) === 0) {
    foreach ([['Dojo Mat Session', 'Ukemi, Kote-gaeshi & Strike Entries', 90, 'Moderate', 'Smooth Tai-sabaki off straight punches.'], ['Groundwork', 'Kesagatame Escapes & Hadaka-jime Safety', 60, 'Moderate', 'Immediate tap-and-release discipline.']] as $idx => $log) {
        training_log_add($uid, [
            'discipline' => 'jujutsu',
            'log_date' => date('Y-m-d', strtotime('-' . (($idx + 1) * 2) . ' days')),
            'activity_type' => $log[0],
            'title' => $log[1],
            'duration_mins' => $log[2],
            'intensity' => $log[3],
            'notes' => $log[4],
        ]);
    }
}

if ((int)db()->query("SELECT COUNT(*) FROM fight_records WHERE user_id = $uid")->fetchColumn() === 0) {
    $f = ['Regional Duo / Embu Event', 'Regional', 'Seniors / Adults (18+) — Duo / Embu', 'JJIF', 'L. Grant', 'win', 'Points (Embu)', 'Clean Kuzushi and breakfalls.'];
    fight_record_add($uid, [
        'bout_date' => date('Y-m-d', strtotime('-14 days')),
        'competition' => $f[0],
        'event_level' => $f[1],
        'division' => $f[2],
        'ruleset' => $f[3],
        'opponent_name' => $f[4],
        'outcome' => $f[5],
        'method' => $f[6],
        'notes' => $f[7],
    ], $aid);
}

if (count(journal_entries_list($uid, true)) === 0) {
    $j = ['Kote-gaeshi Entry', 'Break balance toward uke\'s weak corner before rotating the wrist.'];
    journal_entry_add($uid, [
        'entry_date' => date('Y-m-d', strtotime('-1 days')),
        'title' => $j[0],
        'body' => $j[1],
        'visibility' => 'sensei',
    ]);
}

echo "Seeded jujutsu dev data OK (admin=$adminEmail, member=$memberEmail)\n";
