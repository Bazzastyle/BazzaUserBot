<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Public key to use only during handshakes to CDN DCs.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/cdnPublicKey.html
 *
 * @param int $dc_id [CDN DC](https://core.telegram.org/cdn) ID
 * @param string $public_key RSA public key
 */
final readonly class CdnPublicKey implements \Bazzastyle\BazzaUserBot\Tl\Type\CdnPublicKey
{
    use ConstructorTrait;

    public const TL = 'cdnPublicKey';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $dc_id,
        public string $public_key,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            dc_id: (int) ($data['dc_id'] ?? 0),
            public_key: (string) ($data['public_key'] ?? ''),
        );
    }
}
