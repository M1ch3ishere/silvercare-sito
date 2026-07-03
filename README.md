# SilverCare — Sito e gestionale per assistenza anziani

Progetto finale di diploma (5° anno) — sviluppo individuale, dall'ideazione alla pubblicazione online.

## Descrizione
SilverCare è un sito web con area gestionale per un'ipotetica azienda di assistenza
domiciliare per anziani. Oltre alle pagine informative pubbliche, include un'area
riservata per i clienti e un pannello di amministrazione per gestire prenotazioni,
fatture e comunicazioni.

## Funzionalità

**Sito pubblico**
- Home, Chi siamo, Servizi, Contatti
- Registrazione e login utenti

**Area clienti** (previo login)
- Dashboard personale
- Gestione prenotazioni
- Consultazione fatture
- Modifica profilo

**Area amministrazione** (previo login)
- Dashboard con panoramica generale
- Gestione clienti
- Gestione prenotazioni e fatture
- Messaggi
- Report

## Tecnologie
- PHP (back-end, gestione sessioni e autenticazione)
- MySQL (database, tramite mysqli)
- HTML, CSS (front-end)

## Demo online
🔗 [m1ch3ishere.altervista.org](https://m1ch3ishere.altervista.org)

## Come avviarlo in locale
1. Copiare i file in una cartella del server locale (es. tramite XAMPP, dentro `htdocs/`).
2. Creare un database MySQL con le tabelle usate dal progetto: `utenti`, `prenotazioni`,
   `fatture`, `servizi`, `messaggi_clienti`.
3. Aprire `config/database.php` e inserire le proprie credenziali del database
   (nel file sono presenti solo valori segnaposto, da sostituire).
4. Avviare Apache e MySQL, quindi visitare `http://localhost/SilverCare_altervista/`.

## Autore
Michelangelo Castaldo — [github.com/M1ch3ishere](https://github.com/M1ch3ishere)
