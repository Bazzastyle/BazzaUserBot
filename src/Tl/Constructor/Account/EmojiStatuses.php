<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A list of emoji statuses
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.emojiStatuses.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\EmojiStatus> $statuses [Emoji
 *     statuses](https://core.telegram.org/api/emoji-status)
 */
final readonly class EmojiStatuses implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\EmojiStatuses
{
    use ConstructorTrait;

    public const TL = 'account.emojiStatuses';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $statuses,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            statuses: Hydrator::list($data['statuses'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus::class),
        );
    }
}
