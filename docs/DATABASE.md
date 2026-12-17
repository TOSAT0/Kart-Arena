# Database e funzioni PHP — Kart Arena

Tabelle e funzioni ricavate da quello che mostrano le pagine (`src/html/pages/`), dai form e da `circuiti-dati.xlsx`.
Database: **MariaDB 11.8**, codifica `utf8mb4`, schema in **3NF**.

Rispetto a `PIANO_PROGETTO.md` cambia una cosa: la tabella `tempi_giro` è sostituita da `partecipanti`, perché `admin-piloti` assegna un nome a ogni posto della prenotazione (anche a ospiti senza account) e `area-utente` mostra il "nome in pista" e le gare prenotate da altri.

---

## Decisioni ancora aperte

1. **Il Deltaplano è un tipo di settore?**
   `circuiti-dati.xlsx` dice di no ("Il deltaplano è un extra e non conta come settore"; tipi di settore: Classica, Antigravità, Classica subacquea, Antigravità subacquea). Il form di `area-admin.html` e `PIANO_PROGETTO.md` lo prevedono invece tra le modalità. Se si segue il file Excel, `settori.modalita` ha 4 valori e Deltaplano va tolto dal form e dal piano.
2. **`circuiti-dati.xlsx` è nella cartella pubblica del sito** (`src/img/circuiti/`) e contiene la colonna "Nome originale (solo uso interno)", che il file stesso dice di togliere prima di pubblicare. Va spostato fuori da `src/` (ad esempio in `database/`).
3. **Note della prenotazione:** il piano le dice obbligatorie, il form di `prenota.html` facoltative. Qui si segue il form (`NULL`).
4. **Funzioni o classi:** le funzioni sotto sono scritte come funzioni semplici. Con la struttura a classi del piano diventano metodi (`CircuitoService::getCircuiti()` …) senza cambiare la sostanza.

---

## Tabelle

### 1. `utenti`

| Attributo | Tipo | Vincoli | Note |
|---|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `username` | VARCHAR(20) | UNIQUE, NOT NULL | 3–20 caratteri: lettere, numeri e `_` |
| `email` | VARCHAR(254) | UNIQUE, NOT NULL | |
| `password_hash` | VARCHAR(255) | NOT NULL | risultato di `password_hash()`, mai la password in chiaro |
| `ruolo` | ENUM('user','admin') | NOT NULL, DEFAULT 'user' | |
| `categoria` | ENUM('50cc','100cc','150cc') | NULL | scelta in registrazione; NULL per l'admin |
| `codice_pilota` | CHAR(6) | UNIQUE, NOT NULL | da comunicare allo staff per collegare i tempi |
| `creato_il` | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | |

### 2. `circuiti`

| Attributo | Tipo | Vincoli | Note |
|---|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `slug` | VARCHAR(80) | UNIQUE, NOT NULL | negli indirizzi (`?circuito=laguna-corallina`) e nei nomi delle immagini |
| `nome` | VARCHAR(80) | UNIQUE, NOT NULL | |
| `ambientazione` | VARCHAR(120) | NOT NULL | il "sottotitolo" del form admin |
| `descrizione` | TEXT | NOT NULL | max 1000 caratteri (controllo nel PHP) |
| `difficolta` | ENUM('Base','Intermedia','Avanzata','Master') | NOT NULL | |
| `lunghezza_m` | SMALLINT UNSIGNED | NOT NULL, CHECK 300–5000 | |
| `curve` | TINYINT UNSIGNED | NOT NULL, CHECK 4–40 | |
| `immagine` | VARCHAR(255) | NOT NULL | percorso della foto (webp, jpg o png) |
| `alt_immagine` | VARCHAR(100) | NOT NULL | testo alternativo della foto |
| `mappa` | VARCHAR(255) | NOT NULL | percorso della mappa del tracciato |
| `attivo` | BOOLEAN | NOT NULL, DEFAULT 1 | per togliere dal catalogo un circuito che ha già prenotazioni |

Dati **non salvati** perché ricavabili (salvarli violerebbe la 3NF):
- **cilindrata**, che dipende dalla difficoltà: Base → 50cc, Intermedia → 100cc, Avanzata → 150cc, Master → 150cc+;
- **velocità media** del livello e **lunghezza dei settori** (percentuale × lunghezza), presenti nel file Excel.

