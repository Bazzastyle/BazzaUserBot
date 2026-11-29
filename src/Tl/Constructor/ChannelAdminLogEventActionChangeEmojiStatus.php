<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The emoji status was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeEmojiStatus.html
 *
 * @param Type\EmojiStatus $prev_value Previous emoji status
 * @param Type\EmojiStatus $new_value New emoji status
 */
final readonly class ChannelAdminLogEventActionChangeEmojiStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangeEmojiStatus';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus $prev_value,
        public \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: Hydrator::object($data['prev_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus::class),
            new_value: Hydrator::object($data['new_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus::class),
        );
    }
}
