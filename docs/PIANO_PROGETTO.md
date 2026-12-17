# Piano Operativo — Kart Arena (Consegna entro il 10 Gennaio 2027)

Documento operativo per il gruppo (4 studenti) del corso di **Tecnologie Web — UniPD**, redatto integrando **tutti i riferimenti caricati**:
- Regole e guide ufficiali del corso (`Moodle - Regole per la consegna del progetto _ STEM.pdf`, `Moodle - Configurazione server.pdf`, `Moodle - Risorse per il progetto.pdf`, `proposte_progetti_TECWEB.pdf`, `Sic et Simpliciter - Guida al progetto di TecWeb.pdf`, `Guida all'uso di NVDA.pdf`, `Come validare le pagine dinamiche con Total Validator.txt`, `Come costruire il server da casa (1).txt`).
- Note dirette da revisione d'esame (`revisione_errori_prof.txt`).
- Architettura, pattern e soluzioni pratiche dai due progetti completi di riferimento: **`Edil_Scavi`** e **`FarmaciaArchimede-master`**.

**Obiettivo temporale:** sito completo, validato, accessibile, deployato sul server `tecweb.studenti.math.unipd.it` e pacchetto finale pronto entro il **10 gennaio 2027** (con oltre 3 settimane di margine rispetto alla scadenza del 3 febbraio utile per i **+2 punti bonus**).

---

## 1. Stack tecnologico: MariaDB 11.8 (non PostgreSQL) e doppio ambiente

### Si usa MariaDB, non PostgreSQL
Come indicato ufficialmente in `Moodle - Configurazione server.pdf`:
- **Sistema Operativo:** Debian 13.1
- **Backend:** PHP 8.4.11 (Apache)
- **Database:** **MariaDB 11.8.3**

**Non usiamo PostgreSQL** perché sul server d'esame non è presente: l'intero schema SQL, i tipi di dato, i vincoli `CHECK` / `FOREIGN KEY` e la connessione PHP (`mysqli` con prepared statements) devono essere progettati per **MariaDB 11.8**.

### Perché servono due ambienti (Docker locale + Server UniPD)
1. **Docker locale (sviluppo quotidiano da casa):** ogni componente del gruppo esegue sul proprio PC uno stack identico a quello del dipartimento (`php:8.4-apache` + `mariadb:11.8` + `phpmyadmin`). In questo modo tutti e 4 lavorate in parallelo senza sovrascrivervi file o tabelle su un unico DB remoto e potete validare le pagine dinamiche in locale su `http://localhost:8080`.
2. **Server UniPD (`tecweb.studenti.math.unipd.it`):** è l'ambiente pubblico obbligatorio per la consegna (l'URL va nella prima pagina della relazione, e come ricordato nelle regole Moodle l'account del referente viene bloccato ~2 settimane durante la correzione). Va provato prima di chiudere il progetto perché `.htaccess`, permessi dei file PHP/upload e percorsi relativi sotto `/nome_login/` si comportano in modo diverso rispetto a `localhost`.

---

## 2. Come collegarsi al server da casa

### Parte A — Ambiente Docker locale
Sul proprio PC (con Docker Desktop aperto) si usa una configurazione in `progetto/docker/`:
- **`php:8.4-apache`:** espone `src/` su `http://localhost:8080` con estensioni `mysqli`, `pdo_mysql`, `gd` e `display_errors` attivo solo in configurazione dev locale.
- **`mariadb:11.8`:** carica automaticamente `sql/schema.sql` e `sql/data.sql` montati in `/docker-entrypoint-initdb.d/` al primo avvio.
- **`phpmyadmin`:** disponibile su `http://localhost:8081` per ispezionare e testare il database locale.

### Parte B — Collegamento da casa al server UniPD (`https://www.studenti.math.unipd.it/tecweb/`)
Fuori dalla rete `eduroam`, `tecweb.studenti.math.unipd.it` non è esposto direttamente: occorre passare dal jump host `sshrc.studenti.math.unipd.it`.

