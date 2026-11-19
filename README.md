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
| Elvis Mwirigi Kanyugi | CIT-223-120/2024 | nomerelvis | [e.g. repo manager, catalog page] |
| Doreen Mulee| CIT-223-070/2024 | doreenmulee26@gmail.com | [task] |
| Lempukoti Alvin Kimani | CIT-223-072/2024 | alvinkimani685@gmail.com | [task] |
| Zeituna Saadia | CIT-223-036/2024 | zeitunasaadia@gmail.com | [task] |
| Georgina Imbuga | CIT-223-099/2024 | anyangeimbuga@gmail.com | [task] |
| Evans Mwirigi | CIT-223-068/2024 | mwirigi595@gmail.com | [task] | 

## Foundation decisions

We chose Elvis Mwirigi Kanyugi's solo project as our base because [reason, e.g. cleanest structure or most complete features]. [Member 1] brought [improvement], [Member 2] brought [improvement], and so on, each merged through a pull request.

## Interfaces

| Function | Takes | Returns |
|----------|-------|---------|
| loadUsers() | nothing | array of users (empty if file missing) |
| findUserByEmail($email) | string email | user array or null |
| addUser($user) | user array | true, or false if duplicate email |
| startSession() | nothing | nothing (sets HttpOnly and SameSite cookie) |
| isLoggedIn() | nothing | bool |
| currentUser() | nothing | user array or null |
| requireLogin() | nothing | nothing (saves requested page, redirects to login) |
| requireRole($role) | string role | nothing (403 page if role doesn't match) |