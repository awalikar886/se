CREATE DATABASE studentEx;

USE studentEx;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    srn VARCHAR(20),
    division VARCHAR(10),
    phone VARCHAR(15),
    email VARCHAR(50),
    address VARCHAR(100)
);
