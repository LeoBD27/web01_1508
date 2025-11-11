CREATE DATABASE IF NOT EXISTS `login_db`;
USE `login_db`;
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `password` varchar(225) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`)
);

INSERT INTO `login_db`.`users` (`username`, `password`) VALUES ('Julio', 'GODSOCER7');