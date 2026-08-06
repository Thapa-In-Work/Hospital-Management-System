-- ============================================================
-- Hospital Management System - Database Schema
-- Import this file into MySQL (e.g. phpMyAdmin or:
--   mysql -u root < database/hospital_db.sql
-- ) to create the database and tables.
-- ============================================================

CREATE DATABASE IF NOT EXISTS hospital_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hospital_db;

-- ---------- Users (login / signup) ----------
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(191) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------- Doctors ----------
CREATE TABLE IF NOT EXISTS doctors (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL,
    shift      VARCHAR(50)  NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------- Patients ----------
CREATE TABLE IF NOT EXISTS patients (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    age         INT          NOT NULL,
    cause       VARCHAR(255) NOT NULL,
    contact_num VARCHAR(50)  NOT NULL,
    dob         DATE         NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------- Default admin account ----------
-- Email: admin@edoc.com  |  Password: admin123
INSERT INTO users (email, password_hash)
VALUES ('admin@edoc.com', '$2y$10$HFygTO4mjKcLdsEB2gQZkOpji4cx5dOAaroeQIpMpL.H6uK879NuG')
ON DUPLICATE KEY UPDATE email = email;
