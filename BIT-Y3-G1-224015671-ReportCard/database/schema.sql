-- ============================================================
-- schema.sql : School Report Card System
-- Import first, then import seed.sql
-- (phpMyAdmin > Import, or:  mysql -u root < database/schema.sql)
-- ============================================================
CREATE DATABASE IF NOT EXISTS bit_report_card_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bit_report_card_db;

DROP TABLE IF EXISTS marks;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS users;

-- 1) users: everyone who can log in (admin, teacher, parent)
CREATE TABLE users (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,                 -- password_hash(), never plain text
    role          ENUM('admin','teacher','parent') NOT NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2) students: one row per student. parent_id links a student to a parent account.
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    reg_number VARCHAR(20)  NOT NULL UNIQUE,
    full_name  VARCHAR(100) NOT NULL,
    class_name VARCHAR(30)  NOT NULL,
    parent_id  INT NULL,
    CONSTRAINT fk_students_parent FOREIGN KEY (parent_id) REFERENCES users(user_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3) subjects
CREATE TABLE subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    code       VARCHAR(10)  NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 4) marks: one row per student + subject + term, entered by a teacher
CREATE TABLE marks (
    mark_id        INT AUTO_INCREMENT PRIMARY KEY,
    student_id     INT NOT NULL,
    subject_id     INT NOT NULL,
    term           ENUM('Term 1','Term 2','Term 3') NOT NULL,
    marks_obtained DECIMAL(5,2) NOT NULL CHECK (marks_obtained BETWEEN 0 AND 100),
    grade          CHAR(1) NOT NULL,
    teacher_id     INT NOT NULL,
    UNIQUE KEY uq_student_subject_term (student_id, subject_id, term),   -- no duplicate marks
    CONSTRAINT fk_marks_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    CONSTRAINT fk_marks_subject FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE,
    CONSTRAINT fk_marks_teacher FOREIGN KEY (teacher_id) REFERENCES users(user_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Normalisation notes (3NF)
--  * Every table has a single-column primary key and atomic columns (1NF).
--  * Every non-key column depends on the whole key (2NF: all keys are single columns).
--  * Names of students, subjects and teachers are stored once and reached through
--    foreign keys, so nothing is repeated in marks (3NF).
--  * 'grade' is derived from marks_obtained. It is kept because the project
--    specification lists it, and it is always written by one function (Grade::fromMarks).
-- ------------------------------------------------------------
