# CVMajorana

Piattaforma web sviluppata nell'ambito del progetto scolastico **5@ Solutions** (IIS Ettore Majorana) per la raccolta e la consultazione dei curricula degli studenti diplomati.

## Funzionalità principali

- **Area Aziende** (`home.php` → `php/viewStudents.php`): consultazione degli studenti con caricamento lazy dei dettagli, filtrabili per indirizzo scolastico, voto di diploma, lode, anno di uscita, stato universitario, ricerca per nome/cognome, ordinamento e raggruppamento per anno.
- **Area Studenti** (`login.php`, `recuperaPassword.php`, `resetPassword.php`, `registration.html`, `modulo.php`, `php/privato.php`, `php/cambiaPassword.php`): registrazione con verifica via email (`@majorana.org`, token con scadenza 24 ore) e consenso alla pubblicazione del CV, compilazione e modifica del profilo/CV, visibilità contatti, cambio/recupero password (token con scadenza 1 ora) ed eliminazione account.
- **Area Admin** (`php/admin.php`, `php/adminStudenti.php`, `php/adminStudenteForm.php` + `php/aggiorna/`): gestione dinamica delle tabelle di supporto (certificazioni tecniche, università, lingue con relative certificazioni linguistiche, indirizzi scolastici con relative competenze) e gestione completa degli account studenti.

## Stack tecnologico

- **Frontend:** HTML5, CSS3, Bootstrap 5.3.9 (`bootstrap/`), JavaScript vanilla (`fetch()` / `XMLHttpRequest`)
- **Backend:** PHP 8.4 (`mysqli` con prepared statements, CSRF, `password_hash()`, rate limiting su DB, header HTTP di sicurezza, `.htaccess`)
- **Database:** MySQL / MariaDB (`my_cvmajorana`)
- **Hosting target:** Altervista (`cvmajorana.altervista.org`)

## Struttura della cartella

- `/` — pagine principali (`index.html`, `home.php`, `login.php`, `recuperaPassword.php`, `resetPassword.php`, `registration.html`, `modulo.php`, `email.html`, `updateDati.html`, `.htaccess`).
- `php/` — endpoint backend, sicurezza (`security.php`), aree riservate e gestione filtri (`accordation.php`, `viewStudents.php`, `viewInfoStudent.php`, `privato.php`, `admin.php`, `adminStudenti.php`, `adminStudenteForm.php`, `cambiaPassword.php`, `eliminaAccount.php`, `config.example.php`, ecc.).
- `php/aggiorna/` — endpoint CRUD del pannello amministratore (`aggiornaCertificazioni.php`, `aggiornaUniversita.php`, `aggiornaLingue.php`, `aggiornaCertificazioniLingua.php`, `aggiornaIndirizzi.php`, `aggiornaCompetenze.php`, `aggiornaAccordation.php`, `salvaStudenteAdmin.php`, `eliminaStudenteAdmin.php`).
- `javascript/` — script condivisi (`cvFormCommon.js`), gestione form (`module.js`, `precomp.js`), validazione, filtri desktop/mobile e navigazione.
- `images/` — immagini `.webp` ottimizzate usate dal sito.
- `imagesPNG/` — sorgenti PNG originali delle immagini.
- `imagesUpscaled/` — versioni PNG ad alta risoluzione di backup.
- `database/` — schema SQL pulito (`schema.sql`) con struttura e tabelle di lookup pubbliche (senza dati personali).
- `bootstrap/` — file minificati di Bootstrap 5.3.9 (`bootstrap.min.css`, `bootstrap.bundle.min.js`). Per aggiornare Bootstrap sostituire i due file e cambiare il parametro `?v=...` usato nei tag `<link>`/`<script>` per forzare il refresh della cache del browser (gli script in `javascript/` usano invece `assetVersion()` di `php/security.php`).

## Avvio in locale

1. Copiare la cartella nella root di un server locale con PHP 8.2+ / 8.4 e MySQL (es. XAMPP / Laragon / WAMP).
2. Creare il database `my_cvmajorana` e importare `database/schema.sql`.
3. Copiare `php/config.example.php` in `php/config.php` e configurare le credenziali di connessione (`$dbhost`, `$dbuser`, `$dbpwd`, `$dbname`) e la costante `APP_BASE_URL`.
4. Aprire il progetto dal browser (es. `http://localhost/CvMajorana/index.html`).

> **Nota:** in locale impostare `APP_BASE_URL` in `php/config.php` (es. `http://localhost/CvMajorana`) per i link generati nelle email.

## Deploy automatico su Altervista

Il workflow `.github/workflows/deploy.yml` esegue il controllo sintassi PHP (`php -l`) e sincronizza automaticamente i file modificati su Altervista via FTPS ad ogni `push` su `main` (oppure manualmente dalla scheda **Actions** di GitHub), escludendo `php/config.php`, `database/`, `imagesPNG/`, `imagesUpscaled/`, `.github/`, `README.md`, `LICENSE` e `Bug.txt`.

Per attivarlo, configurare in **Settings → Secrets and variables → Actions** i tre secret:
- `FTP_SERVER` (`ftp.cvmajorana.altervista.org`)
- `FTP_USERNAME` (`cvmajorana`)
- `FTP_PASSWORD`

## Licenza

Distribuito sotto licenza **GNU General Public License v3.0** (vedi [LICENSE](LICENSE)).
