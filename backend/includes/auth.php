<?php

/**
 * Start the user's session.
 *
 * @return void
 */
function startSession()
{
}

/**
 * Check whether a user is logged in.
 *
 * @return bool True if a user is logged in; otherwise false.
 */
function isLoggedIn()
{
}

/**
 * Get the currently logged-in user's record.
 *
 * @return array|null The associative user record, or null if no user is logged in.
 */
function currentUser()
{
}

/**
 * Enforce that the current request is made by a logged-in user.
 *
 * @return void
 */
function requireLogin()
{
}

/**
 * Enforce that the current user has the specified role.
 *
 * @param string $role The required role name.
 * @return void
 */
function requireRole($role)
{
}
