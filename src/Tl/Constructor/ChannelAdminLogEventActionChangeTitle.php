<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel/supergroup title was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeTitle.html
 *
 * @param string $prev_value Previous title
 * @param string $new_value New title
 */
final readonly class ChannelAdminLogEventActionChangeTitle implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionChangeTitle';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $prev_value,
        public string $new_value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_value: (string) ($data['prev_value'] ?? ''),
            new_value: (string) ($data['new_value'] ?? ''),
        );
    }
}
