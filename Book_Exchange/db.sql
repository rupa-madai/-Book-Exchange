CREATE DATABASE IF NOT EXISTS book_exchange CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_exchange;

-- users
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  firstname VARCHAR(100) NOT NULL,
  middlename VARCHAR(100) DEFAULT NULL,
  lastname VARCHAR(100) NOT NULL,
  gender ENUM('Male','Female','Other') DEFAULT 'Other',
  email VARCHAR(190) NOT NULL UNIQUE,
  contact VARCHAR(50) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  profile_pic VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- books
DROP TABLE IF EXISTS books;
CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(200) NOT NULL,
  edition VARCHAR(100) DEFAULT NULL,
  condition_text TEXT DEFAULT NULL,
  book_pic VARCHAR(255) DEFAULT NULL,
  pdf_file VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- requests
DROP TABLE IF EXISTS requests;
CREATE TABLE requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  book_id INT NOT NULL,
  requester_id INT NOT NULL,
  message TEXT,
  owner_message TEXT,
  status ENUM('submitted','accepted','declined') DEFAULT 'submitted',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
  FOREIGN KEY (requester_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;