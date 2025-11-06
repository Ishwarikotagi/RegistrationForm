-- registration_db.sql
CREATE DATABASE IF NOT EXISTS registration_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE registration_db;

CREATE TABLE IF NOT EXISTS registrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100),
  last_name VARCHAR(100),
  dob DATE,
  gender VARCHAR(10),
  email VARCHAR(150),
  password_hash VARCHAR(255),
  phone VARCHAR(30),
  alt_phone VARCHAR(30),
  address TEXT,
  city VARCHAR(100),
  state VARCHAR(100),
  zip VARCHAR(20),
  country VARCHAR(100),
  occupation VARCHAR(100),
  company VARCHAR(150),
  website VARCHAR(255),
  bio TEXT,
  hobbies TEXT,
  skills TEXT,
  education VARCHAR(100),
  grad_year INT,
  university VARCHAR(200),
  linkedin VARCHAR(255),
  twitter VARCHAR(255),
  resume_path VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
