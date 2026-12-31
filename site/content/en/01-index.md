# BazzaUserBot — Documentation

**BazzaUserBot** (`bazzastyle/bazzauserbot`) is a framework for **Telegram userbots** — programs that drive a *user account* over the MTProto protocol, not a bot created with @BotFather — built on top of [MadelineProto](https://github.com/danog/madelineproto) v8. It offers a [BazzaBot](../../BazzaBot/en/index.html)-style API: `fromEnvFile`, `Router`, `Context`, middleware, `.env` configuration and an optional PDO database.

| | |
|---|---|
| **Documented version** | 1.5.0 (December 30, 2026) |
| **MadelineProto** | ^8.27.1 (TL layer 239) |
| **PHP** | ^8.2 |
| **Namespace** | `Bazzastyle\BazzaUserBot\` |
| **License** | MIT |

> **Security:** a userbot drives a **real account**. **Always** register `OwnerOnlyMiddleware`, otherwise anyone who writes to you can trigger your commands. Flooding and aggressive automation can lead to limits or bans of the account and are subject to Telegram's Terms. Keep session files and `.env` out of the webroot and never commit them.

## Userbot or bot?

| | Bot (BazzaBot) | Userbot (BazzaUserBot) |
|---|---|---|
| Identity | bot account (token from @BotFather) | **your** user account (phone number) |
| Protocol | HTTPS Bot API | MTProto (via MadelineProto) |
| Credentials | token | `API_ID` + `API_HASH` (my.telegram.org) + one-time interactive login |
| Receiving | webhook or long polling | persistent connection, event loop |
| Sees | only what is sent to it | everything your account sees (chats, groups, channels, outgoing messages) |
| Typical use | assistants, moderation, public services | personal automation, "inline" commands in your chats, archiving, tooling |

## Features

- **BazzaBot-style API**: `UserBot::fromEnvFile()`, a `Router` with commands, regexes, update types, text and fallback; onion middleware; a `Context` with helpers (`reply`, `edit`, `delete`, `react`, `sendMessage`).
- **Events, not just messages**: deleted or pinned messages, typing, online status, joins/leaves in groups, join requests — but only the ones you explicitly ask for.
- **Full, typed MTProto API**: the whole layer 239 as PHP objects (709 types, 1827 constructors, 915 methods) reachable from `$c->tl()`; or MadelineProto's native instance in `$c->api`.
- **`OwnerOnlyMiddleware`** and `AdminList` to decide who can command the account.
- **`.env`**, optional PDO database (mysql/pgsql/sqlite), PSR-3 logger with daily rotation.
- **systemd-ready**: clean shutdown on SIGINT/SIGTERM/SIGQUIT, example unit.
- **Quality**: 100% line coverage in CI, mutation testing (100% MSI on covered code), PHPStan level 8.
- **Standalone** package with its own `vendor/`: MadelineProto brings amphp dependencies that must not mix with the bots' shared vendor.

## In 30 seconds

```bash
composer install
cp examples/.env.example examples/.env   # fill in API_ID / API_HASH from https://my.telegram.org/apps
php examples/login.php                   # once: phone number, code, 2FA
php examples/userbot.php                 # starts the loop
```

Then write `.ping` in any chat: the message becomes "pong 🏓".

```php
use Bazzastyle\BazzaUserBot\Auth\OwnerOnlyMiddleware;
use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\UserBot;

$bot = UserBot::fromEnvFile(__DIR__ . '/.env');
$bot->router->middleware(new OwnerOnlyMiddleware($bot->admins));

$bot->router
    ->command('ping', fn (Context $c, string $args) => $c->edit('pong'))
    ->regex('/^hello\b/iu', fn (Context $c, array $m) => $c->reply('Hello!'));

$bot->run();
```

## How this documentation is organized

<div class="cards">
<a href="installation.html"><b>Installation and first run</b>Credentials, login, layout, first command.</a>
<a href="configuration.html"><b>Configuration</b>Every <code>.env</code> variable, logs, database.</a>
<a href="routing.html"><b>Routing, events and middleware</b>Commands, regexes, update types, <code>Context</code>, security.</a>
<a href="tl.html"><b>Typed MTProto API</b>Generated TL types, constructors and methods.</a>
<a href="deploy.html"><b>Running it continuously</b>systemd, logs, session, good practices.</a>
<a href="reference.html"><b>Class reference</b>Public API and exceptions.</a>
<a href="project.html"><b>Versions, tests and security</b>SemVer, changelog, quality, policy.</a>
</div>

## Architecture at a glance

```
 .env ─► Config ─► UserBot::fromEnvFile() ─► Router + AdminList + FileLogger (+ PDO Connection)
                                  │
                         UserBot::run()
                                  │
              MadelineProto (MTProto, session on disk)
                                  │ native updates
                         Runtime\EventBridge  ← the single coupling point
                                  │ Update + Context
                      middleware (OwnerOnlyMiddleware, …)
                                  │
        command → regex → onUpdateType → onText → fallback   (one handler per update)
```

`EventBridge` is the only class that knows MadelineProto's native events: it converts them into `Update`/`Context`, drops outgoing/incoming messages according to `HANDLE_OUTGOING`/`HANDLE_INCOMING`, drops events nobody asked for and **isolates errors**: a handler that throws is logged and never stops the loop.

> **Note:** these pages are available in Italian and English: use the button at the top right to switch language.
