CREATE DATABASE IF NOT EXISTS eventops_db;
USE eventops_db;

-- Table for storing admin users
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for storing events
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    venue VARCHAR(255) NOT NULL,
    register_link VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin user (username: admin, password: password123)
-- In a real production app, never hardcode passwords and use PHP password_hash().
-- The hash below is for 'password123' using bcrypt
INSERT INTO admin_users (username, password_hash) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE username='admin';

-- Insert dummy events
INSERT INTO events (name, description, event_date, venue, register_link)
VALUES 
('Hackathon 2026', 'A 24-hour coding marathon to solve real-world problems. Great for placement prep!', '2026-05-15', 'CS Department, Lab 3', 'https://forms.google.com/dummyhp'),
('Traditional Day', 'Celebrate our culture! Dress up in traditional attire and enjoy the festivities.', '2026-04-25', 'Main Auditorium', 'https://forms.google.com/dummytr'),
('Technical Fest', 'Showcase your technical prowess, paper presentations, and tech quizzes.', '2026-06-10', 'Engineering Blocks A & B', 'https://forms.google.com/dummyte'),
('Coding Contest', 'Test your algorithms and data structure skills in this competitive coding event.', '2026-05-01', 'Virtual (Online)', 'https://forms.google.com/dummycc'),
('AI/ML Workshop', 'Hands-on workshop covering basics of Machine Learning and neural networks.', '2026-05-20', 'Seminar Hall', 'https://forms.google.com/dummyws');
