<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A gift received in a private chat with another user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSavedStarGiftUser.html
 *
 * @param int $msg_id ID of the
 *     [messageService](https://docs.madelineproto.xyz/API_docs/constructors/messageService.html)
 *     with the
 *     [messageActionStarGift](https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGift.html)
 *     with the gift.
 */
final readonly class InputSavedStarGiftUser implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift
{
    use ConstructorTrait;

    public const TL = 'inputSavedStarGiftUser';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $msg_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            msg_id: (int) ($data['msg_id'] ?? 0),
        );
    }
}
