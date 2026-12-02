<?php
session_start();
require_once __DIR__ . '/schema/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? '')); $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') $error = 'Enter your email address and password.';
    else {
        $stmt = $db->prepare('SELECT id,full_name,password_hash,role FROM academy_users WHERE email = ? LIMIT 1'); $stmt->bind_param('s', $email); $stmt->execute(); $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true); $_SESSION['user_id'] = (int)$user['id']; $_SESSION['user_name'] = $user['full_name']; $_SESSION['user_role'] = $user['role'];
            if ($user['role'] === 'admin') { header('Location: admin/index.php'); } else { header('Location: user_dashboard/homepage.php'); } exit;
        } else $error = 'The email address or password is incorrect.';
    }
}
?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Student & Administrator Login | GoConnect Tech Academy</title><link rel="stylesheet" href="fontawesome-free-6.1.1-web/css/all.min.css"><link rel="stylesheet" href="css/academy.css"></head><body class="academy-page"><main class="academy-form-shell"><div class="academy-wrap"><div class="academy-form-layout"><aside class="academy-form-aside"><div><a class="academy-back" href="courses.php"><i class="fa fa-arrow-left"></i> Back to courses</a><h1>Welcome back.</h1><p>Continue your learning journey with GoConnect Tech Academy. Sign in to view your course applications and student information.</p></div><div class="aside-note"><strong>GoConnect Tech Academy</strong><br>Empowering the Digital Workforce · Leading Innovation</div></aside><section class="academy-form-main"><h2>Student / Admin login</h2><p class="intro">Enter your account details to continue. Administrators will be taken to the management dashboard.</p><?php if($error): ?><div class="academy-alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?><form class="academy-form" method="post" action="login.php"><div class="academy-field full"><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></div><div class="academy-field full"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div><button class="academy-btn" type="submit"><i class="fa fa-right-to-bracket"></i> Log in</button></form><div class="academy-switch">New to GoConnect Tech Academy? <a href="courses.php">Browse courses</a> or <a href="signup.php">create an account</a>.</div></section></div></div></main></body></html>
