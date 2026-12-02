<?php
// Shared database connection for the GoConnect Tech Academy application.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '');
$db->set_charset('utf8mb4');
$db->query('CREATE DATABASE IF NOT EXISTS gcTech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$db->select_db('gcTech');
require_once __DIR__ . '/academy_tables.php';
