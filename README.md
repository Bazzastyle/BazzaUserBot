# BazzaUserBot

Framework per **userbot Telegram** (account utente via MTProto) sopra [MadelineProto](https://github.com/danog/madelineproto) v8, con API in stile [BazzaBot](../vendor/bazzastyle/bazzabot): `fromEnvFile`, `Router`, `Context`, middleware, `.env`, PDO opzionale.

Pacchetto autonomo (proprio `vendor/`): MadelineProto porta dipendenze amphp che non devono mescolarsi con il vendor condiviso dei bot.

## Setup
```bash
composer install
cp .env.example examples/.env     # compila API_ID / API_HASH da https://my.telegram.org/apps
php examples/login.php            # una sola volta: numero, codice, 2FA
php examples/userbot.php          # avvia il loop
```
Poi scrivi `.ping` in una qualunque chat.

## Uso
```php
$bot = UserBot::fromEnvFile(__DIR__.'/.env');
$bot->router->middleware(new OwnerOnlyMiddleware($bot->admins));

$bot->router
    ->command('ping', fn (Context $c, string $args) => $c->edit('pong'))
    ->regex('/^ciao\b/iu', fn (Context $c, array $m) => $c->reply('Ciao!'))
    ->onText(fn (Context $c) => null)
    ->fallback(fn (Context $c) => null);

$bot->run();
```
Ordine: comando → regex → `onUpdateType` → `onText` → `fallback`; un solo handler per update; middleware a cipolla (`$next($c)` o `$c->stopPropagation()`).

- `Context::$update` (`getText`, `getChatId`, `getFromId`, `isOutgoing`, `isPrivate/isGroup/isChannel`, `raw` = oggetto nativo MadelineProto).
- `Context::$api` = istanza MadelineProto nativa (`$c->api->messages->...`).
- Helper: `reply`, `edit`, `delete`, `react`, `sendMessage`.
- `$bot->database` (PDO, se `DB_DRIVER` è impostato), `$bot->logger` (PSR-3), `$bot->admins`.

## Note importanti
- Usa **sempre** `OwnerOnlyMiddleware`, altrimenti chiunque ti scriva può far scattare i tuoi comandi.
- Un userbot controlla un account reale: flood e automazioni aggressive possono portare a limitazioni o ban, ed è soggetto ai Termini di Telegram.
- File di sessione e `.env` vanno tenuti fuori dalla webroot e mai committati.
- Oltre ai messaggi il Router sa instradare altri eventi (vedi sotto); quelli non richiesti vengono scartati subito.

## Eventi
Con `onUpdateType(UpdateType::X, fn (Context $c) => ...)` ricevi anche eventi diversi dai messaggi. Arrivano solo se registri l'handler (typing e stato online sono molto frequenti).

| UpdateType | Evento |
|---|---|
| `Message`, `EditedMessage`, `ServiceMessage` | messaggi nuovi, modificati, di servizio |
| `DeletedMessages` | messaggi cancellati (`$c->update->getMessageIds()`) |
| `PinnedMessages` | messaggi fissati/rimossi |
| `Typing` | un utente sta scrivendo |
| `UserStatus` | stato online/offline di un utente |
| `ChatParticipant` | ingressi/uscite/cambi ruolo in gruppi e canali |
| `JoinRequest` | richieste di ingresso |
| `Other` | ogni altro update nativo |

L'oggetto nativo MadelineProto è in `$c->update->raw`. `OwnerOnlyMiddleware` filtra solo i messaggi: gli eventi passano sempre. Esempio in `examples/updates/events.php`.

## Tenerlo sempre acceso (systemd)
**Log.** `APP_LOG_PATH=var/userbot.log` ruota ogni giorno: si scrive in `var/userbot-AAAA-MM-GG.log` e restano gli ultimi
`LOG_RETENTION_DAYS` giorni (default 7, oggi compreso; `0` = un solo file che cresce, come prima). Si cancellano solo
file chiamati esattamente `userbot-AAAA-MM-GG.log`: il vecchio `var/userbot.log` non viene toccato (resta lì, non più
aggiornato, cancellalo a mano). Il giorno segue `APP_TIMEZONE`. `madeline.log` è del MadelineProto, che lo tronca da solo
oltre 1 MB. Se il login (`php login.php`) o altri script girano con un utente diverso dal servizio, tieni `var/` scrivibile
da entrambi: il primo che scrive in un giorno crea il file con i propri permessi.

Vedi `systemd/bazzauserbot.service.example`: copialo in `/etc/systemd/system/`, adatta `WorkingDirectory`/`ExecStart`, poi `systemctl enable --now <nome>`. Log con `journalctl -u <nome> -f`. Esegui il login (`php login.php`) **prima** di avviare il servizio, e non tenere un secondo `php userbot.php` attivo sulla stessa sessione.

## Test
```bash
vendor/bin/phpunit
```
