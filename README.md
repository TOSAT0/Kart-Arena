# Kart Arena

Progetto per il corso di **Tecnologie Web** — Università degli Studi di Padova.

## Panoramica
Applicazione web per il kartodromo tematico **Kart Arena**:
- **8 circuiti** originali con scheda tecnica, planimetria, settori di guida e classifica tempi.
- **Telaio KA-01** con 4 assetti automatici (Pista Classica, Antigravità, Subacquea, Deltaplano).
- **Prenotazione sessioni** online con validazione client-side (JS) e server-side (PHP) + gestione conflitti di fascia oraria.
- **Area pilota** e **Area amministrazione** con operazioni CRUD complete su circuiti e prenotazioni.
- **Accessibilità WCAG 2.1 AA/AAA**, versione responsive mobile/desktop, cambio tema scuro/chiaro e foglio di stampa dedicato.

## Stack target (allineato al server UniPD)
- **Backend:** PHP 8.4 (Apache)
- **Database:** MariaDB 11.8 (schema normalizzato in 3NF)
- **Frontend:** HTML5 (sintassi XML), CSS3 puro (Flexbox/Grid), JavaScript vanilla

## Struttura prevista
```text
progetto/
├── database/          # Schema SQL (3NF) e dati di popolamento
├── docs/              # Relazione tecnica e documentazione
├── src/               # Document root del sito (PHP, template HTML, CSS, JS, img, fonts)
├── Dockerfile         # Immagine PHP 8.4 + Apache
└── docker-compose.yml # Stack locale (web + MariaDB 11.8 + phpMyAdmin)
```

## Workflow Git per il team
- `main`: branch stabile sempre funzionante.
- Per ogni funzionalità/pagina aprire un branch dedicato (es. `feat/db-schema`, `feat/auth`, `feat/admin`) e fare merge tramite Pull Request.
- Non committare credenziali locali (`.env`, `config.local.php`) né la cartella `riferimenti/` / `prototipo/` che restano fuori dal repository.

https://claude.ai/artifact/1WUM2qQurSM9AgYyUfYqye#page-03174c151310
