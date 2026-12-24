# CVMajorana

Progetto scolastico **5@ Solutions** dell'[IIS Ettore Majorana](https://www.ettoremajorana.edu.it/) di Seriate: un portale dove gli studenti diplomati pubblicano il proprio CV e le aziende lo consultano.

🌐 **Sito online:** [cvmajorana.altervista.org](https://cvmajorana.altervista.org)

## Funzionalità principali

- **Aziende:** elenco dei diplomati per indirizzo, con filtri (voto, lode, anni di diploma, laurea), ricerca per nome, ordinamento e raggruppamento per anno.
- **Studenti:** registrazione con email `@majorana.org`, compilazione e modifica del CV, scelta di email e telefono da mostrare, recupero password, eliminazione dell'account.
- **Admin:** gestione degli studenti (anche aggiunta manuale) e delle liste di indirizzi, competenze, lingue, certificazioni e università.

## Tecnologie

- **Frontend:** HTML, CSS, JavaScript, [Bootstrap](https://getbootstrap.com) 5.3.9
- **Backend:** PHP 8.4
- **Database:** MySQL 8
- **Hosting:** [Altervista](https://www.altervista.org), con pubblicazione automatica da GitHub a ogni push su `main`

## Struttura della repository

```text
CvMajorana/
├── index.html              # Pagina iniziale (Aziende / Studenti)
├── home.php                # Elenco indirizzi
├── login.php               # Accesso studenti e admin
├── registration.html       # Richiesta di registrazione
├── modulo.php              # Compilazione del CV (primo accesso)
├── recuperaPassword.php    # Recupero password
├── resetPassword.php       # Nuova password
├── php/
│   ├── viewStudents.php    # Elenco studenti con filtri (area aziende)
│   ├── privato.php         # Area personale studente
│   ├── admin.php           # Pannello admin
│   ├── aggiorna/           # Operazioni del pannello admin
│   ├── security.php        # Sicurezza e funzioni condivise
│   └── config.example.php  # Configurazione di esempio
├── javascript/             # Script delle pagine
├── bootstrap/              # Bootstrap (già incluso)
├── images/                 # Immagini del sito
├── database/
│   └── schema.sql          # Struttura del database e liste di base
└── .github/workflows/      # Pubblicazione automatica su Altervista
```

## Autori e crediti

- **Alessandro Benigni** — sviluppo · [@AleBenUni](https://github.com/AleBenUni)
- **Team 5@ Solutions** — IIS Ettore Majorana, Seriate
- [Bootstrap](https://getbootstrap.com) 5.3.9 — licenza MIT

## Licenza

Distribuito sotto licenza **GNU General Public License v3.0**: vedi [LICENSE](LICENSE).
