CREATE DATABASE IF NOT EXISTS `albergue_camas`;
USE `albergue_camas`;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) NOT NULL,
    senha VARCHAR(100) NOT NULL,
    tipo VARCHAR(20) NOT NULL
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    documento VARCHAR(50) NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);

CREATE TABLE quartos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    capacidade INT NOT NULL,
    banheiro BOOLEAN NOT NULL
);

CREATE TABLE camas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_quarto INT NOT NULL,
    FOREIGN KEY (id_quarto) REFERENCES quartos(id)
);

CREATE TABLE caracteristicas_cama (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cama INT NOT NULL,
    tipo_cama VARCHAR(50) NOT NULL,
    localizacao VARCHAR(50) NOT NULL,
    sol VARCHAR(50) NOT NULL,
    observacoes VARCHAR(255),
    FOREIGN KEY (id_cama) REFERENCES camas(id)
);

CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_cama INT NOT NULL,
    data_inicio DATETIME NOT NULL,
    data_fim DATETIME NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id),
    FOREIGN KEY (id_cama) REFERENCES camas(id)
);

CREATE TABLE pagamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    ids_reservas VARCHAR(100) NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(50) NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id)
);

INSERT INTO usuarios (login, senha, tipo) VALUES ('Aluno/Professor/ADM', 'boravencer3011', 'admin');