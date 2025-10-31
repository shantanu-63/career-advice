-- ========================================
-- CAREER ADVISOR - DATABASE SETUP
-- Run this in phpMyAdmin or MySQL CLI
-- ========================================

-- Create database
CREATE DATABASE IF NOT EXISTS career_advisor 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Use the database
USE career_advisor;

-- ========================================
-- TABLE 1: Users
-- ========================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    total_quizzes INT DEFAULT 0,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- TABLE 2: Quiz Results
-- ========================================
CREATE TABLE IF NOT EXISTS quiz_results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    top_career VARCHAR(100) NOT NULL,
    second_career VARCHAR(100),
    third_career VARCHAR(100),
    total_score INT NOT NULL,
    quiz_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_quiz_date (quiz_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- TABLE 3: Achievements
-- ========================================
CREATE TABLE IF NOT EXISTS achievements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    badge_name VARCHAR(50) NOT NULL,
    badge_desc VARCHAR(200),
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- VERIFY TABLES CREATED
-- ========================================
SHOW TABLES;

-- ========================================
-- OPTIONAL: Create a demo user for testing
-- Username: demo
-- Password: demo123
-- ========================================
-- Uncomment the line below to create a demo user
-- INSERT INTO users (username, email, full_name, password) 
-- VALUES ('demo', 'demo@example.com', 'Demo User', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ========================================
-- SETUP COMPLETE!
-- ========================================
-- Database: career_advisor
-- Tables: users, quiz_results, achievements
-- You can now use the application!
-- ========================================
