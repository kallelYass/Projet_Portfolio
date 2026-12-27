CREATE DATABASE IF NOT EXISTS portfolio CHARACTER SET utf8mb4;
USE portfolio;

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    sujet VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    date_envoi DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS projets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    technologies VARCHAR(200) NOT NULL,
    type ENUM('classe', 'individuel') NOT NULL,
    date_realisation DATE NOT NULL,
    lien_github VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS parcours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etablissement VARCHAR(150) NOT NULL,
    formation VARCHAR(150) NOT NULL,
    annee_debut YEAR NOT NULL,
    annee_fin YEAR,
    description TEXT
);

CREATE TABLE IF NOT EXISTS stages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entreprise VARCHAR(150) NOT NULL,
    sujet VARCHAR(200) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    description TEXT
);

CREATE TABLE IF NOT EXISTS certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    organisme VARCHAR(150) NOT NULL,
    date_obtention DATE NOT NULL,
    lien VARCHAR(255)
);

-- Données du portfolio
-- INSERT IGNORE + id fixe : importer le fichier deux fois ne crée pas de doublons
INSERT IGNORE INTO parcours (id, etablissement, formation, annee_debut, annee_fin, description) VALUES
(1, 'SESAME', 'Cycle préparatoire en Ingénierie Informatique (PREPA2)', 2026, 2027, 'Deuxième année. Module Développement Web : HTML, CSS, PHP et MySQL.');

INSERT IGNORE INTO projets (id, titre, description, technologies, type, date_realisation, lien_github) VALUES
(1, 'Fiche étudiant', 'Page PHP qui affiche la fiche d''un étudiant et calcule son résultat et sa mention selon sa moyenne.', 'HTML, CSS, PHP', 'classe', '2026-10-17', 'https://github.com/kallelYass/TP_FORMULAIRE'),
(2, 'Gestion de notes', 'Fonctions PHP sur un tableau de notes : moyenne, étudiants admis, tri et ajout de bonus.', 'PHP, CSS', 'classe', '2026-11-01', 'https://github.com/kallelYass/TP_Notes'),
(3, 'Étudiants avec MySQL', 'Premières requêtes PDO sur une table d''étudiants : liste, ajout, modification et suppression.', 'PHP, PDO, MySQL', 'classe', '2026-11-09', 'https://github.com/kallelYass/TP_SQL'),
(4, 'AutoLoc, location de véhicules', 'Catalogue de véhicules avec catégorie et disponibilité. Calcule le prix d''une location, avec 15 % de remise au-delà de 7 jours.', 'HTML, CSS, PHP', 'classe', '2026-11-15', 'https://github.com/kallelYass/TP_AutoLoc'),
(5, 'Liste de patients', 'Affiche des patients par service et par niveau d''urgence, estime leur facture et liste les urgences absolues.', 'HTML, CSS, PHP', 'classe', '2026-11-16', 'https://github.com/kallelYass/TP_DS'),
(6, 'Portfolio en ligne', 'Ce site : quatre pages reliées à une base MySQL, un formulaire de contact et une page d''administration des projets.', 'HTML, CSS, PHP, PDO, MySQL', 'individuel', '2026-12-24', 'https://github.com/kallelYass/Projet_Portfolio');

-- Exemples à adapter si vous avez un stage ou une certification (retirer les --)
-- INSERT INTO stages (entreprise, sujet, date_debut, date_fin, description) VALUES ('Entreprise', 'Sujet', '2026-07-01', '2026-07-31', 'Missions');
-- INSERT INTO certifications (titre, organisme, date_obtention, lien) VALUES ('Titre', 'Organisme', '2026-05-10', 'https://...');
