-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Creato il: Apr 26, 2024 alle 18:07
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
-- Struttura della tabella `aziende`
--

CREATE TABLE `aziende` (
  `nomeAzienda` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `aziende`
--

INSERT INTO `aziende` (`nomeAzienda`) VALUES
('d');

-- --------------------------------------------------------

--
-- Struttura della tabella `certificazioniTecniche`
--

CREATE TABLE `certificazioniTecniche` (
  `nomeCertificazione` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `competenze`
--

CREATE TABLE `competenze` (
  `nomeCompetenza` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `competenze`
--

INSERT INTO `competenze` (`nomeCompetenza`) VALUES
('Competenza 1'),
('Competenza 2'),
('Competenza 3');

-- --------------------------------------------------------

--
-- Struttura della tabella `esperienzeLavorative`
--

CREATE TABLE `esperienzeLavorative` (
  `idEsperienza` int NOT NULL,
  `dataInizio` date NOT NULL,
  `dataFine` date NOT NULL,
  `pcto` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `esperienzeLavorative`
--

INSERT INTO `esperienzeLavorative` (`idEsperienza`, `dataInizio`, `dataFine`, `pcto`) VALUES
(1, '2024-04-01', '2024-04-02', 0),
(2, '2024-04-16', '2024-04-17', 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `indirizzi`
--

CREATE TABLE `indirizzi` (
  `nomeIndirizzo` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
-- Struttura della tabella `lingue`
--

CREATE TABLE `lingue` (
  `nomeLingua` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `lingue`
--

INSERT INTO `lingue` (`nomeLingua`) VALUES
('Arabo'),
('Francese'),
('Hindi'),
('Inglese'),
('Italiano'),
('Russo'),
('Spagnolo'),
('Tedesco');

-- --------------------------------------------------------

--
-- Struttura della tabella `parla`
--

CREATE TABLE `parla` (
  `idParla` int NOT NULL,
  `email` varchar(250) NOT NULL,
  `nomeLigua` varchar(250) NOT NULL,
  `livello` varchar(250) NOT NULL,
  `cerificazioni` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `studenti`
--

CREATE TABLE `studenti` (
  `email` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `emailPersonale` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `emailToken` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nome` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `cognome` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `telefono` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `dataNascita` date DEFAULT NULL,
  `regione` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `provincia` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `votoMaturita` int DEFAULT NULL,
  `facoltaUniversita` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `statusUniversita` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `annoUscita` year NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `studenti`
--

INSERT INTO `studenti` (`email`, `password`, `emailPersonale`, `emailToken`, `nome`, `cognome`, `telefono`, `dataNascita`, `regione`, `provincia`, `votoMaturita`, `facoltaUniversita`, `statusUniversita`, `annoUscita`) VALUES
('alessandro.benigni05@majorana.org', 'test', 'benigniale05@gmail.com', '9y3AfkWV', 'Alessandro', 'Benigni', '3332765750', '2005-09-16', 'lombardia', 'Bergamo', 60, '', '', 2024);

-- --------------------------------------------------------

--
-- Struttura della tabella `universita`
--

CREATE TABLE `universita` (
  `nomeUniversita` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `aziende`
--
ALTER TABLE `aziende`
  ADD PRIMARY KEY (`nomeAzienda`);

--
-- Indici per le tabelle `certificazioniTecniche`
--
ALTER TABLE `certificazioniTecniche`
  ADD PRIMARY KEY (`nomeCertificazione`);

--
-- Indici per le tabelle `competenze`
--
ALTER TABLE `competenze`
  ADD PRIMARY KEY (`nomeCompetenza`);

--
-- Indici per le tabelle `esperienzeLavorative`
--
ALTER TABLE `esperienzeLavorative`
  ADD PRIMARY KEY (`idEsperienza`);

--
-- Indici per le tabelle `indirizzi`
--
ALTER TABLE `indirizzi`
  ADD PRIMARY KEY (`nomeIndirizzo`);

--
-- Indici per le tabelle `lingue`
--
ALTER TABLE `lingue`
  ADD PRIMARY KEY (`nomeLingua`);

--
-- Indici per le tabelle `parla`
--
ALTER TABLE `parla`
  ADD PRIMARY KEY (`idParla`);

--
-- Indici per le tabelle `studenti`
--
ALTER TABLE `studenti`
  ADD PRIMARY KEY (`email`),
  ADD UNIQUE KEY `emailToken` (`emailToken`);

--
-- Indici per le tabelle `universita`
--
ALTER TABLE `universita`
  ADD PRIMARY KEY (`nomeUniversita`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `esperienzeLavorative`
--
ALTER TABLE `esperienzeLavorative`
  MODIFY `idEsperienza` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT per la tabella `parla`
--
ALTER TABLE `parla`
  MODIFY `idParla` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
