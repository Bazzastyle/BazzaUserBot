<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Exception\BazzaUserBotException;
use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\Tests\Support\{RawFactory, RecordingMessage};
use Bazzastyle\BazzaUserBot\Tl\Api as TlApi;
use Bazzastyle\BazzaUserBot\Update\Update;
use danog\MadelineProto\EventHandler\Message;
use danog\MadelineProto\ParseMode;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class ContextTest extends TestCase
{
    public function testAttributesAreSharedAlongThePipeline(): void
    {
        $c = $this->context(new \stdClass());

        self::assertFalse($c->has('user'));
        self::assertSame('fallback', $c->get('user', 'fallback'));

        $c->set('user', null);
        self::assertTrue($c->has('user'), 'a null value is still a value');
        $c->set('user', 'mario');
        self::assertSame('mario', $c->get('user'));
    }

    public function testPropagationCanBeStopped(): void
    {
        $c = $this->context(new \stdClass());

        self::assertFalse($c->isPropagationStopped());
        $c->stopPropagation();
        self::assertTrue($c->isPropagationStopped());
    }

    public function testTheTypedTlApiIsBuiltOnceOnTheNativeApi(): void
    {
        $c = $this->context(new \stdClass());

        self::assertInstanceOf(TlApi::class, $c->tl());
        self::assertSame($c->tl(), $c->tl());
    }

    public function testMessageHelpersActOnTheCurrentMessage(): void
    {
        $message = RawFactory::make(RecordingMessage::class, ['message' => 'x']);
        $c = $this->context(new \stdClass(), $message);

        $c->reply('hi');
        $c->edit('changed', ParseMode::MARKDOWN);
        $c->delete(false);
        $c->react('👍');

        self::assertSame([
            ['reply', ['hi', ParseMode::TEXT]],
            ['replyOrEdit', ['changed', ParseMode::MARKDOWN]],
            ['delete', false],
            ['addReaction', '👍'],
        ], $message->calls);
    }

    public function testAttributesDefaultsApplyOnlyToMissingKeys(): void
    {
        $c = $this->context(new \stdClass());
        $c->set('k', 'real');

        self::assertSame('real', $c->get('k', 'fallback'));
        self::assertSame('fallback', $c->get('missing', 'fallback'));
        self::assertNull($c->get('missing'));
    }

    public function testDeleteRevokesForEveryoneByDefault(): void
    {
        $message = RawFactory::make(RecordingMessage::class, ['message' => 'x']);

        $this->context(new \stdClass(), $message)->delete();

        self::assertSame([['delete', true]], $message->calls);
    }

    public function testMessageHelpersRefuseNonMessageUpdates(): void
    {
        $c = $this->context(new \stdClass());

        foreach ([
            static fn () => $c->reply('x'),
            static fn () => $c->edit('x'),
            static fn () => $c->delete(),
            static fn () => $c->react('x'),
        ] as $call) {
            try {
                $call();
                self::fail('BazzaUserBotException expected');
            } catch (BazzaUserBotException $e) {
                self::assertStringContainsString('non è un messaggio', $e->getMessage());
            }
        }
    }

    public function testSendMessageGoesThroughTheNativeApi(): void
    {
        $api = new class (RawFactory::make(RecordingMessage::class)) {
            /** @var array<string, mixed> */
            public array $sent = [];

            public function __construct(public readonly Message $answer)
            {
            }

            public function sendMessage(int|string $peer, string $message, ParseMode $parseMode): Message
            {
                $this->sent = compact('peer', 'message', 'parseMode');

                return $this->answer;
            }
        };
        $answer = $api->answer;

        $result = $this->context(new \stdClass(), api: $api)->sendMessage('@mario', 'ciao', ParseMode::HTML);

        self::assertSame($answer, $result);
        self::assertSame(['peer' => '@mario', 'message' => 'ciao', 'parseMode' => ParseMode::HTML], $api->sent);
    }

    private function context(object $raw, ?object $message = null, ?object $api = null): Context
    {
        return new Context(new Update($message ?? $raw), $api ?? new \stdClass(), new NullLogger());
    }
}
