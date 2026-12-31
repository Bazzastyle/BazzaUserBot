[← README](../README.md) · 🇮🇹 Italiano · [🇬🇧 English](en/tl.md)

# API MTProto tipizzata (TL)

L'intera API MTProto di MadelineProto (**layer 239**) è disponibile come oggetti PHP tipizzati, generati da `tools/generate-tl.php`. **Non modificare `src/Tl/` a mano**: viene rigenerata a ogni aggiornamento di MadelineProto.

| Namespace | Cosa contiene | Quantità |
|---|---|---|
| `Tl\Type\*` | un'interfaccia per ogni **tipo TL** astratto (`InputPeer`, `Updates`, `Message`…) | 709 |
| `Tl\Constructor\*` | una classe `final readonly` per ogni **costruttore** (`InputPeerUser`, `InputReplyToMessage`…) | 1827 |
| `Tl\Api\*` | un wrapper per ogni **namespace di metodi** (`messages`, `channels`, `users`, `stories`…) | 915 metodi in 29 namespace |
| `Tl\Api` | punto d'ingresso: `$c->tl()` | — |
| `Tl\Registry` | mappa nome costruttore TL → classe | — |
| `Tl\Support\*` | `TlObject`, `ConstructorTrait`, `Hydrator`, `TlException` | — |

## Usarli da un handler

```php
use Bazzastyle\BazzaUserBot\Tl\Constructor\InputReplyToMessage;

$bot->router->command('history', function (Context $c, string $args): void {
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

`examples/updates/tl.php` — `.storia [n]` mostra gli ultimi *n* messaggi:

```php
$bot->router->command('storia', function (Context $c, string $args): void {
    $res = $c->tl()->messages->getHistory(peer: $c->update->getChatId(), limit: max(1, (int) $args ?: 5));
    $lines = [];
    foreach ($res->messages as $m) {
        $lines[] = $m::TL . ' #' . ($m->id ?? '?');
    }
    $c->reply(implode("\n", $lines) ?: 'nessun messaggio');
});
```

## Regole d'uso

- **Usa sempre argomenti nominati.** I parametri obbligatori vengono per primi, ma l'ordine non coincide con quello TL.
- **Solo i parametri oggetto** (`peer`, `channel`, `filter`…) sono obbligatori. Gli altri sono opzionali: se omessi, MadelineProto usa i propri default (`0`, `''`, `[]`) e genera da sé `random_id`.
- Dove MadelineProto lo consente, `peer`/`user`/`channel` accettano anche un **id**, uno **`@username`** o l'oggetto update/messaggio (`int|string|array|object`); i parametri oggetto accettano anche un **array grezzo**.
- Le opzioni native di MadelineProto (`floodWaitLimit`, `queueId`, `cancellation`) vanno in `_extra: [...]`.
- Se un risultato non corrisponde allo schema viene lanciata `Tl\Support\TlException`. Per i metodi non tipizzati (o per gli helper di MadelineProto come `sendMessage()`) usa `$c->api`.

```php
$c->tl()->messages->getHistory(
    peer: '@canale',
    limit: 100,
    _extra: ['floodWaitLimit' => 30],    // opzioni native di MadelineProto
);
```

## I costruttori

Ogni costruttore ha `fromArray()`, `toArray()` e `jsonSerialize()` nel formato array di MadelineProto (chiave `_`), e la costante `TL` con il nome TL (`'inputReplyToMessage'`). Funzionano sia come **parametri** sia come **risultati**.

```php
use Bazzastyle\BazzaUserBot\Tl\Constructor\InputReplyToMessage;
use Bazzastyle\BazzaUserBot\Tl\Registry;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

$reply = new InputReplyToMessage(reply_to_msg_id: 42, quote_text: 'citazione');

$reply->toArray();                 // ['_' => 'inputReplyToMessage', 'reply_to_msg_id' => 42, 'quote_text' => 'citazione']
json_encode($reply);               // idem, via JsonSerializable
InputReplyToMessage::TL;           // 'inputReplyToMessage'

$obj = Hydrator::fromArray(['_' => 'inputReplyToMessage', 'reply_to_msg_id' => 42]);   // TlObject concreto
Registry::CLASSES['inputReplyToMessage'];   // FQCN della classe
```

I campi opzionali sono `?tipo $nome = null`; le liste sono documentate come `list<Type\X>`. Tipi astratti (`Type\InputPeer`) sono interfacce implementate dai costruttori concreti (`InputPeerUser`, `InputPeerChat`, …).

`Hydrator` (in `Tl\Support`): `fromArray()` (costruttore da array con `_`), `object()` / `list()` (verifica il tipo atteso e lancia `TlException` se non corrisponde), `deep()` (idratazione ricorsiva) e `toWire()` (conversione inversa per MadelineProto).

## Aggiornare dopo un upgrade di MadelineProto

Il generatore legge lo schema TL installato; le descrizioni vengono da [MadelineProtoDocs](https://github.com/danog/MadelineProtoDocs):

```bash
git clone --depth 1 https://github.com/danog/MadelineProtoDocs /tmp/mpdocs
php tools/generate-tl.php --docs=/tmp/mpdocs/docs/API_docs
vendor/bin/phpunit
```

Opzioni: `--out=<cartella>` scrive in una cartella diversa da `src/Tl/`.

**Verifica dell'allineamento** con il MadelineProto installato (offline, ignora le descrizioni):

```bash
composer check-tl
```

Esce con stato 1 elencando i file nuovi, spariti o cambiati quando lo schema Telegram installato non coincide più con `src/Tl/`. Nel repository il workflow `regenerate-tl.yml` lo fa ogni lunedì: se il codice è cambiato rigenera `src/Tl` con le descrizioni, alza il vincolo `danog/madelineproto`, aggiorna il layer e i conteggi nei README (`tools/update-tl-readme.php`), esegue test e PHPStan e apre una pull request (bozza se qualcosa fallisce). Restano manuali: revisione, CHANGELOG, merge e tag.

> **Nota:** se Telegram **rimuove** un metodo o un costruttore, la rimozione esce in una release *minor* ed è elencata nel CHANGELOG sotto **Breaking**: non dipende dal pacchetto e non può aspettare una major. Vedi la [politica di versionamento](../VERSIONING.md).

## `$c->api`: MadelineProto nativo

Per tutto ciò che non è tipizzato, `$c->api` è l'istanza nativa (`danog\MadelineProto\EventHandler` via `EventBridge`):

```php
$c->api->messages->sendMessage(peer: $c->update->getChatId(), message: 'ciao');
$me = $c->api->getSelf();
$info = $c->api->getInfo('@username');
```

La documentazione completa dell'API nativa è su <https://docs.madelineproto.xyz/>.
