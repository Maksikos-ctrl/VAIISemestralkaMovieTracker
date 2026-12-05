-- Tabuľka filmov v zozname používateľa (entita Movie).
-- Cudzí kľúč `collectionId` odkazuje na kolekciu (1:N). Pri zmazaní kolekcie film ostane a kolekcia sa nastaví na NULL.
-- Cudzí kľúč `userId` odkazuje na vlastníka filmu (1:N). Pri zmazaní používateľa sa zmažú aj jeho filmy.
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
    `userId`       INT          NOT NULL,
    CONSTRAINT `fk_movies_collection` FOREIGN KEY (`collectionId`)
        REFERENCES `collections` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_movies_user` FOREIGN KEY (`userId`)
        REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

-- Inception a Dune patria používateľovi `user` (id 2), The Godfather používateľovi `admin` (id 1)
INSERT INTO `movies` (`title`, `year`, `genres`, `status`, `rating`, `note`, `collectionId`, `userId`)
VALUES ('Inception', 2010, 'Sci-Fi, Triler', 'Videl som', 5, 'Skvelý koniec, treba pozrieť znova.', 1, 2),
       ('Dune: Part Two', 2024, 'Sci-Fi, Dobrodružný', 'Pozerám', 4, '', 1, 2),
       ('The Godfather', 1972, 'Krimi, Dráma', 'Chcem vidieť', NULL, '', 2, 1);
