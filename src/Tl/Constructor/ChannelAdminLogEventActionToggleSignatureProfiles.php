<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel signature profiles were enabled/disabled.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionToggleSignatureProfiles.html
 *
 * @param bool $new_value New value
 */
final readonly class ChannelAdminLogEventActionToggleSignatureProfiles implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionToggleSignatureProfiles';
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
