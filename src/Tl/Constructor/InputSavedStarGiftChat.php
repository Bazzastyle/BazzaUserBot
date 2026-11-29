<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A gift received by a channel we own.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSavedStarGiftChat.html
 *
 * @param Type\InputPeer $peer The channel.
 * @param int $saved_id ID of the gift, must be the `saved_id` of a
 *     [messageActionStarGift](https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGift.html)/[messageActionStarGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGiftUnique.html)
 *     constructor.
 */
final readonly class InputSavedStarGiftChat implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift
{
    use ConstructorTrait;

    public const TL = 'inputSavedStarGiftChat';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public int $saved_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            saved_id: (int) ($data['saved_id'] ?? 0),
        );
    }
}
