<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The code will be sent via a flash phone call, that will be closed immediately. The last digits of
 *     the phone number that calls are the code that must be entered manually by the user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeTypeMissedCall.html
 *
 * @param string $prefix Prefix of the phone number from which the call will be made
 * @param int $length Length of the verification code
 */
final readonly class SentCodeTypeMissedCall implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeTypeMissedCall';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $prefix,
        public int $length,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prefix: (string) ($data['prefix'] ?? ''),
            length: (int) ($data['length'] ?? 0),
        );
    }
}