1. **Chiave SSH:** generare una chiave (`ssh-keygen -t ed25519`) e registrare la chiave pubblica su `https://authenticate.math.unipd.it/ssh/`.
2. **Configurazione `~/.ssh/config`:**
   ```sshconfig
   Host sshrc
     HostName sshrc.studenti.math.unipd.it
     User <tuo_username_math>
     IdentityFile ~/.ssh/id_ed25519

   Host tecweb
     HostName tecweb.studenti.math.unipd.it
     User <tuo_username_math>
     ProxyJump sshrc
     IdentityFile ~/.ssh/id_ed25519
     LocalForward 8443 tecweb.studenti.math.unipd.it:443
   ```
   *(Sostituire `User` con lo username assegnato e il percorso della propria chiave privata.)*
3. **Trasferimento file (SSH / SFTP):** accesso da terminale con `ssh tecweb`, oppure FileZilla/WinSCP su protocollo **SFTP** via jump host con chiave privata. Controllare sempre i permessi dei file PHP e delle cartelle di upload su Linux.
4. **phpMyAdmin remoto da casa (`https://tecweb.studenti.math.unipd.it/phpmyadmin/`):**
   - Accessibile direttamente da `eduroam`, oppure da casa con tunnel SSH attivo (`ssh -N tecweb`).
   - **Utente DB:** il proprio `nome.cognome` (non lo username SSH alfanumerico).
   - **Password DB:** contenuta nel file `.txt` dentro la propria home su `tecweb`.
5. **Trappole `.htaccess` su UniPD (documentate in `Edil_Scavi/README.md`):**
   - `ErrorDocument 404` e `ErrorDocument 500` devono puntare al percorso utente reale sul server (`/nome_login/404.php` e `/nome_login/500.php` su UniPD; `/404.php` e `/500.php` su Docker locale).
   - Evitare `Options -Indexes` se disabilitato da `AllowOverride` sul server del corso, altrimenti Apache risponde subito con **500 Internal Server Error**. Proteggere invece i file interni tramite `index.html` vuoti o costanti PHP di guardia (`defined('APP_INIT')`).

---

## 3. Sintesi da TUTTI i riferimenti: cosa prendiamo e cosa evitiamo

Uniamo i punti di forza di **`Edil_Scavi`**, **`FarmaciaArchimede-master`** e delle **regole del corso / `revisione_errori_prof.txt`**:

