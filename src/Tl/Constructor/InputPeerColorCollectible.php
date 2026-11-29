<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputPeerColorCollectible attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPeerColorCollectible.html
 *
 * @param int $collectible_id
 */
final readonly class InputPeerColorCollectible implements \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor
{
    use ConstructorTrait;

    public const TL = 'inputPeerColorCollectible';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $collectible_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            collectible_id: (int) ($data['collectible_id'] ?? 0),
        );
    }
}
