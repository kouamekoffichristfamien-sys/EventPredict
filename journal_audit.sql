-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 02 déc. 2026 à 11:41
-- Version du serveur : 9.1.0
-- Version de PHP : 8.4.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `eventpredict`
--

-- --------------------------------------------------------

--
-- Structure de la table `journal_audit`
--

DROP TABLE IF EXISTS `journal_audit`;
CREATE TABLE IF NOT EXISTS `journal_audit` (
  `id_audit` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_utilisateur` bigint UNSIGNED DEFAULT NULL,
  `role_utilisateur` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_element` bigint UNSIGNED DEFAULT NULL,
  `anciennes_valeurs` json DEFAULT NULL,
  `nouvelles_valeurs` json DEFAULT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `date_action` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_audit`),
  KEY `idx_audit_utilisateur` (`id_utilisateur`),
  KEY `idx_audit_action` (`action`),
  KEY `idx_audit_module` (`module`),
  KEY `idx_audit_date` (`date_action`),
  KEY `idx_audit_element` (`module`,`id_element`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `journal_audit`
--

INSERT INTO `journal_audit` (`id_audit`, `id_utilisateur`, `role_utilisateur`, `action`, `module`, `id_element`, `anciennes_valeurs`, `nouvelles_valeurs`, `description`, `adresse_ip`, `user_agent`, `date_action`) VALUES
(1, 1, 'administrateur', 'creation', 'utilisateurs', 5, NULL, '{\"nom\": \"kouamé\", \"role\": \"client\", \"email\": \"kouamekoffichristfamien@gmail.com\", \"prenom\": \"koffi christ\", \"telephone\": \"0718248892\", \"statut_compte\": \"actif\"}', 'Création d’un compte utilisateur.', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-30 23:29:38'),
(2, 1, 'administrateur', 'modification', 'evenement', 5, '{\"lieu\": \"UIYA\", \"image\": \"evenements/00SHnlzrsnYhoNXssicvqOGGZkYaNTrjT7eeT0Va.jpg\", \"titre\": \"Journée découverte\", \"ville\": \"Yamoussoukro\", \"statut\": \"publie\", \"capacite\": 1000, \"date_fin\": \"2026-12-01T15:00:00.000000Z\", \"date_debut\": \"2026-12-01T13:07:00.000000Z\", \"description\": null, \"jours_promo\": null, \"id_evenement\": 5, \"type_evenement\": \"conférence\", \"id_organisateur\": 2, \"prix_moyen_fcfa\": null, \"artiste_populaire\": false}', '{\"lieu\": \"UIYA\", \"image\": \"evenements/00SHnlzrsnYhoNXssicvqOGGZkYaNTrjT7eeT0Va.jpg\", \"titre\": \"Journée découverte\", \"ville\": \"Yamoussoukro\", \"statut\": \"publie\", \"capacite\": 1000, \"date_fin\": \"2026-12-01T23:59:00.000000Z\", \"date_debut\": \"2026-12-01T13:07:00.000000Z\", \"description\": null, \"jours_promo\": null, \"id_evenement\": 5, \"type_evenement\": \"conférence\", \"id_organisateur\": 2, \"prix_moyen_fcfa\": null, \"artiste_populaire\": false}', 'Modification de l\'événement : Journée découverte', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 19:48:10'),
(3, 1, 'administrateur', 'creation', 'categorie_billet', 10, NULL, '{\"prix\": \"1000.00\", \"description\": null, \"id_categorie\": 10, \"id_evenement\": 5, \"date_creation\": \"2026-12-01T21:59:38.000000Z\", \"nom_categorie\": \"Standard\", \"quantite_totale\": 50, \"quantite_vendue\": 0, \"quantite_reservee\": 0}', 'Création de la catégorie de billets : Standard', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 21:59:38'),
(4, 1, 'administrateur', 'creation', 'categorie_billet', 11, NULL, '{\"prix\": \"5000.00\", \"description\": null, \"id_categorie\": 11, \"id_evenement\": 5, \"date_creation\": \"2026-12-01T22:00:08.000000Z\", \"nom_categorie\": \"VIP\", \"quantite_totale\": 20, \"quantite_vendue\": 0, \"quantite_reservee\": 0}', 'Création de la catégorie de billets : VIP', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 22:00:08'),
(5, 1, 'administrateur', 'creation', 'evenement', 6, NULL, '{\"lieu\": \"rien\", \"image\": null, \"titre\": \"kdo\", \"ville\": \"Daloa\", \"statut\": \"brouillon\", \"capacite\": 20, \"date_fin\": \"2026-12-01T23:21:00.000000Z\", \"date_debut\": \"2026-12-01T22:14:00.000000Z\", \"description\": null, \"jours_promo\": null, \"id_evenement\": 6, \"type_evenement\": \"festival\", \"id_organisateur\": 2, \"prix_moyen_fcfa\": null, \"artiste_populaire\": true}', 'Création de l\'événement : kdo', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 22:15:09'),
(6, 1, 'administrateur', 'creation', 'categorie_billet', 12, NULL, '{\"prix\": \"1000.00\", \"description\": null, \"id_categorie\": 12, \"id_evenement\": 6, \"date_creation\": \"2026-12-01T22:16:54.000000Z\", \"nom_categorie\": \"Standard\", \"quantite_totale\": 20, \"quantite_vendue\": 0, \"quantite_reservee\": 0}', 'Création de la catégorie de billets : Standard', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 22:16:54'),
(7, 1, 'administrateur', 'modification', 'evenement', 6, '{\"lieu\": \"rien\", \"image\": null, \"titre\": \"kdo\", \"ville\": \"Daloa\", \"statut\": \"brouillon\", \"capacite\": 20, \"date_fin\": \"2026-12-01T23:21:00.000000Z\", \"date_debut\": \"2026-12-01T22:14:00.000000Z\", \"description\": null, \"jours_promo\": null, \"id_evenement\": 6, \"type_evenement\": \"festival\", \"id_organisateur\": 2, \"prix_moyen_fcfa\": null, \"artiste_populaire\": true}', '{\"lieu\": \"rien\", \"image\": null, \"titre\": \"kdo\", \"ville\": \"Daloa\", \"statut\": \"publie\", \"capacite\": 20, \"date_fin\": \"2026-12-01T23:21:00.000000Z\", \"date_debut\": \"2026-12-01T22:14:00.000000Z\", \"description\": null, \"jours_promo\": null, \"id_evenement\": 6, \"type_evenement\": \"festival\", \"id_organisateur\": 2, \"prix_moyen_fcfa\": null, \"artiste_populaire\": true}', 'Modification de l\'événement : kdo', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 22:17:41'),
(8, 1, 'administrateur', 'creation', 'utilisateurs', 7, NULL, '{\"nom\": \"go\", \"email\": \"go@gmil.com\", \"roles\": [\"organisateur\"], \"prenom\": \"aya\", \"telephone\": \"0125527856\", \"statut_compte\": \"actif\", \"id_utilisateur\": 7}', 'Création d’un compte utilisateur avec le rôle \"organisateur\".', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 23:06:15');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `journal_audit`
--
ALTER TABLE `journal_audit`
  ADD CONSTRAINT `journal_audit_id_utilisateur_foreign` FOREIGN KEY (`id_utilisateur`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
