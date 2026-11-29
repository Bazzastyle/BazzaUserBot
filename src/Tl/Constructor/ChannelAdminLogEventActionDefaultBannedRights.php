<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The default banned rights were modified
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionDefaultBannedRights.html
 *
 * @param Type\ChatBannedRights $prev_banned_rights Previous global [banned
 *     rights](https://core.telegram.org/api/rights)
 * @param Type\ChatBannedRights $new_banned_rights New global [banned
 *     rights](https://core.telegram.org/api/rights).
 */
final readonly class ChannelAdminLogEventActionDefaultBannedRights implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionDefaultBannedRights';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights $prev_banned_rights,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights $new_banned_rights,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_banned_rights: Hydrator::object($data['prev_banned_rights'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights::class),
            new_banned_rights: Hydrator::object($data['new_banned_rights'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights::class),
        );
    }
}
