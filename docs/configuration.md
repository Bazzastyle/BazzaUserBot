[← README](../README.md) · 🇮🇹 Italiano · [🇬🇧 English](en/configuration.md)

# Configurazione

La configurazione arriva da un file `.env` (più eventuali variabili d'ambiente reali, che hanno la precedenza). Il modello è `examples/.env.example`. `UserBot::fromEnvFile($path)` la legge e assembla `Config`, `FileLogger`, `Router`, `AdminList` ed eventualmente `Connection`.

## Percorsi relativi

I percorsi **relativi** (`SESSION_PATH`, `APP_LOG_PATH`, `MADELINE_LOG_PATH`) sono risolti rispetto alla **cartella del `.env`**, non alla directory di lavoro: lo userbot funziona anche se lanciato da un'altra cartella (ad esempio da systemd). I percorsi assoluti (che iniziano con `/`) restano invariati.

## Riferimento delle variabili

### Credenziali e sessione

| Variabile | Default | Descrizione |
|---|---|---|
| `API_ID` | — | **Obbligatoria.** Da <https://my.telegram.org/apps>. |
| `API_HASH` | — | **Obbligatoria.** Idem. È un segreto: non committarlo. |
| `SESSION_PATH` | `var/session.madeline` | Dove MadelineProto salva la sessione (contiene le chiavi dell'account: proteggila). |

### Routing e controllo degli accessi

| Variabile | Default | Descrizione |
|---|---|---|
| `COMMAND_PREFIXES` | `.` | Prefissi dei comandi separati da virgola (es. `.,/`). Se la lista è vuota vale `.`. I prefissi più lunghi sono provati per primi. |
| `ADMINS` | vuoto | ID utente numerici (separati da virgola) autorizzati **oltre** all'account stesso. Popolano `$bot->admins`. Sono anche i destinatari dei report di errore di MadelineProto (`getReportPeers()`). |
| `HANDLE_OUTGOING` | `true` | Instrada al Router i messaggi **inviati** dal tuo account. |
| `HANDLE_INCOMING` | `true` | Instrada al Router i messaggi **ricevuti**. |

> **Nota:** `HANDLE_OUTGOING`/`HANDLE_INCOMING` valgono solo per i *messaggi*. Gli altri eventi (cancellazioni, typing, …) seguono la regola «arrivano solo se registri un `onUpdateType()`». Se lo userbot è solo tuo e non usi `ADMINS` puoi mettere `HANDLE_INCOMING=false`: i comandi li scrivi tu (messaggi in uscita) e non processi tutto il traffico in arrivo. Con `ADMINS` valorizzato lascialo a `true`, perché i loro comandi arrivano come messaggi in entrata.

### Log

| Variabile | Default | Descrizione |
|---|---|---|
| `APP_DEBUG` | `false` | `true`: log applicativo a livello `debug` e MadelineProto a `VERBOSE` (altrimenti `info` e `WARNING`). |
| `APP_LOG_PATH` | `var/userbot.log` | Log dell'applicazione (PSR-3). Con la rotazione diventa `var/userbot-AAAA-MM-GG.log`. |
| `LOG_RETENTION_DAYS` | `7` | Giorni conservati (oggi compreso). `0` = un solo file che cresce. |
| `MADELINE_LOG_PATH` | `var/madeline.log` | Log di MadelineProto. Non ruota: lo tronca da sé sopra 1 MB. |
| `APP_TIMEZONE` | — | Se impostata, `date_default_timezone_set()` (decide anche il cambio di giorno dei log). Nell'esempio `Europe/Rome`. |

La cartella dei log viene creata automaticamente; se non è possibile creare quella di `MADELINE_LOG_PATH` viene lanciata una `ConfigException`.

### Database (opzionale)

| Variabile | Descrizione |
|---|---|
| `DB_DRIVER` | `mysql`, `pgsql` o `sqlite`. Vuoto = nessun database (`$bot->database` è `null`). |
| `DB_HOST`, `DB_PORT` | host e porta (con sqlite `DB_HOST` è il percorso del file, o `:memory:`). |
| `DB_NAME`, `DB_USER`, `DB_PASSWORD` | database e credenziali. |
| `DB_CHARSET` | charset (default `utf8mb4`). |

L'API è identica a quella di BazzaBot (`Bazzastyle\BazzaUserBot\Database\Connection`):

```php
if ($bot->database !== null) {
    $rows = $bot->database->query(
        'SELECT * FROM notes WHERE chat_id = :c ORDER BY id DESC LIMIT 5',
        [['c', $c->update->getChatId(), 'int']],      // tuple [nome, valore, 'str'|'int'|'bool'|'null']
    );

    $bot->database->execute(
        'INSERT INTO notes (chat_id, text) VALUES (:c, :t)',
        [['c', $c->update->getChatId(), 'int'], ['t', $args, 'str']],
    );
}
```

Metodi: `query()`, `execute()`, `insertAndGetId()`, `transaction(\Closure)`, `pdo()`. Gli errori diventano `DatabaseException`; un driver PDO mancante dà una `ConfigException` con il nome dell'estensione da abilitare. Ricorda di usare `use ($bot)` nelle closure che accedono a `$bot->database`.

## L'esempio completo

```dotenv
# Credenziali da https://my.telegram.org/apps
API_ID=
API_HASH=

# Sessione MadelineProto (percorsi relativi = relativi alla cartella del .env)
SESSION_PATH=var/session.madeline

# Prefissi dei comandi, separati da virgola
COMMAND_PREFIXES=.,/

# Id utente (separati da virgola) autorizzati oltre all'account stesso
ADMINS=

# Quali messaggi instradare al Router
HANDLE_OUTGOING=true
HANDLE_INCOMING=true

APP_DEBUG=false
APP_LOG_PATH=var/userbot.log
LOG_RETENTION_DAYS=7
MADELINE_LOG_PATH=var/madeline.log
APP_TIMEZONE=Europe/Rome

# Database opzionale (vuoto = disattivato): mysql | pgsql | sqlite
DB_DRIVER=
DB_HOST=
DB_PORT=
DB_NAME=
DB_USER=
DB_PASSWORD=
DB_CHARSET=utf8mb4
```

## La classe `Config`

```php
use Bazzastyle\BazzaUserBot\Config\Config;

$config = Config::fromEnvFile(__DIR__ . '/.env');
// oppure da $bot->config

$config->getString('SESSION_PATH', 'var/session.madeline');  // ?string
$config->getInt('LOG_RETENTION_DAYS', 7);                    // ?int
$config->getBool('APP_DEBUG');                               // bool (default false)
$config->has('DB_DRIVER');                                   // bool
$config->require('API_ID');                                  // mixed, ConfigException se manca
```

Il parser `.env` (`Config\Env`) è minimale: `CHIAVE=valore`, apici singoli/doppi, commenti `#`, nessuna interpolazione. Un file mancante dà una `ConfigException`.

## Le proprietà di `UserBot`

`UserBot` è una facciata con proprietà `readonly` pubbliche:

| Proprietà | Tipo | Descrizione |
|---|---|---|
| `config` | `Config` | configurazione |
| `logger` | `LoggerInterface` | logger PSR-3 (`FileLogger`) |
| `router` | `Router` | dove registrare gli handler |
| `admins` | `AdminList` | ID autorizzati da `ADMINS` |
| `database` | `?Connection` | connessione PDO se `DB_DRIVER` è impostato |
| `sessionPath` | `string` | percorso risolto della sessione |
| `handleOutgoing` / `handleIncoming` | `bool` | filtri sui messaggi |

`UserBot::fromEnvFile()` configura MadelineProto con `API_ID`/`API_HASH`, logger su file (`MADELINE_LOG_PATH`, livello `WARNING`, o `VERBOSE` con `APP_DEBUG`) e usa la sessione di `SESSION_PATH`.
