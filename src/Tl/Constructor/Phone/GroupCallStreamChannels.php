<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Phone;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about RTMP streams in a group call or livestream
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phone.groupCallStreamChannels.html
 *
 * @param list<Type\GroupCallStreamChannel> $channels RTMP streams
 */
final readonly class GroupCallStreamChannels implements \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCallStreamChannels
{
    use ConstructorTrait;

    public const TL = 'phone.groupCallStreamChannels';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $channels,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channels: Hydrator::list($data['channels'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallStreamChannel::class),
        );
    }
}
