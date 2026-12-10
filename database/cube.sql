-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : db
-- Généré le : jeu. 26 mars 2026 à 13:44
-- Version du serveur : 8.1.0
-- Version de PHP : 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `MY_DATABASE`
--

-- --------------------------------------------------------

--
-- Structure de la table `billet`
--

CREATE TABLE `billet` (
  `id` int NOT NULL,
  `idRepresentation` int NOT NULL,
  `idUtilisateur` int NOT NULL,
  `creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `validation` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `representation`
--

CREATE TABLE `representation` (
  `id` int NOT NULL,
  `date` datetime NOT NULL,
  `duree` time NOT NULL,
  `idSpectacle` int NOT NULL,
  `commentaire` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `representation`
--

INSERT INTO `representation` (`id`, `date`, `duree`, `idSpectacle`, `commentaire`) VALUES
(1, '2026-04-04 20:00:00', '01:30:00', 1, NULL),
(2, '2026-04-05 16:00:00', '01:30:00', 1, NULL),
(3, '2026-04-10 20:00:00', '01:30:00', 2, NULL),
(4, '2026-04-24 20:00:00', '01:30:00', 2, NULL),
(5, '2026-04-22 20:00:00', '02:00:00', 3, NULL),
(6, '2026-05-09 19:00:00', '01:45:00', 4, NULL),
(7, '2026-08-21 20:00:00', '02:00:00', 5, NULL),
(8, '2026-10-09 20:00:00', '01:30:00', 6, NULL),
(9, '2026-10-10 16:30:00', '01:30:00', 6, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `spectacle`
--

CREATE TABLE `spectacle` (
  `id` int NOT NULL,
  `titrePrincipal` varchar(255) NOT NULL,
  `titreSecondaire` varchar(255) DEFAULT NULL,
  `description` text,
  `img_url` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `spectacle`
--

INSERT INTO `spectacle` (`id`, `titrePrincipal`, `titreSecondaire`, `description`, `img_url`) VALUES
(1, 'BOODER', 'Ah l\'école !', 'Après l’énorme succès de « Booder is back », booder a repris son cahier et son crayon quatre couleurs pour nous écrire un spectacle drôle et touchant sur l’école. De l’école de son enfance à celle de son fils aujourd’hui, il nous brosse avec humour le portrait du système scolaire. Un système scolaire en péril qui pourtant est la base du bien être de nos enfants. Tout y passe. Ses copains, le harcèlement scolaire, la récrée, ses profs. Connu pour les cours particuliers hilarants donnés à son fils,  Il revient avec, dans son cartable, un spectacle pour toute la famille.', 'img/test/booder.jpg'),
(2, 'STEF SANSEVERINO', '', 'À l’heure où j’écris ce petit descriptif de mon nouveau projet sur scène, il n’a pas encore de titre. L’album dont la fin de l’enregistrement date d’hier, n’est lui non plus ni mixé, ni titré,\nc’est pas sérieux… Par contre, ça joue sérieux ! Les influences viennent un peu de l’Afrique, du blues des années 70 mais aussi du funk de la Nouvelle-Orléans. Au niveau des textes, j’avoue avoir totalement oublié de me censurer...', 'img/test/sanseverino.jpg'),
(3, 'J\'AVAIS MA PETITE ROBE A FLEURS', '', 'Une société de production de télévision demande à Blanche Baillard de témoigner. Elle a trois jours pour raconter son histoire, seule chez elle, face à une caméra. Si elle est « convaincante » et « pertinente », elle pourra participer au direct et, devant des millions de téléspectateurs, raconter le pire événement de sa vie.\nBlanche Baillard croit que raconter va l\'aider à oublier...', 'img/test/javaismapetiterobeafleurs.jpg'),
(4, 'PINK : THE TRIBUTE BY SO WHAT', '', 'Plongez au coeur de l\'énergie électrisante et rebelle de P!nk avec \"P!nk: The Tribute by So What\". Ce spectacle époustouflant rend hommage à l\'icône pop-rock à travers une performance captivante, reprenant ses plus grands succès avec une passion et une précision extraordinaires.\nSous les feux de la rampe, So What incarne non seulement la puissance vocale distinctive de P!nk, mais aussi son esprit intrépide et son attitude provocante. De \"Get the Party Started\" à \"Just Like a Pill\", en passant par \"So What\" et bien plus encore, chaque chanson est interprétée avec une énergie explosive, transportant le public dans cet univers unique', 'img/test/pink.jpg'),
(5, 'JEFF PANACLOC', 'The Jeff Panacloc Company', 'Préparez-vous à franchir les portes du bureau secret de Jeff Panacloc et à plonger dans un univers où l\'humour flirte avec l\'absurde. Dans « The Jeff Panacloc Company », chaque personnage détraqué vous promet une soirée délirante et inoubliable. Rejoignez cette troupe fantastique et vivez une expérience immersive unique qui vous laissera transformé et léger.', 'img/test/panacloc.jpg'),
(6, 'IBRAHIM MAALOUF', 'KALTHOUM – LA TOURNÉE ANNIVERSAIRE', 'Ibrahim Maalouf présente KALTHOUM, une tournée hommage célébrant les 10 ans de l\'album du même nom.\nAprès une tournée mondiale triomphale en 2016, KALTHOUM revient pour une série exclusive de 30 concerts en France et en Europe.\nL\'album certifié disque d\'or est une ambitieuse réécriture de l’un des chefs-d’oeuvre les plus emblématiques de la diva égyptienne : \"Alf Leila Wa Leila\" (Les Mille et Une Nuits). Entouré\nd’un quintet de jazz virtuose, Ibrahim réinterprète cette oeuvre mythique en y insufflant une profondeur et une modernité imprégnées de sa propre sensibilité artistique.\nAvec KALTHOUM, Ibrahim honorait non seulement une icône musicale, mais également une figure féministe et politique majeure dont l’héritage continue de résonner aujourd’hui.', 'img/test/maalouf.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `mdp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `email`, `mdp`, `admin`) VALUES
(1, 'admin@admin.net', '9cf95dacd226dcf43da376cdb6cbba7035218921', 1),
(2, 'test@test.net', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 0);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `billet`
--
ALTER TABLE `billet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idRepresentation` (`idRepresentation`),
  ADD KEY `idUtilisateur` (`idUtilisateur`);

--
-- Index pour la table `representation`
--
ALTER TABLE `representation`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `spectacle`
--
ALTER TABLE `spectacle`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `billet`
--
ALTER TABLE `billet`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `representation`
--
ALTER TABLE `representation`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `spectacle`
--
ALTER TABLE `spectacle`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
