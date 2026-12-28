# Divisione del lavoro — Kart Arena

Consegna: **10 gennaio 2027**. Tabelle e funzioni sono descritte in [`DATABASE.md`](DATABASE.md).

Il lavoro si divide **per funzionalità**: ognuno scrive sia le funzioni PHP sia le pagine della sua parte. Così nessuno resta fermo ad aspettare le funzioni di un altro, e chi scrive una funzione sa già cosa serve alla pagina che la usa.

L'unica cosa che va fatta prima di tutto è il database: le funzioni dipendono dalle tabelle.

---

## Fase 1 — Fondamenta (fino al 21 dicembre)

| Persona | Compito |
|---|---|
| **P1** | `sql/schema.sql` e `sql/data.sql` |
| **P2** | connessione al database (`db()`, `dbSelect()`, `dbSelectUno()`, `dbEsegui()`, `dbUltimoId()`, `dbTransazione()`), `config.php`, funzioni di sessione (`avviaSessione()`, `login()`, `logout()`, `utenteCorrente()`, `richiediLogin()`, `richiediAdmin()`); poi CSS |
| **P3** | CSS: base, header, footer, pagine pubbliche (`desktop.css`, `mobile.css`) |
| **P4** | CSS: form, aree riservate, stampa (`print.css`) |

Prima di chiudere la fase, **tutti insieme**: confermare nomi e parametri delle funzioni di `DATABASE.md`. Da quel momento non si cambiano senza avvisare gli altri.

---

## Fase 2 — Funzionalità (22–28 dicembre)

| Persona | Parte | Funzioni | Pagine |
|---|---|---|---|
| **P1** | Circuiti | `getCircuiti`, `getCircuitoPerSlug`, `getSettori`, `getRecord`, `getMiglioriTempi` | `circuiti.php`, `info-circuito.php` |
| **P2** | Utenti | `verificaCredenziali`, `esisteUsername`, `esisteEmail`, `creaUtente`, `getUtente`, `getPrenotazioniUtente`, `annullaPrenotazione`, `getTempiUtente`, `getStatisticheUtente` | `accedi.php`, `registrati.php`, `logout.php`, `area-utente.php` |
| **P3** | Prenotazione | `getPostiOccupati`, `creaPrenotazione` | `prenota.php`, `turni-disponibili.php`, JavaScript di turni e totale |
| **P4** | Gestione admin | `getPrenotazioniAdmin`, `contaPrenotazioniAdmin`, `getRiepilogoOggi`, `getPrenotazione`, `getPartecipanti`, `salvaPartecipanti`, `cercaPilota`, `segnaNonPresentata`, `eliminaPrenotazione` | `area-admin.php` (prenotazioni), `admin-piloti.php`, `verifica-pilota.php` |

La parte di P1 è la più leggera perché P1 ha già il database; quella di P4 è la più pesante.

---

## Fase 3 — Completamento (29 dicembre – 4 gennaio)

| Persona | Parte | Compito | Issue |
|---|---|---|---|
| **P1** | Gestione circuiti | `esisteSlug`, `creaCircuito`, `disattivaCircuito`; `nuovo-circuito.php` con upload di foto e mappa, disattivazione da `area-admin.php` | #13 |
| **P2** | Server | `.htaccess` con le pagine di errore, **primo caricamento sul server UniPD** (database, permessi, percorsi, upload) | #16, #17 |
| **P3** | JavaScript | tema chiaro/scuro, controlli dei form prima dell'invio | #14 |
| **P4** | Home e mappa del sito | contenuto di `index.html`, nuova pagina `mappa-sito.php` | #15 |

- `.htaccess`, JavaScript, Home e mappa del sito non dipendono da altri: si possono iniziare subito.
- La gestione dei circuiti richiede il database e la pagina `nuovo-circuito`.
- Il caricamento sul server si fa quando database, connessione e sessione sono su `main`: `.htaccess`, permessi e percorsi lì si comportano diversamente da Docker.
- P4 ha la parte più leggera perché nella fase 2 ha la più pesante.

---

## Fase 4 — Chiusura (5–10 gennaio)

| Persona | Parte | Compito | Issue |
|---|---|---|---|
| **P1** | Relazione e consegna | raccoglie i testi di tutti nella relazione PDF, prepara il pacchetto per Moodle | #21 |
| **P2** | Prova completa sul server | registrazione → accesso → prenotazione → annullamento; lato admin: assegnazione piloti e gestione circuiti | #20 |
| **P3** | Validazione | HTML con 0 errori su tutte le pagine, anche quelle riservate | #18 |
| **P4** | Accessibilità | contrasti nei due temi, testi alternativi, form, prova con lettore di schermo | #19 |

- Chi trova un errore lo segnala a chi ha scritto la pagina, che lo corregge.
- Ognuno scrive la parte di relazione sul proprio lavoro e la consegna a P1 **entro il 7 gennaio**.
- Dal 9 gennaio si correggono solo gli errori. Dopo ogni correzione si rivalida la pagina e si ricarica sul server.

---

## Regole per lavorare in parallelo

### Un file di funzioni per persona

```text
src/php/
├── db.php                  ← P2 (connessione)
├── sessione.php            ← P2
└── funzioni/
    ├── circuiti.php        ← P1
    ├── utenti.php          ← P2
    ├── prenotazioni.php    ← P3
    └── admin.php           ← P4
```

Ognuno modifica solo il proprio file, così su Git non ci sono conflitti.

### Pagina prima della funzione

Se serve una funzione di un altro che non è ancora pronta, si scrive temporaneamente con lo stesso nome concordato e dati finti:

```php
function getCircuiti(bool $soloAttivi = true): array {
    return [['slug' => 'laguna-corallina', 'nome' => 'Laguna Corallina']];
}
```

Quando arriva la funzione vera si toglie quella finta; la pagina non va cambiata.

### Branch

Un branch per ogni parte (es. `feat/circuiti`, `feat/utenti`, `feat/prenotazione`, `feat/admin`), unito a `main` con una Pull Request.
