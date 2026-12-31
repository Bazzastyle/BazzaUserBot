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

[🇮🇹 Italiano](README.md) · 🇬🇧 English

Framework for **Telegram userbots** (user account over MTProto) on top of [MadelineProto](https://github.com/danog/madelineproto) v8, `fromEnvFile`, `Router`, `Context`, middleware, `.env`, optional PDO.

Standalone package (its own `vendor/`): MadelineProto brings amphp dependencies that must not mix with the bots' shared vendor.

## Setup
```bash
composer install
cp .env.example examples/.env     # fill in API_ID / API_HASH from https://my.telegram.org/apps
php examples/login.php            # once: phone number, code, 2FA
php examples/userbot.php          # starts the loop
```
Then write `.ping` in any chat.

## Usage
```php
$bot = UserBot::fromEnvFile(__DIR__.'/.env');
$bot->router->middleware(new OwnerOnlyMiddleware($bot->admins));

$bot->router
    ->command('ping', fn (Context $c, string $args) => $c->edit('pong'))
    ->regex('/^hello\b/iu', fn (Context $c, array $m) => $c->reply('Hello!'))
    ->onText(fn (Context $c) => null)
    ->fallback(fn (Context $c) => null);

$bot->run();
```
Order: command → regex → `onUpdateType` → `onText` → `fallback`; one handler per update; onion-style middleware (`$next($c)` or `$c->stopPropagation()`).

- `Context::$update` (`getText`, `getChatId`, `getFromId`, `isOutgoing`, `isPrivate/isGroup/isChannel`, `raw` = native MadelineProto object).
- `Context::$api` = native MadelineProto instance (`$c->api->messages->...`).
- Helpers: `reply`, `edit`, `delete`, `react`, `sendMessage`.
- `$bot->database` (PDO, if `DB_DRIVER` is set), `$bot->logger` (PSR-3), `$bot->admins`.

## Important notes
- **Always** use `OwnerOnlyMiddleware`, otherwise anyone who writes to you can trigger your commands.
- A userbot drives a real account: flooding and aggressive automation can lead to limits or bans, and it is subject to Telegram's Terms.
- Keep session files and `.env` out of the webroot and never commit them.
- Besides messages the Router can route other events (see below); the ones you did not ask for are dropped right away.

## Events
With `onUpdateType(UpdateType::X, fn (Context $c) => ...)` you also receive events other than messages. They only arrive if you register the handler (typing and online status are very frequent).

| UpdateType | Event |
|---|---|
| `Message`, `EditedMessage`, `ServiceMessage` | new, edited and service messages |
| `DeletedMessages` | deleted messages (`$c->update->getMessageIds()`) |
| `PinnedMessages` | messages pinned/unpinned |
| `Typing` | a user is typing |
| `UserStatus` | a user's online/offline status |
| `ChatParticipant` | joins/leaves/role changes in groups and channels |
| `JoinRequest` | join requests |
| `Other` | any other native update |

The native MadelineProto object is in `$c->update->raw`. `OwnerOnlyMiddleware` only filters messages: events always pass. Example in `examples/updates/events.php`.

## Keeping it always on (systemd)
**Logs.** `APP_LOG_PATH=var/userbot.log` rotates daily: it writes to `var/userbot-YYYY-MM-DD.log` and keeps the last
`LOG_RETENTION_DAYS` days (default 7, today included; `0` = a single growing file, as before). Only files named exactly
`userbot-YYYY-MM-DD.log` are deleted: the old `var/userbot.log` is left alone (it stays there, no longer updated, delete it
by hand). The day follows `APP_TIMEZONE`. `madeline.log` belongs to MadelineProto, which truncates it by itself above
1 MB. If the login (`php login.php`) or other scripts run as a different user than the service, keep `var/` writable by
both: whoever writes first on a given day creates the file with their own permissions.

See `systemd/bazzauserbot.service.example`: copy it to `/etc/systemd/system/`, adjust `WorkingDirectory`/`ExecStart`, then `systemctl enable --now <name>`. Logs with `journalctl -u <name> -f`. Run the login (`php login.php`) **before** starting the service, and do not keep a second `php userbot.php` running on the same session.

## Typed TL types and methods
The whole MTProto API of MadelineProto (layer 239) is available here as typed objects, generated by `tools/generate-tl.php` (do not edit `src/Tl/` by hand):

- `Tl\Type\*`: one interface per TL type (709), e.g. `InputPeer`, `Updates`.
- `Tl\Constructor\*`: one `readonly` class per constructor (1827), e.g. `InputPeerUser`, with `fromArray()`, `toArray()` and `jsonSerialize()` in MadelineProto's array format (key `_`). They work both as parameters and as results.
- `Tl\Api\*`: one wrapper per namespace (915 methods), reachable through `$c->tl()`.

```php
use Bazzastyle\BazzaUserBot\Tl\Constructor\InputReplyToMessage;

$bot->router->command('history', function (Context $c, string $args): void {
    $res = $c->tl()->messages->getHistory(peer: $c->update->getChatId(), limit: 5); // Type\Messages\Messages
    foreach ($res->messages as $m) {            // list<Type\Message>
        echo $m::TL, ' ', $m->id, "\n";
    }

    $c->tl()->messages->sendMessage(
        peer: $c->update->getChatId(),
        message: 'hello',
        reply_to: new InputReplyToMessage(reply_to_msg_id: $c->update->getMessageId()),
    );
});
```
- Use named arguments: required parameters come first, but the order does not match the TL one.
- Only the object parameters (`peer`, `channel`, `filter`...) are required. The others are optional: when omitted, MadelineProto uses its own defaults (`0`, `''`, `[]`) and generates `random_id` itself.
- Where MadelineProto allows it, `peer`/`user`/`channel` also accept an id, a `@username` or the update/message object; object parameters also accept a raw array.
- MadelineProto's native options (`floodWaitLimit`, `queueId`, `cancellation`) go in `_extra: [...]`.
- If a result does not match the schema, `Tl\Support\TlException` is thrown; for untyped methods (or MadelineProto helpers such as `sendMessage()`) use `$c->api`.

**Updating after a MadelineProto upgrade** (the generator reads the installed schema; descriptions come from [MadelineProtoDocs](https://github.com/danog/MadelineProtoDocs)):
```bash
git clone --depth 1 https://github.com/danog/MadelineProtoDocs /tmp/mpdocs
php tools/generate-tl.php --docs=/tmp/mpdocs/docs/API_docs
vendor/bin/phpunit
```

**Checking alignment** with the installed MadelineProto (offline, ignores descriptions): `composer check-tl`. It exits with status 1 and lists the new, gone or changed files when the installed Telegram schema no longer matches `src/Tl/`.

## Documentation

Website (Italian and English): [https://bazzastyle.github.io/BazzaUserBot/](https://bazzastyle.github.io/BazzaUserBot/).

| Topic | Contents |
|---|---|
| [Installation and first run](docs/en/installation.md) | credentials, login, suggested layout, first command |
| [Configuration](docs/en/configuration.md) | every `.env` variable, relative paths, database, `UserBot` properties |
| [Routing, events and middleware](docs/en/routing.md) | resolution order, commands, regexes, update types, `Context`, `OwnerOnlyMiddleware` |
| [Typed MTProto API](docs/en/tl.md) | TL types, constructors and methods, `_extra`, updating after a MadelineProto upgrade |
| [Running continuously](docs/en/deploy.md) | systemd, logs, good practices |
| [Class reference](docs/en/reference.md) | public API, exceptions, tooling |
| [Tests, quality and security](docs/en/testing.md) | coverage, mutation testing, security checklist |

## Tests
```bash
vendor/bin/phpunit
```

**Mutation testing.** [Infection](https://infection.github.io/) changes the code in small ways (flips a condition, drops a call...) and checks that at least one test notices: a surviving mutant points at code the tests run but do not verify. Run it with `composer mutation` (needs Infection installed as a tool, PHP 8.3+, and a coverage driver: pcov or Xdebug). Generated code in `src/Tl/` is excluded: `composer check-tl` guards it. The `mutation.yml` workflow runs every Monday and on demand, fails under 98% MSI and, if the `STRYKER_DASHBOARD_API_KEY` secret exists, publishes the report to the Stryker dashboard. Some surviving mutants are harmless (equivalent): they are not chased at all costs.
