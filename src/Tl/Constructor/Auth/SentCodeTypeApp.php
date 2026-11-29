<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The code was sent through the telegram app
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeTypeApp.html
 *
 * @param int $length Length of the code in bytes
 */
final readonly class SentCodeTypeApp implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeTypeApp';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $length,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            length: (int) ($data['length'] ?? 0),
        );
    }
}
