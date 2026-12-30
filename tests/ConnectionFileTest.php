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

    public function testTheNullTypeBindsNullEvenForAValue(): void
    {
        $db = new Connection('sqlite', ['path' => ':memory:']);

        self::assertSame(1, (int) $db->query('SELECT :v IS NULL AS n', [[':v', 'x', 'null']])[0]['n']);
        self::assertSame(0, (int) $db->query('SELECT :v IS NULL AS n', [['v', 'x', 'str']])[0]['n']);
    }

    public function testEveryConnectionSettingIsReadFromItsOwnConfigKey(): void
    {
        $params = new \ReflectionMethod(Connection::class, 'paramsFromConfig');

        self::assertSame(
            ['host' => 'h', 'port' => 3307, 'name' => 'n', 'user' => 'u', 'password' => 'p', 'charset' => 'latin1'],
            $params->invoke(null, new Config(['DB_HOST' => 'h', 'DB_PORT' => '3307', 'DB_NAME' => 'n', 'DB_USER' => 'u', 'DB_PASSWORD' => 'p', 'DB_CHARSET' => 'latin1'])),
        );
        self::assertSame(
            ['host' => null, 'port' => null, 'name' => null, 'user' => null, 'password' => null, 'charset' => 'utf8mb4'],
            $params->invoke(null, new Config([])),
        );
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
