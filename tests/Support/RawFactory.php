<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests\Support;

require_once __DIR__ . '/Stubs.php';

/** Builds MadelineProto update objects without a session: constructor skipped, readonly properties initialised. */
final class RawFactory
{
    /**
     * @template T of object
     * @param class-string<T> $class
     * @param array<string, mixed> $properties
     * @return T
     */
    public static function make(string $class, array $properties = []): object
    {
        $object = (new \ReflectionClass($class))->newInstanceWithoutConstructor();

        foreach ($properties as $name => $value) {
            $declaring = (new \ReflectionProperty($class, $name))->getDeclaringClass()->getName();
            \Closure::bind(function () use ($name, $value): void {
                $this->{$name} = $value;
            }, $object, $declaring)();
        }

        return $object;
    }
}