### 3. `settori`

| Attributo | Tipo | Vincoli |
|---|---|---|
| `circuito_id` | INT UNSIGNED | FK → `circuiti.id`, ON DELETE CASCADE |
| `ordine` | TINYINT UNSIGNED | NOT NULL, CHECK 1–3 |
| `modalita` | ENUM('Classica','Antigravità','Classica subacquea','Antigravità subacquea') | NOT NULL (vedi decisione 1) |
| `percentuale` | TINYINT UNSIGNED | NOT NULL, CHECK 1–100 |

- Chiave primaria: `(circuito_id, ordine)`.
- La somma delle percentuali di un circuito deve essere 100: non si può imporre con un CHECK (riguarda più righe), la controlla il PHP.

### 4. `prenotazioni`

| Attributo | Tipo | Vincoli | Note |
|---|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `codice` | CHAR(8) | UNIQUE, NOT NULL | mostrato all'admin, `admin-piloti.php?codice=…` |
| `utente_id` | INT UNSIGNED | FK → `utenti.id`, ON DELETE CASCADE | il referente (utente collegato) |
| `circuito_id` | INT UNSIGNED | FK → `circuiti.id`, ON DELETE RESTRICT | |
| `data_sessione` | DATE | NOT NULL | |
| `turno` | TIME | NOT NULL, CHECK tra 18:00 e 22:30 | ora di inizio (ogni mezz'ora) |
| `num_piloti` | TINYINT UNSIGNED | NOT NULL, CHECK 1–12 | |
| `note` | VARCHAR(500) | NULL | |
| `stato` | ENUM('attiva','annullata','non_presentata') | NOT NULL, DEFAULT 'attiva' | |
| `creata_il` | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | |

- Indice su `(circuito_id, data_sessione, turno)` per contare i posti occupati.
- Si salvano solo gli stati decisi da una persona. "Prenotata", "Piloti assegnati" e "Conclusa" si **calcolano** da data, turno e numero di partecipanti con nome.
- Il totale (25 € × piloti) si calcola, non si salva.
- Massimo 12 piloti per turno sullo stesso circuito: lo controlla il PHP al momento della prenotazione.
- Chiusura il lunedì e date passate: controllo nel PHP.

### 5. `partecipanti`

| Attributo | Tipo | Vincoli | Note |
|---|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT | |
| `prenotazione_id` | INT UNSIGNED | FK → `prenotazioni.id`, ON DELETE CASCADE | |
| `numero_posto` | TINYINT UNSIGNED | NOT NULL, CHECK 1–12 | UNIQUE insieme a `prenotazione_id` |
| `nome_in_pista` | VARCHAR(30) | NOT NULL | anche per ospiti senza account |
| `utente_id` | INT UNSIGNED | NULL, FK → `utenti.id`, ON DELETE SET NULL | account collegato, se c'è |
| `posizione` | TINYINT UNSIGNED | NULL, CHECK 1–12 | inserita a fine gara |
| `giro_veloce_ms` | INT UNSIGNED | NULL | millesimi di secondo (62110 = 1:02.11) |

Da questa tabella si ricavano: classifica e record di `info-circuito`, tempi e statistiche di `area-utente`, contatori "posti con nome / con account / solo nome" di `admin-piloti`.

### Dati iniziali (`sql/data.sql`)

- Utenti di prova: `user`/`user`, `admin`/`admin`, `rookie`/`rookie` (password salvate con `password_hash`).
- Gli 8 circuiti e i 18 settori di `circuiti-dati.xlsx`.
- Prenotazioni passate con partecipanti e tempi; i giri migliori devono ricreare i record del file Excel (es. 1:02.11 su Circuito Otto Volante).

---

## Funzioni

### Connessione

| Funzione | Cosa fa |
|---|---|
| `db(): mysqli` | apre la connessione una sola volta e la riusa (credenziali da `getenv` / `config.php`, `utf8mb4`, errori come eccezioni) |
| `dbSelect(string $sql, string $tipi = '', array $parametri = []): array` | SELECT con prepared statement, restituisce tutte le righe |
| `dbSelectUno(string $sql, string $tipi = '', array $parametri = []): ?array` | come sopra, una sola riga o `null` |
| `dbEsegui(string $sql, string $tipi = '', array $parametri = []): int` | INSERT / UPDATE / DELETE, restituisce le righe toccate |
| `dbUltimoId(): int` | id dell'ultima INSERT |
| `dbTransazione(callable $fn): mixed` | esegue più query insieme: o tutte o nessuna |

Tutte le altre funzioni passano da queste, così i prepared statements sono scritti una volta sola.

### Utenti e accesso

| Funzione | Pagina |
|---|---|
| `verificaCredenziali(string $username, string $password): ?array` | accedi (usa `password_verify`) |
| `esisteUsername(string $username): bool` | registrati |
| `esisteEmail(string $email): bool` | registrati |
| `creaUtente(string $username, string $email, string $password, string $categoria): int` | registrati (cripta la password, genera il codice pilota) |
| `getUtente(int $id): ?array` | area-utente |
| `cercaPilota(string $testo): ?array` | admin-piloti (cerca per username o codice pilota) |

### Circuiti

| Funzione | Pagina |
|---|---|
| `getCircuiti(bool $soloAttivi = true): array` | circuiti, select di prenota e del filtro admin, tabella admin |
| `getCircuitoPerSlug(string $slug): ?array` | info-circuito (`null` → pagina 404) |
| `getSettori(int $circuitoId): array` | info-circuito, tabella admin |
| `getRecord(int $circuitoId): ?array` | info-circuito, schede di circuiti |
| `getMiglioriTempi(int $circuitoId, int $limite = 10): array` | info-circuito |
| `esisteSlug(string $slug): bool` | area-admin |
| `creaCircuito(array $dati, array $settori): int` | area-admin (in transazione: circuito + settori) |
| `disattivaCircuito(int $id): void` | area-admin, "Elimina" |

### Prenotazioni

| Funzione | Pagina |
|---|---|
| `getPostiOccupati(int $circuitoId, string $data): array` | prenota (turni liberi per il JavaScript) |
| `creaPrenotazione(int $utenteId, int $circuitoId, string $data, string $turno, int $piloti, ?string $note): string` | prenota (ricontrolla i posti in transazione, restituisce il codice) |
| `getPrenotazioniUtente(int $utenteId, string $tipo): array` | area-utente (`'attive'` o `'storico'`) |
| `annullaPrenotazione(string $codice, int $utenteId): bool` | area-utente (solo le proprie e future) |
| `getPrenotazioniAdmin(array $filtri, int $pagina, int $perPagina): array` | area-admin, tabella con filtri |
| `contaPrenotazioniAdmin(array $filtri): int` | area-admin, paginazione |
| `getRiepilogoOggi(): array` | area-admin (sessioni e posti di oggi) |
| `getPrenotazione(string $codice): ?array` | admin-piloti, riepilogo |
| `segnaNonPresentata(string $codice): void` | admin-piloti |
| `eliminaPrenotazione(string $codice): void` | admin-piloti, area-admin |

### Partecipanti e tempi

| Funzione | Pagina |
|---|---|
| `getPartecipanti(int $prenotazioneId): array` | admin-piloti |
| `salvaPartecipanti(int $prenotazioneId, array $posti): void` | admin-piloti (in transazione) |
| `getTempiUtente(int $utenteId, int $pagina, int $perPagina): array` | area-utente, "Sessioni e tempi" |
| `getStatisticheUtente(int $utenteId): array` | area-utente, "Riepilogo stagione" |

### Funzioni senza database (usate da tutti)

- Sessione e permessi: `avviaSessione()`, `login(array $utente)`, `logout()`, `utenteCorrente(): ?array`, `richiediLogin()`, `richiediAdmin()`.
- Conversioni: `statoPrenotazione(array $prenotazione, int $assegnati): string`, `cilindrata(string $difficolta): string`, `formattaTempo(int $ms): string` (62110 → "1:02.11").

### Pagine di supporto per il JavaScript (rispondono in JSON)

- `turni-disponibili.php?circuito=…&data=…` → usa `getPostiOccupati()`.
- `verifica-pilota.php?q=…` → usa `cercaPilota()`.
