<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * All channels
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputNotifyBroadcasts.html
 */
final readonly class InputNotifyBroadcasts implements \Bazzastyle\BazzaUserBot\Tl\Type\InputNotifyPeer
{
    use ConstructorTrait;

    public const TL = 'inputNotifyBroadcasts';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
