<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Auth\{AdminList, OwnerOnlyMiddleware};
use Bazzastyle\BazzaUserBot\Routing\{Context, Router};
use Bazzastyle\BazzaUserBot\Update\{Update, UpdateType};
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class RouterTest extends TestCase
{
    private function ctx(string $text, bool $out = true, int $from = 1, UpdateType $type = UpdateType::Message): Context
    {
        $raw = (object) ['message' => $text, 'out' => $out, 'senderId' => $from, 'chatId' => 5, 'id' => 9];

        return new Context(new Update($raw, $type), new \stdClass(), new NullLogger());
    }

    public function testCommandWithArgsAndAnyPrefix(): void
    {
        $got = null;
        $r = (new Router(['.', '/']))->command('ban', function (Context $c, string $a) use (&$got): void { $got = $a; });
        $r->dispatch($this->ctx('/ban @mario spam'));
        self::assertSame('@mario spam', $got);
        $got = null;
        $r->dispatch($this->ctx('.BAN x'));
        self::assertSame('x', $got);
    }

    public function testPriorityCommandRegexTypeTextFallback(): void
    {
        $log = [];
        $r = (new Router(['.']))
            ->command('a', function () use (&$log): void { $log[] = 'cmd'; })
            ->regex('/^\.a/', function () use (&$log): void { $log[] = 'regex-no'; })
            ->regex('/ciao/', function (Context $c, array $m) use (&$log): void { $log[] = 'regex:' . $m[0]; })
            ->onUpdateType(UpdateType::EditedMessage, function () use (&$log): void { $log[] = 'edited'; })
            ->onText(function () use (&$log): void { $log[] = 'text'; })
            ->fallback(function () use (&$log): void { $log[] = 'fb'; });

        $r->dispatch($this->ctx('.a'));
        $r->dispatch($this->ctx('dico ciao'));
        $r->dispatch($this->ctx('boh', type: UpdateType::EditedMessage));
        $r->dispatch($this->ctx('boh'));
        $r->dispatch(new Context(new Update(new \stdClass(), UpdateType::Other), new \stdClass(), new NullLogger()));

        self::assertSame(['cmd', 'regex:ciao', 'edited', 'text', 'fb'], $log);
    }

    public function testMiddlewareOrderAndStop(): void
    {
        $hit = 0;
        $r = (new Router())
            ->middleware(new OwnerOnlyMiddleware(new AdminList([42])))
            ->command('x', function () use (&$hit): void { $hit++; });

        $r->dispatch($this->ctx('.x', out: false, from: 7));   // estraneo: bloccato
        self::assertSame(0, $hit);
        $r->dispatch($this->ctx('.x', out: false, from: 42));  // admin
        $r->dispatch($this->ctx('.x', out: true));             // account stesso
        self::assertSame(2, $hit);
    }

    public function testNonMessageEventsAreRoutedAndPassOwnerFilter(): void
    {
        $got = [];
        $r = (new Router())
            ->middleware(new OwnerOnlyMiddleware(new AdminList()))
            ->onUpdateType(UpdateType::DeletedMessages, function (Context $c) use (&$got): void {
                $got = $c->update->getMessageIds();
            });

        self::assertTrue($r->handlesType(UpdateType::DeletedMessages));
        self::assertFalse($r->handlesType(UpdateType::Typing));

        $raw = (object) ['ids' => [3, 4], 'chatId' => 5, 'userId' => 77];
        $update = new Update($raw, UpdateType::DeletedMessages);
        $r->dispatch(new Context($update, new \stdClass(), new NullLogger()));

        self::assertSame([3, 4], $got);
        self::assertSame(77, $update->getFromId());
    }

    public function testServiceMessagesPassOwnerFilter(): void
    {
        $hit = 0;
        $r = (new Router())
            ->middleware(new OwnerOnlyMiddleware(new AdminList()))
            ->onUpdateType(UpdateType::ServiceMessage, function () use (&$hit): void { $hit++; });

        $r->dispatch($this->ctx('', out: false, from: 7, type: UpdateType::ServiceMessage));
        self::assertSame(1, $hit);
    }
}
