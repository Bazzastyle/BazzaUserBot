<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The list of star gift collections » hasn't changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftCollectionsNotModified.html
 */
final readonly class StarGiftCollectionsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftCollections
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftCollectionsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
