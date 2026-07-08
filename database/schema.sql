-- =====================================================
-- MediCare Appointment System - Database Schema
-- =====================================================

CREATE DATABASE IF NOT EXISTS doctor_appointment_system;
USE doctor_appointment_system;

-- ---------------------------------------------------
-- Users table (common login table for patient/doctor/admin)
-- ---------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('patient','doctor','admin') NOT NULL DEFAULT 'patient',
    phone VARCHAR(20),
    photo VARCHAR(255) DEFAULT 'default.png',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Doctor profile details
-- ---------------------------------------------------
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    qualification VARCHAR(150),
    experience_years INT DEFAULT 0,
    consultation_fee DECIMAL(10,2) DEFAULT 0.00,
    bio TEXT,
    available_days VARCHAR(150) DEFAULT 'Sat,Sun,Mon,Tue,Wed',
    available_time VARCHAR(100) DEFAULT '10:00 AM - 5:00 PM',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Patient profile details
-- ---------------------------------------------------
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    age INT,
    gender ENUM('Male','Female','Other'),
    blood_group VARCHAR(5),
    address VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Appointments
-- ---------------------------------------------------
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time VARCHAR(20) NOT NULL,
    reason VARCHAR(255),
    status ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Medical Reports (uploaded by doctor after appointment)
-- ---------------------------------------------------
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    notes TEXT,
    file_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Sample seed data (optional, safe to remove)
-- ---------------------------------------------------

-- password for all sample users is: 123456
INSERT INTO users (name, email, password, role, phone) VALUES
('Farhana Islam', 'farhana@medicare.com', '$2y$10$CuzKPzYVHk/JShyFCvj8OuJMyMRjwh1Ng3vKyib0gfGJKuBJmaFqa', 'doctor', '01711111111'),
('Rakibul Hasan', 'rakibul@medicare.com', '$2y$10$CuzKPzYVHk/JShyFCvj8OuJMyMRjwh1Ng3vKyib0gfGJKuBJmaFqa', 'doctor', '01722222222'),
('Admin User', 'admin@medicare.com', '$2y$10$CuzKPzYVHk/JShyFCvj8OuJMyMRjwh1Ng3vKyib0gfGJKuBJmaFqa', 'admin', '01700000000');

INSERT INTO doctors (user_id, specialization, qualification, experience_years, consultation_fee, bio) VALUES
(1, 'Cardiologist', 'MBBS, FCPS (Cardiology)', 12, 800.00, 'Specialist in heart disease diagnosis and treatment with 12 years of clinical experience.'),
(2, 'Dermatologist', 'MBBS, DDV', 8, 600.00, 'Expert in skin, hair and nail related treatments.');
