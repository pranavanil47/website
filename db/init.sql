CREATE DATABASE IF NOT EXISTS employee_portal;
USE employee_portal;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50) 
);


INSERT INTO employees (username, password) VALUES
('admin', 'pass123'),
('pranav', 'Csec471'),
('Shadi', 'qwerty');

CREATE TABLE guestbook (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT
);