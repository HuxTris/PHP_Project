CREATE DATABASE IF NOT EXISTS php_project;

USE php_project;

CREATE TABLE IF NOT EXISTS practice_notes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  content TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO practice_notes (title, content)
VALUES ('Day 1', 'Setup PHP, Composer, MySQL, and Git.');
