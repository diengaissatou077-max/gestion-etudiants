CREATE DATABASE IF NOT EXISTS gestion_etudiants
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_etudiants;

CREATE TABLE filieres (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(10) NOT NULL UNIQUE,
  nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE niveaux (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(10) NOT NULL UNIQUE,
  libelle VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE etudiants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  matricule VARCHAR(20) NOT NULL UNIQUE,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(80) NOT NULL,
  date_naissance DATE NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  filiere_id INT NOT NULL,
  niveau_id INT NOT NULL,
  FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (niveau_id) REFERENCES niveaux(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO filieres (code, nom) VALUES
  ('INFO', 'Informatique'),
  ('GEST', 'Gestion');

INSERT INTO niveaux (code, libelle) VALUES
  ('L1', 'Licence 1'),
  ('L2', 'Licence 2'),
  ('L3', 'Licence 3');

INSERT INTO etudiants (matricule, nom, prenom, date_naissance, email, filiere_id, niveau_id) VALUES
  ('ET001', 'Diop', 'Awa', '2005-03-14', 'awa.diop@example.com', 1, 1),
  ('ET002', 'Ndiaye', 'Moussa', '2004-07-22', 'moussa.ndiaye@example.com', 2, 2);
