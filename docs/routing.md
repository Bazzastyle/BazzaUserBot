[← README](../README.md) · 🇮🇹 Italiano · [🇬🇧 English](en/routing.md)

# Routing, eventi e middleware

## L'ordine di risoluzione

Il `Router` smista ogni update a **un solo** handler (niente fallthrough), dopo aver eseguito la pipeline di middleware. L'ordine è:

1. **`command()`**: se il testo inizia con un prefisso configurato seguito dal nome di un comando registrato.
2. **`regex()`**: la prima regex (in ordine di registrazione) che corrisponde al testo.
3. **`onUpdateType()`**: l'handler del tipo di update (uno per tipo).
4. **`onText()`**: messaggi con testo che nessuno ha gestito.
5. **`fallback()`**: ultima spiaggia.

```php
use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\Update\UpdateType;

$bot->router
    ->command('ping', fn (Context $c, string $args) => $c->edit('pong'))
    ->regex('/^hello\b/iu', fn (Context $c, array $m) => $c->reply('Hello!'))
    ->onUpdateType(UpdateType::EditedMessage, fn (Context $c) => $c->logger->info('messaggio modificato'))
    ->onText(fn (Context $c) => null)
    ->fallback(fn (Context $c) => null);
```

Tutti i metodi di registrazione restituiscono `static` e sono concatenabili.

> **Nota:** la registrazione degli handler avviene sempre nel codice dello userbot: il framework non scansiona mai il filesystem. Il `glob()` in `bootstrap.php` è codice tuo.

## Comandi

`command('ping', $handler)` si registra **senza prefisso**: lo stesso handler scatta con qualunque prefisso di `COMMAND_PREFIXES` (`.ping`, `/ping`…). Il nome è insensibile alle maiuscole e un eventuale `@suffisso` viene ignorato (`/ping@qualcosa`).

```php
$bot->router->command('echo', function (Context $c, string $args): void {
    // ".echo ciao a tutti"  ->  $args = "ciao a tutti"
    $c->edit($args !== '' ? $args : '…');
});
```

- Il pattern è `^(?:prefissi)([a-zA-Z0-9_]+)(?:@\S+)?(?:\s+(.*))?$` con i flag `s` e `u`: gli argomenti possono contenere a-capo e testo Unicode.
- Se il prefisso è di più caratteri (es. `!!`) funziona allo stesso modo; i prefissi sono ordinati dal più lungo, così uno contenuto in un altro non vince per caso.
- Con `COMMAND_PREFIXES` vuoto il prefisso di default è `.`.
- Se passi a `command()` un nome che inizia con uno dei prefissi di un solo carattere configurati, il prefisso viene tolto: con `.` tra i prefissi, `command('.ping')` equivale a `command('ping')`.

## Regex

```php
$bot->router->regex('/^(?<cmd>wiki)\s+(?<q>.+)$/iu', function (Context $c, array $m): void {
    $c->reply('Cerco: ' . $m['q']);   // $m è il risultato di preg_match: indici e gruppi con nome
});
```

Le regex sono PCRE complete, provate in ordine di registrazione sul testo. Un comando registrato ha la precedenza sulle regex.

## Tipi di update (`UpdateType`) ed eventi

Con `onUpdateType(UpdateType::X, fn (Context $c) => …)` ricevi anche eventi diversi dai messaggi. **Arrivano solo se registri l'handler**: typing e stato online sono molto frequenti e gli eventi non richiesti vengono scartati subito da `EventBridge`.

| `UpdateType` | Evento | Oggetto in `$c->update->raw` |
|---|---|---|
| `Message` | nuovo messaggio | `EventHandler\Message` (`PrivateMessage` / `GroupMessage` / `ChannelMessage`) |
| `EditedMessage` | messaggio modificato (ha `editDate`) | `EventHandler\Message` |
| `ServiceMessage` | messaggio di servizio («X è entrato», titolo cambiato…) | `Message\ServiceMessage` |
| `DeletedMessages` | messaggi cancellati (`$c->update->getMessageIds()`) | `EventHandler\Delete` |
| `PinnedMessages` | messaggi fissati/sbloccati | `EventHandler\Pinned` |
| `Typing` | un utente sta scrivendo | `EventHandler\Typing` |
| `UserStatus` | stato online/offline | `EventHandler\User\Status` |
| `ChatParticipant` | ingressi/uscite/cambi di ruolo in gruppi e canali | `Channel\ChannelParticipant` |
| `JoinRequest` | richieste di adesione | `EventHandler\ChatInviteRequester` |
| `Other` | qualsiasi altro update nativo | oggetto nativo di MadelineProto |

`UpdateType::isMessage()` è vero per `Message`, `EditedMessage` e `ServiceMessage`: per questi tipi valgono i filtri `HANDLE_OUTGOING`/`HANDLE_INCOMING` e il Router riceve sempre l'update (anche senza un handler dedicato, perché possono contenere comandi).

`examples/updates/events.php`:

```php
$bot->router
    ->onUpdateType(UpdateType::DeletedMessages, function (Context $c): void {
        $c->logger->info('Cancellati {n} messaggi in chat {chat}', [
            'n' => count($c->update->getMessageIds()),
            'chat' => $c->update->getChatId() ?? '?',
        ]);
    })
    ->onUpdateType(UpdateType::ChatParticipant, function (Context $c): void {
        $c->logger->info('Cambio partecipante in {chat}: utente {user}', [
            'chat' => $c->update->getChatId() ?? '?',
            'user' => $c->update->getFromId() ?? '?',
        ]);
    });
```

