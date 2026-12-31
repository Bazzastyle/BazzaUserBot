[← README](../../README.en.md) · [🇮🇹 Italiano](../deploy.md) · 🇬🇧 English

# Running continuously (systemd) and logs

A userbot is a **persistent** process. The recommended way to keep it always on is a systemd service.

## systemd service

The package includes `systemd/bazzauserbot.service.example`:

```ini
# Copy to /etc/systemd/system/<name>.service and adjust WorkingDirectory/User.
#   systemctl daemon-reload && systemctl enable --now <name>
# Logs:  journalctl -u <name> -f
[Unit]
Description=BazzaUserBot (%N)
After=network-online.target
Wants=network-online.target
# Avoids a restart loop if the configuration is wrong
StartLimitIntervalSec=120
StartLimitBurst=5

[Service]
Type=simple
User=root
WorkingDirectory=/var/www/bots/Bazzastyle
ExecStart=/usr/bin/php /var/www/bots/Bazzastyle/userbot.php
Restart=always
RestartSec=5
# MadelineProto is async: give the workers time to close the session
TimeoutStopSec=30
KillSignal=SIGINT

[Install]
WantedBy=multi-user.target
```

Procedure:

```bash
sudo cp systemd/bazzauserbot.service.example /etc/systemd/system/my-userbot.service
sudoedit /etc/systemd/system/my-userbot.service       # adjust User, WorkingDirectory, ExecStart
php examples/login.php                                # FIRST: interactive login, as the service user
sudo systemctl daemon-reload
sudo systemctl enable --now my-userbot
journalctl -u my-userbot -f                           # service logs
```

Things to watch:

- **Run the login (`php login.php`) before starting the service**, as the **same Unix user** as the service, so the session and logs have the right permissions. A service cannot answer the interactive login questions.
- **Do not keep a second `php userbot.php`** on the same session: several processes on the same MadelineProto session are not supported and can interfere with each other.
- `KillSignal=SIGINT` and `TimeoutStopSec=30`: on stop MadelineProto receives the signal, saves the session and `UserBot::run()` exits with code 0 (in the log: "Arresto richiesto (…): esco."). Without this the process would end with a fatal error and `status=1/FAILURE`.
- `StartLimitIntervalSec`/`StartLimitBurst` belong in the `[Unit]` section (the example was fixed in 1.1.1) and prevent an endless restart loop if the configuration is wrong.
- The example's `User=root` is only a placeholder: prefer a dedicated unprivileged user.

## Logs

There are two distinct logs:

| Log | Written by | Where | Rotation |
|---|---|---|---|
| Application | `FileLogger` (PSR-3) | `APP_LOG_PATH` (`var/userbot.log`) | daily, `LOG_RETENTION_DAYS` |
| MadelineProto | MadelineProto | `MADELINE_LOG_PATH` (`var/madeline.log`) | truncates itself above 1 MB |

Application log line format:

```
[2026-12-30T22:28:49+00:00] userbot.ERROR: Eccezione nell'handler: RuntimeException: kaboom {"error":"RuntimeException: kaboom"}
```

**Rotation.** `APP_LOG_PATH=var/userbot.log` writes to `var/userbot-YYYY-MM-DD.log` and keeps the last `LOG_RETENTION_DAYS` days (default 7, today included; `0` = a single growing file, as before). Only files named exactly `userbot-YYYY-MM-DD.log` are deleted: the old `var/userbot.log` is left alone (it stays there, no longer updated: delete it by hand). The day follows `APP_TIMEZONE`.

If the login (`php login.php`) or other scripts run as a different user than the service, keep `var/` writable by both: whoever writes first on a given day creates the file with their own permissions.

From your code:

```php
$c->logger->info('Done {x}', ['x' => 42]);
$c->logger->error('Error: {e}', ['e' => $exception]);   // exceptions are serialized safely
```

## Good practices

- **Always `OwnerOnlyMiddleware`.** See [Routing](routing.md#owneronlymiddleware--always).
- **Protect the session.** `var/session.madeline*` is equivalent to your account's keys: `700` permissions on the folder, never in the webroot, never in VCS (`.gitignore`).
- **Do not flood.** Respect Telegram's limits: MadelineProto automatically handles short `FLOOD_WAIT`s (the `floodWaitLimit` option in `_extra`); aggressive automation can lead to limits or an account ban.
- **One process per session.** For several accounts use several `.env`/session folders and several services (`%N` in the unit name).
- **Avoid blocking work in handlers.** MadelineProto is asynchronous (amphp): a handler that sleeps or does heavy synchronous I/O blocks the loop. Use MadelineProto/amphp async APIs for long waits.
- **Deploying updates:** `composer update`, `composer check-tl` (if you upgraded MadelineProto), restart the service (`systemctl restart`).
