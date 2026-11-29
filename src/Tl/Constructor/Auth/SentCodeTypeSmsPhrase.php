<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The code was sent via SMS as a secret phrase starting with the word specified in beginning
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeTypeSmsPhrase.html
 *
 * @param string|null $beginning If set, the secret phrase (and the SMS) starts with this word.
 */
final readonly class SentCodeTypeSmsPhrase implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeTypeSmsPhrase';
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
