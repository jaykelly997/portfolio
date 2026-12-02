# GoConnect Tech Academy – Phase 2: Administration

## Features
- One-time first-administrator setup (`admin_setup.php`). It is available only when the `academy_users` table has no admin account.
- Admin sign-in through the existing `login.php` page. Admins are redirected to `admin/index.php`; students continue to their student dashboard.
- Admin dashboard overview: registered student count, pending applications, approved applications and active course count.
- Application management: review student details and change each application to Pending, Approved or Rejected.
- Student directory: view registered students, contact details, registration dates and application counts.
- Course management: add, edit, activate/deactivate (hide by unchecking Active) and delete courses; set duration and fee.
- Public course catalogue and student registration now read active courses from `academy_courses`, instead of a hard-coded list.
- CSRF tokens protect administrator form submissions; prepared statements are used for database writes.

## Setup in XAMPP
1. Back up your current `jayconnect` folder and database.
2. Replace the project folder with this updated `jayconnect` folder.
3. Start Apache and MySQL.
4. Visit `http://localhost/jayconnect/admin_setup.php` and create the first administrator account. Use a strong password of at least 12 characters.
5. After creation, the setup page closes automatically because an admin now exists.
6. Visit `http://localhost/jayconnect/login.php` to sign in as admin, or go directly to `http://localhost/jayconnect/admin/index.php`.
7. Students continue to register from `courses.php` and use `login.php` for access.

## Important notes
- The project uses local MySQL credentials configured in `schema/db.php` (default: root with an empty password). Adjust these for your environment.
- Existing `academy_users` and `course_applications` records are preserved. `academy_courses` is created and seeded with the seven flyer courses if it does not exist; existing course records are not overwritten.
- Deleting a course removes it from the public catalogue but keeps historical application records, because applications store the course name as a snapshot.
- The current phase does not include payment collection, email/SMS notifications, exports, student editing/deletion, multiple admin permissions or audit logs.
- For production deployment, use HTTPS, configure non-default database credentials, restrict access to `admin_setup.php` at the web-server level after initial setup, and review PHP/session/server hardening.
