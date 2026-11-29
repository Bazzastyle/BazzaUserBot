<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftActiveAuctionsNotModified attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftActiveAuctionsNotModified.html
 */
final readonly class StarGiftActiveAuctionsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftActiveAuctions
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftActiveAuctionsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
