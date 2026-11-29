<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a username fragment collectible
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputCollectibleUsername.html
 *
 * @param string $username Username
 */
final readonly class InputCollectibleUsername implements \Bazzastyle\BazzaUserBot\Tl\Type\InputCollectible
{
    use ConstructorTrait;

    public const TL = 'inputCollectibleUsername';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $username,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            username: (string) ($data['username'] ?? ''),
        );
    }
}
