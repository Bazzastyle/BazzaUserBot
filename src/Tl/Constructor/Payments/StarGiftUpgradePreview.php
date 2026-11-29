<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A preview of the possible attributes (chosen randomly) a gift » can receive after upgrading it
 *     to a collectible gift », see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftUpgradePreview.html
 *
 * @param list<Type\StarGiftAttribute> $sample_attributes Possible gift attributes
 * @param list<Type\StarGiftUpgradePrice> $prices
 * @param list<Type\StarGiftUpgradePrice> $next_prices
 */
final readonly class StarGiftUpgradePreview implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftUpgradePreview
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftUpgradePreview';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $sample_attributes,
        public array $prices,
        public array $next_prices,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sample_attributes: Hydrator::list($data['sample_attributes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttribute::class),
            prices: Hydrator::list($data['prices'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftUpgradePrice::class),
            next_prices: Hydrator::list($data['next_prices'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftUpgradePrice::class),
        );
    }
}
