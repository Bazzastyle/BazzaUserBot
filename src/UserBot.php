<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot;

use Bazzastyle\BazzaUserBot\Auth\AdminList;
use Bazzastyle\BazzaUserBot\Config\Config;
use Bazzastyle\BazzaUserBot\Database\Connection;
use Bazzastyle\BazzaUserBot\Exception\ConfigException;
use Bazzastyle\BazzaUserBot\Log\FileLogger;
use Bazzastyle\BazzaUserBot\Routing\Router;
use Bazzastyle\BazzaUserBot\Runtime\EventBridge;
use Amp\SignalException;
use danog\MadelineProto\API;
use danog\MadelineProto\Logger as MadelineLogger;
use danog\MadelineProto\Settings;
use Psr\Log\LoggerInterface;

/**
 * Facade dell'userbot: config, logger, router, admin e (opzionale) database.
 *
 *     $bot = UserBot::fromEnvFile(__DIR__.'/.env');
 *     $bot->router->command('ping', fn (Context $c) => $c->edit('pong'));
 *     $bot->run();
 */
final class UserBot
{
    public function __construct(
        public readonly Config $config,
        public readonly LoggerInterface $logger,
        public readonly Router $router,
        public readonly AdminList $admins,
        public readonly ?Connection $database,
        public readonly string $sessionPath,
        public readonly bool $handleOutgoing = true,
        public readonly bool $handleIncoming = true,
        private readonly string $baseDir = '.',
    ) {
    }

    public static function fromEnvFile(string $envPath): self
    {
        $config = Config::fromEnvFile($envPath);
        $baseDir = dirname($envPath);

        $logger = new FileLogger(
            self::resolve($baseDir, $config->getString('APP_LOG_PATH', 'var/userbot.log') ?? 'var/userbot.log'),
            'userbot',
            $config->getBool('APP_DEBUG') ? 'debug' : 'info',
            // @infection-ignore-all (getInt() never returns null when it has a default: "?? 7" is only for the type checker)
            max(0, $config->getInt('LOG_RETENTION_DAYS', 7) ?? 7),
        );

        if ($tz = $config->getString('APP_TIMEZONE')) {
            date_default_timezone_set($tz);
        }

        $prefixes = array_map('trim', explode(',', $config->getString('COMMAND_PREFIXES', '.') ?? '.'));
        $database = ($config->getString('DB_DRIVER', '') ?? '') !== '' ? Connection::fromConfig($config) : null;

        return new self(
            config: $config,
            logger: $logger,
            router: new Router($prefixes),
            admins: AdminList::fromConfig($config),
            database: $database,
            sessionPath: self::resolve($baseDir, $config->getString('SESSION_PATH', 'var/session.madeline') ?? 'var/session.madeline'),
            handleOutgoing: $config->getBool('HANDLE_OUTGOING', true),
            handleIncoming: $config->getBool('HANDLE_INCOMING', true),
            baseDir: $baseDir,
        );
    }

    /**
     * Avvia l'userbot e rimane in ascolto. Al primo avvio da CLI chiede
     * interattivamente numero e codice di login; la sessione viene poi riusata.
     */
    public function run(): void
    {
        // Apre una vera sessione Telegram: non si può eseguire nei test (la logica di arresto sta in runUntilStopped()).
        // @codeCoverageIgnoreStart
        EventBridge::$bot = $this;
        $this->runUntilStopped(fn () => EventBridge::startAndLoop($this->sessionPath, $this->madelineSettings()));
        // @codeCoverageIgnoreEnd
    }

    /**
     * Esegue il loop e lo fa finire in modo pulito quando il processo riceve SIGINT, SIGTERM o SIGQUIT
     * (systemctl stop, Ctrl+C): MadelineProto li trasforma in un'eccezione che esce dal loop dopo aver salvato
     * la sessione, e senza questo passaggio il processo terminerebbe con un errore fatale e codice di uscita 1.
     * Qualunque altro errore viene rilanciato.
     *
     * @param \Closure(): mixed $loop
     */
    private function runUntilStopped(\Closure $loop): void
    {
        try {
            $loop();
        } catch (\Throwable $e) {
            $signal = self::stopSignal($e);
            if ($signal === null) {
                throw $e;
            }
            $this->logger->info('Arresto richiesto ({signal}): esco.', ['signal' => $signal]);
        }
    }

    /** Il segnale di arresto che ha causato l'eccezione (anche se avvolta da un'altra), oppure null se è un errore vero. */
    private static function stopSignal(\Throwable $e): ?string
    {
        for ($cause = $e; $cause !== null; $cause = $cause->getPrevious()) {
            if ($cause instanceof SignalException) {
                return $cause->getMessage();
            }
        }

        return null;
    }

    /** Solo login (o verifica della sessione) senza entrare nel loop: per examples/login.php. */
    public function login(): void
    {
        // Apre una vera sessione Telegram: non si può eseguire nei test.
        // @codeCoverageIgnoreStart
        $api = new API($this->sessionPath, $this->madelineSettings());
        $api->start();
        $this->logger->info('Login riuscito come {name}', ['name' => self::accountName($api->getSelf())]);
        // @codeCoverageIgnoreEnd
    }

    /** Il nome con cui si vede l'account nel log: @username, altrimenti id, altrimenti "?". */
    private static function accountName(mixed $me): string|int
    {
        return is_array($me) ? ($me['username'] ?? $me['id'] ?? '?') : '?';
    }

    private function madelineSettings(): Settings
    {
        $settings = new Settings();
        $settings->getAppInfo()
            ->setApiId((int) $this->config->require('API_ID'))
            ->setApiHash((string) $this->config->require('API_HASH'));

        $logPath = self::resolve($this->baseDir, $this->config->getString('MADELINE_LOG_PATH', 'var/madeline.log') ?? 'var/madeline.log');
        // @infection-ignore-all (the last is_dir() only matters when another process creates the folder at the same moment)
        if (!is_dir(dirname($logPath)) && !@mkdir(dirname($logPath), 0775, true) && !is_dir(dirname($logPath))) {
            throw new ConfigException(sprintf('Impossibile creare la cartella dei log: %s', dirname($logPath)));
        }
        $settings->getLogger()
            ->setType(MadelineLogger::FILE_LOGGER)
            ->setExtra($logPath)
            ->setLevel($this->config->getBool('APP_DEBUG') ? MadelineLogger::VERBOSE : MadelineLogger::WARNING);

        return $settings;
    }

    private static function resolve(string $baseDir, string $path): string
    {
        return str_starts_with($path, '/') ? $path : rtrim($baseDir, '/') . '/' . $path;
    }
}
