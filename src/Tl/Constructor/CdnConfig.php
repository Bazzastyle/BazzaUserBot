<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Configuration for CDN file downloads.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/cdnConfig.html
 *
 * @param list<Type\CdnPublicKey> $public_keys Vector of public keys to use **only** during
 *     handshakes to [CDN](https://core.telegram.org/cdn)
 *     DCs.
 */
final readonly class CdnConfig implements \Bazzastyle\BazzaUserBot\Tl\Type\CdnConfig
{
    use ConstructorTrait;

    public const TL = 'cdnConfig';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $public_keys,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            public_keys: Hydrator::list($data['public_keys'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\CdnPublicKey::class),
        );
    }
}
