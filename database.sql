-- Pizzaria App — banco de dados (MySQL / MariaDB)
-- Importe no phpMyAdmin ou pelo HeidiSQL para criar o banco e as tabelas.

CREATE DATABASE IF NOT EXISTS pizzaria
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pizzaria;

-- Usuários cadastrados pelo aplicativo
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sabores do cardápio
CREATE TABLE IF NOT EXISTS sabores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao VARCHAR(255) DEFAULT NULL,
    preco DECIMAL(10,2) NOT NULL,
    disponivel TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Pedidos feitos pelos usuários
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    endereco VARCHAR(255) NOT NULL,
    forma_pagamento ENUM('pix', 'cartao', 'dinheiro') NOT NULL DEFAULT 'pix',
    status ENUM('recebido', 'preparando', 'saiu_para_entrega', 'entregue', 'cancelado')
        NOT NULL DEFAULT 'recebido',
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedidos_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Itens de cada pedido (quais sabores e quantidades)
CREATE TABLE IF NOT EXISTS itens_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    sabor_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    preco_unitario DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_itens_pedido
        FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_itens_sabor
        FOREIGN KEY (sabor_id) REFERENCES sabores(id)
) ENGINE=InnoDB;

-- Sabores de exemplo para testar o cardápio
INSERT INTO sabores (nome, descricao, preco) VALUES
    ('Mussarela', 'Molho de tomate, mussarela e orégano', 39.90),
    ('Calabresa', 'Calabresa fatiada, cebola e mussarela', 44.90),
    ('Portuguesa', 'Presunto, ovo, cebola, ervilha e mussarela', 47.90),
    ('Frango com Catupiry', 'Frango desfiado com catupiry', 49.90),
    ('Marguerita', 'Tomate, manjericão e mussarela', 42.90),
    ('Chocolate', 'Chocolate ao leite com granulado', 39.90);
