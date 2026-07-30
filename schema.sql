-- SQL script to create the abita_ums database and required tables
CREATE DATABASE IF NOT EXISTS `abita_ums` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `abita_ums`;

DROP TABLE IF EXISTS `results`;
DROP TABLE IF EXISTS `courses`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `lecturers`;
DROP TABLE IF EXISTS `admins`;

CREATE TABLE `students` (
    `matric_number` VARCHAR(20) NOT NULL,
    `surname` VARCHAR(100) NOT NULL,
    `firstname` VARCHAR(100) NOT NULL,
    `department_id` VARCHAR(10) NOT NULL,
    `level` VARCHAR(10) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`matric_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `lecturers` (
    `staff_id` VARCHAR(20) NOT NULL,
    `surname` VARCHAR(100) NOT NULL,
    `firstname` VARCHAR(100) NOT NULL,
    `department` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `admins` (
    `admin_id` VARCHAR(20) NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(50) NOT NULL,
    PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `courses` (
    `course_code` VARCHAR(20) NOT NULL,
    `course_title` VARCHAR(150) NOT NULL,
    `credit_units` INT NOT NULL,
    `semester` VARCHAR(10) NOT NULL,
    `level` VARCHAR(10) NOT NULL,
    PRIMARY KEY (`course_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `results` (
    `result_id` INT NOT NULL AUTO_INCREMENT,
    `matric_number` VARCHAR(20) NOT NULL,
    `course_code` VARCHAR(20) NOT NULL,
    `ca_score` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `exam_score` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `total_score` DECIMAL(6,2) AS (ca_score + exam_score) STORED,
    `grade` VARCHAR(2) NOT NULL,
    `grade_point` DECIMAL(3,2) NOT NULL,
    `semester` VARCHAR(10) NOT NULL,
    `academic_year` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`result_id`),
    UNIQUE KEY `student_course_unique` (`matric_number`, `course_code`, `semester`, `academic_year`),
    CONSTRAINT `fk_results_student` FOREIGN KEY (`matric_number`) REFERENCES `students` (`matric_number`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_results_course` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `students` (`matric_number`, `surname`, `firstname`, `department_id`, `level`, `password`) VALUES
('ABU/17/001', 'BHADMAN', 'Ade', 'CS', '400L', '$2b$12$oXHG.bF32Chr3qJjDeH57./Ax9evQwjzTn9kfvv40jYyoPNP3oRPW');

INSERT INTO `lecturers` (`staff_id`, `surname`, `firstname`, `department`, `password`) VALUES
('LECT001', 'Kadri', 'A.F.', 'Computer Science', '$2b$12$ALS19CfXf.DFGPfPpQppguvaCNxCR/KfboQ7yAWfrAutUl0NDH59u');

INSERT INTO `admins` (`admin_id`, `name`, `password`, `role`) VALUES
('ADMIN001', 'University Registrar', '$2b$12$IICiJZZzpOBsp1ms7Hv75upu26xj3KCX8CYukb8pndeMEc/NrVuLa', 'Registrar');

INSERT INTO `courses` (`course_code`, `course_title`, `credit_units`, `semester`, `level`) VALUES
('CSC401', 'Advanced Database Systems', 3, 'First', '400L'),
('CSC402', 'Software Engineering', 3, 'First', '400L'),
('CSC403', 'Computer Networks', 2, 'First', '400L'),
('CSC404', 'Artificial Intelligence', 3, 'First', '400L'),
('CSC405', 'Web Application Development', 2, 'First', '400L');

INSERT INTO `results` (`matric_number`, `course_code`, `ca_score`, `exam_score`, `grade`, `grade_point`, `semester`, `academic_year`) VALUES
('ABU/17/001', 'CSC401', 25.00, 60.00, 'A', 5.00, 'First', '2025/2026'),
('ABU/17/001', 'CSC402', 23.00, 55.00, 'B', 4.00, 'First', '2025/2026'),
('ABU/17/001', 'CSC403', 20.00, 48.00, 'C', 3.00, 'First', '2025/2026'),
('ABU/17/001', 'CSC404', 27.00, 57.00, 'A', 5.00, 'First', '2025/2026'),
('ABU/17/001', 'CSC405', 22.00, 50.00, 'C', 3.00, 'First', '2025/2026');
