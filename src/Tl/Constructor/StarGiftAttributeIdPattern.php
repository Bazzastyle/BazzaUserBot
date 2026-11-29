<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The ID of a pattern of a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeIdPattern.html
 *
 * @param int $document_id The [sticker](https://core.telegram.org/api/stickers) representing the
 *     symbol
 */
final readonly class StarGiftAttributeIdPattern implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeId
{
    use ConstructorTrait;

    public const TL = 'starGiftAttributeIdPattern';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $document_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document_id: (int) ($data['document_id'] ?? 0),
        );
    }
}
