<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a list of star gift collections ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftCollections.html
 *
 * @param list<Type\StarGiftCollection> $collections Star gift collections.
 */
final readonly class StarGiftCollections implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftCollections
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftCollections';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $collections,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            collections: Hydrator::list($data['collections'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftCollection::class),
        );
    }
}
