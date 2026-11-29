<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftUpgradeAttributes attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftUpgradeAttributes.html
 *
 * @param list<Type\StarGiftAttribute> $attributes
 */
final readonly class StarGiftUpgradeAttributes implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftUpgradeAttributes
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftUpgradeAttributes';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $attributes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            attributes: Hydrator::list($data['attributes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttribute::class),
        );
    }
}
