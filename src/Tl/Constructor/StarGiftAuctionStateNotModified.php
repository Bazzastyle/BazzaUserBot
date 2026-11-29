<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftAuctionStateNotModified attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAuctionStateNotModified.html
 */
final readonly class StarGiftAuctionStateNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionState
{
    use ConstructorTrait;

    public const TL = 'starGiftAuctionStateNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
