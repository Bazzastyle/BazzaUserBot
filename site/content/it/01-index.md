# BazzaUserBot — Documentazione

**BazzaUserBot** (`bazzastyle/bazzauserbot`) è un framework per **userbot Telegram** — cioè programmi che pilotano un *account utente* tramite il protocollo MTProto, non un bot creato con @BotFather — costruito sopra [MadelineProto](https://github.com/danog/madelineproto) v8. Offre un'API in stile [BazzaBot](../../BazzaBot/it/index.html): `fromEnvFile`, `Router`, `Context`, middleware, configurazione `.env` e database PDO opzionale.

| | |
|---|---|
| **Versione documentata** | 1.5.0 (30 dicembre 2026) |
| **MadelineProto** | ^8.27.1 (layer TL 239) |
| **PHP** | ^8.2 |
| **Namespace** | `Bazzastyle\BazzaUserBot\` |
| **Licenza** | MIT |

> **Sicurezza:** uno userbot controlla un **account reale**. Registra **sempre** `OwnerOnlyMiddleware`, altrimenti chiunque ti scriva può far scattare i tuoi comandi. Flood e automazione aggressiva possono portare a limitazioni o ban dell'account e sono soggetti ai Termini di Telegram. Tieni i file di sessione e il `.env` fuori dal webroot e mai nel controllo di versione.

## Userbot o bot?

| | Bot (BazzaBot) | Userbot (BazzaUserBot) |
|---|---|---|
| Identità | account bot (token da @BotFather) | il **tuo** account utente (numero di telefono) |
| Protocollo | Bot API HTTPS | MTProto (via MadelineProto) |
| Credenziali | token | `API_ID` + `API_HASH` (my.telegram.org) + login interattivo una tantum |
| Ricezione | webhook o long polling | connessione persistente, loop evento |
| Vede | solo ciò che gli viene inviato | tutto ciò che vede il tuo account (chat, gruppi, canali, messaggi in uscita) |
| Uso tipico | assistenti, moderazione, servizi pubblici | automazione personale, comandi "inline" nelle tue chat, archiviazione, strumenti |

## Caratteristiche

- **API in stile BazzaBot**: `UserBot::fromEnvFile()`, `Router` con comandi, regex, tipi di update, testo e fallback; middleware a cipolla; `Context` con helper (`reply`, `edit`, `delete`, `react`, `sendMessage`).
- **Eventi, non solo messaggi**: messaggi cancellati o fissati, typing, stato online, ingressi/uscite nei gruppi, richieste di adesione — ma solo quelli che chiedi esplicitamente.
- **API MTProto completa e tipizzata**: l'intero layer 239 come oggetti PHP (709 tipi, 1827 costruttori, 915 metodi) raggiungibile da `$c->tl()`; in alternativa l'istanza nativa di MadelineProto in `$c->api`.
- **`OwnerOnlyMiddleware`** e `AdminList` per decidere chi può comandare l'account.
- **`.env`**, database PDO opzionale (mysql/pgsql/sqlite), logger PSR-3 con rotazione giornaliera.
- **Pronto per systemd**: arresto pulito su SIGINT/SIGTERM/SIGQUIT, unit di esempio.
- **Qualità**: copertura 100% delle righe in CI, mutation testing (MSI 100% sul codice coperto), PHPStan livello 8.
- Pacchetto **autonomo** con il proprio `vendor/`: MadelineProto porta dipendenze amphp che non devono mischiarsi con il vendor condiviso dei bot.

## In 30 secondi

```bash
composer install
cp examples/.env.example examples/.env   # compila API_ID / API_HASH da https://my.telegram.org/apps
php examples/login.php                   # una volta: numero di telefono, codice, 2FA
php examples/userbot.php                 # avvia il loop
```

Poi scrivi `.ping` in una qualsiasi chat: il messaggio diventa «pong 🏓».

```php
use Bazzastyle\BazzaUserBot\Auth\OwnerOnlyMiddleware;
use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\UserBot;

$bot = UserBot::fromEnvFile(__DIR__ . '/.env');
$bot->router->middleware(new OwnerOnlyMiddleware($bot->admins));

$bot->router
    ->command('ping', fn (Context $c, string $args) => $c->edit('pong'))
    ->regex('/^ciao\b/iu', fn (Context $c, array $m) => $c->reply('Ciao!'));

$bot->run();
```

## Come è organizzata questa documentazione

<div class="cards">
<a href="installation.html"><b>Installazione e primo avvio</b>Credenziali, login, struttura, primo comando.</a>
<a href="configuration.html"><b>Configurazione</b>Tutte le variabili <code>.env</code>, log, database.</a>
<a href="routing.html"><b>Routing, eventi e middleware</b>Comandi, regex, tipi di update, <code>Context</code>, sicurezza.</a>
<a href="tl.html"><b>API MTProto tipizzata</b>Tipi, costruttori e metodi TL generati.</a>
<a href="deploy.html"><b>Esecuzione continua</b>systemd, log, sessione, buone pratiche.</a>
<a href="reference.html"><b>Riferimento classi</b>API pubblica ed eccezioni.</a>
<a href="project.html"><b>Versioni, test e sicurezza</b>SemVer, changelog, qualità, policy.</a>
</div>

## Architettura in breve

```
 .env ─► Config ─► UserBot::fromEnvFile() ─► Router + AdminList + FileLogger (+ Connection PDO)
                                  │
                         UserBot::run()
                                  │
              MadelineProto (MTProto, sessione su disco)
                                  │ update nativi
                         Runtime\EventBridge  ← unico punto di accoppiamento
                                  │ Update + Context
                      middleware (OwnerOnlyMiddleware, …)
                                  │
        command → regex → onUpdateType → onText → fallback   (un solo handler per update)
```

`EventBridge` è l'unica classe che conosce gli eventi nativi di MadelineProto: li converte in `Update`/`Context`, scarta i messaggi in uscita/entrata secondo `HANDLE_OUTGOING`/`HANDLE_INCOMING`, scarta gli eventi non richiesti e **isola gli errori**: un handler che solleva un'eccezione viene loggato e non ferma mai il loop.

> **Nota:** le pagine sono disponibili in italiano e in inglese: usa il pulsante in alto a destra per cambiare lingua.
