# CVMajorana

Piattaforma web sviluppata nell'ambito del progetto scolastico **5@ Solutions** (IIS Ettore Majorana) per la raccolta e la consultazione dei curricula degli studenti diplomati.

## Funzionalità principali

- **Area Aziende** (`home.html` → `php/viewStudents.php`): consultazione degli studenti con caricamento lazy dei dettagli, filtrabili per indirizzo scolastico, voto di diploma, lode, anno di uscita, stato universitario e ricerca per nome/cognome.
- **Area Studenti** (`login.php`, `registration.html`, `modulo.php`, `php/privato.php`, `php/cambiaPassword.php`): registrazione con verifica via email (`@majorana.org`, token con scadenza 24 ore), compilazione e modifica del profilo/CV (dati anagrafici, diploma, competenze tecniche, certificazioni, lingue, esperienze lavorative/PCTO, percorso universitario) e cambio password.
- **Area Admin** (`php/admin.php` + `php/aggiorna/`): gestione dinamica delle tabelle di supporto (certificazioni tecniche, università, lingue con relative certificazioni linguistiche, indirizzi scolastici con relative competenze) e cambio password amministratore.

## Stack tecnologico

- **Frontend:** HTML5, CSS3, Bootstrap 5.3.3 (`bootstrap/`), JavaScript vanilla (`fetch()` / `XMLHttpRequest`)
- **Backend:** PHP 8.2 (`mysqli` con prepared statements, CSRF, `password_hash()`, header HTTP di sicurezza)
- **Database:** MySQL / MariaDB (`my_cvmajorana`)
- **Hosting target:** Altervista (`cvmajorana.altervista.org`)

## Struttura della cartella

- `/` — pagine principali (`index.html`, `home.html`, `login.php`, `registration.html`, `modulo.php`, `email.html`, `updateDati.html`).
- `php/` — endpoint backend, sicurezza (`security.php`), aree riservate e gestione filtri (`accordation.php`, `viewStudents.php`, `viewInfoStudent.php`, `privato.php`, `admin.php`, `cambiaPassword.php`, `config.example.php`, ecc.).
- `php/aggiorna/` — endpoint CRUD del pannello amministratore (`aggiornaCertificazioni.php`, `aggiornaUniversita.php`, `aggiornaLingue.php`, `aggiornaCertificazioniLingua.php`, `aggiornaIndirizzi.php`, `aggiornaCompetenze.php`, `aggiornaAccordation.php`).
- `javascript/` — script condivisi (`cvFormCommon.js`), gestione form (`module.js`, `precomp.js`), validazione, filtri desktop/mobile e navigazione.
- `images/` — immagini `.webp` usate dal sito.
- `imagesPNG/` — sorgenti PNG delle immagini (`email.png` usata da `email.html`).
- `imagesUpscaled/` — versioni PNG ad alta risoluzione di backup.
- `database/` — schema SQL pulito (`schema.sql`) con struttura e tabelle di lookup pubbliche (senza dati personali).
- `bootstrap/` — file minificati di Bootstrap 5.3.3 (`bootstrap.min.css`, `bootstrap.bundle.min.js`).

## Avvio in locale

1. Copiare la cartella nella root di un server locale con PHP 8.2 e MySQL (es. XAMPP / Laragon / WAMP).
2. Creare il database `my_cvmajorana` e importare `database/schema.sql`.
3. Copiare `php/config.example.php` in `php/config.php` e configurare le credenziali di connessione (`$dbhost`, `$dbuser`, `$dbpwd`, `$dbname`).
4. Aprire il progetto dal browser (es. `http://localhost/CvMajorana/index.html`).

> **Nota:** per gli ambienti locali alcuni link/redirect in `javascript/linkNavBar.js` e nelle email inviate da `php/registration.php`, `php/salvaModulo.php` e `php/modificaModulo.php` puntano al dominio Altervista.

## Licenza

Distribuito sotto licenza **GNU General Public License v3.0** (vedi [LICENSE](LICENSE)).
