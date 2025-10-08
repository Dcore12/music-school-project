-- ======================================================
--  BASE DE DADOS COMPLETA: escola_musica
--  Dump final limpo e pronto a importar
-- ======================================================

SET FOREIGN_KEY_CHECKS=0;

DROP DATABASE IF EXISTS `escola_musica`;
CREATE DATABASE `escola_musica`
  DEFAULT CHARACTER SET utf8
  COLLATE utf8_general_ci;
USE `escola_musica`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
START TRANSACTION;

-- =======================
--  Tabelas
-- =======================

DROP TABLE IF EXISTS `aulas_marcadas`;
CREATE TABLE `aulas_marcadas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `apelido` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `professor` varchar(100) NOT NULL,
  `data_aula` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `duracao_min` int(11) NOT NULL DEFAULT '120',
  `data` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `mensagem` text,
  `status` enum('confirmada','cancelada','pendente') NOT NULL DEFAULT 'confirmada',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_prof_data` (`professor`,`data_aula`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `aulas_marcadas`
(`id`,`nome`,`apelido`,`telefone`,`email`,`professor`,`data_aula`,`hora_inicio`,
 `duracao_min`,`data`,`mensagem`,`status`,`created_at`,`criado_em`)
VALUES
(2,'Mara','Harper','912345678','mara@msn.com','prof4','2025-08-20','11:00:00',120,'2025-08-16 14:27:58','Nada','confirmada','2025-08-16 14:27:58','2025-08-16 14:27:58'),
(3,'Mel','Santos','918765432','mel@msn.com','prof5','2025-08-21','13:00:00',120,'2025-08-19 08:59:00','Nada','confirmada','2025-08-19 08:59:00','2025-08-19 08:59:00'),
(4,'Diana','Matos','912222222','diana@gmail.com','prof3','2025-10-11','10:00:00',120,'2025-09-05 14:58:27','Nada a assinalar','confirmada','2025-09-05 14:58:27','2025-09-05 14:58:27'),
(5,'Diana','Matos','912222222','diana@gmail.com','prof1','2025-09-20','10:00:00',120,'2025-09-05 14:59:13','Nada a assinalar','confirmada','2025-09-05 14:59:13','2025-09-05 14:59:13'),
(6,'Diana','Matos','912222222','diana@gmail.com','prof1','2025-09-27','10:00:00',120,'2025-09-05 14:59:48',NULL,'confirmada','2025-09-05 14:59:48','2025-09-05 14:59:48');

DROP TABLE IF EXISTS `utilizadores`;
CREATE TABLE `utilizadores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `utilizadores`
(`id`,`nome`,`email`,`username`,`password`,`foto_perfil`,`role`)
VALUES
(1,'Duarte Santos','duarte.n.santos@gmail.com','Duarte','$2y$10$wZVEBKoQZvfmxdxJhXyy3.YX8MT7cswuaaHsVhMzW0jUwZvZ.S7.G','uploads/foto_1.jpeg','user'),
(2,'Administrador','admin@admin.com','admin','$2y$10$335XjQlSkquRWI4VhXRdAO0x5KqDeBnr.0E5jflbyG26SX8xRCXg6',NULL,'admin'),
(3,'Diana Matos','diana@gmail.com','Diana','$2y$10$16cCoBP3JJMGwuxhs1vWTen0r4alAM1rIOdZ/Bkl33vtyyVpXpCWO',NULL,'user');

DROP TABLE IF EXISTS `workshops`;
CREATE TABLE `workshops` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `local` varchar(100) NOT NULL,
  `data` date NOT NULL,
  `horario` varchar(50) NOT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `workshops`
(`id`,`titulo`,`local`,`data`,`horario`,`preco`)
VALUES
(1,'Improvisação Vocal Criativa','Auditório Di_Sopro','2025-09-20','10:00 – 13:00','23.00'),
(2,'Composição Moderna para Voz','Auditório Di_Sopro','2025-09-30','14:00 – 18:00','27.00'),
(3,'Produção Vocal em Estúdio','Auditório Di_Sopro','2025-10-10','9:30 – 12:30','10.00'),
(4,'Afinação e Performance ao Vivo','Auditório Di_Sopro','2025-10-28','15:00 – 17:00','17.00'),
(5,'Workshop de Técnica Vocal Gutural','Auditório Di_Sopro','2025-11-09','11:00 – 14:00','24.00'),
(7,'Festival de Vozes de Lisboa','Altice Arena','2025-12-23','14:00 - 19:00','13.00');

DROP TABLE IF EXISTS `bilhetes`;
CREATE TABLE `bilhetes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `quantidade` int(11) NOT NULL DEFAULT '1',
  `total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('pago','pendente','cancelado') NOT NULL DEFAULT 'pendente',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_bilhetes_user` (`user_id`),
  CONSTRAINT `fk_bilhetes_user` FOREIGN KEY (`user_id`)
    REFERENCES `utilizadores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `bilhetes`
(`id`,`user_id`,`quantidade`,`total`,`status`,`created_at`)
VALUES
(1,2,1,'48.00','pago','2025-08-24 09:24:08'),
(2,3,1,'13.00','pago','2025-09-05 15:01:15');

DROP TABLE IF EXISTS `bilhete_itens`;
CREATE TABLE `bilhete_itens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bilhete_id` int(11) NOT NULL,
  `workshop_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT '1',
  `preco_unit` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  KEY `fk_bilhete_itens_bilhete` (`bilhete_id`),
  KEY `fk_bilhete_itens_workshop` (`workshop_id`),
  CONSTRAINT `fk_bilhete_itens_bilhete`
    FOREIGN KEY (`bilhete_id`) REFERENCES `bilhetes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bilhete_itens_workshop`
    FOREIGN KEY (`workshop_id`) REFERENCES `workshops` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `bilhete_itens`
(`id`,`bilhete_id`,`workshop_id`,`qty`,`preco_unit`)
VALUES
(1,1,5,2,'24.00'),
(2,2,7,1,'13.00');

-- =======================
--  Views
-- =======================

/* 1. Bilhetes detalhados */
DROP VIEW IF EXISTS `view_bilhetes_detalhados`;
CREATE VIEW `view_bilhetes_detalhados` AS
SELECT 
    b.id AS id,
    u.nome AS nome,
    u.email AS email,
    w.titulo AS workshop,
    b.created_at AS data_compra
FROM bilhetes b
JOIN utilizadores u   ON b.user_id = u.id
JOIN bilhete_itens bi ON b.id     = bi.bilhete_id
JOIN workshops w      ON bi.workshop_id = w.id
ORDER BY b.created_at DESC;

/* 2. Bilhetes por cliente */
DROP VIEW IF EXISTS `view_bilhetes_por_cliente`;
CREATE VIEW `view_bilhetes_por_cliente` AS
SELECT 
    u.email AS email,
    COUNT(b.id) AS total_bilhetes,
    GROUP_CONCAT(DISTINCT w.titulo ORDER BY w.titulo SEPARATOR ', ') AS workshops
FROM utilizadores u
JOIN bilhetes b      ON u.id      = b.user_id
JOIN bilhete_itens bi ON b.id     = bi.bilhete_id
JOIN workshops w     ON bi.workshop_id = w.id
GROUP BY u.email
ORDER BY total_bilhetes DESC;

/* 3. Bilhetes por workshop */
DROP VIEW IF EXISTS `view_bilhetes_por_workshop`;
CREATE VIEW `view_bilhetes_por_workshop` AS
SELECT 
    w.titulo AS titulo,
    COUNT(bi.id) AS total_bilhetes
FROM workshops w
LEFT JOIN bilhete_itens bi ON w.id = bi.workshop_id
GROUP BY w.id, w.titulo
ORDER BY w.data ASC;

/* 4. Totais */
DROP VIEW IF EXISTS `view_totais`;
CREATE VIEW `view_totais` AS
SELECT 
    (SELECT COUNT(*) FROM workshops) AS total_workshops,
    (SELECT COUNT(*) FROM utilizadores) AS total_utilizadores;

/* 5. Vendas por cliente */
DROP VIEW IF EXISTS `view_vendas_por_cliente`;
CREATE VIEW `view_vendas_por_cliente` AS
SELECT 
    u.email AS email,
    COUNT(b.id) AS total_bilhetes,
    GROUP_CONCAT(DISTINCT w.titulo ORDER BY w.titulo SEPARATOR ', ') AS workshops
FROM utilizadores u
JOIN bilhetes b      ON u.id      = b.user_id
JOIN bilhete_itens bi ON b.id     = bi.bilhete_id
JOIN workshops w     ON bi.workshop_id = w.id
GROUP BY u.email;

/* 6. Vendas por workshop */
DROP VIEW IF EXISTS `view_vendas_por_workshop`;
CREATE VIEW `view_vendas_por_workshop` AS
SELECT 
    w.id AS workshop_id,
    w.titulo AS titulo,
    COUNT(bi.id) AS total_bilhetes
FROM workshops w
LEFT JOIN bilhete_itens bi ON w.id = bi.workshop_id
GROUP BY w.id, w.titulo;

COMMIT;
SET FOREIGN_KEY_CHECKS=1;
