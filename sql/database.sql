-- Alma Interiors Database Setup
-- Run this script in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS alma_interiors
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE alma_interiors;

-- Contact form submissions table
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    location VARCHAR(200) NOT NULL,
    service_needed VARCHAR(100) NOT NULL,
    visit_time VARCHAR(20) DEFAULT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read TINYINT(1) DEFAULT 0,
    INDEX idx_created_at (created_at),
    INDEX idx_is_read (is_read)
) ENGINE=InnoDB;

-- Curtain samples table (admin-ready)
CREATE TABLE IF NOT EXISTS curtain_samples (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category ENUM(
        'Living Room',
        'Bedroom',
        'Office',
        'Hospital',
        'Accessories',
        'Sheers'
    ) NOT NULL DEFAULT 'Living Room',
    image_path VARCHAR(500) NOT NULL,
    price_min DECIMAL(10,2) DEFAULT NULL,
    price_max DECIMAL(10,2) DEFAULT NULL,
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_featured (is_featured),
    INDEX idx_active (is_active)
) ENGINE=InnoDB;

-- Newsletter subscribers table
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Site statistics (About page counters)
CREATE TABLE IF NOT EXISTS site_stats (
    id INT PRIMARY KEY DEFAULT 1,
    projects_completed INT NOT NULL DEFAULT 300,
    fabric_styles INT NOT NULL DEFAULT 100,
    hotel_office_clients INT NOT NULL DEFAULT 30,
    years_excellence INT NOT NULL DEFAULT 4,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
