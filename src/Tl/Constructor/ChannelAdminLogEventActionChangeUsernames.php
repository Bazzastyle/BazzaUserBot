<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The list of usernames associated with the channel was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeUsernames.html
 *
 * @param list<string> $prev_value Previous set of usernames
 * @param list<string> $new_value New set of usernames
 */
final readonly class ChannelAdminLogEventActionChangeUsernames implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangeUsernames';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $prev_value,
        public array $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: (array) Hydrator::deep($data['prev_value'] ?? []),
            new_value: (array) Hydrator::deep($data['new_value'] ?? []),
        );
    }
}
