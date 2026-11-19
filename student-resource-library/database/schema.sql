-- Collaborative Student Resource Exchange Library
-- Import in phpMyAdmin, or run: mysql -u root -p < database/schema.sql
 
CREATE DATABASE IF NOT EXISTS student_resource_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_resource_library;
 
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS ratings;
DROP TABLE IF EXISTS requests;
DROP TABLE IF EXISTS resources;
DROP TABLE IF EXISTS users;
 
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  enrollment_no VARCHAR(20) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  branch VARCHAR(50) NOT NULL DEFAULT 'CSE',
  semester TINYINT NOT NULL DEFAULT 5,
  points INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
 
CREATE TABLE resources (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  subject VARCHAR(80) NOT NULL,
  semester TINYINT NOT NULL,
  type ENUM('Notes','Question Paper','Book','Assignment','Lab Manual','Project','Other') NOT NULL DEFAULT 'Notes',
  file_name VARCHAR(200) NULL,
  file_path VARCHAR(200) NULL,
  external_link VARCHAR(300) NULL,
  downloads INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_subject (subject),
  INDEX idx_semester (semester)
) ENGINE=InnoDB;
 
CREATE TABLE ratings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  resource_id INT NOT NULL,
  user_id INT NOT NULL,
  rating TINYINT NOT NULL,
  UNIQUE KEY uq_rating (resource_id, user_id),
  FOREIGN KEY (resource_id) REFERENCES resources(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
 
CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  resource_id INT NOT NULL,
  user_id INT NOT NULL,
  body VARCHAR(500) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (resource_id) REFERENCES resources(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
 
CREATE TABLE requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  description VARCHAR(500) NOT NULL,
  subject VARCHAR(80) NOT NULL,
  status ENUM('Open','Fulfilled') NOT NULL DEFAULT 'Open',
  fulfilled_resource_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (fulfilled_resource_id) REFERENCES resources(id) ON DELETE SET NULL
) ENGINE=InnoDB;
 
-- Sample data (every sample user has the password: password123)
INSERT INTO users (name, enrollment_no, email, password, branch, semester, points) VALUES
('Bhakti Balapurkar','0832CS241049','bhakti@example.com','$2y$10$tdEJFJ1IRdyI7EDVa4Ty7uLAX4Hyqjp1PIT3IhnEXuBLuM3SzJTfi','CSE',5,35),
('Aman Nagar','0832CS241027','aman@example.com','$2y$10$tdEJFJ1IRdyI7EDVa4Ty7uLAX4Hyqjp1PIT3IhnEXuBLuM3SzJTfi','CSE',5,25),
('Arpit Singh Patel','0832CS241041','arpit@example.com','$2y$10$tdEJFJ1IRdyI7EDVa4Ty7uLAX4Hyqjp1PIT3IhnEXuBLuM3SzJTfi','CSE',5,20),
('Aalok Raghuvanshi','0832CS241002','aalok@example.com','$2y$10$tdEJFJ1IRdyI7EDVa4Ty7uLAX4Hyqjp1PIT3IhnEXuBLuM3SzJTfi','CSE',5,10);
 
INSERT INTO resources (user_id, title, description, subject, semester, type, external_link, downloads) VALUES
(1,'HTML5 and CSS3 Quick Notes','Short unit-wise notes covering HTML tags, forms, tables, CSS selectors, box model and flexbox. Good for last-day revision.','Internet & Web Technology',5,'Notes','https://developer.mozilla.org/en-US/docs/Learn',12),
(2,'PHP and MySQL Lab Programs','Lab manual with 15 PHP programs including form handling, sessions, cookies and CRUD with MySQL.','Internet & Web Technology',5,'Lab Manual','https://www.php.net/manual/en/',9),
(3,'DBMS Previous Year Papers (2019-2024)','Collected question papers for Database Management Systems with the repeated questions marked.','Database Management Systems',4,'Question Paper','https://www.rgpv.ac.in/',17),
(1,'Operating System Concepts - Summary','Process scheduling, deadlocks, memory management and file systems explained in simple points.','Operating Systems',4,'Notes','https://www.geeksforgeeks.org/operating-systems/',7),
(4,'JavaScript DOM Practice Assignment','Ten practice problems on DOM manipulation, events and form validation, with solutions.','Internet & Web Technology',5,'Assignment','https://developer.mozilla.org/en-US/docs/Web/JavaScript',5),
(3,'Computer Networks - OSI vs TCP/IP','Comparison tables and diagrams for the OSI and TCP/IP models with exam-oriented answers.','Computer Networks',5,'Notes','https://www.geeksforgeeks.org/computer-network-tutorials/',11);
 
INSERT INTO ratings (resource_id, user_id, rating) VALUES
(1,2,5),(1,3,4),(2,1,5),(2,4,4),(3,1,5),(3,2,5),(4,3,4),(5,1,4),(6,2,5),(6,4,4);
 
INSERT INTO comments (resource_id, user_id, body) VALUES
(1,2,'Very helpful for the quick revision before the lab exam.'),
(3,1,'The marked repeated questions saved a lot of time. Thanks!'),
(2,4,'Program 9 (sessions) was exactly what I needed.');
 
INSERT INTO requests (user_id, title, description, subject, status) VALUES
(4,'Software Engineering unit 3 notes','Looking for notes on SDLC models and software testing for the unit test.','Software Engineering','Open'),
(2,'Theory of Computation solved examples','Need solved examples for DFA, NFA and regular expressions.','Theory of Computation','Open');
