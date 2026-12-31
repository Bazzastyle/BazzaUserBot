[← README](../../README.en.md) · [🇮🇹 Italiano](../routing.md) · 🇬🇧 English

# Routing, events and middleware

## Resolution order

The `Router` sends every update to **a single** handler (no fallthrough), after running the middleware pipeline. The order is:

1. **`command()`**: if the text starts with a configured prefix followed by the name of a registered command.
2. **`regex()`**: the first regex (in registration order) that matches the text.
3. **`onUpdateType()`**: the handler of the update type (one per type).
4. **`onText()`**: text messages nobody handled.
5. **`fallback()`**: last resort.

```php
use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\Update\UpdateType;

$bot->router
    ->command('ping', fn (Context $c, string $args) => $c->edit('pong'))
    ->regex('/^hello\b/iu', fn (Context $c, array $m) => $c->reply('Hello!'))
    ->onUpdateType(UpdateType::EditedMessage, fn (Context $c) => $c->logger->info('message edited'))
    ->onText(fn (Context $c) => null)
    ->fallback(fn (Context $c) => null);
```

All registration methods return `static` and can be chained.

> **Note:** handlers are always registered in the userbot's own code: the framework never scans the filesystem. The `glob()` in `bootstrap.php` is your code.

## Commands

`command('ping', $handler)` is registered **without a prefix**: the same handler fires with any prefix in `COMMAND_PREFIXES` (`.ping`, `/ping`…). The name is case-insensitive and a trailing `@suffix` is ignored (`/ping@something`).

```php
$bot->router->command('echo', function (Context $c, string $args): void {
    // ".echo hello everyone"  ->  $args = "hello everyone"
    $c->edit($args !== '' ? $args : '…');
});
```

- The pattern is `^(?:prefixes)([a-zA-Z0-9_]+)(?:@\S+)?(?:\s+(.*))?$` with the `s` and `u` flags: arguments may contain newlines and Unicode text.
- A multi-character prefix (e.g. `!!`) works the same way; prefixes are sorted longest first, so one contained in another never wins by chance.
- With an empty `COMMAND_PREFIXES` the default prefix is `.`.
- If you pass `command()` a name that starts with one of the configured single-character prefixes, the prefix is stripped: with `.` among the prefixes, `command('.ping')` is the same as `command('ping')`.

## Regexes

```php
$bot->router->regex('/^(?<cmd>wiki)\s+(?<q>.+)$/iu', function (Context $c, array $m): void {
    $c->reply('Searching: ' . $m['q']);   // $m is the preg_match result: indexes and named groups
});
```

Regexes are full PCRE, tried in registration order against the text. A registered command takes precedence over regexes.

## Update types (`UpdateType`) and events

With `onUpdateType(UpdateType::X, fn (Context $c) => …)` you also receive events other than messages. **They only arrive if you register the handler**: typing and online status are very frequent, and unrequested events are dropped right away by `EventBridge`.

| `UpdateType` | Event | Object in `$c->update->raw` |
|---|---|---|
| `Message` | new message | `EventHandler\Message` (`PrivateMessage` / `GroupMessage` / `ChannelMessage`) |
| `EditedMessage` | edited message (has `editDate`) | `EventHandler\Message` |
| `ServiceMessage` | service message ("X joined", title changed…) | `Message\ServiceMessage` |
| `DeletedMessages` | deleted messages (`$c->update->getMessageIds()`) | `EventHandler\Delete` |
| `PinnedMessages` | messages pinned/unpinned | `EventHandler\Pinned` |
| `Typing` | a user is typing | `EventHandler\Typing` |
| `UserStatus` | online/offline status | `EventHandler\User\Status` |
| `ChatParticipant` | joins/leaves/role changes in groups and channels | `Channel\ChannelParticipant` |
| `JoinRequest` | join requests | `EventHandler\ChatInviteRequester` |
| `Other` | any other native update | MadelineProto native object |

`UpdateType::isMessage()` is true for `Message`, `EditedMessage` and `ServiceMessage`: for these types the `HANDLE_OUTGOING`/`HANDLE_INCOMING` filters apply and the Router always receives the update (even without a dedicated handler, because they can contain commands).

`examples/updates/events.php`:

```php
$bot->router
    ->onUpdateType(UpdateType::DeletedMessages, function (Context $c): void {
        $c->logger->info('Deleted {n} messages in chat {chat}', [
            'n' => count($c->update->getMessageIds()),
            'chat' => $c->update->getChatId() ?? '?',
        ]);
    })
    ->onUpdateType(UpdateType::ChatParticipant, function (Context $c): void {
        $c->logger->info('Participant change in {chat}: user {user}', [
            'chat' => $c->update->getChatId() ?? '?',
            'user' => $c->update->getFromId() ?? '?',
        ]);
    });
```

> **Warning:** a handler registered with `onUpdateType(UpdateType::Message, …)` is tried **after** commands and regexes; `onUpdateType(UpdateType::Typing, …)` instead intercepts every typing event. Remember: one handler per type, the last one registered wins.

