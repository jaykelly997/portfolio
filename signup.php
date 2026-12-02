<?php
session_start();
require_once __DIR__ . '/schema/db.php';
$courseResult = $db->query("SELECT course_name FROM academy_courses WHERE is_active=1 ORDER BY course_name");
$courses = []; while ($courseRow = $courseResult->fetch_assoc()) $courses[] = $courseRow['course_name'];
$selectedCourse = trim($_GET['course'] ?? $_POST['course'] ?? '');
if (!in_array($selectedCourse, $courses, true)) $selectedCourse = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? ''); $gender = trim($_POST['gender'] ?? '');
    $dob = trim($_POST['date_of_birth'] ?? ''); $password = $_POST['password'] ?? ''; $confirm = $_POST['confirm_password'] ?? '';
    if ($name === '' || $email === '' || $phone === '' || $selectedCourse === '' || $password === '' || $confirm === '') $error = 'Please complete all required fields and select a course.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address.';
    elseif (strlen($password) < 8) $error = 'Your password must contain at least 8 characters.';
    elseif ($password !== $confirm) $error = 'The passwords do not match.';
    else {
        try {
            $db->begin_transaction();
            $check = $db->prepare('SELECT id FROM academy_users WHERE email = ? LIMIT 1'); $check->bind_param('s', $email); $check->execute();
            if ($check->get_result()->num_rows > 0) throw new RuntimeException('An account with this email already exists. Please log in instead.');
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $dobValue = $dob !== '' ? $dob : null; $genderValue = $gender !== '' ? $gender : null;
            $stmt = $db->prepare('INSERT INTO academy_users (full_name,email,phone,gender,date_of_birth,password_hash) VALUES (?,?,?,?,?,?)');
            $stmt->bind_param('ssssss', $name, $email, $phone, $genderValue, $dobValue, $hash); $stmt->execute(); $userId = $db->insert_id;
            $app = $db->prepare('INSERT INTO course_applications (user_id,course_name) VALUES (?,?)'); $app->bind_param('is', $userId, $selectedCourse); $app->execute();
            $db->commit();
            $_SESSION['user_id'] = $userId; $_SESSION['user_name'] = $name; $_SESSION['user_role'] = 'student';
            header('Location: user_dashboard/homepage.php?registered=1'); exit;
        } catch (RuntimeException $e) { $db->rollback(); $error = $e->getMessage(); }
          catch (Throwable $e) { $db->rollback(); $error = 'Registration could not be completed. Please try again.'; }
    }
}
?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Student Registration | GoConnect Tech Academy</title><link rel="stylesheet" href="fontawesome-free-6.1.1-web/css/all.min.css"><link rel="stylesheet" href="css/academy.css"></head><body class="academy-page"><main class="academy-form-shell"><div class="academy-wrap"><div class="academy-form-layout"><aside class="academy-form-aside"><div><a class="academy-back" href="courses.php"><i class="fa fa-arrow-left"></i> Back to courses</a><h1>Start building your future in tech.</h1><p>Join GoConnect Tech Academy and take the next step toward practical digital skills, confidence and career opportunities.</p></div><div class="aside-note"><strong>GoConnect Tech Academy</strong><br>Tech for Today: Building the Future<br>Rounda Roundabout, behind Alak filling station</div></aside><section class="academy-form-main"><h2>Student registration</h2><p class="intro">Create your student account and submit your course application.</p><?php if($error): ?><div class="academy-alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?><?php if($selectedCourse): ?><div class="academy-selected"><strong>Selected course:</strong> <?php echo htmlspecialchars($selectedCourse); ?></div><?php endif; ?><form class="academy-form" method="post" action="signup.php"><input type="hidden" name="course" value="<?php echo htmlspecialchars($selectedCourse); ?>"><div class="academy-field full"><label for="full_name">Full name *</label><input id="full_name" name="full_name" type="text" autocomplete="name" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"></div><div class="academy-field"><label for="email">Email address *</label><input id="email" name="email" type="email" autocomplete="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></div><div class="academy-field"><label for="phone">Phone number *</label><input id="phone" name="phone" type="tel" autocomplete="tel" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"></div><div class="academy-field"><label for="gender">Gender</label><select id="gender" name="gender"><option value="">Select gender</option><option>Male</option><option>Female</option><option>Prefer not to say</option></select></div><div class="academy-field"><label for="date_of_birth">Date of birth</label><input id="date_of_birth" name="date_of_birth" type="date" value="<?php echo htmlspecialchars($_POST['date_of_birth'] ?? ''); ?>"></div><div class="academy-field full"><label for="password">Create password * (minimum 8 characters)</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required></div><div class="academy-field full"><label for="confirm_password">Confirm password *</label><input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required></div><button class="academy-btn" type="submit"><i class="fa fa-user-plus"></i> Create account & apply</button></form><div class="academy-switch">Already registered? <a href="login.php">Log in here</a></div></section></div></div></main></body></html>
