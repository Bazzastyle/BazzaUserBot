<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A suggested post » was successfully posted, and payment for it was successfully received.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSuggestedPostSuccess.html
 *
 * @param Type\StarsAmount $price The price.
 */
final readonly class MessageActionSuggestedPostSuccess implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSuggestedPostSuccess';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $price,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            price: Hydrator::object($data['price'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class),
        );
    }
}
