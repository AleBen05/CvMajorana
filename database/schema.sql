-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Creato il: Dic 22, 2026 alle 18:19
-- Versione del server: 8.0.46
-- Versione PHP: 8.0.30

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
-- Struttura della tabella `certificazioniLingua`
--

CREATE TABLE `certificazioniLingua` (
  `nomeCertificazione` varchar(125) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nomeLingua` varchar(125) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `certificazioniLingua`
--

INSERT INTO `certificazioniLingua` (`nomeCertificazione`, `nomeLingua`) VALUES
('Altro', 'Arabo'),
('Ilà', 'Arabo'),
('Nessuna', 'Arabo'),
('Altro', 'Francese'),
('DALF', 'Francese'),
('DELF', 'Francese'),
('DILF', 'Francese'),
('Nessuna', 'Francese'),
('Altro', 'Hindi'),
('Nessuna', 'Hindi'),
('Altro', 'Inglese'),
('CAE', 'Inglese'),
('Cambridge KET', 'Inglese'),
('Cambridge PET', 'Inglese'),
('CPE', 'Inglese'),
('First', 'Inglese'),
('IELTS', 'Inglese'),
('Nessuna', 'Inglese'),
('OTE', 'Inglese'),
('TOEFL', 'Inglese'),
('Altro', 'Italiano'),
('CELI', 'Italiano'),
('Nessuna', 'Italiano'),
('Altro', 'Russo'),
('Nessuna', 'Russo'),
('TORFL', 'Russo'),
('Altro', 'Spagnolo'),
('DELE', 'Spagnolo'),
('Nessuna', 'Spagnolo'),
('Altro', 'Tedesco'),
('Goethe Certificate', 'Tedesco'),
('Nessuna', 'Tedesco'),
('TELC', 'Tedesco');

-- --------------------------------------------------------

--
-- Struttura della tabella `certificazioniTecniche`
--

CREATE TABLE `certificazioniTecniche` (
  `nomeCertificazione` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `certificazioniTecniche`
--

INSERT INTO `certificazioniTecniche` (`nomeCertificazione`) VALUES
('Certificazione Siemens SCE'),
('Certificazione di programmazione e conduzione Robot ABB'),
('CISCO CCNA Discovery 1'),
('CISCO IT Essentials'),
('EUCIP IT Administrator'),
('Patentino della robotica Comau/Pearson');

-- --------------------------------------------------------

--
-- Struttura della tabella `competenze`
--

CREATE TABLE `competenze` (
  `nomeCompetenza` varchar(250) NOT NULL,
  `descrizioneCompetenza` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nomeIndirizzo` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `competenze`
--

INSERT INTO `competenze` (`nomeCompetenza`, `descrizioneCompetenza`, `nomeIndirizzo`) VALUES
('c1', 'Ha competenze specifiche nel campo dei sistemi informatici, dell’elaborazione dell’informazione, delle applicazioni e tecnologie Web, delle reti e degli apparati di comunicazione.', 'Informatica'),
('c2', 'Ha competenze e conoscenze che, a seconda delle diverse articolazioni, si rivolgono all’analisi, progettazione, installazione e gestione di sistemi informatici, basi di dati, reti di sistemi di elaborazione, sistemi multimediali e apparati di trasmissione e ricezione dei segnali.', 'Informatica'),
('c3', 'Ha competenze orientate alla gestione del ciclo di vita delle applicazioni che possono rivolgersi al software.', 'Informatica'),
('c4', 'Collabora nella gestione di progetti, operando nel quadro di normative nazionali e internazionali, concernenti la sicurezza\r\nin tutte le sue accezioni e la protezione delle informazioni (“privacy”).', 'Informatica'),
('Competenza0', 'Ha competenze specifiche nel campo dei materiali e delle tecnologie costruttive dei sistemi elettrici, elettronici e delle macchine elettriche, della generazione, elaborazione e trasmissione dei segnali elettrici ed elettronici, dei sistemi per la generazione, conversione e trasporto dell’energia elettrica e dei relativi impianti di distribuzione;', 'Turismo'),
('Competenza1', 'Sviluppare e utilizzare sistemi di acquisizione dati, dispositivi, circuiti, apparecchi e apparati elettronici;', 'Turismo'),
('Competenza2', 'Ha competenze specifiche nel campo dei sistemi informatici, dell’elaborazione dell’informazione, delle applicazioni e tecnologie Web, delle reti e degli apparati di comunicazione.', 'Elettronica Elettrotecnica'),
('Competenza3', 'Ha competenze e conoscenze che, a seconda delle diverse articolazioni, si rivolgono all’analisi, progettazione, installazione e gestione di sistemi informatici, basi di dati, reti di sistemi di elaborazione, sistemi multimediali e apparati di trasmissione e ricezione dei segnali.', 'Professionale Elettrico'),
('Competenza4', 'Ha competenze orientate alla gestione del ciclo di vita delle applicazioni che possono rivolgersi al software: gestionale \r\norientato ai servizi – per i sistemi dedicati “incorporati”.', 'Turismo');

-- --------------------------------------------------------

--
-- Struttura della tabella `esperienzeLavorative`
--

CREATE TABLE `esperienzeLavorative` (
  `idEsperienza` int NOT NULL,
  `email` varchar(250) NOT NULL,
  `nomeAzienda` varchar(250) NOT NULL,
  `dataInizio` date DEFAULT NULL,
  `dataFine` date DEFAULT NULL,
  `pcto` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `frequenta`
--

CREATE TABLE `frequenta` (
  `email` varchar(250) NOT NULL,
  `nomeUniversita` varchar(250) NOT NULL,
  `facoltaUniversita` varchar(180) NOT NULL,
  `statusUniversita` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `ha`
--

CREATE TABLE `ha` (
  `email` varchar(250) NOT NULL,
  `nomeCertificazione` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
('Elettronica Elettrotecnica'),
('Informatica'),
('Liceo Scienze Applicate'),
('Logistica'),
('Professionale Elettrico'),
('Turismo');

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
  `nomeLingua` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `livello` varchar(250) NOT NULL,
  `certificazioni` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `possiede`
--

CREATE TABLE `possiede` (
  `email` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nomeCompetenza` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `rate_limits`
--

CREATE TABLE `rate_limits` (
  `id` int NOT NULL,
  `action` varchar(50) NOT NULL,
  `rateKey` varchar(255) NOT NULL,
  `attemptedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `studenti`
--

CREATE TABLE `studenti` (
  `email` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `emailPersonale` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `emailToken` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '',
  `emailTokenExpiresAt` datetime DEFAULT NULL,
  `passwordResetToken` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `passwordResetExpiresAt` datetime DEFAULT NULL,
  `nome` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `cognome` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `telefono` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `dataNascita` date DEFAULT NULL,
  `regione` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `provincia` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `votoMaturita` int DEFAULT NULL,
  `lode` tinyint(1) DEFAULT NULL,
  `annoUscita` year DEFAULT NULL,
  `indirizzoScolastico` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `mostraEmail` tinyint(1) NOT NULL DEFAULT '1',
  `mostraTelefono` tinyint(1) NOT NULL DEFAULT '1',
  CONSTRAINT `chk_studenti_votoMaturita` CHECK ((`votoMaturita` IS NULL OR (`votoMaturita` BETWEEN 60 AND 100)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `universita`
--

CREATE TABLE `universita` (
  `nomeUniversita` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dump dei dati per la tabella `universita`
--

INSERT INTO `universita` (`nomeUniversita`) VALUES
('Humanitas University'),
('Istituto Universitario di Studi Superiori (IUSS)'),
('IULM - Libera università di lingue e comunicazione'),
('Libera Università di Bolzano'),
('Link Campus University'),
('LIUC - Università Cattaneo'),
('LUISS - Libera Università Internazionale Studi Sociali \"Guido Carli\"'),
('LUM - Libera Università Mediterranea \"Giuseppe Degennaro\"'),
('LUMSA - Libera Università Maria Santissima Assunta'),
('Politecnico di Bari'),
('Politecnico di Milano'),
('Politecnico di Torino'),
('Saint Camillus International University of Health and Medical Sciences'),
('Scuola IMT Alti Studi'),
('Scuola Internazionale Superiore di Studi Avanzati (SISSA)'),
('Scuola Normale Superiore (SNS)'),
('Scuola superiore \"Sant\'Anna\"'),
('Scuola Superiore Meridionale (SSM)'),
('Scuola universitaria superiore \"Gran Sasso Science Institute\" (GSSI)'),
('Università \"Campus Bio-medico\"'),
('Università Cattolica del Sacro Cuore'),
('Università commerciale \"Luigi Bocconi\"'),
('Università degli Studi \"Federico II\"'),
('Università degli Studi \"Kore\"'),
('Università degli Studi \"L\'Orientale\"'),
('Università degli Studi \"Parthenope\"'),
('Università degli Studi \"Suor Orsola Benincasa\"'),
('Università degli Studi del Molise'),
('Università degli Studi del Piemonte Orientale \"Amedeo Avogadro\"'),
('Università degli Studi del Salento'),
('Università degli Studi del Sannio'),
('Università degli Studi dell\'Insubria'),
('Università degli Studi dell\'Aquila'),
('Università degli Studi della Basilicata'),
('Università degli Studi della Campania \"Luigi Vanvitelli\"'),
('Università degli Studi della Tuscia'),
('Università degli Studi di Bari \"Aldo Moro\"'),
('Università degli Studi di Bergamo'),
('Università degli Studi di Bologna'),
('Università degli Studi di Brescia'),
('Università degli Studi di Cagliari'),
('Università degli Studi di Camerino'),
('Università degli Studi di Cassino e del Lazio Meridionale'),
('Università degli Studi di Catania'),
('Università degli Studi di Catanzaro \"Magna Graecia\"'),
('Università degli Studi di Chieti-Pescara \"Gabriele D\'Annunzio\"'),
('Università degli Studi di Ferrara'),
('Università degli Studi di Firenze'),
('Università degli Studi di Foggia'),
('Università degli Studi di Genova'),
('Università degli Studi di Macerata'),
('Università degli Studi di Messina'),
('Università degli Studi di Milano \"Bicocca\"'),
('Università degli Studi di Milano \"Statale\"'),
('Università degli Studi di Modena e Reggio Emilia'),
('Università degli Studi di Padova'),
('Università degli Studi di Palermo'),
('Università degli Studi di Parma'),
('Università degli Studi di Pavia'),
('Università degli Studi di Perugia'),
('Università degli Studi di Pisa'),
('Università degli Studi di Reggio Calabria \"Mediterranea\"'),
('Università degli Studi di Roma \"Foro Italico\"'),
('Università degli Studi di Roma \"La Sapienza\"'),
('Università degli Studi di Roma \"Tor Vergata\"'),
('Università degli Studi di Roma Tre'),
('Università degli Studi di Salerno'),
('Università degli Studi di Sassari'),
('Università degli Studi di Scienze Gastronomiche'),
('Università degli Studi di Siena'),
('Università degli Studi di Teramo'),
('Università degli Studi di Torino'),
('Università degli Studi di Trento'),
('Università degli Studi di Trieste'),
('Università degli Studi di Udine'),
('Università degli Studi di Urbino \"Carlo Bo\"'),
('Università degli Studi di Venezia \"Ca\' Foscari\"'),
('Università degli Studi di Verona'),
('Università degli Studi Europea'),
('Università degli Studi Internazionali di Roma'),
('Università della Calabria'),
('Università della Valle d\'Aosta'),
('Università IUAV'),
('Università per Stranieri \"Dante Alighieri\"'),
('Università per Stranieri di Perugia'),
('Università per Stranieri di Siena'),
('Università Politecnica delle Marche'),
('Università telematica \"e-Campus\"'),
('Università telematica \"Giustino Fortunato\"'),
('Università telematica \"Leonardo da Vinci\"'),
('Università telematica \"San Raffaele\"'),
('Università telematica \"Universitas Mercatorum\"'),
('Università telematica \"Guglielmo Marconi\"'),
('Università telematica \"Niccolò Cusano\"'),
('Università telematica \"Pegaso\"'),
('Università telematica \"UNITELMA Sapienza\"'),
('Università telematica degli studi \"IUL\"'),
('Università telematica internazionale \"Uninettuno\"'),
('Università Vita-Salute \"San Raffaele\"');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `certificazioniLingua`
--
ALTER TABLE `certificazioniLingua`
  ADD PRIMARY KEY (`nomeCertificazione`,`nomeLingua`),
  ADD KEY `lingua` (`nomeLingua`);

--
-- Indici per le tabelle `certificazioniTecniche`
--
ALTER TABLE `certificazioniTecniche`
  ADD PRIMARY KEY (`nomeCertificazione`);

--
-- Indici per le tabelle `competenze`
--
ALTER TABLE `competenze`
  ADD PRIMARY KEY (`nomeCompetenza`),
  ADD KEY `indirizzo` (`nomeIndirizzo`);

--
-- Indici per le tabelle `esperienzeLavorative`
--
ALTER TABLE `esperienzeLavorative`
  ADD PRIMARY KEY (`idEsperienza`),
  ADD KEY `fk_esperienze_studente` (`email`);

--
-- Indici per le tabelle `frequenta`
--
ALTER TABLE `frequenta`
  ADD PRIMARY KEY (`email`,`nomeUniversita`,`facoltaUniversita`),
  ADD KEY `fk_frequenta_universita` (`nomeUniversita`);

--
-- Indici per le tabelle `ha`
--
ALTER TABLE `ha`
  ADD PRIMARY KEY (`email`,`nomeCertificazione`),
  ADD KEY `fk_ha_certificazione` (`nomeCertificazione`);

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
  ADD PRIMARY KEY (`idParla`),
  ADD KEY `fk_parla_studente` (`email`),
  ADD KEY `fk_parla_lingua` (`nomeLingua`);

--
-- Indici per le tabelle `possiede`
--
ALTER TABLE `possiede`
  ADD PRIMARY KEY (`email`,`nomeCompetenza`),
  ADD KEY `fk_possiede_competenza` (`nomeCompetenza`);

--
-- Indici per le tabelle `rate_limits`
--
ALTER TABLE `rate_limits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_rate_limits_lookup` (`action`,`rateKey`,`attemptedAt`);

--
-- Indici per le tabelle `studenti`
--
ALTER TABLE `studenti`
  ADD PRIMARY KEY (`email`),
  ADD UNIQUE KEY `uq_studenti_emailPersonale` (`emailPersonale`),
  ADD KEY `idx_studenti_emailToken` (`emailToken`),
  ADD KEY `idx_studenti_passwordResetToken` (`passwordResetToken`);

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
  MODIFY `idEsperienza` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT per la tabella `parla`
--
ALTER TABLE `parla`
  MODIFY `idParla` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT per la tabella `rate_limits`
--
ALTER TABLE `rate_limits`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `certificazioniLingua`
--
ALTER TABLE `certificazioniLingua`
  ADD CONSTRAINT `lingua` FOREIGN KEY (`nomeLingua`) REFERENCES `lingue` (`nomeLingua`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Limiti per la tabella `competenze`
--
ALTER TABLE `competenze`
  ADD CONSTRAINT `indirizzo` FOREIGN KEY (`nomeIndirizzo`) REFERENCES `indirizzi` (`nomeIndirizzo`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Limiti per la tabella `esperienzeLavorative`
--
ALTER TABLE `esperienzeLavorative`
  ADD CONSTRAINT `fk_esperienze_studente` FOREIGN KEY (`email`) REFERENCES `studenti` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limiti per la tabella `frequenta`
--
ALTER TABLE `frequenta`
  ADD CONSTRAINT `fk_frequenta_studente` FOREIGN KEY (`email`) REFERENCES `studenti` (`email`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_frequenta_universita` FOREIGN KEY (`nomeUniversita`) REFERENCES `universita` (`nomeUniversita`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Limiti per la tabella `ha`
--
ALTER TABLE `ha`
  ADD CONSTRAINT `fk_ha_studente` FOREIGN KEY (`email`) REFERENCES `studenti` (`email`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ha_certificazione` FOREIGN KEY (`nomeCertificazione`) REFERENCES `certificazioniTecniche` (`nomeCertificazione`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Limiti per la tabella `parla`
--
ALTER TABLE `parla`
  ADD CONSTRAINT `fk_parla_studente` FOREIGN KEY (`email`) REFERENCES `studenti` (`email`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_parla_lingua` FOREIGN KEY (`nomeLingua`) REFERENCES `lingue` (`nomeLingua`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Limiti per la tabella `possiede`
--
ALTER TABLE `possiede`
  ADD CONSTRAINT `fk_possiede_studente` FOREIGN KEY (`email`) REFERENCES `studenti` (`email`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_possiede_competenza` FOREIGN KEY (`nomeCompetenza`) REFERENCES `competenze` (`nomeCompetenza`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
