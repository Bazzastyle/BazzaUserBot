<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The code was sent via SMS as a secret word, starting with the letter specified in beginning
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeTypeSmsWord.html
 *
 * @param string|null $beginning If set, the secret word in the sent SMS (which may contain multiple
 *     words) starts with this letter.
 */
final readonly class SentCodeTypeSmsWord implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeTypeSmsWord';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $beginning = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            beginning: isset($data['beginning']) ? (string) $data['beginning'] : null,
        );
    }
}
