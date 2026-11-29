<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputStarGiftAuction attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStarGiftAuction.html
 *
 * @param int $gift_id
 */
final readonly class InputStarGiftAuction implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStarGiftAuction
{
    use ConstructorTrait;

    public const TL = 'inputStarGiftAuction';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $gift_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift_id: (int) ($data['gift_id'] ?? 0),
        );
    }
}
