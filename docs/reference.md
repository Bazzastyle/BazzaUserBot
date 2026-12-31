[← README](../README.md) · 🇮🇹 Italiano · [🇬🇧 English](en/reference.md)

# Riferimento delle classi

Tutte le classi sono nel namespace radice `Bazzastyle\BazzaUserBot\` e sono `final`. L'API pubblica coperta dal [versionamento](../VERSIONING.md) comprende `UserBot`, `Router`, `Context`, `Update`, `UpdateType`, `Config`, `Env`, `AdminList`, `OwnerOnlyMiddleware`, `MiddlewareInterface`, il database, il logger, le eccezioni e le classi di `src/Tl/` (`Tl\Api`, `Tl\Type`, `Tl\Constructor`) chiamate con argomenti nominati. **Non** coperti: `EventBridge` (è il punto di contatto con MadelineProto, che lo istanzia da sé), il formato dei file di sessione e il testo dei messaggi di log.

## Mappa dei sorgenti

| Cartella | Contenuto |
|---|---|
| `src/UserBot.php` | facciata `UserBot` |
| `src/Auth/` | `AdminList`, `OwnerOnlyMiddleware` |
| `src/Config/` | `Config`, `Env` |
| `src/Database/` | `Connection`, `DriverDetector` |
| `src/Exception/` | `BazzaUserBotException`, `ConfigException`, `DatabaseException` |
| `src/Log/` | `FileLogger`, `LogSupport` |
| `src/Routing/` | `Router`, `Context`, `MiddlewareInterface` |
| `src/Runtime/` | `EventBridge` (accoppiamento con MadelineProto) |
| `src/Update/` | `Update`, `UpdateType` |
| `src/Tl/` | codice generato: `Api`, `Api\*`, `Type\*`, `Constructor\*`, `Registry`, `Support\*` |

## `UserBot`

```php
new UserBot(
    Config $config, LoggerInterface $logger, Router $router, AdminList $admins, ?Connection $database,
    string $sessionPath, bool $handleOutgoing = true, bool $handleIncoming = true, string $baseDir = '.',
)
UserBot::fromEnvFile(string $envPath): UserBot
$bot->run(): void      // avvia il loop; rimane in ascolto; esce pulito su SIGINT/SIGTERM/SIGQUIT
$bot->login(): void    // solo login/verifica sessione, poi ritorna
```

Proprietà `readonly` pubbliche: `config`, `logger`, `router`, `admins`, `database`, `sessionPath`, `handleOutgoing`, `handleIncoming`.

## `Router`

```php
new Router(array $commandPrefixes = [])      // vuoto → ['.']
->command(string $name, callable $handler): static             // handler(Context, string $args)
->regex(string $pattern, callable $handler): static            // handler(Context, array $matches)
->onUpdateType(UpdateType $type, callable $handler): static    // handler(Context); uno per tipo, l'ultimo vince
->onText(callable $handler): static                            // handler(Context)
->fallback(callable $handler): static                          // handler(Context)
->middleware(MiddlewareInterface $middleware): static
->handlesType(UpdateType $type): bool                          // c'è un handler dedicato per il tipo?
->dispatch(Context $context): void
```

Ordine: comando → regex → `onUpdateType` → `onText` → `fallback`. Un solo handler per update.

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

`Message` e `ParseMode` sono i tipi di MadelineProto (`danog\MadelineProto\EventHandler\Message`, `danog\MadelineProto\ParseMode`).

## `Update` e `UpdateType`

```php
Update::fromRaw(object $raw): Update          // deduce il tipo dall'oggetto nativo
$u->raw; $u->type
->getChatId(): ?int      ->getFromId(): ?int      ->getText(): ?string
->getMessageId(): ?int   ->getMessageIds(): array ->getReplyToMessageId(): ?int
->isOutgoing(): bool     ->isPrivate(): bool      ->isGroup(): bool      ->isChannel(): bool
```

`UpdateType` (enum con valori stringa): `Message`, `EditedMessage`, `ServiceMessage`, `DeletedMessages`, `PinnedMessages`, `Typing`, `UserStatus`, `ChatParticipant`, `JoinRequest`, `Other`; `isMessage()` è vero per i primi tre.

## Altri componenti

| Classe | Metodi pubblici principali |
|---|---|
| `Config\Config` | `fromEnvFile()`, `get()`, `has()`, `getString()`, `getInt()`, `getBool()`, `require()` |
| `Config\Env` | parser `.env` minimale (`load()`) |
| `Auth\AdminList` | `__construct(array $ids)`, `fromConfig($config, $key = 'ADMINS')`, `isAdmin(int\|string\|null)`, `isEmpty()`, `all()` |
| `Auth\OwnerOnlyMiddleware` | `__construct(AdminList)`, `process(Context, \Closure)` |
| `Routing\MiddlewareInterface` | `process(Context $context, \Closure $next): void` |
| `Database\Connection` | `fromConfig()`, `query()`, `execute()`, `insertAndGetId()`, `transaction()`, `pdo()` |
| `Database\DriverDetector` | verifica a runtime che l'estensione PDO del driver sia installata |
| `Log\FileLogger` | PSR-3; `__construct($filePath, $channel, $minLevel, $retentionDays = 0, ?$clock = null)`, `currentFilePath()` |
| `Runtime\EventBridge` | `handleUpdate()`, `getReportPeers()` — interno |
| `Tl\Api` | `$c->tl()`: proprietà per ogni namespace (`messages`, `channels`, `users`…) |
| `Tl\Support\TlObject` | interfaccia: `toArray()`, `jsonSerialize()` |
| `Tl\Support\Hydrator` | `fromArray()`, `object()`, `list()`, `deep()`, `toWire()` |
| `Tl\Registry` | `CLASSES`: nome TL → classe |

## Gerarchia delle eccezioni

Tutte estendono `Exception\BazzaUserBotException`.

| Eccezione | Quando |
|---|---|
| `BazzaUserBotException` | base; anche `reply/edit/delete/react` su un update che non è un messaggio |
| `ConfigException` | chiave `.env` mancante (`API_ID`, `API_HASH`), file `.env` assente, cartella dei log non creabile, driver PDO non disponibile |
| `DatabaseException` | qualsiasi errore PDO |
| `Tl\Support\TlException` | un valore passato o ricevuto non corrisponde al tipo TL atteso |

## Strumenti (`tools/`)

Non fanno parte dell'API pubblica né del pacchetto distribuito da Composer.

| Script | Comando Composer | Scopo |
|---|---|---|
| `generate-tl.php` (+ `tools/tl/*`) | — | rigenera `src/Tl/` dallo schema di MadelineProto (`--docs=`, `--out=`) |
| `check-tl.php` | `composer check-tl` | verifica offline che `src/Tl/` sia allineato |
| `update-tl-readme.php` | — | aggiorna layer e conteggi nei README |
| `check-coverage.php` | `composer check-coverage` | soglia di copertura |
