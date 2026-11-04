-- Tabuľka filmov v zozname používateľa (entita Movie).
-- Docker ju automaticky importuje pri prvom štarte databázy.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `movies`
(
    `id`     INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `title`  VARCHAR(150) NOT NULL,
    `year`   SMALLINT     NOT NULL,
    `genres` VARCHAR(100) NOT NULL DEFAULT '',
    `status` VARCHAR(20)  NOT NULL DEFAULT 'Chcem vidieť',
    `rating` TINYINT      NULL,
    `note`   VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

INSERT INTO `movies` (`title`, `year`, `genres`, `status`, `rating`, `note`)
VALUES ('Inception', 2010, 'Sci-Fi, Triler', 'Videl som', 5, 'Skvelý koniec, treba pozrieť znova.'),
       ('Dune: Part Two', 2024, 'Sci-Fi, Dobrodružný', 'Pozerám', 4, ''),
       ('The Godfather', 1972, 'Krimi, Dráma', 'Chcem vidieť', NULL, '');
