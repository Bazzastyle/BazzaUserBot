<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a list of emoji categories.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.emojiGroups.html
 *
 * @param int $hash
 * @param list<Type\EmojiGroup> $groups A list of [emoji
 *     categories](https://core.telegram.org/api/emoji-categories).
 */
final readonly class EmojiGroups implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGroups
{
    use ConstructorTrait;

    public const TL = 'messages.emojiGroups';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $groups,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            groups: Hydrator::list($data['groups'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\EmojiGroup::class),
        );
    }
}
