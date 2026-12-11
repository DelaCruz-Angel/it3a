CREATE DATABASE IF NOT EXISTS classroom_pass_system;
USE classroom_pass_system;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE passes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pass_number INT NOT NULL,
    status ENUM('available','active') NOT NULL DEFAULT 'available'
);

CREATE TABLE pass_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    pass_id INT NOT NULL,
    reason VARCHAR(100) NOT NULL,
    time_out DATETIME NOT NULL,
    time_in DATETIME NULL,
    status ENUM('active','returned') NOT NULL DEFAULT 'active',
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (pass_id) REFERENCES passes(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO students (first_name, last_name) VALUES
('Angel', 'Dela Cruz'),
('Arlyn', 'Sican'),
('James', 'Bond');

INSERT INTO passes (pass_number) VALUES (1), (2), (3);