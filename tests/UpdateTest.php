<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Tests\Support\{RawFactory, StubDelete, StubJoinRequest, StubPinned, StubServiceMessage, StubStatus, StubTyping};
use Bazzastyle\BazzaUserBot\Update\{Update, UpdateType};
use danog\MadelineProto\EventHandler\Channel\ChannelParticipant;
use danog\MadelineProto\EventHandler\Message\{ChannelMessage, GroupMessage, PrivateMessage};
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class UpdateTest extends TestCase
{
    /** @return array<string, array{0: class-string, 1: array<string, mixed>, 2: UpdateType}> */
    public static function classifications(): array
    {
        return [
            'private message' => [PrivateMessage::class, [], UpdateType::Message],
            'group message' => [GroupMessage::class, [], UpdateType::Message],
            'channel message' => [ChannelMessage::class, [], UpdateType::Message],
            'edited message' => [PrivateMessage::class, ['editDate' => 1700000000], UpdateType::EditedMessage],
            'service message' => [StubServiceMessage::class, [], UpdateType::ServiceMessage],
            'deleted messages' => [StubDelete::class, [], UpdateType::DeletedMessages],
            'pinned messages' => [StubPinned::class, [], UpdateType::PinnedMessages],
            'typing' => [StubTyping::class, [], UpdateType::Typing],
            'user status' => [StubStatus::class, [], UpdateType::UserStatus],
            'participant' => [ChannelParticipant::class, [], UpdateType::ChatParticipant],
            'join request' => [StubJoinRequest::class, [], UpdateType::JoinRequest],
        ];
    }

    /**
     * @param class-string $class
     * @param array<string, mixed> $properties
     */
    #[DataProvider('classifications')]
    public function testEveryNativeEventGetsItsType(string $class, array $properties, UpdateType $expected): void
    {
        self::assertSame($expected, Update::fromRaw(RawFactory::make($class, $properties))->type);
    }

    public function testAnUnknownObjectIsOther(): void
    {
        self::assertSame(UpdateType::Other, Update::fromRaw(new \stdClass())->type);
    }

    public function testTheAccessorsReadTheNativeProperties(): void
    {
        $update = Update::fromRaw(RawFactory::make(GroupMessage::class, [
            'message' => 'ciao', 'out' => true, 'senderId' => 7, 'chatId' => -100, 'id' => 9, 'replyToMsgId' => 3,
        ]));

        self::assertSame('ciao', $update->getText());
        self::assertTrue($update->isOutgoing());
        self::assertSame(7, $update->getFromId());
        self::assertSame(-100, $update->getChatId());
        self::assertSame(9, $update->getMessageId());
        self::assertSame(3, $update->getReplyToMessageId());
        self::assertTrue($update->isGroup());
        self::assertFalse($update->isPrivate());
        self::assertFalse($update->isChannel());
    }

    public function testTheChatKindFollowsTheMessageClass(): void
    {
        self::assertTrue(Update::fromRaw(RawFactory::make(PrivateMessage::class))->isPrivate());
        self::assertTrue(Update::fromRaw(RawFactory::make(ChannelMessage::class))->isChannel());
    }

    public function testAnEmptyOrMissingTextIsNull(): void
    {
        self::assertNull((new Update((object) ['message' => '']))->getText());
        self::assertNull((new Update((object) []))->getText());
        self::assertNull((new Update((object) ['message' => 42]))->getText());
    }

    public function testTheSenderFallsBackToTheUserOfNonMessageEvents(): void
    {
        self::assertSame(5, (new Update((object) ['userId' => 5]))->getFromId());
        self::assertSame(7, (new Update((object) ['senderId' => 7, 'userId' => 5]))->getFromId());
        self::assertNull((new Update((object) []))->getFromId());
    }

    public function testTheMessageIdsOfDeletionsAndPinsAreAlwaysAList(): void
    {
        self::assertSame([1, 2], (new Update((object) ['ids' => [1, 2]]))->getMessageIds());
        self::assertSame([], (new Update((object) []))->getMessageIds());
        self::assertSame([], (new Update((object) ['ids' => 'x']))->getMessageIds());
    }

    public function testOutgoingMeansExactlyTrue(): void
    {
        self::assertFalse((new Update((object) ['out' => 1]))->isOutgoing());
        self::assertFalse((new Update((object) []))->isOutgoing());
    }

    public function testOnlyMessageTypesAreMessages(): void
    {
        $messages = array_filter(UpdateType::cases(), static fn (UpdateType $t): bool => $t->isMessage());

        self::assertEqualsCanonicalizing(
            [UpdateType::Message, UpdateType::EditedMessage, UpdateType::ServiceMessage],
            array_values($messages),
        );
    }
}
