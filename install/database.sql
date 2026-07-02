-- AI-Solutions Website Database Setup
-- Run this script in phpMyAdmin to create the database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS ai_solutions;
USE ai_solutions;

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inquiries table (contact form submissions with customer job requirements)
CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    company_name VARCHAR(150) NOT NULL,
    country VARCHAR(100) NOT NULL,
    job_title VARCHAR(150) NOT NULL,
    job_details TEXT NOT NULL,
    status ENUM('pending', 'read', 'responded') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Feedback table (customer reviews)
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT NOT NULL,
    service_type VARCHAR(100),
    approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Articles table (blog posts)
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    author VARCHAR(100),
    image_url VARCHAR(500),
    published TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    location VARCHAR(200),
    image_url VARCHAR(500),
    published TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Gallery images table
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    image_url VARCHAR(500) NOT NULL,
    category VARCHAR(50) DEFAULT 'general',
    published TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Services table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(50) DEFAULT 'code',
    features TEXT,
    published TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Site settings table
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(100) DEFAULT 'AI-Solutions',
    tagline VARCHAR(200) DEFAULT 'Innovative Software Solutions',
    contact_email VARCHAR(100),
    contact_phone VARCHAR(50),
    address TEXT,
    logo_url VARCHAR(500),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admin_users (username, email, password, name) VALUES
('admin', 'admin@ai-solutions.com', '$2y$10$lKessYU09xzNVG.J9HU.jOyN7Cg0/CYadCGh154U.bvZ/6XoExeVi', 'Administrator')
ON DUPLICATE KEY UPDATE username = username;

-- Insert default site settings
INSERT INTO site_settings (site_name, tagline, contact_email, contact_phone, address) VALUES
('AI-Solutions', 'Innovative Software Solutions for Your Business', 'info@ai-solutions.com', '+1 (555) 123-4567', '123 Tech Street, Innovation City, IC 12345')
ON DUPLICATE KEY UPDATE site_name = VALUES(site_name);

