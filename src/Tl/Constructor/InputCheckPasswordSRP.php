<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Constructor for checking the validity of a 2FA SRP password (see SRP)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputCheckPasswordSRP.html
 *
 * @param int $srp_id [SRP ID](https://core.telegram.org/api/srp)
 * @param string $A `A` parameter (see [SRP](https://core.telegram.org/api/srp))
 * @param string $M1 `M1` parameter (see [SRP](https://core.telegram.org/api/srp))
 */
final readonly class InputCheckPasswordSRP implements \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP
{
    use ConstructorTrait;

    public const TL = 'inputCheckPasswordSRP';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $srp_id,
        public string $A,
        public string $M1,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            srp_id: (int) ($data['srp_id'] ?? 0),
            A: (string) ($data['A'] ?? ''),
            M1: (string) ($data['M1'] ?? ''),
        );
    }
}
