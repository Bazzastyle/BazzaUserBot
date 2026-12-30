<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\Runtime\EventBridge;
use Bazzastyle\BazzaUserBot\Tests\Support\{RawFactory, StubTyping};
use Bazzastyle\BazzaUserBot\Update\UpdateType;
use Bazzastyle\BazzaUserBot\UserBot;
use danog\MadelineProto\EventHandler\Message\PrivateMessage;
use PHPUnit\Framework\TestCase;
use Psr\Log\AbstractLogger;

/** The only class that touches MadelineProto's event loop: what it lets through to the Router, and what it swallows. */
final class EventBridgeTest extends TestCase
{
    private string $dir;
    private ?UserBot $previous;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/bzu_bridge_' . bin2hex(random_bytes(4));
        mkdir($this->dir);
        $this->previous = EventBridge::$bot;
    }

    protected function tearDown(): void
    {
        EventBridge::$bot = $this->previous;
        foreach (glob($this->dir . '/{,.}*', GLOB_BRACE) ?: [] as $file) {
            is_file($file) && unlink($file);
        }
        foreach (glob($this->dir . '/var/*') ?: [] as $file) {
            unlink($file);
        }
        @rmdir($this->dir . '/var');
        @rmdir($this->dir);
    }

    public function testWithoutABotUpdatesAreIgnored(): void
    {
        EventBridge::$bot = null;

        $this->bridge()->handleUpdate($this->message('.ping', out: true));

        self::addToAssertionCount(1); // reaching this point means nothing blew up
    }

    public function testAMessageReachesTheRouterWithItsContext(): void
    {
        $bot = $this->bot();
        $seen = [];
        $bot->router->command('ping', static function (Context $c, string $args) use (&$seen): void {
            $seen[] = [$c->update->getText(), $args, $c->update->type];
        });

        $this->bridge()->handleUpdate($this->message('.ping now', out: true));

        self::assertSame([['.ping now', 'now', UpdateType::Message]], $seen);
    }

    public function testOutgoingAndIncomingMessagesCanBeSwitchedOffSeparately(): void
    {
        $bot = $this->bot(['HANDLE_OUTGOING' => 'false']);
        $texts = [];
        $bot->router->onText(static function (Context $c) use (&$texts): void {
            $texts[] = $c->update->getText();
        });

        $this->bridge()->handleUpdate($this->message('mine', out: true));
        $this->bridge()->handleUpdate($this->message('theirs', out: false));
        self::assertSame(['theirs'], $texts);

        $bot = $this->bot(['HANDLE_INCOMING' => 'false']);
        $texts = [];
        $bot->router->onText(static function (Context $c) use (&$texts): void {
            $texts[] = $c->update->getText();
        });

        $this->bridge()->handleUpdate($this->message('mine', out: true));
        $this->bridge()->handleUpdate($this->message('theirs', out: false));
        self::assertSame(['mine'], $texts);
    }

    public function testOtherEventsAreRoutedOnlyWhenSomeoneAskedForThem(): void
    {
        $bot = $this->bot();
        $typing = RawFactory::make(StubTyping::class, ['userId' => 5]);
        $this->bridge()->handleUpdate($typing); // nobody registered: dropped before building a Context

        $seen = [];
        $bot->router->onUpdateType(UpdateType::Typing, static function (Context $c) use (&$seen): void {
            $seen[] = [$c->update->getFromId(), $c->update->type];
        });
        $this->bridge()->handleUpdate($typing);

        self::assertSame([[5, UpdateType::Typing]], $seen);
    }

    public function testAHandlerThatThrowsIsLoggedAndTheLoopGoesOn(): void
    {
        $bot = $this->bot();
        $bot->router->command('boom', static function (): void {
            throw new \RuntimeException('kaboom');
        });
        $after = 0;
        $bot->router->command('ok', static function () use (&$after): void {
            $after++;
        });

        $this->bridge()->handleUpdate($this->message('.boom', out: true));
        $this->bridge()->handleUpdate($this->message('.ok', out: true));

        self::assertSame(1, $after);
        $log = (string) file_get_contents(glob($this->dir . '/var/userbot-*.log')[0]);
        self::assertStringContainsString('userbot.ERROR', $log);
        self::assertStringContainsString('kaboom', $log);
    }

    public function testTheReportPeersAreTheAdmins(): void
    {
        EventBridge::$bot = null;
        self::assertSame([], $this->bridge()->getReportPeers());

        $this->bot(['ADMINS' => '11, 22']);
        self::assertSame([11, 22], $this->bridge()->getReportPeers());
    }

    public function testWithoutABotNothingIsTouchedAtAll(): void
    {
        EventBridge::$bot = null;
        $warnings = [];
        set_error_handler(static function (int $no, string $message) use (&$warnings): bool {
            $warnings[] = $message;

            return true;
        });
        try {
            $this->bridge()->handleUpdate($this->message('.ping', out: true));
        } finally {
            restore_error_handler();
        }

        self::assertSame([], $warnings);
    }

    public function testUnrequestedEventsNeverReachTheFallbackOrTextHandlers(): void
    {
        $bot = $this->bot();
        $reached = 0;
        $bot->router->fallback(static function () use (&$reached): void {
            $reached++;
        });
        $bot->router->onText(static function () use (&$reached): void {
            $reached++;
        });

        $this->bridge()->handleUpdate(RawFactory::make(StubTyping::class, ['userId' => 5]));

        self::assertSame(0, $reached);
    }

    private function message(string $text, bool $out): PrivateMessage
    {
        return RawFactory::make(PrivateMessage::class, ['message' => $text, 'out' => $out, 'senderId' => 1, 'chatId' => 1, 'id' => 1]);
    }

    private function bridge(): EventBridge
    {
        return (new \ReflectionClass(EventBridge::class))->newInstanceWithoutConstructor();
    }

    /** @param array<string, string> $env */
    private function bot(array $env = []): UserBot
    {
        $content = '';
        foreach ($env as $key => $value) {
            $content .= "{$key}={$value}\n";
        }
        file_put_contents($this->dir . '/.env', $content);

        return EventBridge::$bot = UserBot::fromEnvFile($this->dir . '/.env');
    }
}
