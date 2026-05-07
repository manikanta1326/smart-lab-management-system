CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    role VARCHAR(20)
);

CREATE TABLE labs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lab_name VARCHAR(50),
    total_systems INT,
    status VARCHAR(50)
);
INSERT INTO labs (lab_name,total_systems,status) VALUES
('Lab 1',40,'Available'),
('Lab 2',35,'Available'),
('Lab 3',30,'Available'),
('Lab 4',45,'Under Maintenance'),
('Lab 5',50,'Available'),
('Lab 6',25,'Available'),
('Lab 7',40,'Available'),
('Lab 8',30,'Available'),
('Lab 9',35,'Available'),
('Lab 10',20,'Available');

CREATE TABLE systems (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lab_name VARCHAR(50),
    pc_number VARCHAR(20),
    status VARCHAR(50)
);

CREATE TABLE software (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lab_name VARCHAR(50),
    software_name VARCHAR(100),
    version VARCHAR(50)
);
INSERT INTO software (lab_name,software_name,version) VALUES

('Lab 1','Python','3.12'),
('Lab 1','VS Code','1.90'),
('Lab 2','Java','JDK 21'),
('Lab 2','NetBeans','17'),
('Lab 3','C Language','GCC Compiler'),
('Lab 3','CodeBlocks','20.03'),
('Lab 4','Python','3.11'),
('Lab 4','Jupyter Notebook','7.0'),
('Lab 5','PHP','8.2'),
('Lab 5','XAMPP','8.2'),
('Lab 6','JavaScript','ES6'),
('Lab 6','Node.js','20'),
('Lab 7','MySQL','8.0'),
('Lab 7','phpMyAdmin','5.2'),
('Lab 8','Android Studio','2024'),
('Lab 8','Kotlin','1.9'),
('Lab 9','Arduino IDE','2.3'),
('Lab 9','Embedded C','Latest'),
('Lab 10','Machine Learning','Python Libraries'),
('Lab 10','TensorFlow','2.16');

CREATE TABLE issues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100),
    lab_name VARCHAR(50),
    pc_number VARCHAR(20),
    issue_text TEXT,
    status VARCHAR(50)
);


CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100),
    lab_name VARCHAR(50),
    pc_number VARCHAR(20),
    booking_date DATE,
    booking_time VARCHAR(50)
);


CREATE TABLE lab_allocations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch VARCHAR(50),
    year VARCHAR(20),
    section VARCHAR(10),
    lab_name VARCHAR(50),
    allocation_date DATE,
    time_slot VARCHAR(50),
    faculty_name VARCHAR(100)
);