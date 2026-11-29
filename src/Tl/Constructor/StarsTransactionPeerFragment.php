<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a Telegram Star transaction with Fragment, used when purchasing Telegram Stars through
 *     Fragment.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsTransactionPeerFragment.html
 */
final readonly class StarsTransactionPeerFragment implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsTransactionPeer
{
    use ConstructorTrait;

    public const TL = 'starsTransactionPeerFragment';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
