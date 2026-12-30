<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Exception\ConfigException;
use Bazzastyle\BazzaUserBot\UserBot;
use danog\MadelineProto\Logger as MadelineLogger;
use danog\MadelineProto\Settings;
use PHPUnit\Framework\TestCase;

/** The facade is built from a .env file; nothing here logs in or opens a Telegram connection. */
final class UserBotTest extends TestCase
{
    private string $dir;
    private string $timezone;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/bzu_bot_' . bin2hex(random_bytes(4));
        mkdir($this->dir);
        $this->timezone = date_default_timezone_get();
    }

    protected function tearDown(): void
    {
        date_default_timezone_set($this->timezone);
        $this->remove($this->dir);
    }

    public function testDefaultsComeFromTheEnvFileFolder(): void
    {
        $bot = UserBot::fromEnvFile($this->env(['API_ID' => '1', 'API_HASH' => 'h']));

        self::assertSame($this->dir . '/var/session.madeline', $bot->sessionPath);
        self::assertTrue($bot->handleOutgoing);
        self::assertTrue($bot->handleIncoming);
        self::assertNull($bot->database);
        self::assertTrue($bot->admins->isEmpty());
        self::assertFalse($bot->router->handlesType(\Bazzastyle\BazzaUserBot\Update\UpdateType::Typing), 'nothing registered yet');

        $bot->logger->info('hello');
        $logs = glob($this->dir . '/var/userbot-*.log') ?: [];
        self::assertCount(1, $logs, 'daily rotation is on by default (7 days)');
        self::assertStringContainsString('userbot.INFO: hello', (string) file_get_contents($logs[0]));
    }

    public function testOptionsAreReadFromTheEnvFile(): void
    {
        $bot = UserBot::fromEnvFile($this->env([
            'SESSION_PATH' => '/abs/session.madeline',
            'ADMINS' => '5, 6',
            'HANDLE_OUTGOING' => 'false',
            'HANDLE_INCOMING' => '0',
            'LOG_RETENTION_DAYS' => '0',
            'APP_LOG_PATH' => 'logs/bot.log',
            'APP_TIMEZONE' => 'Asia/Tokyo',
            'DB_DRIVER' => 'sqlite',
            'DB_HOST' => ':memory:',
        ]));

        self::assertSame('/abs/session.madeline', $bot->sessionPath, 'an absolute path is kept as it is');
        self::assertSame([5, 6], $bot->admins->all());
        self::assertFalse($bot->handleOutgoing);
        self::assertFalse($bot->handleIncoming);
        self::assertSame('Asia/Tokyo', date_default_timezone_get());
        self::assertNotNull($bot->database);
        self::assertSame([['one' => 1]], $bot->database->query('SELECT 1 AS one'));

        $bot->logger->info('plain');
        self::assertFileExists($this->dir . '/logs/bot.log', 'retention 0 means one file that grows');
    }

    public function testTheCommandPrefixesAreConfigurable(): void
    {
        $bot = UserBot::fromEnvFile($this->env(['COMMAND_PREFIXES' => '., /']));
        $hits = [];
        $bot->router->command('ping', static function () use (&$hits): void {
            $hits[] = 'ping';
        });

        foreach (['.ping', '/ping', '#ping'] as $text) {
            $bot->router->dispatch(new \Bazzastyle\BazzaUserBot\Routing\Context(
                new \Bazzastyle\BazzaUserBot\Update\Update((object) ['message' => $text, 'out' => true]),
                new \stdClass(),
                $bot->logger,
            ));
        }

        self::assertSame(['ping', 'ping'], $hits, '"#" is not one of the configured prefixes');
    }

    public function testMadelineSettingsNeedTheApiCredentials(): void
    {
        $bot = UserBot::fromEnvFile($this->env([]));

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('API_ID');

        $this->settings($bot);
    }

    public function testMadelineSettingsCarryTheCredentialsAndTheLogFile(): void
    {
        $bot = UserBot::fromEnvFile($this->env(['API_ID' => '12345', 'API_HASH' => 'abcdef', 'MADELINE_LOG_PATH' => 'ml/madeline.log']));

        $settings = $this->settings($bot);

        self::assertSame(12345, $settings->getAppInfo()->getApiId());
        self::assertSame('abcdef', $settings->getAppInfo()->getApiHash());
        self::assertSame($this->dir . '/ml/madeline.log', $settings->getLogger()->getExtra());
        self::assertSame($this->levelOf(MadelineLogger::WARNING), $settings->getLogger()->getLevel());
        self::assertDirectoryExists($this->dir . '/ml');
    }

    public function testDebugModeRaisesTheMadelineLogLevel(): void
    {
        $bot = UserBot::fromEnvFile($this->env(['API_ID' => '1', 'API_HASH' => 'h', 'APP_DEBUG' => 'true']));

        self::assertSame($this->levelOf(MadelineLogger::VERBOSE), $this->settings($bot)->getLogger()->getLevel());
    }

    public function testBuiltDirectlyItHandlesBothDirections(): void
    {
        $bot = new UserBot(
            new \Bazzastyle\BazzaUserBot\Config\Config([]),
            new \Psr\Log\NullLogger(),
            new \Bazzastyle\BazzaUserBot\Routing\Router(),
            new \Bazzastyle\BazzaUserBot\Auth\AdminList(),
            null,
            '/s',
        );

        self::assertTrue($bot->handleOutgoing);
        self::assertTrue($bot->handleIncoming);
    }

    public function testLogLevelAndRetentionComeFromTheEnvFile(): void
    {
        $quiet = UserBot::fromEnvFile($this->env(['APP_LOG_PATH' => 'q/q.log']));
        $quiet->logger->debug('hidden');
        $quiet->logger->info('shown');
        $text = (string) file_get_contents(glob($this->dir . '/q/q-*.log')[0]);
        self::assertStringNotContainsString('hidden', $text, 'info is the default level');
        self::assertStringContainsString('shown', $text);

        $loud = UserBot::fromEnvFile($this->env(['APP_LOG_PATH' => 'l/l.log', 'APP_DEBUG' => 'true']));
        $loud->logger->debug('visible');
        self::assertStringContainsString('visible', (string) file_get_contents(glob($this->dir . '/l/l-*.log')[0]));

        self::assertSame(7, $this->retention($quiet));
        self::assertSame(3, $this->retention(UserBot::fromEnvFile($this->env(['LOG_RETENTION_DAYS' => '3']))));
        self::assertSame(0, $this->retention(UserBot::fromEnvFile($this->env(['LOG_RETENTION_DAYS' => '-5']))));
    }

    public function testTheMadelineLogFolderGetsGroupWritePermissionsOrIsReported(): void
    {
        $bot = UserBot::fromEnvFile($this->env(['API_ID' => '1', 'API_HASH' => 'h', 'MADELINE_LOG_PATH' => 'ml2/deep/m.log']));
        $previous = umask(0);
        try {
            $this->settings($bot);
        } finally {
            umask($previous);
        }
        self::assertSame(0775, fileperms($this->dir . '/ml2/deep') & 0777);

        file_put_contents($this->dir . '/blocker', 'x');
        $blocked = UserBot::fromEnvFile($this->env(['API_ID' => '1', 'API_HASH' => 'h', 'MADELINE_LOG_PATH' => 'blocker/sub/m.log']));
        $this->expectException(ConfigException::class);
        $this->settings($blocked);
    }

    public function testASignalToStopEndsTheLoopCleanlyAndIsLogged(): void
    {
        $bot = UserBot::fromEnvFile($this->env([]));
        $calls = 0;

        // MadelineProto raises SignalException, possibly wrapped by the event loop, when systemd sends SIGTERM/SIGINT.
        $this->runUntilStopped($bot, static function () use (&$calls): void {
            $calls++;
            throw new \Amp\SignalException('SIGTERM received');
        });
        $this->runUntilStopped($bot, static function (): void {
            throw new \RuntimeException('Uncaught SignalException in the loop', 0, new \Amp\SignalException('SIGINT received'));
        });

        self::assertSame(1, $calls);
        $log = (string) file_get_contents(glob($this->dir . '/var/userbot-*.log')[0]);
        self::assertStringContainsString('Arresto richiesto (SIGTERM received): esco.', $log);
        self::assertStringContainsString('Arresto richiesto (SIGINT received): esco.', $log);
    }

    public function testALoopThatEndsOnItsOwnLogsNothingAndOtherErrorsAreRethrown(): void
    {
        $bot = UserBot::fromEnvFile($this->env(['APP_LOG_PATH' => 'quiet/q.log']));
        $this->runUntilStopped($bot, static fn (): null => null);
        self::assertSame([], glob($this->dir . '/quiet/q-*.log') ?: [], 'nothing was logged');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('real failure');
        $this->runUntilStopped($bot, static function (): void {
            throw new \RuntimeException('real failure');
        });
    }

    public function testTheAccountNameIsTheUsernameThenTheIdThenAQuestionMark(): void
    {
        $name = new \ReflectionMethod(UserBot::class, 'accountName');

        self::assertSame('mario', $name->invoke(null, ['username' => 'mario', 'id' => 7]));
        self::assertSame(7, $name->invoke(null, ['id' => 7]));
        self::assertSame('?', $name->invoke(null, []));
        self::assertSame('?', $name->invoke(null, null));
    }

    private function runUntilStopped(UserBot $bot, \Closure $loop): void
    {
        (new \ReflectionMethod($bot, 'runUntilStopped'))->invoke($bot, $loop);
    }

    public function testRelativePathsAreResolvedAgainstTheBaseFolderWhateverItsTrailingSlash(): void
    {
        $resolve = new \ReflectionMethod(UserBot::class, 'resolve');

        self::assertSame('/base/var/x.log', $resolve->invoke(null, '/base/', 'var/x.log'));
        self::assertSame('/base/var/x.log', $resolve->invoke(null, '/base', 'var/x.log'));
        self::assertSame('/abs/x.log', $resolve->invoke(null, '/base', '/abs/x.log'));
    }

    private function retention(UserBot $bot): int
    {
        $property = new \ReflectionProperty($bot->logger, 'retentionDays');

        return (int) $property->getValue($bot->logger);
    }

    private function settings(UserBot $bot): Settings
    {
        $method = new \ReflectionMethod($bot, 'madelineSettings');

        /** @var Settings */
        return $this->keepingHandlers(static fn (): object => $method->invoke($bot));
    }

    /** What MadelineProto's Settings reports for a given log level (it stores its own encoding of it). */
    private function levelOf(int $level): int
    {
        return $this->keepingHandlers(static function () use ($level): int {
            $settings = new Settings();
            $settings->getLogger()->setLevel($level);

            return $settings->getLogger()->getLevel();
        });
    }

    /**
     * MadelineProto installs its own error and exception handlers when Settings is created; take them
     * off again so the test does not leave global state behind.
     *
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    private function keepingHandlers(callable $callback): mixed
    {
        $error = set_error_handler(static fn (): bool => false);
        restore_error_handler();
        $exception = set_exception_handler(static fn (): null => null);
        restore_exception_handler();

        try {
            return $callback();
        } finally {
            while (($now = set_error_handler(static fn (): bool => false)) !== $error) {
                restore_error_handler();
                if ($now === null) {
                    break;
                }
                restore_error_handler();
            }
            restore_error_handler();
            while (($now = set_exception_handler(static fn (): null => null)) !== $exception) {
                restore_exception_handler();
                if ($now === null) {
                    break;
                }
                restore_exception_handler();
            }
            restore_exception_handler();
        }
    }

    /** @param array<string, string> $values */
    private function env(array $values): string
    {
        $content = '';
        foreach ($values as $key => $value) {
            $content .= "{$key}={$value}\n";
        }
        $path = $this->dir . '/.env';
        file_put_contents($path, $content);

        return $path;
    }

    private function remove(string $path): void
    {
        foreach (glob($path . '/{,.}*', GLOB_BRACE) ?: [] as $entry) {
            if (in_array(basename($entry), ['.', '..'], true)) {
                continue;
            }
            is_dir($entry) ? $this->remove($entry) : unlink($entry);
        }
        @rmdir($path);
    }
}
