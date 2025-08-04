-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Creato il: Apr 15, 2024 alle 13:30
-- Versione del server: 8.0.30
-- Versione PHP: 8.0.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `my_cvmajorana`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `indirizzi`
--

CREATE TABLE `indirizzi` (
  `nomeIndirizzo` varchar(200) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `indirizzi`
--

INSERT INTO `indirizzi` (`nomeIndirizzo`) VALUES
('Economico Turistico'),
('Elettronica Elettrotecnica'),
('Informatica'),
('Istruzione Professionale'),
('Liceo Scienze Applicate'),
('Trasporti e Logistica');

-- --------------------------------------------------------

--
-- Struttura della tabella `studenti`
--

CREATE TABLE `studenti` (
  `email` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `emailPersonale` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `emailToken` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `nome` varchar(250) COLLATE utf8mb4_general_ci NOT NULL,
  `cognome` varchar(250) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `studenti`
--

INSERT INTO `studenti` (`email`, `password`, `emailPersonale`, `emailToken`, `nome`, `cognome`) VALUES
('05@majorana.org', '', '', 'C79IilFR', '', ''),
('alessandro.benigni05@majorana.org', '', '', 'Cub3ZANi', '', ''),
('luca.finazzi05@majorana.org', '', '', '6DteB4hp', '', ''),
('raul.scacchi04@majorana.org', '', '', '4w9aukDP', '', ''),
('test', 'test', '', '', 'Test', 'test');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `indirizzi`
--
ALTER TABLE `indirizzi`
  ADD PRIMARY KEY (`nomeIndirizzo`);

--
-- Indici per le tabelle `studenti`
--
ALTER TABLE `studenti`
  ADD PRIMARY KEY (`email`),
  ADD UNIQUE KEY `emailToken` (`emailToken`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
