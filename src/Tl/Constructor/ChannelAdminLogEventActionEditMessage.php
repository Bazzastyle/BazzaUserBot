<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A message was edited
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionEditMessage.html
 *
 * @param Type\Message $prev_message Old message
 * @param Type\Message $new_message New message
 */
final readonly class ChannelAdminLogEventActionEditMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionEditMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $prev_message,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $new_message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_message: Hydrator::object($data['prev_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            new_message: Hydrator::object($data['new_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
        );
    }
}
