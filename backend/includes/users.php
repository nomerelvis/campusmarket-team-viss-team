<?php
// Task A: user storage in a JSON file, with locking.

// Where the users are stored. Tests may define USERS_FILE first to use a temp file.
if (!defined('USERS_FILE')) {
    define('USERS_FILE', __DIR__ . '/../data/users.json');
}

/**
 * Load all user records.
 *
 * @return array A list of associative user records (empty list if the file is missing or broken).
 */
function loadUsers()
{
    if (!is_file(USERS_FILE)) {
        return [];
    }
    $fh = fopen(USERS_FILE, 'r');
    if (!$fh) {
        return [];
    }
    flock($fh, LOCK_SH);              // shared lock: wait if someone is writing
    $json = stream_get_contents($fh);
    flock($fh, LOCK_UN);
    fclose($fh);

    $users = json_decode($json, true);
    return is_array($users) ? $users : [];
}

/**
 * Find a user by their email address (not case sensitive).
 *
 * @param string $email The email address to search for.
 * @return array|null The matching associative user record, or null if not found.
 */
function findUserByEmail($email)
{
    $email = strtolower(trim((string) $email));
    foreach (loadUsers() as $user) {
        if (strtolower($user['email'] ?? '') === $email) {
            return $user;
        }
    }
    return null;
}

/**
 * Add a user record. Locks the file, checks for a duplicate email while
 * holding the lock, writes, flushes and always releases the lock.
 *
 * @param array $user The associative user record to add.
 * @return bool true if added; false if the email already exists or saving failed.
 */
function addUser($user)
{
    $dir = dirname(USERS_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $fh = fopen(USERS_FILE, 'c+');    // 'c+' = open for read/write, create if missing, do NOT empty it
    if (!$fh) {
        return false;
    }

    $added = false;
    try {
        if (!flock($fh, LOCK_EX)) {   // exclusive lock: everyone else waits here
            return false;
        }

        $raw = stream_get_contents($fh);
        $users = json_decode($raw, true);
        if (!is_array($users)) {
            if (trim((string) $raw) !== '') {
                return false;         // file has content we cannot read: do not destroy it
            }
            $users = [];
        }

        // Duplicate check happens INSIDE the lock, so two requests cannot both pass it.
        $newEmail = strtolower(trim($user['email'] ?? ''));
        foreach ($users as $existing) {
            if (strtolower($existing['email'] ?? '') === $newEmail) {
                return false;
            }
        }

        $users[] = $user;
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, json_encode($users, JSON_PRETTY_PRINT));
        fflush($fh);
        $added = true;
    } finally {
        // Runs on EVERY exit path (return, error, success).
        flock($fh, LOCK_UN);
        fclose($fh);
    }
    return $added;
}

/**
 * Change some fields of an existing user (used by the photo upload).
 * Extra function, not in the Week 8 list.
 *
 * @param string $id      The user's id.
 * @param array  $changes Fields to change, e.g. ['photo' => 'abc.jpg'].
 * @return bool true if the user was found and saved.
 */
function updateUser($id, $changes)
{
    $fh = fopen(USERS_FILE, 'c+');
    if (!$fh) {
        return false;
    }
    $saved = false;
    try {
        if (!flock($fh, LOCK_EX)) {
            return false;
        }
        $users = json_decode(stream_get_contents($fh), true);
        if (!is_array($users)) {
            return false;
        }
        foreach ($users as $i => $u) {
            if (($u['id'] ?? '') === $id) {
                $users[$i] = array_merge($u, $changes);
                ftruncate($fh, 0);
                rewind($fh);
                fwrite($fh, json_encode($users, JSON_PRETTY_PRINT));
                fflush($fh);
                $saved = true;
                break;
            }
        }
    } finally {
        flock($fh, LOCK_UN);
        fclose($fh);
    }
    return $saved;
}