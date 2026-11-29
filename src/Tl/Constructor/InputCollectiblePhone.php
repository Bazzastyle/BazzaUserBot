<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a phone number fragment collectible
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputCollectiblePhone.html
 *
 * @param string $phone Phone number
 */
final readonly class InputCollectiblePhone implements \Bazzastyle\BazzaUserBot\Tl\Type\InputCollectible
{
    use ConstructorTrait;

    public const TL = 'inputCollectiblePhone';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $phone,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone: (string) ($data['phone'] ?? ''),
        );
    }
}
