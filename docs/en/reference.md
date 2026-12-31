[← README](../../README.en.md) · [🇮🇹 Italiano](../reference.md) · 🇬🇧 English

# Class reference

All classes live in the root namespace `Bazzastyle\BazzaUserBot\` and are `final`. The public API covered by the [versioning policy](../../VERSIONING.en.md) includes `UserBot`, `Router`, `Context`, `Update`, `UpdateType`, `Config`, `Env`, `AdminList`, `OwnerOnlyMiddleware`, `MiddlewareInterface`, the database, the logger, the exceptions and the classes in `src/Tl/` (`Tl\Api`, `Tl\Type`, `Tl\Constructor`) called with named arguments. **Not** covered: `EventBridge` (it is the point of contact with MadelineProto, which instantiates it itself), the format of the session files and the text of log messages.

## Source map

| Folder | Contents |
|---|---|
| `src/UserBot.php` | the `UserBot` facade |
| `src/Auth/` | `AdminList`, `OwnerOnlyMiddleware` |
| `src/Config/` | `Config`, `Env` |
| `src/Database/` | `Connection`, `DriverDetector` |
| `src/Exception/` | `BazzaUserBotException`, `ConfigException`, `DatabaseException` |
| `src/Log/` | `FileLogger`, `LogSupport` |
| `src/Routing/` | `Router`, `Context`, `MiddlewareInterface` |
| `src/Runtime/` | `EventBridge` (coupling with MadelineProto) |
| `src/Update/` | `Update`, `UpdateType` |
| `src/Tl/` | generated code: `Api`, `Api\*`, `Type\*`, `Constructor\*`, `Registry`, `Support\*` |

## `UserBot`

```php
new UserBot(
    Config $config, LoggerInterface $logger, Router $router, AdminList $admins, ?Connection $database,
    string $sessionPath, bool $handleOutgoing = true, bool $handleIncoming = true, string $baseDir = '.',
)
UserBot::fromEnvFile(string $envPath): UserBot
$bot->run(): void      // starts the loop; keeps listening; exits cleanly on SIGINT/SIGTERM/SIGQUIT
$bot->login(): void    // login/session check only, then returns
```

Public `readonly` properties: `config`, `logger`, `router`, `admins`, `database`, `sessionPath`, `handleOutgoing`, `handleIncoming`.

## `Router`

```php
new Router(array $commandPrefixes = [])      // empty → ['.']
->command(string $name, callable $handler): static             // handler(Context, string $args)
->regex(string $pattern, callable $handler): static            // handler(Context, array $matches)
->onUpdateType(UpdateType $type, callable $handler): static    // handler(Context); one per type, last wins
->onText(callable $handler): static                            // handler(Context)
->fallback(callable $handler): static                          // handler(Context)
->middleware(MiddlewareInterface $middleware): static
->handlesType(UpdateType $type): bool                          // is there a dedicated handler for the type?
->dispatch(Context $context): void
```

Order: command → regex → `onUpdateType` → `onText` → `fallback`. One handler per update.

## `Context`

```php
new Context(Update $update, object $api, LoggerInterface $logger)
$c->update; $c->api; $c->logger                                   // readonly
->tl(): Tl\Api
->reply(string $text, ParseMode $parseMode = ParseMode::TEXT): Message
->edit(string $text, ParseMode $parseMode = ParseMode::TEXT): Message
->delete(bool $revoke = true): void
->react(string|int $reaction): void
->sendMessage(int|string $peer, string $text, ParseMode $parseMode = ParseMode::TEXT): Message
->set(string $key, mixed $value): void   ->get(string $key, mixed $default = null): mixed   ->has(string $key): bool
->stopPropagation(): void                ->isPropagationStopped(): bool
```

`Message` and `ParseMode` are MadelineProto's types (`danog\MadelineProto\EventHandler\Message`, `danog\MadelineProto\ParseMode`).

## `Update` and `UpdateType`

```php
Update::fromRaw(object $raw): Update          // infers the type from the native object
$u->raw; $u->type
->getChatId(): ?int      ->getFromId(): ?int      ->getText(): ?string
->getMessageId(): ?int   ->getMessageIds(): array ->getReplyToMessageId(): ?int
->isOutgoing(): bool     ->isPrivate(): bool      ->isGroup(): bool      ->isChannel(): bool
```

`UpdateType` (string-backed enum): `Message`, `EditedMessage`, `ServiceMessage`, `DeletedMessages`, `PinnedMessages`, `Typing`, `UserStatus`, `ChatParticipant`, `JoinRequest`, `Other`; `isMessage()` is true for the first three.

## Other components

| Class | Main public methods |
|---|---|
| `Config\Config` | `fromEnvFile()`, `get()`, `has()`, `getString()`, `getInt()`, `getBool()`, `require()` |
| `Config\Env` | minimal `.env` parser (`load()`) |
| `Auth\AdminList` | `__construct(array $ids)`, `fromConfig($config, $key = 'ADMINS')`, `isAdmin(int\|string\|null)`, `isEmpty()`, `all()` |
| `Auth\OwnerOnlyMiddleware` | `__construct(AdminList)`, `process(Context, \Closure)` |
| `Routing\MiddlewareInterface` | `process(Context $context, \Closure $next): void` |
| `Database\Connection` | `fromConfig()`, `query()`, `execute()`, `insertAndGetId()`, `transaction()`, `pdo()` |
| `Database\DriverDetector` | checks at runtime that the driver's PDO extension is installed |
| `Log\FileLogger` | PSR-3; `__construct($filePath, $channel, $minLevel, $retentionDays = 0, ?$clock = null)`, `currentFilePath()` |
| `Runtime\EventBridge` | `handleUpdate()`, `getReportPeers()` — internal |
| `Tl\Api` | `$c->tl()`: a property for each namespace (`messages`, `channels`, `users`…) |
| `Tl\Support\TlObject` | interface: `toArray()`, `jsonSerialize()` |
| `Tl\Support\Hydrator` | `fromArray()`, `object()`, `list()`, `deep()`, `toWire()` |
| `Tl\Registry` | `CLASSES`: TL name → class |

## Exception hierarchy

All extend `Exception\BazzaUserBotException`.

| Exception | When |
|---|---|
| `BazzaUserBotException` | base; also `reply/edit/delete/react` on an update that is not a message |
| `ConfigException` | missing `.env` key (`API_ID`, `API_HASH`), missing `.env` file, log folder cannot be created, PDO driver unavailable |
| `DatabaseException` | any PDO error |
| `Tl\Support\TlException` | a passed or received value does not match the expected TL type |

## Tooling (`tools/`)

Not part of the public API nor of the package distributed by Composer.

| Script | Composer command | Purpose |
|---|---|---|
| `generate-tl.php` (+ `tools/tl/*`) | — | regenerates `src/Tl/` from MadelineProto's schema (`--docs=`, `--out=`) |
| `check-tl.php` | `composer check-tl` | offline check that `src/Tl/` is aligned |
| `update-tl-readme.php` | — | updates layer and counts in the READMEs |
| `check-coverage.php` | `composer check-coverage` | coverage threshold |
