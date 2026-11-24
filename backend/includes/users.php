<?php
// loadUsers(): takes nothing; returns an array of users from data/users.json,
// or an empty array if the file is missing.
function loadUsers() {}

// findUserByEmail($email): takes a string email;
// returns the matching user array, or null if not found.
function findUserByEmail($email) {}

// addUser($user): takes an array (name, email, password_hash, role).
// Locks data/users.json, checks for a duplicate email while holding the lock,
// writes, flushes, and unlocks on every exit path.
// Returns true if saved, false if the email already exists.
function addUser($user) {}