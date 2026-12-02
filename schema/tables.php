<?php

// table creation

 $users= "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(1024),
    user_category VARCHAR(50),
    date_created TIME
    
 )";
 $db->query($users);

 $students ="CREATE TABLE IF NOT EXISTS student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(1024),
    email VARCHAR(500),
    gender VARCHAR(50),
    date_of_birth VARCHAR(50),
    course VARCHAR(100),
    price DECIMAL(10,2),
    discount_price DECIMAL(10,2),
    date_of_application TIME
 )";
 $db->query($students);

 $staffs ="CREATE TABLE IF NOT EXISTS staff(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(500),
    email VARCHAR(500),
    course VARCHAR(500),
    gender VARCHAR(100),
    staff_category VARCHAR(100),
    stipend VARCHAR(10,2),
    date_of_application TIME
 )";
 $db->query($staffs);

 $courses ="CREATE TABLE IF NOT EXISTS courses(
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(1024),
    category VARCHAR(500),
    descriptions VARCHAR(1024),
    duration VARCHAR(500),
    price DECIMAL(10,2),
    curriculum VARCHAR(1024),
    date_created TIME
 )";
 $db->query($courses);



?>