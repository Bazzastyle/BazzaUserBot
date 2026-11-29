<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel notification settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/notifyBroadcasts.html
 */
final readonly class NotifyBroadcasts implements \Bazzastyle\BazzaUserBot\Tl\Type\NotifyPeer
{
    use ConstructorTrait;

    public const TL = 'notifyBroadcasts';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
