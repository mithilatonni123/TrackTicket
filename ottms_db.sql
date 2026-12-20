-- Create and use database
CREATE DATABASE ottms_db;
USE ottms_db;


-- Users Table
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- Admins Table
CREATE TABLE admins (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- Trains Table
CREATE TABLE trains (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  from_station VARCHAR(100) NOT NULL,
  to_station VARCHAR(100) NOT NULL,
  departure_time TIME NOT NULL,
  seats INT NOT NULL
);

-- Train Classes Table
CREATE TABLE train_classes (
  id INT PRIMARY KEY AUTO_INCREMENT,
  train_id INT NOT NULL,
  class_name VARCHAR(50) NOT NULL,
  fare DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (train_id) REFERENCES trains(id) ON DELETE CASCADE
);

-- Bookings Table
CREATE TABLE bookings (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  train_id INT NOT NULL,
  journey_date DATE NOT NULL,
  seats_booked INT NOT NULL,
  class_id INT,
  payment_status ENUM('pending', 'paid') DEFAULT 'pending',
  payment_date DATETIME DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (train_id) REFERENCES trains(id) ON DELETE CASCADE,
  FOREIGN KEY (class_id) REFERENCES train_classes(id) ON DELETE SET NULL
);

-- Announcements Table
CREATE TABLE announcements (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Feedbacks Table
CREATE TABLE feedbacks (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  feedback TEXT NOT NULL,
  rating INT NOT NULL,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
