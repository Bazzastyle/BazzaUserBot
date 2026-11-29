<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a Telegram Star transaction that cannot be described using the current layer.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsTransactionPeerUnsupported.html
 */
final readonly class StarsTransactionPeerUnsupported implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsTransactionPeer
{
    use ConstructorTrait;

    public const TL = 'starsTransactionPeerUnsupported';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
