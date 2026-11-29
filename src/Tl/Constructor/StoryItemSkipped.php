<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an active story, whose full information was omitted for space and performance reasons;
 *     use stories.getStoriesByID to fetch full info about the skipped story when and if needed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyItemSkipped.html
 *
 * @param int $id Story ID
 * @param int $date When was the story posted.
 * @param int $expire_date When does the story expire.
 * @param bool $close_friends Whether this story can only be viewed by [our close friends, see here
 *     »](https://core.telegram.org/api/privacy) for more info
 * @param bool $live
 */
final readonly class StoryItemSkipped implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem
{
    use ConstructorTrait;

    public const TL = 'storyItemSkipped';
    public const FLAG_TRUE = ['close_friends', 'live'];

    public function __construct(
        public int $id,
        public int $date,
        public int $expire_date,
        public bool $close_friends = false,
        public bool $live = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            expire_date: (int) ($data['expire_date'] ?? 0),
            close_friends: (bool) ($data['close_friends'] ?? false),
            live: (bool) ($data['live'] ?? false),
        );
    }
}
