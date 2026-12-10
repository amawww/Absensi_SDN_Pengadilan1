CREATE DATABASE IF NOT EXISTS absensi_sdn_pengadilan1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE absensi_sdn_pengadilan1;

CREATE TABLE IF NOT EXISTS teachers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 employee_no VARCHAR(40) NULL UNIQUE,
 name VARCHAR(120) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS classes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 class_name VARCHAR(60) NOT NULL UNIQUE,
 grade TINYINT UNSIGNED NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS academic_years (
 id INT AUTO_INCREMENT PRIMARY KEY,
 year_name VARCHAR(30) NOT NULL UNIQUE,
 start_date DATE NOT NULL,
 end_date DATE NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','teacher') NOT NULL DEFAULT 'teacher',
 teacher_id INT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_users_teacher FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nis VARCHAR(40) NOT NULL UNIQUE,
 name VARCHAR(120) NOT NULL,
 class_id INT NOT NULL,
 gender ENUM('L','P') NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_students_class FOREIGN KEY (class_id) REFERENCES classes(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS attendances (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 class_id INT NOT NULL,
 academic_year_id INT NOT NULL,
 attendance_date DATE NOT NULL,
 status ENUM('Hadir','Sakit','Izin','Alpa') NOT NULL DEFAULT 'Hadir',
 note VARCHAR(255) NULL,
 recorded_by INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE KEY uq_attendance_student_date_year (student_id,attendance_date,academic_year_id),
 KEY idx_attendance_date_class (attendance_date,class_id),
 CONSTRAINT fk_att_student FOREIGN KEY (student_id) REFERENCES students(id),
 CONSTRAINT fk_att_class FOREIGN KEY (class_id) REFERENCES classes(id),
 CONSTRAINT fk_att_year FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
 CONSTRAINT fk_att_user FOREIGN KEY (recorded_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_logs (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NULL,
 activity VARCHAR(255) NOT NULL,
 ip_address VARCHAR(45) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 KEY idx_audit_created (created_at),
 CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
