CREATE DATABASE IF NOT EXISTS `01_kaiser_mobiles` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `01_kaiser_mobiles`;
CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','user') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS `enquiries` (
 id INT AUTO_INCREMENT PRIMARY KEY,
   `customer_name` TEXT NOT NULL,
  `email` TEXT NOT NULL,
  `phone` TEXT NOT NULL,
  `product` TEXT NOT NULL,
  `message` TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- After registering your own account, promote it to admin using:
-- UPDATE users SET role='admin' WHERE email='your-email@example.com';
