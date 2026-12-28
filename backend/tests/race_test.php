<?php
// Race test: sends 10 registrations at the same moment and checks users.json.
//
// Run from the project folder, with the site already running:
//   php backend/tests/race_test.php
//   php backend/tests/race_test.php http://localhost/campusmarket/frontend/register.php
//
// The first argument is the full address of register.php (default: the
// built-in PHP server on port 8000). users.json is read from disk, so run
// this on the same computer that runs the site.
if (php_sapi_name() !== 'cli') { exit("Run this from the command line.\n"); }

$url   = $argv[1] ?? 'http://localhost:8000/frontend/register.php';
$file  = __DIR__ . '/../data/users.json';
$count = 10;
$run   = bin2hex(random_bytes(4));   // makes the emails unique on every run

// 1. Build 10 different registrations (same password, different email).
$emails  = [];
$handles = [];
$multi   = curl_multi_init();

for ($i = 1; $i <= $count; $i++) {
    $email    = "racetest-{$run}-{$i}@example.com";
    $emails[] = $email;

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'name'             => "Race Test $i",
            'email'            => $email,
            'password'         => 'password123',
            'confirm_password' => 'password123',
            'terms'            => '1',
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,   // a good registration answers 303
        CURLOPT_TIMEOUT        => 30,
    ]);
    curl_multi_add_handle($multi, $ch);
    $handles[] = $ch;
}

// 2. Send all 10 at the same moment and wait for them to finish.
$running = null;
do {
    curl_multi_exec($multi, $running);
    if ($running) { curl_multi_select($multi, 1.0); }
} while ($running > 0);

$accepted = 0;
foreach ($handles as $i => $ch) {
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error  = curl_error($ch);
    echo 'Request ' . ($i + 1) . ': HTTP ' . $status . ($error ? " ($error)" : '') . "\n";
    if ($status === 303) { $accepted++; }
    curl_multi_remove_handle($multi, $ch);
    curl_close($ch);
}
curl_multi_close($multi);

// 3. Read users.json and check it.
$raw   = is_file($file) ? file_get_contents($file) : '';
$users = json_decode($raw, true);
$validJson = is_array($users);

$found = 0;
if ($validJson) {
    $stored = array_map(fn($u) => strtolower($u['email'] ?? ''), $users);
    foreach ($emails as $email) {
        if (in_array($email, $stored, true)) { $found++; }
    }
}

echo "\nRegistrations accepted (HTTP 303): $accepted of $count\n";
echo 'users.json is valid JSON: ' . ($validJson ? 'yes' : 'NO') . "\n";
echo "Test users found in users.json: $found of $count\n";

$pass = $validJson && $found === $count;
echo $pass ? "PASS\n" : "FAIL\n";

// 4. Optional: remove ALL race-test users (from this run and earlier runs) with   --cleanup
if (in_array('--cleanup', $argv, true) && $validJson) {
    $isTestUser = fn($u) => (bool) preg_match('/^racetest-[0-9a-f]+-\d+@example\.com$/i', $u['email'] ?? '');
    $left = array_values(array_filter($users, fn($u) => !$isTestUser($u)));
    $removed = count($users) - count($left);
    file_put_contents($file, json_encode($left, JSON_PRETTY_PRINT), LOCK_EX);
    echo "Removed $removed test user(s) from users.json.\n";
}

exit($pass ? 0 : 1);
