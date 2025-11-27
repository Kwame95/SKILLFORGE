CREATE DATABASE IF NOT EXISTS `skillforge_clone` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `skillforge_clone`;
CREATE TABLE IF NOT EXISTS users ( id INT AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(255), username VARCHAR(100) UNIQUE, email VARCHAR(255) UNIQUE, password VARCHAR(255), oauth_provider VARCHAR(50), oauth_id VARCHAR(255), is_admin TINYINT(1) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP );
CREATE TABLE IF NOT EXISTS courses ( id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(255), description TEXT, price DECIMAL(10,2), video_url TEXT, thumbnail TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP );
CREATE TABLE IF NOT EXISTS cart ( id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, course_id INT, added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP );
CREATE TABLE IF NOT EXISTS purchases ( id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, course_id INT, paystack_reference VARCHAR(255), amount DECIMAL(10,2), paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP );
CREATE TABLE IF NOT EXISTS ratings ( id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, course_id INT, rating TINYINT, review TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP );

INSERT INTO courses (title,description,price,video_url,thumbnail) VALUES
('Python for Beginners','Learn Python from scratch.','29.99','<iframe width="560" height="315" src="https://www.youtube.com/embed/_uQrJ0TkZlc" frameborder="0" allowfullscreen></iframe>','https://via.placeholder.com/400x200?text=Python'),
('Web Development Bootcamp','Complete HTML, CSS, JS, PHP course.','39.99','<iframe width="560" height="315" src="https://www.youtube.com/embed/pQN-pnXPaVg" frameborder="0" allowfullscreen></iframe>','https://via.placeholder.com/400x200?text=WebDev'),
('Data Science Crash Course','Intro to data science and machine learning.','49.99','<iframe width="560" height="315" src="https://www.youtube.com/embed/ua-CiDNNj30" frameborder="0" allowfullscreen></iframe>','https://via.placeholder.com/400x200?text=DataScience');
