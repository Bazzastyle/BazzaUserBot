<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Config\Config;
use Bazzastyle\BazzaUserBot\Database\Connection;
use PHPUnit\Framework\TestCase;

/** Behaviour that needs a database file that outlives one connection. */
final class ConnectionFileTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/bzu_db_' . bin2hex(random_bytes(4));
        mkdir($this->dir);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->dir . '/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($this->dir);
    }

    public function testACommittedTransactionIsDurable(): void
    {
        $file = $this->dir . '/a.sqlite';
        $db = new Connection('sqlite', ['path' => $file]);
        $db->query('CREATE TABLE t (v INTEGER)');

        $db->transaction(static function (Connection $c): void {
            $c->query('INSERT INTO t (v) VALUES (1)');
        });
        unset($db);

        $other = new Connection('sqlite', ['path' => $file]);
        self::assertSame([['v' => 1]], $other->query('SELECT v FROM t'));
    }

    public function testThePathWinsOverTheHostAndTheHostIsReadFromTheConfig(): void
    {
        $path = $this->dir . '/path.sqlite';
        $host = $this->dir . '/host.sqlite';

        new Connection('sqlite', ['path' => $path, 'host' => $host]);
        self::assertFileExists($path);
        self::assertFileDoesNotExist($host);

        Connection::fromConfig(new Config(['DB_DRIVER' => 'sqlite', 'DB_HOST' => $host]));
        self::assertFileExists($host, 'DB_HOST is passed on as "host"');
    }
}
