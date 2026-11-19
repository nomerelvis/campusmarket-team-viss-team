<?php
// startSession(): takes nothing; starts the session with HttpOnly and
// SameSite cookie settings. Returns nothing.
function startSession() {}

// isLoggedIn(): takes nothing; returns true if a user is logged in, otherwise false.
function isLoggedIn() {}

// currentUser(): takes nothing; returns the logged-in user array, or null.
function currentUser() {}

// requireLogin(): takes nothing; if not logged in, saves the requested address
// in the session, redirects to login.php and exits. Returns nothing.
function requireLogin() {}

// requireRole($role): takes a string role; if the user's role does not match,
// sends a 403 with an error page and exits. Returns nothing.
function requireRole($role) {}