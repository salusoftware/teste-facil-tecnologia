CREATE DATABASE teste_facil_tecnologia
  CHARACTER SET utf8
  COLLATE utf8_general_ci;

USE teste_facil_tecnologia;


CREATE TABLE Tb_banco (codigo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,nome   VARCHAR(100) NOT NULL);
CREATE TABLE Tb_convenio
(
    codigo   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    convenio VARCHAR(100) NOT NULL,
    verba    DECIMAL(15,2) NOT NULL,
    banco    INT UNSIGNED NOT NULL,
    CONSTRAINT fk_convenio_banco FOREIGN KEY (banco)
    REFERENCES Tb_banco (codigo)
    ON DELETE CASCADE
    N UPDATE CASCADE
);
CREATE TABLE Tb_convenio_servico
(
    codigo   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    convenio INT UNSIGNED NOT NULL,
    servico  VARCHAR(100) NOT NULL,
    CONSTRAINT fk_convenio_servico_convenio
    FOREIGN KEY (convenio) REFERENCES Tb_convenio (codigo)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);
CREATE TABLE Tb_contrato (
    codigo  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prazo            INT UNSIGNED NOT NULL,
    valor            DECIMAL(15,2) NOT NULL,
    data_inclusao    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    convenio_servico INT UNSIGNED NOT NULL,
    CONSTRAINT fk_contrato_convenio_servico
    FOREIGN KEY (convenio_servico) REFERENCES Tb_convenio_servico (codigo)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

INSERT INTO Tb_banco (nome)
VALUES
    ('Banco do Brasil'),
    ('Caixa Econômica Federal'),
    ('Bradesco'),
    ('Itaú Unibanco');
INSERT INTO Tb_convenio (convenio, verba, banco)
VALUES
    ('Convênio Educação',     50000.00, 1),  -- Banco do Brasil
    ('Convênio Saúde',        75000.00, 1),  -- Banco do Brasil
    ('Convênio Alimentação',  30000.00, 2),  -- Caixa
    ('Convênio Transporte',   20000.00, 3),  -- Bradesco
    ('Convênio Cultura',      15000.00, 4);  -- Itaú
INSERT INTO Tb_convenio_servico (convenio, servico)
VALUES
    (1, 'Bolsa Escolar'),
    (1, 'Programa de Bolsas'),
    (2, 'Plano Médico Empresarial'),
    (2, 'Saúde Familiar'),
    (3, 'Vale Alimentação'),
    (3, 'Cartão Refeição'),
    (4, 'Vale Transporte Urbano'),
    (4, 'Transporte Intermunicipal'),
    (5, 'Vale Cultura'),
    (5, 'Cinema e Teatro');
INSERT INTO Tb_contrato (prazo, valor, data_inclusao, convenio_servico)
VALUES
    (365, 10000.00, '2024-01-15 10:00:00', 1),  -- Bolsa Escolar
    (180,  7500.00, '2024-03-10 09:30:00', 2),  -- Programa de Bolsas
    (365, 15000.00, '2024-05-20 14:00:00', 3),  -- Plano Médico
    (730, 20000.00, '2024-07-01 16:45:00', 4),  -- Saúde Familiar
    (180,  5000.00, '2024-08-12 11:15:00', 5),  -- Vale Alimentação
    (365,  7000.00, '2024-09-05 13:00:00', 6),  -- Cartão Refeição
    (90,   2500.00, '2024-09-25 08:40:00', 7),  -- Transporte Urbano
    (180,  3500.00, '2024-10-10 12:20:00', 8),  -- Transporte Intermunicipal
    (120,  1000.00, '2024-11-01 15:10:00', 9),  -- Vale Cultura
    (365,  4500.00, '2024-11-15 09:00:00', 10); -- Cinema e Teatro