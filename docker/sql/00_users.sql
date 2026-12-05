-- Tabuľka používateľov (entita User). Súbor sa spúšťa ako prvý (00_), lebo ostatné tabuľky na ňu odkazujú.
-- Heslá sú uložené iba ako bcrypt hash (password_hash). Testovacie účty sú popísané v README.md.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `users`
(
    `id`           INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `username`     VARCHAR(30)  NOT NULL UNIQUE,
    `name`         VARCHAR(60)  NOT NULL,
    `passwordHash` VARCHAR(255) NOT NULL,
    `role`         VARCHAR(10)  NOT NULL DEFAULT 'user'
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

-- Testovacie účty: admin / Admin123!  (rola admin), user / User123!  (rola user)
INSERT INTO `users` (`username`, `name`, `passwordHash`, `role`)
VALUES ('admin', 'Administrátor', '$2y$10$lqCOiN6MtmdxhN6cF30noeOF.MQoxrDKHXkDFpCbSIJ5YiEXCrUKy', 'admin'),
       ('user', 'Testovací používateľ', '$2y$10$HsNP1yDQVrjqxVjqOFqLSucZrPpxcxn/NMYVMv5cKeiA38afdWSM2', 'user');
