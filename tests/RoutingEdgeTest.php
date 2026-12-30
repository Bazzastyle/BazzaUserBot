<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Routing\{Context, MiddlewareInterface, Router};
use Bazzastyle\BazzaUserBot\Update\Update;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class RoutingEdgeTest extends TestCase
{
    private function ctx(string $text): Context
    {
        $raw = (object) ['message' => $text, 'out' => true, 'senderId' => 1, 'chatId' => 5, 'id' => 9];

        return new Context(new Update($raw), new \stdClass(), new NullLogger());
    }

    public function testAnEmptyPrefixDoesNotMakeEveryWordACommand(): void
    {
        $hits = 0;
        $router = (new Router(['', '.']))->command('ping', static function () use (&$hits): void {
            $hits++;
        });

        $router->dispatch($this->ctx('ping'));
        self::assertSame(0, $hits);
        $router->dispatch($this->ctx('.ping'));
        self::assertSame(1, $hits);
    }

    public function testCommandNamesAreNormalisedWhenRegistered(): void
    {
        $hits = [];
        $router = (new Router(['.', 'ab']))
            ->command('.Ping', static function () use (&$hits): void {
                $hits[] = 'ping';
            })
            ->command('abba', static function () use (&$hits): void {
                $hits[] = 'abba';
            });

        $router->dispatch($this->ctx('.ping'));
        $router->dispatch($this->ctx('.abba'));

        self::assertSame(['ping', 'abba'], $hits, 'the prefix is stripped from the name, the rest is kept, and case is ignored');
    }

    public function testArgumentsAreTrimmed(): void
    {
        $got = null;
        $router = (new Router())->command('say', static function (Context $c, string $args) use (&$got): void {
            $got = $args;
        });

        $router->dispatch($this->ctx(".say   hello there \n "));

        self::assertSame('hello there', $got);
    }

    public function testMiddlewareRunsOutsideInInRegistrationOrder(): void
    {
        $order = new \ArrayObject();
        $make = static fn (string $name): MiddlewareInterface => new class ($name, $order) implements MiddlewareInterface {
            public function __construct(private readonly string $name, private readonly \ArrayObject $order)
            {
            }

            public function process(Context $context, \Closure $next): void
            {
                $this->order->append($this->name);
                $next($context);
            }
        };

        $router = (new Router())
            ->middleware($make('first'))
            ->middleware($make('second'))
            ->command('go', static function () use ($order): void {
                $order->append('handler');
            });
        $router->dispatch($this->ctx('.go'));

        self::assertSame(['first', 'second', 'handler'], $order->getArrayCopy());
    }
}