| Aspetto | Cosa prendiamo dai riferimenti | Cosa evitiamo / correggiamo |
|---|---|---|
| **Struttura HTML & SEO** | Da **`Edil_Scavi`**: `<meta description>`, `keywords`, `og:image`, `<link rel="preload">` per font locali `.woff2`, favicon multi-size, immagini `.webp` con `width`/`height` e `loading="lazy"`, tag semantici `<strong>`, `<em>`, `<abbr title="...">`, `<span lang="en">`. Da **Moodle/Sic et Simpliciter**: sintassi **HTML5 rigorosamente XML** (`/>`, attributi booleani espliciti `required="required"`, tutto minuscolo). | Da evitare: link assoluti legati alla root e parole inglesi non marcate con `lang="en"`. |
| **Navigazione & Mobile** | Da **`Edil_Scavi`**: menu mobile degradabile **anche senza JavaScript** (pattern checkbox `<input type="checkbox">` + label/drawer CSS-only, poi migliorato progressivamente con JS per `aria-expanded` e chiusura `Esc`), link skip visibile al focus, `invito-login.php` per aree riservate aperte da utente non autenticato. | Da evitare: navbar con link circolari alla pagina corrente (sostituiti da `<span>` con `aria-current="page"`). |
| **Accessibilità & Validazione** | Da **`Edil_Scavi`**: `aria-describedby` collegato a istruzioni ed errori di ogni campo, validazione JS sia `onblur` (immediata sul campo) sia `onsubmit`. Da **`revisione_errori_prof.txt`**: blocco invio garantito ad ogni tentativo (1°, 2°, n-esimo), **zero `.style.*` in JS** (solo classi CSS). | Da evitare: validazione che lascia passare il form al secondo tentativo o modifiche inline via `element.style`. |
| **CSS & Stampa** | Da **`Edil_Scavi`**: fogli CSS separati per media (`screen` / `print`), opzionale versione minificata finale. Da **`revisione_errori_prof.txt`**: **`print.css` scritto da zero, senza `!important`**, immagini ridotte su carta, colore `:visited` visibile anche in navbar e nei bottoni-link. | Da evitare (errori trovati in `Edil_Scavi`): `text-align: justify` in stampa e immagini giganti (`37.5em`) in stampa. |
| **Architettura PHP & DB** | Da **`FarmaciaArchimede`**: template HTML puri in `html/` con segnaposto (`<component>...</component>`), `Database.php` singleton `utf8mb4` + `MYSQLI_REPORT_STRICT`, `PageBuilder`, `Template`, `View/*`, `Service/*` + prepared statements. Da **`Edil_Scavi`**: sticky forms PHP completi in caso di errore e pagina dedicata `invito-login.php`. | Da evitare da `FarmaciaArchimede`: Caddy, `DocumentRoot` separata `public/`, Composer/`vendor/`, hash `char(64)` al posto di `password_hash()`. Da evitare da `Edil_Scavi`: `display_errors = 1` acceso in produzione e DB da 2 sole tabelle. |
| **Docker & Deploy UniPD** | Da **`FarmaciaArchimede`** e **`Come costruire il server da casa`**: `docker-compose.yml` con auto-init SQL in `/docker-entrypoint-initdb.d/`. Da **Moodle**: unica web root `src/` con **solo link relativi**, PHP **8.4** e MariaDB **11.8**, estensione `gd` attiva. | Da evitare: hardcoding credenziali DB dentro `PageBuilder.php` (usare `getenv()` + `config.local.php` ignorato da Git). |

### Albero cartelle definitivo in `progetto/`
```text
progetto/
├── docker/
│   ├── docker-compose.yml
│   ├── mariadb/
│   │   └── mariadb.env.example
│   └── php-apache/
│       ├── Dockerfile
│       └── conf.d/
│           └── dev.ini
├── sql/
│   ├── schema.sql                  # DDL MariaDB 11.8 (3NF)
│   └── data.sql                    # 8 circuiti, settori, tempi, user/user, admin/admin
├── docs/
│   ├── PIANO_PROGETTO.md           # Questo documento
│   └── relazione.pdf               # Relazione finale (Settimana 6)
└── src/                            # Unica web root da caricare su tecweb.studenti.math.unipd.it
    ├── .htaccess
    ├── index.php
    ├── circuiti.php
    ├── info-circuito.php
    ├── kart.php
    ├── prenota.php
    ├── accedi.php
    ├── logout.php
    ├── area-pilota.php
    ├── invito-login.php
    ├── admin.php
    ├── admin-modifica.php
    ├── mappa-sito.php
    ├── 404.php
    ├── 500.php
    ├── css/                        # base.css, home.css, circuiti.css, info-circuito.css, kart.css, prenota.css, area-pilota.css, admin.css, error.css, print.css
    ├── fonts/                      # Barlow Condensed e Inter locali (.woff2)
    ├── img/                        # 8 immagini circuiti originali + 4 kart KA-01 (.webp/.png) + mappe .svg + favicons
    ├── js/
    │   └── app.js                  # onblur + onsubmit, tema scuro/chiaro, menu mobile, carosello (ZERO .style)
    ├── uploads/                    # Upload immagini/SVG admin (.gitkeep)
    ├── html/
    │   ├── template/               # head.html, header.html, footer.html (+ eventuali componenti)
    │   └── pages/                  # Template HTML5/XML di tutte le pagine
    └── php/
        ├── config.php
        ├── config.local.php.example
        ├── Core/                   # Autoload.php, Database.php, Template.php, PageBuilder.php, Session.php, Validator.php
        ├── Service/                # AuthService.php, CircuitoService.php, PrenotazioneService.php, PilotaService.php, UploadService.php
        └── View/                   # HeadBuilder.php, HeaderBuilder.php, FooterBuilder.php
```

