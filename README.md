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
- Ad oggi il Router instrada solo i messaggi (nuovi/modificati/di servizio); gli altri update nativi sono ignorati.

## Test
```bash
vendor/bin/phpunit
```
