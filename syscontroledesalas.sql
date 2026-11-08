CREATE DATABASE IF NOT EXISTS `syscontroledesalas`;
USE `syscontroledesalas`;

CREATE TABLE IF NOT EXISTS `setores` (
   `id_setor` int AUTO_INCREMENT PRIMARY KEY,
   `nome_set` varchar(50) NOT NULL,
   `status_set` tinyint(1) DEFAULT '1'
 ) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `usuarios` (
   `id_usuario` int AUTO_INCREMENT PRIMARY KEY,
   `nome` varchar(100) NOT NULL,
   `id_setor` int NOT NULL,
   `email` varchar(100) UNIQUE NOT NULL,
   `tel` char(11) DEFAULT NULL,
   `data_nasc` date DEFAULT NULL,
   `adm_permissao` tinyint(1) NOT NULL,
   `senha` varchar(255) NOT NULL,
   `trocar_senha` TINYINT(1) NOT NULL DEFAULT 0;
   `foto_perfil` VARCHAR(255) DEFAULT NULL;
   `status` tinyint(1) DEFAULT '1',
   CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY(`id_setor`) REFERENCES `setores` (`id_setor`) ON DELETE CASCADE
 ) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `salas` (
   `id_sala` int AUTO_INCREMENT PRIMARY KEY,
   `nome_sala` varchar(50) NOT NULL,
   `numero` int NOT NULL,
   `andar` int NOT NULL,
   `capacidade` int NOT NULL,
   `descricao` varchar(255) DEFAULT 'Sem descrição',
   `status_sala` enum('Ativo','Inativo','Manutenção','Ocupado') NOT NULL DEFAULT 'Ativo',
 ) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci

CREATE TABLE IF NOT EXISTS `recuperacao_senha` (
   `id_recuperacao` int AUTO_INCREMENT PRIMARY KEY,
   `id_usuario` int NOT NULL,
   `codigo_hash` varchar(255) NOT NULL,
   `criado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
   `expira_em` datetime NOT NULL,
   `utilizado` tinyint(1) NOT NULL DEFAULT '0',
   CONSTRAINT `recuperacao_senha_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE
 ) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `agenda` (
   `id_agenda` int AUTO_INCREMENT PRIMARY KEY,
   `id_usuario` int NOT NULL,
   `id_sala` int NOT NULL,
   `id_google_event` varchar(255) DEFAULT NULL,
   `titulo_agenda` varchar(45) NOT NULL,
   `data_ini` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
   `data_fim` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
   `descricao` varchar(255) DEFAULT 'Sem descrição',
   `status` enum('Agendado','Cancelado','Em andamento','Concluido') NOT NULL DEFAULT 'Agendado',
   `aviso_cancelamento_enviado` TINYINT(1) NOT NULL DEFAULT 0;
   CONSTRAINT `agenda_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
   CONSTRAINT `agenda_ibfk_2` FOREIGN KEY (`id_sala`) REFERENCES `salas` (`id_sala`) ON DELETE CASCADE
 ) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `equipamentos` (
   `id_equip` int AUTO_INCREMENT PRIMARY KEY,
   `nome_equip` varchar(50) NOT NULL,
   `categ` varchar(50) NOT NULL,
   `espec` varchar(255) DEFAULT 'Sem especificações',
   `status_equip` tinyint(1) DEFAULT '1'
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `google_contas` (
   `id_google` int AUTO_INCREMENT PRIMARY KEY,
   `id_usuario` int NOT NULL,
   `google_email` varchar(255) DEFAULT NULL,
   `access_token` text,
   `refresh_token` text,
   `expira_em` datetime DEFAULT NULL,
   `criado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
   `atualizado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
   CONSTRAINT `google_contas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE
 ) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS horario_funcionamento (
    id_horario INT AUTO_INCREMENT PRIMARY KEY,
    dia_semana TINYINT NOT NULL UNIQUE,
    aberto TINYINT(1) NOT NULL DEFAULT 0,
    hora_abertura TIME DEFAULT NULL,
    hora_fechamento TIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4_0900_ai_ci;
INSERT IGNORE INTO horario_funcionamento
    (dia_semana, aberto, hora_abertura, hora_fechamento)
VALUES
    (1, 0, NULL, NULL),
    (2, 0, NULL, NULL),
    (3, 0, NULL, NULL),
    (4, 0, NULL, NULL),
    (5, 0, NULL, NULL),
    (6, 0, NULL, NULL),
    (7, 0, NULL, NULL);

CREATE TABLE IF NOT EXISTS `sala_imagens` (
   `id` int AUTO_INCREMENT PRIMARY KEY,
   `id_sala` int NOT NULL,
   `caminho` varchar(255) NOT NULL,
   `ordem` int NOT NULL DEFAULT '0',
   CONSTRAINT `sala_imagens_ibfk_1` FOREIGN KEY (`id_sala`) REFERENCES `salas` (`id_sala`) ON DELETE CASCADE
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4_0900_ai_ci;

CREATE TABLE `sala_equipamentos` (
   `id_sala` int NOT NULL,
   `id_equip` int NOT NULL,
   `quantidade` int unsigned NOT NULL DEFAULT '1',
   PRIMARY KEY (`id_sala`,`id_equip`),
   KEY `fk_se_equip` (`id_equip`),
   CONSTRAINT `fk_se_equip` FOREIGN KEY (`id_equip`) REFERENCES `equipamentos` (`id_equip`) ON DELETE CASCADE ON UPDATE CASCADE,
   CONSTRAINT `fk_se_sala` FOREIGN KEY (`id_sala`) REFERENCES `salas` (`id_sala`) ON DELETE CASCADE ON UPDATE CASCADE
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci


