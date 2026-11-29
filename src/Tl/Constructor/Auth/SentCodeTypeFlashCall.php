<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The code will be sent via a flash phone call, that will be closed immediately. The phone code
 *     will then be the phone number itself, just make sure that the phone number matches the specified
 *     pattern.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeTypeFlashCall.html
 *
 * @param string $pattern [pattern](https://core.telegram.org/api/pattern) to match
 */
final readonly class SentCodeTypeFlashCall implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeTypeFlashCall';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $pattern,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pattern: (string) ($data['pattern'] ?? ''),
        );
    }
}
