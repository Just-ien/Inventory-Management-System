CREATE DATABASE productims;
USE productims;

SHOW TABLES;

SELECT * FROM users;
SELECT * FROM products;
SELECT * FROM notifications;


DELETE FROM products WHERE supplier = "tempot";
DELETE FROM users WHERE Username = "tempot";

SET SQL_SAFE_UPDATES = 0;

CREATE TABLE users(
UID INTEGER PRIMARY KEY AUTO_INCREMENT,
Username VARCHAR(100),
Email_Address VARCHAR(100),
Password VARCHAR(100),
Account_Type VARCHAR(10),
Date_Issued DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products(
product_id INTEGER PRIMARY KEY AUTO_INCREMENT,
product_name VARCHAR(100),
supplier VARCHAR(100),
price INTEGER,
quantity INTEGER,
date_issued VARCHAR(100)
);

DESCRIBE users;
SELECT * FROM products;


SET SQL_SAFE_UPDATES = 1;
SELECT * FROM products;

UPDATE users SET UID = 1 WHERE UID = 69;


CREATE TABLE notifications(
	msg_id INTEGER PRIMARY KEY AUTO_INCREMENT,
    Receiver VARCHAR(100),
    Message VARCHAR(100),
    Sender VARCHAR(100),
    Date_Issued DATETIME DEFAULT CURRENT_TIMESTAMP
);

SELECT * FROM notifications;