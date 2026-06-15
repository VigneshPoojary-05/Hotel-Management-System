-- Hotel Booking System Database
-- Import this file first in phpMyAdmin

CREATE DATABASE IF NOT EXISTS hotel;
USE hotel;

CREATE TABLE IF NOT EXISTS room (
    rid    INT PRIMARY KEY,
    rtype  VARCHAR(50)   NOT NULL,
    cap    INT           NOT NULL,
    price  DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('available','booked') DEFAULT 'available'
);

CREATE TABLE IF NOT EXISTS admin (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    uid      INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(50)  NOT NULL,
    phone    VARCHAR(15)
);

CREATE TABLE IF NOT EXISTS bookings (
    bid      INT AUTO_INCREMENT PRIMARY KEY,
    uid      INT  NOT NULL,
    rid      INT  NOT NULL,
    checkin  DATE NOT NULL,
    checkout DATE DEFAULT NULL,
    status   ENUM('active','completed') DEFAULT 'active'
);

-- Admin login: admin / admin123
INSERT INTO admin (username, password) VALUES ('admin', 'admin123');

-- User logins: user123
INSERT INTO users (name, email, password, phone) VALUES
('John Doe',   'john@example.com', 'user123', '9876543210'),
('Jane Smith', 'jane@example.com', 'user123', '9123456789');

INSERT INTO room (rid, rtype, cap, price, status) VALUES
(101, 'Single Semi',   1, 800.00,  'available'),
(102, 'Single Deluxe', 1, 1200.00, 'available'),
(103, 'Double Semi',   2, 1500.00, 'booked'),
(104, 'Double Deluxe', 2, 2000.00, 'available');

INSERT INTO bookings (uid, rid, checkin, status) VALUES (1, 103, CURDATE(), 'active');
