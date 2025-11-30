-- database/schema.sql
CREATE DATABASE IF NOT EXISTS sportdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sportdb;

-- ===== users =====
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','coach','member') DEFAULT 'member'
) ENGINE=InnoDB;

-- ===== activities =====
CREATE TABLE activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    day_of_week ENUM('Mon','Tue','Wed','Thu','Fri','Sat','Sun') NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    capacity INT NOT NULL,
    coach_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_activity_coach
        FOREIGN KEY (coach_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ===== enrollments =====
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    activity_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_enroll_member
        FOREIGN KEY (member_id) REFERENCES users(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_enroll_activity
        FOREIGN KEY (activity_id) REFERENCES activities(id)
        ON DELETE CASCADE,
    CONSTRAINT uq_member_activity UNIQUE (member_id, activity_id)
) ENGINE=InnoDB;
