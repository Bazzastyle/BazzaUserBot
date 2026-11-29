<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Auth\AdminList;
use Bazzastyle\BazzaUserBot\Config\Config;
use Bazzastyle\BazzaUserBot\Exception\ConfigException;
use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase
{
    public function testTypedAccessAndRequire(): void
    {
        $c = new Config(['A' => '12', 'B' => 'true', 'ADMINS' => '1, 2,x']);
        self::assertSame(12, $c->getInt('A'));
        self::assertTrue($c->getBool('B'));
        self::assertSame([1, 2], AdminList::fromConfig($c)->all());
        $this->expectException(ConfigException::class);
        $c->require('NOPE_UNSET_KEY');
    }
}
