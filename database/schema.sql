-- Schema reconstruído do projeto ATAPROJECT (ATA CONTROL)
-- Compatível com MySQL 5.7+ / 8.0+ / MariaDB 10.3+

CREATE DATABASE IF NOT EXISTS `ata`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ata`;

CREATE TABLE IF NOT EXISTS `arbitro` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `age` INT NOT NULL,
  `graduation` INT NOT NULL,
  `galao` INT NOT NULL DEFAULT 0,
  `rodada` INT NOT NULL DEFAULT 1,
  `school` VARCHAR(150) NOT NULL,
  `state` VARCHAR(100) NOT NULL,
  `contry` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `competidor` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `genre` VARCHAR(20) NOT NULL,
  `age` INT NOT NULL,
  `graduation` INT NOT NULL,
  `galao` INT NOT NULL DEFAULT 0,
  `school` VARCHAR(150) NOT NULL,
  `instructor` VARCHAR(150) NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `state` VARCHAR(100) NOT NULL,
  `contry` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `ringue` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `genre` VARCHAR(20) NOT NULL,
  `age` INT NOT NULL,
  `graduation` INT NOT NULL,
  `judge_a` INT NOT NULL DEFAULT 0,
  `judge_b` INT NOT NULL DEFAULT 0,
  `judge_c` INT NOT NULL DEFAULT 0,
  `ring_number` INT NOT NULL,
  `start_time` VARCHAR(20) NOT NULL DEFAULT '00:00',
  `finish_time` VARCHAR(20) NOT NULL DEFAULT '00:00',
  PRIMARY KEY (`id`),
  INDEX `idx_ringue_number` (`ring_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `ringue_competidor` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ringue` INT UNSIGNED NOT NULL,
  `competidor` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_rc_ringue` (`ringue`),
  INDEX `idx_rc_competidor` (`competidor`),
  CONSTRAINT `fk_rc_ringue` FOREIGN KEY (`ringue`) REFERENCES `ringue` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rc_competidor` FOREIGN KEY (`competidor`) REFERENCES `competidor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `planilha` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_ringue` INT UNSIGNED NOT NULL,
  `categoria` TINYINT NOT NULL COMMENT '0=Formula, 1=Armas, 2=Sparring, 3=Combat',
  PRIMARY KEY (`id`),
  INDEX `idx_planilha_ringue_cat` (`id_ringue`, `categoria`),
  CONSTRAINT `fk_planilha_ringue` FOREIGN KEY (`id_ringue`) REFERENCES `ringue` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `planilha_tipo_formula` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_planilha` INT UNSIGNED NOT NULL,
  `id_competidor` INT UNSIGNED NOT NULL,
  `nota_judge_a` INT NOT NULL DEFAULT 0,
  `nota_judge_b` INT NOT NULL DEFAULT 0,
  `nota_judge_c` INT NOT NULL DEFAULT 0,
  `soma_notas` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX `idx_ptf_planilha` (`id_planilha`),
  INDEX `idx_ptf_competidor` (`id_competidor`),
  CONSTRAINT `fk_ptf_planilha` FOREIGN KEY (`id_planilha`) REFERENCES `planilha` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ptf_competidor` FOREIGN KEY (`id_competidor`) REFERENCES `competidor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `planilha_tipo_sparring` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_planilha` INT UNSIGNED NOT NULL,
  `tipo_chave` INT NOT NULL,
  `id_competidor_vermelho` INT NOT NULL,
  `competidor_vermelho_pontos` INT NOT NULL DEFAULT 0,
  `competidor_vermelho_advertencias` INT NOT NULL DEFAULT 0,
  `id_competidor_branco` INT NOT NULL COMMENT '-1 representa PASS (W.O./bye)',
  `competidor_branco_pontos` INT NOT NULL DEFAULT 0,
  `competidor_branco_advertencias` INT NOT NULL DEFAULT 0,
  `completo` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX `idx_pts_planilha` (`id_planilha`),
  CONSTRAINT `fk_pts_planilha` FOREIGN KEY (`id_planilha`) REFERENCES `planilha` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tempo_lutas` (
  `numero_ringue` INT NOT NULL,
  `mim` INT NOT NULL DEFAULT 2,
  `sec` INT NOT NULL DEFAULT 0,
  `running` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '0=rodando, 1=pausado',
  `categoria` INT NULL DEFAULT NULL,
  `chave` INT NULL DEFAULT NULL,
  `remaining_seconds` INT NOT NULL DEFAULT 120,
  `started_at` BIGINT NULL DEFAULT NULL,
  PRIMARY KEY (`numero_ringue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
