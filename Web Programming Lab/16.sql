CREATE DATABASE student_db;

USE student_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    course VARCHAR(50),
    mark INT
);

INSERT INTO students (name, course, mark)
VALUES
('Arun', 'BCA', 85),
('Anu', 'BSc Computer Science', 90),
('Rahul', 'BCA', 78),
('Meera', 'BSc Computer Science', 95);