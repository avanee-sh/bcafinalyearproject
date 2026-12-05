
CREATE DATABASE construction;
USE construction;

CREATE TABLE admin(id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50),password VARCHAR(50));
INSERT INTO admin(username,password) VALUES('admin','admin');

CREATE TABLE workers(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),phone VARCHAR(15),username VARCHAR(50),password VARCHAR(50));

CREATE TABLE clients(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),username VARCHAR(50),password VARCHAR(50));

CREATE TABLE sites(id INT AUTO_INCREMENT PRIMARY KEY,site_name VARCHAR(100),location VARCHAR(100));

CREATE TABLE daily_reports(id INT AUTO_INCREMENT PRIMARY KEY,site_id INT,report_date DATE,work_done TEXT,workers_count INT);

CREATE TABLE site_images(id INT AUTO_INCREMENT PRIMARY KEY,site_id INT,image VARCHAR(255));
