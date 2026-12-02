CREATE DATABASE IF NOT EXISTS campus_operations CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_operations;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('Administrator','Registrar Staff','Faculty Member','Student') NOT NULL DEFAULT 'Student',
 status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE students (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL UNIQUE,
 student_number VARCHAR(40) NOT NULL UNIQUE,
 program VARCHAR(120) NOT NULL,
 year_level TINYINT UNSIGNED,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_students_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE faculty (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL UNIQUE,
 employee_number VARCHAR(40) NOT NULL UNIQUE,
 department VARCHAR(120),
 CONSTRAINT fk_faculty_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE courses (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 course_code VARCHAR(30) NOT NULL UNIQUE,
 course_title VARCHAR(160) NOT NULL,
 units TINYINT UNSIGNED NOT NULL DEFAULT 3,
 department VARCHAR(120)
) ENGINE=InnoDB;

CREATE TABLE enrollments (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id INT UNSIGNED NOT NULL,
 course_id INT UNSIGNED NOT NULL,
 school_year VARCHAR(20) NOT NULL,
 semester VARCHAR(30) NOT NULL,
 status ENUM('Pending','Enrolled','Dropped') DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_enrollment(student_id,course_id,school_year,semester),
 FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE,
 FOREIGN KEY(course_id) REFERENCES courses(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE service_requests (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 request_type VARCHAR(100) NOT NULL,
 details TEXT NOT NULL,
 status ENUM('Pending','In Progress','Completed','Rejected') NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE campus_facilities (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 facility_name VARCHAR(120) NOT NULL,
 building VARCHAR(120),
 location_details VARCHAR(255),
 status ENUM('Available','Under Maintenance','Unavailable') DEFAULT 'Available'
) ENGINE=InnoDB;

CREATE TABLE maintenance_requests (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 facility VARCHAR(150) NOT NULL,
 issue TEXT NOT NULL,
 priority ENUM('Low','Normal','High','Urgent') NOT NULL DEFAULT 'Normal',
 status ENUM('Pending','In Progress','Completed','Rejected') NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE announcements (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 body TEXT NOT NULL,
 posted_by INT UNSIGNED NOT NULL,
 published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 status ENUM('Draft','Published','Archived') DEFAULT 'Draft',
 FOREIGN KEY(posted_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE notifications (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 title VARCHAR(150) NOT NULL,
 message TEXT NOT NULL,
 is_read BOOLEAN DEFAULT FALSE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reports (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 report_name VARCHAR(150) NOT NULL,
 generated_by INT UNSIGNED NOT NULL,
 generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 file_path VARCHAR(255),
 FOREIGN KEY(generated_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- Demo administrator. Password is "password". Change it immediately for real deployment.
INSERT INTO users(full_name,email,password_hash,role,status) VALUES
('System Administrator','admin@campus.edu',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','Administrator','Active');
