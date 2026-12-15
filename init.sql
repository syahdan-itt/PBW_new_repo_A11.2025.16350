CREATE USER IF NOT EXISTS 'pbw'@'%' IDENTIFIED BY '12345678';
GRANT ALL PRIVILEGES ON webdailyjournal.* TO 'pbw'@'%';
FLUSH PRIVILEGES;

CREATE DATABASE IF NOT EXISTS `webdailyjournal`;
USE `webdailyjournal`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(50) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS `article` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `judul` VARCHAR(255) NOT NULL,
    `isi` MEDIUMTEXT NOT NULL,
    `gambar` VARCHAR(255) NOT NULL DEFAULT '',
    `tanggal` DATETIME NOT NULL,
    `username` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_article_username` (`username`),
    CONSTRAINT `fk_article_username`
        FOREIGN KEY (`username`) REFERENCES `users` (`username`)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

DELIMITER //

CREATE TRIGGER `before_insert_users` BEFORE INSERT ON `users`
FOR EACH ROW
BEGIN
    SET NEW.password = SHA2(NEW.password, 256);
END//

CREATE TRIGGER `before_update_users` BEFORE UPDATE ON `users`
FOR EACH ROW
BEGIN
    IF OLD.password <> NEW.password THEN
        SET NEW.password = SHA2(NEW.password, 256);
    END IF;
END//

DELIMITER ;

INSERT INTO users (username, password, role) VALUES ('syahdan', '12345678', 'admin');