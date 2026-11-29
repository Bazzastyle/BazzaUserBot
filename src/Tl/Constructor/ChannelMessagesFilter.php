<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Filter for getting only certain types of channel messages
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelMessagesFilter.html
 *
 * @param list<Type\MessageRange> $ranges A range of messages to fetch
 * @param bool $exclude_new_messages Whether to exclude new messages from the search
 */
final readonly class ChannelMessagesFilter implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelMessagesFilter
{
    use ConstructorTrait;

    public const TL = 'channelMessagesFilter';
    public const FLAG_TRUE = ['exclude_new_messages'];

    public function __construct(
        public array $ranges,
        public bool $exclude_new_messages = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            ranges: Hydrator::list($data['ranges'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageRange::class),
            exclude_new_messages: (bool) ($data['exclude_new_messages'] ?? false),
        );
    }
}
