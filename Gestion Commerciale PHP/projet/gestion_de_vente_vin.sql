-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 03 nov. 2023 à 16:13
-- Version du serveur : 10.4.27-MariaDB
-- Version de PHP : 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_de_vente_vin`
--

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `refcat` varchar(250) NOT NULL,
  `nom` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`refcat`, `nom`) VALUES
('12', 'Grossiste'),
('2', 'Detaillants'),
('3', 'Consomateurs');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id` varchar(250) NOT NULL,
  `cat` varchar(250) NOT NULL,
  `nomc` varchar(250) NOT NULL,
  `tel` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `adresse` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id`, `cat`, `nomc`, `tel`, `email`, `adresse`) VALUES
('C001', 'consommateur', 'RAKOTO Philbert', '0348574824', 'philbert@gmail.com', 'TANA'),
('C002', 'consommateur', 'RAZAKANDRAINY Victor', '0345874512', 'victorraza@gmail.com', 'FANDRIANA'),
('C003', 'consommateur', 'MANDIMBILAZA ARMEL', '0348214577', 'mandimbilazaarmel@gmail.com', 'Antsahabe'),
('C005', 'consommateur', 'RANAIVO Niraina', '0321242512', 'naivoniraina@gmail.com', 'TANA'),
('C006', 'consommateur', 'RAFANO', '034585685258', 'rafano@gmail.com', 'Sahamadio2'),
('C01', 'détaillant', 'Armel MANDIMBILAZA', '0348214577', 'mandimbilazaarmel@gmail.com', 'Tanambao'),
('C04', 'consommateur', 'RAZANAMINO Prisca', '0342521320', 'prisca@gmail.com', 'Andrainjanto');

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `idc` varchar(250) NOT NULL,
  `idcl` varchar(250) NOT NULL,
  `datec` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`idc`, `idcl`, `datec`) VALUES
('12', 'C002', '2023-11-02'),
('2', 'C002', '2023-11-02'),
('C004', 'C005', '2023-10-30'),
('CO01', 'C04', '2003-10-25'),
('CO02', 'C002', '2023-10-27'),
('CO03', 'C003', '2023-10-28');

-- --------------------------------------------------------

--
-- Structure de la table `commandee`
--

CREATE TABLE `commandee` (
  `idc` varchar(250) NOT NULL,
  `idcl` varchar(250) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commandee`
--

INSERT INTO `commandee` (`idc`, `idcl`, `date`) VALUES
('1', '1', '2023-10-04'),
('11', '11', '2023-10-04'),
('111', '2', '2023-10-04'),
('1111', '2', '2023-10-05'),
('111112', '2', '2023-10-05'),
('1231', '2', '2023-10-04'),
('12312', '2', '2023-10-04'),
('214', '2', '2023-10-03'),
('23', '2', '2023-10-04'),
('74', '2', '2023-10-03');

-- --------------------------------------------------------

--
-- Structure de la table `facture`
--

