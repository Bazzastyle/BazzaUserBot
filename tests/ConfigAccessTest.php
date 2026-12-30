<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Auth\AdminList;
use Bazzastyle\BazzaUserBot\Config\Config;
use Bazzastyle\BazzaUserBot\Exception\ConfigException;
use PHPUnit\Framework\TestCase;

final class ConfigAccessTest extends TestCase
{
    public function testGetHasAndDefaults(): void
    {
        $c = new Config(['A' => 'x', 'NULLED' => null]);

        self::assertSame('x', $c->get('A'));
        self::assertSame('d', $c->get('MISSING_KEY_BZU', 'd'));
        self::assertTrue($c->has('A'));
        self::assertTrue($c->has('NULLED'));
        self::assertFalse($c->has('MISSING_KEY_BZU'));
    }

    public function testTheRealEnvironmentWinsOverTheFile(): void
    {
        $key = 'BZU_CFG_' . bin2hex(random_bytes(3));
        putenv("{$key}=from-env");

        try {
            $c = new Config([$key => 'from-file']);
            self::assertSame('from-env', $c->get($key));
            self::assertTrue($c->has($key));
        } finally {
            putenv($key);
        }
    }

    public function testTypedAccessors(): void
    {
        $c = new Config(['S' => 12, 'I' => '42', 'EMPTY' => '', 'T' => 'yes', 'F' => 'no', 'JUNK' => 'maybe']);

        self::assertSame('12', $c->getString('S'));
        self::assertNull($c->getString('MISSING_KEY_BZU'));
        self::assertSame('d', $c->getString('MISSING_KEY_BZU', 'd'));
        self::assertSame(42, $c->getInt('I'));
        self::assertSame(7, $c->getInt('EMPTY', 7), 'an empty value is the default');
        self::assertNull($c->getInt('MISSING_KEY_BZU'));
        self::assertTrue($c->getBool('T'));
        self::assertFalse($c->getBool('F'));
        self::assertFalse($c->getBool('JUNK'));
        self::assertTrue($c->getBool('EMPTY', true));
        self::assertTrue($c->getBool('MISSING_KEY_BZU', true));
    }

    public function testRequireRefusesMissingAndEmptyValues(): void
    {
        $c = new Config(['EMPTY' => '', 'OK' => 'v']);

        self::assertSame('v', $c->require('OK'));
        foreach (['EMPTY', 'MISSING_KEY_BZU'] as $key) {
            try {
                $c->require($key);
                self::fail('ConfigException expected');
            } catch (ConfigException $e) {
                self::assertSame(sprintf('Missing required configuration key: "%s"', $key), $e->getMessage());
            }
        }
    }

    public function testAdminListIgnoresJunkAndMatchesNumbersOnly(): void
    {
        $admins = new AdminList(['5', 7, 'abc', '0']);

        self::assertSame([5, 7, 0], $admins->all());
        self::assertTrue($admins->isAdmin('5'));
        self::assertTrue($admins->isAdmin(7));
        self::assertFalse($admins->isAdmin('abc'), '"abc" must not be read as user 0');
        self::assertFalse($admins->isAdmin(null));
        self::assertFalse($admins->isAdmin(8));
        self::assertFalse($admins->isEmpty());
        self::assertTrue((new AdminList())->isEmpty());
    }

    public function testAdminListFromConfigSplitsOnCommas(): void
    {
        self::assertSame([1, 2], AdminList::fromConfig(new Config(['ADMINS' => ' 1, ,2 ,x']))->all());
        self::assertSame([], AdminList::fromConfig(new Config([]))->all());
        self::assertSame([9], AdminList::fromConfig(new Config(['OWNERS' => '9']), 'OWNERS')->all());
    }
}
