<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The geogroup location was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeLocation.html
 *
 * @param Type\ChannelLocation $prev_value Previous location
 * @param Type\ChannelLocation $new_value New location
 */
final readonly class ChannelAdminLogEventActionChangeLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangeLocation';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChannelLocation $prev_value,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChannelLocation $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: Hydrator::object($data['prev_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChannelLocation::class),
            new_value: Hydrator::object($data['new_value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChannelLocation::class),
        );
    }
}
