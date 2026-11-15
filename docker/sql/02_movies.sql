-- Tabuľka filmov v zozname používateľa (entita Movie).
-- Cudzí kľúč `collectionId` odkazuje na kolekciu (1:N). Pri zmazaní kolekcie film ostane a kolekcia sa nastaví na NULL.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `movies`
(
    `id`           INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `title`        VARCHAR(150) NOT NULL,
    `year`         SMALLINT     NOT NULL,
    `genres`       VARCHAR(100) NOT NULL DEFAULT '',
    `status`       VARCHAR(20)  NOT NULL DEFAULT 'Chcem vidieť',
    `rating`       TINYINT      NULL,
    `note`         VARCHAR(255) NOT NULL DEFAULT '',
    `collectionId` INT          NULL,
    CONSTRAINT `fk_movies_collection` FOREIGN KEY (`collectionId`)
        REFERENCES `collections` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

INSERT INTO `movies` (`title`, `year`, `genres`, `status`, `rating`, `note`, `collectionId`)
VALUES ('Inception', 2010, 'Sci-Fi, Triler', 'Videl som', 5, 'Skvelý koniec, treba pozrieť znova.', 1),
       ('Dune: Part Two', 2024, 'Sci-Fi, Dobrodružný', 'Pozerám', 4, '', 1),
       ('The Godfather', 1972, 'Krimi, Dráma', 'Chcem vidieť', NULL, '', 2);
