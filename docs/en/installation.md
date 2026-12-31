[← README](../../README.en.md) · [🇮🇹 Italiano](../installation.md) · 🇬🇧 English

# Installation and first run

## Requirements

| Requirement | Notes |
|---|---|
| PHP ^8.2 | tested on 8.2 – 8.5 |
| `ext-json`, `ext-mbstring` | required |
| `danog/madelineproto` ^8.27.1 | installed by Composer (it brings amphp and other recommended extensions: read its requirements) |
| `psr/log` ^3.0 | installed by Composer |
| `ext-pdo_*` | only for the optional database |
| A Telegram account | a phone number able to receive the login code |
| `API_ID` and `API_HASH` | obtained at <https://my.telegram.org/apps> |

> **Note:** BazzaUserBot is a **standalone** package with its own `vendor/`: do not install it in the same shared `vendor` as BazzaBot-based bots, because MadelineProto brings amphp dependencies that must not mix.

## Installing

```bash
composer require bazzastyle/bazzauserbot
```

or, working on the package itself (as in the `examples/` folder):

```bash
git clone https://github.com/Bazzastyle/BazzaUserBot.git && cd BazzaUserBot
composer install
```

## First run

1. **Get the API credentials.** Log in at <https://my.telegram.org/apps> with your number, create an application and copy `api_id` and `api_hash`.
2. **Create the `.env`:**

```bash
cp examples/.env.example examples/.env
```

   and fill in at least `API_ID` and `API_HASH` (see [Configuration](configuration.md)).
3. **Log in, once**, from the CLI (asks for the phone number, the code and, if enabled, the 2FA password):

```bash
php examples/login.php
```

   MadelineProto saves the session in `SESSION_PATH` (default `var/session.madeline`). Later runs reuse it without asking anything.
4. **Start the userbot:**

```bash
php examples/userbot.php
```

5. In any chat write `.ping`: your message is **edited** into "pong 🏓" (`Context::edit()` edits your own messages).

> **Warning:** do not keep two `php userbot.php` processes on the same session, and do not run the login while the service is running.

## Suggested layout

```
my-userbot/
├── .env                      # credentials and configuration (never in the webroot or VCS)
├── bootstrap.php             # builds $bot, registers the middleware and loads the handlers
├── login.php                 # (once) → $bot->login()
├── userbot.php               # (always on) → $bot->run()
├── updates/                  # one file per group of handlers
│   ├── message.php           # commands and regexes
│   ├── events.php            # non-message events (onUpdateType)
│   └── tl.php                # examples with the typed TL methods
└── var/                      # session, logs (writable only by the service user)
```

The three key files from the examples:

```php
<?php
// bootstrap.php
declare(strict_types=1);

use Bazzastyle\BazzaUserBot\Auth\OwnerOnlyMiddleware;
use Bazzastyle\BazzaUserBot\UserBot;

require __DIR__ . '/vendor/autoload.php';   // inside the package's examples/ it is '/../vendor/autoload.php'

$bot = UserBot::fromEnvFile(__DIR__ . '/.env');

// Security: react only to your own messages (and to ADMINS).
$bot->router->middleware(new OwnerOnlyMiddleware($bot->admins));

foreach (glob(__DIR__ . '/updates/*.php') as $file) {
    require $file;
}

return $bot;
```

```php
<?php
// login.php — run once from the CLI
(require __DIR__ . '/bootstrap.php')->login();
```

```php
<?php
// userbot.php
(require __DIR__ . '/bootstrap.php')->run();
```

## The first command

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
    ->regex('/^hello\b/iu', function (Context $c, array $m): void {
        $c->reply('Hello!');
    });
```

- Commands are registered **without a prefix** (`ping`, not `.ping`): they fire with any prefix in `COMMAND_PREFIXES` (`.` and `/` in the example).
- Command handlers receive `(Context $c, string $args)`: `$args` is the raw text after the command.
- Regex handlers receive `(Context $c, array $matches)` as from `preg_match`.

## Login only, or a session that is already there

`UserBot::login()` opens the session and logs "Login riuscito come @username" without entering the loop: it is what `login.php` uses, and a way to check that the session is valid. `UserBot::run()` starts the loop; on the first start from the CLI, if the session does not exist, it interactively asks for the number and the code.

When the process receives SIGINT, SIGTERM or SIGQUIT (Ctrl+C, `systemctl stop`) `run()` ends cleanly: MadelineProto saves the session, the log gets "Arresto richiesto (…): esco." and the exit status is 0. Any other error is rethrown.
