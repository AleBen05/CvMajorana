# CVMajorana

Piattaforma web sviluppata nell'ambito del progetto scolastico **5@ Solutions** (IIS Ettore Majorana) per la raccolta e la consultazione dei curricula degli studenti diplomati.

## Funzionalità principali

- **Area Aziende** (`home.html` → `php/viewStudents.php`): consultazione degli studenti filtrabili per indirizzo scolastico, voto di diploma, lode, anno di uscita, stato universitario e ricerca per nome/cognome.
- **Area Studenti** (`login.php`, `registration.html`, `modulo.php`, `php/privato.php`, `php/cambiaPassword.php`): registrazione con verifica via email (`@majorana.org`), compilazione e modifica del profilo/CV (dati anagrafici, diploma, competenze tecniche, certificazioni, lingue, esperienze lavorative/PCTO, percorso universitario) e cambio password.
- **Area Admin** (`php/admin.php` + `php/aggiorna/`): gestione dinamica delle tabelle di supporto (certificazioni tecniche e università; predisposizione per lingue).

## Stack tecnologico

- **Frontend:** HTML5, CSS3, Bootstrap 5.3.3 (`bootstrap/`), JavaScript (AJAX / `XMLHttpRequest`, jQuery 3.6 via CDN su `login.php` e `php/admin.php`)
- **Backend:** PHP 8.2 (`mysqli`)
- **Database:** MySQL / MariaDB (`my_cvmajorana`)
- **Hosting target:** Altervista (`cvmajorana.altervista.org`)

## Struttura della cartella

- `/` — pagine principali (`index.html`, `home.html`, `login.php`, `registration.html`, `modulo.php`, `email.html`, `updateDati.html`), dump SQL (`my_cvmajorana.sql`, `cvmajorana.sql`), appunti (`Bug.txt`) e file legacy/bozze conservati nell'archivio (`admin.php`, `test.php`, `form.html`, `formTemp.html`, `homeV.html`, `verifyAccount.html`, `viewStudents.html`).
- `php/` — endpoint backend, aree riservate e gestione filtri (`accordation.php`, `viewStudents.php`, `viewInfoStudent.php`, `privato.php`, `admin.php`, `config.php`, ecc.).
- `php/aggiorna/` — endpoint CRUD del pannello amministratore.
- `javascript/` — script di validazione form, filtri desktop/mobile, precompilazione e navigazione.
- `images/` — immagini `.webp` usate dal sito.
- `imagesPNG/` — sorgenti PNG delle immagini (di cui `email.png` usata da `email.html`).
- `imagesUpscaled/` — versioni PNG ad alta risoluzione di backup.
- `bootstrap/` — Bootstrap 5.3.3 locale.
- `bootstrap_old/` — precedente versione Bootstrap 5.3.2.

## Avvio in locale

1. Copiare la cartella nella root di un server locale con PHP 8.2 e MySQL (es. XAMPP / Laragon / WAMP).
2. Creare il database `my_cvmajorana` e importare la struttura SQL (nota: i dump `.sql` presenti in questo archivio risalgono ad aprile/maggio 2024; verificare l'allineamento con le tabelle/colonne usate dagli script PHP più recenti come `frequenta` e `esperienzeLavorative.nomeAzienda`).
3. Configurare le credenziali di connessione in `php/config.php` (`$dbhost`, `$dbuser`, `$dbpwd`, `$dbname`).
4. Aprire il progetto dal browser (es. `http://localhost/Project/index.html`).

> **Nota:** per gli ambienti locali alcuni link/redirect in `javascript/linkNavBar.js` e nelle email inviate da `php/registration.php`, `php/salvaModulo.php` e `php/modificaModulo.php` puntano al dominio Altervista. Se il repository viene reso pubblico su GitHub, verificare prima i contenuti dei file `.sql` (contengono dati di esempio/test) e la sicurezza del backend.
