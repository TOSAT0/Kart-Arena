SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS partecipanti;
DROP TABLE IF EXISTS prenotazioni;
DROP TABLE IF EXISTS settori;
DROP TABLE IF EXISTS circuiti;
DROP TABLE IF EXISTS `user`;
DROP TABLE IF EXISTS admin;
DROP TABLE IF EXISTS utenti;

CREATE TABLE utenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20) NOT NULL UNIQUE CHECK (CHAR_LENGTH(username) BETWEEN 3 AND 20),
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    creato_il DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE admin (
    utente_a INT PRIMARY KEY,
    CONSTRAINT fk_admin_utente FOREIGN KEY (utente_a) REFERENCES utenti(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user` (
    utente_u INT PRIMARY KEY,
    CONSTRAINT fk_user_utente FOREIGN KEY (utente_u) REFERENCES utenti(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE circuiti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(80) NOT NULL UNIQUE,
    nome VARCHAR(80) NOT NULL UNIQUE,
    ambientazione VARCHAR(120) NOT NULL,
    descrizione TEXT NOT NULL,
    difficolta ENUM('Base', 'Intermedia', 'Avanzata', 'Master') NOT NULL,
    lunghezza_m SMALLINT NOT NULL CHECK (lunghezza_m BETWEEN 300 AND 5000),
    curve SMALLINT NULL CHECK (curve BETWEEN 4 AND 40),
    immagine VARCHAR(255) NOT NULL,
    alt_immagine VARCHAR(100) NOT NULL,
    mappa VARCHAR(255) NOT NULL,
    attivo BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE settori (
    circuito_id INT NOT NULL,
    ordine SMALLINT NOT NULL CHECK (ordine BETWEEN 1 AND 3),
    modalita ENUM('Classica', 'Antigravità', 'Classica subacquea', 'Antigravità subacquea') NOT NULL,
    percentuale SMALLINT NOT NULL CHECK (percentuale BETWEEN 1 AND 100),
    PRIMARY KEY (circuito_id, ordine),
    CONSTRAINT fk_settori_circuito FOREIGN KEY (circuito_id) REFERENCES circuiti(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE prenotazioni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codice CHAR(8) NOT NULL UNIQUE,
    utente_id INT NOT NULL,
    circuito_id INT NOT NULL,
    data_sessione DATE NOT NULL,
    turno TIME NOT NULL CHECK (turno BETWEEN TIME '18:00:00' AND TIME '22:30:00'),
    num_piloti SMALLINT NOT NULL CHECK (num_piloti BETWEEN 1 AND 12),
    note VARCHAR(500) NULL,
    stato ENUM('attiva', 'annullata', 'non_presentata') NOT NULL DEFAULT 'attiva',
    creata_il DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prenotazioni_utente FOREIGN KEY (utente_id) REFERENCES utenti(id) ON DELETE CASCADE,
    CONSTRAINT fk_prenotazioni_circuito FOREIGN KEY (circuito_id) REFERENCES circuiti(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE partecipanti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenotazione_id INT NOT NULL,
    numero_posto SMALLINT NOT NULL CHECK (numero_posto BETWEEN 1 AND 12),
    nome_in_pista VARCHAR(30) NOT NULL,
    utente_id INT NULL,
    posizione SMALLINT NULL CHECK (posizione IS NULL OR posizione BETWEEN 1 AND 12),
    giro_veloce_ms INT NULL,
    UNIQUE (prenotazione_id, numero_posto),
    CONSTRAINT fk_partecipanti_prenotazione FOREIGN KEY (prenotazione_id) REFERENCES prenotazioni(id) ON DELETE CASCADE,
    CONSTRAINT fk_partecipanti_utente FOREIGN KEY (utente_id) REFERENCES utenti(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_prenotazioni_slot ON prenotazioni (circuito_id, data_sessione, turno);

SET FOREIGN_KEY_CHECKS = 1;