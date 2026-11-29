<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates an already sent game
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputGameID.html
 *
 * @param int $id game ID from [Game](https://docs.madelineproto.xyz/API_docs/types/Game.html)
 *     constructor
 * @param int $access_hash access hash from
 *     [Game](https://docs.madelineproto.xyz/API_docs/types/Game.html)
 *     constructor
 */
final readonly class InputGameID implements \Bazzastyle\BazzaUserBot\Tl\Type\InputGame
{
    use ConstructorTrait;

    public const TL = 'inputGameID';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
