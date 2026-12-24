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
├── .editorconfig                               # Stile di formattazione editor
├── .gitattributes                              # Regole fine riga Git
├── .github/
│   └── workflows/
│       └── deploy.yml                          # Deploy automatico FTPS su Altervista
├── .gitignore                                  # File esclusi da Git
├── .htaccess                                   # Configurazione Apache, PHP 8.4 e cache
├── LICENSE                                     # Licenza GNU GPLv3
├── README.md                                   # Documentazione del progetto
├── email.html                                  # Conferma invio email
├── home.php                                    # Elenco indirizzi scolastici
├── index.html                                  # Pagina iniziale (Aziende / Studenti)
├── login.php                                   # Accesso studenti e admin
├── modulo.php                                  # Compilazione CV (primo accesso)
├── recuperaPassword.php                        # Richiesta recupero password
├── registration.html                           # Richiesta registrazione (@majorana.org)
├── resetPassword.php                           # Impostazione nuova password
├── updateDati.html                             # Conferma aggiornamento dati
├── bootstrap/
│   ├── css/
│   │   └── bootstrap.min.css                   # CSS Bootstrap 5.3.9
│   └── js/
│       └── bootstrap.bundle.min.js             # JS Bootstrap 5.3.9
├── database/
│   └── schema.sql                              # Struttura DB e tabelle di base
├── images/                                     # Immagini WebP ottimizzate usate dal sito
│   ├── IndirizzoElettronica.webp
│   ├── aziende.webp
│   ├── check.webp
│   ├── email.webp
│   ├── iconaFiltri.webp
│   ├── indirizzoInformatica.webp
│   ├── indirizzoInformatico.webp
│   ├── indirizzoLiceo.webp
│   ├── indirizzoLogistica.webp
│   ├── indirizzoProfessionale.webp
│   ├── indirizzoTuristico.webp
│   ├── logoMajorana.webp
│   └── logoMajoranaEmail.png                   # Logo PNG usato nelle email HTML
├── imagesPNG/                                  # Sorgenti PNG originali
│   ├── IndirizzoElettronica.png
│   ├── check.png
│   ├── email.png
│   ├── iconaFiltri.png
│   ├── indirizzoInformatica.png
│   ├── indirizzoInformatico.png
│   ├── indirizzoLiceo.png
│   ├── indirizzoLogistica.png
│   ├── indirizzoProfessionale.png
│   ├── indirizzoTuristico.png
│   └── logoMajorana.png
├── imagesUpscaled/                             # Backup PNG ad alta risoluzione
│   ├── IndirizzoElettronica.png
│   ├── iconaFiltri.png
│   ├── indirizzoInformatica.png
│   ├── indirizzoInformatico.png
│   ├── indirizzoLiceo.png
│   ├── indirizzoLogistica.png
│   ├── indirizzoProfessionale.png
│   ├── indirizzoTuristico.png
│   ├── logoMajorana.png
│   └── logoMajorana1.png
├── javascript/
│   ├── cvFormCommon.js                         # Logica condivisa dei form CV
│   ├── filtri.js                               # Sincronizzazione filtri desktop/mobile
│   ├── formsValidation.js                      # Validazione form registrazione
│   ├── linkNavBar.js                           # Link nella barra di navigazione
│   ├── modificaFormsValidation.js              # Validazione form modifica profilo
│   ├── module.js                               # Caricamento competenze in registrazione
│   └── precomp.js                              # Precompilazione competenze in modifica
└── php/
    ├── accordation.php                         # Risultati filtrati elenco studenti
    ├── admin.php                               # Pannello admin (tabelle di supporto)
    ├── adminStudenteForm.php                   # Form admin aggiunta/modifica studente
    ├── adminStudenti.php                       # Lista e ricerca studenti per admin
    ├── aggiorna/                               # Endpoint CRUD area admin
    │   ├── aggiornaAccordation.php             # Ricarica pannelli tabelle admin
    │   ├── aggiornaCertificazioni.php          # CRUD certificazioni tecniche
    │   ├── aggiornaCertificazioniLingua.php    # CRUD certificazioni linguistiche
    │   ├── aggiornaCompetenze.php              # CRUD competenze per indirizzo
    │   ├── aggiornaIndirizzi.php               # CRUD indirizzi scolastici
    │   ├── aggiornaLingue.php                  # CRUD lingue
    │   ├── aggiornaUniversita.php              # CRUD università
    │   ├── eliminaStudenteAdmin.php            # Eliminazione studente da admin
    │   ├── inviaPromemoriaAdmin.php            # Invio promemoria email da admin
    │   └── salvaStudenteAdmin.php              # Salvataggio studente da admin
    ├── cambiaPassword.php                      # Pagina cambio password
    ├── checkMail.php                           # Verifica token email personale
    ├── config.example.php                      # Configurazione DB di esempio
    ├── eliminaAccount.php                      # Eliminazione account studente
    ├── eseguiResetPassword.php                 # Salvataggio nuova password da reset
    ├── getCertificazioniPerLingua.php          # JSON certificazioni per lingua
    ├── getCompetenze.php                       # HTML competenze per indirizzo
    ├── getCompetenzeModifica.php               # HTML competenze precompilate
    ├── login.php                               # Autenticazione utente/admin
    ├── logout.php                              # Chiusura sessione
    ├── modificaModulo.php                      # Salvataggio modifiche profilo studente
    ├── privato.php                             # Area personale studente
    ├── registration.php                        # Invio email di registrazione
    ├── richiediResetPassword.php               # Invio email recupero password
    ├── salvaModulo.php                         # Salvataggio CV primo accesso
    ├── salvaNuovaPassword.php                  # Aggiornamento password autenticato
    ├── security.php                            # Sicurezza, CSRF, sessioni e helper
    ├── viewInfoStudent.php                     # Dettaglio CV studente (area aziende)
    └── viewStudents.php                        # Elenco studenti con filtri (area aziende)
```

## Autori e crediti

- **Alessandro Benigni** — sviluppo · [@AleBenUni](https://github.com/AleBenUni) · [alebenuni.github.io](https://alebenuni.github.io)
- **Team 5@ Solutions** — IIS Ettore Majorana, Seriate
- [Bootstrap](https://getbootstrap.com) 5.3.9 — licenza MIT

## Licenza

Distribuito sotto licenza **GNU General Public License v3.0**: vedi [LICENSE](LICENSE).
