-- Active: 1768382692278@@127.0.0.1@3306@friends_chat
CREATE DATABASE friends_chat;
USE friends_chat;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    photo_profile VARCHAR(200) NULL,
    description TEXT,
    numero_telephone VARCHAR(200),
    genre ENUM('masculin','feminin') NOT NULL,
    password VARCHAR(200) NOT NULL,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    adresse VARCHAR(50) NULL
);
DROP TABLE users;
SELECT * FROM users;
CREATE table publications(
id INT PRIMARY KEY AUTO_INCREMENT,
titre VARCHAR(50) not NULL,
contenu TEXT not NULL,
image VARCHAR(200),
time DATETIME DEFAULT CURRENT_TIMESTAMP,
userid int,
Foreign Key (userid) REFERENCES users (id) ON DELETE CASCADE
);
DROP TABLE publications;
SELECT * FROM publication;
CREATE TABLE message(
    id_sms INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    receiver_id INT,
    contents TEXT,
    time VARCHAR(50),
    sms_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY(receiver_id) REFERENCES users(id)
);
CREATE TABLE notification(
    notif_id INT AUTO_INCREMENT PRIMARY KEY, 
    user_id INT,
    -- receiver_id INT,
    notif_title VARCHAR(200) NOT NULL,
    notif_content TEXT,
    notif_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
    -- FOREIGN KEY (receiver_id) REFERENCES message(receiver_id)
);
DROP TABLE message;
DROP TABLE notification;
SELECT * FROM message;
INSERT INTO publication(user_id,title,contents,photo) VALUES(1,'Mon publication','bonjour le monde','voxy.jpg');
SELECT * FROM publication;
SELECT * FROM notification;
