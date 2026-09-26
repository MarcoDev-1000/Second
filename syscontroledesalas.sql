DROP DATABASE IF EXISTS syscontroledesalas;
CREATE DATABASE IF NOT EXISTS syscontroledesalas;
USE syscontroledesalas;

CREATE TABLE IF NOT EXISTS setores (
   id_setor int AUTO_INCREMENT PRIMARY KEY,
   nome_set varchar(50) NOT NULL,
   status_set tinyint(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS usuarios (
   id_usuario  int AUTO_INCREMENT PRIMARY KEY,
   nome varchar(100) NOT NULL,
   setor INT NOT NULL,
   email varchar(100) NOT NULL UNIQUE,
   tel char(11),
   data_nasc date,
   adm_permissao tinyint(1) NOT NULL,
   senha varchar(255) NOT NULL,
   status tinyint(1) DEFAULT 1,
   FOREIGN KEY (setor) REFERENCES setores(id_setor)
 );

CREATE TABLE salas (
   id_sala int AUTO_INCREMENT PRIMARY KEY,
   nome_sala varchar(50) NOT NULL,
   numero int NOT NULL,
   capacidade int NOT NULL,
   descricao varchar(255) DEFAULT 'Sem descrição',
   status_sala tinyint(1) DEFAULT 1
 );

CREATE TABLE IF NOT EXISTS recuperacao_senha (
    id_recuperacao INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    codigo_hash VARCHAR(255) NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expira_em DATETIME NOT NULL,
    utilizado BOOLEAN NOT NULL DEFAULT FALSE,

    FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE
);

CREATE TABLE agenda (
   id_agenda int AUTO_INCREMENT PRIMARY KEY,
   id_usuario int NOT NULL,
   id_sala int NOT NULL,
   id_google_event VARCHAR(255) NULL,
   titulo_agenda varchar(45) NOT NULL,
   data_ini datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
   data_fim datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
   descricao varchar(255) DEFAULT 'Sem descrição',
   status enum('Agendado','Cancelado','Em andamento','Concluido') NOT NULL DEFAULT 'Agendado',
   FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario) ON DELETE CASCADE,
   FOREIGN KEY (id_sala) REFERENCES salas (id_sala) ON DELETE CASCADE
 );

 CREATE TABLE equipamentos (
  id_equip INT AUTO_INCREMENT PRIMARY KEY,
  nome_equip VARCHAR(50) NOT NULL,
  categ VARCHAR(50) NOT NULL,
  espec VARCHAR(255) DEFAULT 'Sem especificações',
  status_equip tinyint(1) DEFAULT 1
);

CREATE TABLE google_contas (
    id_google INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    google_email VARCHAR(255),
    access_token TEXT,
    refresh_token TEXT,
    expira_em DATETIME,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE
);