<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The bot attachment menu entry is available in channels
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/attachMenuPeerTypeBroadcast.html
 */
final readonly class AttachMenuPeerTypeBroadcast implements \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuPeerType
{
    use ConstructorTrait;

    public const TL = 'attachMenuPeerTypeBroadcast';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
