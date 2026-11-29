<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The set of allowed message reactions » for this channel has changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeAvailableReactions.html
 *
 * @param Type\ChatReactions $prev_value Previously allowed reaction emojis
 * @param Type\ChatReactions $new_value New allowed reaction emojis
 */
final readonly class ChannelAdminLogEventActionChangeAvailableReactions implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangeAvailableReactions';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions $prev_value,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: Hydrator::object($data['prev_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions::class),
            new_value: Hydrator::object($data['new_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions::class),
        );
    }
}
