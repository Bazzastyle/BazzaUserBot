<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Group call settings were changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionToggleGroupCallSetting.html
 *
 * @param bool $join_muted Whether all users are muted by default upon joining
 */
final readonly class ChannelAdminLogEventActionToggleGroupCallSetting implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionToggleGroupCallSetting';
    public const FLAG_TRUE = [];

    public function __construct(
        public bool $join_muted,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            join_muted: (bool) ($data['join_muted'] ?? false),
        );
    }
}