---

## 4. Schema Database 3NF (MariaDB 11.8)

Schema normalizzato in **Terza Forma Normale (3NF)** con chiavi esterne, indici e vincoli `CHECK`:

1. **`utenti`** (`id`, `username` UNIQUE, `email` UNIQUE, `password_hash` VARCHAR(255), `categoria` ENUM `'50cc'|'100cc'|'150cc'`, `ruolo` ENUM `'user'|'admin'`, `created_at`)
2. **`circuiti`** (`id`, `slug` UNIQUE, `nome` UNIQUE, `ambientazione`, `difficolta` ENUM, `cilindrata`, `lunghezza_m` CHECK 300..5000, `curve` CHECK 4..40, `descrizione`, `immagine`, `mappa_svg`, `attivo`)
3. **`settori_circuito`** (`id`, `circuito_id` FK ON DELETE CASCADE, `ordine` 1..3, `modalita` ENUM `'Classica'|'Antigravità'|'Classica subacquea'|'Antigravità subacquea'|'Deltaplano'`, `percentuale` 5..100, UNIQUE `(circuito_id, ordine)`)
4. **`prenotazioni`** (`id`, `codice` UNIQUE, `utente_id` FK ON DELETE CASCADE, `circuito_id` FK ON DELETE RESTRICT, `data_sessione`, `fascia_oraria`, `num_piloti` CHECK 1..12, `note` TEXT campo libero obbligatorio, `stato` ENUM `'attiva'|'completata'|'annullata'`, `created_at`)
5. **`tempi_giro`** (`id`, `circuito_id` FK ON DELETE CASCADE, `utente_id` FK ON DELETE CASCADE, `data_gara`, `posizione` 1..12, `tempo_ms` INT UNSIGNED per ordinamento SQL e resa `MM:SS.cc`)

