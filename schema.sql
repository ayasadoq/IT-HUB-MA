-- Database Schema for IT Hub Marocain

CREATE DATABASE IF NOT EXISTS ithub_marocain;
USE ithub_marocain;

-- Users Table (Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    color_hex VARCHAR(7) DEFAULT '#FF6A00', -- Neon Orange Default
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATETIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    category_id INT,
    image_url VARCHAR(255),
    price DECIMAL(10, 2) DEFAULT 0.00,
    max_capacity INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Registrations Table
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    ticket_code VARCHAR(50) NOT NULL UNIQUE,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Insert Default Categories
INSERT INTO categories (name, color_hex) VALUES 
('Cloud & DevOps', '#00F0FF'),
('Cybersecurity', '#FF003C'),
('Web Development', '#FF6A00'),
('AI & Machine Learning', '#B026FF'),
('Data & Analytics', '#39FF14'),
('Networks & Telecom', '#FFFF00'),
('Startups & Innovation', '#0000FF'),
('Hackathons & Meetups', '#FFFFFF');
