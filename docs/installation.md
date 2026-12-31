[← README](../README.md) · 🇮🇹 Italiano · [🇬🇧 English](en/installation.md)

# Installazione e primo avvio

## Requisiti

| Requisito | Note |
|---|---|
| PHP ^8.2 | testato su 8.2 – 8.5 |
| `ext-json`, `ext-mbstring` | obbligatorie |
| `danog/madelineproto` ^8.27.1 | installato da Composer (porta con sé amphp e altre estensioni consigliate: leggi i suoi requisiti) |
| `psr/log` ^3.0 | installato da Composer |
| `ext-pdo_*` | solo per il database opzionale |
| Un account Telegram | un numero di telefono in grado di ricevere il codice di login |
| `API_ID` e `API_HASH` | si ottengono su <https://my.telegram.org/apps> |

> **Nota:** BazzaUserBot è un pacchetto **autonomo** con il proprio `vendor/`: non installarlo nello stesso `vendor` condiviso di bot basati su BazzaBot, perché MadelineProto porta dipendenze amphp che non devono mischiarsi.

## Installazione

```bash
composer require bazzastyle/bazzauserbot
```

oppure, lavorando sul pacchetto stesso (come nella cartella `examples/`):

```bash
git clone https://github.com/Bazzastyle/BazzaUserBot.git && cd BazzaUserBot
composer install
```

## Primo avvio

1. **Ottieni le credenziali API.** Accedi a <https://my.telegram.org/apps> con il tuo numero, crea un'applicazione e copia `api_id` e `api_hash`.
2. **Crea il `.env`:**

```bash
cp examples/.env.example examples/.env
```

   e compila almeno `API_ID` e `API_HASH` (vedi [Configurazione](configuration.md)).
3. **Esegui il login, una sola volta**, da CLI (richiede numero di telefono, codice e, se attiva, la password 2FA):

```bash
php examples/login.php
```

   MadelineProto salva la sessione in `SESSION_PATH` (default `var/session.madeline`). Le esecuzioni successive la riusano senza chiedere nulla.
4. **Avvia lo userbot:**

```bash
php examples/userbot.php
```

5. In una qualunque chat scrivi `.ping`: il tuo messaggio viene **modificato** in «pong 🏓» (`Context::edit()` modifica i messaggi tuoi).

> **Attenzione:** non tenere due processi `php userbot.php` sulla stessa sessione, e non lanciare il login mentre il servizio sta girando.

## Struttura consigliata

```
mio-userbot/
├── .env                      # credenziali e configurazione (mai nel webroot né nel VCS)
├── bootstrap.php             # costruisce $bot, registra il middleware e carica gli handler
├── login.php                 # (una volta) → $bot->login()
├── userbot.php               # (sempre acceso) → $bot->run()
├── updates/                  # un file per gruppo di handler
│   ├── message.php           # comandi e regex
│   ├── events.php            # eventi non-messaggio (onUpdateType)
│   └── tl.php                # esempi con i metodi TL tipizzati
└── var/                      # sessione, log (scrivibile solo dall'utente del servizio)
```

I tre file chiave degli esempi:

```php
<?php
// bootstrap.php
declare(strict_types=1);

use Bazzastyle\BazzaUserBot\Auth\OwnerOnlyMiddleware;
use Bazzastyle\BazzaUserBot\UserBot;

require __DIR__ . '/vendor/autoload.php';   // nel pacchetto (examples/) è '/../vendor/autoload.php'

$bot = UserBot::fromEnvFile(__DIR__ . '/.env');

// Sicurezza: reagisci solo ai tuoi messaggi (e agli ADMINS).
$bot->router->middleware(new OwnerOnlyMiddleware($bot->admins));

foreach (glob(__DIR__ . '/updates/*.php') as $file) {
    require $file;
}

return $bot;
```

```php
<?php
// login.php — da lanciare una sola volta da CLI
(require __DIR__ . '/bootstrap.php')->login();
```

```php
<?php
// userbot.php
(require __DIR__ . '/bootstrap.php')->run();
```

## Il primo comando

`examples/updates/message.php`:

```php
use Bazzastyle\BazzaUserBot\Routing\Context;
use danog\MadelineProto\ParseMode;

/** @var Bazzastyle\BazzaUserBot\UserBot $bot */
$bot->router
    ->command('ping', function (Context $c, string $args): void {
        $c->edit('pong 🏓');
    })
    ->command('id', function (Context $c, string $args): void {
        $c->edit('chat: <code>' . $c->update->getChatId() . '</code>', ParseMode::HTML);
    })
    ->regex('/^ciao\b/iu', function (Context $c, array $m): void {
        $c->reply('Ciao!');
    });
```

- I comandi si registrano **senza prefisso** (`ping`, non `.ping`): scattano con qualunque prefisso di `COMMAND_PREFIXES` (default `.` e `/` nell'esempio).
- Gli handler dei comandi ricevono `(Context $c, string $args)`: `$args` è il testo grezzo dopo il comando.
- Le regex ricevono `(Context $c, array $matches)` come `preg_match`.

## Solo login o sessione già pronta

`UserBot::login()` apre la sessione e scrive nel log «Login riuscito come @username» senza entrare nel loop: serve per `login.php` e per verificare che la sessione sia valida. `UserBot::run()` avvia il loop; al primo avvio da CLI, se la sessione non esiste, chiede interattivamente numero e codice.

Quando il processo riceve SIGINT, SIGTERM o SIGQUIT (Ctrl+C, `systemctl stop`) `run()` termina in modo pulito: MadelineProto salva la sessione, nel log compare «Arresto richiesto (…): esco.» e l'exit status è 0. Qualsiasi altro errore viene rilanciato.
