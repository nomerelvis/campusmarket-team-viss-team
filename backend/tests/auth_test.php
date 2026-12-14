<?php
// Run from the command line:  php backend/tests/auth_test.php
if (php_sapi_name() !== 'cli') { exit("Run this from the command line.\n"); }

// Use a temporary file so the real users.json is never touched.
define('USERS_FILE', sys_get_temp_dir() . '/campusmarket_test_users_' . getmypid() . '.json');
@unlink(USERS_FILE);
require __DIR__ . '/../includes/users.php';

$failed = 0;
function check($label, $ok)
{
    global $failed;
    echo ($ok ? 'PASS' : 'FAIL') . ': ' . $label . "\n";
    if (!$ok) { $failed++; }
}

check('a missing file returns an empty list', loadUsers() === []);

$user = ['id' => 'u1', 'name' => 'Test', 'email' => 'test@example.com',
         'password_hash' => password_hash('secret123', PASSWORD_DEFAULT), 'role' => 'user'];
check('adding a user', addUser($user) === true && count(loadUsers()) === 1);
check('rejecting a duplicate', addUser($user) === false && count(loadUsers()) === 1);

$found = findUserByEmail('TEST@example.com');
check('finding a user by email', $found !== null && $found['id'] === 'u1');
check('an unknown email returns null', findUserByEmail('nobody@example.com') === null);

@unlink(USERS_FILE);
exit($failed === 0 ? 0 : 1);