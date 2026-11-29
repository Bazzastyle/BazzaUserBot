<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageMediaVideoStream attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaVideoStream.html
 *
 * @param Type\InputGroupCall $call
 * @param bool $rtmp_stream
 */
final readonly class MessageMediaVideoStream implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaVideoStream';
    public const FLAG_TRUE = ['rtmp_stream'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall $call,
        public bool $rtmp_stream = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call: Hydrator::object($data['call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall::class),
            rtmp_stream: (bool) ($data['rtmp_stream'] ?? false),
        );
    }
}
