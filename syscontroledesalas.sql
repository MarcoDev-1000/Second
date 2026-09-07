CREATE DATABASE IF NOT EXISTS syscontroledesalas;
USE syscontroledesalas;

CREATE TABLE IF NOT EXISTS setores (
   id_setor int AUTO_INCREMENT PRIMARY KEY,
   nome_set varchar(50) NOT NULL,
   status_set tinyint(1) NOT NULL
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
   status tinyint(1) NOT NULL,
   FOREIGN KEY (setor) REFERENCES setores(id_setor)
 );

CREATE TABLE IF NOT EXISTS salas (
   id_sala int AUTO_INCREMENT PRIMARY KEY,
   nome_sala varchar(50) NOT NULL,
   numero int NOT NULL,
   capacidade int NOT NULL,
   descricao varchar(255) DEFAULT NULL,
   status_sala tinyint(1) NOT NULL
 )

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

CREATE TABLE IF NOT EXISTS agenda (
    id_agenda INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_sala INT NOT NULL,
    descricao varchar(255),
    data_ini datetime not null DEFAULT CURRENT_TIMESTAMP,
    data_fim datetime not null DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE,
	FOREIGN KEY (id_sala)
        REFERENCES salas(id_sala)
        ON DELETE CASCADE
);
