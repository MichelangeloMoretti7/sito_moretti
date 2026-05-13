-- ============================================================
-- BACHECA SCOLASTICA - Schema del Database
-- Incolla tutto in phpMyAdmin > SQL > Esegui
-- ============================================================

CREATE DATABASE IF NOT EXISTS bacheca_scolastica
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bacheca_scolastica;

CREATE TABLE ruoli (
    id   INT         NOT NULL AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL UNIQUE,
    PRIMARY KEY (id)
);

INSERT INTO ruoli (nome) VALUES ('admin'), ('utente');

CREATE TABLE utenti (
    id            INT          NOT NULL AUTO_INCREMENT,
    nome          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    ruolo_id      INT          NOT NULL DEFAULT 2,
    creato_il     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (ruolo_id) REFERENCES ruoli(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- Admin di default: admin@scuola.it  /  Admin123!
INSERT INTO utenti (nome, email, password_hash, ruolo_id) VALUES (
    'Amministratore',
    'admin@scuola.it',
    '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQkLmKpE0vtnXBG4e9bLaEYT5RWoeS',
    1
);

CREATE TABLE avvisi (
    id            INT          NOT NULL AUTO_INCREMENT,
    titolo        VARCHAR(200) NOT NULL,
    contenuto     TEXT         NOT NULL,
    autore_id     INT          NOT NULL,
    creato_il     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    aggiornato_il DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
                               ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (autore_id) REFERENCES utenti(id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

INSERT INTO avvisi (titolo, contenuto, autore_id) VALUES
('Benvenuti nella bacheca!', 'Questo è il primo avviso. Qui trovate tutte le comunicazioni importanti.', 1),
('Riunione di classe', 'Mercoledì alle 15:00 si terrà la riunione di classe in aula magna.', 1);
