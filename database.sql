-- ================================================
-- Gestion des Notes — Database Setup
-- ================================================

CREATE DATABASE IF NOT EXISTS gestion_notes
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_notes;

-- ------------------------------------------------
-- Tables
-- ------------------------------------------------

DROP TABLE IF EXISTS resultat;
DROP TABLE IF EXISTS eleve;
DROP TABLE IF EXISTS matiere;

CREATE TABLE eleve (
    Code      INT AUTO_INCREMENT PRIMARY KEY,
    Nom       VARCHAR(100) NOT NULL,
    Prenom    VARCHAR(100) NOT NULL,
    Date_nais DATE         NOT NULL,
    Sexe      ENUM('M','F') NOT NULL,
    Annee     VARCHAR(20)  NOT NULL,
    Filiere   VARCHAR(100) NOT NULL,
    Moyenne   DECIMAL(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE matiere (
    CodeM       INT AUTO_INCREMENT PRIMARY KEY,
    NomM        VARCHAR(100)  NOT NULL,
    Coefficient DECIMAL(4,2)  NOT NULL DEFAULT 1.00,
    AnneeM      VARCHAR(20)   NOT NULL,
    Filiere     VARCHAR(100)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE resultat (
    Code  INT           NOT NULL,
    CodeM INT           NOT NULL,
    Note  DECIMAL(5,2)  NOT NULL,
    PRIMARY KEY (Code, CodeM),
    CONSTRAINT fk_eleve   FOREIGN KEY (Code)  REFERENCES eleve(Code)   ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_matiere FOREIGN KEY (CodeM) REFERENCES matiere(CodeM) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------
-- Preloaded Subjects — Sciences Expérimentales
-- ------------------------------------------------

INSERT INTO matiere (NomM, Coefficient, AnneeM, Filiere) VALUES
('Sciences Naturelles',   5.00, '2024-2025', 'Sciences Expérimentales'),
('Histoire-Géographie',   3.00, '2024-2025', 'Sciences Expérimentales'),
('Langue Arabe',          3.00, '2024-2025', 'Sciences Expérimentales'),
('Langue Anglaise',       2.00, '2024-2025', 'Sciences Expérimentales'),
('Mathématiques',         5.00, '2024-2025', 'Sciences Expérimentales'),
('EPS',                   1.00, '2024-2025', 'Sciences Expérimentales'),
('Philosophie',           2.00, '2024-2025', 'Sciences Expérimentales'),
('Religion Islam',        2.00, '2024-2025', 'Sciences Expérimentales'),
('Physique-Chimie',       5.00, '2024-2025', 'Sciences Expérimentales'),

-- Mathématiques
('Histoire-Géographie',   2.00, '2024-2025', 'Mathématiques'),
('Langue Arabe',          3.00, '2024-2025', 'Mathématiques'),
('Langue Anglaise',       2.00, '2024-2025', 'Mathématiques'),
('Mathématiques',         6.00, '2024-2025', 'Mathématiques'),
('EPS',                   1.00, '2024-2025', 'Mathématiques'),
('Philosophie',           2.00, '2024-2025', 'Mathématiques'),
('Religion Islam',        2.00, '2024-2025', 'Mathématiques'),
('Physique-Chimie',       5.00, '2024-2025', 'Mathématiques'),
('Sciences Naturelles',   2.00, '2024-2025', 'Mathématiques'),

-- Lettres et Philosophie
('Histoire-Géographie',   4.00, '2024-2025', 'Lettres et Philosophie'),
('Langue Arabe',          5.00, '2024-2025', 'Lettres et Philosophie'),
('Langue Anglaise',       3.00, '2024-2025', 'Lettres et Philosophie'),
('Mathématiques',         2.00, '2024-2025', 'Lettres et Philosophie'),
('EPS',                   1.00, '2024-2025', 'Lettres et Philosophie'),
('Philosophie',           5.00, '2024-2025', 'Lettres et Philosophie'),
('Religion Islam',        2.00, '2024-2025', 'Lettres et Philosophie'),

-- Gestion et Économie
('Histoire-Géographie',   3.00, '2024-2025', 'Gestion et Économie'),
('Langue Arabe',          3.00, '2024-2025', 'Gestion et Économie'),
('Langue Anglaise',       3.00, '2024-2025', 'Gestion et Économie'),
('Mathématiques',         4.00, '2024-2025', 'Gestion et Économie'),
('EPS',                   1.00, '2024-2025', 'Gestion et Économie'),
('Philosophie',           3.00, '2024-2025', 'Gestion et Économie'),
('Religion Islam',        2.00, '2024-2025', 'Gestion et Économie'),
('Sciences Économiques',  5.00, '2024-2025', 'Gestion et Économie');

-- ------------------------------------------------
-- Sample Students
-- ------------------------------------------------

INSERT INTO eleve (Nom, Prenom, Date_nais, Sexe, Annee, Filiere) VALUES
('Benali',    'Ahmed',    '2007-03-15', 'M', '2024-2025', 'Sciences Expérimentales'),
('Hadj',      'Fatima',   '2007-07-22', 'F', '2024-2025', 'Sciences Expérimentales'),
('Meziane',   'Karim',    '2006-11-08', 'M', '2024-2025', 'Mathématiques'),
('Amrani',    'Sara',     '2007-01-30', 'F', '2024-2025', 'Lettres et Philosophie'),
('Boukhelif', 'Mohamed',  '2006-05-12', 'M', '2024-2025', 'Gestion et Économie'),
('Khelifi',   'Nour',     '2007-09-04', 'F', '2024-2025', 'Mathématiques'),
('Rahmani',   'Yasmine',  '2007-02-18', 'F', '2024-2025', 'Sciences Expérimentales');
