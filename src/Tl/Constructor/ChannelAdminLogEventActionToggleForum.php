<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Forum functionality was enabled or disabled.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionToggleForum.html
 *
 * @param bool $new_value Whether [forum](https://core.telegram.org/api/forum) functionality was
 *     enabled or disabled.
 */
final readonly class ChannelAdminLogEventActionToggleForum implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionToggleForum';
    public const FLAG_TRUE = [];

    public function __construct(
        public bool $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            new_value: (bool) ($data['new_value'] ?? false),
        );
    }
}
