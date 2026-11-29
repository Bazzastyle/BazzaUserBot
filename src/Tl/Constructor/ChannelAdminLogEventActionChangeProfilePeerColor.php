<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The profile accent color was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeProfilePeerColor.html
 *
 * @param Type\PeerColor $prev_value Previous accent palette
 * @param Type\PeerColor $new_value New accent palette
 */
final readonly class ChannelAdminLogEventActionChangeProfilePeerColor implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangeProfilePeerColor';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor $prev_value,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: Hydrator::object($data['prev_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor::class),
            new_value: Hydrator::object($data['new_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor::class),
        );
    }
}
