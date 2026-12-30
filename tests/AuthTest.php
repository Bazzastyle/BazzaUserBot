<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Auth\{AdminList, OwnerOnlyMiddleware};
use Bazzastyle\BazzaUserBot\Config\Config;
use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\Update\{Update, UpdateType};
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class AuthTest extends TestCase
{
    public function testIdsAreStoredAsIntegersWhateverTheirSpelling(): void
    {
        $admins = new AdminList(['12.5', ' 7 ', 'abc', 9]);

        self::assertSame([12, 7, 9], $admins->all());
        self::assertTrue($admins->isAdmin('12.5'), 'the lookup casts the same way the constructor does');
        self::assertTrue($admins->isAdmin(7));
        self::assertFalse($admins->isAdmin('abc'));
        self::assertFalse($admins->isAdmin(null));
    }

    public function testRepeatedIdsAreKeptOnceAndTheListIsReindexed(): void
    {
        $admins = new AdminList([5, '5', 6, 5.0, '6']);

        self::assertSame([5, 6], $admins->all());
    }

    public function testTheListIsReadFromAConfigKey(): void
    {
        $admins = AdminList::fromConfig(new Config(['ADMINS' => ' 5 , ,6,x']));

        self::assertSame([5, 6], $admins->all());
        self::assertSame([3], AdminList::fromConfig(new Config(['OWNERS' => '3']), 'OWNERS')->all());
        self::assertTrue(AdminList::fromConfig(new Config([]))->isEmpty());
    }

    public function testEventsThatAreNotMessagesAlwaysPassAndAreForwardedOnce(): void
    {
        [$calls, $context] = $this->pass(new AdminList(), UpdateType::Typing, out: false, from: 99);

        self::assertSame(1, $calls);
        self::assertFalse($context->isPropagationStopped());
    }

    public function testOwnMessagesAndAdminMessagesPassAndAreForwardedOnce(): void
    {
        [$calls, $context] = $this->pass(new AdminList(), UpdateType::Message, out: true, from: 99);
        self::assertSame(1, $calls);
        self::assertFalse($context->isPropagationStopped());

        [$calls, $context] = $this->pass(new AdminList([42]), UpdateType::EditedMessage, out: false, from: 42);
        self::assertSame(1, $calls);
        self::assertFalse($context->isPropagationStopped());
    }

    public function testMessagesFromStrangersStopThePipeline(): void
    {
        [$calls, $context] = $this->pass(new AdminList([42]), UpdateType::Message, out: false, from: 7);

        self::assertSame(0, $calls);
        self::assertTrue($context->isPropagationStopped());
    }

    /** @return array{0: int, 1: Context} how many times $next ran, and the context afterwards */
    private function pass(AdminList $admins, UpdateType $type, bool $out, int $from): array
    {
        $raw = (object) ['message' => 'x', 'out' => $out, 'senderId' => $from, 'chatId' => 5, 'id' => 9];
        $context = new Context(new Update($raw, $type), new \stdClass(), new NullLogger());
        $calls = 0;

        (new OwnerOnlyMiddleware($admins))->process($context, static function () use (&$calls): void {
            $calls++;
        });

        return [$calls, $context];
    }
}
