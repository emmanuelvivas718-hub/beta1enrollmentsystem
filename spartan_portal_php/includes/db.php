<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password
$db_name = 'spartan_portal_php';

// First, connect to MySQL without specifying a database to ensure we can create it
try {
    $pdo_setup = new PDO("mysql:host=$host", $user, $pass);
    $pdo_setup->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo_setup->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
} catch(PDOException $e) {
    die("Connection failed during setup: " . $e->getMessage() . " - Please ensure XAMPP MySQL is running.");
}

// Now connect to the specific database
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Create users table if it doesn't exist
    $table_sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        middle_name VARCHAR(50) NULL,
        last_name VARCHAR(50) NOT NULL,
        birthday DATE NOT NULL,
        gender VARCHAR(20) NOT NULL,
        sr_code VARCHAR(20) NOT NULL UNIQUE,
        campus VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) DEFAULT 'student',
        is_profile_locked TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($table_sql);

    // Add new columns safely using try-catch for existing db
    try { $pdo->exec("ALTER TABLE users ADD COLUMN is_profile_locked TINYINT(1) DEFAULT 0"); } catch(PDOException $e) {}
    try { $pdo->exec("ALTER TABLE users ADD COLUMN course VARCHAR(100) DEFAULT 'Bachelor of Science in Information Technology'"); } catch(PDOException $e) {}
    try { $pdo->exec("ALTER TABLE users ADD COLUMN year_level VARCHAR(20) DEFAULT '3rd Year'"); } catch(PDOException $e) {}
    try { $pdo->exec("ALTER TABLE users ADD COLUMN current_semester VARCHAR(50) DEFAULT 'First Semester'"); } catch(PDOException $e) {}
    try { $pdo->exec("ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) DEFAULT NULL"); } catch(PDOException $e) {}

    // Create profile_requests table
    $requests_sql = "CREATE TABLE IF NOT EXISTS profile_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        requested_data TEXT NOT NULL,
        status VARCHAR(20) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($requests_sql);

    // Create announcements table
    $announcements_sql = "CREATE TABLE IF NOT EXISTS announcements (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        author VARCHAR(100) NOT NULL,
        type VARCHAR(20) DEFAULT 'info',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($announcements_sql);

    // Create schedules table
    $schedules_sql = "CREATE TABLE IF NOT EXISTS schedules (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        subject_code VARCHAR(50) NOT NULL,
        description VARCHAR(255) NOT NULL,
        day_of_week VARCHAR(15) NOT NULL,
        start_time TIME NOT NULL,
        end_time TIME NOT NULL,
        building VARCHAR(100) NOT NULL DEFAULT 'Main Building',
        room VARCHAR(50) NOT NULL,
        academic_year VARCHAR(20) NOT NULL DEFAULT '2024-2025',
        semester VARCHAR(20) NOT NULL DEFAULT 'First Semester',
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($schedules_sql);

    // Patch existing schedules table independently to avoid swallowing exceptions
    try { $pdo->exec("ALTER TABLE schedules ADD COLUMN building VARCHAR(100) NOT NULL DEFAULT 'Main Building' AFTER end_time"); } catch(PDOException $e) {}
    try { $pdo->exec("ALTER TABLE schedules ADD COLUMN academic_year VARCHAR(20) NOT NULL DEFAULT '2024-2025'"); } catch(PDOException $e) {}
    try { $pdo->exec("ALTER TABLE schedules ADD COLUMN semester VARCHAR(20) NOT NULL DEFAULT 'First Semester'"); } catch(PDOException $e) {}

    // Create grades table for structural ROG generation
    $grades_sql = "CREATE TABLE IF NOT EXISTS grades (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        academic_year VARCHAR(20) NOT NULL,
        semester VARCHAR(20) NOT NULL,
        subject_code VARCHAR(50) NOT NULL,
        description VARCHAR(255) NOT NULL,
        units INT NOT NULL DEFAULT 3,
        final_grade VARCHAR(10) NULL,
        remarks VARCHAR(50) NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($grades_sql);

} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
