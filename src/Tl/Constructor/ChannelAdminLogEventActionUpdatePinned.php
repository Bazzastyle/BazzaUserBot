<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A message was pinned
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionUpdatePinned.html
 *
 * @param Type\Message $message The message that was pinned
 */
final readonly class ChannelAdminLogEventActionUpdatePinned implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionUpdatePinned';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
        );
    }
}
