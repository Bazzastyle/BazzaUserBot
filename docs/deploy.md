[← README](../README.md) · 🇮🇹 Italiano · [🇬🇧 English](en/deploy.md)

# Esecuzione continua (systemd) e log

Uno userbot è un processo **persistente**. Il modo consigliato per tenerlo sempre acceso è un servizio systemd.

## Servizio systemd

Il pacchetto include `systemd/bazzauserbot.service.example`:

```ini
# Copia in /etc/systemd/system/<nome>.service e adatta WorkingDirectory/User.
#   systemctl daemon-reload && systemctl enable --now <nome>
# Log:  journalctl -u <nome> -f
[Unit]
Description=BazzaUserBot (%N)
After=network-online.target
Wants=network-online.target
# Evita il loop di riavvii se la configurazione è sbagliata
StartLimitIntervalSec=120
StartLimitBurst=5

[Service]
Type=simple
User=root
WorkingDirectory=/var/www/bots/Bazzastyle
ExecStart=/usr/bin/php /var/www/bots/Bazzastyle/userbot.php
Restart=always
RestartSec=5
# MadelineProto è async: lascia ai worker il tempo di chiudere la sessione
TimeoutStopSec=30
KillSignal=SIGINT

[Install]
WantedBy=multi-user.target
```

Procedura:

```bash
sudo cp systemd/bazzauserbot.service.example /etc/systemd/system/mio-userbot.service
sudoedit /etc/systemd/system/mio-userbot.service      # adatta User, WorkingDirectory, ExecStart
php examples/login.php                                # PRIMA: login interattivo, con lo stesso utente del servizio
sudo systemctl daemon-reload
sudo systemctl enable --now mio-userbot
journalctl -u mio-userbot -f                          # log del servizio
```

Punti di attenzione:

- **Esegui il login (`php login.php`) prima di avviare il servizio**, con lo **stesso utente Unix** del servizio, così la sessione e i log hanno i permessi giusti. Un servizio non può rispondere alle domande interattive di login.
- **Non tenere un secondo `php userbot.php`** sulla stessa sessione: più processi sulla stessa sessione MadelineProto non sono supportati e possono interferire tra loro.
- `KillSignal=SIGINT` e `TimeoutStopSec=30`: allo stop MadelineProto riceve il segnale, salva la sessione e `UserBot::run()` esce con codice 0 (nel log: «Arresto richiesto (…): esco.»). Senza questo passaggio il processo terminerebbe con un errore fatale e `status=1/FAILURE`.
- `StartLimitIntervalSec`/`StartLimitBurst` stanno nella sezione `[Unit]` (nella 1.1.1 è stato corretto l'esempio) e evitano un loop infinito di riavvii se la configurazione è sbagliata.
- Il `User=root` dell'esempio è solo un segnaposto: preferisci un utente dedicato senza privilegi.

## Log

Ci sono due log distinti:

| Log | Chi lo scrive | Dove | Rotazione |
|---|---|---|---|
| Applicativo | `FileLogger` (PSR-3) | `APP_LOG_PATH` (`var/userbot.log`) | giornaliera, `LOG_RETENTION_DAYS` |
| MadelineProto | MadelineProto | `MADELINE_LOG_PATH` (`var/madeline.log`) | si tronca da solo sopra 1 MB |

Formato della riga del log applicativo:

```
[2026-12-30T22:28:49+00:00] userbot.ERROR: Eccezione nell'handler: RuntimeException: kaboom {"error":"RuntimeException: kaboom"}
```

**Rotazione.** `APP_LOG_PATH=var/userbot.log` scrive in `var/userbot-AAAA-MM-GG.log` e conserva gli ultimi `LOG_RETENTION_DAYS` giorni (default 7, oggi compreso; `0` = un solo file che cresce, come prima). Vengono cancellati solo i file chiamati esattamente `userbot-AAAA-MM-GG.log`: il vecchio `var/userbot.log` non viene toccato (resta lì, non più aggiornato: cancellalo a mano). Il giorno segue `APP_TIMEZONE`.

Se il login (`php login.php`) o altri script girano con un utente diverso dal servizio, tieni `var/` scrivibile da entrambi: chi scrive per primo in un dato giorno crea il file con i propri permessi.

Dal tuo codice:

```php
$c->logger->info('Fatto {x}', ['x' => 42]);
$c->logger->error('Errore: {e}', ['e' => $exception]);   // le eccezioni vengono serializzate in modo sicuro
```

## Buone pratiche

- **Sempre `OwnerOnlyMiddleware`.** Vedi [Routing](routing.md#owneronlymiddleware--sempre).
- **Proteggi la sessione.** `var/session.madeline*` equivale alle chiavi del tuo account: permessi `700` sulla cartella, mai nel webroot, mai nel VCS (`.gitignore`).
- **Non fare flood.** Rispetta i limiti di Telegram: MadelineProto gestisce automaticamente i `FLOOD_WAIT` brevi (opzione `floodWaitLimit` in `_extra`); automazione aggressiva può portare a limitazioni o al ban dell'account.
- **Un solo processo per sessione.** Per più account usa più cartelle `.env`/sessione e più servizi (`%N` nel nome dell'unit).
- **Evita lavoro bloccante negli handler.** MadelineProto è asincrono (amphp): un handler che dorme o fa I/O sincrono pesante blocca il loop. Usa le API async di MadelineProto/amphp per attese lunghe.
- **Deploy degli aggiornamenti:** `composer update`, `composer check-tl` (se hai aggiornato MadelineProto), riavvia il servizio (`systemctl restart`).