CREATE TABLE `facture` (
  `idf` varchar(250) NOT NULL,
  `idc` varchar(250) NOT NULL,
  `datef` date NOT NULL,
  `montant_total` decimal(65,2) NOT NULL,
  `restp` decimal(65,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `facture`
--

INSERT INTO `facture` (`idf`, `idc`, `datef`, `montant_total`, `restp`) VALUES
('F001', 'CO01', '2023-10-31', '300000.00', '100000.00'),
('F002', 'CO03', '2023-10-31', '1010000.00', '0.00');

-- --------------------------------------------------------

--
-- Structure de la table `ligne`
--

CREATE TABLE `ligne` (
  `idl` int(250) NOT NULL,
  `idc` varchar(250) NOT NULL,
  `idp` varchar(250) NOT NULL,
  `quantite` int(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ligne`
--

INSERT INTO `ligne` (`idl`, `idc`, `idp`, `quantite`) VALUES
(21, 'CO03', 'P004', 20),
(22, 'CO03', 'P002', 20),
(23, 'CO01', 'P003', 30),
(31, 'CO03', 'P004', 5),
(32, 'C004', 'P003', 10);

-- --------------------------------------------------------

--
-- Structure de la table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `nom` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `login`
--

INSERT INTO `login` (`id`, `nom`, `password`) VALUES
(1, 'armel', 'Armel'),
(2, '1', '1');

-- --------------------------------------------------------

--
-- Structure de la table `payement`
--

CREATE TABLE `payement` (
  `idpa` int(200) NOT NULL,
  `idf` varchar(200) NOT NULL,
  `montant_payer` decimal(65,2) NOT NULL,
  `rest_payer` decimal(65,2) NOT NULL,
  `mode_p` varchar(200) NOT NULL,
  `datep` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `payement`
--

INSERT INTO `payement` (`idpa`, `idf`, `montant_payer`, `rest_payer`, `mode_p`, `datep`) VALUES
(24, 'F001', '200000.00', '100000.00', 'Payer une part', '2023-10-31'),
(25, 'F002', '1010000.00', '0.00', 'Tout payer', '2023-10-31');

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `idp` varchar(250) NOT NULL,
  `type` varchar(250) NOT NULL,
  `nom` varchar(250) NOT NULL,
  `prix_gros` int(250) NOT NULL,
  `prix_detaillant` int(250) NOT NULL,
  `prix_consom` int(250) NOT NULL,
  `quantite` int(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`idp`, `type`, `nom`, `prix_gros`, `prix_detaillant`, `prix_consom`, `quantite`) VALUES
('P001', 'Vin effersvescents', 'VIN ROUGE DOUX', 15000, 18000, 20000, 390),
('P0012', 'Vins normaux', 'nom', 2000, 2, 2, 2),
('P002', 'Vins normaux', 'VIN MOUSSEUX', 28000, 30000, 35000, 20),
('P003', 'Produits derives', 'VIN ROSE L', 10000, 11000, 12000, 190),
('P004', 'Vins normaux', 'EAU DE VIE DE VIN', 18000, 20000, 22000, 200);

-- --------------------------------------------------------

--
-- Structure de la table `typep`
--

CREATE TABLE `typep` (
  `id` varchar(250) NOT NULL,
  `type` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `typep`
--

INSERT INTO `typep` (`id`, `type`) VALUES
('001', 'VIN NORMAUX'),
('002', 'VIN EFFERVESCENTS'),
('003', 'VIN DOUX ET AROMATISES'),
('004', 'PRODUITS DERIVES');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `mdp` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `email`, `mdp`) VALUES
(4, 'mandimbilazaarmel@gmail.com', 'armel1354'),
(5, 'mandimbilazaarmel@gmail.com', 'arm');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`refcat`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cat` (`cat`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`idc`),
  ADD KEY `idcl` (`idcl`);

--
-- Index pour la table `commandee`
--
ALTER TABLE `commandee`
  ADD PRIMARY KEY (`idc`);

--
-- Index pour la table `facture`
--
ALTER TABLE `facture`
  ADD PRIMARY KEY (`idf`),
  ADD KEY `idc` (`idc`);

--
-- Index pour la table `ligne`
--
ALTER TABLE `ligne`
  ADD PRIMARY KEY (`idl`),
  ADD KEY `id_commande` (`idc`),
  ADD KEY `id_produit` (`idp`);

--
-- Index pour la table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `payement`
--
ALTER TABLE `payement`
  ADD PRIMARY KEY (`idpa`),
  ADD KEY `idf` (`idf`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`idp`);

--
-- Index pour la table `typep`
--
ALTER TABLE `typep`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `ligne`
--
ALTER TABLE `ligne`
  MODIFY `idl` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT pour la table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `payement`
--
ALTER TABLE `payement`
  MODIFY `idpa` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `commande_ibfk_1` FOREIGN KEY (`idcl`) REFERENCES `client` (`id`);

--
-- Contraintes pour la table `facture`
--
ALTER TABLE `facture`
  ADD CONSTRAINT `facture_ibfk_1` FOREIGN KEY (`idc`) REFERENCES `commande` (`idc`);

--
-- Contraintes pour la table `ligne`
--
ALTER TABLE `ligne`
  ADD CONSTRAINT `ligne_ibfk_1` FOREIGN KEY (`idc`) REFERENCES `commande` (`idc`),
  ADD CONSTRAINT `ligne_ibfk_2` FOREIGN KEY (`idp`) REFERENCES `produit` (`idp`);

--
-- Contraintes pour la table `payement`
--
ALTER TABLE `payement`
  ADD CONSTRAINT `payement_ibfk_1` FOREIGN KEY (`idf`) REFERENCES `facture` (`idf`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
