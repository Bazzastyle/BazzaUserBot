<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New set of configuring parameters.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.dhConfig.html
 *
 * @param int $g New value **prime**, see
 *     [Wikipedia](https://en.wikipedia.org/wiki/Diffie%E2%80%93Hellman_key_exchange)
 * @param string $p New value **primitive root**, see
 *     [Wikipedia](https://en.wikipedia.org/wiki/Diffie%E2%80%93Hellman_key_exchange)
 * @param int $version Version of set of parameters
 * @param string $random Random sequence of bytes of assigned length
 */
final readonly class DhConfig implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DhConfig
{
    use ConstructorTrait;

    public const TL = 'messages.dhConfig';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $g,
        public string $p,
        public int $version,
        public string $random,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            g: (int) ($data['g'] ?? 0),
            p: (string) ($data['p'] ?? ''),
            version: (int) ($data['version'] ?? 0),
            random: (string) ($data['random'] ?? ''),
        );
    }
}
