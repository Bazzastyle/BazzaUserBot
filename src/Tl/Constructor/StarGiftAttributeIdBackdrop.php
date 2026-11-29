<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The ID of a backdrop of a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeIdBackdrop.html
 *
 * @param int $backdrop_id Unique ID of the backdrop.
 */
final readonly class StarGiftAttributeIdBackdrop implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeId
{
    use ConstructorTrait;

    public const TL = 'starGiftAttributeIdBackdrop';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $backdrop_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            backdrop_id: (int) ($data['backdrop_id'] ?? 0),
        );
    }
}
