-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 01, 2026 at 10:06 AM
-- Server version: 5.7.40
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `movies-ocean`
--

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

DROP TABLE IF EXISTS `movies`;
CREATE TABLE IF NOT EXISTS `movies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `page` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `image`, `genre`, `year`, `page`) VALUES
(1, 'Psycho-Pass Providence', 'Set in January 2118, Psycho-Pass: Providence follows Chief Inspector Akane Tsunemori as she investigates the murder of Professor Stronskaya aboard a foreign vessel. Reunited with former fugitive Shinya Kogami, Akane must track down the \"Stronskaya Papers\"—a dangerous research document targeted by the paramilitary group Peacebreakers that threatens to dismantle Japan\'s government and the Sibyl System.', 'psychopass.webp', 'animation', 2023, 'psycho-pass.php'),
(2, 'Demon Slayer', 'Part 1 of the film trilogy follows Tanjiro Kamado and the Demon Slayer Corps as they are plunged into the Infinity Castle by Muzan Kibutsuji. Following the Hashira Training, the ultimate war between the Demon Slayers and the demons officially begins inside the enemy\'s stronghold.', 'kimetsu.webp', 'animation', 2025, 'KNY.php'),
(3, 'Cowboy Bebop The Movie', 'Set on Mars days before Halloween 2071, Cowboy Bebop: The Movie follows Spike Spiegel and the crew of the Bebop as they hunt down a terrorist who unleashed a lethal virus on Highway One. Driven by a massive bounty and the threat of a larger biochemical attack, the crew faces their deadliest adversary yet in a high-stakes race to save the planet.', 'cowboybebop.webp', 'animation', 2001, 'cowboybebop.php'),
(4, 'Chainsaw Man The Movie', 'Based on the hugely popular anime series, Chainsaw Man continues in an all-new epic, action-fueled adventure. Amid a brutal war between devils and hunters, another battle starts in Denji\'s heart when he meets a mysterious girl named Reze. Facing secret enemies and fighting for his humanity, Denji revs up for his deadliest battle yet.', 'chainsawman.webp', 'animation', 2025, 'chainsawman.php'),
(5, 'Jujutsu Kaisen 0', 'Yuta Okkotsu is a nervous high school student who is suffering from a serious problem—his childhood friend Rika has turned into a curse and won\'t leave him alone. Since Rika is no ordinary curse, his plight is noticed by Satoru Gojo, a teacher at Jujutsu High, a school where fledgling exorcists learn how to combat curses. Gojo convinces Yuta to enroll, but can he learn enough in time to confront the curse that haunts him?', 'jujutsu kaisen.webp', 'animation', 2021, 'jujutsukaisen.php'),
(6, 'Batman vs Superman', 'Batman and Superman collide for the first time on the big screen, as Gotham\'s vigilante grows wary of Metropolis\'s godlike hero. As their rivalry escalates into open conflict, a far greater threat emerges — one that could put all of mankind at risk.', 'BATMAN VS SUPERMAN DAWN OF JUSTICE.webp', 'action', 2016, 'batman.php'),
(7, 'John Wick Chapter 4', 'John Wick (Keanu Reeves) uncovers a path to defeating The High Table. But before he can earn his freedom, Wick must face off against a new enemy with powerful alliances across the globe and forces that turn old friends into foes.', 'johnwick.webp', 'action', 2023, 'johnwick.php'),
(8, 'Conan The Barbarian', 'In a colossal action-adventure film, the legendary Cimmerian warrior Conan embarks on a quest that turns from a personal vendetta into an epic battle against monsters, rivals, and a supernatural evil threatening all of Hyboria.', 'conanthebarbarian.webp', 'action', 2011, 'conan.php'),
(9, 'Sherlock Holmes', 'Directed by Guy Ritchie, Sherlock Holmes stars Robert Downey Jr. as the master detective and Jude Law as Dr. Watson. Using sharp observation, brilliant deduction, and bare-knuckle fighting, Holmes and Watson tackle a deadly new threat to London that tests their skills like never before.', 'sherlockholmes.webp', 'action', 2009, 'sherlock.php'),
(10, 'Ninja Assassin', 'From the producers of The Matrix trilogy and the director of V for Vendetta, Ninja Assassin follows Raizo (Rain), a deadly killer who turns on the secret Ozunu Clan to avenge his friend\'s execution. Meanwhile in Berlin, Europol agent Mika Coretti (Naomie Harris) uncovers a trail connecting political assassinations to the same shadow network, joining forces with Raizo as he prepares his revenge.', 'ninjaassassin.webp', 'action', 2009, 'ninja.php'),
(11, 'Spider-Man Brand New Day', 'Four years after erasing everyone\'s memories of his existence in No Way Home, a isolated Peter Parker has dedicated himself entirely to being a full-time Spider-Man. However, as the intense pressures of non-stop crime-fighting trigger a dangerous physical evolution, Peter must confront a rising, formidable new threat tied to a strange pattern of crimes across New York City.', 'SPIDER-MAN BRAND NEW DAY.webp', 'new', 2026, 'spiderman.php'),
(12, 'Michael', 'Michael is a biographical film from Lionsgate, Universal Pictures, and GK Films that explores the life and legacy of Michael Jackson. It follows his journey from his childhood debut in the Jackson Five to his rise as a global solo superstar, giving audiences an intimate look at both his iconic performances and his life off-stage.', 'michaeljackson.webp', 'new', 2026, 'michael.php'),
(13, 'Mortal Kombat II', 'New Line Cinema presents the highly anticipated new installment in the classic video game franchise, MORTAL KOMBAT II. This time, the fan-favorite champions—now backed by Johnny Cage himself—face off in a final, lawless tournament to overthrow the reign of Shao Kahn, a tyrant who threatens the very existence of Earthrealm and his followers.', 'mortalkombat.webp', 'new', 2026, 'mortalkombat.php'),
(14, 'Star Wars The Mandalorian And Grogu', 'Set after the fall of the Empire, Star Wars: The Mandalorian and Grogu follows legendary bounty hunter Din Djarin and his apprentice Grogu as they assist the New Republic in securing the galaxy against scattered Imperial warlords. Directed by Jon Favreau, the film stars Pedro Pascal and Sigourney Weaver, with voice performances by Martin Scorsese and Jeremy Allen White.', 'starwars.webp', 'new', 2026, 'starwars.php'),
(15, 'The Furious', 'After the daughter of Wang Wei (Xie Miao) is kidnapped by a criminal network and he receives no help from the corrupt police, Wei sets out on a rampage to find her himself. His only ally is Navin (Joe Taslim) - a relentless journalist whose wife has mysteriously disappeared. Fueled by a furious vengeance, the unlikely duo ruthlessly fights against the kidnappers in this explosive martial arts showdown.', 'thefourious.webp', 'new', 2026, 'thefurious.php');

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

DROP TABLE IF EXISTS `signup`;
CREATE TABLE IF NOT EXISTS `signup` (
  `username` varchar(60) NOT NULL,
  `email` varchar(60) NOT NULL,
  `password` varchar(60) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `signup`
--

-- (test accounts removed before publishing)
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
