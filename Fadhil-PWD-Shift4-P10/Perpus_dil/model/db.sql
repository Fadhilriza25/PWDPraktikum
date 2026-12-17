CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan_tugasp9web;

CREATE TABLE IF NOT EXISTS books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    publisher VARCHAR(150) NOT NULL,
    edition VARCHAR(50) NOT NULL,
    stock INT NOT NULL DEFAULT 0
);


CREATE TABLE pengguna (
    gmail VARCHAR(100) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);
