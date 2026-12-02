<?php
// Academy-specific tables. Existing legacy tables remain untouched.
$db->query("CREATE TABLE IF NOT EXISTS academy_users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NOT NULL,
 gender VARCHAR(30) DEFAULT NULL,
 date_of_birth DATE DEFAULT NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('student','admin') NOT NULL DEFAULT 'student',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
$db->query("CREATE TABLE IF NOT EXISTS academy_courses (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 course_name VARCHAR(150) NOT NULL UNIQUE,
 description TEXT NOT NULL,
 duration VARCHAR(80) NOT NULL DEFAULT 'To be announced',
 price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
$db->query("CREATE TABLE IF NOT EXISTS course_applications (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 course_name VARCHAR(150) NOT NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_academy_application_user FOREIGN KEY (user_id) REFERENCES academy_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
$seed = [
 ['Computer Fundamentals','Build confidence with computers, operating systems, productivity tools, internet use and digital safety.'],
 ['Cyber Security','Learn security principles, common threats, safe practices, risk awareness and introductory defensive techniques.'],
 ['UI/UX Design','Explore user research, wireframing, prototyping, visual hierarchy, accessibility and interface design.'],
 ['Mobile App Development','Understand mobile application concepts, interface design, app architecture and development workflows.'],
 ['Web Development (Coding)','Learn to build responsive websites with HTML, CSS, JavaScript and backend development foundations.'],
 ['AI Engineering','Get introduced to artificial intelligence, machine learning concepts, AI tools and practical project workflows.'],
 ['Data Analytics','Develop skills in data collection, cleaning, analysis, visualization and communicating insights.']
];
$insert = $db->prepare('INSERT IGNORE INTO academy_courses (course_name, description) VALUES (?, ?)');
foreach ($seed as $item) { $insert->bind_param('ss', $item[0], $item[1]); $insert->execute(); }