### Credenziali di test obbligatorie (DB + pagina 1 della relazione)
- **Utente semplice:** `user` / `user` (ruolo `user`, con sessioni/tempi precaricati; più un secondo account es. `rookie` / `rookie` per testare l'area pilota vuota).
- **Amministratore:** `admin` / `admin` (ruolo `admin`).

---

## 5. Tabella di marcia: 1 Dicembre → 10 Gennaio (6 settimane, partendo dall'HTML)

### Settimana 1 (1 – 7 Dicembre) · HTML5/XML Completo, Semantico, SEO & Accessibile *(PRIORITÀ ATTUALE)*
- Definire lo scheletro condiviso in `src/html/template/` (`head.html`, `header.html`, `footer.html`) con segnaposto per PHP (`<component>...</component>`), `<link rel="preload">` dei font locali, meta SEO (`description`, `keywords`, `og:image`), favicon e menu mobile **degradabile senza JS** (`checkbox` + `nav`).
- Scrivere **tutti i template HTML di pagina e componente** in `src/html/pages/` e `src/html/components/` (partendo dai contenuti già validati del `prototipo/`):
  - pubbliche: `index.html`, `circuiti.html`, `info-circuito.html`, `kart.html`, `mappa-sito.html`,
  - auth & accessi: `accedi.html`, `invito-login.html`,
  - prenotazione & aree personali: `prenota.html`, `area-pilota.html`, `area-pilota-nuovo.html`, `admin.html`, `admin-modifica.html`,
  - errore: `404.html`, `500.html`.
- Applicare su ogni file HTML le regole del corso e di `Edil_Scavi`:
  - **sintassi HTML5/XML rigorosa** (`<br />`, `<img ... />`, `<input ... />`, `required="required"`, `disabled="disabled"`, minuscolo, attributi sempre tra doppi apici);
  - `<span lang="en">` su parole inglesi e `<abbr title="...">` sulle abbreviazioni;
  - ogni campo di form con `<label for="...">`, testo d'aiuto `aria-describedby` e contenitore errore `role="alert"`;
  - tabelle con `<caption>`, `scope="col"`/`"row"` e `data-title`;
  - testi leggibili (indice **Gulpease >= 60**).
- **Traguardo Settimana 1:** tutto l'HTML del sito completato, revisionato tra compagni tramite PR e validato HTML5/XML senza errori.

### Settimana 2 (8 – 14 Dicembre) · CSS3 Puro (Desktop, Mobile, Tema Scuro/Chiaro, Stampa) & Asset
- Portare in `src/img/` le 8 foto originali dei circuiti + 4 render del kart `KA-01` convertiti/ottimizzati in `.webp`/`.png` leggeri, generare il set favicon e scaricare in locale `Barlow Condensed` + `Inter` (`.woff2`) in `src/fonts/`.
- Rifinire tutti i CSS dentro `src/css/` eliminando definitivamente i punti di `revisione_errori_prof.txt`:
  - colore **`:visited` chiaramente visibile anche nella navbar e sui link-pulsanti** (`.btn`, `.btn2`);
  - **`print.css` da zero senza `!important`**, immagini ridotte su carta, contrasto ad alto risparmio inchiostro, niente testo giustificato;
  - contrasti verificati AA/AAA sia in **tema scuro** (default) sia in **tema chiaro**, senza `#000000` e `#ffffff` puri.
- Verificare responsive completo (desktop 1280px, tablet, mobile 360px), griglia verticale circuiti mobile, menu mobile sia CSS-only sia JS.
- **Traguardo Settimana 2:** tutte le schermate montate con HTML + CSS definitivi, stampabili e accessibili al 100% prima del backend.

### Settimana 3 (15 – 21 Dicembre) · Docker (`PHP 8.4` + `MariaDB 11.8`), Database 3NF & Pagine Pubbliche Dinamiche
- Configurare `docker/` (`Dockerfile` PHP 8.4 + Apache + `gd`, `docker-compose.yml` con `mariadb:11.8` e `phpmyadmin`), `sql/schema.sql` e `sql/data.sql`.
- Implementare `src/php/Core/` (`Autoload`, `Database`, `Template`, `PageBuilder`, `Session`, `Validator`), `config.php` e `src/php/View/` (`HeadBuilder`, `HeaderBuilder`, `FooterBuilder` con gestione automatica stato loggato/ospite, breadcrumb e link non circolari).
- Collegare al database le pagine pubbliche (`index.php`, `circuiti.php`, `info-circuito.php`, `kart.php`, `mappa-sito.php`, `404.php`, `500.php`) e attivare l'accesso SSH/SFTP su `tecweb.studenti.math.unipd.it` da casa.
- **Traguardo Settimana 3:** l'ambiente Docker gira con dati reali da MariaDB 11.8 e tutte le pagine pubbliche sono dinamiche.

### Settimana 4 (22 – 28 Dicembre) · Autenticazione, Prenotazioni, Area Pilota & JS (`onblur`/`onsubmit`)
- Implementare `AuthService`, `accedi.php` (login con `password_verify()`, registrazione, rigenerazione sessione), `logout.php` e `invito-login.php` per utenti non loggati.
- Implementare `PrenotazioneService` + `prenota.php` (controllo conflitti fascia oraria, calcolo totale server-side, campo note libero, modifica/annullamento) e `area-pilota.php` (KPI da DB, prenotazioni attive, tempi, stato vuoto).
- Implementare **sticky forms PHP** su tutte le form: in caso di errore lato server, nessun input viene azzerato.
- Scrivere `src/js/app.js`:
  - **zero `.style.*`** (solo classi CSS);
  - validazione `onblur` per ogni singolo campo + blocco garantito di `onsubmit` ad ogni tentativo invalido;
  - cambio tema scuro/chiaro persistente, carosello accessibile e miglioramento menu mobile (`aria-expanded`, `Esc`).
- **Traguardo Settimana 4:** intero flusso utente (registrazione → login → prenotazione → modifica/annulla) funzionante sia con JS attivo sia **con JS disattivato**.

### Settimana 5 (29 Dicembre – 4 Gennaio) · Area Admin CRUD, Upload Sicuri, Test Total Validator/NVDA & Deploy UniPD
- Implementare `admin.php` e `admin-modifica.php` (accesso protetto ai soli `admin`): CRUD circuiti e settori (somma percentuali = 100% lato JS e PHP), `UploadService.php` (controllo MIME `finfo`, whitelist `.jpg`/`.png`/`.webp`/`.svg`, limite 2 MB, salvataggio in `src/uploads/`), filtro e gestione prenotazioni.
- **Test completo senza JavaScript** su ogni singolo form e pagina CRUD.
- Validazione con **Total Validator** (anche sulle pagine autenticate, usando il metodo dei cookie/sessione della guida in `riferimenti/`) + **WAVE** + test tastiera + lettura con **NVDA** + prova stampa reale (`Ctrl+P`).
- **Primo deploy su `tecweb.studenti.math.unipd.it`:** upload `src/` via SFTP, import SQL via phpMyAdmin remoto (con tunnel SSH), creazione `config.local.php`, adattamento `.htaccess` (`/nome_login/404.php`), test permessi upload e link relativi.
- **Traguardo Settimana 5:** sito completo online sul server UniPD con 0 errori di validazione.

### Settimana 6 (5 – 10 Gennaio) · Audit Finale, Relazione PDF & Pacchetto Moodle
- Rieseguire controlli finali su sito live UniPD (inclusi `user`/`user`, `admin`/`admin`, 404/500, tema chiaro/scuro, mobile e stampa) e rilanciare Total Validator dopo ogni ultima modifica.
- Scrivere `docs/relazione.pdf`:
  - **Pagina 1 obbligatoria:** titolo, URL pubblico su `tecweb.studenti.math.unipd.it`, email referente del gruppo, credenziali **`user`/`user`** e **`admin`/`admin`**.
  - Contenuto completo: analisi target utenti, possibili query sui motori di ricerca e azioni SEO intraprese per il ranking (richiesta esplicita delle regole Moodle!), architettura software, schema DB 3NF, scelte grafiche e di accessibilità (WCAG, contrasti, Gulpease, NVDA, stampa, asset originali), test effettuati, divisione dettagliata del lavoro tra i 4 membri.
- Preparare lo ZIP di consegna (file di `src/`, dump MariaDB aggiornato `schema.sql` + `data.sql`, `relazione.pdf`), verificando che non ci siano password reali o file superflui.
- **Traguardo (10 Gennaio):** tutto congelato, verificato online e pronto per l'upload su Moodle con largo anticipo.

---

## 6. Guida pratica per QUESTA SETTIMANA (Settimana 1 · HTML in 4 persone)

Per evitare conflitti su Git e lavorare veloci questa settimana, fissate **prima insieme** i file condivisi in `src/html/template/`, poi ciascuno cura il proprio blocco di pagine e apre una Pull Request:

| Membro | File HTML assegnati questa settimana | Attenzioni specifiche sul proprio blocco |
|---|---|---|
| **Persona 1** | `template/head.html`, `template/header.html`, `template/footer.html` + `pages/accedi.html`, `pages/invito-login.html` | Meta SEO completi, preload font, menu mobile checkbox+nav senza JS, zero link circolari nel footer, form login/registrazione con `aria-describedby` e `required="required"`. |
| **Persona 2** | `pages/index.html`, `pages/circuiti.html`, `pages/info-circuito.html`, `pages/kart.html`, `components/card_circuito.html` | `<span lang="en">` su termini inglesi (`Go-kart`, `arcade`, `Master`), `<abbr>`, `caption`/`scope`/`data-title` sulla tabella tempi, `alt` descrittivi e `width`/`height` su tutte le immagini. |
| **Persona 3** | `pages/prenota.html`, `pages/area-pilota.html`, `pages/area-pilota-nuovo.html`, `components/row_prenotazione.html` | `<fieldset>`/`<legend>` per fasce orarie, campo libero `<textarea>` note per lo staff, tabelle accessibili su area pilota, link chiari tra stato popolato e stato vuoto. |
| **Persona 4** | `pages/admin.html`, `pages/admin-modifica.html`, `pages/mappa-sito.html`, `pages/404.html`, `pages/500.html` | `<fieldset>` settori admin con etichette accessibili, `accept` corretti su `<input type="file">`, breadcrumb coerente, verifica finale XML + Total Validator su **tutti** i file HTML della settimana. |

### Checklist rapida HTML prima di fare PR su GitHub
- [ ] Tutti i tag vuoti chiusi in stile XML (`<meta ... />`, `<link ... />`, `<img ... />`, `<br />`, `<input ... />`) e attributi booleani estesi (`required="required"`, `disabled="disabled"`, `checked="checked"`, `selected="selected"`).
- [ ] Un solo `<h1>` per pagina e gerarchia intestazioni senza salti (`h1` → `h2` → `h3`).
- [ ] Ogni termine inglese marcato `<span lang="en">...</span>` e abbreviazioni con `<abbr title="...">...</abbr>`.
- [ ] Ogni input collegato a `<label for="...">`, eventuali suggerimenti/errori via `aria-describedby`, messaggi errore con `role="alert"`.
- [ ] Ogni tabella con `<caption>`, `<th scope="col|row">` e attributi `data-title` sulle celle.
- [ ] Presente il `<nav aria-label="Percorso di navigazione">` (breadcrumb) su tutte le pagine secondarie, nessun link punta alla pagina corrente.

---

## 7. Checklist finale anti-errori prof (da spuntare entro il 10 Gennaio)

- [ ] **HTML5 / XML rigoroso:** ogni pagina (anche dietro login) passa **Total Validator** con 0 errori.
- [ ] **Degradazione senza JS:** menu mobile, login, registrazione, prenotazione e tutto il CRUD admin funzionano anche con JS disabilitato.
- [ ] **Doppia validazione + Sticky forms:** JS valida `onblur` + `onsubmit` bloccando sempre gli errori; PHP ri-valida e mantiene tutti i valori nei campi.
- [ ] **Zero `.style` in JS:** nessuna modifica inline via `element.style.*`; solo classi CSS.
- [ ] **Stampa (`print.css`):** scritto da zero, **zero `!important`**, immagini ridotte su carta, nessun testo giustificato.
- [ ] **Link & `:visited`:** zero link rotti o circolari; colore `:visited` chiaramente distinguibile anche in navbar e bottoni-link.
- [ ] **Accessibilità WCAG 2.1 AA/AAA & NVDA:** skip link funzionante, `lang="en"`, contrasti OK in tema scuro e chiaro, tastiera + NVDA testati.
- [ ] **SEO & Relazione:** analisi target, query motori di ricerca, ranking SEO + pagina 1 con URL live, email referente e credenziali **`user`/`user`** e **`admin`/`admin`**.
- [ ] **Originalità risorse:** zero nomi, loghi, personaggi o testi riconducibili a Mario Kart / Nintendo.
