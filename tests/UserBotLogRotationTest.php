<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\UserBot;
use PHPUnit\Framework\TestCase;

final class UserBotLogRotationTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/ub_log_' . uniqid('', true);
        mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->directory . '/{,var/}*', GLOB_BRACE) ?: [] as $file) {
            is_file($file) && unlink($file);
        }
        @rmdir($this->directory . '/var');
        @rmdir($this->directory);
    }

    public function testLogsRotateDailyForSevenDaysByDefault(): void
    {
        mkdir($this->directory . '/var');
        touch($this->directory . '/var/userbot-2000-01-01.log');

        $bot = UserBot::fromEnvFile($this->env([]));
        $bot->logger->info('hello');

        self::assertFileExists($this->directory . '/var/userbot-' . date('Y-m-d') . '.log');
        self::assertFileDoesNotExist($this->directory . '/var/userbot.log');
        self::assertFileDoesNotExist($this->directory . '/var/userbot-2000-01-01.log');
    }

    public function testRetentionComesFromTheEnvFile(): void
    {
        mkdir($this->directory . '/var');
        $old = date('Y-m-d', strtotime('-3 days'));
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        touch($this->directory . "/var/userbot-{$old}.log");
        touch($this->directory . "/var/userbot-{$yesterday}.log");

        UserBot::fromEnvFile($this->env(['LOG_RETENTION_DAYS' => '3']))->logger->info('x');

        self::assertFileDoesNotExist($this->directory . "/var/userbot-{$old}.log");
        self::assertFileExists($this->directory . "/var/userbot-{$yesterday}.log");
    }

    public function testZeroKeepsTheSingleFile(): void
    {
        UserBot::fromEnvFile($this->env(['LOG_RETENTION_DAYS' => '0']))->logger->info('x');

        self::assertFileExists($this->directory . '/var/userbot.log');
    }

    /** @param array<string, string> $extra */
    private function env(array $extra): string
    {
        $lines = ['API_ID=1', 'API_HASH=x', 'APP_LOG_PATH=var/userbot.log'];
        foreach ($extra as $k => $v) {
            $lines[] = "{$k}={$v}";
        }
        file_put_contents($this->directory . '/.env', implode("\n", $lines) . "\n");

        return $this->directory . '/.env';
    }
}
