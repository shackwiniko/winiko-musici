CREATE DATABASE music_db;

USE music_db;

CREATE TABLE songs(

id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(200),
artist VARCHAR(200),
file VARCHAR(200),
thumbnail VARCHAR(200)

);