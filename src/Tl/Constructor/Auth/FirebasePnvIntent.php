<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * auth.firebasePnvIntent attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.firebasePnvIntent.html
 *
 * @param string $nonce
 * @param string $digital_credential_payload
 */
final readonly class FirebasePnvIntent implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\FirebasePnvIntent
{
    use ConstructorTrait;

    public const TL = 'auth.firebasePnvIntent';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $nonce,
        public string $digital_credential_payload,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            nonce: (string) ($data['nonce'] ?? ''),
            digital_credential_payload: (string) ($data['digital_credential_payload'] ?? ''),
        );
    }
}
