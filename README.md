# BazzaUserBot

[![API](https://img.shields.io/badge/MadelineProto-8.27.1%09--%20December%2030,%202026-28a8ea.svg?logo=monster)](https://docs.madelineproto.xyz/)

[![Licenza](https://img.shields.io/github/license/Bazzastyle/BazzaUserBot)](LICENSE)
[![Tests](https://github.com/Bazzastyle/BazzaUserBot/actions/workflows/tests.yml/badge.svg?branch=master)](https://github.com/Bazzastyle/BazzaUserBot/actions/workflows/tests.yml)
[![Ultimo commit](https://img.shields.io/github/last-commit/Bazzastyle/BazzaUserBot)](https://github.com/Bazzastyle/BazzaUserBot/commits/master)
[![Issue aperte](https://img.shields.io/github/issues/Bazzastyle/BazzaUserBot)](https://github.com/Bazzastyle/BazzaUserBot/issues)
[![Stelle](https://img.shields.io/github/stars/Bazzastyle/BazzaUserBot?style=flat)](https://github.com/Bazzastyle/BazzaUserBot/stargazers)
[![GitHub Pull Requests](https://img.shields.io/github/issues-pr/bazzastyle/BazzaUserBot)](https://github.com/bazzastyle/BazzaUserBot/pulls)

[![Packagist Downloads](https://img.shields.io/packagist/dm/bazzastyle/BazzaUserBot)](https://packagist.org/packages/bazzastyle/BazzaUserBot)
[![Scaricamenti](https://img.shields.io/packagist/dt/bazzastyle/BazzaUserBot)](https://packagist.org/packages/bazzastyle/BazzaUserBot/stats)
[![Ultima versione](https://img.shields.io/packagist/v/bazzastyle/BazzaUserBot?logo=packagist)](https://packagist.org/packages/bazzastyle/BazzaUserBot)
[![PHP](https://img.shields.io/packagist/dependency-v/bazzastyle/BazzaUserBot/php?logo=php)](composer.json)

[![Copertura](https://codecov.io/gh/Bazzastyle/BazzaUserBot/graph/badge.svg)](https://codecov.io/gh/Bazzastyle/BazzaUserBot)
[![Maintainability](https://qlty.sh/gh/Bazzastyle/projects/BazzaUserBot/maintainability.svg)](https://qlty.sh/gh/Bazzastyle/projects/BazzaUserBot)
[![Code Coverage](https://qlty.sh/gh/Bazzastyle/projects/BazzaUserBot/coverage.svg)](https://qlty.sh/gh/Bazzastyle/projects/BazzaUserBot)
[![PHPStan](https://img.shields.io/badge/PHPStan-level%208-brightgreen)](phpstan.neon)
[![Mutation testing badge](https://img.shields.io/endpoint?style=flat-square&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2FBazzastyle%2FBazzaUserBot%2Fmaster)](https://dashboard.stryker-mutator.io/reports/github.com/Bazzastyle/BazzaUserBot/master)

[![Plumb score](https://plumbphp.dev/badges/bazzastyle/bazzauserbot/composite.svg)](https://plumbphp.dev/packages/bazzastyle/bazzauserbot)
[![Plumb security score](https://plumbphp.dev/badges/bazzastyle/bazzauserbot/security.svg)](https://plumbphp.dev/packages/bazzastyle/bazzauserbot)
[![Plumb maintenance score](https://plumbphp.dev/badges/bazzastyle/bazzauserbot/maintenance.svg)](https://plumbphp.dev/packages/bazzastyle/bazzauserbot)
[![Plumb ecosystem score](https://plumbphp.dev/badges/bazzastyle/bazzauserbot/ecosystem.svg)](https://plumbphp.dev/packages/bazzastyle/bazzauserbot)
[![Scanned by Plumb](https://plumbphp.dev/badges/bazzastyle/bazzauserbot/scanned.svg)](https://plumbphp.dev/packages/bazzastyle/bazzauserbot)

🇮🇹 Italiano · [🇬🇧 English](README.en.md)

Framework per **userbot Telegram** (account utente via MTProto) sopra [MadelineProto](https://github.com/danog/madelineproto) v8, `fromEnvFile`, `Router`, `Context`, middleware, `.env`, PDO opzionale.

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

## Types e metodi TL tipizzati
L'intera API MTProto di MadelineProto (layer 239) è disponibile con oggetti tipizzati, generati da `tools/generate-tl.php` (non modificare a mano `src/Tl/`):

- `Tl\Type\*`: un'interfaccia per ogni tipo TL (709), es. `InputPeer`, `Updates`.
- `Tl\Constructor\*`: una classe `readonly` per ogni costruttore (1827), es. `InputPeerUser`, con `fromArray()`, `toArray()` e `jsonSerialize()` nel formato array di MadelineProto (chiave `_`). Servono sia come parametri sia come risultati.
- `Tl\Api\*`: un wrapper per ogni namespace (915 metodi), accessibile da `$c->tl()`.

```php
use Bazzastyle\BazzaUserBot\Tl\Constructor\InputReplyToMessage;

$bot->router->command('storia', function (Context $c, string $args): void {
    $res = $c->tl()->messages->getHistory(peer: $c->update->getChatId(), limit: 5); // Type\Messages\Messages
    foreach ($res->messages as $m) {            // list<Type\Message>
        echo $m::TL, ' ', $m->id, "\n";
    }

    $c->tl()->messages->sendMessage(
        peer: $c->update->getChatId(),
        message: 'ciao',
        reply_to: new InputReplyToMessage(reply_to_msg_id: $c->update->getMessageId()),
    );
});
```
- Usa gli argomenti con nome: i parametri obbligatori vengono prima, ma l'ordine non coincide con quello TL.
- Restano obbligatori solo i parametri-oggetto (`peer`, `channel`, `filter`...). Gli altri sono opzionali: se omessi, MadelineProto usa i suoi default (`0`, `''`, `[]`) e genera da sé `random_id`.
- Dove MadelineProto lo permette, `peer`/`user`/`channel` accettano anche id, `@username` o l'oggetto update/messaggio; i parametri-oggetto accettano anche un array grezzo.
- Opzioni native di MadelineProto (`floodWaitLimit`, `queueId`, `cancellation`) si passano in `_extra: [...]`.
- Se un risultato non corrisponde allo schema viene lanciata `Tl\Support\TlException`; per i metodi non tipizzati (o gli helper come `sendMessage()` di MadelineProto) resta `$c->api`.

**Aggiornare dopo un upgrade di MadelineProto** (il generatore legge lo schema installato; le descrizioni vengono da [MadelineProtoDocs](https://github.com/danog/MadelineProtoDocs)):
```bash
git clone --depth 1 https://github.com/danog/MadelineProtoDocs /tmp/mpdocs
php tools/generate-tl.php --docs=/tmp/mpdocs/docs/API_docs
vendor/bin/phpunit
```

**Verificare l'allineamento** con il MadelineProto installato (offline, ignora le descrizioni): `composer check-tl`. Esce con codice 1 e elenca i file nuovi, spariti o cambiati se lo schema Telegram installato non coincide più con `src/Tl/`.

## Documentazione

Sito web (italiano e inglese): [https://bazzastyle.github.io/BazzaUserBot/](https://bazzastyle.github.io/BazzaUserBot/).

| Argomento | Contenuto |
|---|---|
| [Installazione e primo avvio](docs/installation.md) | credenziali, login, struttura consigliata, primo comando |
| [Configurazione](docs/configuration.md) | tutte le variabili `.env`, percorsi relativi, database, proprietà di `UserBot` |
| [Routing, eventi e middleware](docs/routing.md) | ordine di risoluzione, comandi, regex, tipi di update, `Context`, `OwnerOnlyMiddleware` |
| [API MTProto tipizzata](docs/tl.md) | tipi, costruttori e metodi TL, `_extra`, aggiornamento dopo un upgrade di MadelineProto |
| [Esecuzione continua](docs/deploy.md) | systemd, log, buone pratiche |
| [Riferimento delle classi](docs/reference.md) | API pubblica, eccezioni, strumenti |
| [Test, qualità e sicurezza](docs/testing.md) | copertura, mutation testing, checklist di sicurezza |

## Test
```bash
vendor/bin/phpunit
```

**Mutation testing.** [Infection](https://infection.github.io/) modifica il codice in piccoli modi (inverte una condizione, toglie una chiamata...) e controlla che almeno un test se ne accorga: un mutante che sopravvive indica codice che i test eseguono ma non verificano. Si lancia con `composer mutation` (serve Infection installato come tool, PHP 8.3+, e un driver di coverage: pcov o Xdebug). Il codice generato in `src/Tl/` è escluso: lo protegge `composer check-tl`. Il workflow `mutation.yml` gira ogni lunedì e a richiesta, fallisce sotto il 98% di MSI e, se esiste il secret `STRYKER_DASHBOARD_API_KEY`, pubblica il report sulla dashboard Stryker. Alcuni mutanti sopravvissuti sono innocui (equivalenti): non si inseguono a ogni costo.
