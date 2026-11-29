<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contents of messages in the common message box were read (emitted specifically for messages like
 *     voice messages or video, only once the media is watched and marked as read using
 *     messages.readMessageContents).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadMessagesContents.html
 *
 * @param list<int> $messages IDs of read messages
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $pts_count [Number of events that were
 *     generated](https://core.telegram.org/api/updates)
 * @param int|null $date When was the last message in `messages` marked as read.
 */
final readonly class UpdateReadMessagesContents implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadMessagesContents';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $messages,
        public int $pts,
        public int $pts_count,
        public ?int $date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            messages: (array) Hydrator::deep($data['messages'] ?? []),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
            date: isset($data['date']) ? (int) $data['date'] : null,
        );
    }
}
