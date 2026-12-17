# campusmarket-team-viss
Group work on backeendd of the Campus market site using PHP and the Database
Team Name: viss-team
Theme: Swap & Save (Eco Campus)
Live Site: campusmarket-elvis-kanyugi.vercel.app

# campusmarket-team-viss-team

Group work on the backend of the Campus Market site using PHP and the database.

## Members

| Name | Admission number | GitHub username | Task owned |
|------|------------------|-----------------|------------|
| Elvis Mwirigi Kanyugi | CIT-223-120/2024 | nomerelvis | repo manager |
| Georgina imbuga anyange | CIT-223-099/2024 | anyangeimbuga | [Adding a product form] |
| Zeituna Saadia | CIT-223-036/2024 | zeitunasaadia | TASK A: Shared layout task |
| Doreen Mulee | CIT-223-070/2024 | Doreen2loud | [Task D: Registration form (register.php, welcome.php)] |
| Lempukoti Alvin Kimani | CIT-223-072/2024 | Alvin-Kimani7391 | Task C: Product Search and Category Filtering |
| Evans Mwirigi | CIT-223-068/2024 | mwirigi2000 | TASK B: A catalog built from data |

## Foundation decisions

We chose Elvis Mwirigi Kanyugi's solo project as our base because of its cleanest structure and most complete features. Doreen Mulee extended the registration validation from her solo project in app.js, adding confirm-password and terms checks and letting valid forms reach the PHP handler.Zeituna Saadia brought about adding specific validation message for quantity and email from her project in app.js,each merged through a pull request.georgina imbuga added the password confirmation tab to the project



## Interfaces

The shared user and authentication function names and contracts are defined below. Implementations belong in `backend/includes/users.php` and `backend/includes/auth.php`. Keep these names stable so team members can build against them from day one. A name change requires a pull request and a message to the team.

| Function | Takes | Returns |
|---|---|---|
| `loadUsers()` | Nothing | An array of associative user records. |
| `findUserByEmail($email)` | `$email`: the email address to search for (`string`) | The matching associative user record (`array`), or `null` if not found. |
| `addUser($user)` | `$user`: the associative user record to add (`array`) | `true` if the user was added successfully; otherwise `false` (`bool`). |
| `startSession()` | Nothing | Nothing (`void`); starts the user's session. |
| `isLoggedIn()` | Nothing | `true` if a user is logged in; otherwise `false` (`bool`). |
| `currentUser()` | Nothing | The logged-in user's associative record (`array`), or `null` if no user is logged in. |
| `requireLogin()` | Nothing | Nothing (`void`); enforces that the current request is from a logged-in user. |
| `requireRole($role)` | `$role`: the required role name (`string`) | Nothing (`void`); enforces that the current user has that role. |

## conflict log

### PR #7 (zeitunasaadia)
 File: README.md (members table)
What conflicted: My branch and main both changed the same row in the members table.
 How I resolved it: I merged main into my branch and kept Doreen's,Alvin's and evans' rows using Accept Both Changes.
 What I kept: Every member's name, admission number, GitHub username and task.

### PR #8 (Doreen2loud)
File: README.md (members table)
What conflicted: My branch and main both filled the first empty row of the members table.
How I resolved it: I merged main into my branch using GitHub's conflict editor and kept Alvin's and Evans's rows along with mine, removing only the conflict markers.
What I kept: Every member's name, admission number, GitHub username and task.

### PR #24 (Doreen2loud)
File: backend/includes/header.php
What conflicted: My branch and main both changed the header menu. main had a new menu that depends on login, with Register at the bottom.
How I resolved it: I merged main into my branch, resolved the conflict in VS Code, moved Register directly after Home and removed the duplicate and the conflict markers.
What I kept: main's login-aware menu and theme choice, and every menu item once.

## pr #6 imbugaanyange
- Resolved the README conflict for Georgina's member entry.
- Added Georgina Imbuga Anyange to the team members table.
- Preserved all existing member and task information
- Kept both the existing members and Georgina's row.
- Kept the team foundation decisions.
- Removed duplicate/conflict content and restored the README formatting.

