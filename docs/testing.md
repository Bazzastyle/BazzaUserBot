[← README](../README.md) · 🇮🇹 Italiano · [🇬🇧 English](en/testing.md)

# Test, qualità e sicurezza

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

## Checklist di sicurezza

- Registra **sempre** `OwnerOnlyMiddleware($bot->admins)`.
- Tieni `ADMINS` il più corto possibile: ogni ID può comandare il tuo account.
- Sessione (`var/session.madeline*`) e `.env` fuori dal webroot e dal controllo di versione, permessi restrittivi.
- Non loggare mai il contenuto dei messaggi privati o i segreti nei tuoi handler.
- Rispetta i limiti e i Termini di Telegram: automazione aggressiva ⇒ rischio di ban.
- Non scrivere nei log l'`API_HASH` né il codice di login.
