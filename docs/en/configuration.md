[← README](../../README.en.md) · [🇮🇹 Italiano](../configuration.md) · 🇬🇧 English

# Configuration

Configuration comes from a `.env` file (plus any real environment variables, which take precedence). The template is `examples/.env.example`. `UserBot::fromEnvFile($path)` reads it and assembles `Config`, `FileLogger`, `Router`, `AdminList` and, optionally, `Connection`.

## Relative paths

**Relative** paths (`SESSION_PATH`, `APP_LOG_PATH`, `MADELINE_LOG_PATH`) are resolved against the **`.env` folder**, not the working directory: the userbot works even when launched from another folder (for instance by systemd). Absolute paths (starting with `/`) are left untouched.

## Variable reference

### Credentials and session

| Variable | Default | Description |
|---|---|---|
| `API_ID` | — | **Required.** From <https://my.telegram.org/apps>. |
| `API_HASH` | — | **Required.** Same. It is a secret: do not commit it. |
| `SESSION_PATH` | `var/session.madeline` | Where MadelineProto saves the session (it holds the account's keys: protect it). |

### Routing and access control

| Variable | Default | Description |
|---|---|---|
| `COMMAND_PREFIXES` | `.` | Comma-separated command prefixes (e.g. `.,/`). An empty list means `.`. Longer prefixes are tried first. |
| `ADMINS` | empty | Numeric user IDs (comma-separated) allowed **in addition to** the account itself. They populate `$bot->admins`. They are also the recipients of MadelineProto's error reports (`getReportPeers()`). |
| `HANDLE_OUTGOING` | `true` | Routes messages **sent** by your account to the Router. |
| `HANDLE_INCOMING` | `true` | Routes **received** messages to the Router. |

> **Note:** `HANDLE_OUTGOING`/`HANDLE_INCOMING` only apply to *messages*. Other events (deletions, typing, …) follow the rule "they arrive only if you register an `onUpdateType()`". If the userbot is only yours and you do not use `ADMINS` you can set `HANDLE_INCOMING=false`: you type the commands yourself (outgoing messages) and do not process all the incoming traffic. With `ADMINS` set, leave it `true`, because their commands arrive as incoming messages.

### Logging

| Variable | Default | Description |
|---|---|---|
| `APP_DEBUG` | `false` | `true`: application log at `debug` level and MadelineProto at `VERBOSE` (otherwise `info` and `WARNING`). |
| `APP_LOG_PATH` | `var/userbot.log` | Application log (PSR-3). With rotation it becomes `var/userbot-YYYY-MM-DD.log`. |
| `LOG_RETENTION_DAYS` | `7` | Days kept (today included). `0` = a single growing file. |
| `MADELINE_LOG_PATH` | `var/madeline.log` | MadelineProto's log. Does not rotate: it truncates itself above 1 MB. |
| `APP_TIMEZONE` | — | If set, calls `date_default_timezone_set()` (it also decides the log day boundary). `Europe/Rome` in the example. |

The log folder is created automatically; if the `MADELINE_LOG_PATH` folder cannot be created a `ConfigException` is thrown.

### Database (optional)

| Variable | Description |
|---|---|
| `DB_DRIVER` | `mysql`, `pgsql` or `sqlite`. Empty = no database (`$bot->database` is `null`). |
| `DB_HOST`, `DB_PORT` | host and port (with sqlite `DB_HOST` is the file path, or `:memory:`). |
| `DB_NAME`, `DB_USER`, `DB_PASSWORD` | database and credentials. |
| `DB_CHARSET` | charset (default `utf8mb4`). |

The API is identical to BazzaBot's (`Bazzastyle\BazzaUserBot\Database\Connection`):

```php
if ($bot->database !== null) {
    $rows = $bot->database->query(
        'SELECT * FROM notes WHERE chat_id = :c ORDER BY id DESC LIMIT 5',
        [['c', $c->update->getChatId(), 'int']],      // tuples [name, value, 'str'|'int'|'bool'|'null']
    );

    $bot->database->execute(
        'INSERT INTO notes (chat_id, text) VALUES (:c, :t)',
        [['c', $c->update->getChatId(), 'int'], ['t', $args, 'str']],
    );
}
```

Methods: `query()`, `execute()`, `insertAndGetId()`, `transaction(\Closure)`, `pdo()`. Errors become `DatabaseException`; a missing PDO driver gives a `ConfigException` with the name of the extension to enable. Remember to use `use ($bot)` in closures that access `$bot->database`.

## The complete example

```dotenv
# Credentials from https://my.telegram.org/apps
API_ID=
API_HASH=

# MadelineProto session (relative paths are relative to the .env folder)
SESSION_PATH=var/session.madeline

# Command prefixes, comma-separated
COMMAND_PREFIXES=.,/

# User ids (comma-separated) allowed besides the account itself
ADMINS=

# Which messages to route to the Router
HANDLE_OUTGOING=true
HANDLE_INCOMING=true

APP_DEBUG=false
APP_LOG_PATH=var/userbot.log
LOG_RETENTION_DAYS=7
MADELINE_LOG_PATH=var/madeline.log
APP_TIMEZONE=Europe/Rome

# Optional database (empty = disabled): mysql | pgsql | sqlite
DB_DRIVER=
DB_HOST=
DB_PORT=
DB_NAME=
DB_USER=
DB_PASSWORD=
DB_CHARSET=utf8mb4
```

## The `Config` class

```php
use Bazzastyle\BazzaUserBot\Config\Config;

$config = Config::fromEnvFile(__DIR__ . '/.env');
// or from $bot->config

$config->getString('SESSION_PATH', 'var/session.madeline');  // ?string
$config->getInt('LOG_RETENTION_DAYS', 7);                    // ?int
$config->getBool('APP_DEBUG');                               // bool (default false)
$config->has('DB_DRIVER');                                   // bool
$config->require('API_ID');                                  // mixed, ConfigException if missing
```

The `.env` parser (`Config\Env`) is minimal: `KEY=value`, single/double quotes, `#` comments, no interpolation. A missing file gives a `ConfigException`.

## The properties of `UserBot`

`UserBot` is a facade with public `readonly` properties:

| Property | Type | Description |
|---|---|---|
| `config` | `Config` | configuration |
| `logger` | `LoggerInterface` | PSR-3 logger (`FileLogger`) |
| `router` | `Router` | where to register handlers |
| `admins` | `AdminList` | IDs allowed by `ADMINS` |
| `database` | `?Connection` | PDO connection if `DB_DRIVER` is set |
| `sessionPath` | `string` | resolved session path |
| `handleOutgoing` / `handleIncoming` | `bool` | message filters |

`UserBot::fromEnvFile()` configures MadelineProto with `API_ID`/`API_HASH`, a file logger (`MADELINE_LOG_PATH`, `WARNING` level, or `VERBOSE` with `APP_DEBUG`) and uses the session in `SESSION_PATH`.
