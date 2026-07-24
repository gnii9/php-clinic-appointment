-- SQL Schema for Mini Clinic Appointment DB App (Lab 05)
-- Database: web_php_clinic_lab05

CREATE DATABASE IF NOT EXISTS web_php_clinic_lab05
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE web_php_clinic_lab05;

-- 1. Table users (System accounts)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Table patients (Module A: Clinic Patients)
CREATE TABLE IF NOT EXISTS patients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30),
  gender ENUM('male', 'female', 'other') NOT NULL DEFAULT 'other',
  status VARCHAR(30) NOT NULL DEFAULT 'active',
  note TEXT,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY unique_patient_email (email),
  INDEX idx_patients_created_at (created_at),
  INDEX idx_patients_status_created_at (status, created_at),
  INDEX idx_patients_phone (phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Table appointments (Module B: Clinic Appointments)
CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  appointment_code VARCHAR(50) NOT NULL,
  patient_name VARCHAR(100) NOT NULL,
  patient_email VARCHAR(150),
  doctor_name VARCHAR(100) NOT NULL,
  appointment_date DATETIME NOT NULL,
  fee DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  status VARCHAR(30) NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY unique_appointment_code (appointment_code),
  INDEX idx_appointments_created_at (created_at),
  INDEX idx_appointments_status_created_at (status, created_at),
  INDEX idx_appointments_patient_email (patient_email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
