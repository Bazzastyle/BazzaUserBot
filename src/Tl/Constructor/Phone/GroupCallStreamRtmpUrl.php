<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Phone;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * RTMP URL and stream key to be used in streaming software
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phone.groupCallStreamRtmpUrl.html
 *
 * @param string $url RTMP URL
 * @param string $key Stream key
 */
final readonly class GroupCallStreamRtmpUrl implements \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCallStreamRtmpUrl
{
    use ConstructorTrait;

    public const TL = 'phone.groupCallStreamRtmpUrl';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public string $key,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            key: (string) ($data['key'] ?? ''),
        );
    }
}
