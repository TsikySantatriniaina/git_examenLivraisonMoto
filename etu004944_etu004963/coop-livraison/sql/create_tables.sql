SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS coop_livraison CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE coop_livraison;

-- Le script est rejouable : il supprime d'abord les tables existantes (enfants avant parents).
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS versement_minimum;
DROP TABLE IF EXISTS parametre_salaire;
DROP TABLE IF EXISTS trajet;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE moto (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    modele          VARCHAR(50) NOT NULL
);

CREATE TABLE livreur (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL
);

CREATE TABLE depot (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE zone (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE trajet (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    depot_id    INT          NOT NULL,
    zone_id     INT          NOT NULL,
    distance_km DECIMAL(6,2) NOT NULL,
    CONSTRAINT uq_trajet_depot_zone UNIQUE (depot_id, zone_id),
    CONSTRAINT ck_trajet_distance   CHECK (distance_km > 0),
    CONSTRAINT fk_trajet_depot FOREIGN KEY (depot_id) REFERENCES depot(id),
    CONSTRAINT fk_trajet_zone  FOREIGN KEY (zone_id)  REFERENCES zone(id)
);

-- 2. Tournées
CREATE TABLE tournee (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    moto_id    INT           NOT NULL,
    livreur_id INT           NOT NULL,
    trajet_id  INT           NOT NULL,
    date_debut DATETIME      NOT NULL,
    date_fin   DATETIME      NOT NULL,
    recette    DECIMAL(12,2) NOT NULL,   -- frais de livraison encaissés
    carburant  DECIMAL(12,2) NOT NULL,   -- montant du carburant dépensé
    CONSTRAINT ck_tournee_dates     CHECK (date_fin > date_debut),
    CONSTRAINT ck_tournee_recette   CHECK (recette   >= 0),
    CONSTRAINT ck_tournee_carburant CHECK (carburant >= 0),
    CONSTRAINT fk_tournee_moto    FOREIGN KEY (moto_id)    REFERENCES moto(id),
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (livreur_id) REFERENCES livreur(id),
    CONSTRAINT fk_tournee_trajet  FOREIGN KEY (trajet_id)  REFERENCES trajet(id)
);

-- 3. Pannes : période d'indisponibilité d'une moto
CREATE TABLE panne (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    moto_id    INT  NOT NULL,
    date_debut DATE NOT NULL,
    date_fin   DATE NULL,
    CONSTRAINT ck_panne_dates CHECK (date_fin IS NULL OR date_fin >= date_debut),
    CONSTRAINT fk_panne_moto FOREIGN KEY (moto_id) REFERENCES moto(id)
);

-- 4. Paramètres du salaire (historisés)
-- Versement minimum propre à chaque moto
CREATE TABLE versement_minimum (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    moto_id    INT           NOT NULL,
    montant    DECIMAL(12,2) NOT NULL,
    date_effet DATE          NOT NULL,
    CONSTRAINT ck_vm_montant CHECK (montant >= 0),
    CONSTRAINT fk_vm_moto FOREIGN KEY (moto_id) REFERENCES moto(id)
);

-- Pourcentages du salaire : taux_haut (25 %) si versement >= minimum, taux_bas (8 %) sinon
CREATE TABLE parametre_salaire (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    taux_haut  DECIMAL(5,2) NOT NULL,
    taux_bas   DECIMAL(5,2) NOT NULL,
    date_effet DATE         NOT NULL,
    CONSTRAINT ck_ps_taux_haut CHECK (taux_haut BETWEEN 0 AND 100),
    CONSTRAINT ck_ps_taux_bas  CHECK (taux_bas  BETWEEN 0 AND 100)
);