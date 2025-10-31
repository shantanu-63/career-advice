<?php
/**
 * Automatic Database Setup
 * Run this once to create database and tables
 */

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'career_advisor';

$success = [];
$errors = [];

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $success[] = "Connected to MySQL";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $success[] = "Database '$dbname' created";
    
    // Use database
    $pdo->exec("USE $dbname");
    
    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            total_quizzes INT DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $success[] = "Table 'users' created";
    
    // Create quiz_results table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS quiz_results (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            top_career VARCHAR(100) NOT NULL,
            second_career VARCHAR(100),
            third_career VARCHAR(100),
            total_score INT NOT NULL,
            quiz_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $success[] = "Table 'quiz_results' created";
    
    // Create achievements table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS achievements (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            badge_name VARCHAR(50) NOT NULL,
            badge_desc VARCHAR(200),
            earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $success[] = "Table 'achievements' created";
    
    $success[] = "✅ Setup Complete!";
    
} catch (PDOException $e) {
    $errors[] = "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .container { background: white; padding: 40px; border-radius: 16px; max-width: 600px; width: 100%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        h1 { color: #667eea; margin-bottom: 30px; text-align: center; }
        .success { background: #d4edda; color: #155724; padding: 12px 20px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; padding: 12px 20px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #dc3545; }
        .btn { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; border-radius: 8px; margin: 10px 5px; font-weight: 600; transition: transform 0.2s; }
        .btn:hover { transform: translateY(-2px); }
        .actions { text-align: center; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 Database Setup</h1>
        
        <?php foreach ($success as $msg): ?>
            <div class="success">✓ <?= $msg ?></div>
        <?php endforeach; ?>
        
        <?php foreach ($errors as $msg): ?>
            <div class="error">✗ <?= $msg ?></div>
        <?php endforeach; ?>
        
        <?php if (empty($errors)): ?>
            <div class="actions">
                <a href="home.php" class="btn">Go to Home</a>
                <a href="reg.php" class="btn">Register</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