## The `Update` object

`Bazzastyle\BazzaUserBot\Update\Update` wraps MadelineProto's native object (in `->raw`), reading its properties defensively (it also works with fake objects in tests):

| Member | Returns |
|---|---|
| `->type` | `UpdateType` |
| `->raw` | MadelineProto native object (for everything else) |
| `getChatId()` | `?int` |
| `getFromId()` | `?int` — the sender or, for other events, the user involved |
| `getText()` | `?string` — text or caption (null if empty) |
| `getMessageId()` | `?int` |
| `getMessageIds()` | `int[]` — ids involved (deleted or pinned), empty otherwise |
| `getReplyToMessageId()` | `?int` |
| `isOutgoing()` | `bool` — sent by your account |
| `isPrivate()` / `isGroup()` / `isChannel()` | `bool` — chat type of the message |

## The `Context`

```php
new Context(Update $update, object $api, LoggerInterface $logger)
```

| Member | Description |
|---|---|
| `$c->update` | the current `Update` |
| `$c->api` | MadelineProto's **native** instance: `$c->api->messages->…`, `$c->api->sendMessage(...)` |
| `$c->logger` | PSR-3 logger |
| `$c->tl()` | typed TL methods (see [Typed MTProto API](tl.md)) |
| `reply($text, $parseMode)` | replies to the current message, quoting it |
| `edit($text, $parseMode)` | edits the current message if it is yours; for other people's messages it replies with a new message (MadelineProto's `replyOrEdit()`) |
| `delete(bool $revoke = true)` | deletes the current message (for everyone with `$revoke`) |
| `react(string\|int $reaction)` | adds a reaction (emoji or id) |
| `sendMessage($peer, $text, $parseMode)` | sends to another chat (id, `@username` or link) |
| `set()` / `get()` / `has()` | attributes to pass data from middleware to handlers |
| `stopPropagation()` / `isPropagationStopped()` | halts the pipeline |

`reply`, `edit`, `delete` and `react` require the update to be a **message**: on other types (`Typing`, `DeletedMessages`…) they throw `BazzaUserBotException`.

`ParseMode` is MadelineProto's (`danog\MadelineProto\ParseMode::TEXT|HTML|MARKDOWN`, default `TEXT`):

```php
use danog\MadelineProto\ParseMode;

$bot->router->command('b', function (Context $c, string $args): void {
    $c->edit('<b>' . htmlspecialchars($args) . '</b>', ParseMode::HTML);
});

$bot->router->command('dm', function (Context $c, string $args): void {
    $c->sendMessage('@someone', $args);           // to another chat
    $c->react('👍');                              // reaction on the current message
});
```

For anything the helpers do not cover use `$c->api` (native MadelineProto) or the typed methods of `$c->tl()`.

## Middleware

A middleware implements `Routing\MiddlewareInterface` with `process(Context $context, \Closure $next): void`. The pipeline is "onion-style": each middleware calls `$next($context)` to continue or `$context->stopPropagation()` to stop. Middleware run in registration order and **before** routing.

```php
use Bazzastyle\BazzaUserBot\Routing\{Context, MiddlewareInterface};

final class Cooldown implements MiddlewareInterface
{
    private float $last = 0.0;

    public function process(Context $context, \Closure $next): void
    {
        if (microtime(true) - $this->last < 1.0) {
            $context->stopPropagation();   // at most one command per second
            return;
        }
        $this->last = microtime(true);
        $next($context);
    }
}

$bot->router->middleware(new Cooldown());
```

### `OwnerOnlyMiddleware` — always!

```php
use Bazzastyle\BazzaUserBot\Auth\OwnerOnlyMiddleware;

$bot->router->middleware(new OwnerOnlyMiddleware($bot->admins));
```

- For `Message` and `EditedMessage` it lets through **only** messages sent by the account itself (`isOutgoing()`) or by a user in `ADMINS`; everything else is stopped with `stopPropagation()`.
- Other events (typing, status, joins, deletions, **service messages** such as "X joined") always pass: they cannot contain commands and reach the Router only if you asked for them with `onUpdateType()`.
- **Without this middleware anyone who writes to you can trigger your commands.**

### `AdminList`

```php
use Bazzastyle\BazzaUserBot\Auth\AdminList;

$admins = new AdminList([111111111, 222222222]);   // or AdminList::fromConfig($config) from ADMINS
$admins->isAdmin(111111111);   // true
$admins->isAdmin(null);        // false
$admins->all();                // [111111111, 222222222]
$admins->isEmpty();
```

IDs are kept as a list of unique integers. `fromConfig()` leaves it to `AdminList` to ignore spaces and empty items.

## Error handling in handlers

`EventBridge` wraps every dispatch in a `try/catch (\Throwable)`: the exception is written to the log (`Eccezione nell'handler: …`) and **the loop keeps going**. A bug in one command never stops the userbot.
