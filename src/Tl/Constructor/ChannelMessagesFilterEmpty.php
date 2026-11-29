<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No filter
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelMessagesFilterEmpty.html
 */
final readonly class ChannelMessagesFilterEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelMessagesFilter
{
    use ConstructorTrait;

    public const TL = 'channelMessagesFilterEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
