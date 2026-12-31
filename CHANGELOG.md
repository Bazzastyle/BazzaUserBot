🇮🇹 Italiano · [🇬🇧 English](CHANGELOG.en.md)

# Changelog

Formato basato su [Keep a Changelog](https://keepachangelog.com/it/1.1.0/); le versioni seguono la politica descritta
in [VERSIONING.md](VERSIONING.md).

## [Non rilasciato]

## [1.5.1] - 2026-12-31

### Aggiunto
- Sito web della documentazione (`site/`, italiano e inglese) pubblicato su GitHub Pages dal workflow `pages.yml`, che prima controlla che `docs/` sia allineata ai testi del sito (`python3 site/to-docs.py`) e che i link interni siano validi. `site/` non è nel pacchetto distribuito da Composer.
- Documentazione dettagliata in italiano (`docs/`) e inglese (`docs/en/`): installazione e primo avvio, configurazione, routing ed eventi, API MTProto tipizzata, esecuzione continua con systemd, riferimento delle classi, test e sicurezza. Nel README la sezione «Documentazione». Nessuna modifica al codice.

## [1.5.0] - 2026-12-30

### Aggiunto
- `UserBot::run()` termina in modo pulito (codice di uscita 0, riga nel log) quando il processo riceve SIGINT, SIGTERM o SIGQUIT, ad esempio con `systemctl stop`: prima finiva con un errore fatale `SignalException` e `status=1/FAILURE`. Qualsiasi altro errore viene rilanciato.
- Workflow `regenerate-tl.yml`: ogni lunedì verifica se `src/Tl` è ancora allineato al MadelineProto più recente consentito dal vincolo; se il codice è cambiato rigenera `src/Tl` con le descrizioni, alza il vincolo `danog/madelineproto`, aggiorna layer e numeri nei README (`tools/update-tl-readme.php`), esegue test e PHPStan e apre una pull request (in bozza se qualcosa fallisce). Restano manuali: revisione, CHANGELOG, merge e tag.

### Modificato
- Copertura al 100% (righe): la CI ora richiede il 100% invece del 95%. Fuori dal conteggio restano solo le righe che aprono una vera sessione Telegram (`run()`, `login()`) e un ramo di errore di I/O di `file()` non raggiungibile; sono segnati con `@codeCoverageIgnore` e un commento.
- Mutation score al 100% sul codice coperto (soglia in CI 98%). I mutanti equivalenti, cioè che non cambiano il comportamento, sono marcati nel codice con `@infection-ignore-all` e il motivo; gli altri sono uccisi da test nuovi (ordine dei prefissi, ripetizioni, tipo `null` dei parametri SQL, impostazioni `DB_*`, slash finale della cartella base).
- `AdminList` tiene gli id in una lista di interi senza ripetizioni (comportamento invariato) e `fromConfig()` si affida al costruttore per spazi e voci vuote.

## [1.4.3] - 2026-12-30

### Aggiunto
- Workflow `release.yml`: a ogni tag `X.Y.Z` pubblica la Release GitHub con le note prese da `CHANGELOG.md` e `CHANGELOG.en.md` (fallisce senza pubblicare nulla se manca la sezione della versione). Serve alle "Immutable releases", che proteggono solo le Release e non i tag semplici.

### Modificato
- `tools/generate-tl.php` riorganizzato: lo script lungo è diventato un punto d'ingresso piccolo più cinque file in `tools/tl/` (schema, documentazione, nomi, costruttori, metodi), fatti di funzioni brevi. Il codice generato è identico byte per byte (verificato su tutti i 2567 file con le descrizioni).
- `.qlty/qlty.toml`: la regola "troppi parametri" è ignorata solo per il costruttore pubblico di `UserBot`, che non si può cambiare senza rompere la API.

## [1.4.2] - 2026-12-30

### Aggiunto
- La CI invia la copertura a Codecov e a Qlty (secret `CODECOV_TOKEN` e `QLTY_COVERAGE_TOKEN`) e conserva `clover.xml` come artefatto.
- `.qlty/qlty.toml`: esclude il codice generato (`src/Tl/`) dall'analisi di Qlty.
- Badge nei README (CI, copertura, Qlty, Stryker, Plumb, PHPStan, Packagist, MadelineProto).

## [1.4.1] - 2026-12-30

### Aggiunto
- Mutation testing con Infection (`infection.json5`, `composer mutation`) e workflow `mutation.yml` (ogni lunedì e a richiesta, soglia MSI 92%, report opzionale sulla dashboard Stryker). Misura attuale: 95% di MSI sul codice coperto.
- 26 test nuovi, scritti per i mutanti sopravvissuti: whitelist degli admin, `OwnerOnlyMiddleware`, apici e file mancanti in `.env`, formato delle righe di log e prefissi dei file ruotati, permessi delle cartelle, ordine dei middleware, prefissi dei comandi, transazioni su file.

## [1.4.0] - 2026-12-30

### Aggiunto
- `README.en.md`: README in inglese, con selettore di lingua.
- `tools/check-tl.php` (`composer check-tl`): verifica offline che `src/Tl/` coincida con lo schema TL del MadelineProto installato; gira in CI e fa fallire il job se non è allineato.
- `tools/generate-tl.php --out=<cartella>`: scrive in una cartella diversa da `src/Tl/`.

### Modificato
- `src/Tl/` rigenerato al **layer 239** (era 234): 120 file nuovi (tra cui `Api\Agent`, `Api\Feed`), 34 aggiornati, nessuno rimosso. Ora 709 tipi, 1827 costruttori, 915 metodi.
- `danog/madelineproto` richiesto `^8.27.1` (la versione con il layer 239). Chi ha ancora 8.23.x deve aggiornare MadelineProto.

## [1.3.3] - 2026-12-30

### Aggiunto
- Licenza MIT (`LICENSE`); `composer.json` passa da "proprietary" a "MIT".
- `CHANGELOG.md` / `CHANGELOG.en.md`, `VERSIONING.md` / `VERSIONING.en.md` e `SECURITY.md` (italiano e inglese).
- `.github/dependabot.yml`: aggiorna le azioni GitHub e i vincoli Composer, con 7 giorni di attesa su ogni nuova release.

### Modificato
- L'archivio di distribuzione (`composer require`) non contiene più test, strumenti e configurazione CI (`.gitattributes`).
- README: il link a BazzaBot punta al repository su GitHub invece che a un percorso relativo che non funzionava.

## [1.3.2] - 2026-12-30

### Aggiunto
- CI su GitHub Actions (`.github/workflows/tests.yml`, azioni fissate su SHA): test su PHP 8.2–8.5, PHPStan livello 8 e
  controllo di copertura (soglia 95%).
- 70 test nuovi (da 27 a 97): `Update` (tutti i tipi di evento nativi), `Context`, `UserBot`, `EventBridge`, `Env`,
  `Config`, `AdminList`, `Connection`, `DriverDetector` e `LogSupport`. Copertura delle istruzioni da circa 54% a circa 97%
  (`UserBot::run()` e `login()` aprono una sessione reale e non sono coperti).
- `phpstan.neon`, `tools/check-coverage.php`, script Composer (`test`, `analyse`, `test:coverage`, `check-coverage`) e
  `<source>` in `phpunit.xml.dist`.

### Modificato
- Annotazioni di tipo in `Context`, `Router` e `Update`, senza cambiare il comportamento.

## [1.3.1] - 2026-12-29

### Corretto
- Il tag `1.3.0` era stato messo su un commit (`c8c2830`) fuori dalla storia di `master`: conteneva la rotazione dei
  log ma **non** le classi TL tipizzate della 1.2.0 (`src/Tl/`, `Context::tl()`), e `^1.0` risolveva proprio a quella.
  La 1.3.1 è la punta di `master`: ha tutto quello che avevano la 1.2.0 e la 1.3.0. Chi ha installato la 1.3.0 passa alla
  1.3.1; il tag `1.3.0` resta com'è, perché è già pubblico.

## [1.3.0] - 2026-12-29

### Aggiunto
- Rotazione giornaliera dei log: le righe del giorno vanno in `userbot-AAAA-MM-GG.log` e i file più vecchi di
  `LOG_RETENTION_DAYS` giorni (oggi compreso, default 7) vengono cancellati; con 0 resta un solo file che cresce.

> Attenzione: il tag `1.3.0` non contiene la parte TL, vedi la 1.3.1. Usa la 1.3.1 o successive.

## [1.2.0] - 2026-11-29

### Aggiunto
- Tipi e metodi TL tipizzati, generati da MadelineProto (layer 234) con `tools/generate-tl.php`: `Tl\Type`,
  `Tl\Constructor`, `Tl\Api` e `Context::tl()`, con risposte tipizzate e descrizioni dalla documentazione di
  MadelineProto. Da rigenerare dopo ogni aggiornamento di MadelineProto.

## [1.1.2] - 2026-11-29

### Corretto
- `OwnerOnlyMiddleware`: i messaggi di servizio (per esempio "X è entrato") passano sempre.

## [1.1.1] - 2026-11-29

### Corretto
- Esempio systemd: le direttive `StartLimit*` vanno nella sezione `[Unit]`.

## [1.1.0] - 2026-11-29

### Aggiunto
- Eventi diversi dai messaggi instradabili con `Router::onUpdateType()`: cancellazioni, messaggi fissati, scrittura in
  corso, stato online, partecipanti e richieste di ingresso. Quelli che nessuno ha richiesto vengono scartati subito.
- Esempio di unità systemd (`systemd/bazzauserbot.service.example`).

## [1.0] - 2026-11-29

### Aggiunto
- Primo rilascio: userbot Telegram sopra MadelineProto con API in stile BazzaBot (`UserBot::fromEnvFile`, `Router` con
  comandi, regex, tipi di update, testo e fallback, middleware a cipolla, `Context`), configurazione da `.env`,
  database PDO opzionale, logger PSR-3 e `OwnerOnlyMiddleware`.

[Non rilasciato]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.3.3...HEAD
[1.3.3]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.3.2...1.3.3
[1.3.2]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.3.1...1.3.2
[1.3.1]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.2.0...1.3.1
[1.3.0]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.1.2...1.3.0
[1.2.0]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.1.2...1.2.0
[1.1.2]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.1.1...1.1.2
[1.1.1]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.1.0...1.1.1
[1.1.0]: https://github.com/Bazzastyle/BazzaUserBot/compare/1.0...1.1.0
[1.0]: https://github.com/Bazzastyle/BazzaUserBot/tree/1.0
