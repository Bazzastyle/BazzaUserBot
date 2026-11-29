<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Toncenter;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * toncenter.streamingUrl attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/toncenter.streamingUrl.html
 *
 * @param string $url
 * @param int $expires
 */
final readonly class StreamingUrl implements \Bazzastyle\BazzaUserBot\Tl\Type\Toncenter\StreamingUrl
{
    use ConstructorTrait;

    public const TL = 'toncenter.streamingUrl';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $expires,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            expires: (int) ($data['expires'] ?? 0),
        );
    }
}
