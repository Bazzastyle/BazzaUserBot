<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Database\DriverDetector;
use Bazzastyle\BazzaUserBot\Exception\ConfigException;
use PHPUnit\Framework\TestCase;

final class DriverDetectorTest extends TestCase
{
    public function testDetectsLoadedAndMissingDrivers(): void
    {
        foreach (\PDO::getAvailableDrivers() as $driver) {
            self::assertTrue(DriverDetector::isAvailable($driver));
            DriverDetector::assertAvailable($driver);
        }

        self::assertFalse(DriverDetector::isAvailable('nonexistent'));
    }

    public function testTheDriverListReadsNoneWhenThereAreNoDrivers(): void
    {
        $describe = new \ReflectionMethod(DriverDetector::class, 'describe');

        self::assertSame('(none)', $describe->invoke(null, []));
        self::assertSame('sqlite, mysql', $describe->invoke(null, ['sqlite', 'mysql']));
    }

    public function testAssertAvailableNamesTheMissingExtension(): void
    {
        try {
            DriverDetector::assertAvailable('nonexistent');
            self::fail('ConfigException expected');
        } catch (ConfigException $e) {
            self::assertStringContainsString('ext-pdo_nonexistent', $e->getMessage());
            self::assertStringContainsString('Available drivers', $e->getMessage());
        }
    }
}
