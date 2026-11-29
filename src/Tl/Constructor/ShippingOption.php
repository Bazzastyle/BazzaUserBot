<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Shipping option
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/shippingOption.html
 *
 * @param string $id Option ID
 * @param string $title Title
 * @param list<Type\LabeledPrice> $prices List of price portions
 */
final readonly class ShippingOption implements \Bazzastyle\BazzaUserBot\Tl\Type\ShippingOption
{
    use ConstructorTrait;

    public const TL = 'shippingOption';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $title,
        public array $prices,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            prices: Hydrator::list($data['prices'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\LabeledPrice::class),
        );
    }
}
