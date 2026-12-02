# GoConnect Tech Academy – course registration update

## What was added
- `courses.php`: course catalogue for Computer Fundamentals, Cyber Security, UI/UX Design, Mobile App Development, Web Development (Coding), AI Engineering and Data Analytics.
- `signup.php`: student registration with the selected course pre-filled.
- `login.php` and `logout.php`: student authentication and logout.
- `user_dashboard/homepage.php`: a basic student dashboard showing course applications and their status.
- `schema/academy_tables.php`: creates the new `academy_users` and `course_applications` tables.
- `css/academy.css`: responsive styling matching the existing navy GoConnect visual identity.
- `image/goconnect-academy-banner.webp`: the supplied academy flyer used on the course page.

## Run locally with XAMPP
1. Copy the `jayconnect` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP.
3. The project currently expects the local MySQL account `root` with an empty password. If your MySQL credentials differ, edit `schema/db.php`.
4. Open `http://localhost/jayconnect/courses.php`.
5. Select a course and complete the registration form. The `gcTech` database and the two new academy tables are created automatically when the registration page first connects.
6. After registration, the student is signed in and redirected to the student dashboard. Existing students can use `http://localhost/jayconnect/login.php`.

## Database notes
The new registration flow uses `academy_users` and `course_applications` so it does not depend on the older, incomplete `users` and `student` table definitions. Passwords are stored using PHP `password_hash()` and checked with `password_verify()`. SQL statements use prepared statements.

This update implements the student-facing registration and login flow. It does not yet include an administrator dashboard, course fee/payment processing, password reset, email verification or an admin workflow for approving applications. The existing legacy API files have not been redesigned as part of this update.
