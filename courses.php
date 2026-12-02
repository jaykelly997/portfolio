<?php
require_once __DIR__ . '/schema/db.php';
$iconMap=['Computer Fundamentals'=>'fa-desktop','Cyber Security'=>'fa-shield-halved','UI/UX Design'=>'fa-pen-ruler','Mobile App Development'=>'fa-mobile-screen-button','Web Development (Coding)'=>'fa-code','AI Engineering'=>'fa-robot','Data Analytics'=>'fa-chart-column'];
$courses=$db->query('SELECT course_name,description,duration,price FROM academy_courses WHERE is_active=1 ORDER BY course_name');
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="stylesheet" href="css/style.css"><title>Courses | GoConnect Tech Academy</title><link rel="stylesheet" href="fontawesome-free-6.1.1-web/css/all.min.css"><link rel="stylesheet" href="css/academy.css"></head><body class="academy-page">
<div class="top">
        <div class="container">
            <div class="element">
                <div class="logo">
                    <h2>GC Tech</h2>
                </div>
                <div class="nav">
                    <ul>
                        <li><a href="index.html" class="active">home</a></li>
                        <li><a href="#service">service</a>  </li>
                        <li><a href="courses.php">courses</a></li>
                        <li><a href="portfolio.html">portfolio</a></li>
                        <li><a href="login.php">student login</a></li>
                        <li><a href="#">about</a></li>
                        <li><a href="#contact">contact</a></li>
                    </ul>
                </div>
                <div class="toggle">
                    <i class="fa fa-bars"></i>
                </div>
            </div>
        </div>
    </div>
<header class="academy-hero"><div class="academy-wrap"><a class="academy-brand" href="index.html"><span class="academy-brand-mark">GC</span> GoConnect Tech Academy</a><div class="academy-hero-grid"><div><span class="academy-kicker">Tech for today. Building the future.</span><h1>Learn skills that move your future forward.</h1><p>Explore practical technology courses designed to help you build confidence, solve problems and prepare for opportunities in the digital world.</p><div style="margin-top:25px"><a class="academy-btn" href="#course-list">Explore courses <i class="fa fa-arrow-down"></i></a> <a class="academy-btn academy-btn-outline" href="login.php">Student / Admin login</a></div></div><div class="academy-hero-art"><img src="image/goconnect-academy-banner.webp" alt="GoConnect Tech Academy courses and soft skills"></div></div></div></header>
<main><section class="academy-section" id="course-list"><div class="academy-wrap"><div class="academy-heading"><span>Our learning paths</span><h2>Explore our courses</h2><p>Choose a course to begin your student registration.</p></div><div class="academy-course-grid">
<?php if($courses->num_rows): while($course=$courses->fetch_assoc()): $icon=$iconMap[$course['course_name']]??'fa-graduation-cap'; ?><article class="academy-course"><div class="academy-course-icon"><i class="fa <?=htmlspecialchars($icon)?>"></i></div><h3><?=htmlspecialchars($course['course_name'])?></h3><p><?=htmlspecialchars($course['description'])?></p><div style="font-size:13px;color:#687789;margin:10px 0"><?=htmlspecialchars($course['duration'])?> · <?=((float)$course['price']>0?'₦'.number_format((float)$course['price'],2):'Fee to be announced')?></div><a href="signup.php?course=<?=urlencode($course['course_name'])?>">Register for this course <i class="fa fa-arrow-right"></i></a></article><?php endwhile; else: ?><p>Course registrations are currently unavailable. Please check again later.</p><?php endif; ?>
</div></div></section><section class="academy-soft"><div class="academy-wrap"><div class="academy-heading"><span>Beyond technical skills</span><h2>In-demand soft skills</h2><p>Build the personal and professional skills needed to thrive in collaborative workplaces.</p></div><div class="academy-soft-grid"><?php foreach(['Critical Thinking','Presentation','Teamwork','Problem Solving','Creativity','Communication'] as $skill): ?><div class="academy-soft-item"><i class="fa fa-check-circle"></i><?=htmlspecialchars($skill)?></div><?php endforeach; ?></div></div></section></main><footer class="academy-footer"><div class="academy-wrap"><p><strong>GoConnect Tech Academy</strong> · Empowering the Digital Workforce · Leading Innovation</p><p>Rounda Roundabout, behind Alak filling station · 08144349382 / 08156200080</p><p>© <?=date('Y')?> GoConnect Tech Academy. All rights reserved.</p></div></footer></body></html>
