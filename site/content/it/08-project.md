# Versioni, test e sicurezza

## Politica di versionamento

Il pacchetto segue il [Semantic Versioning](https://semver.org/lang/it/): `MAJOR.MINOR.PATCH`. Dalla 1.1.0 i tag hanno **tre componenti** (`1.1.0`, non `1.1`).

### Cos'è l'API pubblica

Coperto dalla politica:

- le classi e i metodi pubblici di `UserBot`, `Router`, `Context`, `Update`, `UpdateType`, `Config`, `Env`, `AdminList`, `OwnerOnlyMiddleware`, `MiddlewareInterface`, il database, il logger e le eccezioni;
- le variabili d'ambiente documentate in `.env.example`;
- le classi in `src/Tl/` (`Tl\Api`, `Tl\Type`, `Tl\Constructor`), **chiamate con argomenti nominati**.

Non coperto: tutto ciò che è `private`, i file in `tools/` e `tests/`, `EventBridge` (è il punto di contatto con MadelineProto e lo istanzia MadelineProto stesso), il formato dei file di sessione e il testo dei messaggi di log.

### Cosa fa salire quale numero

| Modifica | Versione |
|---|---|
| Correzione di un bug senza cambiare l'API | patch |
| Nuove funzionalità, nuovi parametri opzionali **in coda**, una nuova versione di MadelineProto o del layer TL senza rimozioni | minor |
| Rimozione o rinomina di un metodo pubblico, un parametro che diventa obbligatorio, un tipo accettato più stretto, un tipo di ritorno diverso, un cambio di default che altera il comportamento in modo incompatibile | **major** |
| Nuova variabile d'ambiente con un default che mantiene il comportamento precedente | minor |

Un cambio di comportamento voluto va nel CHANGELOG sotto **Changed** e, quando può sorprendere, ha una variabile d'ambiente per tornare al comportamento precedente.

### Le classi TL seguono MadelineProto

`src/Tl/` è generata da `tools/generate-tl.php` a partire dallo schema TL di MadelineProto e viene rigenerata a ogni aggiornamento di MadelineProto. È Telegram a decidere il layer: un metodo o un costruttore può cambiare parametri o sparire.

- **l'unico uso supportato è con argomenti nominati**: `$c->tl()->messages->getHistory(peer: $id, limit: 10)`;
- nuovi metodi, costruttori e parametri escono in una release minor;
- se Telegram **rimuove** qualcosa, la rimozione esce in una release minor ed è elencata nel CHANGELOG sotto **Breaking**: non dipende dal pacchetto e non può aspettare una major.

### Come si fa una release

1. Aggiorna il CHANGELOG (`CHANGELOG.md` e `CHANGELOG.en.md`): la sezione «Unreleased» diventa la nuova versione.
2. Test, PHPStan e controllo di copertura passano in locale (`composer test`, `composer analyse`).
3. Commit sul branch `master`.
4. Tag annotato a tre componenti **su quel commit**: `git tag -a 1.3.3 -m "1.3.3"` e `git push origin 1.3.3`. Non taggare mai un commit che non è nella storia di `master` (è successo con la `1.3.0`, vedi il CHANGELOG).
5. Packagist legge il tag da solo; controlla che la nuova versione compaia. Il workflow `release.yml` pubblica la GitHub Release con le note del CHANGELOG.

### Dipendere dal pacchetto

```json
{ "require": { "bazzastyle/bazzauserbot": "^1.5" } }
```

`^1.5` accetta 1.x successive, mai la 2. Evita la `1.3.0`: il suo tag non conteneva la parte TL (vedi 1.3.1).

## Changelog: le tappe principali

Il changelog completo è in `CHANGELOG.md` / `CHANGELOG.en.md` nel pacchetto.

| Versione | Data | Novità principali |
|---|---|---|
| **1.5.0** | 2026-12-30 | `UserBot::run()` termina in modo pulito (exit 0) su SIGINT/SIGTERM/SIGQUIT; workflow `regenerate-tl.yml`; copertura al 100% e mutation score al 100% sul codice coperto. |
| 1.4.3 | 2026-12-30 | Workflow `release.yml`; `tools/generate-tl.php` riorganizzato in file brevi (codice generato identico). |
| 1.4.2 | 2026-12-30 | Copertura su Codecov e Qlty; `.qlty/qlty.toml`; badge nel README. |
| 1.4.1 | 2026-12-30 | Mutation testing con Infection; 26 test nuovi. |
| 1.4.0 | 2026-12-30 | README inglese; `composer check-tl`; `src/Tl/` rigenerata al **layer 239** (709 tipi, 1827 costruttori, 915 metodi); richiede `danog/madelineproto ^8.27.1`. |
| 1.3.3 | 2026-12-30 | Licenza MIT; CHANGELOG, VERSIONING e SECURITY (IT/EN); Dependabot. |
| 1.3.2 | 2026-12-30 | CI GitHub Actions (PHP 8.2–8.5, PHPStan 8, copertura); 70 test nuovi (27 → 97). |
| 1.3.1 | 2026-12-29 | Corregge il tag `1.3.0`, posto su un commit fuori da `master` e senza la parte TL. |
| 1.3.0 | 2026-12-29 | Rotazione giornaliera dei log. *(Il tag non contiene la parte TL: usa 1.3.1 o successive.)* |
| 1.2.0 | 2026-11-29 | Tipi e metodi TL tipizzati (`Tl\Type`, `Tl\Constructor`, `Tl\Api`, `Context::tl()`), layer 234. |
| 1.1.2 | 2026-11-29 | `OwnerOnlyMiddleware`: i messaggi di servizio («X è entrato») passano sempre. |
| 1.1.1 | 2026-11-29 | Esempio systemd: le direttive `StartLimit*` vanno in `[Unit]`. |
| 1.1.0 | 2026-11-29 | Eventi diversi dai messaggi con `Router::onUpdateType()`; esempio di unit systemd. |
| 1.0 | 2026-11-29 | Prima release. |

## Test e qualità

```bash
composer install
vendor/bin/phpunit          # o: composer test
composer analyse            # PHPStan livello 8
composer test:coverage      # phpunit + build/clover.xml
composer check-coverage     # controllo della soglia (in CI: 100%)
composer check-tl           # allineamento di src/Tl con MadelineProto installato
composer mutation           # mutation testing (Infection)
```

- **Copertura al 100% delle righe in CI**. Restano fuori solo le righe che aprono una vera sessione Telegram (`run()`, `login()`) e un ramo di errore I/O irraggiungibile di `file()`, marcati con `@codeCoverageIgnore` e un commento.
- **Mutation testing.** [Infection](https://infection.github.io/) modifica il codice in piccoli modi (inverte una condizione, elimina una chiamata…) e controlla che almeno un test se ne accorga: un mutante sopravvissuto indica codice che i test eseguono ma non verificano. Si lancia con `composer mutation` (serve Infection installato come tool, PHP 8.3+, e un driver di coverage: pcov o Xdebug). Il codice generato di `src/Tl/` è escluso: lo protegge `composer check-tl`. Il workflow `mutation.yml` gira ogni lunedì e on demand, fallisce sotto il 98% di MSI e, se esiste il secret `STRYKER_DASHBOARD_API_KEY`, pubblica il report sulla dashboard Stryker. Alcuni mutanti sopravvissuti sono innocui (equivalenti): non si inseguono a ogni costo.
- La suite copre `Update` (ogni tipo di evento nativo), `Context`, `UserBot`, `EventBridge`, `Env`, `Config`, `AdminList`, `Connection`, `DriverDetector`, `FileLogger`/`LogSupport`, il Router (ordine dei prefissi, prefissi ripetuti, middleware) e la parte TL (`TlTest`).
- CI su GitHub Actions (azioni fissate a SHA): test su PHP 8.2–8.5, PHPStan livello 8, controllo di copertura, `check-tl`.

## Sicurezza

### Versioni supportate

Le correzioni di sicurezza entrano nell'ultima release della versione maggiore corrente. Le versioni precedenti non vengono corrette.

### Segnalare una vulnerabilità

**Non aprire una issue pubblica.** Segnala in privato tramite GitHub: [Report a vulnerability](https://github.com/Bazzastyle/BazzaUserBot/security/advisories/new) (scheda **Security** del repository → **Report a vulnerability**). Indica versione, cosa si riesce a fare e l'esempio minimo. Progetto portato avanti da una persona: risposte "best effort", prima risposta in pochi giorni, correzione o decisione in qualche settimana.

### Ambito

Rientrano: il codice del pacchetto, soprattutto ciò che decide chi può pilotare un account che è una persona reale (`OwnerOnlyMiddleware`, la lista degli amministratori, come gli update arrivano agli handler), oltre alla gestione di `.env` e configurazione, il log su file, l'accesso al database e la gestione dei segreti nei log. Non rientrano: gli userbot costruiti con il framework (i loro handler e la loro configurazione), i file di sessione che scrive MadelineProto, Telegram stesso e le dipendenze del pacchetto (MadelineProto compreso), da segnalare ai rispettivi progetti.

### Checklist di sicurezza

- Registra **sempre** `OwnerOnlyMiddleware($bot->admins)`.
- Tieni `ADMINS` il più corto possibile: ogni ID può comandare il tuo account.
- Sessione (`var/session.madeline*`) e `.env` fuori dal webroot e dal controllo di versione, permessi restrittivi.
- Non loggare mai il contenuto dei messaggi privati o i segreti nei tuoi handler.
- Rispetta i limiti e i Termini di Telegram: automazione aggressiva ⇒ rischio di ban.
- Non scrivere nei log l'`API_HASH` né il codice di login.

## Licenza

MIT: vedi il file `LICENSE` del pacchetto.
