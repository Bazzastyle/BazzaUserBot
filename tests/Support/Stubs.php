<?php

declare(strict_types=1);

// MadelineProto's update classes are abstract or final and need a live session to be built. These stubs add
// nothing to them: they only make the abstract ones instantiable, so tests can classify real update types.

namespace Bazzastyle\BazzaUserBot\Tests\Support;

use danog\MadelineProto\EventHandler\ChatInviteRequester;
use danog\MadelineProto\EventHandler\Delete;
use danog\MadelineProto\EventHandler\Message;
use danog\MadelineProto\EventHandler\Message\GroupMessage;
use danog\MadelineProto\EventHandler\Message\ServiceMessage;
use danog\MadelineProto\EventHandler\Pinned;
use danog\MadelineProto\EventHandler\Typing;
use danog\MadelineProto\EventHandler\User\Status;
use danog\MadelineProto\ParseMode;

final class StubServiceMessage extends ServiceMessage
{
}

final class StubDelete extends Delete
{
}

final class StubPinned extends Pinned
{
}

final class StubTyping extends Typing
{
}

final class StubStatus extends Status
{
}

final class StubJoinRequest extends ChatInviteRequester
{
}

/** A group message that records what a handler does with it instead of calling Telegram. */
final class RecordingMessage extends GroupMessage
{
    /** @var array<int, array{0: string, 1: mixed}> */
    public array $calls = [];

    public function reply(string $message, ParseMode $parseMode = ParseMode::TEXT, mixed ...$rest): Message
    {
        $this->calls[] = ['reply', [$message, $parseMode]];

        return $this;
    }

    public function replyOrEdit(string $message, ParseMode $parseMode = ParseMode::TEXT, mixed ...$rest): Message
    {
        $this->calls[] = ['replyOrEdit', [$message, $parseMode]];

        return $this;
    }

    public function delete(bool $revoke = true): void
    {
        $this->calls[] = ['delete', $revoke];
    }

    /** @return array<mixed> */
    public function addReaction(string|int $reaction, bool $big = false, bool $addToRecent = true): array
    {
        $this->calls[] = ['addReaction', $reaction];

        return [];
    }
}
