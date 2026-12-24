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
├── .editorconfig
├── .gitattributes
├── .github/
│   └── workflows/
│       └── deploy.yml
├── .gitignore
├── .htaccess
├── LICENSE
├── README.md
├── email.html
├── home.php
├── index.html
├── login.php
├── modulo.php
├── recuperaPassword.php
├── registration.html
├── resetPassword.php
├── updateDati.html
├── bootstrap/
│   ├── css/
│   │   └── bootstrap.min.css
│   └── js/
│       └── bootstrap.bundle.min.js
├── database/
│   └── schema.sql
├── images/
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
│   └── logoMajorana.webp
├── imagesPNG/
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
├── imagesUpscaled/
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
│   ├── cvFormCommon.js
│   ├── filtri.js
│   ├── formsValidation.js
│   ├── linkNavBar.js
│   ├── modificaFormsValidation.js
│   ├── module.js
│   └── precomp.js
└── php/
    ├── accordation.php
    ├── admin.php
    ├── adminStudenteForm.php
    ├── adminStudenti.php
    ├── aggiorna/
    │   ├── aggiornaAccordation.php
    │   ├── aggiornaCertificazioni.php
    │   ├── aggiornaCertificazioniLingua.php
    │   ├── aggiornaCompetenze.php
    │   ├── aggiornaIndirizzi.php
    │   ├── aggiornaLingue.php
    │   ├── aggiornaUniversita.php
    │   ├── eliminaStudenteAdmin.php
    │   └── salvaStudenteAdmin.php
    ├── cambiaPassword.php
    ├── checkMail.php
    ├── config.example.php
    ├── eliminaAccount.php
    ├── eseguiResetPassword.php
    ├── getCertificazioniPerLingua.php
    ├── getCompetenze.php
    ├── getCompetenzeModifica.php
    ├── login.php
    ├── logout.php
    ├── modificaModulo.php
    ├── privato.php
    ├── registration.php
    ├── richiediResetPassword.php
    ├── salvaModulo.php
    ├── salvaNuovaPassword.php
    ├── security.php
    ├── viewInfoStudent.php
    └── viewStudents.php
```

## Autori e crediti

- **Alessandro Benigni** — sviluppo · [@AleBenUni](https://github.com/AleBenUni)
- **Team 5@ Solutions** — IIS Ettore Majorana, Seriate
- [Bootstrap](https://getbootstrap.com) 5.3.9 — licenza MIT

## Licenza

Distribuito sotto licenza **GNU General Public License v3.0**: vedi [LICENSE](LICENSE).
