-- Create Database
CREATE DATABASE IF NOT EXISTS saiwak_portfolio;
USE saiwak_portfolio;

-- Table for Admin Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    full_name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Skills
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    percentage INT NOT NULL,
    icon_class VARCHAR(100), -- Font Awesome class
    category VARCHAR(50) DEFAULT 'Technical'
);

-- Table for Projects
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    project_link VARCHAR(255),
    github_link VARCHAR(255),
    tech_stack VARCHAR(255),
    category VARCHAR(50) DEFAULT 'Web'
);

-- Table for Contact Messages
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Experience / Resume
CREATE TABLE IF NOT EXISTS resume_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('Experience', 'Education', 'Certification') NOT NULL,
    title VARCHAR(255) NOT NULL,
    organization VARCHAR(255) NOT NULL,
    start_date DATE,
    end_date DATE,
    description TEXT
);

-- Insert Default Admin User (Password: admin123)
-- Hash: $2y$10$vYpW.qQo2yE.v.k7V1L8oe09Y8N.yZ9V7G2X4Y9m.H1G2B3A4C5D6
INSERT INTO users (username, password, email, full_name) VALUES
('admin', '$2y$10$8Wv6pX/oG3R7H6mX.l9Nee3Xp.G7nO3L7e8O9G0H1I2J3K4L5M6N7', 'saiwak786pur@gmail.com', 'Saiwak Ram');

-- Insert Dummy Data for Skills
INSERT INTO skills (name, percentage, icon_class, category) VALUES
('HTML', 95, 'fab fa-html5', 'Frontend'),
('CSS', 90, 'fab fa-css3-alt', 'Frontend'),
('JavaScript', 85, 'fab fa-js', 'Frontend'),
('Bootstrap', 90, 'fab fa-bootstrap', 'Frontend'),
('PHP', 85, 'fab fa-php', 'Backend'),
('MySQL', 80, 'fas fa-database', 'Backend'),
('Git', 88, 'fab fa-git-alt', 'Tools');

-- Insert Dummy Data for Projects
INSERT INTO projects (title, description, image_url, project_link, github_link, tech_stack, category) VALUES
('E-Commerce Multi-Role System', 'A complex management system with Admin, Manager, and User roles.', 'https://images.unsplash.com/photo-1557821552-17105176677c?auto=format&fit=crop&q=80&w=1000', '#', '#', 'PHP, MySQL, Bootstrap', 'Web'),
('Luxury Showroom', 'A premium automotive display platform.', 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=1000', '#', '#', 'HTML, CSS, JS', 'Design'),
('Portfolio Builder', 'Tool for generating professional developer sites.', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=1000', '#', '#', 'PHP, SQL', 'App');

-- Insert Dummy Resume Data
INSERT INTO resume_items (type, title, organization, start_date, end_date, description) VALUES
('Education', 'Bachelor of Computer Science', 'Islamia University Bahawalpur', '2020-09-01', '2024-06-01', 'Focused on software engineering and database management.'),
('Experience', 'Junior Developer', 'Tech Solutions RYK', '2024-07-01', NULL, 'Building responsive web apps and managing backend databases.');
