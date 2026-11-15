-- Tabuľka kolekcií (entita Collection). Jedna kolekcia obsahuje viac filmov (vzťah 1:N).
-- Docker ju automaticky importuje pri prvom štarte databázy (súbory sa spúšťajú podľa abecedy).
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `collections`
(
    `id`          INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

INSERT INTO `collections` (`name`, `description`)
VALUES ('Sci-Fi večery', 'Filmy o vesmíre, budúcnosti a technológiách.'),
       ('Klasiky', 'Filmy, ktoré treba vidieť aspoň raz.');
