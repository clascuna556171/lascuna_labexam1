CREATE DATABASE IF NOT EXISTS student_record;
USE student_record;

CREATE TABLE IF NOT EXISTS students (
  student_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(50),
  course VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample insert (optional)
-- INSERT INTO students (full_name, email, phone, course) VALUES
-- ('Dodong Burlasoy', 'dodong@gmail.com', '09123456789', 'BSIT');