> **Attenzione:** un handler registrato con `onUpdateType(UpdateType::Message, …)` viene provato **dopo** comandi e regex; `onUpdateType(UpdateType::Typing, …)` invece intercetta tutti i typing. Ricorda: un solo handler per tipo, l'ultimo registrato vince.

## L'oggetto `Update`

`Bazzastyle\BazzaUserBot\Update\Update` avvolge l'oggetto nativo di MadelineProto (in `->raw`) leggendone le proprietà in modo difensivo (funziona anche con oggetti finti nei test):

| Membro | Restituisce |
|---|---|
| `->type` | `UpdateType` |
| `->raw` | oggetto nativo di MadelineProto (per tutto il resto) |
| `getChatId()` | `?int` |
| `getFromId()` | `?int` — il mittente o, per gli altri eventi, l'utente coinvolto |
| `getText()` | `?string` — testo o didascalia (null se vuoto) |
| `getMessageId()` | `?int` |
| `getMessageIds()` | `int[]` — id coinvolti (cancellati o fissati), vuoto altrimenti |
| `getReplyToMessageId()` | `?int` |
| `isOutgoing()` | `bool` — inviato dal tuo account |
| `isPrivate()` / `isGroup()` / `isChannel()` | `bool` — tipo di chat del messaggio |

## Il `Context`

```php
new Context(Update $update, object $api, LoggerInterface $logger)
```

| Membro | Descrizione |
|---|---|
| `$c->update` | l'`Update` corrente |
| `$c->api` | l'istanza **nativa** di MadelineProto: `$c->api->messages->…`, `$c->api->sendMessage(...)` |
| `$c->logger` | logger PSR-3 |
| `$c->tl()` | metodi TL tipizzati (vedi [API MTProto tipizzata](tl.md)) |
| `reply($text, $parseMode)` | risponde al messaggio corrente, citandolo |
| `edit($text, $parseMode)` | modifica il messaggio corrente se è tuo; per i messaggi altrui risponde con un nuovo messaggio (`replyOrEdit()` di MadelineProto) |
| `delete(bool $revoke = true)` | cancella il messaggio corrente (per tutti con `$revoke`) |
| `react(string\|int $reaction)` | aggiunge una reazione (emoji o id) |
| `sendMessage($peer, $text, $parseMode)` | invia in un'altra chat (id, `@username` o link) |
| `set()` / `get()` / `has()` | attributi per passare dati dai middleware agli handler |
| `stopPropagation()` / `isPropagationStopped()` | ferma la pipeline |

`reply`, `edit`, `delete` e `react` richiedono che l'update sia un **messaggio**: su altri tipi (`Typing`, `DeletedMessages`…) lanciano `BazzaUserBotException`.

Il `ParseMode` è quello di MadelineProto (`danog\MadelineProto\ParseMode::TEXT|HTML|MARKDOWN`, default `TEXT`):

```php
use danog\MadelineProto\ParseMode;

$bot->router->command('b', function (Context $c, string $args): void {
    $c->edit('<b>' . htmlspecialchars($args) . '</b>', ParseMode::HTML);
});

$bot->router->command('dm', function (Context $c, string $args): void {
    $c->sendMessage('@qualcuno', $args);          // ad un'altra chat
    $c->react('👍');                              // reazione al messaggio corrente
});
```

Per tutto ciò che gli helper non coprono usa `$c->api` (MadelineProto nativo) oppure i metodi tipizzati di `$c->tl()`.

## Middleware

Un middleware implementa `Routing\MiddlewareInterface` con `process(Context $context, \Closure $next): void`. La pipeline è "a cipolla": ogni middleware chiama `$next($context)` per proseguire oppure `$context->stopPropagation()` per fermarsi. I middleware girano nell'ordine di registrazione e **prima** del routing.

```php
use Bazzastyle\BazzaUserBot\Routing\{Context, MiddlewareInterface};

final class Cooldown implements MiddlewareInterface
{
    private float $last = 0.0;

    public function process(Context $context, \Closure $next): void
    {
        if (microtime(true) - $this->last < 1.0) {
            $context->stopPropagation();   // max un comando al secondo
            return;
        }
        $this->last = microtime(true);
        $next($context);
    }
}

$bot->router->middleware(new Cooldown());
```

### `OwnerOnlyMiddleware` — sempre!

```php
use Bazzastyle\BazzaUserBot\Auth\OwnerOnlyMiddleware;

$bot->router->middleware(new OwnerOnlyMiddleware($bot->admins));
```

- Per `Message` e `EditedMessage` lascia passare **solo** i messaggi inviati dall'account stesso (`isOutgoing()`) o da un utente in `ADMINS`; tutti gli altri vengono fermati con `stopPropagation()`.
- Gli altri eventi (typing, stato, ingressi, cancellazioni, **messaggi di servizio** come «X è entrato») passano sempre: non possono contenere comandi e arrivano al Router solo se li hai richiesti con `onUpdateType()`.
- **Senza questo middleware chiunque ti scriva può far scattare i tuoi comandi.**

### `AdminList`

```php
use Bazzastyle\BazzaUserBot\Auth\AdminList;

$admins = new AdminList([111111111, 222222222]);   // oppure AdminList::fromConfig($config) da ADMINS
$admins->isAdmin(111111111);   // true
$admins->isAdmin(null);        // false
$admins->all();                // [111111111, 222222222]
$admins->isEmpty();
```

Gli ID sono mantenuti come lista di interi unici. `fromConfig()` lascia a `AdminList` il compito di ignorare spazi e voci vuote.

## Gestione degli errori negli handler

`EventBridge` avvolge ogni dispatch in un `try/catch (\Throwable)`: l'eccezione viene scritta nel log (`Eccezione nell'handler: …`) e **il loop continua**. Un bug in un comando non ferma mai lo userbot.
