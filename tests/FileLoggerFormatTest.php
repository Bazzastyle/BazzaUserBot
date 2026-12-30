<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Exception\ConfigException;
use Bazzastyle\BazzaUserBot\Log\FileLogger;
use PHPUnit\Framework\TestCase;

final class FileLoggerFormatTest extends TestCase
{
    private string $dir;
    private string $timezone;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/bzu_fmt_' . bin2hex(random_bytes(4));
        mkdir($this->dir);
        $this->timezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Rome');
    }

    protected function tearDown(): void
    {
        date_default_timezone_set($this->timezone);
        $this->remove($this->dir);
    }

    public function testWithoutRetentionEverythingGoesToTheGivenFileAndLinesAreAppended(): void
    {
        $logger = new FileLogger($this->dir . '/plain.log');

        $logger->info('one');
        $logger->info('two');

        self::assertSame($this->dir . '/plain.log', $logger->currentFilePath());
        self::assertCount(2, file($this->dir . '/plain.log'));
    }

    public function testLinesCarryPlaceholdersAndTheContextAsJson(): void
    {
        $logger = new FileLogger($this->dir . '/f.log', 'chan');

        $logger->warning('Hello {name}, n={n}, {unknown}', ['name' => 'Bob', 'n' => 5]);
        $logger->info('no context');
        $logger->info('braces { stay');

        $lines = file($this->dir . '/f.log', FILE_IGNORE_NEW_LINES);
        self::assertIsArray($lines);
        self::assertMatchesRegularExpression('/^\[[^\]]+\] chan\.WARNING: Hello Bob, n=5, \{unknown\} \{"name":"Bob","n":5\}$/', $lines[0]);
        self::assertMatchesRegularExpression('/^\[[^\]]+\] chan\.INFO: no context$/', $lines[1]);
        self::assertMatchesRegularExpression('/chan\.INFO: braces \{ stay$/', $lines[2]);
    }

    public function testTheLevelMayBeAStringableObject(): void
    {
        $logger = new FileLogger($this->dir . '/f.log');
        $level = new class implements \Stringable {
            public function __toString(): string
            {
                return 'error';
            }
        };

        $logger->log($level, 'boom');

        self::assertStringContainsString('bot.ERROR: boom', (string) file_get_contents($this->dir . '/f.log'));
    }

    public function testTheLogDirectoryIsCreatedWithGroupWritePermissions(): void
    {
        $previous = umask(0);
        try {
            new FileLogger($this->dir . '/sub/deeper/f.log');
        } finally {
            umask($previous);
        }

        self::assertSame(0775, fileperms($this->dir . '/sub/deeper') & 0777);
    }

    public function testAnImpossibleLogDirectoryIsReported(): void
    {
        file_put_contents($this->dir . '/file', 'x');

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Unable to create log directory: ' . $this->dir . '/file/sub');

        new FileLogger($this->dir . '/file/sub/f.log');
    }

    public function testPruningMatchesOnlyTheExactFileNamePattern(): void
    {
        $now = (int) strtotime('2026-12-29 10:00:00');
        foreach (['aXb-2020-01-01.log', 'a.b-2020-01-01.log', 'a.b-2020-01-01xlog'] as $name) {
            file_put_contents($this->dir . '/' . $name, 'old');
        }

        (new FileLogger($this->dir . '/a.b.log', 'bot', 'debug', 3, static fn (): int => $now))->info('today');

        self::assertFileExists($this->dir . '/aXb-2020-01-01.log', 'the dot in the name is not a wildcard');
        self::assertFileExists($this->dir . '/a.b-2020-01-01xlog', 'the dot in the extension is not a wildcard');
        self::assertFileDoesNotExist($this->dir . '/a.b-2020-01-01.log', 'a real expired day file goes');
    }

    private function remove(string $path): void
    {
        foreach (glob($path . '/*') ?: [] as $entry) {
            is_dir($entry) ? $this->remove($entry) : unlink($entry);
        }
        rmdir($path);
    }
}
