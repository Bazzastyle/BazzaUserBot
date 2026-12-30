<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Config\Env;
use Bazzastyle\BazzaUserBot\Exception\ConfigException;
use PHPUnit\Framework\TestCase;

final class EnvTest extends TestCase
{
    /** @var array<int, string> */
    private array $files = [];

    protected function tearDown(): void
    {
        foreach ($this->files as $file) {
            @unlink($file);
        }
    }

    public function testParsesKeyValuePairsQuotesAndInlineComments(): void
    {
        $path = $this->env("# commento\nA=1\nB = due words \nC=\"quoted # kept\"\nD='raw \\n'\nE=val   # note\nF=\nG=\"a\\nb\\\"c\\\\d\"\n");

        self::assertSame([
            'A' => '1',
            'B' => 'due words',
            'C' => 'quoted # kept',
            'D' => 'raw \\n',
            'E' => 'val',
            'F' => '',
            'G' => "a\nb\"c\\d",
        ], Env::load($path));
    }

    public function testSkipsCommentsLinesWithoutAssignmentAndInvalidKeys(): void
    {
        $path = $this->env("# OLD=old\n  # INDENTED=x\nNOEQUALS\n1BAD=x\n=x\nBAD-KEY=x\nGOOD=1\nAL=a=b\n");

        self::assertSame(['GOOD' => '1', 'AL' => 'a=b'], Env::load($path));
    }

    public function testQuoteHandlingAtTheEdges(): void
    {
        $path = $this->env("A=\"\"\nB=''\nC=\"\nD='\nE=ab\"\nF=ab'\nG='x # y'\nH=\"q\" \n");

        self::assertSame(['A' => '', 'B' => '', 'C' => '"', 'D' => "'", 'E' => 'ab"', 'F' => "ab'", 'G' => 'x # y', 'H' => 'q'], Env::load($path));
    }

    public function testADirectoryIsReportedAsNotFound(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Env file not found or not readable');

        Env::load(sys_get_temp_dir());
    }

    public function testAMissingFileIsReportedWithItsPath(): void
    {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessage('Env file not found or not readable: /nonexistent/.env');

        Env::load('/nonexistent/.env');
    }

    public function testExportRespectsTheOverwriteFlagAndKeepsGoingAfterAnExistingKey(): void
    {
        $existing = 'BZU_ENV_OLD_' . bin2hex(random_bytes(3));
        $fresh = 'BZU_ENV_NEW_' . bin2hex(random_bytes(3));
        $_ENV[$existing] = 'kept'; // defined only in $_ENV, not through getenv()

        Env::putIntoEnvironment([$existing => 'replaced', $fresh => 'added']);

        self::assertSame('kept', $_ENV[$existing]);
        self::assertSame('added', getenv($fresh));
        self::assertSame('added', $_ENV[$fresh]);

        Env::putIntoEnvironment([$existing => 'forced'], true);
        self::assertSame('forced', $_ENV[$existing]);
        self::assertSame('forced', getenv($existing));

        putenv($existing);
        putenv($fresh);
        unset($_ENV[$existing], $_ENV[$fresh]);
    }

    private function env(string $content): string
    {
        $path = tempnam(sys_get_temp_dir(), 'bzu_env_');
        self::assertIsString($path);
        file_put_contents($path, $content);
        $this->files[] = $path;

        return $path;
    }
}