-- Insert sample services
INSERT INTO services (title, description, icon, features, published, sort_order) VALUES
('Custom Software Development', 'Tailored software solutions designed to meet your unique business requirements.', 'code', 'Requirements Analysis,Agile Development,Quality Assurance,Deployment & Support', 1, 1),
('Web Application Development', 'Modern, responsive web applications built with cutting-edge technologies.', 'globe', 'Frontend Development,Backend Systems,API Integration,Cloud Deployment', 1, 2),
('Mobile App Development', 'Native and cross-platform mobile applications for iOS and Android.', 'smartphone', 'iOS Development,Android Development,Cross-Platform Apps,App Store Deployment', 1, 3),
('AI & Machine Learning', 'Intelligent solutions leveraging artificial intelligence technologies.', 'brain', 'Data Analysis,Predictive Models,Machine Learning,Natural Language Processing', 1, 4),
('Cloud Services', 'Comprehensive cloud solutions for scalable infrastructure.', 'cloud', 'Cloud Migration,DevOps,Infrastructure Setup,24/7 Support', 1, 5)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Insert sample articles
INSERT INTO articles (title, content, excerpt, author, published, image_url) VALUES
('The Future of AI in Business', '<p>Artificial Intelligence continues to transform businesses across every industry. From automation to predictive analytics, AI is reshaping how companies operate and compete.</p><p>Key developments include:</p><ul><li>Generative AI for content creation</li><li>Machine learning for business intelligence</li><li>Natural language processing for customer service</li><li>Computer vision for manufacturing</li></ul>', 'Explore the latest AI trends impacting businesses worldwide.', 'Sarah Chen', 1, 'https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg?auto=compress&cs=tinysrgb&w=800'),
('Building Scalable Web Applications', '<p>Creating web applications that can handle growth is essential for modern businesses. Here are our top recommendations:</p><ul><li>Design for horizontal scaling</li><li>Implement proper caching</li><li>Use microservices architecture</li><li>Monitor performance metrics</li></ul>', 'Best practices for building web apps that grow with your business.', 'Michael Brown', 1, 'https://images.pexels.com/photos/270348/pexels-photo-270348.jpeg?auto=compress&cs=tinysrgb&w=800'),
('Mobile-First Design Strategy', '<p>With over 60% of web traffic from mobile devices, mobile-first design is essential. Benefits include:</p><ul><li>Better user experience</li><li>Faster load times</li><li>Higher search rankings</li><li>Increased conversions</li></ul>', 'Why designing for mobile first leads to better results.', 'Emily Davis', 1, 'https://images.pexels.com/photos/607812/pexels-photo-607812.jpeg?auto=compress&cs=tinysrgb&w=800')
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Insert sample events
INSERT INTO events (title, description, event_date, location, published, image_url) VALUES
('Tech Innovation Summit 2026', 'Join us for our annual technology summit featuring industry leaders and workshops.', '2026-08-15', 'Convention Center, Innovation City', 1, 'https://images.pexels.com/photos/1540576/pexels-photo-1540576.jpeg?auto=compress&cs=tinysrgb&w=800'),
('AI Workshop Series', 'Hands-on workshops covering machine learning fundamentals and practical applications.', '2026-07-20', 'AI-Solutions Training Center', 1, 'https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg?auto=compress&cs=tinysrgb&w=800'),
('Web Development Bootcamp', 'Intensive 2-day bootcamp on modern web development technologies.', '2026-09-10', 'AI-Solutions Campus', 1, 'https://images.pexels.com/photos/1181671/pexels-photo-1181671.jpeg?auto=compress&cs=tinysrgb&w=800')
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Insert sample gallery images
INSERT INTO gallery_images (title, description, image_url, category, published, sort_order) VALUES
('Team Collaboration', 'Our development team working on innovative solutions', 'https://images.pexels.com/photos/3182812/pexels-photo-3182812.jpeg?auto=compress&cs=tinysrgb&w=800', 'team', 1, 1),
('Modern Office', 'State-of-the-art office space', 'https://images.pexels.com/photos/1595385/pexels-photo-1595385.jpeg?auto=compress&cs=tinysrgb&w=800', 'office', 1, 2),
('Project Launch', 'Celebrating successful project delivery', 'https://images.pexels.com/photos/3183150/pexels-photo-3183150.jpeg?auto=compress&cs=tinysrgb&w=800', 'events', 1, 3),
('Development Workspace', 'Where innovation happens', 'https://images.pexels.com/photos/3182834/pexels-photo-3182834.jpeg?auto=compress&cs=tinysrgb&w=800', 'office', 1, 4),
('Team Meeting', 'Strategic planning sessions', 'https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&cs=tinysrgb&w=800', 'team', 1, 5),
('Innovation Lab', 'Our R&D facility', 'https://images.pexels.com/photos/3184325/pexels-photo-3184325.jpeg?auto=compress&cs=tinysrgb&w=800', 'office', 1, 6)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Insert sample feedback
INSERT INTO feedback (customer_name, rating, comment, service_type, approved) VALUES
('Jennifer Martinez', 5, 'AI-Solutions delivered an exceptional custom software solution. Their team was professional and went above and beyond!', 'Custom Software', 1),
('Robert Thompson', 5, 'The mobile app they developed has received amazing feedback from our users. Great communication throughout!', 'Mobile Development', 1),
('Amanda Wilson', 4, 'Professional team that delivered our web application on time and within budget. Very impressed!', 'Web Development', 1),
('David Lee', 5, 'Their AI integration services helped automate key processes and reduce costs significantly. Highly recommend!', 'AI Solutions', 1),
('Sarah Chen', 5, 'Working with AI-Solutions was a great experience. They delivered a solution that exceeded expectations.', 'Cloud Services', 1)
ON DUPLICATE KEY UPDATE customer_name = VALUES(customer_name);
