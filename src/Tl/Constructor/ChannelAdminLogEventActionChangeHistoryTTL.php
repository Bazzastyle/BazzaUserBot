<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The Time-To-Live of messages in this chat was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeHistoryTTL.html
 *
 * @param int $prev_value Previous value
 * @param int $new_value New value
 */
final readonly class ChannelAdminLogEventActionChangeHistoryTTL implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangeHistoryTTL';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $prev_value,
        public int $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: (int) ($data['prev_value'] ?? 0),
            new_value: (int) ($data['new_value'] ?? 0),
        );
    }
}
