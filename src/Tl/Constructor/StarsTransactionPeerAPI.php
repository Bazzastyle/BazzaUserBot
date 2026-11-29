<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a Telegram Star transaction used to pay for paid API usage, such as paid bot
 *     broadcasts.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsTransactionPeerAPI.html
 */
final readonly class StarsTransactionPeerAPI implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsTransactionPeer
{
    use ConstructorTrait;

    public const TL = 'starsTransactionPeerAPI';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
